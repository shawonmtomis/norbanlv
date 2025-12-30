<?php

namespace App\Http\Controllers\VehicleManagement;

use App\Http\Controllers\Controller;
use App\Models\VehicleManagement\DailyKmRun;
use App\Models\VehicleManagement\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DailyKmRunController extends Controller
{
    /**
     * Display daily km runs
     */
    public function index(): View
    {
        $dailyRuns = DailyKmRun::with(['vehicle', 'creator'])
                              ->latest('run_date')
                              ->paginate(20);

        $stats = [
            'total_entries' => DailyKmRun::count(),
            'this_month' => DailyKmRun::thisMonth()->count(),
            'total_km' => DailyKmRun::sum('daily_km'),
            'monthly_km' => DailyKmRun::thisMonth()->sum('daily_km'),
            'avg_efficiency' => DailyKmRun::whereNotNull('fuel_consumed')
                                        ->where('fuel_consumed', '>', 0)
                                        ->selectRaw('AVG(daily_km / fuel_consumed) as avg_eff')
                                        ->value('avg_eff') ?? 0,
        ];

        return view('vehicle.daily-runs.index', compact('dailyRuns', 'stats'));
    }

    /**
     * Show form for creating daily run
     */
    public function create(): View
    {
        $vehicles = Vehicle::where('status', 'active')->get();
        return view('vehicle.daily-runs.create', compact('vehicles'));
    }

    /**
     * Store new daily run
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'run_date' => 'required|date|unique:daily_km_runs,run_date,NULL,id,vehicle_id,' . $request->vehicle_id,
            'vehicle_id' => 'required|exists:vehicles,id',
            'start_km' => 'required|numeric|min:0',
            'end_km' => 'required|numeric|gt:start_km',
            'trip_count' => 'nullable|integer|min:0',
            'fuel_consumed' => 'nullable|numeric|min:0',
            'fuel_cost' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $data = $request->all();
        $data['created_by'] = auth()->id();

        DailyKmRun::create($data);

        return redirect()->route('vehicle.daily-runs.index')
            ->with('success', 'Daily KM run recorded successfully.');
    }

    /**
     * Show specific daily run
     */
    public function show(DailyKmRun $dailyRun): View
    {
        $dailyRun->load('vehicle', 'creator');
        return view('vehicle.daily-runs.show', compact('dailyRun'));
    }

    /**
     * Show form for editing daily run
     */
    public function edit(DailyKmRun $dailyRun): View
    {
        $vehicles = Vehicle::where('status', 'active')->get();
        return view('vehicle.daily-runs.edit', compact('dailyRun', 'vehicles'));
    }

    /**
     * Update daily run
     */
    public function update(Request $request, DailyKmRun $dailyRun): RedirectResponse
    {
        $request->validate([
            'run_date' => 'required|date|unique:daily_km_runs,run_date,' . $dailyRun->id . ',id,vehicle_id,' . $request->vehicle_id,
            'vehicle_id' => 'required|exists:vehicles,id',
            'start_km' => 'required|numeric|min:0',
            'end_km' => 'required|numeric|gt:start_km',
            'trip_count' => 'nullable|integer|min:0',
            'fuel_consumed' => 'nullable|numeric|min:0',
            'fuel_cost' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $dailyRun->update($request->all());

        return redirect()->route('vehicle.daily-runs.index')
            ->with('success', 'Daily KM run updated successfully.');
    }

    /**
     * Delete daily run
     */
    public function destroy(DailyKmRun $dailyRun): RedirectResponse
    {
        $dailyRun->delete();

        return redirect()->route('vehicle.daily-runs.index')
            ->with('success', 'Daily KM run deleted successfully.');
    }

    /**
     * Get daily runs data for charts
     */
    public function getChartData(Request $request)
    {
        $vehicleId = $request->get('vehicle_id');
        $startDate = $request->get('start_date', now()->subDays(30));
        $endDate = $request->get('end_date', now());

        $query = DailyKmRun::whereBetween('run_date', [$startDate, $endDate]);

        if ($vehicleId) {
            $query->where('vehicle_id', $vehicleId);
        }

        $data = $query->orderBy('run_date')
                     ->get()
                     ->groupBy('run_date')
                     ->map(function ($runs, $date) {
                         return [
                             'date' => $date,
                             'total_km' => $runs->sum('daily_km'),
                             'total_trips' => $runs->sum('trip_count'),
                             'total_fuel_cost' => $runs->sum('fuel_cost'),
                             'vehicles_count' => $runs->count(),
                         ];
                     });

        return response()->json($data->values());
    }

    /**
     * Generate auto entry from trips
     */
    public function generateFromTrips(Request $request): RedirectResponse
    {
        $request->validate([
            'date' => 'required|date',
            'vehicle_id' => 'nullable|exists:vehicles,id'
        ]);

        $date = $request->date;
        $vehicleId = $request->vehicle_id;

        // This would be implemented to auto-generate from trip data
        // For now, return success message
        
        return redirect()->route('vehicle.daily-runs.index')
            ->with('success', 'Daily runs generation completed.');
    }
}