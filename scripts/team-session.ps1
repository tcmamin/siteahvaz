param(
    [Parameter(Mandatory = $true)]
    [ValidateSet("status", "start", "deploy", "finish")]
    [string]$Action,

    [string]$Editor = "",
    [string]$Note = "",
    [string]$Message = "",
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
$ApiUrl = "https://siteahvaz.ir/wp-json/ahvazsite/v1/team-lock"
$TeamKey = $Cfg["TEAM_SYNC_KEY"]
$FtpServer = $Cfg["FTP_SERVER"]
$FtpUser = $Cfg["FTP_USERNAME"]
$FtpPass = $Cfg["FTP_PASSWORD"]

function Get-TeamStatus {
    $raw = curl.exe -sL "$ApiUrl`?t=$([DateTimeOffset]::UtcNow.ToUnixTimeSeconds())"
    if (-not $raw) {
        throw "Could not reach $ApiUrl"
    }
    return ($raw | ConvertFrom-Json)
}

function Invoke-TeamApi {
    param([hashtable]$Payload)
    $json = $Payload | ConvertTo-Json -Compress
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

function Invoke-ThemeDeploy {
    if (-not $SkipBuild) {
        Write-Host "[1/2] Building Tailwind CSS..."
        npm.cmd run build | Out-Null
        $css = Get-ChildItem "dist\assets\*.css" | Select-Object -First 1
        if ($css) {
            Copy-Item $css.FullName "wordpress-theme\ahvazsite\assets\ahvazsite.css" -Force
        }
    }

    $changed = git status --porcelain -- "wordpress-theme/ahvazsite/" | ForEach-Object {
        $line = $_.Trim()
        if ($line.Length -gt 3) {
            $p = $line.Substring(2).Trim().Trim('"')
            if ($p -match ' -> ') { $p = ($p -split ' -> ')[-1].Trim('"') }
            $p
        }
    } | Where-Object { $_ -and (Test-Path $_) } | Select-Object -Unique

    if (-not $changed -or $changed.Count -eq 0) {
        Write-Host "No modified theme files to upload via FTPS."
        return @()
    }

    Write-Host "[2/2] Uploading $($changed.Count) changed file(s) via FTPS..."
    foreach ($rel in $changed) {
        $norm = $rel.Replace("\", "/")
        $remoteRel = $norm -replace "^wordpress-theme/ahvazsite/", ""
        $url = "ftp://$FtpServer/wp-content/themes/ahvazsite/$remoteRel"
        Write-Host "  -> $remoteRel"
        curl.exe --ssl-reqd --ftp-pasv -k --ftp-create-dirs --silent --show-error --fail --user "${FtpUser}:${FtpPass}" -T $norm $url
        if ($LASTEXITCODE -ne 0) {
            throw "FTPS upload failed for $norm"
        }
    }
    return $changed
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
        note   = $Note
        force  = [bool]$Force
    }
    if ($res.Code -ne 200) {
        throw "Team lock API returned HTTP $($res.Code): $($res.Body | ConvertTo-Json -Compress)"
    }
    Write-Host "SESSION_STARTED | Editor: $Editor | Started: $($res.Body.started_at)"
    exit 0
}

if ($Action -eq "deploy") {
    $uploaded = Invoke-ThemeDeploy
    Write-Host "DEPLOY_OK | Uploaded: $($uploaded.Count)"
    exit 0
}

if ($Action -eq "finish") {
    $uploaded = Invoke-ThemeDeploy

    $commitMsg = if ($Message) { $Message } elseif ($Note) { $Note } else { "به‌روزرسانی سایت" }
    $fullMsg = "[$Editor] $commitMsg"

    $pending = git status --porcelain
    if ($pending) {
        Write-Host "Committing and pushing changes to GitHub..."
        git add .
        git commit -m $fullMsg
        if ($LASTEXITCODE -ne 0) {
            throw "git commit failed."
        }
        git push origin main
        if ($LASTEXITCODE -ne 0) {
            throw "git push origin main failed."
        }
    } else {
        Write-Host "No local Git changes to commit."
    }

    Write-Host "Releasing WordPress editing lock and logging session..."
    $res = Invoke-TeamApi @{
        action  = "finish"
        editor  = $Editor
        summary = $commitMsg
    }
    if ($res.Code -ne 200) {
        throw "Team unlock API returned HTTP $($res.Code)"
    }
    Write-Host "SESSION_FINISHED | Editor: $Editor | Summary: $commitMsg"
    exit 0
}
