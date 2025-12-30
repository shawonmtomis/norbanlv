<?php

namespace App\Models\VehicleManagement;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

/**
 * Vehicle Payment Model
 *
 * Records payments received against vehicle invoices.
 */
class VehiclePayment extends Model
{
    protected $fillable = [
        'payment_no',
        'payment_date',
        'invoice_id',
        'customer_id',
        'amount',
        'payment_method',
        'reference_no',
        'notes',
        'received_by',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'amount' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            if (!$model->payment_no) {
                $model->payment_no = self::generatePaymentNumber();
            }
        });
    }

    /**
     * Generate unique payment number
     */
    public static function generatePaymentNumber(): string
    {
        $prefix = 'PAY' . date('ym');
        $last = self::where('payment_no', 'like', $prefix . '%')
                   ->orderBy('payment_no', 'desc')
                   ->first();
        
        if ($last) {
            $number = intval(substr($last->payment_no, -4)) + 1;
        } else {
            $number = 1;
        }
        
        return $prefix . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Relationships
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(VehicleInvoice::class, 'invoice_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(VehicleCustomer::class);
    }

    public function receivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }
}