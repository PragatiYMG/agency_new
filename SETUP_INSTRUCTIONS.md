# Laravel + Filament Setup Instructions

## Step 1: Enable PHP intl Extension

1. Open `C:\xampp\php\php.ini` in a text editor
2. Find the line `;extension=intl` (around line 900)
3. Remove the semicolon to uncomment it: `extension=intl`
4. Save the file
5. Restart Apache from XAMPP Control Panel

## Step 2: Install Dependencies

Open Command Prompt and run:

```bash
cd C:\xampp\htdocs\ann
set PATH=C:\xampp\php;%PATH%
php C:\xampp\php\composer.phar install
```

## Step 3: Setup Environment

```bash
copy .env.example .env
php artisan key:generate
```

## Step 4: Create Database

1. Open phpMyAdmin: http://localhost/phpmyadmin
2. Create a new database named `ann_db`
3. Update `.env` file if needed (DB_DATABASE=ann_db)

## Step 5: Run Migrations

```bash
php artisan migrate
```

## Step 6: Install Filament

```bash
php artisan filament:install --panels
```

## Step 7: Create Admin User

```bash
php artisan make:filament-user
```

Follow the prompts to create your admin account.

## Step 8: Access Application

- Frontend: http://localhost/ann/public
- Admin Panel: http://localhost/ann/public/admin

## Troubleshooting

If you get "intl extension missing" error:
- Make sure you uncommented `extension=intl` in php.ini
- Restart Apache
- Run: `php -m | findstr intl` to verify it's enabled

If composer is not found:
- Use full path: `php C:\xampp\php\composer.phar` instead of just `composer`
