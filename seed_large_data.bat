@echo off
cd /d c:\xampp\htdocs\ann
echo Seeding 50 agencies, 50 products, and Indian cities...
c:\xampp\php\php.exe artisan db:seed --class=LargeDataSeeder
pause
