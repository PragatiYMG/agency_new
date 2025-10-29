<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'data_manager', 'agency', 'customer'])->default('customer')->after('id');
            $table->json('profile_data')->nullable()->after('password');
            $table->boolean('is_active')->default(true)->after('profile_data');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'profile_data', 'is_active']);
        });
    }
};
