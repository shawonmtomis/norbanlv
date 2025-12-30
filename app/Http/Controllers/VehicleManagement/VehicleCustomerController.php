<?php

namespace App\Http\Controllers\VehicleManagement;

use App\Http\Controllers\Controller;
use App\Models\VehicleManagement\VehicleCustomer;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VehicleCustomerController extends Controller
{
    /**
     * Display a listing of customers
     */
    public function index(): View
    {
        $customers = VehicleCustomer::withCount('trips')->get();
        return view('vehicle.customers.index', compact('customers'));
    }

    /**
     * Show the form for creating a new customer
     */
    public function create(): View
    {
        return view('vehicle.customers.create');
    }

    /**
     * Store a newly created customer
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'required|string|max:500',
            'contact_person' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $customer = VehicleCustomer::create([
            'customer_code' => VehicleCustomer::generateCustomerCode(),
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'contact_person' => $request->contact_person,
            'notes' => $request->notes,
            'status' => 'active',
        ]);

        return redirect()->route('vehicle.customers.index')
            ->with('success', 'Customer created successfully.');
    }

    /**
     * Display the specified customer
     */
    public function show(VehicleCustomer $customer): View
    {
        $customer->load(['trips' => function ($query) {
            $query->latest()->limit(10);
        }, 'rateCards']);

        return view('vehicle.customers.show', compact('customer'));
    }

    /**
     * Show the form for editing the specified customer
     */
    public function edit(VehicleCustomer $customer): View
    {
        return view('vehicle.customers.edit', compact('customer'));
    }

    /**
     * Update the specified customer
     */
    public function update(Request $request, VehicleCustomer $customer): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'required|string|max:500',
            'contact_person' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $customer->update($request->only([
            'name', 'phone', 'email', 'address', 
            'contact_person', 'notes', 'status'
        ]));

        return redirect()->route('vehicle.customers.index')
            ->with('success', 'Customer updated successfully.');
    }

    /**
     * Remove the specified customer
     */
    public function destroy(VehicleCustomer $customer): RedirectResponse
    {
        // Check if customer has any trips
        if ($customer->trips()->exists()) {
            return redirect()->route('vehicle.customers.index')
                ->with('error', 'Cannot delete customer with existing trips.');
        }

        $customer->delete();

        return redirect()->route('vehicle.customers.index')
            ->with('success', 'Customer deleted successfully.');
    }
}