@echo off
cd /d c:\xampp\htdocs\ann
echo Creating test users...
c:\xampp\php\php.exe create_test_users.php
echo.
pause
