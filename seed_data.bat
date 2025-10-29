@echo off
cd /d c:\xampp\htdocs\ann
echo Seeding database...
c:\xampp\php\php.exe artisan db:seed
pause
