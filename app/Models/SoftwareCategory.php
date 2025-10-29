<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SoftwareCategory extends Model
{
    protected $fillable = ['name', 'description'];

    public function subcategories(): HasMany
    {
        return $this->hasMany(SoftwareSubcategory::class, 'category_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(SoftwareProduct::class, 'category_id');
    }
}
