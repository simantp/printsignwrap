# Local Server Launcher for XAMPP
$phpExe = "C:\xampp\php\php.exe"
$baseDir = "C:\Users\siman\.gemini\antigravity\scratch\omnimark-deployment"

Clear-Host
Write-Host "=============================================" -ForegroundColor Cyan
Write-Host "   OMNIMARK LOCAL PHP/MYSQL SERVER RUNNER" -ForegroundColor Cyan
Write-Host "=============================================" -ForegroundColor Cyan
Write-Host ""

# 1. Check if XAMPP PHP is present
if (!(Test-Path $phpExe)) {
    Write-Error "XAMPP PHP was not found at $phpExe. Please ensure XAMPP is installed."
    Exit
}

# 2. Try to run database migrations
Write-Host "Running database migrations..." -ForegroundColor Yellow
$migrationResult = & $phpExe "$baseDir\database\migrate.php" 2>&1

if ($migrationResult -like "*actively refused it*") {
    Write-Host ""
    Write-Host "--------------------------------------------------------" -ForegroundColor Red
    Write-Host "  DATABASE CONNECTION ERROR: MySQL is turned off!" -ForegroundColor Red
    Write-Host "--------------------------------------------------------" -ForegroundColor Red
    Write-Host "Please do the following:"
    Write-Host "1. Open your XAMPP Control Panel application."
    Write-Host "2. Click the 'Start' button next to 'MySQL' to turn it on."
    Write-Host "3. Run this script again."
    Write-Host ""
    Exit
} elseif ($migrationResult -like "*Database Migration Error*") {
    Write-Host "Migration failed: $migrationResult" -ForegroundColor Red
    Exit
} else {
    Write-Host $migrationResult -ForegroundColor Green
}

# 3. Start local PHP development server
Write-Host "Starting local web server on http://localhost:8080 ..." -ForegroundColor Yellow
Write-Host "Press Ctrl+C to stop the server." -ForegroundColor Cyan
Write-Host ""
& $phpExe -S localhost:8080 -t "$baseDir\public"
