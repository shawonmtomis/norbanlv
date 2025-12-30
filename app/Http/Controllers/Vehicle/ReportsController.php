<?php

namespace App\Http\Controllers\Vehicle;

use App\Http\Controllers\Controller;
use App\Models\Vehicle\AuditLog;
use App\Models\Vehicle\Vehicle;
use App\Models\Vehicle\Driver;
use App\Models\Vehicle\VehicleTrip;
use App\Models\Vehicle\FuelLog;
use App\Models\Vehicle\MaintenanceLog;
use App\Models\Vehicle\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PDF;

class ReportsController extends Controller
{
    /**
     * Display reports dashboard
     */
    public function index(Request $request)
    {
        $vehicles = Vehicle::where('status', 'active')->orderBy('plate_number')->get();
        $drivers = Driver::where('status', 'active')->orderBy('name')->get();
        
        $data = [
            'vehicles' => $vehicles,
            'drivers' => $drivers
        ];

        // Generate report data based on request
        if ($request->filled('report_type')) {
            $reportData = $this->generateReportData($request);
            $data = array_merge($data, $reportData);
        }

        return view('vehicle.reports.index', $data);
    }

    /**
     * Generate report data based on type
     */
    private function generateReportData(Request $request)
    {
        $reportType = $request->input('report_type');
        $dateFrom = $request->input('date_from', date('Y-m-01'));
        $dateTo = $request->input('date_to', date('Y-m-d'));
        $vehicleId = $request->input('vehicle_id');
        $driverId = $request->input('driver_id');

        switch ($reportType) {
            case 'vehicle_performance':
                return $this->getVehiclePerformanceData($dateFrom, $dateTo, $vehicleId);
            
            case 'fuel_consumption':
                return $this->getFuelConsumptionData($dateFrom, $dateTo, $vehicleId);
            
            case 'driver_performance':
                return $this->getDriverPerformanceData($dateFrom, $dateTo, $driverId);
            
            case 'trip_analysis':
                return $this->getTripAnalysisData($dateFrom, $dateTo, $vehicleId, $driverId);
            
            case 'maintenance_summary':
                return $this->getMaintenanceSummaryData($dateFrom, $dateTo, $vehicleId);
            
            case 'financial_overview':
                return $this->getFinancialOverviewData($dateFrom, $dateTo, $vehicleId);
            
            case 'daily_operations':
                return $this->getDailyOperationsData($dateFrom, $dateTo, $vehicleId);
            
            default:
                return [];
        }
    }

    /**
     * Vehicle Performance Report
     */
    private function getVehiclePerformanceData($dateFrom, $dateTo, $vehicleId = null)
    {
        $query = Vehicle::with(['trips', 'fuelLogs', 'maintenanceLogs'])
            ->select('vehicles.*')
            ->addSelect([
                'total_trips' => VehicleTrip::selectRaw('COUNT(*)')
                    ->whereColumn('vehicle_id', 'vehicles.id')
                    ->whereBetween('trip_date', [$dateFrom, $dateTo]),
                'total_km' => VehicleTrip::selectRaw('SUM(total_km)')
                    ->whereColumn('vehicle_id', 'vehicles.id')
                    ->whereBetween('trip_date', [$dateFrom, $dateTo]),
                'total_fuel_cost' => FuelLog::selectRaw('SUM(total_cost)')
                    ->whereColumn('vehicle_id', 'vehicles.id')
                    ->whereBetween('fuel_date', [$dateFrom, $dateTo]),
                'total_maintenance_cost' => MaintenanceLog::selectRaw('SUM(cost)')
                    ->whereColumn('vehicle_id', 'vehicles.id')
                    ->whereBetween('service_date', [$dateFrom, $dateTo])
            ]);

        if ($vehicleId) {
            $query->where('id', $vehicleId);
        }

        $vehicles = $query->get()->map(function ($vehicle) {
            $vehicle->avg_fuel_efficiency = $vehicle->total_km && $vehicle->fuelLogs->sum('fuel_quantity') 
                ? round($vehicle->total_km / $vehicle->fuelLogs->sum('fuel_quantity'), 2) 
                : 0;
            
            $vehicle->utilization_rate = $vehicle->total_trips 
                ? round(($vehicle->total_km / ($vehicle->total_trips * 100)) * 100, 1) 
                : 0;

            return $vehicle;
        });

        return [
            'performance_data' => $vehicles,
            'summary' => [
                'total_vehicles' => $vehicles->count(),
                'total_km_all' => $vehicles->sum('total_km'),
                'avg_efficiency' => $vehicles->avg('avg_fuel_efficiency'),
                'total_fuel_cost_all' => $vehicles->sum('total_fuel_cost'),
                'total_maintenance_cost_all' => $vehicles->sum('total_maintenance_cost')
            ]
        ];
    }

    /**
     * Fuel Consumption Report
     */
    private function getFuelConsumptionData($dateFrom, $dateTo, $vehicleId = null)
    {
        $query = FuelLog::with(['vehicle'])
            ->whereBetween('fuel_date', [$dateFrom, $dateTo]);

        if ($vehicleId) {
            $query->where('vehicle_id', $vehicleId);
        }

        $fuelLogs = $query->get();

        // Group by vehicle
        $fuelByVehicle = $fuelLogs->groupBy('vehicle_id')->map(function ($logs) {
            $vehicle = $logs->first()->vehicle;
            return [
                'vehicle' => $vehicle,
                'total_quantity' => $logs->sum('fuel_quantity'),
                'total_cost' => $logs->sum('total_cost'),
                'avg_price_per_liter' => $logs->avg('price_per_liter'),
                'fuel_logs_count' => $logs->count(),
                'efficiency' => $this->calculateVehicleEfficiency($vehicle->id, $dateFrom, $dateTo)
            ];
        });

        // Group by fuel type
        $fuelByType = $fuelLogs->groupBy('fuel_type')->map(function ($logs, $type) {
            return [
                'fuel_type' => $type,
                'total_quantity' => $logs->sum('fuel_quantity'),
                'total_cost' => $logs->sum('total_cost'),
                'avg_price' => $logs->avg('price_per_liter'),
                'logs_count' => $logs->count()
            ];
        });

        return [
            'fuel_logs' => $fuelLogs,
            'fuel_by_vehicle' => $fuelByVehicle,
            'fuel_by_type' => $fuelByType,
            'summary' => [
                'total_fuel_quantity' => $fuelLogs->sum('fuel_quantity'),
                'total_fuel_cost' => $fuelLogs->sum('total_cost'),
                'avg_price_per_liter' => $fuelLogs->avg('price_per_liter'),
                'total_entries' => $fuelLogs->count()
            ]
        ];
    }

    /**
     * Driver Performance Report
     */
    private function getDriverPerformanceData($dateFrom, $dateTo, $driverId = null)
    {
        $query = Driver::with(['trips', 'vehicles'])
            ->select('drivers.*')
            ->addSelect([
                'total_trips' => VehicleTrip::selectRaw('COUNT(*)')
                    ->whereColumn('driver_id', 'drivers.id')
                    ->whereBetween('trip_date', [$dateFrom, $dateTo]),
                'total_km' => VehicleTrip::selectRaw('SUM(total_km)')
                    ->whereColumn('driver_id', 'drivers.id')
                    ->whereBetween('trip_date', [$dateFrom, $dateTo]),
                'total_revenue' => VehicleTrip::selectRaw('SUM(total_amount)')
                    ->whereColumn('driver_id', 'drivers.id')
                    ->whereBetween('trip_date', [$dateFrom, $dateTo])
            ]);

        if ($driverId) {
            $query->where('id', $driverId);
        }

        $drivers = $query->get()->map(function ($driver) use ($dateFrom, $dateTo) {
            $driver->avg_km_per_trip = $driver->total_trips ? round($driver->total_km / $driver->total_trips, 1) : 0;
            $driver->avg_revenue_per_trip = $driver->total_trips ? round($driver->total_revenue / $driver->total_trips, 2) : 0;
            $driver->working_days = $this->getDriverWorkingDays($driver->id, $dateFrom, $dateTo);
            
            return $driver;
        });

        return [
            'driver_data' => $drivers,
            'summary' => [
                'total_drivers' => $drivers->count(),
                'total_trips_all' => $drivers->sum('total_trips'),
                'total_km_all' => $drivers->sum('total_km'),
                'total_revenue_all' => $drivers->sum('total_revenue')
            ]
        ];
    }

    /**
     * Trip Analysis Report
     */
    private function getTripAnalysisData($dateFrom, $dateTo, $vehicleId = null, $driverId = null)
    {
        $query = VehicleTrip::with(['vehicle', 'driver', 'customer', 'rateCard'])
            ->whereBetween('trip_date', [$dateFrom, $dateTo]);

        if ($vehicleId) {
            $query->where('vehicle_id', $vehicleId);
        }

        if ($driverId) {
            $query->where('driver_id', $driverId);
        }

        $trips = $query->get();

        // Analysis by customer
        $tripsByCustomer = $trips->groupBy('customer_id')->map(function ($customerTrips) {
            $customer = $customerTrips->first()->customer;
            return [
                'customer' => $customer,
                'trip_count' => $customerTrips->count(),
                'total_km' => $customerTrips->sum('total_km'),
                'total_amount' => $customerTrips->sum('total_amount'),
                'avg_trip_amount' => $customerTrips->avg('total_amount')
            ];
        });

        // Analysis by route
        $tripsByRoute = $trips->groupBy(function ($trip) {
            return $trip->start_location . ' → ' . $trip->end_location;
        })->map(function ($routeTrips, $route) {
            return [
                'route' => $route,
                'trip_count' => $routeTrips->count(),
                'total_km' => $routeTrips->sum('total_km'),
                'avg_km' => $routeTrips->avg('total_km'),
                'total_amount' => $routeTrips->sum('total_amount')
            ];
        });

        return [
            'trips' => $trips,
            'trips_by_customer' => $tripsByCustomer,
            'trips_by_route' => $tripsByRoute,
            'summary' => [
                'total_trips' => $trips->count(),
                'total_km' => $trips->sum('total_km'),
                'total_revenue' => $trips->sum('total_amount'),
                'avg_trip_value' => $trips->avg('total_amount'),
                'unique_customers' => $trips->unique('customer_id')->count(),
                'unique_routes' => $tripsByRoute->count()
            ]
        ];
    }

    /**
     * Maintenance Summary Report
     */
    private function getMaintenanceSummaryData($dateFrom, $dateTo, $vehicleId = null)
    {
        $query = MaintenanceLog::with(['vehicle'])
            ->whereBetween('service_date', [$dateFrom, $dateTo]);

        if ($vehicleId) {
            $query->where('vehicle_id', $vehicleId);
        }

        $maintenanceLogs = $query->get();

        // Group by vehicle
        $maintenanceByVehicle = $maintenanceLogs->groupBy('vehicle_id')->map(function ($logs) {
            $vehicle = $logs->first()->vehicle;
            return [
                'vehicle' => $vehicle,
                'total_cost' => $logs->sum('cost'),
                'service_count' => $logs->count(),
                'last_service' => $logs->max('service_date'),
                'avg_cost_per_service' => $logs->avg('cost')
            ];
        });

        // Group by service type
        $maintenanceByType = $maintenanceLogs->groupBy('service_type')->map(function ($logs, $type) {
            return [
                'service_type' => $type,
                'total_cost' => $logs->sum('cost'),
                'service_count' => $logs->count(),
                'avg_cost' => $logs->avg('cost')
            ];
        });

        return [
            'maintenance_logs' => $maintenanceLogs,
            'maintenance_by_vehicle' => $maintenanceByVehicle,
            'maintenance_by_type' => $maintenanceByType,
            'summary' => [
                'total_maintenance_cost' => $maintenanceLogs->sum('cost'),
                'total_services' => $maintenanceLogs->count(),
                'avg_service_cost' => $maintenanceLogs->avg('cost'),
                'vehicles_serviced' => $maintenanceLogs->unique('vehicle_id')->count()
            ]
        ];
    }

    /**
     * Financial Overview Report
     */
    private function getFinancialOverviewData($dateFrom, $dateTo, $vehicleId = null)
    {
        // Revenue from trips
        $revenueQuery = VehicleTrip::whereBetween('trip_date', [$dateFrom, $dateTo]);
        if ($vehicleId) $revenueQuery->where('vehicle_id', $vehicleId);
        $totalRevenue = $revenueQuery->sum('total_amount');

        // Fuel costs
        $fuelCostQuery = FuelLog::whereBetween('fuel_date', [$dateFrom, $dateTo]);
        if ($vehicleId) $fuelCostQuery->where('vehicle_id', $vehicleId);
        $totalFuelCost = $fuelCostQuery->sum('total_cost');

        // Maintenance costs
        $maintenanceCostQuery = MaintenanceLog::whereBetween('service_date', [$dateFrom, $dateTo]);
        if ($vehicleId) $maintenanceCostQuery->where('vehicle_id', $vehicleId);
        $totalMaintenanceCost = $maintenanceCostQuery->sum('cost');

        // Driver payments (if applicable)
        $driverPayments = 0; // Implement if you have driver payment tracking

        // Monthly breakdown
        $monthlyData = [];
        $start = new \DateTime($dateFrom);
        $end = new \DateTime($dateTo);
        $interval = new \DateInterval('P1M');
        $period = new \DatePeriod($start, $interval, $end);

        foreach ($period as $month) {
            $monthStart = $month->format('Y-m-01');
            $monthEnd = $month->format('Y-m-t');
            
            $monthRevenue = VehicleTrip::whereBetween('trip_date', [$monthStart, $monthEnd]);
            $monthFuelCost = FuelLog::whereBetween('fuel_date', [$monthStart, $monthEnd]);
            $monthMaintenanceCost = MaintenanceLog::whereBetween('service_date', [$monthStart, $monthEnd]);
            
            if ($vehicleId) {
                $monthRevenue->where('vehicle_id', $vehicleId);
                $monthFuelCost->where('vehicle_id', $vehicleId);
                $monthMaintenanceCost->where('vehicle_id', $vehicleId);
            }
            
            $monthlyData[] = [
                'month' => $month->format('M Y'),
                'revenue' => $monthRevenue->sum('total_amount'),
                'fuel_cost' => $monthFuelCost->sum('total_cost'),
                'maintenance_cost' => $monthMaintenanceCost->sum('cost')
            ];
        }

        return [
            'financial_summary' => [
                'total_revenue' => $totalRevenue,
                'total_fuel_cost' => $totalFuelCost,
                'total_maintenance_cost' => $totalMaintenanceCost,
                'total_driver_payments' => $driverPayments,
                'total_expenses' => $totalFuelCost + $totalMaintenanceCost + $driverPayments,
                'net_profit' => $totalRevenue - ($totalFuelCost + $totalMaintenanceCost + $driverPayments),
                'profit_margin' => $totalRevenue ? round((($totalRevenue - ($totalFuelCost + $totalMaintenanceCost + $driverPayments)) / $totalRevenue) * 100, 2) : 0
            ],
            'monthly_data' => $monthlyData
        ];
    }

    /**
     * Daily Operations Report
     */
    private function getDailyOperationsData($dateFrom, $dateTo, $vehicleId = null)
    {
        $dailyData = [];
        $start = new \DateTime($dateFrom);
        $end = new \DateTime($dateTo);
        $interval = new \DateInterval('P1D');
        $period = new \DatePeriod($start, $interval, $end);

        foreach ($period as $day) {
            $date = $day->format('Y-m-d');
            
            $dayTrips = VehicleTrip::whereDate('trip_date', $date);
            $dayFuel = FuelLog::whereDate('fuel_date', $date);
            
            if ($vehicleId) {
                $dayTrips->where('vehicle_id', $vehicleId);
                $dayFuel->where('vehicle_id', $vehicleId);
            }
            
            $dailyData[] = [
                'date' => $date,
                'day_name' => $day->format('l'),
                'trips_count' => $dayTrips->count(),
                'total_km' => $dayTrips->sum('total_km'),
                'revenue' => $dayTrips->sum('total_amount'),
                'fuel_quantity' => $dayFuel->sum('fuel_quantity'),
                'fuel_cost' => $dayFuel->sum('total_cost'),
                'active_vehicles' => $dayTrips->distinct('vehicle_id')->count()
            ];
        }

        return [
            'daily_operations' => $dailyData,
            'summary' => [
                'total_operating_days' => count($dailyData),
                'avg_daily_revenue' => collect($dailyData)->avg('revenue'),
                'avg_daily_trips' => collect($dailyData)->avg('trips_count'),
                'avg_daily_km' => collect($dailyData)->avg('total_km')
            ]
        ];
    }

    /**
     * Export report to PDF/Excel
     */
    public function export(Request $request)
    {
        $reportData = $this->generateReportData($request);
        $reportType = $request->input('report_type');
        $format = $request->input('format', 'pdf');

        if ($format === 'pdf') {
            $pdf = PDF::loadView('vehicle.reports.export.' . $reportType, $reportData);
            return $pdf->download($reportType . '_report_' . date('Y-m-d') . '.pdf');
        }

        // Excel export logic here
        // You can use Laravel Excel package for this
        
        return response()->json(['error' => 'Export format not supported'], 400);
    }

    /**
     * Helper methods
     */
    private function calculateVehicleEfficiency($vehicleId, $dateFrom, $dateTo)
    {
        $totalKm = VehicleTrip::where('vehicle_id', $vehicleId)
            ->whereBetween('trip_date', [$dateFrom, $dateTo])
            ->sum('total_km');

        $totalFuel = FuelLog::where('vehicle_id', $vehicleId)
            ->whereBetween('fuel_date', [$dateFrom, $dateTo])
            ->sum('fuel_quantity');

        return $totalFuel > 0 ? round($totalKm / $totalFuel, 2) : 0;
    }

    private function getDriverWorkingDays($driverId, $dateFrom, $dateTo)
    {
        return VehicleTrip::where('driver_id', $driverId)
            ->whereBetween('trip_date', [$dateFrom, $dateTo])
            ->distinct('trip_date')
            ->count('trip_date');
    }
}