@echo off
cd /d c:\xampp\htdocs\ann
c:\xampp\php\php.exe artisan route:list > routes.txt
echo Routes saved to routes.txt
pause
