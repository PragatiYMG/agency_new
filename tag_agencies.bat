@echo off
cd /d c:\xampp\htdocs\ann
php artisan db:seed --class=AgencyCapabilitiesSeeder
pause
