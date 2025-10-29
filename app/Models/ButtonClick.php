<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ButtonClick extends Model
{
    protected $fillable = [
        'button_name',
        'button_type',
        'page_url',
        'entity_id',
        'ip_address'
    ];
}
