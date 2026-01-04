<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VehicleManagement\DashboardController;
use App\Http\Controllers\VehicleManagement\VehicleController;
use App\Http\Controllers\VehicleManagement\TripController;
use App\Http\Controllers\VehicleManagement\DriverController;
use App\Http\Controllers\VehicleManagement\CustomerController;
use App\Http\Controllers\VehicleManagement\RateCardController;
use App\Http\Controllers\VehicleManagement\InvoiceController;
use App\Http\Controllers\VehicleManagement\MaintenanceController;
use App\Http\Controllers\VehicleManagement\FuelController;
use App\Http\Controllers\VehicleManagement\DailyKmRunController;
use App\Http\Controllers\VehicleManagement\ConfigurationController;
use App\Http\Controllers\VehicleManagement\ReportsController;
use App\Http\Controllers\VehicleManagement\HolidayController;
// use App\Http\Controllers\VehicleManagement\AdvancedReportController;
use App\Http\Controllers\VehicleManagement\PaymentController;

/*
|--------------------------------------------------------------------------
| Vehicle Management Routes
|--------------------------------------------------------------------------
|
| This file contains all routes for the Vehicle Management module.
| All routes are grouped under 'vehicle-management' prefix and
| require authentication.
|
*/

Route::middleware(['auth'])->group(function () {
    
    // Vehicle Dashboard (using the expected route name)
    Route::get('vehicle/dashboard', [DashboardController::class, 'index'])->name('vehicle.dashboard');
    Route::get('vehicle/stats/km', [DashboardController::class, 'getKmStats'])->name('vehicle.stats.km');
    Route::get('vehicle/stats/trips', [DashboardController::class, 'getTripStats'])->name('vehicle.stats.trips');
    Route::get('vehicle/activities', [DashboardController::class, 'getRecentActivities'])->name('vehicle.activities');

    // Vehicles
    Route::resource('vehicles', VehicleController::class);
    Route::patch('vehicles/{vehicle}/status', [VehicleController::class, 'updateStatus'])->name('vehicles.status');
    Route::get('api/vehicles', [VehicleController::class, 'apiList'])->name('vehicles.api');
    Route::get('api/vehicles/{vehicle}/details', [VehicleController::class, 'getVehicleDetails'])->name('vehicles.details');

    // Trips (using expected route names)
    Route::prefix('vehicle')->name('vehicle.')->group(function () {
        Route::resource('trips', TripController::class);
        Route::patch('trips/{trip}/start', [TripController::class, 'start'])->name('trips.start');
        Route::patch('trips/{trip}/complete', [TripController::class, 'complete'])->name('trips.complete');
        Route::patch('trips/{trip}/cancel', [TripController::class, 'cancel'])->name('trips.cancel');
        Route::post('trips/calculate-preview', [TripController::class, 'calculatePreview'])->name('trips.calculate');
        Route::get('api/trips/ongoing', [TripController::class, 'getOngoingTrips'])->name('trips.ongoing');
        
        // Drivers
        Route::resource('drivers', DriverController::class);
        Route::patch('drivers/{driver}/toggle-status', [DriverController::class, 'toggleStatus'])->name('drivers.toggle-status');
        Route::get('api/drivers/available', [DriverController::class, 'getAvailableDrivers'])->name('drivers.available');
        Route::get('api/drivers/{driver}/stats', [DriverController::class, 'getDriverStats'])->name('drivers.stats');
        
        // Customers
        Route::resource('customers', CustomerController::class);
        Route::patch('customers/{customer}/toggle-status', [CustomerController::class, 'toggleStatus'])->name('customers.toggle-status');
        Route::get('api/customers/active', [CustomerController::class, 'getActiveCustomers'])->name('customers.active');
        Route::get('api/customers/{customer}/rate-cards', [CustomerController::class, 'getCustomerRateCards'])->name('customers.rate-cards');
        
        // Rate Cards
        Route::resource('rate-cards', RateCardController::class);
        Route::patch('rate-cards/{rateCard}/toggle-status', [RateCardController::class, 'toggleStatus'])->name('rate-cards.toggle-status');
        Route::get('api/rate-cards/active', [RateCardController::class, 'getActiveRateCards'])->name('rate-cards.active');
        Route::get('api/rate-cards/customer', [RateCardController::class, 'getCustomerRateCards'])->name('rate-cards.customer');
        Route::get('rate-cards/{rateCard}/duplicate', [RateCardController::class, 'duplicate'])->name('rate-cards.duplicate');
        
        // Invoices
        Route::resource('invoices', InvoiceController::class);
        Route::patch('invoices/{invoice}/mark-paid', [InvoiceController::class, 'markAsPaid'])->name('invoices.mark-paid');
        Route::patch('invoices/{invoice}/mark-overdue', [InvoiceController::class, 'markAsOverdue'])->name('invoices.mark-overdue');
        Route::get('invoices/{invoice}/download', [InvoiceController::class, 'downloadPdf'])->name('invoices.download');
        Route::get('api/customers/{customer}/unbilled-trips', [InvoiceController::class, 'getCustomerUnbilledTrips'])->name('invoices.unbilled-trips');
        
        // Maintenance
        Route::resource('maintenance', MaintenanceController::class);
        Route::get('maintenance-schedule', [MaintenanceController::class, 'schedule'])->name('maintenance.schedule');
        Route::post('maintenance-schedule', [MaintenanceController::class, 'scheduleStore'])->name('maintenance.schedule.store');
        Route::patch('maintenance/{maintenance}/status', [MaintenanceController::class, 'updateStatus'])->name('maintenance.update-status');
        Route::get('api/vehicles/{vehicle}/maintenance-history', [MaintenanceController::class, 'getVehicleMaintenanceHistory'])->name('maintenance.vehicle-history');
        Route::get('api/maintenance/stats', [MaintenanceController::class, 'getMaintenanceStats'])->name('maintenance.stats');
        
        // Fuel Management
        Route::resource('fuel', FuelController::class);
        Route::get('api/fuel/efficiency', [FuelController::class, 'getEfficiencyData'])->name('fuel.efficiency');
        
        // Daily KM Runs
        Route::resource('daily-runs', DailyKmRunController::class);
        Route::get('api/daily-runs/chart', [DailyKmRunController::class, 'getChartData'])->name('daily-runs.chart');
        Route::post('daily-runs/generate', [DailyKmRunController::class, 'generateFromTrips'])->name('daily-runs.generate');
        
        // Reports
        Route::get('reports', [ReportsController::class, 'index'])->name('reports.index');
        Route::get('reports/trips', [ReportsController::class, 'trips'])->name('reports.trips');
        Route::get('reports/billing', [ReportsController::class, 'billing'])->name('reports.billing');
        Route::get('reports/fuel', [ReportsController::class, 'fuel'])->name('reports.fuel');
        Route::get('reports/maintenance', [ReportsController::class, 'maintenance'])->name('reports.maintenance');
        Route::get('reports/cost', [ReportsController::class, 'cost'])->name('reports.cost');
        Route::get('reports/export', [ReportsController::class, 'export'])->name('reports.export');
        
        // API routes for AJAX calls
        Route::prefix('api')->group(function () {
            // Fuel logs API
            Route::get('fuel-logs/{vehicle}/recent', function($vehicleId) {
                return \App\Models\VehicleManagement\FuelLog::where('vehicle_id', $vehicleId)
                    ->latest('fuel_date')
                    ->limit(5)
                    ->get(['fuel_date', 'quantity as fuel_quantity', 'total_amount'])
                    ->map(function($log) {
                        return [
                            'fuel_date' => $log->fuel_date->format('M d, Y'),
                            'fuel_quantity' => $log->fuel_quantity,
                            'total_cost' => $log->total_amount
                        ];
                    });
            });
            
            // Daily runs API
            Route::get('daily-runs/{vehicle}/recent', function($vehicleId) {
                return \App\Models\VehicleManagement\DailyKmRun::where('vehicle_id', $vehicleId)
                    ->latest('run_date')
                    ->limit(5)
                    ->get(['run_date', 'start_km', 'end_km', 'daily_km'])
                    ->map(function($run) {
                        return [
                            'run_date' => $run->run_date->format('M d'),
                            'start_km' => $run->start_km,
                            'end_km' => $run->end_km,
                            'daily_km' => $run->daily_km ?? ($run->end_km - $run->start_km)
                        ];
                    });
            });
            
            // Maintenance API
            Route::get('maintenance/{vehicle}/recent', function($vehicleId) {
                return \App\Models\VehicleManagement\MaintenanceLog::where('vehicle_id', $vehicleId)
                    ->latest('maintenance_date')
                    ->limit(5)
                    ->get(['maintenance_date', 'maintenance_type', 'cost'])
                    ->map(function($maintenance) {
                        return [
                            'service_date' => $maintenance->maintenance_date->format('M d'),
                            'service_type' => ucwords(str_replace('_', ' ', $maintenance->maintenance_type)),
                            'cost' => number_format($maintenance->cost, 0)
                        ];
                    });
            });
            
            // Trips API
            Route::get('trips', function(\Illuminate\Http\Request $request) {
                $query = \App\Models\VehicleManagement\Trip::with(['vehicle', 'customer'])
                    ->when($request->customer_id, function($q, $customerId) {
                        return $q->where('customer_id', $customerId);
                    })
                    ->when($request->date_from, function($q, $dateFrom) {
                        return $q->whereDate('trip_date', '>=', $dateFrom);
                    })
                    ->when($request->date_to, function($q, $dateTo) {
                        return $q->whereDate('trip_date', '<=', $dateTo);
                    })
                    ->when($request->status, function($q, $status) {
                        return $q->where('status', $status);
                    })
                    ->when($request->uninvoiced, function($q) {
                        return $q->whereNull('invoice_id');
                    });
                    
                return $query->get();
            });
            
            // Configuration API
            Route::get('configuration/rate-multiplier', function(\Illuminate\Http\Request $request) {
                $date = $request->input('date', date('Y-m-d'));
                $dayOfWeek = date('w', strtotime($date));
                
                // Check for holidays first
                $holiday = \App\Models\Vehicle\WeekendHolidayConfig::where('date', $date)
                    ->where('is_active', true)
                    ->first();
                    
                if ($holiday) {
                    return response()->json([
                        'multiplier' => $holiday->multiplier,
                        'type' => 'holiday',
                        'date' => $date,
                        'name' => $holiday->name
                    ]);
                }
                
                // Check for weekends
                $weekend = \App\Models\Vehicle\WeekendHolidayConfig::where('day_of_week', $dayOfWeek)
                    ->where('is_active', true)
                    ->first();
                    
                if ($weekend) {
                    return response()->json([
                        'multiplier' => $weekend->multiplier,
                        'type' => 'weekend',
                        'date' => $date,
                        'name' => $weekend->name
                    ]);
                }
                
                return response()->json([
                    'multiplier' => 1.0,
                    'type' => 'regular',
                    'date' => $date
                ]);
            });
        });
        
        // Daily runs management
        Route::resource('daily-runs', DailyKmRunController::class)->except(['show']);
        Route::post('daily-runs/generate-today', [DailyKmRunController::class, 'generateToday'])->name('daily-runs.generate-today');
        Route::post('daily-runs/{run}/complete', [DailyKmRunController::class, 'complete'])->name('daily-runs.complete');
        
        // Fuel management 
        Route::resource('fuel', FuelController::class);
        
        // Configuration
        Route::get('configuration', [ConfigurationController::class, 'index'])->name('configuration.index');
        Route::post('configuration/weekend', [ConfigurationController::class, 'storeWeekend'])->name('configuration.weekend.store');
        Route::post('configuration/holiday', [ConfigurationController::class, 'storeHoliday'])->name('configuration.holiday.store');
        Route::patch('configuration/{config}/toggle', [ConfigurationController::class, 'toggleStatus'])->name('configuration.toggle');
        Route::delete('configuration/{config}', [ConfigurationController::class, 'destroy'])->name('configuration.destroy');
        Route::get('api/configuration/rate-multiplier', [ConfigurationController::class, 'getRateMultiplier'])->name('configuration.rate-multiplier');
        Route::post('configuration/import-holidays', [ConfigurationController::class, 'importHolidays'])->name('configuration.import-holidays');
    });
});

// Legacy routes for backward compatibility (vehicle-management prefix)
Route::middleware(['auth'])->prefix('vehicle-management')->name('vehicle-management.')->group(function () {
    
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/stats/km', [DashboardController::class, 'getKmStats'])->name('stats.km');
    Route::get('/stats/trips', [DashboardController::class, 'getTripStats'])->name('stats.trips');
    Route::get('/activities', [DashboardController::class, 'getRecentActivities'])->name('activities');

    // Vehicles (legacy)
    Route::resource('vehicles', VehicleController::class);
    Route::patch('vehicles/{vehicle}/status', [VehicleController::class, 'updateStatus'])->name('vehicles.status');

    // Trips (legacy)
    Route::resource('trips', TripController::class);
    Route::patch('trips/{trip}/end', [TripController::class, 'endTrip'])->name('trips.end');
    Route::patch('trips/{trip}/cancel', [TripController::class, 'cancel'])->name('trips.cancel');
    Route::post('trips/calculate-preview', [TripController::class, 'calculatePreview'])->name('trips.calculate');
    Route::get('api/trips/ongoing', [TripController::class, 'getOngoingTrips'])->name('trips.ongoing');
    
    // Maintenance API
    Route::get('vehicle/maintenance/due-alerts', [MaintenanceController::class, 'dueAlerts'])->name('vehicle.maintenance.due-alerts');
    // Route::get('vehicle/reports/advanced', [AdvancedReportController::class, 'index'])->name('reports.advanced.index');
    // Route::post('vehicle/reports/advanced/generate', [AdvancedReportController::class, 'generate'])->name('reports.advanced.generate');
    Route::resource('holidays', HolidayController::class);

    Route::prefix('vehicle')->name('vehicle.')->group(function () {
    // ...existing code...
    Route::get('payments/create', [PaymentController::class, 'create'])->name('payments.create');
    // ...existing code...
    });
});