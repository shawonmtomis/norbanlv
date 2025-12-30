<?php

namespace App\Http\Controllers\VehicleManagement;

use App\Http\Controllers\Controller;
use App\Models\VehicleManagement\Vehicle;
use App\Models\VehicleManagement\Driver;
use App\Models\VehicleManagement\Trip;
use App\Models\VehicleManagement\FuelLog;
use App\Models\VehicleManagement\MaintenanceLog;
use App\Models\VehicleManagement\Invoice;
use App\Models\VehicleManagement\VehicleCustomer;
use App\Models\VehicleManagement\DailyKmRun;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportsController extends Controller
{
    /**
     * Display reports dashboard
     */
    public function index(Request $request)
    {
        $vehicles = Vehicle::orderBy('registration_no')->get();
        $drivers = Driver::where('status', 'active')->orderBy('name')->get();
        $customers = VehicleCustomer::where('status', 'active')->orderBy('name')->get();
        
        // Summary statistics for dashboard
        $stats = [
            'total_trips' => Trip::count(),
            'total_vehicles' => Vehicle::count(),
            'active_vehicles' => Vehicle::where('status', 'active')->count(),
            'total_drivers' => Driver::where('status', 'active')->count(),
            'monthly_revenue' => Trip::where('status', 'completed')
                ->whereMonth('trip_date', now()->month)
                ->whereYear('trip_date', now()->year)
                ->sum('total_amount'),
            'monthly_fuel_cost' => FuelLog::whereMonth('fuel_date', now()->month)
                ->whereYear('fuel_date', now()->year)
                ->sum('total_amount'),
            'pending_maintenance' => MaintenanceLog::where('status', 'scheduled')->count(),
        ];

        return view('vehicle.reports.index', compact('vehicles', 'drivers', 'customers', 'stats'));
    }

    /**
     * Trip Report
     */
    public function trips(Request $request)
    {
        $query = Trip::with(['vehicle', 'driver', 'customer']);

        // Apply filters
        if ($request->filled('date_from')) {
            $query->whereDate('trip_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('trip_date', '<=', $request->date_to);
        }

        if ($request->filled('vehicle_id')) {
            $query->where('vehicle_id', $request->vehicle_id);
        }

        if ($request->filled('driver_id')) {
            $query->where('driver_id', $request->driver_id);
        }

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $trips = $query->orderByDesc('trip_date')->paginate(50);

        // Summary calculations
        $totalTrips = $trips->total();
        $totalKm = $trips->sum('total_km');
        $totalRevenue = $trips->sum('total_amount');
        $avgTripTime = $trips->avg('total_minutes');

        $summary = [
            'total_trips' => $totalTrips ?? 0,
            'total_km' => $totalKm ?? 0,
            'total_revenue' => $totalRevenue ?? 0,
            'avg_trip_time' => $avgTripTime ?? 0,
            'avg_km_per_trip' => $totalTrips > 0 ? ($totalKm / $totalTrips) : 0,
        ];

        $vehicles = Vehicle::orderBy('registration_no')->get();
        $drivers = Driver::where('status', 'active')->orderBy('name')->get();
        $customers = VehicleCustomer::where('status', 'active')->orderBy('name')->get();

        return view('vehicle.reports.trips', compact('trips', 'summary', 'vehicles', 'drivers', 'customers'));
    }

    /**
     * Billing Report
     */
    public function billing(Request $request)
    {
        $query = Trip::with(['vehicle', 'customer'])->where('status', 'completed');

        // Apply filters
        if ($request->filled('date_from')) {
            $query->whereDate('trip_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('trip_date', '<=', $request->date_to);
        }

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        $trips = $query->orderByDesc('trip_date')->paginate(50);

        // Billing summary by customer
        $customerSummary = Trip::select([
            'customer_id',
            DB::raw('COUNT(*) as trip_count'),
            DB::raw('SUM(total_km) as total_km'),
            DB::raw('SUM(km_charge) as km_charge'),
            DB::raw('SUM(ot_charge) as ot_charge'),
            DB::raw('SUM(weekend_adjustment) as weekend_adjustment'),
            DB::raw('SUM(total_amount) as total_amount')
        ])
        ->with('customer')
        ->where('status', 'completed')
        ->when($request->filled('date_from'), function($q) use ($request) {
            $q->whereDate('trip_date', '>=', $request->date_from);
        })
        ->when($request->filled('date_to'), function($q) use ($request) {
            $q->whereDate('trip_date', '<=', $request->date_to);
        })
        ->groupBy('customer_id')
        ->get();

        $vehicles = Vehicle::orderBy('registration_no')->get();
        $customers = VehicleCustomer::where('status', 'active')->orderBy('name')->get();

        // Overall summary
        $summary = [
            'total_revenue' => $trips->sum('total_amount') ?? 0,
            'total_trips' => $trips->count() ?? 0,
            'total_customers' => $customerSummary->count() ?? 0,
            'paid_amount' => 0,
            'pending_amount' => $trips->sum('total_amount') ?? 0,
            'overdue_amount' => 0,
        ];

        return view('vehicle.reports.billing', compact('trips', 'customerSummary', 'vehicles', 'customers', 'summary'));
    }

    /**
     * Fuel Report
     */
    public function fuel(Request $request)
    {
        $query = FuelLog::with(['vehicle']);

        // Apply filters
        if ($request->filled('date_from')) {
            $query->whereDate('fuel_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('fuel_date', '<=', $request->date_to);
        }

        if ($request->filled('vehicle_id')) {
            $query->where('vehicle_id', $request->vehicle_id);
        }

        $fuelLogs = $query->orderByDesc('fuel_date')->paginate(50);

        // Fuel summary by vehicle
        $vehicleSummary = FuelLog::select([
            'vehicle_id',
            DB::raw('COUNT(*) as fuel_count'),
            DB::raw('SUM(quantity) as total_quantity'),
            DB::raw('SUM(total_amount) as total_cost'),
            DB::raw('AVG(rate_per_unit) as avg_rate')
        ])
        ->with('vehicle')
        ->when($request->filled('date_from'), function($q) use ($request) {
            $q->whereDate('fuel_date', '>=', $request->date_from);
        })
        ->when($request->filled('date_to'), function($q) use ($request) {
            $q->whereDate('fuel_date', '<=', $request->date_to);
        })
        ->groupBy('vehicle_id')
        ->get();

        $vehicles = Vehicle::orderBy('registration_no')->get();

        // Calculate average fuel efficiency and cost per km
        $totalDistance = Trip::whereBetween('trip_date', [
            $request->input('date_from', '1970-01-01'),
            $request->input('date_to', now()->format('Y-m-d'))
        ])->sum('distance');

        $totalFuel = $fuelLogs->sum('quantity');
        $totalCost = $fuelLogs->sum('total_amount');

        $avgFuelEfficiency = ($totalFuel > 0 && $totalDistance > 0) ? ($totalDistance / $totalFuel) : 0;
        $avgCostPerKm = ($totalDistance > 0) ? ($totalCost / $totalDistance) : 0;

        $summary = [
            'total_fuel_liters' => $totalFuel,
            'total_fuel_cost' => $totalCost,
            'total_refills' => $fuelLogs->count(),
            'avg_fuel_rate' => $fuelLogs->avg('rate_per_unit'),
            'avg_fuel_efficiency' => $avgFuelEfficiency,
            'avg_cost_per_km' => $avgCostPerKm,
        ];

        return view('vehicle.reports.fuel', [
            'fuelLogs' => $fuelLogs,
            'fuel_logs' => $fuelLogs,
            'vehicleSummary' => $vehicleSummary,
            'vehicle_fuel_summary' => $vehicleSummary,
            'vehicles' => $vehicles,
            'summary' => $summary,
            'chart_data' => [
                'labels' => [],
                'efficiency' => [],
            ],
        ]);
    }

    /**
     * Maintenance Report
     */
    public function maintenance(Request $request)
    {
        $query = MaintenanceLog::with(['vehicle']);

        // Apply filters
        if ($request->filled('date_from')) {
            $query->whereDate('maintenance_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('maintenance_date', '<=', $request->date_to);
        }

        if ($request->filled('vehicle_id')) {
            $query->where('vehicle_id', $request->vehicle_id);
        }

        if ($request->filled('maintenance_type')) {
            $query->where('maintenance_type', $request->maintenance_type);
        }

        $maintenanceLogs = $query->orderByDesc('maintenance_date')->paginate(50);

        // Maintenance summary
        $maintenanceSummary = MaintenanceLog::select([
            'vehicle_id',
            'maintenance_type',
            DB::raw('COUNT(*) as maintenance_count'),
            DB::raw('SUM(cost) as total_cost'),
            DB::raw('AVG(cost) as avg_cost')
        ])
        ->with('vehicle')
        ->when($request->filled('date_from'), function($q) use ($request) {
            $q->whereDate('maintenance_date', '>=', $request->date_from);
        })
        ->when($request->filled('date_to'), function($q) use ($request) {
            $q->whereDate('maintenance_date', '<=', $request->date_to);
        })
        ->groupBy('vehicle_id', 'maintenance_type')
        ->get();

        $vehicles = Vehicle::orderBy('registration_no')->get();

        // Overall summary
        $summary = [
            'total_maintenance_logs' => $maintenanceLogs->count() ?? 0,
            'total_maintenance_cost' => $maintenanceLogs->sum('cost') ?? 0,
            'avg_maintenance_cost' => $maintenanceLogs->avg('cost') ?? 0,
            'pending_maintenance' => MaintenanceLog::where('status', 'scheduled')->count() ?? 0,
            'avg_cost_per_maintenance' => $maintenanceLogs->count() > 0 ? ($maintenanceLogs->sum('cost') / $maintenanceLogs->count()) : 0,
        ];

        return view('vehicle.reports.maintenance', [
            'maintenanceLogs' => $maintenanceLogs,
            'maintenance_logs' => $maintenanceLogs,
            'maintenanceSummary' => $maintenanceSummary,
            'vehicle_maintenance_summary' => $maintenanceSummary,
            'vehicles' => $vehicles,
            'summary' => $summary,
            'upcoming_maintenance' => [],
            'chart_data' => [
                'labels' => [],
                'costs' => [],
            ],
        ]);
    }

    /**
     * Cost Report
     */
    public function cost(Request $request)
    {
        $dateFrom = $request->input('date_from', now()->startOfMonth()->toDateString());
        $dateTo = $request->input('date_to', now()->toDateString());

        // Vehicle-wise cost breakdown
        $vehicleCosts = Vehicle::select('vehicles.*')
            ->with(['trips' => function($q) use ($dateFrom, $dateTo) {
                $q->whereDate('trip_date', '>=', $dateFrom)
                  ->whereDate('trip_date', '<=', $dateTo)
                  ->where('status', 'completed');
            }, 'fuelLogs' => function($q) use ($dateFrom, $dateTo) {
                $q->whereDate('fuel_date', '>=', $dateFrom)
                  ->whereDate('fuel_date', '<=', $dateTo);
            }, 'maintenanceLogs' => function($q) use ($dateFrom, $dateTo) {
                $q->whereDate('maintenance_date', '>=', $dateFrom)
                  ->whereDate('maintenance_date', '<=', $dateTo);
            }])
            ->get();

        // Calculate costs for each vehicle
        $costData = $vehicleCosts->map(function($vehicle) {
            $fuelCost = $vehicle->fuelLogs->sum('total_amount');
            $maintenanceCost = $vehicle->maintenanceLogs->sum('cost');
            $revenue = $vehicle->trips->sum('total_amount');
            $totalKm = $vehicle->trips->sum('total_km');

            return [
                'vehicle' => $vehicle,
                'fuel_cost' => $fuelCost,
                'maintenance_cost' => $maintenanceCost,
                'total_cost' => $fuelCost + $maintenanceCost,
                'revenue' => $revenue,
                'profit' => $revenue - ($fuelCost + $maintenanceCost),
                'total_km' => $totalKm,
                'cost_per_km' => $totalKm > 0 ? ($fuelCost + $maintenanceCost) / $totalKm : 0,
            ];
        });

        // Overall summary
        $summary = [
            'total_fuel_cost' => $costData->sum('fuel_cost') ?? 0,
            'total_maintenance_cost' => $costData->sum('maintenance_cost') ?? 0,
            'total_costs' => $costData->sum('total_cost') ?? 0,
            'total_revenue' => $costData->sum('revenue') ?? 0,
            'net_profit' => $costData->sum('profit') ?? 0,
            'total_km' => $costData->sum('total_km') ?? 0,
            'profit_margin' => ($costData->sum('revenue') > 0) ? (($costData->sum('profit') / $costData->sum('revenue')) * 100) : 0,
        ];

        $vehicles = Vehicle::orderBy('registration_no')->get();

        return view('vehicle.reports.cost', [
            'costData' => $costData,
            'vehicle_cost_analysis' => $costData,
            'summary' => $summary,
            'vehicles' => $vehicles,
            'monthly_cost_summary' => [],
            'cost_transactions' => [],
            'cost_breakdown' => [],
            'trend_data' => [],
        ]);
    }

    /**
     * Export report to PDF
     */
    public function export(Request $request)
    {
        $reportType = $request->input('type');
        $format = $request->input('format', 'pdf');

        switch ($reportType) {
            case 'trips':
                $data = $this->trips($request)->getData();
                break;
            case 'billing':
                $data = $this->billing($request)->getData();
                break;
            case 'fuel':
                $data = $this->fuel($request)->getData();
                break;
            case 'maintenance':
                $data = $this->maintenance($request)->getData();
                break;
            case 'cost':
                $data = $this->cost($request)->getData();
                break;
            default:
                return redirect()->back()->with('error', 'Invalid report type');
        }

        if ($format === 'pdf') {
            $pdf = PDF::loadView("vehicle.reports.{$reportType}-pdf", $data);
            return $pdf->download("vehicle-{$reportType}-report-" . date('Y-m-d') . '.pdf');
        }

        // Additional export formats can be added here (Excel, CSV, etc.)
        
        return redirect()->back()->with('error', 'Export format not supported');
    }
}