@echo off
cd /d c:\xampp\htdocs\ann
echo Running SQL to add description columns...
c:\xampp\mysql\bin\mysql.exe -u root agencynetwork < fix_tables.sql
echo.
echo Done! Now run seed_agency_categories.bat
pause
