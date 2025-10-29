@echo off
cd /d c:\xampp\htdocs\ann
echo Seeding comprehensive data...
echo This will add:
echo - 50 Industries
echo - 50 Software Categories
echo - 500 Software Products (10 per category)
echo - 50 Agencies (mapped to industries)
echo.
echo Please wait, this may take a few minutes...
c:\xampp\php\php.exe artisan db:seed --class=ComprehensiveDataSeeder
echo.
echo Seeding complete!
pause
