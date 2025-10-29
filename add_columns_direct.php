<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    // Add description to subcategories
    DB::statement('ALTER TABLE `subcategories` ADD COLUMN `description` TEXT NULL AFTER `name`');
    echo "✓ Added description column to subcategories table\n";
} catch (Exception $e) {
    if (strpos($e->getMessage(), 'Duplicate column') !== false) {
        echo "✓ Description column already exists in subcategories table\n";
    } else {
        echo "✗ Error: " . $e->getMessage() . "\n";
    }
}

echo "\nDone! Now run seed_agency_categories.bat\n";
