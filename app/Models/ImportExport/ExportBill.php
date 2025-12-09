<?php

namespace App\Models\ImportExport;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExportBill extends Model
{
    protected $table = 'export_bills';

    protected $fillable = [
        'file_id',
        'export_lc_id',
        'invoice_no',
        'invoice_date',
        'exp_no',
        'exp_date',
        'export_qty',
        'net_weight',
        'invoice_value',
        'realized_amount',
        'realization_date',
        'short_realized_amount',
        'bl_awb',
        'bl_awb_date',
        'shipping_bill',
        'shipping_bill_date',
        'bank_bill',
        'bank_bill_date',
        'master_lc_no',
        'master_lc_date',
        'remarks',
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'exp_date' => 'date',
        'realization_date' => 'date',
        'bl_awb_date' => 'date',
        'shipping_bill_date' => 'date',
        'bank_bill_date' => 'date',
        'master_lc_date' => 'date',
        'export_qty' => 'integer',
        'net_weight' => 'decimal:3',
        'invoice_value' => 'decimal:2',
        'realized_amount' => 'decimal:2',
        'short_realized_amount' => 'decimal:2',
    ];

    // Relationships
    public function file(): BelongsTo
    {
        return $this->belongsTo(File::class);
    }

    public function exportLc(): BelongsTo
    {
        return $this->belongsTo(ExportLc::class);
    }

    // Boot method to calculate short_realized_amount and update file status
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($bill) {
            // Auto-calculate short_realized_amount
            if ($bill->invoice_value && $bill->realized_amount) {
                $bill->short_realized_amount = max(0, $bill->invoice_value - $bill->realized_amount);
            }
        });

        static::saved(function ($bill) {
            // Update file status
            if ($bill->file) {
                $bill->file->updateStatus();
            }
        });

        static::deleted(function ($bill) {
            // Update file status
            if ($bill->file) {
                $bill->file->updateStatus();
            }
        });
    }
}

