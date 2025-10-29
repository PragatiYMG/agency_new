<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Page visits tracking
        Schema::create('page_visits', function (Blueprint $table) {
            $table->id();
            $table->string('url');
            $table->string('page_type')->nullable();
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->string('referrer')->nullable();
            $table->timestamps();
            $table->index(['url', 'created_at']);
            $table->index(['page_type', 'entity_id']);
        });

        // Button clicks tracking
        Schema::create('button_clicks', function (Blueprint $table) {
            $table->id();
            $table->string('button_name');
            $table->string('button_type');
            $table->string('page_url');
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->string('ip_address')->nullable();
            $table->timestamps();
            $table->index(['button_name', 'created_at']);
        });

        // Agency claims
        Schema::create('agency_claims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->onDelete('cascade');
            $table->string('claimant_name');
            $table->string('claimant_email');
            $table->string('claimant_phone');
            $table->string('claimant_position');
            $table->text('message')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });

        // Agency error reports
        Schema::create('agency_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->onDelete('cascade');
            $table->string('reporter_name');
            $table->string('reporter_email');
            $table->enum('report_type', ['incorrect_info', 'outdated_info', 'spam', 'inappropriate', 'other']);
            $table->text('description');
            $table->enum('status', ['pending', 'reviewed', 'resolved'])->default('pending');
            $table->text('admin_response')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agency_reports');
        Schema::dropIfExists('agency_claims');
        Schema::dropIfExists('button_clicks');
        Schema::dropIfExists('page_visits');
    }
};
