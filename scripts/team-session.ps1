param(
    [Parameter(Mandatory = $true)]
    [ValidateSet("status", "start", "log", "deploy", "finish", "roadmap", "roadmap-complete", "roadmap-update", "roadmap-attach-screenshots")]
    [string]$Action,

    [string]$Editor = "",
    [string]$Note = "",
    [string]$Message = "",
    [string[]]$Changes = @(),
    [string]$ChangesFile = "",
    [string]$MessageFile = "",
    [string[]]$Files = @(),
    [int]$DayId = 0,
    [string]$NextDayJsonFile = "",
    [string]$ScreenshotsJsonFile = "",
    [string]$CommitUrl = "",
    [switch]$Force,
    [switch]$SkipBuild
)

$ErrorActionPreference = "Stop"
[Console]::OutputEncoding = [System.Text.Encoding]::UTF8

$RootDir = Split-Path -Parent $PSScriptRoot
Set-Location $RootDir

$EnvFile = Join-Path $RootDir ".env"
if (-not (Test-Path $EnvFile)) {
    Write-Error "Missing .env file in workspace root. Copy .env.example to .env and fill TEAM_SYNC_KEY and FTP credentials."
    exit 1
}

$Cfg = @{}
Get-Content $EnvFile -Encoding UTF8 | ForEach-Object {
    $line = $_.Trim()
    if ($line -and -not $line.StartsWith("#") -and $line.Contains("=")) {
        $parts = $line.Split("=", 2)
        $Cfg[$parts[0].Trim()] = $parts[1].Trim()
    }
}

if (-not $Editor) {
    $Editor = if ($Cfg["TEAM_EDITOR"]) { $Cfg["TEAM_EDITOR"] } else { "امین" }
}
$ApiUrl        = "https://siteahvaz.ir/wp-json/ahvazsite/v1/team-lock"
$RoadmapApiUrl = "https://siteahvaz.ir/wp-json/ahvazsite/v1/roadmap"
$RepoUrl       = "https://github.com/tcmamin/siteahvaz"
$TeamKey  = $Cfg["TEAM_SYNC_KEY"]
$FtpServer = $Cfg["FTP_SERVER"]
$FtpUser   = $Cfg["FTP_USERNAME"]
$FtpPass   = $Cfg["FTP_PASSWORD"]

if ($MessageFile -and (Test-Path $MessageFile)) {
    $fileMsg = (Get-Content $MessageFile -Encoding UTF8 -Raw).Trim()
    if ($fileMsg) { $Message = $fileMsg }
}

$ChangesList = New-Object System.Collections.Generic.List[string]
foreach ($c in $Changes) {
    $t = if ($null -ne $c) { $c.Trim() } else { "" }
    if ($t) { $ChangesList.Add($t) }
}
if ($ChangesFile -and (Test-Path $ChangesFile)) {
    Get-Content $ChangesFile -Encoding UTF8 | ForEach-Object {
        $t = $_.Trim()
        if ($t) { $ChangesList.Add($t) }
    }
}

function Get-TeamStatus {
    $raw = curl.exe -sL "$ApiUrl`?t=$([DateTimeOffset]::UtcNow.ToUnixTimeSeconds())"
    if (-not $raw) {
        throw "Could not reach $ApiUrl"
    }
    return ($raw | ConvertFrom-Json)
}

function Get-RoadmapState {
    $raw = curl.exe -sL -H "X-Ahv-Team-Key: $TeamKey" "$RoadmapApiUrl`?t=$([DateTimeOffset]::UtcNow.ToUnixTimeSeconds())"
    if (-not $raw) {
        throw "Could not reach $RoadmapApiUrl"
    }
    return ($raw | ConvertFrom-Json)
}

function Invoke-RoadmapApi {
    param([hashtable]$Payload)
    $json = $Payload | ConvertTo-Json -Compress -Depth 8
    $tmp = [System.IO.Path]::GetTempFileName()
    try {
        [System.IO.File]::WriteAllText($tmp, $json, (New-Object System.Text.UTF8Encoding($false)))
        $resp = curl.exe -sS -w "`nHTTP_CODE:%{http_code}" -X POST $RoadmapApiUrl `
            -H "Content-Type: application/json; charset=utf-8" `
            -H "X-Ahv-Team-Key: $TeamKey" `
            --data-binary "@$tmp"
        $respText = ($resp -join "`n")
        $split = $respText -split "`nHTTP_CODE:"
        $body = $split[0]
        $code = [int]($split[1].Trim())
        return @{ Code = $code; Body = ($body | ConvertFrom-Json) }
    } finally {
        Remove-Item $tmp -Force -ErrorAction SilentlyContinue
    }
}

function Upload-RoadmapScreenshots {
    param([string]$JsonFile)
    $uploaded = @()
    if (-not $JsonFile -or -not (Test-Path $JsonFile)) {
        return $uploaded
    }
    $items = (Get-Content $JsonFile -Encoding UTF8 -Raw) | ConvertFrom-Json
    if ($items -isnot [System.Array]) {
        $items = @($items)
    }
    foreach ($it in $items) {
        if (-not $it) { continue }
        $caption = if ($it.caption) { [string]$it.caption } else { "" }
        if ($it.url -and ([string]$it.url).StartsWith("http")) {
            $uploaded += @{ url = [string]$it.url; caption = $caption }
            continue
        }
        $localPath = if ($it.path) { [string]$it.path } else { "" }
        if (-not $localPath -or -not (Test-Path $localPath)) {
            Write-Host "Warning: screenshot not found, skipping: $localPath"
            continue
        }
        $bytes = [System.IO.File]::ReadAllBytes($localPath)
        $b64 = [Convert]::ToBase64String($bytes)
        $fname = [System.IO.Path]::GetFileName($localPath)
        $upRes = Invoke-RoadmapApi @{
            action      = "upload_screenshot"
            filename    = $fname
            caption     = $caption
            data_base64 = $b64
        }
        if ($upRes.Code -eq 200 -and $upRes.Body.ok -and $upRes.Body.url) {
            $uploaded += @{ url = [string]$upRes.Body.url; caption = $caption }
            Write-Host "  SCREENSHOT_UPLOADED | $fname -> $($upRes.Body.url)"
        } else {
            Write-Host "Warning: screenshot upload failed for $fname (HTTP $($upRes.Code))"
        }
    }
    return $uploaded
}

function Write-RoadmapSummary {
    param($Roadmap, [switch]$IncludeAll)
    if (-not $Roadmap -or -not $Roadmap.today) {
        Write-Host "TODAY_ROADMAP | None found."
        return
    }
    $t = $Roadmap.today
    Write-Host "TODAY_ROADMAP | DayId: $($t.id) | Date: $($t.weekday_fa) $($t.date_jalali) | Category: $($t.category) | Impact: $($t.impact)"
    Write-Host "TODAY_TITLE: $($t.title)"
    Write-Host "TODAY_TASKS:"
    foreach ($task in $t.tasks) {
        Write-Host "  - $task"
    }
    Write-Host "TODAY_PROMPT:"
    Write-Host "$($t.prompt)"
    if ($IncludeAll -and $Roadmap.active_days) {
        Write-Host "`nNEXT_7_DAYS ($($Roadmap.active_count) active / $($Roadmap.completed_count) completed):"
        foreach ($d in $Roadmap.active_days) {
            Write-Host "  [$($d.slot_index)] #$($d.id) ($($d.relative_label) - $($d.date_jalali)) [$($d.category)] $($d.title)"
        }
    }
}

function Invoke-TeamApi {
    param([hashtable]$Payload)
    $json = $Payload | ConvertTo-Json -Compress -Depth 6
    $tmp = [System.IO.Path]::GetTempFileName()
    try {
        [System.IO.File]::WriteAllText($tmp, $json, (New-Object System.Text.UTF8Encoding($false)))
        $resp = curl.exe -sS -w "`nHTTP_CODE:%{http_code}" -X POST $ApiUrl `
            -H "Content-Type: application/json; charset=utf-8" `
            -H "X-Ahv-Team-Key: $TeamKey" `
            --data-binary "@$tmp"
        $respText = ($resp -join "`n")
        $split = $respText -split "`nHTTP_CODE:"
        $body = $split[0]
        $code = [int]($split[1].Trim())
        return @{ Code = $code; Body = ($body | ConvertFrom-Json) }
    } finally {
        Remove-Item $tmp -Force -ErrorAction SilentlyContinue
    }
}

function Get-GitChangedFiles {
    param([string]$PathFilter = "")
    $lines = if ($PathFilter) {
        git status --porcelain -- $PathFilter
    } else {
        git status --porcelain
    }
    $result = @()
    foreach ($rawLine in $lines) {
        $line = [string]$rawLine
        if ($line.Length -gt 3) {
            $p = $line.Substring(3).Trim().Trim('"')
            if ($p -match ' -> ') { $p = ($p -split ' -> ')[-1].Trim('"') }
            if ($p) { $result += $p.Replace("\", "/") }
        }
    }
    return @($result | Select-Object -Unique)
}

function Invoke-ThemeDeploy {
    if (-not $SkipBuild) {
        Write-Host "[1/2] Building Tailwind CSS..."
        npm.cmd run build | Out-Null
        $css = Get-ChildItem "dist\assets\*.css" | Select-Object -First 1
        if ($css) {
            Copy-Item $css.FullName "wordpress-theme\ahvazsite\assets\ahvazsite.css" -Force
        }
    }

    $changed = @(Get-GitChangedFiles -PathFilter "wordpress-theme/ahvazsite/" | Where-Object { Test-Path $_ })

    if (-not $changed -or $changed.Count -eq 0) {
        Write-Host "No modified theme files to upload via FTPS."
        return @()
    }

    Write-Host "[2/2] Uploading $($changed.Count) changed file(s) via FTPS..."
    foreach ($norm in $changed) {
        $remoteRel = $norm -replace "^wordpress-theme/ahvazsite/", ""
        $url = "ftp://$FtpServer/wp-content/themes/ahvazsite/$remoteRel"
        Write-Host "  -> $remoteRel"
        curl.exe --ssl-reqd --ftp-pasv -k --ftp-create-dirs --silent --show-error --fail --user "${FtpUser}:${FtpPass}" -T $norm $url
        if ($LASTEXITCODE -ne 0) {
            throw "FTPS upload failed for $norm"
        }
    }
    return @($changed)
}

if ($Action -eq "status") {
    $st = Get-TeamStatus
    if ($st.active) {
        Write-Host "LOCKED | Editor: $($st.editor) | Started: $($st.started_at) | Note: $($st.note)"
    } else {
        Write-Host "FREE | No active editing session."
    }
    exit 0
}

if ($Action -eq "start") {
    $st = Get-TeamStatus
    if ($st.active -and -not $Force -and $st.editor -ne $Editor) {
        Write-Host "BLOCKED: Site is currently locked by '$($st.editor)' since $($st.started_at) (Note: $($st.note))."
        exit 2
    }

    Write-Host "Syncing latest changes from GitHub..."
    git pull --rebase --autostash origin main
    if ($LASTEXITCODE -ne 0) {
        throw "git pull --rebase origin main failed. Please resolve local changes first."
    }

    Write-Host "Checking FTPS connectivity..."
    curl.exe --ssl-reqd --ftp-pasv -k --list-only --silent --show-error --fail --user "${FtpUser}:${FtpPass}" "ftp://$FtpServer/wp-content/themes/ahvazsite/" | Out-Null
    if ($LASTEXITCODE -ne 0) {
        throw "FTPS connection check failed."
    }

    Write-Host "Activating WordPress live editing status for '$Editor'..."
    $res = Invoke-TeamApi @{
        action = "start"
        editor = $Editor
        note   = if ($Note) { $Note } else { $Message }
        force  = [bool]$Force
    }
    if ($res.Code -ne 200) {
        throw "Team lock API returned HTTP $($res.Code): $($res.Body | ConvertTo-Json -Compress)"
    }
    Write-Host "SESSION_STARTED | Editor: $Editor | Started: $($res.Body.started_at)"
    try {
        $rm = Get-RoadmapState
        Write-Host ""
        Write-RoadmapSummary -Roadmap $rm
    } catch {
        Write-Host "Warning: could not fetch today's roadmap automatically."
    }
    exit 0
}

if ($Action -eq "roadmap") {
    $rm = Get-RoadmapState
    Write-RoadmapSummary -Roadmap $rm -IncludeAll
    exit 0
}

if ($Action -eq "roadmap-complete") {
    $summaryText = if ($Message) { $Message } elseif ($Note) { $Note } elseif ($ChangesList.Count -gt 0) { $ChangesList -join " | " } else { "تسک‌های امروز رودمپ اجرا و روی سایت منتشر شد." }
    $uploadedShots = @(Upload-RoadmapScreenshots -JsonFile $ScreenshotsJsonFile)
    $payload = @{
        action      = "complete"
        day_id      = $DayId
        editor      = $Editor
        summary     = $summaryText
        commit_url  = $CommitUrl
        screenshots = $uploadedShots
    }
    if ($NextDayJsonFile -and (Test-Path $NextDayJsonFile)) {
        $nextRaw = Get-Content $NextDayJsonFile -Encoding UTF8 -Raw
        $payload["next_day"] = ($nextRaw | ConvertFrom-Json)
    }
    $res = Invoke-RoadmapApi $payload
    if ($res.Code -ne 200) {
        throw "Roadmap complete API returned HTTP $($res.Code): $($res.Body | ConvertTo-Json -Compress)"
    }
    Write-Host "ROADMAP_DAY_COMPLETED | Completed: #$($res.Body.completed_day.id) ($($res.Body.completed_day.title)) | Screenshots: $($uploadedShots.Count)"
    if ($res.Body.appended_day) {
        Write-Host "ROADMAP_DAY_APPENDED | NewDay: #$($res.Body.appended_day.id) ($($res.Body.appended_day.title))"
    }
    Write-Host "ROADMAP_NEXT_TODAY | #$($res.Body.today.id) ($($res.Body.today.title))"
    exit 0
}

if ($Action -eq "roadmap-attach-screenshots") {
    if (-not $ScreenshotsJsonFile -or -not (Test-Path $ScreenshotsJsonFile)) {
        throw "Please provide a valid -ScreenshotsJsonFile for roadmap-attach-screenshots."
    }
    $uploadedShots = @(Upload-RoadmapScreenshots -JsonFile $ScreenshotsJsonFile)
    if ($uploadedShots.Count -eq 0) {
        throw "No screenshots were uploaded."
    }
    $res = Invoke-RoadmapApi @{
        action      = "attach_screenshots"
        day_id      = $DayId
        screenshots = $uploadedShots
    }
    if ($res.Code -ne 200) {
        throw "Roadmap attach_screenshots API returned HTTP $($res.Code): $($res.Body | ConvertTo-Json -Compress)"
    }
    Write-Host "ROADMAP_SCREENSHOTS_ATTACHED | DayId: #$($res.Body.completed_day.id) | Count: $($uploadedShots.Count)"
    exit 0
}

if ($Action -eq "roadmap-update") {
    if ($DayId -le 0) {
        throw "Please provide -DayId for roadmap-update."
    }
    if (-not $NextDayJsonFile -or -not (Test-Path $NextDayJsonFile)) {
        throw "Please provide a valid -NextDayJsonFile for roadmap-update."
    }
    $dayObj = (Get-Content $NextDayJsonFile -Encoding UTF8 -Raw) | ConvertFrom-Json
    $res = Invoke-RoadmapApi @{
        action = "update"
        day_id = $DayId
        day    = $dayObj
    }
    if ($res.Code -ne 200) {
        throw "Roadmap update API returned HTTP $($res.Code): $($res.Body | ConvertTo-Json -Compress)"
    }
    Write-Host "ROADMAP_DAY_UPDATED | DayId: $DayId"
    exit 0
}

if ($Action -eq "log") {
    $logText = if ($Note) { $Note } elseif ($Message) { $Message } elseif ($ChangesList.Count -gt 0) { $ChangesList -join " | " } else { "ثبت فعالیت در جلسه کاری" }
    $res = Invoke-TeamApi @{
        action = "log"
        editor = $Editor
        note   = $logText
        files  = @($Files)
    }
    if ($res.Code -ne 200) {
        throw "Team log API returned HTTP $($res.Code)"
    }
    Write-Host "LOG_RECORDED | Editor: $Editor | Note: $logText"
    exit 0
}

if ($Action -eq "deploy") {
    $uploaded = @(Invoke-ThemeDeploy)
    if ($uploaded.Count -gt 0) {
        $deployNote = if ($Note) { $Note } elseif ($Message) { $Message } else { "آپلود زنده $($uploaded.Count) فایل قالب روی سرور" }
        try {
            Invoke-TeamApi @{
                action = "log"
                editor = $Editor
                note   = $deployNote
                files  = @($uploaded)
            } | Out-Null
        } catch {
            Write-Host "Warning: deploy succeeded, but live activity log call failed."
        }
    }
    Write-Host "DEPLOY_OK | Uploaded: $($uploaded.Count)"
    exit 0
}

if ($Action -eq "finish") {
    $uploaded = @(Invoke-ThemeDeploy)

    $commitMsg = if ($Message) { $Message } elseif ($Note) { $Note } else { "به‌روزرسانی سایت" }
    $fullMsg   = "[$Editor] $commitMsg"

    $allChangedFiles = @(Get-GitChangedFiles)
    $commitSha = ""
    $commitUrl = ""

    if ($allChangedFiles.Count -gt 0) {
        Write-Host "Committing and pushing $($allChangedFiles.Count) file(s) to GitHub..."
        git add .
        $commitBody = ""
        if ($ChangesList.Count -gt 0) {
            $bullets = ($ChangesList | ForEach-Object { "- $_" }) -join "`n"
            $commitBody = "`n`n$bullets"
        }
        $msgTmp = [System.IO.Path]::GetTempFileName()
        try {
            [System.IO.File]::WriteAllText($msgTmp, "$fullMsg$commitBody", (New-Object System.Text.UTF8Encoding($false)))
            git commit -F $msgTmp
            if ($LASTEXITCODE -ne 0) {
                throw "git commit failed."
            }
        } finally {
            Remove-Item $msgTmp -Force -ErrorAction SilentlyContinue
        }

        git push origin main
        if ($LASTEXITCODE -ne 0) {
            throw "git push origin main failed."
        }

        $commitSha = (git rev-parse HEAD).Trim()
        if ($commitSha) {
            $commitUrl = "$RepoUrl/commit/$commitSha"
        }
    } else {
        Write-Host "No local Git changes to commit."
    }

    $mergedFiles = @($allChangedFiles + $Files | Where-Object { $_ } | Select-Object -Unique)

    Write-Host "Releasing WordPress editing lock and logging session details..."
    $res = Invoke-TeamApi @{
        action     = "finish"
        editor     = $Editor
        summary    = $commitMsg
        changes    = @($ChangesList.ToArray())
        files      = @($mergedFiles)
        commit_sha = $commitSha
        commit_url = $commitUrl
    }
    if ($res.Code -ne 200) {
        throw "Team unlock API returned HTTP $($res.Code)"
    }
    Write-Host "SESSION_FINISHED | Editor: $Editor | Commit: $commitUrl | Summary: $commitMsg"
    exit 0
}
