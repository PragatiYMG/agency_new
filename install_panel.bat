@echo off
cd /d c:\xampp\htdocs\ann
echo Installing Filament panel...
c:\xampp\php\php.exe artisan filament:install --panels
echo.
echo Clearing cache...
c:\xampp\php\php.exe artisan config:clear
c:\xampp\php\php.exe artisan cache:clear
c:\xampp\php\php.exe artisan route:clear
c:\xampp\php\php.exe artisan view:clear
pause
