<?php

namespace App\Models\DelaySummary;

use Illuminate\Database\Eloquent\Model;

class ReprintShipmentMode extends Model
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
