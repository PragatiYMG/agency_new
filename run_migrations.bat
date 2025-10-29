@echo off
cd /d c:\xampp\htdocs\ann
echo Running migrations...
c:\xampp\php\php.exe artisan migrate
pause
