@echo off
cd /d c:\xampp\htdocs\ann
echo Seeding software products...
c:\xampp\php\php.exe artisan db:seed --class=SoftwareProductSeeder
pause
