<?php

namespace App\Models\Yarns;

use Illuminate\Database\Eloquent\Model;

class YarnCount extends Model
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
