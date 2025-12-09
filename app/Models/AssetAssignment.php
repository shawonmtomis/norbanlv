<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * AssetAssignment model.
 *
 * Tracks the assignment of assets to users or departments. The polymorphic
 * assignee allows either a `User` or `Department` to receive an asset. Use
 * the status field to indicate whether the asset is still with the assignee
 * or has been returned.
 */
class AssetAssignment extends Model
{
    protected $table = 'asset_assignments';
    protected $fillable = [
        'asset_id',
        'assignee_type',
        'assignee_id',
        'assigned_at',
        'expected_return_at',
        'returned_at',
        'condition_out',
        'condition_in',
        'remarks',
        'status',
    ];
    protected $casts = [
        'assigned_at'       => 'date',
        'expected_return_at'=> 'date',
        'returned_at'       => 'date',
    ];
    /**
     * The asset being assigned.
     */
    public function asset(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Assets\Asset::class, 'asset_id');
    }
    /**
     * The entity receiving the asset (User or Department).
     */
    public function assignee(): MorphTo
    {
        return $this->morphTo();
    }
}