@echo off
cd /d c:\xampp\htdocs\ann
echo Seeding agency capabilities...
c:\xampp\php\php.exe artisan db:seed --class=AgencyCapabilitiesSeeder
pause
