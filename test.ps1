$ErrorActionPreference = 'Stop'
$previousPassword = $env:DB_PASSWORD
$env:DB_PASSWORD = [guid]::NewGuid().ToString('N')
$project = "filmreview-tests-$([guid]::NewGuid().ToString('N').Substring(0,8))"
$compose = @('compose', '-p', $project, '-f', 'compose.yaml', '-f', 'compose.test.yaml')
Push-Location $PSScriptRoot
try {
    docker @compose up --build -d --wait
    if ($LASTEXITCODE -ne 0) { throw 'The test containers could not start.' }
    docker @compose exec -T web sh -c 'find app config database public tests -name "*.php" -print0 | xargs -0 php -l'
    if ($LASTEXITCODE -ne 0) { throw 'PHP syntax check failed.' }
    docker @compose exec -T web /tools/vendor/bin/phpunit --fail-on-skipped
    if ($LASTEXITCODE -ne 0) { throw 'PHPUnit failed.' }
} finally {
    docker @compose down --volumes --rmi local
    $env:DB_PASSWORD = $previousPassword
    Pop-Location
}
