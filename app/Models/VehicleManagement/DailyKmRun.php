<?php

namespace App\Models\VehicleManagement;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class DailyKmRun extends Model
{
    protected $fillable = [
        'run_date',
        'vehicle_id',
        'start_km',
        'end_km',
        'daily_km',
        'trip_count',
        'fuel_consumed',
        'fuel_cost',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'run_date' => 'date',
        'start_km' => 'decimal:2',
        'end_km' => 'decimal:2',
        'daily_km' => 'decimal:2',
        'fuel_consumed' => 'decimal:2',
        'fuel_cost' => 'decimal:2',
        'trip_count' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            if ($model->end_km && $model->start_km) {
                $model->daily_km = $model->end_km - $model->start_km;
            }
        });

        static::updating(function ($model) {
            if ($model->end_km && $model->start_km) {
                $model->daily_km = $model->end_km - $model->start_km;
            }
        });
    }

    /**
     * Get the vehicle
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }

    /**
     * Get the creator
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get daily runs for current month
     */
    public static function thisMonth()
    {
        return self::whereMonth('run_date', now()->month)
                   ->whereYear('run_date', now()->year);
    }

    /**
     * Get daily runs for a specific date range
     */
    public static function dateRange($startDate, $endDate)
    {
        return self::whereBetween('run_date', [$startDate, $endDate]);
    }

    /**
     * Get efficiency (km per liter if fuel data available)
     */
    public function getEfficiencyAttribute()
    {
        if ($this->fuel_consumed > 0) {
            return round($this->daily_km / $this->fuel_consumed, 2);
        }
        return null;
    }

    /**
     * Calculate total cost per km
     */
    public function getCostPerKmAttribute()
    {
        if ($this->daily_km > 0) {
            return round($this->fuel_cost / $this->daily_km, 2);
        }
        return 0;
    }
}