<?php

namespace App\Models\VehicleManagement;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

/**
 * Fuel Log Model
 *
 * Records fuel purchases and consumption for vehicles.
 */
class FuelLog extends Model
{
    protected $fillable = [
        'fuel_date',
        'vehicle_id',
        'fuel_type',
        'quantity',
        'rate_per_unit',
        'total_amount',
        'odometer_reading',
        'fuel_station',
        'attendant',
        'remarks',
        'created_by',
    ];

    protected $casts = [
        'fuel_date' => 'date',
        'quantity' => 'decimal:2',
        'rate_per_unit' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'odometer_reading' => 'decimal:2',
    ];

    /**
     * Relationships
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Calculate fuel efficiency since last refuel
     */
    public function calculateEfficiency(): ?float
    {
        if (!$this->odometer_reading) return null;
        
        $lastFuel = self::where('vehicle_id', $this->vehicle_id)
                       ->where('fuel_date', '<', $this->fuel_date)
                       ->whereNotNull('odometer_reading')
                       ->orderBy('fuel_date', 'desc')
                       ->first();
        
        if (!$lastFuel) return null;
        
        $kmRun = $this->odometer_reading - $lastFuel->odometer_reading;
        return $kmRun > 0 ? round($kmRun / $this->quantity, 2) : null;
    }

    /**
     * Scopes
     */
    public function scopeThisMonth($query)
    {
        return $query->whereMonth('fuel_date', now()->month)
                    ->whereYear('fuel_date', now()->year);
    }
}