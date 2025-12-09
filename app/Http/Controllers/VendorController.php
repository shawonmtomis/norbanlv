<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;

/**
 * VendorController
 *
 * Provides CRUD operations for vendors. Vendors can be used when creating
 * assets and maintenance tickets. Validation rules can be extended as
 * required.
 */
class VendorController extends Controller
{
    public function index()
    {
        $vendors = Vendor::orderBy('name')->paginate(15);
        return view('vendors.index', compact('vendors'));
    }

    public function create()
    {
        return view('vendors.create');
    }

    /**
     * Display the specified vendor.
     */
    public function show(Vendor $vendor)
    {
        $vendor->load(['assets', 'maintenanceTickets']);
        
        return view('vendors.show', compact('vendor'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'contact' => 'nullable|string|max:255',
            'phone'   => 'nullable|string|max:255',
            'email'   => 'nullable|email|max:255',
            'address' => 'nullable|string|max:255',
            'notes'   => 'nullable|string',
            'status'  => 'required|in:active,inactive',
        ]);
        Vendor::create($validated);
        return redirect()->route('vendors.index')->with('ok', 'Vendor created');
    }
    public function edit(Vendor $vendor)
    {
        return view('vendors.edit', compact('vendor'));
    }
    public function update(Request $request, Vendor $vendor)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'contact' => 'nullable|string|max:255',
            'phone'   => 'nullable|string|max:255',
            'email'   => 'nullable|email|max:255',
            'address' => 'nullable|string|max:255',
            'notes'   => 'nullable|string',
            'status'  => 'required|in:active,inactive',
        ]);
        $vendor->update($validated);
        return redirect()->route('vendors.index')->with('ok', 'Vendor updated');
    }
    public function destroy(Vendor $vendor)
    {
        $vendor->delete();
        return redirect()->route('vendors.index')->with('ok', 'Vendor deleted');
    }
}