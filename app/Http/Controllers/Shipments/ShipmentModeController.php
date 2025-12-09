<?php

namespace App\Http\Controllers\Shipments;

use App\Http\Controllers\Controller;
use App\Models\Shipments\ShipmentMode;
use App\Http\Requests\Shipments\StoreShipmentModeRequest;
use App\Http\Requests\Shipments\UpdateShipmentModeRequest;

class ShipmentModeController extends Controller
{
    public function index()
    {
        $shipmentModes = ShipmentMode::orderBy('name')->get();
        return view('apps.shipments.shipment-modes.index', compact('shipmentModes'));
    }

    public function create()
    {
        return view('apps.shipments.shipment-modes.create');
    }

    public function store(StoreShipmentModeRequest $request)
    {
        ShipmentMode::create($request->validated());
        return redirect()->route('shipments.shipment-modes.index')->with('success', 'Shipment Mode created successfully.');
    }

    public function show(ShipmentMode $shipmentMode)
    {
        return view('apps.shipments.shipment-modes.show', compact('shipmentMode'));
    }

    public function edit(ShipmentMode $shipmentMode)
    {
        return view('apps.shipments.shipment-modes.edit', compact('shipmentMode'));
    }

    public function update(UpdateShipmentModeRequest $request, ShipmentMode $shipmentMode)
    {
        $shipmentMode->update($request->validated());
        return redirect()->route('shipments.shipment-modes.index')->with('success', 'Shipment Mode updated successfully.');
    }

    public function destroy(ShipmentMode $shipmentMode)
    {
        $shipmentMode->delete();
        return redirect()->route('shipments.shipment-modes.index')->with('success', 'Shipment Mode deleted successfully.');
    }
}
