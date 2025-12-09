<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * DepreciationSchedule model.
 *
 * Represents a single period of depreciation for an asset. Fields include
 * the period month (YYYY-MM) and the resulting monthly depreciation,
 * accumulated depreciation and net book value.
 */
class DepreciationSchedule extends Model
{
    protected $table = 'depreciation_schedules';
    protected $fillable = [
        'asset_id',
        'period_month',
        'monthly_dep',
        'acc_dep',
        'nbv',
    ];
    protected $casts = [
        'monthly_dep' => 'decimal:2',
        'acc_dep'     => 'decimal:2',
        'nbv'         => 'decimal:2',
    ];
    /**
     * Asset this schedule pertains to.
     */
    public function asset()
    {
        return $this->belongsTo(\App\Models\Assets\Asset::class, 'asset_id');
    }
}