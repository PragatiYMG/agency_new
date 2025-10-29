<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Settings are stored as key-value pairs, no need to add columns
    }

    public function down(): void
    {
        // No columns to drop
    }
};
