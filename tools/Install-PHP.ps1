# Run from a normal PowerShell 7 session on Windows.
[CmdletBinding()]
param([string]$ComposerPhar)
$ErrorActionPreference = 'Stop'
Push-Location (Join-Path $PSScriptRoot '..')
$previousPackages = $env:APP_PACKAGES_CACHE
$previousServices = $env:APP_SERVICES_CACHE
try {
    # Some sync folders allow file writes but fail PHP's directory permission probe.
    $cache = New-Item -ItemType Directory -Path (Join-Path ([IO.Path]::GetTempPath()) ([guid]::NewGuid().ToString()))
    $relative = [IO.Path]::GetRelativePath($PWD.Path, $cache.FullName)
    if ([IO.Path]::IsPathRooted($relative)) { throw 'Place the project on the same drive as Windows Temp or use composer install in a writable local directory.' }
    $env:APP_PACKAGES_CACHE = Join-Path $relative 'packages.php'
    $env:APP_SERVICES_CACHE = Join-Path $relative 'services.php'
    if ($ComposerPhar) { php $ComposerPhar install --prefer-dist --no-interaction }
    else { composer install --prefer-dist --no-interaction }
    if ($LASTEXITCODE -ne 0) { throw 'Composer installation failed.' }
    foreach ($name in 'packages.php', 'services.php') {
        Copy-Item -LiteralPath (Join-Path $cache.FullName $name) -Destination (Join-Path 'bootstrap/cache' $name)
    }
    foreach ($name in 'packages.php', 'services.php') {
        Remove-Item -LiteralPath (Join-Path $cache.FullName $name)
    }
    if (!(Get-ChildItem -LiteralPath $cache.FullName -Force)) { [IO.Directory]::Delete($cache.FullName) }
} finally {
    $env:APP_PACKAGES_CACHE = $previousPackages
    $env:APP_SERVICES_CACHE = $previousServices
    Pop-Location
}
