@echo off
cd /d c:\xampp\htdocs\ann
echo Upgrading Filament...
c:\xampp\php\php.exe artisan filament:upgrade
echo.
echo Clearing caches...
c:\xampp\php\php.exe artisan optimize:clear
pause
