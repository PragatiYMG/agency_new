@echo off
cd /d c:\xampp\htdocs\ann
echo Migrating sessions table...
c:\xampp\php\php.exe artisan session:table
c:\xampp\php\php.exe artisan migrate
echo.
echo Clearing all caches...
c:\xampp\php\php.exe artisan config:clear
c:\xampp\php\php.exe artisan cache:clear
c:\xampp\php\php.exe artisan route:clear
c:\xampp\php\php.exe artisan view:clear
pause
