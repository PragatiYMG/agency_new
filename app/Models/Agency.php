<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Agency extends Model
{
    protected $fillable = [
        'user_id', 'name', 'email', 'phone', 'designation', 'website', 'description', 'industry_id', 'function_id', 'category_id',
        'subcategory_id', 'location_id', 'contact_info', 'services_offered',
        'logo_path', 'is_approved', 'founded_year', 'company_size', 'years_experience',
        'certifications', 'key_statistics', 'team_info', 'service_capabilities',
        'quality_assurance', 'business_info', 'social_media', 'awards_recognitions',
        'marquee_clients', 'client_success_stories', 'service_categories', 'tech_capabilities',
        'industry_capabilities', 'tech_stack', 'business_functions', 'current_plan_id',
        'registered_name', 'entity_type', 'gst_number', 'pan_number', 'registration_number',
        'incorporation_date', 'registered_address', 'signatory_name', 'signatory_designation'
    ];

    protected $casts = [
        'contact_info' => 'array',
        'certifications' => 'array',
        'key_statistics' => 'array',
        'team_info' => 'array',
        'service_capabilities' => 'array',
        'quality_assurance' => 'array',
        'business_info' => 'array',
        'social_media' => 'array',
        'awards_recognitions' => 'array',
        'marquee_clients' => 'array',
        'client_success_stories' => 'array',
        'service_categories' => 'array',
        'tech_capabilities' => 'array',
        'industry_capabilities' => 'array',
        'tech_stack' => 'array',
        'business_functions' => 'array',
        'is_approved' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id');
    }

    public function industry(): BelongsTo
    {
        return $this->belongsTo(Industry::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function portfolios(): HasMany
    {
        return $this->hasMany(AgencyPortfolio::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function currentPlan(): BelongsTo
    {
        return $this->belongsTo(SubscriptionPlan::class, 'current_plan_id');
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(AgencySubscription::class);
    }
}
