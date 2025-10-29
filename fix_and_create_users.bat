@echo off
cd /d c:\xampp\htdocs\ann
echo Fixing auto-increment...
c:\xampp\php\php.exe fix_auto_increment.php
echo.
echo Adding customer columns...
c:\xampp\php\php.exe add_customer_columns.php
echo.
echo Creating test users...
c:\xampp\php\php.exe create_test_users.php
echo.
pause
