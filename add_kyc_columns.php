<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

try {
    if (!Schema::hasColumn('agencies', 'registered_name')) {
        Schema::table('agencies', function (Blueprint $table) {
            $table->string('registered_name')->nullable()->after('name');
            $table->string('entity_type')->nullable()->after('registered_name');
            $table->string('gst_number', 15)->nullable()->after('entity_type');
            $table->string('pan_number', 10)->nullable()->after('gst_number');
            $table->string('registration_number')->nullable()->after('pan_number');
            $table->date('incorporation_date')->nullable()->after('registration_number');
            $table->text('registered_address')->nullable()->after('incorporation_date');
            $table->string('signatory_name')->nullable()->after('registered_address');
            $table->string('signatory_designation')->nullable()->after('signatory_name');
            $table->string('designation')->nullable()->after('signatory_designation');
        });
        echo "✓ Added KYC columns to agencies table\n";
    } else {
        echo "✓ KYC columns already exist\n";
    }
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}
