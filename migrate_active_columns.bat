@echo off
cd /d c:\xampp\htdocs\ann
echo Adding is_active columns...
c:\xampp\php\php.exe artisan migrate
echo.
echo Done! You can now enable/disable and delete items from admin panel.
pause
