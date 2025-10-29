<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    protected $fillable = [
        'name', 'slug', 'description', 'price', 'billing_cycle',
        'profile_views_limit', 'projects_limit', 'portfolio_items_limit', 'team_members_limit',
        'featured_listing', 'priority_support', 'analytics_access', 'api_access',
        'custom_branding', 'verified_badge', 'sort_order', 'is_active'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'featured_listing' => 'boolean',
        'priority_support' => 'boolean',
        'analytics_access' => 'boolean',
        'api_access' => 'boolean',
        'custom_branding' => 'boolean',
        'verified_badge' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function agencies()
    {
        return $this->hasMany(Agency::class, 'current_plan_id');
    }

    public function subscriptions()
    {
        return $this->hasMany(AgencySubscription::class);
    }
}
