@echo off
cd /d c:\xampp\htdocs\ann
echo Fixing agency constraints...
c:\xampp\php\php.exe fix_agency_constraints.php
echo.
echo Seeding agencies for all categories and locations...
c:\xampp\php\php.exe seed_agencies.php
echo.
pause
