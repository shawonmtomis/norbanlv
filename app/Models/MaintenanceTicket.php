<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * MaintenanceTicket model.
 *
 * Represents a maintenance event for an asset. Supports service, repair and
 * inspection types, linking to a vendor when applicable. Attachments are
 * stored as a JSON array of filenames.
 */
class MaintenanceTicket extends Model
{
    protected $table = 'maintenance_tickets';
    protected $fillable = [
        'asset_id',
        'type',
        'vendor_id',
        'opened_at',
        'started_at',
        'closed_at',
        'description',
        'estimated_cost',
        'final_cost',
        'status',
        'attachments',
    ];
    protected $casts = [
        'opened_at'   => 'date',
        'started_at'  => 'date',
        'closed_at'   => 'date',
        'estimated_cost' => 'decimal:2',
        'final_cost'  => 'decimal:2',
        'attachments' => 'array',
    ];
    /**
     * Asset under maintenance.
     */
    public function asset()
    {
        return $this->belongsTo(\App\Models\Assets\Asset::class, 'asset_id');
    }
    /**
     * Vendor performing maintenance.
     */
    public function vendor()
    {
        return $this->belongsTo(\App\Models\Vendor::class);
    }
}