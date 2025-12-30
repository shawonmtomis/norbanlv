<?php

namespace App\Models\VehicleManagement;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Rate Card Model
 *
 * Defines billing rates for KM, time, OT and weekend charges.
 * Can be applied globally or specifically to vehicles/customers.
 */
class RateCard extends Model
{
    protected $fillable = [
        'name',
        'applies_to',
        'applicable_id',
        'effective_from',
        'effective_to',
        'rate_per_km',
        'rate_per_minute',
        'ot_threshold_minutes',
        'weekend_rule_type',
        'weekend_multiplier',
        'weekend_fixed_rate',
        'weekend_fixed_extra',
        'holiday_rules',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'effective_from' => 'date',
        'effective_to' => 'date',
        'rate_per_km' => 'decimal:2',
        'rate_per_minute' => 'decimal:2',
        'weekend_multiplier' => 'decimal:2',
        'weekend_fixed_rate' => 'decimal:2',
        'weekend_fixed_extra' => 'decimal:2',
        'holiday_rules' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Get trips using this rate card
     */
    public function trips(): HasMany
    {
        return $this->hasMany(Trip::class);
    }

    /**
     * Get the associated customer
     */
    public function customer()
    {
        return $this->belongsTo(VehicleCustomer::class, 'customer_id');
    }

    /**
     * Get the applicable entity (vehicle, customer, etc.)
     */
    public function applicable()
    {
        switch ($this->applies_to) {
            case 'vehicle':
                return $this->belongsTo(Vehicle::class, 'applicable_id');
            case 'customer':
            case 'project':
                return $this->belongsTo(VehicleCustomer::class, 'applicable_id');
            default:
                return null;
        }
    }

    /**
     * Check if rate card is currently effective
     */
    public function isEffective($date = null): bool
    {
        $checkDate = $date ?: now()->toDateString();
        
        return $this->is_active &&
            $this->effective_from <= $checkDate &&
            ($this->effective_to === null || $this->effective_to >= $checkDate);
    }

    /**
     * Calculate weekend adjustment
     */
    public function calculateWeekendAdjustment(float $subtotal): float
    {
        switch ($this->weekend_rule_type) {
            case 'multiplier':
                return $subtotal * ($this->weekend_multiplier - 1);
            case 'fixed_rate':
                return $this->weekend_fixed_rate;
            case 'fixed_extra':
                return $this->weekend_fixed_extra;
            default:
                return 0;
        }
    }

    /**
     * Get applicable rate card for entity
     */
    public static function getApplicableRate($appliesTo, $applicableId = null, $date = null)
    {
        $query = self::where('is_active', true);
        
        if ($date) {
            $query->where('effective_from', '<=', $date)
                  ->where(function($q) use ($date) {
                      $q->whereNull('effective_to')
                        ->orWhere('effective_to', '>=', $date);
                  });
        }

        // Try specific rate first
        if ($appliesTo !== 'global' && $applicableId) {
            $specific = $query->where('applies_to', $appliesTo)
                            ->where('applicable_id', $applicableId)
                            ->first();
            if ($specific) return $specific;
        }

        // Fall back to global rate
        return $query->where('applies_to', 'global')->first();
    }

    /**
     * Scope for active rate cards
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for effective rate cards
     */
    public function scopeEffective($query, $date = null)
    {
        $checkDate = $date ?: now()->toDateString();
        
        return $query->where('effective_from', '<=', $checkDate)
                    ->where(function($q) use ($checkDate) {
                        $q->whereNull('effective_to')
                          ->orWhere('effective_to', '>=', $checkDate);
                    });
    }

    /**
     * Scope for global rate cards
     */
    public function scopeGlobal($query)
    {
        return $query->where('applies_to', 'global');
    }
}