param(
    [string]$Wamp = 'C:\wamp64'
)

$ErrorActionPreference = 'Stop'
$project = $PSScriptRoot
$database = Join-Path $project '.joomla-db'
$site = Join-Path $project 'joomla'
$php = Join-Path $Wamp 'bin\php\php8.3.28\php.exe'
$maria = Join-Path $Wamp 'bin\mariadb\mariadb11.4.9\bin\mariadbd.exe'

foreach ($path in @($database, (Join-Path $site 'configuration.php'), $php, $maria)) {
    if (-not (Test-Path -LiteralPath $path)) { throw "Required path is missing: $path" }
}

function Test-LocalPort([int]$port) {
    $client = [Net.Sockets.TcpClient]::new()
    try {
        $client.Connect('127.0.0.1', $port)
        return $true
    } catch [Net.Sockets.SocketException] {
        return $false
    } finally {
        $client.Dispose()
    }
}

if (-not (Test-LocalPort 3318)) {
    Start-Process $maria -WindowStyle Hidden -ArgumentList @(
        '--no-defaults', ('--datadir="' + $database + '"'), '--port=3318',
        '--bind-address=127.0.0.1', ('--log-error="' + (Join-Path $database 'server.log') + '"')
    )
    for ($attempt = 0; $attempt -lt 20 -and -not (Test-LocalPort 3318); $attempt++) {
        Start-Sleep -Milliseconds 500
    }
    if (-not (Test-LocalPort 3318)) { throw 'The local database did not start. See .joomla-db/server.log.' }
}

if (-not (Test-LocalPort 8091)) {
    $env:XDEBUG_MODE = 'off'
    Start-Process $php -WindowStyle Hidden -WorkingDirectory $project -ArgumentList @('-S', '127.0.0.1:8091', '-t', 'joomla') -RedirectStandardError (Join-Path $database 'php.log')
}

Write-Output 'TFT Field Guide is available at http://127.0.0.1:8091/'
