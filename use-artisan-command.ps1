Set-Alias -Name artisan -Value (Join-Path $PSScriptRoot 'artisan.cmd') -Scope Global
Write-Host 'Ready. Run: artisan serve'
