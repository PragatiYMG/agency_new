@echo off
cd /d c:\xampp\htdocs\ann
echo Seeding matches and reviews...
c:\xampp\php\php.exe artisan db:seed --class=MatchReviewSeeder
pause
