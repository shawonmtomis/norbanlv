<?php

namespace App\Models\VehicleManagement;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Driver Model
 *
 * Represents a driver with license details and
 * employment information for vehicle assignment.
 */
class Driver extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'email',
        'license_no',
        'license_expiry',
        'license_type',
        'address',
        'joining_date',
        'status',
        'basic_salary',
        'emergency_contact',
        'notes',
        'driver_id',
        'photo',
        'years_of_experience',
    ];

    protected $casts = [
        'license_expiry' => 'date',
        'joining_date' => 'date',
        'basic_salary' => 'decimal:2',
        'emergency_contact' => 'array',
    ];

    /**
     * Get all trips for this driver
     */
    public function trips(): HasMany
    {
        return $this->hasMany(Trip::class);
    }

    /**
     * Get vehicles assigned to this driver
     */
    public function vehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class, 'driver_id');
    }

    /**
     * Get active trips for this driver
     */
    public function activeTrips(): HasMany
    {
        return $this->trips()->whereIn('status', ['assigned', 'in_progress']);
    }

    /**
     * Get today's trips
     */
    public function getTodayTripsAttribute()
    {
        return $this->trips()->whereDate('trip_date', today());
    }

    /**
     * Get total KM driven today
     */
    public function getTodayKmAttribute(): float
    {
        return $this->trips()
            ->whereDate('trip_date', today())
            ->where('status', 'completed')
            ->sum('total_km') ?? 0;
    }

    /**
     * Get total OT minutes today
     */
    public function getTodayOtMinutesAttribute(): int
    {
        return $this->trips()
            ->whereDate('trip_date', today())
            ->where('status', 'completed')
            ->sum('ot_minutes') ?? 0;
    }

    /**
     * Check if driver is currently on trip
     */
    public function isOnTrip(): bool
    {
        return $this->activeTrips()->exists();
    }

    /**
     * Check if license is expiring soon (within 30 days)
     */
    public function isLicenseExpiringSoon(): bool
    {
        return $this->license_expiry && $this->license_expiry->diffInDays(now()) <= 30;
    }

    /**
     * Check if license is expired
     */
    public function isLicenseExpired(): bool
    {
        return $this->license_expiry && $this->license_expiry->isPast();
    }

    /**
     * Scope for active drivers
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for available drivers (not on active trip)
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', 'active')
            ->whereDoesntHave('activeTrips');
    }

    /**
     * Scope for drivers with expiring licenses
     */
    public function scopeLicenseExpiring($query)
    {
        return $query->whereDate('license_expiry', '<=', now()->addDays(30));
    }
}