@echo off
cd /d c:\xampp\htdocs\ann
echo Updating Filament to latest version...
c:\xampp\php\php.exe c:\xampp\php\composer.phar update filament/filament
echo.
echo Publishing assets...
c:\xampp\php\php.exe artisan filament:assets
echo.
echo Clearing caches...
c:\xampp\php\php.exe artisan optimize:clear
pause
