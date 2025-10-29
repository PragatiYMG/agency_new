@echo off
cd /d c:\xampp\htdocs\ann
echo Creating database...
c:\xampp\php\php.exe create_db.php
echo.
echo Running migrations...
c:\xampp\php\php.exe artisan migrate
pause
