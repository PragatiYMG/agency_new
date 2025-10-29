<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencySubscription extends Model
{
    protected $fillable = [
        'agency_id', 'subscription_plan_id', 'start_date', 'end_date', 'status'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }

    public function plan()
    {
        return $this->belongsTo(SubscriptionPlan::class, 'subscription_plan_id');
    }
}
