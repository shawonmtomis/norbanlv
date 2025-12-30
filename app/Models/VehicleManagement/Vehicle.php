<?php

namespace App\Models\VehicleManagement;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use App\Models\User;

/**
 * Vehicle Model
 *
 * Represents a vehicle in the fleet with registration details,
 * specifications, and current status information.
 */
class Vehicle extends Model
{
    protected $fillable = [
        'registration_no',
        'plate_number',
        'brand',
        'model',
        'manufacturing_year',
        'fuel_type',
        'vehicle_type',
        'status',
        'current_meter_reading',
        'current_km',
        'current_driver_id',
        'driver_id',
        'last_service_km',
        'registration_date',
        'insurance_expiry',
        'tax_token_expiry',
        'documents',
        'notes',
    ];

    protected $casts = [
        'current_meter_reading' => 'decimal:2',
        'current_km' => 'decimal:2',
        'last_service_km' => 'decimal:2',
        'registration_date' => 'date',
        'insurance_expiry' => 'date',
        'tax_token_expiry' => 'date',
        'manufacturing_year' => 'integer',
        'documents' => 'array',
    ];

    /**
     * Get all trips for this vehicle
     */
    public function trips(): HasMany
    {
        return $this->hasMany(Trip::class);
    }

    /**
     * Get current assigned driver
     */
    public function currentDriver()
    {
        return $this->belongsTo(Driver::class, 'current_driver_id');
    }

    /**
     * Get assigned driver (primary)
     */
    public function assignedDriver()
    {
        return $this->belongsTo(Driver::class, 'driver_id');
    }

    /**
     * Get primary driver (alias for assignedDriver)
     */
    public function driver()
    {
        return $this->belongsTo(Driver::class, 'driver_id');
    }

    /**
     * Get active/ongoing trips
     */
    public function activeTrips(): HasMany
    {
        return $this->trips()->whereIn('status', ['ongoing']);
    }

    /**
     * Get fuel logs for this vehicle
     */
    public function fuelLogs(): HasMany
    {
        return $this->hasMany(FuelLog::class);
    }

    /**
     * Get maintenance logs for this vehicle
     */
    public function maintenanceLogs(): HasMany
    {
        return $this->hasMany(MaintenanceLog::class, 'vehicle_id');
    }

    /**
     * Get the latest trip for this vehicle
     */
    public function latestTrip()
    {
        return $this->hasOne(Trip::class)->latest('trip_date');
    }

    /**
     * Check if vehicle is currently in use
     */
    public function isInUse(): bool
    {
        return $this->activeTrips()->exists();
    }

    /**
     * Get total KM run today
     */
    public function getTodayKmAttribute(): float
    {
        return $this->trips()
            ->whereDate('trip_date', today())
            ->where('status', 'completed')
            ->sum('total_km') ?? 0;
    }

    /**
     * Get monthly KM run
     */
    public function getMonthlyKmAttribute(): float
    {
        return $this->trips()
            ->whereMonth('trip_date', now()->month)
            ->whereYear('trip_date', now()->year)
            ->where('status', 'completed')
            ->sum('total_km') ?? 0;
    }

    /**
     * Get fuel efficiency (km per liter)
     */
    public function getFuelEfficiencyAttribute(): ?float
    {
        $totalKm = $this->trips()->where('status', 'completed')->sum('total_km');
        $totalFuel = $this->fuelLogs()->sum('quantity');
        
        return $totalFuel > 0 ? round($totalKm / $totalFuel, 2) : null;
    }

    /**
     * Check if maintenance is due
     */
    public function isMaintenanceDue(): bool
    {
        if (!$this->last_service_km) return false;
        
        $kmSinceService = $this->current_meter_reading - $this->last_service_km;
        return $kmSinceService >= 5000; // 5000 KM service interval
    }

    /**
     * Scope for active vehicles
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for vehicles needing maintenance
     */
    public function scopeMaintenanceDue($query)
    {
        return $query->whereRaw('(current_meter_reading - last_service_km) >= 5000');
    }
}