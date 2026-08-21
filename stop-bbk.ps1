$ErrorActionPreference = 'Stop'

$port = 8088
$connections = Get-NetTCPConnection -LocalPort $port -ErrorAction SilentlyContinue
if (-not $connections) {
    Write-Host "No BBK server is running on port $port"
    exit 0
}

foreach ($connection in $connections) {
    $process = Get-Process -Id $connection.OwningProcess -ErrorAction SilentlyContinue
    if ($process) {
        Stop-Process -Id $process.Id -Force
    }
}

Write-Host "Stopped the BBK PHP server on port $port"
