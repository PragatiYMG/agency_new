<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->enum('billing_cycle', ['monthly', 'yearly'])->default('monthly');
            $table->integer('profile_views_limit')->default(0);
            $table->integer('projects_limit')->default(0);
            $table->integer('portfolio_items_limit')->default(0);
            $table->integer('team_members_limit')->default(0);
            $table->boolean('featured_listing')->default(false);
            $table->boolean('priority_support')->default(false);
            $table->boolean('analytics_access')->default(false);
            $table->boolean('api_access')->default(false);
            $table->boolean('custom_branding')->default(false);
            $table->boolean('verified_badge')->default(false);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('agency_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->onDelete('cascade');
            $table->foreignId('subscription_plan_id')->constrained()->onDelete('cascade');
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('status', ['active', 'expired', 'cancelled'])->default('active');
            $table->timestamps();
        });

        Schema::table('agencies', function (Blueprint $table) {
            $table->foreignId('current_plan_id')->nullable()->constrained('subscription_plans')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('agencies', function (Blueprint $table) {
            $table->dropForeign(['current_plan_id']);
            $table->dropColumn('current_plan_id');
        });
        Schema::dropIfExists('agency_subscriptions');
        Schema::dropIfExists('subscription_plans');
    }
};
