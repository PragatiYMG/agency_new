<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('description');
        });

        Schema::table('subcategories', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('name');
        });

        Schema::table('locations', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('country');
        });

        Schema::table('software_products', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('is_featured');
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });

        Schema::table('subcategories', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });

        Schema::table('locations', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });

        Schema::table('software_products', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });
    }
};
