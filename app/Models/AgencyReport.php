<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AgencyReport extends Model
{
    protected $fillable = [
        'agency_id',
        'reporter_name',
        'reporter_email',
        'report_type',
        'description',
        'status',
        'admin_response'
    ];

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }
}
