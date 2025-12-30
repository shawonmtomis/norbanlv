<?php

namespace App\Models\VehicleManagement;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\User;

/**
 * Vehicle Invoice Model
 *
 * Groups trips into invoices for billing customers.
 * Supports multiple trips per invoice.
 */
class VehicleInvoice extends Model
{
    protected $fillable = [
        'invoice_no',
        'invoice_date',
        'customer_id',
        'period_from',
        'period_to',
        'total_km',
        'total_minutes',
        'total_ot_minutes',
        'km_amount',
        'ot_amount',
        'weekend_amount',
        'subtotal',
        'tax_amount',
        'discount_amount',
        'total_amount',
        'status',
        'due_date',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'period_from' => 'date',
        'period_to' => 'date',
        'due_date' => 'date',
        'total_km' => 'decimal:2',
        'km_amount' => 'decimal:2',
        'ot_amount' => 'decimal:2',
        'weekend_amount' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            if (!$model->invoice_no) {
                $model->invoice_no = self::generateInvoiceNumber();
            }
        });
    }

    /**
     * Generate unique invoice number
     */
    public static function generateInvoiceNumber(): string
    {
        $prefix = 'INV' . date('ym');
        $last = self::where('invoice_no', 'like', $prefix . '%')
                   ->orderBy('invoice_no', 'desc')
                   ->first();
        
        if ($last) {
            $number = intval(substr($last->invoice_no, -4)) + 1;
        } else {
            $number = 1;
        }
        
        return $prefix . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Relationships
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(VehicleCustomer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(VehicleInvoiceItem::class, 'invoice_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(VehiclePayment::class, 'invoice_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Calculate totals from invoice items
     */
    public function calculateTotals()
    {
        $items = $this->items()->with('trip')->get();
        
        $this->total_km = $items->sum(function($item) {
            return $item->trip->total_km ?? 0;
        });
        
        $this->total_minutes = $items->sum(function($item) {
            return $item->trip->total_minutes ?? 0;
        });
        
        $this->total_ot_minutes = $items->sum(function($item) {
            return $item->trip->ot_minutes ?? 0;
        });
        
        $this->km_amount = $items->sum('km_charge');
        $this->ot_amount = $items->sum('ot_charge');
        $this->weekend_amount = $items->sum('weekend_adjustment');
        $this->subtotal = $this->km_amount + $this->ot_amount + $this->weekend_amount;
        $this->total_amount = $this->subtotal + $this->tax_amount - $this->discount_amount;
    }

    /**
     * Add trip to invoice
     */
    public function addTrip(Trip $trip)
    {
        $this->items()->create([
            'trip_id' => $trip->id,
            'km_charge' => $trip->km_charge,
            'ot_charge' => $trip->ot_charge,
            'weekend_adjustment' => $trip->weekend_adjustment,
            'line_total' => $trip->total_amount,
        ]);
        
        $this->calculateTotals();
        $this->save();
    }

    /**
     * Get paid amount
     */
    public function getPaidAmountAttribute(): float
    {
        return $this->payments()->sum('amount');
    }

    /**
     * Get outstanding amount
     */
    public function getOutstandingAmountAttribute(): float
    {
        return $this->total_amount - $this->paid_amount;
    }

    /**
     * Check if invoice is fully paid
     */
    public function isPaid(): bool
    {
        return $this->outstanding_amount <= 0;
    }

    /**
     * Check if invoice is overdue
     */
    public function isOverdue(): bool
    {
        return $this->due_date && $this->due_date->isPast() && !$this->isPaid();
    }

    /**
     * Scopes
     */
    public function scopePending($query)
    {
        return $query->whereIn('status', ['sent', 'overdue']);
    }

    public function scopeOverdue($query)
    {
        return $query->where('due_date', '<', now()->toDateString())
                    ->where('status', '!=', 'paid');
    }
}