$ErrorActionPreference = 'Stop'

$root = Split-Path -Parent $PSScriptRoot
Set-Location $root

Write-Host '1) Importing free demo assets...'
powershell -NoProfile -ExecutionPolicy Bypass -File "$PSScriptRoot\import-free-demo-assets.ps1"

Write-Host '2) Running DemoShowcaseSeeder...'
php artisan db:seed --class=DemoShowcaseSeeder --no-interaction

Write-Host 'Done. Marketplace demo data is ready.'
