<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    // Fix agencies table
    DB::statement('ALTER TABLE agencies MODIFY COLUMN id BIGINT UNSIGNED AUTO_INCREMENT');
    echo "✓ Fixed agencies.id to auto-increment\n";
    
    // Fix customers table
    DB::statement('ALTER TABLE customers MODIFY COLUMN id BIGINT UNSIGNED AUTO_INCREMENT');
    echo "✓ Fixed customers.id to auto-increment\n";
    
    echo "\nDone!\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
