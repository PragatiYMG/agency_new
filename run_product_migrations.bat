@echo off
cd /d c:\xampp\htdocs\ann
echo Running software products migrations...
c:\xampp\php\php.exe artisan migrate
pause
