<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

try {
    if (!Schema::hasColumn('subscription_plans', 'is_active')) {
        Schema::table('subscription_plans', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('sort_order');
        });
        echo "✓ Added is_active column to subscription_plans table\n";
    } else {
        echo "✓ is_active column already exists\n";
    }
    
    echo "\nDone! You can now enable/disable plans from the admin panel.\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
