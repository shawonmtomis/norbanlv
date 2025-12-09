<?php

namespace App\Models\Yarns;

use Illuminate\Database\Eloquent\Model;

class YarnMillName extends Model
{
    protected $fillable = [
        'name',
        'address',
        'phone',
        'mail',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
