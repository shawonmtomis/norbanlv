<?php

namespace App\Models\VehicleManagement;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\User;
use Carbon\Carbon;

/**
 * Trip Model
 *
 * Records vehicle trips with timing, KM readings and
 * calculated billing information.
 */
class Trip extends Model
{
    protected $fillable = [
        'trip_no',
        'trip_date',
        'vehicle_id',
        'driver_id',
        'customer_id',
        'rate_card_id',
        'start_time',
        'end_time',
        'total_minutes',
        'ot_minutes',
        'start_km',
        'end_km',
        'total_km',
        'km_charge',
        'ot_charge',
        'weekend_adjustment',
        'subtotal',
        'total_amount',
        'purpose',
        'destination',
        'status',
        'is_weekend',
        'is_holiday',
        'route_details',
        'remarks',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'trip_date' => 'date',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'start_km' => 'decimal:2',
        'end_km' => 'decimal:2',
        'total_km' => 'decimal:2',
        'km_charge' => 'decimal:2',
        'ot_charge' => 'decimal:2',
        'weekend_adjustment' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'is_weekend' => 'boolean',
        'is_holiday' => 'boolean',
        'route_details' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();
        
        // Auto-generate trip number
        static::creating(function ($model) {
            if (!$model->trip_no) {
                $model->trip_no = self::generateTripNumber();
            }
        });

        // Auto-calculate on save
        static::saving(function ($model) {
            $model->calculateTrip();
        });
    }

    /**
     * Generate unique trip number
     */
    public static function generateTripNumber(): string
    {
        $prefix = 'TR' . date('ym');
        $last = self::where('trip_no', 'like', $prefix . '%')
                   ->orderBy('trip_no', 'desc')
                   ->first();
        
        if ($last) {
            $number = intval(substr($last->trip_no, -4)) + 1;
        } else {
            $number = 1;
        }
        
        return $prefix . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Calculate trip metrics and billing
     */
    public function calculateTrip()
    {
        // Calculate time-based metrics
        if ($this->start_time && $this->end_time) {
            $this->total_minutes = $this->start_time->diffInMinutes($this->end_time);
            $this->ot_minutes = max(0, $this->total_minutes - ($this->getRateCard()?->ot_threshold_minutes ?? 600));
        }

        // Calculate KM-based metrics
        if ($this->start_km && $this->end_km) {
            $this->total_km = $this->end_km - $this->start_km;
        }

        // Check weekend/holiday
        if ($this->trip_date) {
            $this->is_weekend = $this->trip_date->isWeekend();
        }

        // Calculate billing
        $this->calculateBilling();
    }

    /**
     * Calculate billing amounts
     */
    public function calculateBilling()
    {
        $rateCard = $this->getRateCard();
        if (!$rateCard) return;

        // KM charge
        $this->km_charge = ($this->total_km ?? 0) * $rateCard->rate_per_km;

        // OT charge
        $this->ot_charge = ($this->ot_minutes ?? 0) * $rateCard->rate_per_minute;

        // Subtotal
        $this->subtotal = $this->km_charge + $this->ot_charge;

        // Weekend adjustment
        $this->weekend_adjustment = ($this->is_weekend || $this->is_holiday) 
            ? $rateCard->calculateWeekendAdjustment($this->subtotal)
            : 0;

        // Total amount
        $this->total_amount = $this->subtotal + $this->weekend_adjustment;
    }

    /**
     * Get applicable rate card
     */
    public function getRateCard(): ?RateCard
    {
        if ($this->rateCard) {
            return $this->rateCard;
        }

        // Try customer specific rate
        if ($this->customer_id) {
            $rate = RateCard::getApplicableRate('customer', $this->customer_id, $this->trip_date);
            if ($rate) return $rate;
        }

        // Try vehicle specific rate
        if ($this->vehicle_id) {
            $rate = RateCard::getApplicableRate('vehicle', $this->vehicle_id, $this->trip_date);
            if ($rate) return $rate;
        }

        // Fall back to global rate
        return RateCard::getApplicableRate('global', null, $this->trip_date);
    }

    /**
     * Relationships
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(VehicleCustomer::class);
    }

    public function rateCard(): BelongsTo
    {
        return $this->belongsTo(RateCard::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function invoiceItems(): HasMany
    {
        return $this->hasMany(VehicleInvoiceItem::class);
    }

    /**
     * Check if trip is invoiced
     */
    public function isInvoiced(): bool
    {
        return $this->invoiceItems()->exists();
    }

    /**
     * End trip
     */
    public function endTrip($endTime, $endKm, $remarks = null)
    {
        $this->end_time = $endTime;
        $this->end_km = $endKm;
        $this->remarks = $remarks;
        $this->status = 'completed';
        $this->updated_by = auth()->id();
        
        // Update vehicle's current meter reading
        $this->vehicle->update(['current_meter_reading' => $endKm]);
        
        $this->save();
    }

    /**
     * Scopes
     */
    public function scopeOngoing($query)
    {
        return $query->where('status', 'ongoing');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeToday($query)
    {
        return $query->whereDate('trip_date', today());
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('trip_date', now()->month)
                    ->whereYear('trip_date', now()->year);
    }

    public function scopeNotInvoiced($query)
    {
        return $query->whereDoesntHave('invoiceItems');
    }
}