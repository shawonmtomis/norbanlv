<?php

namespace App\Http\Controllers\VehicleManagement;

use App\Http\Controllers\Controller;
use App\Models\VehicleManagement\Driver;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class DriverController extends Controller
{
    public function index(): View
    {
        $drivers = Driver::with('vehicles')
            ->latest()
            ->paginate(15);

        // Calculate statistics
        $stats = [
            'total' => Driver::count(),
            'active' => Driver::where('status', 'active')->count(),
            'on_trip' => Driver::whereHas('trips', function($query) {
                $query->where('status', 'ongoing');
            })->count(),
            'license_expiring' => Driver::where('license_expiry', '<=', now()->addDays(30))->count(),
        ];

        return view('vehicle.drivers.index', compact('drivers', 'stats'));
    }

    public function create(): View
    {
        // Generate next driver ID
        $lastDriver = Driver::latest()->first();
        $nextDriverId = $lastDriver ? 'DRV' . str_pad((int)substr($lastDriver->id, 3) + 1, 4, '0', STR_PAD_LEFT) : 'DRV0001';

        return view('vehicle.drivers.create', compact('nextDriverId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'license_number' => 'required|string|max:50|unique:drivers,license_no',
            'license_expiry' => 'nullable|date',
            'license_type' => 'nullable|in:LMV,HMV,PSV,MCWOG,MCWG',
            'phone' => 'required|string|max:20|unique:drivers',
            'email' => 'nullable|email|max:255|unique:drivers',
            'address' => 'nullable|string',
            'date_hired' => 'nullable|date',
            'years_of_experience' => 'nullable|integer|min:0',
            'driver_id' => 'nullable|string|max:50',
            'status' => 'required|in:active,inactive,suspended',
            'notes' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Map form fields to database fields
        $driverData = [
            'name' => $validated['name'],
            'license_no' => $validated['license_number'],
            'license_expiry' => $validated['license_expiry'],
            'license_type' => strtolower($validated['license_type'] ?? 'light'),
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'address' => $validated['address'],
            'joining_date' => $validated['date_hired'],
            'status' => $validated['status'],
            'notes' => $validated['notes'],
        ];

        // Handle photo upload
        if ($request->hasFile('photo')) {
            $driverData['photo'] = $request->file('photo')->store('drivers', 'public');
        }

        // Generate driver ID if not provided
        if (empty($validated['driver_id'])) {
            $lastDriver = Driver::latest()->first();
            $driverData['driver_id'] = $lastDriver ? 'DRV' . str_pad($lastDriver->id + 1, 4, '0', STR_PAD_LEFT) : 'DRV0001';
        } else {
            $driverData['driver_id'] = $validated['driver_id'];
        }

        Driver::create($driverData);

        return redirect()
            ->route('vehicle.drivers.index')
            ->with('success', 'Driver created successfully!');
    }

    public function show(Driver $driver): View
    {
        $driver->load(['vehicles', 'trips' => function ($query) {
            $query->latest()->take(10);
        }]);

        // Driver statistics
        $stats = [
            'total_trips' => $driver->trips()->count(),
            'total_distance' => $driver->trips()->sum('distance') ?? 0,
            'total_earnings' => $driver->trips()->sum('total_amount') ?? 0,
            'avg_rating' => $driver->trips()->avg('rating') ?? 0,
        ];

        // Get recent trips
        $recentTrips = $driver->trips()->with('vehicle')->latest()->take(5)->get();

        return view('vehicle.drivers.show', compact('driver', 'stats', 'recentTrips'));
    }

    public function edit(Driver $driver): View
    {
        return view('vehicle.drivers.edit', compact('driver'));
    }

    public function update(Request $request, Driver $driver): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'license_number' => 'required|string|max:50|unique:drivers,license_no,' . $driver->id,
            'license_expiry' => 'nullable|date',
            'license_type' => 'nullable|in:LMV,HMV,PSV,MCWOG,MCWG',
            'phone' => 'required|string|max:20|unique:drivers,phone,' . $driver->id,
            'email' => 'nullable|email|max:255|unique:drivers,email,' . $driver->id,
            'address' => 'nullable|string',
            'date_hired' => 'nullable|date',
            'years_of_experience' => 'nullable|integer|min:0',
            'driver_id' => 'nullable|string|max:50',
            'status' => 'required|in:active,inactive,suspended',
            'notes' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'remove_photo' => 'nullable|boolean',
        ]);

        // Map form fields to database fields
        $driverData = [
            'name' => $validated['name'],
            'license_no' => $validated['license_number'],
            'license_expiry' => $validated['license_expiry'],
            'license_type' => strtolower($validated['license_type'] ?? 'light'),
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'address' => $validated['address'],
            'joining_date' => $validated['date_hired'],
            'status' => $validated['status'],
            'notes' => $validated['notes'],
        ];

        // Handle photo upload/removal
        if ($request->boolean('remove_photo')) {
            if ($driver->photo) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($driver->photo);
            }
            $driverData['photo'] = null;
        } elseif ($request->hasFile('photo')) {
            if ($driver->photo) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($driver->photo);
            }
            $driverData['photo'] = $request->file('photo')->store('drivers', 'public');
        }

        if (!empty($validated['driver_id'])) {
            $driverData['driver_id'] = $validated['driver_id'];
        }

        $driver->update($driverData);

        return redirect()
            ->route('vehicle.drivers.show', $driver)
            ->with('success', 'Driver updated successfully!');
    }

    public function destroy(Driver $driver): RedirectResponse
    {
        // Check if driver has active trips
        if ($driver->trips()->whereIn('status', ['ongoing'])->exists()) {
            return back()->with('error', 'Cannot delete driver with active trips.');
        }

        $driver->delete();

        return redirect()
            ->route('vehicle.drivers.index')
            ->with('success', 'Driver deleted successfully!');
    }

    public function toggleStatus(Driver $driver): RedirectResponse
    {
        $newStatus = $driver->status === 'active' ? 'inactive' : 'active';
        
        $driver->update(['status' => $newStatus]);

        $message = $newStatus === 'active' ? 'Driver activated successfully!' : 'Driver deactivated successfully!';
        
        return back()->with('success', $message);
    }

    public function getAvailableDrivers(): \Illuminate\Http\JsonResponse
    {
        $drivers = Driver::where('status', 'active')
            ->select('id', 'name', 'phone')
            ->get();

        return response()->json($drivers);
    }

    public function getDriverStats(Driver $driver): \Illuminate\Http\JsonResponse
    {
        $stats = [
            'total_trips' => $driver->trips()->count(),
            'completed_trips' => $driver->trips()->where('status', 'completed')->count(),
            'total_km' => $driver->trips()->sum(DB::raw('end_km - start_km')),
            'total_hours' => $driver->trips()->sum('duration_hours'),
            'average_rating' => $driver->trips()->avg('rating') ?? 0,
            'this_month_trips' => $driver->trips()
                ->whereMonth('trip_date', now()->month)
                ->whereYear('trip_date', now()->year)
                ->count(),
            'this_month_km' => $driver->trips()
                ->whereMonth('trip_date', now()->month)
                ->whereYear('trip_date', now()->year)
                ->sum(DB::raw('end_km - start_km')),
        ];

        return response()->json($stats);
    }
}