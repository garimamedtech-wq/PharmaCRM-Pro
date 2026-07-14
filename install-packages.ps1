# Install required Laravel packages for PharmaCRM
# Run this script in the backend directory after Laravel is installed

cd "C:\Users\sspsb\backend"

Write-Host "Installing Laravel packages..." -ForegroundColor Green

# Define packages to install
$packages = @(
    "laravel/sanctum",
    "maatwebsite/excel",
    "spatie/laravel-permission",
    "barryvdh/laravel-dompdf"
)

# Install each package
foreach ($package in $packages) {
    Write-Host "Installing $package..." -ForegroundColor Cyan
    & "C:\Users\sspsb\php\php.exe" "C:\Users\sspsb\composer\composer.phar" require $package
    
    if ($LASTEXITCODE -eq 0) {
        Write-Host "$package installed successfully" -ForegroundColor Green
    } else {
        Write-Host "Error installing $package" -ForegroundColor Red
    }
}

Write-Host "`nAll packages installed successfully!" -ForegroundColor Green
Write-Host "`nPublish package assets:" -ForegroundColor Yellow
Write-Host "php artisan vendor:publish --provider='Laravel\Sanctum\SanctumServiceProvider'" -ForegroundColor White
Write-Host "php artisan vendor:publish --provider='Spatie\Permission\PermissionServiceProvider'" -ForegroundColor White
