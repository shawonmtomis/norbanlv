<?php

namespace App\Http\Controllers\DelaySummary;

use App\Http\Controllers\Controller;
use App\Models\DelaySummary\ReprintShipmentMode;
use App\Http\Requests\DelaySummary\StoreReprintShipmentModeRequest;
use App\Http\Requests\DelaySummary\UpdateReprintShipmentModeRequest;
use Illuminate\Http\Request;

class ReprintShipmentModeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reprintShipmentModes = ReprintShipmentMode::orderBy('name')->get();
        return view('apps.delaysummary.reprint-shipment-modes.index', compact('reprintShipmentModes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('apps.delaysummary.reprint-shipment-modes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreReprintShipmentModeRequest $request)
    {
        ReprintShipmentMode::create($request->validated());
        return redirect()->route('delaysummary.reprint-shipment-modes.index')->with('success', 'Reprint Shipment Mode created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ReprintShipmentMode $reprintShipmentMode)
    {
        return view('apps.delaysummary.reprint-shipment-modes.show', compact('reprintShipmentMode'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ReprintShipmentMode $reprintShipmentMode)
    {
        return view('apps.delaysummary.reprint-shipment-modes.edit', compact('reprintShipmentMode'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateReprintShipmentModeRequest $request, ReprintShipmentMode $reprintShipmentMode)
    {
        $reprintShipmentMode->update($request->validated());
        return redirect()->route('delaysummary.reprint-shipment-modes.index')->with('success', 'Reprint Shipment Mode updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ReprintShipmentMode $reprintShipmentMode)
    {
        $reprintShipmentMode->delete();
        return redirect()->route('delaysummary.reprint-shipment-modes.index')->with('success', 'Reprint Shipment Mode deleted successfully.');
    }
}
