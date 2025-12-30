<?php

namespace App\Http\Controllers\VehicleManagement;

use App\Http\Controllers\Controller;
use App\Models\VehicleManagement\Trip;
use App\Models\VehicleManagement\Vehicle;
use App\Models\VehicleManagement\Driver;
use App\Models\VehicleManagement\VehicleCustomer;
use App\Models\VehicleManagement\RateCard;
use Illuminate\Http\Request;
use Carbon\Carbon;

/**
 * Trip Controller
 *
 * Handles trip management with automated billing calculations,
 * OT tracking, and meter reading validation.
 */
class TripController extends Controller
{
    /**
     * Display trips list
     */
    public function index(Request $request)
    {
        $query = Trip::with(['vehicle', 'driver', 'customer']);

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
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

        if ($request->filled('date_from')) {
            $query->whereDate('trip_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('trip_date', '<=', $request->date_to);
        }

        $trips = $query->orderByDesc('trip_date')
                      ->orderByDesc('start_time')
                      ->paginate(20);

        // Get filter options
        $vehicles = Vehicle::active()->orderBy('registration_no')->get();
        $drivers = Driver::active()->orderBy('name')->get();
        $customers = VehicleCustomer::active()->orderBy('name')->get();

        // Calculate stats for the view
        $totalTrips = Trip::count();
        $activeTrips = Trip::whereIn('status', ['ongoing'])->count();
        $completedTrips = Trip::where('status', 'completed')
            ->whereDate('trip_date', today())
            ->count();
        $totalRevenue = Trip::where('status', 'completed')->sum('total_amount');

        return view('vehicle.trips.index', compact(
            'trips', 
            'vehicles', 
            'drivers', 
            'customers',
            'totalTrips',
            'activeTrips',
            'completedTrips',
            'totalRevenue'
        ));
    }

    /**
     * Show create trip form
     */
    public function create()
    {
        $vehicles = Vehicle::active()
                          ->whereDoesntHave('activeTrips')
                          ->orderBy('registration_no')
                          ->get();
        
        $drivers = Driver::available()->orderBy('name')->get();
        $customers = VehicleCustomer::active()->orderBy('name')->get();

        return view('vehicle.trips.create', compact('vehicles', 'drivers', 'customers'));
    }

    /**
     * Store new trip
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'driver_id' => 'nullable|exists:drivers,id',
            'customer_id' => 'nullable|exists:vehicle_customers,id',
            'trip_date' => 'required|date|before_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'start_km' => 'required|numeric|min:0',
            'purpose' => 'nullable|string|max:255',
            'destination' => 'nullable|string',
            'remarks' => 'nullable|string',
        ]);

        // Get vehicle and validate start KM
        $vehicle = Vehicle::find($validated['vehicle_id']);
        if ($validated['start_km'] < $vehicle->current_meter_reading) {
            return redirect()->back()
                           ->withErrors(['start_km' => 'Start KM cannot be less than current meter reading (' . $vehicle->current_meter_reading . ')'])
                           ->withInput();
        }

        // Check if vehicle is available
        if ($vehicle->isInUse()) {
            return redirect()->back()
                           ->withErrors(['vehicle_id' => 'Vehicle is currently in use for another trip'])
                           ->withInput();
        }

        // Create trip
        $tripData = $validated;
        $tripData['start_time'] = Carbon::parse($validated['trip_date'] . ' ' . $validated['start_time']);
        $tripData['created_by'] = auth()->id();

        $trip = Trip::create($tripData);

        // Update vehicle's current meter reading
        $vehicle->update(['current_meter_reading' => $validated['start_km']]);

        return redirect()->route('vehicle.trips.show', $trip)
                        ->with('success', 'Trip started successfully!');
    }

    /**
     * Show trip details
     */
    public function show(Trip $trip)
    {
        $trip->load(['vehicle', 'driver', 'customer', 'rateCard', 'createdBy', 'updatedBy']);
        
        return view('vehicle.trips.show', compact('trip'));
    }

    /**
     * Show edit trip form
     */
    public function edit(Trip $trip)
    {
        // Only allow editing if not invoiced
        if ($trip->isInvoiced()) {
            return redirect()->route('vehicle.trips.show', $trip)
                           ->with('error', 'Cannot edit invoiced trip.');
        }

        $vehicles = Vehicle::active()
                          ->where(function($query) use ($trip) {
                              $query->whereDoesntHave('activeTrips')
                                    ->orWhere('id', $trip->vehicle_id);
                          })
                          ->orderBy('registration_no')
                          ->get();
        
        $drivers = Driver::available()
                        ->orWhere('id', $trip->driver_id)
                        ->orderBy('name')
                        ->get();
        
        $customers = VehicleCustomer::active()->orderBy('name')->get();

        return view('vehicle.trips.edit', compact('trip', 'vehicles', 'drivers', 'customers'));
    }

    /**
     * Update trip
     */
    public function update(Request $request, Trip $trip)
    {
        // Check if trip is invoiced
        if ($trip->isInvoiced()) {
            return redirect()->back()
                           ->with('error', 'Cannot edit invoiced trip.');
        }

        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'driver_id' => 'nullable|exists:drivers,id',
            'customer_id' => 'nullable|exists:vehicle_customers,id',
            'trip_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i',
            'start_km' => 'required|numeric|min:0',
            'end_km' => 'nullable|numeric|gt:start_km',
            'purpose' => 'nullable|string|max:255',
            'destination' => 'nullable|string',
            'remarks' => 'nullable|string',
        ]);

        // Update start time
        $tripData = $validated;
        $tripData['start_time'] = Carbon::parse($validated['trip_date'] . ' ' . $validated['start_time']);
        
        if ($validated['end_time']) {
            $tripData['end_time'] = Carbon::parse($validated['trip_date'] . ' ' . $validated['end_time']);
            // Handle next day scenario
            if ($tripData['end_time']->lessThan($tripData['start_time'])) {
                $tripData['end_time']->addDay();
            }
            $tripData['status'] = 'completed';
        }

        $tripData['updated_by'] = auth()->id();

        $trip->update($tripData);

        return redirect()->route('vehicle.trips.show', $trip)
                        ->with('success', 'Trip updated successfully!');
    }

    /**
     * End trip
     */
    public function endTrip(Request $request, Trip $trip)
    {
        $validated = $request->validate([
            'end_time' => 'required|date_format:H:i',
            'end_km' => 'required|numeric|gt:' . $trip->start_km,
            'remarks' => 'nullable|string',
        ]);

        $endTime = Carbon::parse($trip->trip_date->format('Y-m-d') . ' ' . $validated['end_time']);
        
        // Handle next day scenario
        if ($endTime->lessThan($trip->start_time)) {
            $endTime->addDay();
        }

        $trip->endTrip($endTime, $validated['end_km'], $validated['remarks']);

        return redirect()->route('vehicle.trips.show', $trip)
                        ->with('success', 'Trip completed successfully!');
    }

    /**
     * Cancel trip
     */
    public function cancel(Request $request, Trip $trip)
    {
        $request->validate([
            'remarks' => 'required|string',
        ]);

        if ($trip->status === 'completed') {
            return redirect()->back()
                           ->with('error', 'Cannot cancel completed trip.');
        }

        if ($trip->isInvoiced()) {
            return redirect()->back()
                           ->with('error', 'Cannot cancel invoiced trip.');
        }

        $trip->update([
            'status' => 'cancelled',
            'remarks' => $request->remarks,
            'updated_by' => auth()->id(),
        ]);

        return redirect()->route('vehicle.trips.show', $trip)
                        ->with('success', 'Trip cancelled successfully!');
    }

    /**
     * Delete trip
     */
    public function destroy(Trip $trip)
    {
        if ($trip->isInvoiced()) {
            return redirect()->back()
                           ->with('error', 'Cannot delete invoiced trip.');
        }

        $trip->delete();

        return redirect()->route('vehicle.trips.index')
                        ->with('success', 'Trip deleted successfully!');
    }

    /**
     * Get trip calculation preview
     */
    public function calculatePreview(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'customer_id' => 'nullable|exists:vehicle_customers,id',
            'trip_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i',
            'start_km' => 'required|numeric',
            'end_km' => 'required|numeric|gt:start_km',
        ]);

        // Create temporary trip for calculation
        $trip = new Trip([
            'vehicle_id' => $validated['vehicle_id'],
            'customer_id' => $validated['customer_id'],
            'trip_date' => $validated['trip_date'],
            'start_time' => Carbon::parse($validated['trip_date'] . ' ' . $validated['start_time']),
            'end_time' => Carbon::parse($validated['trip_date'] . ' ' . $validated['end_time']),
            'start_km' => $validated['start_km'],
            'end_km' => $validated['end_km'],
        ]);

        // Handle next day scenario
        if ($trip->end_time->lessThan($trip->start_time)) {
            $trip->end_time->addDay();
        }

        // Calculate
        $trip->calculateTrip();

        $rateCard = $trip->getRateCard();

        return response()->json([
            'total_km' => $trip->total_km,
            'total_minutes' => $trip->total_minutes,
            'total_hours' => round($trip->total_minutes / 60, 2),
            'ot_minutes' => $trip->ot_minutes,
            'ot_hours' => round($trip->ot_minutes / 60, 2),
            'km_charge' => $trip->km_charge,
            'ot_charge' => $trip->ot_charge,
            'weekend_adjustment' => $trip->weekend_adjustment,
            'total_amount' => $trip->total_amount,
            'is_weekend' => $trip->is_weekend,
            'rate_card' => $rateCard ? $rateCard->name : 'No rate card found',
        ]);
    }

    /**
     * Get ongoing trips for dashboard
     */
    public function getOngoingTrips()
    {
        $trips = Trip::ongoing()
                    ->with(['vehicle', 'driver'])
                    ->orderBy('start_time')
                    ->get();

        return response()->json($trips);
    }
}