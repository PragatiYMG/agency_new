@echo off
cd /d c:\xampp\htdocs\ann
echo Installing Filament...
c:\xampp\php\php.exe c:\xampp\php\composer.phar require filament/filament:"^3.0"
echo.
echo Installing Filament panel...
c:\xampp\php\php.exe artisan filament:install --panels
pause
