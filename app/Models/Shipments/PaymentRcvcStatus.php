<?php

namespace App\Models\Shipments;

use Illuminate\Database\Eloquent\Model;

class PaymentRcvcStatus extends Model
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
