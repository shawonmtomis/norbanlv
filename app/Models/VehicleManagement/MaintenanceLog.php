<?php

namespace App\Models\VehicleManagement;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class MaintenanceLog extends Model
{
    use SoftDeletes;

    protected $table = 'vehicle_maintenance_logs';

    protected $fillable = [
        'vehicle_id',
        'maintenance_type',
        'description',
        'cost',
        'odometer_reading',
        'maintenance_date',
        'next_maintenance_date',
        'service_provider',
        'parts_replaced',
        'notes',
        'status',
        'created_by',
    ];

    protected $casts = [
        'maintenance_date' => 'date',
        'next_maintenance_date' => 'date',
        'cost' => 'decimal:2',
        'odometer_reading' => 'integer',
    ];

    /**
     * Get the vehicle
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }

    /**
     * Check if maintenance is overdue
     */
    public function isOverdue(): bool
    {
        return $this->next_maintenance_date && $this->next_maintenance_date < now();
    }

    /**
     * Get maintenance type options
     */
    public static function getMaintenanceTypes(): array
    {
        return [
            'oil_change' => 'Oil Change',
            'tire_rotation' => 'Tire Rotation',
            'brake_inspection' => 'Brake Inspection',
            'engine_tune' => 'Engine Tune-up',
            'transmission' => 'Transmission Service',
            'battery' => 'Battery Service',
            'air_filter' => 'Air Filter Replacement',
            'fuel_filter' => 'Fuel Filter Replacement',
            'spark_plugs' => 'Spark Plugs Replacement',
            'coolant_flush' => 'Coolant Flush',
            'power_steering' => 'Power Steering Service',
            'alignment' => 'Wheel Alignment',
            'suspension' => 'Suspension Service',
            'exhaust' => 'Exhaust System',
            'electrical' => 'Electrical System',
            'ac_service' => 'AC Service',
            'general_repair' => 'General Repair',
            'preventive' => 'Preventive Maintenance',
            'emergency' => 'Emergency Repair',
            'other' => 'Other',
        ];
    }

    /**
     * Get formatted maintenance type
     */
    public function getFormattedMaintenanceTypeAttribute(): string
    {
        $types = self::getMaintenanceTypes();
        return $types[$this->maintenance_type] ?? ucfirst(str_replace('_', ' ', $this->maintenance_type));
    }
}