param(
    [Parameter(Mandatory = $true)]
    [ValidateSet("status", "start", "log", "deploy", "finish")]
    [string]$Action,

    [string]$Editor = "",
    [string]$Note = "",
    [string]$Message = "",
    [string[]]$Changes = @(),
    [string]$ChangesFile = "",
    [string]$MessageFile = "",
    [string[]]$Files = @(),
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
$ApiUrl   = "https://siteahvaz.ir/wp-json/ahvazsite/v1/team-lock"
$RepoUrl  = "https://github.com/tcmamin/siteahvaz"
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
