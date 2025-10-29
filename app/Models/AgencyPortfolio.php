<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyPortfolio extends Model
{
    protected $fillable = ['agency_id', 'file_path', 'file_type', 'title', 'description'];
}
