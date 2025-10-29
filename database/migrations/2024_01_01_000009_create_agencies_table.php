<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agencies', function (Blueprint $table) {
            $table->foreignId('id')->primary()->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignId('industry_id')->nullable()->constrained();
            $table->foreignId('function_id')->nullable()->constrained();
            $table->foreignId('category_id')->nullable()->constrained();
            $table->foreignId('subcategory_id')->nullable()->constrained();
            $table->foreignId('location_id')->nullable()->constrained();
            $table->json('contact_info')->nullable();
            $table->text('services_offered')->nullable();
            $table->string('logo_path')->nullable();
            $table->boolean('is_approved')->default(false);
            $table->year('founded_year')->nullable();
            $table->string('company_size', 50)->nullable();
            $table->integer('years_experience')->nullable();
            $table->json('certifications')->nullable();
            $table->json('key_statistics')->nullable();
            $table->json('team_info')->nullable();
            $table->json('service_capabilities')->nullable();
            $table->json('quality_assurance')->nullable();
            $table->json('business_info')->nullable();
            $table->json('social_media')->nullable();
            $table->json('awards_recognitions')->nullable();
            $table->json('marquee_clients')->nullable();
            $table->json('client_success_stories')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agencies');
    }
};
