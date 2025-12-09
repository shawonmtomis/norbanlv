<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * DepreciationRegister model.
 *
 * Stores the depreciation configuration for an asset. This is used to
 * generate depreciation schedules and calculate net book value. The start
 * date marks the beginning of depreciation.
 */
class DepreciationRegister extends Model
{
    protected $table = 'depreciation_registers';
    protected $fillable = [
        'asset_id',
        'method',
        'cost',
        'useful_life_months',
        'residual_value',
        'start_date',
    ];
    protected $casts = [
        'cost'               => 'decimal:2',
        'useful_life_months' => 'integer',
        'residual_value'     => 'decimal:2',
        'start_date'         => 'date',
    ];
    /**
     * Asset associated with this depreciation configuration.
     */
    public function asset()
    {
        return $this->belongsTo(\App\Models\Assets\Asset::class, 'asset_id');
    }
}