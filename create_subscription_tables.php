<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

try {
    // Create subscription_plans table
    if (!Schema::hasTable('subscription_plans')) {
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
        echo "✓ Created subscription_plans table\n";
    }

    // Create agency_subscriptions table
    if (!Schema::hasTable('agency_subscriptions')) {
        Schema::create('agency_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->constrained()->onDelete('cascade');
            $table->foreignId('subscription_plan_id')->constrained()->onDelete('cascade');
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('status', ['active', 'expired', 'cancelled'])->default('active');
            $table->timestamps();
        });
        echo "✓ Created agency_subscriptions table\n";
    }

    // Add current_plan_id to agencies table
    if (!Schema::hasColumn('agencies', 'current_plan_id')) {
        Schema::table('agencies', function (Blueprint $table) {
            $table->foreignId('current_plan_id')->nullable()->constrained('subscription_plans')->onDelete('set null');
        });
        echo "✓ Added current_plan_id to agencies table\n";
    }

    // Seed subscription plans
    $plans = [
        [
            'name' => 'Free',
            'slug' => 'free',
            'description' => 'Basic plan to get started',
            'price' => 0,
            'billing_cycle' => 'monthly',
            'profile_views_limit' => 100,
            'projects_limit' => 3,
            'portfolio_items_limit' => 3,
            'team_members_limit' => 1,
            'featured_listing' => false,
            'priority_support' => false,
            'analytics_access' => false,
            'api_access' => false,
            'custom_branding' => false,
            'verified_badge' => false,
            'sort_order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'name' => 'Silver',
            'slug' => 'silver',
            'description' => 'Professional plan for growing agencies',
            'price' => 49,
            'billing_cycle' => 'monthly',
            'profile_views_limit' => 1000,
            'projects_limit' => 20,
            'portfolio_items_limit' => 15,
            'team_members_limit' => 5,
            'featured_listing' => false,
            'priority_support' => true,
            'analytics_access' => true,
            'api_access' => false,
            'custom_branding' => false,
            'verified_badge' => true,
            'sort_order' => 2,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'name' => 'Gold',
            'slug' => 'gold',
            'description' => 'Premium plan with all features',
            'price' => 99,
            'billing_cycle' => 'monthly',
            'profile_views_limit' => 0,
            'projects_limit' => 0,
            'portfolio_items_limit' => 50,
            'team_members_limit' => 20,
            'featured_listing' => true,
            'priority_support' => true,
            'analytics_access' => true,
            'api_access' => true,
            'custom_branding' => true,
            'verified_badge' => true,
            'sort_order' => 3,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ];

    foreach ($plans as $plan) {
        if (!DB::table('subscription_plans')->where('slug', $plan['slug'])->exists()) {
            DB::table('subscription_plans')->insert($plan);
            echo "✓ Created {$plan['name']} plan\n";
        }
    }

    echo "\n✓ All subscription tables and plans created successfully!\n";

} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}
