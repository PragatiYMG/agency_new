@echo off
cd /d c:\xampp\htdocs\ann
echo Seeding Agency Service Categories...
echo This will add:
echo - 7 Main Categories (Design, Software Development, Marketing, Advertising, PR, Creative, Photo and Video)
echo - 70 Subcategories (10 per category)
echo.
c:\xampp\php\php.exe artisan db:seed --class=AgencyServiceCategorySeeder
echo.
echo Seeding complete!
pause
