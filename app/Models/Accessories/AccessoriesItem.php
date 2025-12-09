<?php

namespace App\Models\Accessories;

use Illuminate\Database\Eloquent\Model;

class AccessoriesItem extends Model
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