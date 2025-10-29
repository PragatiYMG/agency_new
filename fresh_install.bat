@echo off
cd /d c:\xampp\htdocs
echo Creating fresh Laravel installation...
c:\xampp\php\php.exe c:\xampp\php\composer.phar create-project laravel/laravel ann_temp
echo.
echo Moving files...
xcopy ann_temp\* ann\ /E /H /Y
rmdir /S /Q ann_temp
echo.
echo Installation complete!
pause
