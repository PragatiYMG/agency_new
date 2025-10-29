@echo off
cd /d c:\xampp\htdocs\ann
echo Adding description columns to categories and subcategories tables...
c:\xampp\php\php.exe artisan migrate:refresh --path=database/migrations/2024_01_01_000018_add_description_to_categories.php
c:\xampp\php\php.exe artisan migrate:refresh --path=database/migrations/2024_01_01_000019_add_description_to_subcategories.php
echo.
echo Columns added!
pause
