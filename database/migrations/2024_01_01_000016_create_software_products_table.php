<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('software_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('software_subcategories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('software_categories')->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('software_products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignId('category_id')->nullable()->constrained('software_categories');
            $table->foreignId('subcategory_id')->nullable()->constrained('software_subcategories');
            $table->string('vendor')->nullable();
            $table->string('website')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->string('pricing_model')->nullable();
            $table->json('features')->nullable();
            $table->string('logo_path')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('software_products');
        Schema::dropIfExists('software_subcategories');
        Schema::dropIfExists('software_categories');
    }
};
