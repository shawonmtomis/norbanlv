<?php

namespace App\Http\Controllers\VehicleManagement;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\VehicleManagement\VehiclePayment;
use App\Models\VehicleManagement\Invoice;

class PaymentController extends Controller
{
    /**
     * Show the form for creating a new payment for an invoice.
     */
    public function create(Request $request)
    {
        $invoiceId = $request->query('invoice_id');
        $invoice = Invoice::findOrFail($invoiceId);
        return view('vehicle.payments.create', compact('invoice'));
    }
    // You can add store() and other methods as needed
}
