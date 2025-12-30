<?php

namespace App\Http\Controllers\VehicleManagement;

use App\Http\Controllers\Controller;
use App\Models\VehicleManagement\RateCard;
use App\Models\VehicleManagement\VehicleCustomer;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class RateCardController extends Controller
{
    public function index(): View
    {
        $rateCards = RateCard::with('customer')
            ->latest()
            ->paginate(15);

        return view('vehicle.rate-cards.index', compact('rateCards'));
    }

    public function create(): View
    {
        $customers = VehicleCustomer::where('status', 'active')
            ->select('id', 'name', 'customer_code')
            ->get();

        return view('vehicle.rate-cards.create', compact('customers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'applies_to' => 'required|in:global,vehicle,customer,project',
            'applicable_id' => 'nullable|exists:vehicle_customers,id',
            'effective_from' => 'required|date',
            'effective_to' => 'nullable|date|after:effective_from',
            'rate_per_km' => 'required|numeric|min:0',
            'rate_per_minute' => 'required|numeric|min:0',
            'ot_threshold_minutes' => 'required|integer|min:0',
            'weekend_multiplier' => 'required|numeric|min:1',
            'weekend_rule_type' => 'required|in:multiplier,fixed_rate,fixed_extra',
            'weekend_fixed_rate' => 'nullable|numeric|min:0',
            'weekend_fixed_extra' => 'nullable|numeric|min:0',
            'holiday_rules' => 'nullable|json',
            'notes' => 'nullable|string',
        ]);

        // Validate applicable_id requirement for specific types
        if (in_array($validated['applies_to'], ['customer', 'project']) && !$validated['applicable_id']) {
            return back()
                ->withErrors(['applicable_id' => 'Applicable ID is required for customer or project specific rate cards.'])
                ->withInput();
        }

        // Set applicable_id to null for global rate cards
        if ($validated['applies_to'] === 'global') {
            $validated['applicable_id'] = null;
        }

        $validated['is_active'] = true;

        RateCard::create($validated);

        return redirect()
            ->route('vehicle.rate-cards.index')
            ->with('success', 'Rate card created successfully!');
    }

    public function show(RateCard $rateCard): View
    {
        $rateCard->load('customer');

        // Get recent trips using this rate card
        $recentTrips = $rateCard->trips()
            ->with(['vehicle', 'driver', 'customer'])
            ->latest()
            ->take(10)
            ->get();

        // Calculate statistics
        $allTrips = $rateCard->trips();
        $statistics = [
            'total_trips' => $allTrips->count(),
            'total_revenue' => $allTrips->sum('total_fare') ?? 0,
            'avg_trip_value' => $allTrips->avg('total_fare') ?? 0,
            'active_customers' => $allTrips->distinct('customer_id')->count('customer_id')
        ];

        return view('vehicle.rate-cards.show', compact('rateCard', 'recentTrips', 'statistics'));
    }

    public function edit(RateCard $rateCard): View
    {
        $customers = VehicleCustomer::where('status', 'active')
            ->select('id', 'name', 'customer_code')
            ->get();

        return view('vehicle.rate-cards.edit', compact('rateCard', 'customers'));
    }

    public function update(Request $request, RateCard $rateCard): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:global,customer_specific,project_specific',
            'customer_id' => 'nullable|exists:vehicle_customers,id',
            'effective_from' => 'required|date',
            'effective_to' => 'nullable|date|after:effective_from',
            'per_km_rate' => 'required|numeric|min:0',
            'per_hour_rate' => 'required|numeric|min:0',
            'overtime_multiplier' => 'required|numeric|min:1',
            'weekend_multiplier' => 'required|numeric|min:1',
            'fuel_cost_per_liter' => 'nullable|numeric|min:0',
            'driver_allowance' => 'nullable|numeric|min:0',
            'minimum_charge' => 'nullable|numeric|min:0',
            'waiting_charge_per_hour' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive,expired',
        ]);

        // Validate customer requirement for specific types
        if (in_array($validated['type'], ['customer_specific', 'project_specific']) && !$validated['customer_id']) {
            return back()
                ->withErrors(['customer_id' => 'Customer is required for customer-specific or project-specific rate cards.'])
                ->withInput();
        }

        // Set customer_id to null for global rate cards
        if ($validated['type'] === 'global') {
            $validated['customer_id'] = null;
        }

        $rateCard->update($validated);

        return redirect()
            ->route('vehicle.rate-cards.show', $rateCard)
            ->with('success', 'Rate card updated successfully!');
    }

    public function destroy(RateCard $rateCard): RedirectResponse
    {
        // Check if rate card is used in any trips
        if ($rateCard->trips()->exists()) {
            return back()->with('error', 'Cannot delete rate card that is used in trips.');
        }

        $rateCard->delete();

        return redirect()
            ->route('vehicle.rate-cards.index')
            ->with('success', 'Rate card deleted successfully!');
    }

    public function toggleStatus(RateCard $rateCard): RedirectResponse
    {
        $newStatus = $rateCard->status === 'active' ? 'inactive' : 'active';
        
        $rateCard->update(['status' => $newStatus]);

        $message = $newStatus === 'active' ? 'Rate card activated successfully!' : 'Rate card deactivated successfully!';
        
        return back()->with('success', $message);
    }

    public function getActiveRateCards(): \Illuminate\Http\JsonResponse
    {
        $rateCards = RateCard::where('status', 'active')
            ->where('effective_from', '<=', now())
            ->where(function ($query) {
                $query->whereNull('effective_to')
                    ->orWhere('effective_to', '>=', now());
            })
            ->with('customer:id,name')
            ->get(['id', 'name', 'type', 'customer_id', 'per_km_rate', 'per_hour_rate']);

        return response()->json($rateCards);
    }

    public function getCustomerRateCards(Request $request): \Illuminate\Http\JsonResponse
    {
        $customerId = $request->get('customer_id');

        $rateCards = RateCard::where('status', 'active')
            ->where('effective_from', '<=', now())
            ->where(function ($query) {
                $query->whereNull('effective_to')
                    ->orWhere('effective_to', '>=', now());
            })
            ->where(function ($query) use ($customerId) {
                $query->where('type', 'global')
                    ->orWhere(function ($q) use ($customerId) {
                        $q->whereIn('type', ['customer_specific', 'project_specific'])
                            ->where('customer_id', $customerId);
                    });
            })
            ->orderBy('type', 'desc') // Customer-specific first
            ->get(['id', 'name', 'type', 'per_km_rate', 'per_hour_rate', 'overtime_multiplier']);

        return response()->json($rateCards);
    }

    public function duplicate(RateCard $rateCard): View
    {
        $customers = VehicleCustomer::where('status', 'active')
            ->select('id', 'name', 'customer_code')
            ->get();

        // Create a copy of the rate card
        $duplicatedRateCard = $rateCard->replicate();
        $duplicatedRateCard->name = $rateCard->name . ' (Copy)';
        $duplicatedRateCard->effective_from = now();
        $duplicatedRateCard->effective_to = null;
        $duplicatedRateCard->status = 'active';

        return view('vehicle.rate-cards.create', compact('duplicatedRateCard', 'customers'));
    }
}