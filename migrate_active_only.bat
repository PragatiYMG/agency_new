@echo off
cd /d c:\xampp\htdocs\ann
echo Adding is_active columns...
c:\xampp\php\php.exe artisan migrate --path=database/migrations/2024_01_01_000021_add_is_active_columns.php
echo.
echo Done! You can now enable/disable and delete items from admin panel.
pause
