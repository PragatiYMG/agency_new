<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

try {
    if (!Schema::hasColumn('agencies', 'user_id')) {
        Schema::table('agencies', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->onDelete('cascade');
        });
        echo "✓ Added user_id column to agencies table\n";
    } else {
        echo "✓ user_id column already exists in agencies table\n";
    }
    
    if (!Schema::hasColumn('customers', 'user_id')) {
        Schema::table('customers', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->onDelete('cascade');
        });
        echo "✓ Added user_id column to customers table\n";
    } else {
        echo "✓ user_id column already exists in customers table\n";
    }
    
    echo "\nDone!\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
