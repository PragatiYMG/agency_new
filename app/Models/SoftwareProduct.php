<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SoftwareProduct extends Model
{
    protected $fillable = [
        'name', 'description', 'category_id', 'subcategory_id', 'vendor',
        'website', 'price', 'pricing_model', 'features', 'logo_path', 'is_featured'
    ];

    protected $casts = [
        'features' => 'array',
        'is_featured' => 'boolean',
        'price' => 'decimal:2',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(SoftwareCategory::class, 'category_id');
    }

    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(SoftwareSubcategory::class, 'subcategory_id');
    }
}
