@echo off
cd /d c:\xampp\htdocs\ann
echo Adding user_id columns...
c:\xampp\php\php.exe add_user_id_column.php
echo.
echo Creating subscription tables...
c:\xampp\php\php.exe create_subscription_tables.php
echo.
echo Adding KYC columns...
c:\xampp\php\php.exe add_kyc_columns.php
echo.
echo Adding is_active column...
c:\xampp\php\php.exe add_is_active_column.php
echo.
echo Creating test users...
c:\xampp\php\php.exe create_test_users.php
echo.
echo Setup complete! Registration form and test login should now work.
pause
