@echo off
echo ====================================
echo IT Ticketing Queue Worker
echo ====================================
echo.
echo Starting queue worker for email notifications...
echo Press Ctrl+C to stop
echo.
php artisan queue:work --queue=emails,default --tries=3 --timeout=300
