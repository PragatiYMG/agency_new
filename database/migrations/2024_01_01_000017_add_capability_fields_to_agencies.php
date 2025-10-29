<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agencies', function (Blueprint $table) {
            $table->json('service_categories')->nullable()->after('services_offered');
            $table->json('tech_capabilities')->nullable()->after('service_categories');
            $table->json('industry_capabilities')->nullable()->after('tech_capabilities');
            $table->json('tech_stack')->nullable()->after('industry_capabilities');
            $table->json('business_functions')->nullable()->after('tech_stack');
        });
    }

    public function down(): void
    {
        Schema::table('agencies', function (Blueprint $table) {
            $table->dropColumn(['service_categories', 'tech_capabilities', 'industry_capabilities', 'tech_stack', 'business_functions']);
        });
    }
};
