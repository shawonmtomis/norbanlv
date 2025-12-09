<?php

namespace App\Models\Productions;

use Illuminate\Database\Eloquent\Model;

class ProductionFileStatus extends Model
{
    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
