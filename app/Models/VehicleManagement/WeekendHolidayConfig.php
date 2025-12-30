<?php

namespace App\Models\VehicleManagement;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WeekendHolidayConfig extends Model
{
    protected $table = 'weekend_holiday_config';

    protected $fillable = [
        'type',
        'name',
        'date',
        'day_of_week',
        'multiplier',
        'extra_rate',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
        'multiplier' => 'decimal:2',
        'extra_rate' => 'decimal:2',
        'is_active' => 'boolean',
        'day_of_week' => 'integer',
    ];

    /**
     * Get weekend configurations
     */
    public static function getWeekendConfig()
    {
        return self::where('type', 'weekend')
                   ->where('is_active', true)
                   ->get();
    }

    /**
     * Get holiday configurations for a date range
     */
    public static function getHolidaysInRange($startDate, $endDate)
    {
        return self::where('type', 'holiday')
                   ->where('is_active', true)
                   ->whereBetween('date', [$startDate, $endDate])
                   ->get();
    }

    /**
     * Check if a date is weekend
     */
    public static function isWeekend($date)
    {
        $dayOfWeek = date('w', strtotime($date));
        return self::where('type', 'weekend')
                   ->where('day_of_week', $dayOfWeek)
                   ->where('is_active', true)
                   ->exists();
    }

    /**
     * Check if a date is holiday
     */
    public static function isHoliday($date)
    {
        return self::where('type', 'holiday')
                   ->where('date', $date)
                   ->where('is_active', true)
                   ->exists();
    }

    /**
     * Get weekend/holiday multiplier for a date
     */
    public static function getRateMultiplier($date)
    {
        $dayOfWeek = date('w', strtotime($date));
        
        // Check holiday first
        $holiday = self::where('type', 'holiday')
                       ->where('date', $date)
                       ->where('is_active', true)
                       ->first();
        
        if ($holiday) {
            return $holiday->multiplier;
        }
        
        // Check weekend
        $weekend = self::where('type', 'weekend')
                       ->where('day_of_week', $dayOfWeek)
                       ->where('is_active', true)
                       ->first();
        
        return $weekend ? $weekend->multiplier : 1.0;
    }
}