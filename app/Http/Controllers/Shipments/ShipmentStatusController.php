<?php

namespace App\Http\Controllers\Shipments;

use App\Http\Controllers\Controller;
use App\Models\Shipments\ShipmentStatus;
use App\Http\Requests\Shipments\StoreShipmentStatusRequest;
use App\Http\Requests\Shipments\UpdateShipmentStatusRequest;

class ShipmentStatusController extends Controller
{
    public function index()
    {
        $shipmentStatuses = ShipmentStatus::orderBy('name')->get();
        return view('apps.shipments.shipment-statuses.index', compact('shipmentStatuses'));
    }

    public function create()
    {
        return view('apps.shipments.shipment-statuses.create');
    }

    public function store(StoreShipmentStatusRequest $request)
    {
        ShipmentStatus::create($request->validated());
        return redirect()->route('shipments.shipment-statuses.index')->with('success', 'Shipment Status created successfully.');
    }

    public function show(ShipmentStatus $shipmentStatus)
    {
        return view('apps.shipments.shipment-statuses.show', compact('shipmentStatus'));
    }

    public function edit(ShipmentStatus $shipmentStatus)
    {
        return view('apps.shipments.shipment-statuses.edit', compact('shipmentStatus'));
    }

    public function update(UpdateShipmentStatusRequest $request, ShipmentStatus $shipmentStatus)
    {
        $shipmentStatus->update($request->validated());
        return redirect()->route('shipments.shipment-statuses.index')->with('success', 'Shipment Status updated successfully.');
    }

    public function destroy(ShipmentStatus $shipmentStatus)
    {
        $shipmentStatus->delete();
        return redirect()->route('shipments.shipment-statuses.index')->with('success', 'Shipment Status deleted successfully.');
    }
}
