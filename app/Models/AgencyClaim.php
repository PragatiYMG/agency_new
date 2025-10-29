<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AgencyClaim extends Model
{
    protected $fillable = [
        'agency_id',
        'claimant_name',
        'claimant_email',
        'claimant_phone',
        'claimant_position',
        'message',
        'status',
        'admin_notes'
    ];

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }
}
