@echo off
cd /d c:\xampp\htdocs\ann
echo Starting Laravel development server...
echo Access at: http://127.0.0.1:8000/admin/login
echo.
c:\xampp\php\php.exe artisan serve
