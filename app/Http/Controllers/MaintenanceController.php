<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceTicket;
use App\Models\Assets\Asset;
use App\Models\Vendor;
use Illuminate\Http\Request;

/**
 * MaintenanceController
 *
 * Provides CRUD actions for maintenance tickets. When creating a ticket you
 * can select an asset and an optional vendor. The type field indicates
 * whether the maintenance is a service, repair or inspection. Attachments
 * handling is not included here but can be added via the meta field or a
 * separate uploads table.
 */
class MaintenanceController extends Controller
{
    public function index()
    {
        $tickets = MaintenanceTicket::with(['asset','vendor'])->orderByDesc('id')->paginate(20);
        return view('maintenance.index', compact('tickets'));
    }

    public function create()
    {
        $assets = Asset::orderBy('name')->get();
        $vendors = Vendor::orderBy('name')->get();
        return view('maintenance.create', compact('assets','vendors'));
    }

    /**
     * Display the specified maintenance ticket.
     */
    public function show(MaintenanceTicket $maintenance)
    {
        $maintenance->load(['asset', 'vendor']);
        
        return view('maintenance.show', compact('maintenance'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_id'    => 'required|exists:assets,id',
            'type'        => 'required|in:service,repair,inspection',
            'vendor_id'   => 'nullable|exists:vendors,id',
            'opened_at'   => 'required|date',
            'description' => 'nullable|string',
            'estimated_cost' => 'nullable|numeric|min:0',
        ]);
        MaintenanceTicket::create($validated);
        return redirect()->route('maintenance.index')->with('ok', 'Maintenance ticket created');
    }
    public function edit(MaintenanceTicket $maintenance)
    {
        $assets = Asset::orderBy('name')->get();
        $vendors = Vendor::orderBy('name')->get();
        return view('maintenance.edit', ['ticket' => $maintenance, 'assets' => $assets, 'vendors' => $vendors]);
    }
    public function update(Request $request, MaintenanceTicket $maintenance)
    {
        $validated = $request->validate([
            'asset_id'    => 'required|exists:assets,id',
            'type'        => 'required|in:service,repair,inspection',
            'vendor_id'   => 'nullable|exists:suppliers,id',
            'opened_at'   => 'required|date',
            'closed_at'   => 'nullable|date',
            'description' => 'nullable|string',
            'estimated_cost' => 'nullable|numeric|min:0',
            'final_cost' => 'nullable|numeric|min:0',
            'status'      => 'in:open,closed',
        ]);
        $maintenance->update($validated);
        return redirect()->route('maintenance.index')->with('ok', 'Maintenance ticket updated');
    }
    public function destroy(MaintenanceTicket $maintenance)
    {
        $maintenance->delete();
        return redirect()->route('maintenance.index')->with('ok', 'Maintenance ticket deleted');
    }

    /**
     * Mark ticket as in progress
     */
    public function markInProgress(MaintenanceTicket $maintenance)
    {
        $maintenance->update([
            'status' => 'in_progress',
            'started_at' => now()
        ]);

        return redirect()->route('maintenance.show', $maintenance)
                        ->with('ok', 'Ticket marked as in progress');
    }

    /**
     * Close/Complete ticket
     */
    public function close(MaintenanceTicket $maintenance)
    {
        $maintenance->update([
            'status' => 'closed',
            'closed_at' => now()
        ]);

        return redirect()->route('maintenance.show', $maintenance)
                        ->with('ok', 'Ticket closed successfully');
    }

    /**
     * Reopen closed ticket
     */
    public function reopen(MaintenanceTicket $maintenance)
    {
        $maintenance->update([
            'status' => 'open',
            'closed_at' => null,
            'started_at' => null
        ]);

        return redirect()->route('maintenance.show', $maintenance)
                        ->with('ok', 'Ticket reopened');
    }
}