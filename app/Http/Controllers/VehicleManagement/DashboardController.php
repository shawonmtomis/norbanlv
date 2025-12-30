<?php

namespace App\Http\Controllers\VehicleManagement;

use App\Http\Controllers\Controller;
use App\Models\VehicleManagement\Vehicle;
use App\Models\VehicleManagement\Trip;
use App\Models\VehicleManagement\FuelLog;
use App\Models\VehicleManagement\VehicleMaintenanceLog;
use Illuminate\Http\Request;
use Carbon\Carbon;

/**
 * Vehicle Management Dashboard Controller
 *
 * Provides dashboard metrics and overview for vehicle management.
 */
class DashboardController extends Controller
{
    /**
     * Display vehicle management dashboard
     */
    public function index()
    {
        $data = [
            'totalVehicles' => Vehicle::count(),
            'activeVehicles' => Vehicle::where('status', 'active')->count(),
            'vehiclesInUse' => Vehicle::whereHas('activeTrips')->count(),
            'maintenanceDue' => Vehicle::maintenanceDue()->count(),
            'maintenanceVehicles' => Vehicle::where('status', 'maintenance')->count(),
            
            'tripsToday' => Trip::today()->count(),
            'todayTrips' => Trip::today()->count(),
            'ongoingTrips' => Trip::ongoing()->count(),
            'activeTrips' => Trip::ongoing()->count(),
            'completedTripsToday' => Trip::today()->completed()->count(),
            
            'totalKm' => Trip::completed()->sum('total_km') ?? 0,
            'todayKm' => Trip::today()->completed()->sum('total_km') ?? 0,
            'kmThisMonth' => Trip::thisMonth()->completed()->sum('total_km') ?? 0,
            'todayOtMinutes' => Trip::today()->completed()->sum('ot_minutes') ?? 0,
            
            'totalRevenue' => Trip::completed()->sum('total_amount') ?? 0,
            'revenueThisMonth' => Trip::thisMonth()->completed()->sum('total_amount') ?? 0,
            'revenueToday' => Trip::today()->completed()->sum('total_amount') ?? 0,
            
            'monthlyFuelCost' => FuelLog::thisMonth()->sum('total_amount') ?? 0,
            'monthlyMaintenanceCost' => VehicleMaintenanceLog::thisMonth()->sum('cost') ?? 0,
            
            'recentTrips' => Trip::with(['vehicle', 'driver', 'customer'])
                                ->orderBy('trip_date', 'desc')
                                ->limit(10)
                                ->get(),
                                
            'recentActivities' => Trip::with(['vehicle', 'driver', 'customer'])
                                    ->orderBy('created_at', 'desc')
                                    ->limit(10)
                                    ->get(),
                                    
            'vehicleStatus' => Vehicle::selectRaw('status, count(*) as count')
                                    ->groupBy('status')
                                    ->pluck('count', 'status')
                                    ->toArray(),
                                    
            'fuelEfficiency' => $this->getFuelEfficiencyData(),
            'maintenanceAlerts' => $this->getMaintenanceAlerts(),
            'activeTripsDetails' => Trip::with(['vehicle', 'driver', 'customer'])
                                      ->where('status', 'ongoing')
                                      ->orderBy('created_at', 'desc')
                                      ->get(),
        ];

        return view('vehicle.dashboard', $data);
    }

    /**
     * Get fuel efficiency data for chart
     */
    private function getFuelEfficiencyData()
    {
        return Vehicle::with(['trips' => function($query) {
                        $query->thisMonth()->completed();
                    }, 'fuelLogs' => function($query) {
                        $query->thisMonth();
                    }])
                    ->active()
                    ->get()
                    ->map(function($vehicle) {
                        $totalKm = $vehicle->trips->sum('total_km');
                        $totalFuel = $vehicle->fuelLogs->sum('quantity');
                        
                        return [
                            'vehicle' => $vehicle->registration_no,
                            'efficiency' => $totalFuel > 0 ? round($totalKm / $totalFuel, 2) : 0
                        ];
                    });
    }

    /**
     * Get maintenance alerts
     */
    private function getMaintenanceAlerts()
    {
        $alerts = collect();
        
        // Due maintenance
        $dueMaintenance = Vehicle::maintenanceDue()->with('latestTrip')->get();
        foreach($dueMaintenance as $vehicle) {
            $alerts->push((object)[
                'type' => 'maintenance_due',
                'vehicle' => $vehicle,
                'message' => 'Maintenance due (>5000 KM since last service)',
                'priority' => 'high'
            ]);
        }
        
        // Expired insurance
        $expiredInsurance = Vehicle::where('insurance_expiry', '<', now())
                                 ->where('status', 'active')
                                 ->get();
        foreach($expiredInsurance as $vehicle) {
            $alerts->push((object)[
                'type' => 'insurance_expired',
                'vehicle' => $vehicle,
                'message' => 'Insurance expired on ' . $vehicle->insurance_expiry->format('M d, Y'),
                'priority' => 'critical'
            ]);
        }
        
        // Expiring insurance
        $expiringInsurance = Vehicle::whereBetween('insurance_expiry', [now(), now()->addDays(30)])
                                  ->where('status', 'active')
                                  ->get();
        foreach($expiringInsurance as $vehicle) {
            $alerts->push((object)[
                'type' => 'insurance_expiring',
                'vehicle' => $vehicle,
                'message' => 'Insurance expires on ' . $vehicle->insurance_expiry->format('M d, Y'),
                'priority' => 'medium'
            ]);
        }
        
        return $alerts;
    }

    /**
     * Get KM statistics
     */
    public function getKmStats()
    {
        $data = [
            'today' => Trip::today()->completed()->sum('total_km') ?? 0,
            'yesterday' => Trip::whereDate('trip_date', Carbon::yesterday())
                             ->completed()
                             ->sum('total_km') ?? 0,
            'thisWeek' => Trip::whereBetween('trip_date', [
                             Carbon::now()->startOfWeek(),
                             Carbon::now()->endOfWeek()
                         ])
                         ->completed()
                         ->sum('total_km') ?? 0,
            'thisMonth' => Trip::thisMonth()->completed()->sum('total_km') ?? 0,
        ];

        return response()->json($data);
    }

    /**
     * Get trip statistics
     */
    public function getTripStats()
    {
        $data = [
            'ongoing' => Trip::ongoing()->count(),
            'completedToday' => Trip::today()->completed()->count(),
            'totalThisMonth' => Trip::thisMonth()->count(),
            'avgDailyTrips' => Trip::thisMonth()->count() / date('d'),
        ];

        return response()->json($data);
    }

    /**
     * Get recent activities
     */
    public function getRecentActivities()
    {
        $activities = collect();

        // Recent trips
        $recentTrips = Trip::with(['vehicle', 'driver'])
                          ->whereDate('created_at', '>=', now()->subDays(7))
                          ->orderBy('created_at', 'desc')
                          ->limit(5)
                          ->get()
                          ->map(function($trip) {
                              return [
                                  'type' => 'trip',
                                  'icon' => 'ti-car',
                                  'message' => "Trip {$trip->trip_no} started with {$trip->vehicle->registration_no}",
                                  'time' => $trip->created_at,
                                  'status' => $trip->status
                              ];
                          });

        // Recent fuel entries
        $recentFuel = FuelLog::with('vehicle')
                            ->whereDate('created_at', '>=', now()->subDays(7))
                            ->orderBy('created_at', 'desc')
                            ->limit(5)
                            ->get()
                            ->map(function($fuel) {
                                return [
                                    'type' => 'fuel',
                                    'icon' => 'ti-gas-station',
                                    'message' => "{$fuel->quantity}L fuel added to {$fuel->vehicle->registration_no}",
                                    'time' => $fuel->created_at,
                                    'amount' => $fuel->total_amount
                                ];
                            });

        $activities = $activities->merge($recentTrips)->merge($recentFuel)
                                ->sortByDesc('time')
                                ->take(10);

        return response()->json($activities->values());
    }
}