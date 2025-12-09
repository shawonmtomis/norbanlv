<?php

namespace App\Http\Controllers\Shipments;

use App\Http\Controllers\Controller;
use App\Models\Shipments\PaymentRcvcStatus;
use App\Http\Requests\Shipments\StorePaymentRcvcStatusRequest;
use App\Http\Requests\Shipments\UpdatePaymentRcvcStatusRequest;

class PaymentRcvcStatusController extends Controller
{
    public function index()
    {
        $paymentRcvcStatuses = PaymentRcvcStatus::orderBy('name')->get();
        return view('apps.shipments.payment-rcvc-statuses.index', compact('paymentRcvcStatuses'));
    }

    public function create()
    {
        return view('apps.shipments.payment-rcvc-statuses.create');
    }

    public function store(StorePaymentRcvcStatusRequest $request)
    {
        PaymentRcvcStatus::create($request->validated());
        return redirect()->route('shipments.payment-rcvc-statuses.index')->with('success', 'Payment Rcvc Status created successfully.');
    }

    public function show(PaymentRcvcStatus $paymentRcvcStatus)
    {
        return view('apps.shipments.payment-rcvc-statuses.show', compact('paymentRcvcStatus'));
    }

    public function edit(PaymentRcvcStatus $paymentRcvcStatus)
    {
        return view('apps.shipments.payment-rcvc-statuses.edit', compact('paymentRcvcStatus'));
    }

    public function update(UpdatePaymentRcvcStatusRequest $request, PaymentRcvcStatus $paymentRcvcStatus)
    {
        $paymentRcvcStatus->update($request->validated());
        return redirect()->route('shipments.payment-rcvc-statuses.index')->with('success', 'Payment Rcvc Status updated successfully.');
    }

    public function destroy(PaymentRcvcStatus $paymentRcvcStatus)
    {
        $paymentRcvcStatus->delete();
        return redirect()->route('shipments.payment-rcvc-statuses.index')->with('success', 'Payment Rcvc Status deleted successfully.');
    }
}
