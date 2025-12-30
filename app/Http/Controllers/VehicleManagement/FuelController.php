<?php

namespace App\Http\Controllers\VehicleManagement;

use App\Http\Controllers\Controller;
use App\Models\VehicleManagement\FuelLog;
use App\Models\VehicleManagement\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FuelController extends Controller
{
    /**
     * Display fuel logs
     */
    public function index(): View
    {
        $fuelLogs = FuelLog::with(['vehicle'])
                          ->latest('fuel_date')
                          ->paginate(15);

        $stats = [
            'total_logs' => FuelLog::count(),
            'this_month' => FuelLog::thisMonth()->count(),
            'total_cost' => FuelLog::sum('total_amount'),
            'monthly_cost' => FuelLog::thisMonth()->sum('total_amount'),
            'total_liters' => FuelLog::sum('quantity'),
            'monthly_liters' => FuelLog::thisMonth()->sum('quantity'),
        ];

        return view('vehicle.fuel.index', compact('fuelLogs', 'stats'));
    }

    /**
     * Show form for creating fuel log
     */
    public function create(): View
    {
        $vehicles = Vehicle::where('status', 'active')->get();
        return view('vehicle.fuel.create', compact('vehicles'));
    }

    /**
     * Store new fuel log
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'fuel_date' => 'required|date',
            'fuel_type' => 'required|string|max:50',
            'quantity' => 'required|numeric|min:0.01',
            'rate_per_liter' => 'required|numeric|min:0.01',
            'vendor_name' => 'nullable|string|max:255',
            'odometer_reading' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $data = $request->all();
        $data['total_amount'] = $data['quantity'] * $data['rate_per_liter'];
        $data['created_by'] = auth()->id();

        FuelLog::create($data);

        return redirect()->route('vehicle.fuel.index')
            ->with('success', 'Fuel log created successfully.');
    }

    /**
     * Show specific fuel log
     */
    public function show(FuelLog $fuel): View
    {
        $fuel->load('vehicle', 'creator');
        return view('vehicle.fuel.show', compact('fuel'));
    }

    /**
     * Show form for editing fuel log
     */
    public function edit(FuelLog $fuel): View
    {
        $vehicles = Vehicle::where('status', 'active')->get();
        return view('vehicle.fuel.edit', compact('fuel', 'vehicles'));
    }

    /**
     * Update fuel log
     */
    public function update(Request $request, FuelLog $fuel): RedirectResponse
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'fuel_date' => 'required|date',
            'fuel_type' => 'required|string|max:50',
            'quantity' => 'required|numeric|min:0.01',
            'rate_per_liter' => 'required|numeric|min:0.01',
            'vendor_name' => 'nullable|string|max:255',
            'odometer_reading' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $data = $request->all();
        $data['total_amount'] = $data['quantity'] * $data['rate_per_liter'];

        $fuel->update($data);

        return redirect()->route('vehicle.fuel.index')
            ->with('success', 'Fuel log updated successfully.');
    }

    /**
     * Delete fuel log
     */
    public function destroy(FuelLog $fuel): RedirectResponse
    {
        $fuel->delete();

        return redirect()->route('vehicle.fuel.index')
            ->with('success', 'Fuel log deleted successfully.');
    }

    /**
     * Get fuel efficiency data
     */
    public function getEfficiencyData(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth());
        $endDate = $request->get('end_date', now()->endOfMonth());

        $data = FuelLog::with('vehicle')
                      ->whereBetween('fuel_date', [$startDate, $endDate])
                      ->get()
                      ->groupBy('vehicle_id')
                      ->map(function ($logs, $vehicleId) {
                          $vehicle = $logs->first()->vehicle;
                          $totalLiters = $logs->sum('quantity');
                          $totalCost = $logs->sum('total_amount');
                          
                          return [
                              'vehicle' => $vehicle->vehicle_number,
                              'total_liters' => $totalLiters,
                              'total_cost' => $totalCost,
                              'avg_rate' => $totalLiters > 0 ? $totalCost / $totalLiters : 0,
                              'log_count' => $logs->count(),
                          ];
                      });

        return response()->json($data->values());
    }
}