<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    // Drop the incorrect foreign key constraint
    DB::statement('ALTER TABLE agencies DROP FOREIGN KEY agencies_id_foreign');
    echo "✓ Removed agencies_id_foreign constraint\n";
    
    echo "\nDone!\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
