<?php

namespace App\Models\SampleStatus;

use Illuminate\Database\Eloquent\Model;

class PrintEmbrSoffStatus extends Model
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
