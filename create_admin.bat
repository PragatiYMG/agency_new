@echo off
cd /d c:\xampp\htdocs\ann
echo Creating admin user...
c:\xampp\php\php.exe artisan make:filament-user
pause
