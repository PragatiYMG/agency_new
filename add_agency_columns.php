<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

try {
    // Add missing columns to agencies table
    if (!Schema::hasColumn('agencies', 'name')) {
        DB::statement('ALTER TABLE agencies ADD COLUMN name VARCHAR(255) AFTER user_id');
        echo "✓ Added name column\n";
    }
    
    if (!Schema::hasColumn('agencies', 'email')) {
        DB::statement('ALTER TABLE agencies ADD COLUMN email VARCHAR(255) AFTER name');
        echo "✓ Added email column\n";
    }
    
    if (!Schema::hasColumn('agencies', 'phone')) {
        DB::statement('ALTER TABLE agencies ADD COLUMN phone VARCHAR(50) AFTER email');
        echo "✓ Added phone column\n";
    }
    
    if (!Schema::hasColumn('agencies', 'designation')) {
        DB::statement('ALTER TABLE agencies ADD COLUMN designation VARCHAR(255) AFTER phone');
        echo "✓ Added designation column\n";
    }
    
    echo "\nAll columns added successfully!\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
