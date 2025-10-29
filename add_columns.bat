@echo off
cd /d c:\xampp\htdocs\ann
echo Adding description column to subcategories table...
c:\xampp\php\php.exe add_columns_direct.php
pause
