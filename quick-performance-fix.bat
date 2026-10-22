@echo off
echo ====================================
echo QUICK PERFORMANCE FIX
echo ====================================
echo.

echo Step 1: Clearing all caches...
call php artisan cache:clear
call php artisan config:clear
call php artisan route:clear
call php artisan view:clear
echo ✅ Caches cleared!
echo.

echo Step 2: Running database indexes migration...
call php artisan migrate --force
echo ✅ Indexes added!
echo.

echo Step 3: Optimizing Composer autoloader...
call composer install --optimize-autoloader --classmap-authoritative --no-dev
echo ✅ Autoloader optimized!
echo.

echo Step 4: Rebuilding optimized caches...
call php artisan config:cache
call php artisan route:cache
call php artisan view:cache
echo ✅ Caches rebuilt!
echo.

echo Step 5: Testing performance...
call php tests/test-app-performance.php
echo.

echo ====================================
echo MANUAL STEPS REQUIRED:
echo ====================================
echo.
echo 1. Run PowerShell script to optimize PHP.ini:
echo    .\optimize-php-ini.ps1
echo.
echo 2. Restart Laravel Herd
echo.
echo 3. Test again with: php tests/test-request-profiling.php
echo.
echo ✅ Quick fix completed!
pause
