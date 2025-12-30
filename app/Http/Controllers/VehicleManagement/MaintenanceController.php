<?php

namespace App\Http\Controllers\VehicleManagement;

use App\Http\Controllers\Controller;
use App\Models\VehicleManagement\MaintenanceLog;
use App\Models\VehicleManagement\Vehicle;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class MaintenanceController extends Controller
{
    public function index(): View
    {
        $maintenances = MaintenanceLog::with(['vehicle'])
            ->latest()
            ->paginate(15);

        return view('vehicle.maintenance.index', compact('maintenances'));
    }

    public function create(): View
    {
        $vehicles = Vehicle::where('status', 'active')
            ->select('id', 'vehicle_number', 'make', 'model')
            ->get();

        return view('vehicle.maintenance.create', compact('vehicles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'maintenance_type' => 'required|in:preventive,corrective,emergency,inspection',
            'description' => 'required|string',
            'service_provider' => 'required|string|max:255',
            'maintenance_date' => 'required|date',
            'odometer_reading' => 'required|numeric|min:0',
            'cost' => 'required|numeric|min:0',
            'parts_cost' => 'nullable|numeric|min:0',
            'labor_cost' => 'nullable|numeric|min:0',
            'next_service_km' => 'nullable|numeric|min:0',
            'next_service_date' => 'nullable|date|after:maintenance_date',
            'warranty_until' => 'nullable|date',
            'notes' => 'nullable|string',
            'receipt_image' => 'nullable|image|mimes:jpeg,png,jpg,pdf|max:2048',
        ]);

        // Handle file upload
        if ($request->hasFile('receipt_image')) {
            $validated['receipt_image'] = $request->file('receipt_image')
                ->store('vehicle/maintenance-receipts', 'public');
        }

        $validated['status'] = 'completed';

        // Update vehicle's last maintenance info
        $vehicle = Vehicle::find($validated['vehicle_id']);
        $vehicle->update([
            'last_maintenance_date' => $validated['maintenance_date'],
            'last_maintenance_km' => $validated['odometer_reading'],
        ]);

        MaintenanceLog::create($validated);

        return redirect()
            ->route('vehicle.maintenance.index')
            ->with('success', 'Maintenance record created successfully!');
    }

    public function show(MaintenanceLog $maintenance): View
    {
        $maintenance->load('vehicle');

        return view('vehicle.maintenance.show', compact('maintenance'));
    }

    public function edit(MaintenanceLog $maintenance): View
    {
        $vehicles = Vehicle::where('status', 'active')
            ->select('id', 'vehicle_number', 'make', 'model')
            ->get();

        return view('vehicle.maintenance.edit', compact('maintenance', 'vehicles'));
    }

    public function update(Request $request, MaintenanceLog $maintenance): RedirectResponse
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'maintenance_type' => 'required|in:preventive,corrective,emergency,inspection',
            'description' => 'required|string',
            'service_provider' => 'required|string|max:255',
            'maintenance_date' => 'required|date',
            'odometer_reading' => 'required|numeric|min:0',
            'cost' => 'required|numeric|min:0',
            'parts_cost' => 'nullable|numeric|min:0',
            'labor_cost' => 'nullable|numeric|min:0',
            'next_service_km' => 'nullable|numeric|min:0',
            'next_service_date' => 'nullable|date|after:maintenance_date',
            'warranty_until' => 'nullable|date',
            'notes' => 'nullable|string',
            'status' => 'required|in:scheduled,in_progress,completed,cancelled',
            'receipt_image' => 'nullable|image|mimes:jpeg,png,jpg,pdf|max:2048',
        ]);

        // Handle file upload
        if ($request->hasFile('receipt_image')) {
            // Delete old file if exists
            if ($maintenance->receipt_image) {
                Storage::disk('public')->delete($maintenance->receipt_image);
            }
            
            $validated['receipt_image'] = $request->file('receipt_image')
                ->store('vehicle/maintenance-receipts', 'public');
        }

        $maintenance->update($validated);

        return redirect()
            ->route('vehicle.maintenance.show', $maintenance)
            ->with('success', 'Maintenance record updated successfully!');
    }

    public function destroy(MaintenanceLog $maintenance): RedirectResponse
    {
        // Delete receipt file if exists
        if ($maintenance->receipt_image) {
            Storage::disk('public')->delete($maintenance->receipt_image);
        }

        $maintenance->delete();

        return redirect()
            ->route('vehicle.maintenance.index')
            ->with('success', 'Maintenance record deleted successfully!');
    }

    public function schedule(): View
    {
        $vehicles = Vehicle::where('status', 'active')->get();
        
        $scheduledMaintenances = MaintenanceLog::where('status', 'scheduled')
            ->with('vehicle')
            ->orderBy('maintenance_date')
            ->get();

        $overdueMaintenances = $this->getOverdueMaintenances();
        $upcomingMaintenances = $this->getUpcomingMaintenances();

        return view('vehicle.maintenance.schedule', compact(
            'vehicles', 
            'scheduledMaintenances', 
            'overdueMaintenances', 
            'upcomingMaintenances'
        ));
    }

    public function scheduleStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'maintenance_type' => 'required|in:preventive,corrective,emergency,inspection',
            'description' => 'required|string',
            'maintenance_date' => 'required|date|after:today',
            'estimated_cost' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $validated['status'] = 'scheduled';

        MaintenanceLog::create($validated);

        return redirect()
            ->route('vehicle.maintenance.schedule')
            ->with('success', 'Maintenance scheduled successfully!');
    }

    public function updateStatus(MaintenanceLog $maintenance, Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:scheduled,in_progress,completed,cancelled',
        ]);

        $maintenance->update($validated);

        $statusMessage = match($validated['status']) {
            'in_progress' => 'Maintenance marked as in progress.',
            'completed' => 'Maintenance marked as completed.',
            'cancelled' => 'Maintenance cancelled.',
            default => 'Maintenance status updated.',
        };

        return back()->with('success', $statusMessage);
    }

    public function getVehicleMaintenanceHistory(Vehicle $vehicle): \Illuminate\Http\JsonResponse
    {
        $history = $vehicle->maintenanceLogs()
            ->select('id', 'maintenance_type', 'description', 'maintenance_date', 'cost', 'odometer_reading', 'status')
            ->orderBy('maintenance_date', 'desc')
            ->get();

        return response()->json($history);
    }

    public function getMaintenanceStats(): \Illuminate\Http\JsonResponse
    {
        $stats = [
            'total_cost_this_month' => MaintenanceLog::whereMonth('maintenance_date', now()->month)
                ->whereYear('maintenance_date', now()->year)
                ->where('status', 'completed')
                ->sum('cost'),
            'scheduled_count' => MaintenanceLog::where('status', 'scheduled')->count(),
            'overdue_count' => $this->getOverdueMaintenances()->count(),
            'completed_this_month' => MaintenanceLog::whereMonth('maintenance_date', now()->month)
                ->whereYear('maintenance_date', now()->year)
                ->where('status', 'completed')
                ->count(),
        ];

        return response()->json($stats);
    }

    private function getOverdueMaintenances()
    {
        return MaintenanceLog::where('status', 'scheduled')
            ->where('maintenance_date', '<', now())
            ->with('vehicle')
            ->get();
    }

    private function getUpcomingMaintenances()
    {
        return MaintenanceLog::where('status', 'scheduled')
            ->where('maintenance_date', '>=', now())
            ->where('maintenance_date', '<=', now()->addDays(30))
            ->with('vehicle')
            ->orderBy('maintenance_date')
            ->get();
    }
        /**
     * Get vehicles with service due soon (alert logic)
     */
    public function dueAlerts()
    {
        $upcoming = \App\Models\MaintenanceLog::where('next_service_due', '<=', now()->addDays(7))
            ->where('status', '!=', 'completed')
            ->with('vehicle')
            ->get();
        return view('vehicle.maintenance.due_alerts', compact('upcoming'));
    }
}