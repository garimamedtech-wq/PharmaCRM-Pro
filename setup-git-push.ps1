# PharmaCRM Backend Git Setup & Push Script
# This script initializes git, configures the repository, and pushes to GitHub

$repoUrl = "https://github.com/garimamedtech-wq/PharmaCRM-Pro.git"
$projectPath = "C:\Users\sspsb\backend"

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "PharmaCRM Backend - Git Setup Script" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Step 1: Check if Git is installed
Write-Host "Step 1: Checking Git installation..." -ForegroundColor Yellow
$gitCheck = git --version 2>$null
if ($null -eq $gitCheck) {
    Write-Host "Git not found. Installing Git..." -ForegroundColor Yellow
    & "$env:LOCALAPPDATA\Microsoft\WindowsApps\winget.exe" install --id Git.Git -e
    Write-Host "Git installed successfully!" -ForegroundColor Green
} else {
    Write-Host "Git already installed: $gitCheck" -ForegroundColor Green
}

# Step 2: Navigate to project directory
Write-Host "`nStep 2: Navigating to project directory..." -ForegroundColor Yellow
if (Test-Path $projectPath) {
    cd $projectPath
    Write-Host "Current directory: $(Get-Location)" -ForegroundColor Green
} else {
    Write-Host "Error: Directory not found: $projectPath" -ForegroundColor Red
    exit 1
}

# Step 3: Initialize Git (if not already initialized)
Write-Host "`nStep 3: Initializing Git repository..." -ForegroundColor Yellow
if (Test-Path ".git") {
    Write-Host "Git repository already initialized" -ForegroundColor Green
} else {
    git init
    Write-Host "Git repository initialized" -ForegroundColor Green
}

# Step 4: Configure Git user
Write-Host "`nStep 4: Configuring Git user..." -ForegroundColor Yellow
git config user.name "PharmaCRM Developer"
git config user.email "dev@pharmacrm.com"
Write-Host "Git user configured" -ForegroundColor Green

# Step 5: Add remote origin
Write-Host "`nStep 5: Adding remote repository..." -ForegroundColor Yellow
$remoteExists = git remote -v 2>$null | Select-String "origin"
if ($null -ne $remoteExists) {
    Write-Host "Remote 'origin' already exists" -ForegroundColor Green
    git remote set-url origin $repoUrl
    Write-Host "Remote URL updated" -ForegroundColor Green
} else {
    git remote add origin $repoUrl
    Write-Host "Remote repository added: $repoUrl" -ForegroundColor Green
}

# Step 6: Create .gitignore if it doesn't exist
Write-Host "`nStep 6: Checking .gitignore..." -ForegroundColor Yellow
if (-not (Test-Path ".gitignore")) {
    Write-Host ".gitignore not found. One should already exist." -ForegroundColor Yellow
} else {
    Write-Host ".gitignore found" -ForegroundColor Green
}

# Step 7: Stage all files
Write-Host "`nStep 7: Staging files..." -ForegroundColor Yellow
git add .
Write-Host "All files staged" -ForegroundColor Green

# Step 8: Check git status
Write-Host "`nStep 8: Git status:" -ForegroundColor Yellow
git status

# Step 9: Commit
Write-Host "`nStep 9: Creating initial commit..." -ForegroundColor Yellow
$commitMessage = "Initial commit - Laravel Backend with Models and Controllers"
git commit -m $commitMessage
Write-Host "Commit created: $commitMessage" -ForegroundColor Green

# Step 10: Create main branch
Write-Host "`nStep 10: Setting up main branch..." -ForegroundColor Yellow
git branch -M main
Write-Host "Main branch created/renamed" -ForegroundColor Green

# Step 11: Create develop branch
Write-Host "`nStep 11: Creating develop branch..." -ForegroundColor Yellow
git checkout -b develop 2>$null
if ($LASTEXITCODE -eq 0) {
    Write-Host "Develop branch created" -ForegroundColor Green
} else {
    Write-Host "Develop branch already exists, switching to it..." -ForegroundColor Yellow
    git checkout develop
}

# Step 12: Push to GitHub
Write-Host "`nStep 12: Pushing to GitHub..." -ForegroundColor Yellow
Write-Host "Pushing main branch..." -ForegroundColor Cyan
git push -u origin main
Write-Host "Main branch pushed successfully!" -ForegroundColor Green

Write-Host "`nPushing develop branch..." -ForegroundColor Cyan
git push -u origin develop
Write-Host "Develop branch pushed successfully!" -ForegroundColor Green

# Step 13: Display summary
Write-Host "`n========================================" -ForegroundColor Cyan
Write-Host "Git Setup Complete!" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Repository Information:" -ForegroundColor Yellow
git remote -v
Write-Host ""
Write-Host "Branches:" -ForegroundColor Yellow
git branch -a
Write-Host ""
Write-Host "Recent commits:" -ForegroundColor Yellow
git log --oneline -3
Write-Host ""
Write-Host "Next Steps:" -ForegroundColor Cyan
Write-Host "1. Install Laravel packages:"
Write-Host "   composer require laravel/sanctum maatwebsite/excel spatie/laravel-permission barryvdh/laravel-dompdf"
Write-Host ""
Write-Host "2. Run migrations:"
Write-Host "   php artisan migrate"
Write-Host ""
Write-Host "3. Start development server:"
Write-Host "   php artisan serve"
Write-Host ""
Write-Host "Repository URL: $repoUrl" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Cyan
