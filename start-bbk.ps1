$ErrorActionPreference = 'Stop'

Set-Location $PSScriptRoot
$port = 8088

$existing = Get-NetTCPConnection -LocalPort $port -ErrorAction SilentlyContinue
if ($existing) {
    Write-Host "BBK is already running at http://127.0.0.1:$port"
    exit 0
}

$phpPath = (Get-Command php -ErrorAction Stop).Source
Start-Process -FilePath $phpPath -ArgumentList @('-S', "127.0.0.1:$port", '-t', 'public') -WorkingDirectory $PSScriptRoot
Write-Host "Started BBK at http://127.0.0.1:$port"
