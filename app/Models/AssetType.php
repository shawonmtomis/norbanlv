<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * AssetType model.
 *
 * Categorises assets. Useful for grouping assets by type and storing default
 * depreciation and warranty policies. Assets belong to a type via the
 * `asset_type_id` foreign key on the assets table.
 */
class AssetType extends Model
{
    protected $table = 'asset_types';
    protected $fillable = [
        'name',
        'description',
        'useful_life_months',
        'warranty_months',
        'active',
    ];
    protected $casts = [
        'useful_life_months' => 'integer',
        'warranty_months'    => 'integer',
        'active'             => 'boolean',
    ];
    /**
     * Assets belonging to this type.
     */
    public function assets()
    {
        return $this->hasMany(\App\Models\Assets\Asset::class, 'asset_type_id');
    }
}