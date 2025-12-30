<?php

namespace App\Services\VehicleManagement;

use App\Models\VehicleManagement\Trip;
use App\Models\VehicleManagement\RateCard;
use Carbon\Carbon;

/**
 * Vehicle Billing Service
 *
 * Handles all billing calculations for vehicle trips including
 * KM charges, OT calculation, and weekend adjustments.
 */
class BillingService
{
    /**
     * Calculate trip billing
     */
    public function calculateTripBilling(Trip $trip): array
    {
        $rateCard = $this->getRateCard($trip);
        
        if (!$rateCard) {
            throw new \Exception('No applicable rate card found for this trip');
        }

        $calculations = [
            'rate_card_id' => $rateCard->id,
            'rate_card_name' => $rateCard->name,
            'total_km' => $this->calculateTotalKm($trip),
            'total_minutes' => $this->calculateTotalMinutes($trip),
            'ot_minutes' => $this->calculateOtMinutes($trip, $rateCard),
            'is_weekend' => $this->isWeekend($trip->trip_date),
            'is_holiday' => $this->isHoliday($trip->trip_date, $rateCard),
        ];

        // Calculate charges
        $calculations['km_charge'] = $this->calculateKmCharge($calculations['total_km'], $rateCard);
        $calculations['ot_charge'] = $this->calculateOtCharge($calculations['ot_minutes'], $rateCard);
        $calculations['subtotal'] = $calculations['km_charge'] + $calculations['ot_charge'];
        
        // Weekend/Holiday adjustment
        $calculations['weekend_adjustment'] = $this->calculateWeekendAdjustment(
            $calculations['subtotal'], 
            $rateCard, 
            $calculations['is_weekend'] || $calculations['is_holiday']
        );
        
        $calculations['total_amount'] = $calculations['subtotal'] + $calculations['weekend_adjustment'];

        return $calculations;
    }

    /**
     * Get applicable rate card for trip
     */
    protected function getRateCard(Trip $trip): ?RateCard
    {
        // Try customer specific rate
        if ($trip->customer_id) {
            $rate = RateCard::getApplicableRate('customer', $trip->customer_id, $trip->trip_date);
            if ($rate) return $rate;
        }

        // Try vehicle specific rate
        if ($trip->vehicle_id) {
            $rate = RateCard::getApplicableRate('vehicle', $trip->vehicle_id, $trip->trip_date);
            if ($rate) return $rate;
        }

        // Fall back to global rate
        return RateCard::getApplicableRate('global', null, $trip->trip_date);
    }

    /**
     * Calculate total KM
     */
    protected function calculateTotalKm(Trip $trip): float
    {
        if (!$trip->start_km || !$trip->end_km) return 0;
        
        return max(0, $trip->end_km - $trip->start_km);
    }

    /**
     * Calculate total minutes
     */
    protected function calculateTotalMinutes(Trip $trip): int
    {
        if (!$trip->start_time || !$trip->end_time) return 0;
        
        return $trip->start_time->diffInMinutes($trip->end_time);
    }

    /**
     * Calculate OT minutes
     */
    protected function calculateOtMinutes(Trip $trip, RateCard $rateCard): int
    {
        $totalMinutes = $this->calculateTotalMinutes($trip);
        $threshold = $rateCard->ot_threshold_minutes ?? 600; // Default 10 hours
        
        return max(0, $totalMinutes - $threshold);
    }

    /**
     * Calculate KM charge
     */
    protected function calculateKmCharge(float $totalKm, RateCard $rateCard): float
    {
        return $totalKm * $rateCard->rate_per_km;
    }

    /**
     * Calculate OT charge
     */
    protected function calculateOtCharge(int $otMinutes, RateCard $rateCard): float
    {
        return $otMinutes * $rateCard->rate_per_minute;
    }

    /**
     * Calculate weekend adjustment
     */
    protected function calculateWeekendAdjustment(float $subtotal, RateCard $rateCard, bool $isWeekendOrHoliday): float
    {
        if (!$isWeekendOrHoliday) return 0;

        switch ($rateCard->weekend_rule_type) {
            case 'multiplier':
                return $subtotal * ($rateCard->weekend_multiplier - 1);
            case 'fixed_rate':
                return $rateCard->weekend_fixed_rate ?? 0;
            case 'fixed_extra':
                return $rateCard->weekend_fixed_extra ?? 0;
            default:
                return 0;
        }
    }

    /**
     * Check if date is weekend
     */
    protected function isWeekend(Carbon $date): bool
    {
        return $date->isWeekend();
    }

    /**
     * Check if date is holiday
     */
    protected function isHoliday(Carbon $date, RateCard $rateCard): bool
    {
        $holidays = $rateCard->holiday_rules['dates'] ?? [];
        
        return in_array($date->format('Y-m-d'), $holidays);
    }

    /**
     * Calculate fuel cost per KM
     */
    public function calculateFuelCostPerKm($vehicleId, $startDate = null, $endDate = null): float
    {
        $trips = Trip::where('vehicle_id', $vehicleId)
                    ->where('status', 'completed');

        if ($startDate) {
            $trips->whereDate('trip_date', '>=', $startDate);
        }

        if ($endDate) {
            $trips->whereDate('trip_date', '<=', $endDate);
        }

        $totalKm = $trips->sum('total_km');
        
        $fuelCost = \App\Models\VehicleManagement\FuelLog::where('vehicle_id', $vehicleId);
        
        if ($startDate) {
            $fuelCost->whereDate('fuel_date', '>=', $startDate);
        }

        if ($endDate) {
            $fuelCost->whereDate('fuel_date', '<=', $endDate);
        }

        $totalFuelCost = $fuelCost->sum('total_amount');

        return $totalKm > 0 ? round($totalFuelCost / $totalKm, 2) : 0;
    }

    /**
     * Calculate driver earnings
     */
    public function calculateDriverEarnings($driverId, $month = null, $year = null): array
    {
        $query = Trip::where('driver_id', $driverId)
                    ->where('status', 'completed');

        if ($month && $year) {
            $query->whereMonth('trip_date', $month)
                  ->whereYear('trip_date', $year);
        }

        $trips = $query->get();

        return [
            'total_trips' => $trips->count(),
            'total_km' => $trips->sum('total_km'),
            'total_minutes' => $trips->sum('total_minutes'),
            'total_ot_minutes' => $trips->sum('ot_minutes'),
            'total_ot_hours' => round($trips->sum('ot_minutes') / 60, 2),
            'total_revenue' => $trips->sum('total_amount'),
            'avg_km_per_trip' => $trips->count() > 0 ? round($trips->sum('total_km') / $trips->count(), 2) : 0,
        ];
    }

    /**
     * Generate billing summary for customer
     */
    public function generateCustomerBillingSummary($customerId, $startDate, $endDate): array
    {
        $trips = Trip::where('customer_id', $customerId)
                    ->where('status', 'completed')
                    ->whereBetween('trip_date', [$startDate, $endDate])
                    ->with('vehicle')
                    ->get();

        $summary = [
            'period' => [
                'from' => $startDate,
                'to' => $endDate
            ],
            'totals' => [
                'trips' => $trips->count(),
                'km' => $trips->sum('total_km'),
                'minutes' => $trips->sum('total_minutes'),
                'ot_minutes' => $trips->sum('ot_minutes'),
                'km_charge' => $trips->sum('km_charge'),
                'ot_charge' => $trips->sum('ot_charge'),
                'weekend_charge' => $trips->sum('weekend_adjustment'),
                'total_amount' => $trips->sum('total_amount'),
            ],
            'breakdown_by_vehicle' => $trips->groupBy('vehicle_id')->map(function ($vehicleTrips) {
                return [
                    'vehicle' => $vehicleTrips->first()->vehicle->registration_no,
                    'trips' => $vehicleTrips->count(),
                    'km' => $vehicleTrips->sum('total_km'),
                    'amount' => $vehicleTrips->sum('total_amount'),
                ];
            })->values(),
            'trips' => $trips->map(function ($trip) {
                return [
                    'trip_no' => $trip->trip_no,
                    'date' => $trip->trip_date->format('Y-m-d'),
                    'vehicle' => $trip->vehicle->registration_no,
                    'km' => $trip->total_km,
                    'hours' => round($trip->total_minutes / 60, 2),
                    'amount' => $trip->total_amount,
                ];
            })
        ];

        return $summary;
    }
}