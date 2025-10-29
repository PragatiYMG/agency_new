<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

try {
    // Drop name column if exists and add new columns
    if (Schema::hasColumn('customers', 'name')) {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn(['name', 'company', 'contact_info']);
        });
    }
    
    Schema::table('customers', function (Blueprint $table) {
        if (!Schema::hasColumn('customers', 'company_name')) {
            $table->string('company_name')->nullable()->after('user_id');
        }
        if (!Schema::hasColumn('customers', 'phone')) {
            $table->string('phone', 20)->nullable()->after('company_name');
        }
        if (!Schema::hasColumn('customers', 'industry_id')) {
            $table->foreignId('industry_id')->nullable()->after('phone')->constrained();
        }
    });
    
    echo "✓ Fixed customers table structure\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
