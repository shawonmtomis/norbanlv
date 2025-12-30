<?php

namespace App\Models\VehicleManagement;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Vehicle Invoice Item Model
 *
 * Links trips to specific invoices.
 */
class VehicleInvoiceItem extends Model
{
    protected $fillable = [
        'invoice_id',
        'trip_id',
        'km_charge',
        'ot_charge',
        'weekend_adjustment',
        'line_total',
    ];

    protected $casts = [
        'km_charge' => 'decimal:2',
        'ot_charge' => 'decimal:2',
        'weekend_adjustment' => 'decimal:2',
        'line_total' => 'decimal:2',
    ];

    /**
     * Relationships
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(VehicleInvoice::class, 'invoice_id');
    }

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }
}