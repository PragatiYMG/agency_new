@echo off
cd /d c:\xampp\htdocs\ann
echo Creating models and migrations...
c:\xampp\php\php.exe artisan make:model Industry -m
c:\xampp\php\php.exe artisan make:model Function -m
c:\xampp\php\php.exe artisan make:model Category -m
c:\xampp\php\php.exe artisan make:model Subcategory -m
c:\xampp\php\php.exe artisan make:model Location -m
c:\xampp\php\php.exe artisan make:model Agency -m
c:\xampp\php\php.exe artisan make:model Customer -m
c:\xampp\php\php.exe artisan make:model Requirement -m
c:\xampp\php\php.exe artisan make:model Match -m
c:\xampp\php\php.exe artisan make:model Review -m
c:\xampp\php\php.exe artisan make:model AgencyPortfolio -m
c:\xampp\php\php.exe artisan make:model Setting -m
pause
