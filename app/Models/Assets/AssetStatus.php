<?php

namespace App\Models\Assets;

use Illuminate\Database\Eloquent\Model;

/**
 * AssetStatus model.
 *
 * Represents a single entry in the `asset_statuses` table. Each status is
 * uniquely identified by its `code`. Use this model to look up status
 * metadata or to access the assets associated with a particular status.
 */
class AssetStatus extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'asset_statuses';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'code',
        'label',
        'is_final',
        'visible',
    ];

    /**
     * The attributes that should be cast to native types.
     */
    protected $casts = [
        'is_final' => 'boolean',
        'visible'  => 'boolean',
    ];

    /**
     * Get the assets with this status.
     */
    public function assets()
    {
        return $this->hasMany(Asset::class, 'asset_status_id');
    }
}