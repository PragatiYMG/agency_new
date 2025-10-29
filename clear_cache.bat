@echo off
cd /d c:\xampp\htdocs\ann
echo Clearing view cache...
c:\xampp\php\php.exe artisan view:clear
c:\xampp\php\php.exe artisan cache:clear
c:\xampp\php\php.exe artisan config:clear
echo.
echo Cache cleared!
pause
