<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SubscriptionPlan;

class SubscriptionPlanSeeder extends Seeder
{
    public function run(): void
    {
        SubscriptionPlan::create([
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
        ]);

        SubscriptionPlan::create([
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
        ]);

        SubscriptionPlan::create([
            'name' => 'Gold',
            'slug' => 'gold',
            'description' => 'Premium plan with all features',
            'price' => 99,
            'billing_cycle' => 'monthly',
            'profile_views_limit' => 0, // unlimited
            'projects_limit' => 0, // unlimited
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
        ]);
    }
}
