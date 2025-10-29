@echo off
cd /d c:\xampp\htdocs\ann
c:\xampp\php\php.exe artisan key:generate
c:\xampp\php\php.exe artisan storage:link
c:\xampp\php\php.exe artisan migrate
pause
