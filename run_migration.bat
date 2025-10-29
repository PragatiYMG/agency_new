@echo off
cd /d c:\xampp\htdocs\ann
echo Creating subscription tables and plans...
c:\xampp\php\php.exe create_subscription_tables.php
pause
