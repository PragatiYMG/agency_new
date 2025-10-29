@echo off
cd /d c:\xampp\htdocs\ann
echo Running settings migration...
c:\xampp\php\php.exe artisan migrate
echo.
echo Done! Access settings at: http://127.0.0.1:8000/admin/settings
pause
