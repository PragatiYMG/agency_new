@echo off
cd /d c:\xampp\htdocs\ann
echo Checking Filament version...
c:\xampp\php\php.exe c:\xampp\php\composer.phar show filament/filament
pause
