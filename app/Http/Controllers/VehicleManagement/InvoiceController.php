<?php

namespace App\Http\Controllers\VehicleManagement;

use App\Http\Controllers\Controller;
use App\Models\VehicleManagement\Invoice;
use App\Models\VehicleManagement\Trip;
use App\Models\VehicleManagement\VehicleCustomer;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    public function index(): View
    {
        $invoices = Invoice::with(['customer', 'trips'])
            ->latest()
            ->paginate(15);

        return view('vehicle.invoices.index', compact('invoices'));
    }

    public function create(): View
    {
        $customers = VehicleCustomer::where('status', 'active')
            ->select('id', 'name', 'customer_code')
            ->get();

        $unbilledTrips = Trip::where('status', 'completed')
            ->whereNull('invoice_id')
            ->with(['vehicle', 'driver', 'customer'])
            ->latest()
            ->get();

        return view('vehicle.invoices.create', compact('customers', 'unbilledTrips'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:vehicle_customers,id',
            'trip_ids' => 'required|array|min:1',
            'trip_ids.*' => 'exists:trips,id',
            'invoice_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:invoice_date',
            'notes' => 'nullable|string',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'discount_amount' => 'nullable|numeric|min:0',
        ]);

        DB::beginTransaction();
        
        try {
            // Validate trips belong to customer and are not already invoiced
            $trips = Trip::where('customer_id', $validated['customer_id'])
                ->whereIn('id', $validated['trip_ids'])
                ->whereNull('invoice_id')
                ->where('status', 'completed')
                ->get();

            if ($trips->count() !== count($validated['trip_ids'])) {
                return back()->withErrors(['trip_ids' => 'Some trips are invalid or already invoiced.']);
            }

            // Calculate totals
            $subtotalAmount = $trips->sum('total_amount');
            $discountAmount = $validated['discount_amount'] ?? 0;
            $taxableAmount = $subtotalAmount - $discountAmount;
            $taxAmount = $validated['tax_rate'] ? ($taxableAmount * $validated['tax_rate'] / 100) : 0;
            $totalAmount = $taxableAmount + $taxAmount;

            // Create invoice
            $invoice = Invoice::create([
                'invoice_number' => $this->generateInvoiceNumber(),
                'customer_id' => $validated['customer_id'],
                'invoice_date' => $validated['invoice_date'],
                'due_date' => $validated['due_date'],
                'subtotal_amount' => $subtotalAmount,
                'discount_amount' => $discountAmount,
                'tax_rate' => $validated['tax_rate'] ?? 0,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'notes' => $validated['notes'],
                'status' => 'pending',
            ]);

            // Update trips with invoice_id
            $trips->each(function ($trip) use ($invoice) {
                $trip->update(['invoice_id' => $invoice->id]);
            });

            DB::commit();

            return redirect()
                ->route('vehicle.invoices.show', $invoice)
                ->with('success', 'Invoice created successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to create invoice: ' . $e->getMessage());
        }
    }

    public function show(Invoice $invoice): View
    {
        $invoice->load(['customer', 'trips.vehicle', 'trips.driver', 'payments']);

        return view('vehicle.invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice): View
    {
        // Only allow editing pending invoices
        if ($invoice->status !== 'pending') {
            return back()->with('error', 'Only pending invoices can be edited.');
        }

        $customers = VehicleCustomer::where('status', 'active')
            ->select('id', 'name', 'customer_code')
            ->get();

        return view('vehicle.invoices.edit', compact('invoice', 'customers'));
    }

    public function update(Request $request, Invoice $invoice): RedirectResponse
    {
        // Only allow editing pending invoices
        if ($invoice->status !== 'pending') {
            return back()->with('error', 'Only pending invoices can be edited.');
        }

        $validated = $request->validate([
            'invoice_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:invoice_date',
            'notes' => 'nullable|string',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'discount_amount' => 'nullable|numeric|min:0',
        ]);

        // Recalculate totals
        $subtotalAmount = $invoice->trips->sum('total_amount');
        $discountAmount = $validated['discount_amount'] ?? 0;
        $taxableAmount = $subtotalAmount - $discountAmount;
        $taxAmount = $validated['tax_rate'] ? ($taxableAmount * $validated['tax_rate'] / 100) : 0;
        $totalAmount = $taxableAmount + $taxAmount;

        $invoice->update([
            'invoice_date' => $validated['invoice_date'],
            'due_date' => $validated['due_date'],
            'discount_amount' => $discountAmount,
            'tax_rate' => $validated['tax_rate'] ?? 0,
            'tax_amount' => $taxAmount,
            'total_amount' => $totalAmount,
            'notes' => $validated['notes'],
        ]);

        return redirect()
            ->route('vehicle.invoices.show', $invoice)
            ->with('success', 'Invoice updated successfully!');
    }

    public function destroy(Invoice $invoice): RedirectResponse
    {
        // Only allow deleting pending invoices
        if ($invoice->status !== 'pending') {
            return back()->with('error', 'Only pending invoices can be deleted.');
        }

        DB::beginTransaction();
        
        try {
            // Remove invoice_id from trips
            $invoice->trips()->update(['invoice_id' => null]);
            
            // Delete invoice
            $invoice->delete();

            DB::commit();

            return redirect()
                ->route('vehicle.invoices.index')
                ->with('success', 'Invoice deleted successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to delete invoice: ' . $e->getMessage());
        }
    }

    public function markAsPaid(Invoice $invoice): RedirectResponse
    {
        if ($invoice->status === 'paid') {
            return back()->with('info', 'Invoice is already marked as paid.');
        }

        $invoice->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        return back()->with('success', 'Invoice marked as paid successfully!');
    }

    public function markAsOverdue(Invoice $invoice): RedirectResponse
    {
        $invoice->update(['status' => 'overdue']);

        return back()->with('warning', 'Invoice marked as overdue.');
    }

    public function downloadPdf(Invoice $invoice)
    {
        // This would typically use a PDF library like DOMPDF or TCPDF
        // For now, return a view that can be printed
        $invoice->load(['customer', 'trips.vehicle', 'trips.driver']);
        
        return view('vehicle.invoices.pdf', compact('invoice'));
    }

    public function getCustomerUnbilledTrips(Request $request): \Illuminate\Http\JsonResponse
    {
        $customerId = $request->get('customer_id');

        $trips = Trip::where('customer_id', $customerId)
            ->where('status', 'completed')
            ->whereNull('invoice_id')
            ->with(['vehicle:id,vehicle_number', 'driver:id,name'])
            ->select('id', 'trip_number', 'trip_date', 'start_location', 'end_location', 'total_amount', 'vehicle_id', 'driver_id')
            ->latest()
            ->get();

        return response()->json($trips);
    }

    private function generateInvoiceNumber(): string
    {
        $year = date('Y');
        $month = date('m');
        
        $lastInvoice = Invoice::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->orderBy('created_at', 'desc')
            ->first();

        if ($lastInvoice) {
            $lastNumber = (int) substr($lastInvoice->invoice_number, -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return 'INV-' . $year . $month . '-' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }
}