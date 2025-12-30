<?php

namespace App\Http\Controllers\VehicleManagement;

use App\Http\Controllers\Controller;
use App\Models\VehicleManagement\Vehicle;
use App\Models\VehicleManagement\Trip;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Vehicle Controller
 *
 * Handles CRUD operations for vehicles with status management
 * and trip history tracking.
 */
class VehicleController extends Controller
{
    /**
     * Display vehicles list
     */
    public function index(Request $request)
    {
        $query = Vehicle::query();

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('fuel_type')) {
            $query->where('fuel_type', $request->fuel_type);
        }

        if ($request->filled('vehicle_type')) {
            $query->where('vehicle_type', $request->vehicle_type);
        }

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('registration_no', 'like', '%' . $request->search . '%')
                  ->orWhere('brand', 'like', '%' . $request->search . '%')
                  ->orWhere('model', 'like', '%' . $request->search . '%');
            });
        }

        $vehicles = $query->orderBy('registration_no')->paginate(15);

        // Calculate stats for the view
        $totalVehicles = Vehicle::count();
        $activeVehicles = Vehicle::where('status', 'active')->count();
        $maintenanceVehicles = Vehicle::where('status', 'maintenance')->count();
        $unassignedVehicles = Vehicle::whereDoesntHave('currentDriver')->count();

        return view('vehicle.vehicles.index', compact(
            'vehicles', 
            'totalVehicles', 
            'activeVehicles', 
            'maintenanceVehicles', 
            'unassignedVehicles'
        ));
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('vehicle.vehicles.create');
    }

    /**
     * Store new vehicle
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'registration_no' => 'required|string|unique:vehicles',
            'brand' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'manufacturing_year' => 'nullable|integer|min:1990|max:' . (date('Y') + 1),
            'fuel_type' => 'required|in:petrol,diesel,cng,electric,hybrid',
            'vehicle_type' => 'required|in:car,van,truck,motorcycle,bus',
            'current_meter_reading' => 'required|numeric|min:0',
            'registration_date' => 'nullable|date',
            'insurance_expiry' => 'nullable|date|after:today',
            'tax_token_expiry' => 'nullable|date|after:today',
            'notes' => 'nullable|string',
        ]);

        $vehicle = Vehicle::create($validated);

        return redirect()->route('vehicle-management.vehicles.index')
                        ->with('success', 'Vehicle registered successfully!');
    }

    /**
     * Show vehicle details
     */
    public function show(Vehicle $vehicle)
    {
        $vehicle->load(['currentDriver', 'trips' => function($query) {
            $query->with(['driver', 'customer'])->orderBy('trip_date', 'desc')->limit(10);
        }, 'maintenanceLogs' => function($query) {
            $query->orderBy('maintenance_date', 'desc')->limit(5);
        }]);

        // Calculate statistics
        $totalTrips = $vehicle->trips()->count();
        $completedTrips = $vehicle->trips()->where('status', 'completed')->count();
        $totalKm = $vehicle->trips()->whereNotNull('end_km')->sum(\DB::raw('end_km - start_km'));
        $totalRevenue = $vehicle->trips()->where('status', 'completed')->sum('total_amount');

        // Get recent trips
        $recentTrips = $vehicle->trips()->with(['driver', 'customer'])
            ->orderBy('trip_date', 'desc')
            ->limit(5)
            ->get();

        // Check for maintenance alerts
        $maintenanceAlerts = collect();
        
        // Check insurance expiry
        if ($vehicle->insurance_expiry && $vehicle->insurance_expiry <= now()->addDays(30)) {
            $maintenanceAlerts->push((object)[
                'type' => 'Insurance',
                'message' => 'Insurance expires on ' . $vehicle->insurance_expiry->format('M d, Y')
            ]);
        }
        
        // Check registration expiry
        if ($vehicle->registration_expiry && $vehicle->registration_expiry <= now()->addDays(30)) {
            $maintenanceAlerts->push((object)[
                'type' => 'Registration', 
                'message' => 'Registration expires on ' . $vehicle->registration_expiry->format('M d, Y')
            ]);
        }

        return view('vehicle.vehicles.show', compact(
            'vehicle', 
            'totalTrips',
            'completedTrips', 
            'totalKm', 
            'totalRevenue', 
            'recentTrips',
            'maintenanceAlerts'
        ));
    }

    /**
     * Show edit form
     */
    public function edit(Vehicle $vehicle)
    {
        return view('vehicle.vehicles.edit', compact('vehicle'));
    }

    /**
     * Update vehicle
     */
    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'registration_no' => [
                'required',
                'string',
                Rule::unique('vehicles')->ignore($vehicle->id)
            ],
            'brand' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'manufacturing_year' => 'nullable|integer|min:1990|max:' . (date('Y') + 1),
            'fuel_type' => 'required|in:petrol,diesel,cng,electric,hybrid',
            'vehicle_type' => 'required|in:car,van,truck,motorcycle,bus',
            'status' => 'required|in:active,maintenance,inactive,sold',
            'current_meter_reading' => 'required|numeric|min:' . $vehicle->current_meter_reading,
            'registration_date' => 'nullable|date',
            'insurance_expiry' => 'nullable|date',
            'tax_token_expiry' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $vehicle->update($validated);

        return redirect()->route('vehicle-management.vehicles.show', $vehicle)
                        ->with('success', 'Vehicle updated successfully!');
    }

    /**
     * Delete vehicle
     */
    public function destroy(Vehicle $vehicle)
    {
        // Check if vehicle has any trips
        if ($vehicle->trips()->count() > 0) {
            return redirect()->back()
                           ->with('error', 'Cannot delete vehicle with existing trips. Mark as inactive instead.');
        }

        $vehicle->delete();

        return redirect()->route('vehicle-management.vehicles.index')
                        ->with('success', 'Vehicle deleted successfully!');
    }

    /**
     * Update vehicle status
     */
    public function updateStatus(Request $request, Vehicle $vehicle)
    {
        $request->validate([
            'status' => 'required|in:active,maintenance,inactive,sold'
        ]);

        // Check for ongoing trips if marking as inactive
        if ($request->status === 'inactive' && $vehicle->isInUse()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot mark vehicle as inactive while it has ongoing trips.'
            ], 422);
        }

        $vehicle->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Vehicle status updated successfully!'
        ]);
    }

    /**
     * Get vehicle list for API/AJAX
     */
    public function apiList(Request $request)
    {
        $query = Vehicle::active();

        if ($request->filled('search')) {
            $query->where('registration_no', 'like', '%' . $request->search . '%');
        }

        $vehicles = $query->limit(20)->get(['id', 'registration_no', 'brand', 'model', 'current_meter_reading']);

        return response()->json($vehicles);
    }

    /**
     * Get vehicle details for trip form
     */
    public function getVehicleDetails(Vehicle $vehicle)
    {
        return response()->json([
            'id' => $vehicle->id,
            'registration_no' => $vehicle->registration_no,
            'current_meter_reading' => $vehicle->current_meter_reading,
            'fuel_type' => $vehicle->fuel_type,
            'status' => $vehicle->status,
            'is_available' => !$vehicle->isInUse()
        ]);
    }
}