<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * RequestItem model.
 *
 * Represents a single line item within a request. Can reference an asset
 * type or a catalogue SKU. Justification is optional.
 */
class RequestItem extends Model
{
    protected $table = 'request_items';
    protected $fillable = [
        'request_id',
        'asset_type_id',
        'catalog_sku',
        'quantity',
        'justification',
    ];
    /**
     * Parent request.
     */
    public function request()
    {
        return $this->belongsTo(Request::class);
    }
    /**
     * Asset type requested (optional).
     */
    public function assetType()
    {
        return $this->belongsTo(AssetType::class, 'asset_type_id');
    }
}