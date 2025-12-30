<?php

namespace App\Models\VehicleManagement;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

/**
 * Vehicle Maintenance Log Model
 *
 * Records vehicle maintenance activities including
 * services, repairs, and parts replacement.
 */
class VehicleMaintenanceLog extends Model
{
    protected $fillable = [
        'maintenance_date',
        'vehicle_id',
        'maintenance_type',
        'description',
        'cost',
        'odometer_reading',
        'service_provider',
        'next_service_date',
        'next_service_km',
        'parts_used',
        'remarks',
        'created_by',
    ];

    protected $casts = [
        'maintenance_date' => 'date',
        'next_service_date' => 'date',
        'cost' => 'decimal:2',
        'odometer_reading' => 'decimal:2',
        'next_service_km' => 'decimal:2',
        'parts_used' => 'array',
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
     * Update vehicle's next service details
     */
    protected static function boot()
    {
        parent::boot();
        
        static::created(function ($model) {
            if ($model->next_service_km) {
                $model->vehicle->update([
                    'last_service_km' => $model->odometer_reading
                ]);
            }
        });
    }

    /**
     * Check if this is a major service
     */
    public function isMajorService(): bool
    {
        return in_array($this->maintenance_type, ['service']) && 
               $this->cost > 10000; // Customize threshold
    }

    /**
     * Scopes
     */
    public function scopeServices($query)
    {
        return $query->where('maintenance_type', 'service');
    }

    public function scopeRepairs($query)
    {
        return $query->where('maintenance_type', 'repair');
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('maintenance_date', now()->month)
                    ->whereYear('maintenance_date', now()->year);
    }
}