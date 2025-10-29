@echo off
cd /d c:\xampp\htdocs\ann
echo Removing Filament...
c:\xampp\php\php.exe c:\xampp\php\composer.phar remove filament/filament
echo.
echo Reinstalling Filament...
c:\xampp\php\php.exe c:\xampp\php\composer.phar require filament/filament:"^3.2"
echo.
echo Installing panel...
c:\xampp\php\php.exe artisan filament:install --panels
echo.
echo Clearing cache...
c:\xampp\php\php.exe artisan config:clear
c:\xampp\php\php.exe artisan cache:clear
c:\xampp\php\php.exe artisan route:clear
c:\xampp\php\php.exe artisan view:clear
pause
