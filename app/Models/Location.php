<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    protected $fillable = ['city', 'state', 'country', 'latitude', 'longitude'];

    public function agencies(): HasMany
    {
        return $this->hasMany(Agency::class);
    }
}
