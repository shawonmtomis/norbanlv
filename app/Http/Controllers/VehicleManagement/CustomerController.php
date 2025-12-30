<?php

namespace App\Http\Controllers\VehicleManagement;

use App\Http\Controllers\Controller;
use App\Models\VehicleManagement\VehicleCustomer;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CustomerController extends Controller
{
    public function index(): View
    {
        $customers = VehicleCustomer::withCount(['trips', 'rateCards'])
            ->latest()
            ->paginate(15);

        return view('vehicle.customers.index', compact('customers'));
    }

    public function create(): View
    {
        return view('vehicle.customers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:internal,external,project',
            'contact_person' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'billing_address' => 'nullable|string',
            'tax_number' => 'nullable|string|max:50',
            'credit_limit' => 'nullable|numeric|min:0',
            'payment_terms' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $validated['status'] = 'active';
        $validated['customer_code'] = $this->generateCustomerCode($validated['type']);

        VehicleCustomer::create($validated);

        return redirect()
            ->route('vehicle.customers.index')
            ->with('success', 'Customer created successfully!');
    }

    public function show(VehicleCustomer $customer): View
    {
        $customer->load(['trips' => function ($query) {
            $query->latest()->take(10);
        }, 'rateCards', 'invoices' => function ($query) {
            $query->latest()->take(10);
        }]);

        $stats = [
            'total_trips' => $customer->trips()->count(),
            'completed_trips' => $customer->trips()->where('status', 'completed')->count(),
            'total_amount' => $customer->invoices()->sum('total_amount'),
            'pending_amount' => $customer->invoices()->where('status', 'pending')->sum('total_amount'),
            'this_month_trips' => $customer->trips()
                ->whereMonth('trip_date', now()->month)
                ->whereYear('trip_date', now()->year)
                ->count(),
        ];

        return view('vehicle.customers.show', compact('customer', 'stats'));
    }

    public function edit(VehicleCustomer $customer): View
    {
        return view('vehicle.customers.edit', compact('customer'));
    }

    public function update(Request $request, VehicleCustomer $customer): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:internal,external,project',
            'contact_person' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'billing_address' => 'nullable|string',
            'tax_number' => 'nullable|string|max:50',
            'credit_limit' => 'nullable|numeric|min:0',
            'payment_terms' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'status' => 'required|in:active,inactive,suspended',
        ]);

        $customer->update($validated);

        return redirect()
            ->route('vehicle.customers.show', $customer)
            ->with('success', 'Customer updated successfully!');
    }

    public function destroy(VehicleCustomer $customer): RedirectResponse
    {
        // Check if customer has trips or invoices
        if ($customer->trips()->exists() || $customer->invoices()->exists()) {
            return back()->with('error', 'Cannot delete customer with existing trips or invoices.');
        }

        $customer->delete();

        return redirect()
            ->route('vehicle.customers.index')
            ->with('success', 'Customer deleted successfully!');
    }

    public function toggleStatus(VehicleCustomer $customer): RedirectResponse
    {
        $newStatus = $customer->status === 'active' ? 'inactive' : 'active';
        
        $customer->update(['status' => $newStatus]);

        $message = $newStatus === 'active' ? 'Customer activated successfully!' : 'Customer deactivated successfully!';
        
        return back()->with('success', $message);
    }

    public function getActiveCustomers(): \Illuminate\Http\JsonResponse
    {
        $customers = VehicleCustomer::where('status', 'active')
            ->select('id', 'name', 'type', 'customer_code')
            ->get();

        return response()->json($customers);
    }

    public function getCustomerRateCards(VehicleCustomer $customer): \Illuminate\Http\JsonResponse
    {
        $rateCards = $customer->rateCards()
            ->where('status', 'active')
            ->where('effective_from', '<=', now())
            ->where(function ($query) {
                $query->whereNull('effective_to')
                    ->orWhere('effective_to', '>=', now());
            })
            ->get();

        return response()->json($rateCards);
    }

    private function generateCustomerCode(string $type): string
    {
        $prefix = match($type) {
            'internal' => 'INT',
            'external' => 'EXT',
            'project' => 'PRJ',
        };

        $count = VehicleCustomer::where('type', $type)->count() + 1;
        
        return $prefix . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}