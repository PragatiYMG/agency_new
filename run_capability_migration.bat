@echo off
cd /d c:\xampp\htdocs\ann
echo Running capability fields migration...
c:\xampp\php\php.exe artisan migrate
pause
