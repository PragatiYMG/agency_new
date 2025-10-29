<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SoftwareSubcategory extends Model
{
    protected $fillable = ['category_id', 'name', 'description'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(SoftwareCategory::class, 'category_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(SoftwareProduct::class, 'subcategory_id');
    }
}
