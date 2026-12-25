$ErrorActionPreference = 'Stop'
Push-Location $PSScriptRoot
try {
    # Compose gives process variables priority over the demo's isolated settings.
    if ($env:DB_PASSWORD -or $env:APP_PORT -or $env:APP_IMAGES) {
        throw 'Run in a shell without DB_PASSWORD, APP_PORT or APP_IMAGES overrides.'
    }
    if (-not (Test-Path -LiteralPath '.env.demo')) {
        @(
            'APP_PORT=8081'
            'APP_IMAGES=./.demo-images'
            "DB_PASSWORD=$([guid]::NewGuid().ToString('N'))"
            "DEMO_PASSWORD=$([guid]::NewGuid().ToString('N').Substring(0, 16))"
        ) | Set-Content -LiteralPath '.env.demo' -Encoding ascii
    }
    if (-not (Test-Path -LiteralPath '.demo-images')) {
        Copy-Item -LiteralPath './public/images' -Destination './.demo-images' -Recurse
    }

    $compose = @('compose', '--env-file', '.env.demo', '-p', 'filmreview-demo')
    docker @compose up --build -d --wait
    if ($LASTEXITCODE -ne 0) { throw 'Could not start the demo containers.' }
    docker @compose exec -T web php database/demo.php
    if ($LASTEXITCODE -ne 0) { throw 'Could not load the demo accounts.' }

    Write-Host 'Open http://127.0.0.1:8081/ and sign in as demo_admin or demo_member.'
    Write-Host 'Find DEMO_PASSWORD in the local .env.demo file.'
} finally {
    Pop-Location
}
