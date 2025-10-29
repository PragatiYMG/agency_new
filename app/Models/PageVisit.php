<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageVisit extends Model
{
    protected $fillable = [
        'url',
        'page_type',
        'entity_id',
        'ip_address',
        'user_agent',
        'referrer'
    ];
}
