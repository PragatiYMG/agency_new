@echo off
echo Creating database...
c:\xampp\php\php.exe create_db.php
echo.
echo Generating application key...
c:\xampp\php\php.exe artisan key:generate
echo.
echo Creating storage link...
c:\xampp\php\php.exe artisan storage:link
echo.
echo Running migrations...
c:\xampp\php\php.exe artisan migrate
echo.
echo Setup complete!
pause
