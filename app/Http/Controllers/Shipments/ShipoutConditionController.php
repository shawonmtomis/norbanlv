<?php

namespace App\Http\Controllers\Shipments;

use App\Http\Controllers\Controller;
use App\Models\Shipments\ShipoutCondition;
use App\Http\Requests\Shipments\StoreShipoutConditionRequest;
use App\Http\Requests\Shipments\UpdateShipoutConditionRequest;

class ShipoutConditionController extends Controller
{
    public function index()
    {
        $shipoutConditions = ShipoutCondition::orderBy('name')->get();
        return view('apps.shipments.shipout-conditions.index', compact('shipoutConditions'));
    }

    public function create()
    {
        return view('apps.shipments.shipout-conditions.create');
    }

    public function store(StoreShipoutConditionRequest $request)
    {
        ShipoutCondition::create($request->validated());
        return redirect()->route('shipments.shipout-conditions.index')->with('success', 'Shipout Condition created successfully.');
    }

    public function show(ShipoutCondition $shipoutCondition)
    {
        return view('apps.shipments.shipout-conditions.show', compact('shipoutCondition'));
    }

    public function edit(ShipoutCondition $shipoutCondition)
    {
        return view('apps.shipments.shipout-conditions.edit', compact('shipoutCondition'));
    }

    public function update(UpdateShipoutConditionRequest $request, ShipoutCondition $shipoutCondition)
    {
        $shipoutCondition->update($request->validated());
        return redirect()->route('shipments.shipout-conditions.index')->with('success', 'Shipout Condition updated successfully.');
    }

    public function destroy(ShipoutCondition $shipoutCondition)
    {
        $shipoutCondition->delete();
        return redirect()->route('shipments.shipout-conditions.index')->with('success', 'Shipout Condition deleted successfully.');
    }
}
