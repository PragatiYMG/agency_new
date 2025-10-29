@echo off
cd /d c:\xampp\htdocs\ann
echo Installing Filament panel...
c:\xampp\php\php.exe artisan filament:install --panels
echo.
echo Creating admin user...
c:\xampp\php\php.exe artisan make:filament-user
pause
