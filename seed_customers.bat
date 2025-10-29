@echo off
cd /d c:\xampp\htdocs\ann
echo Seeding customers and requirements...
c:\xampp\php\php.exe artisan db:seed --class=CustomerRequirementSeeder
pause
