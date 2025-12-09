<?php

namespace App\Http\Controllers\Productions;

use App\Http\Controllers\Controller;
use App\Models\Productions\GarmentProductionStatus;
use App\Http\Requests\Productions\StoreGarmentProductionStatusRequest;
use App\Http\Requests\Productions\UpdateGarmentProductionStatusRequest;
use Illuminate\Http\Request;

class GarmentProductionStatusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $garmentProductionStatuses = GarmentProductionStatus::all();
        return view('apps.productions.garment-production-statuses.index', compact('garmentProductionStatuses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('apps.productions.garment-production-statuses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreGarmentProductionStatusRequest $request)
    {
        GarmentProductionStatus::create([
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('productions.garment-production-statuses.index')
            ->with('success', 'Garment Production Status created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(GarmentProductionStatus $garmentProductionStatus)
    {
        return view('apps.productions.garment-production-statuses.show', compact('garmentProductionStatus'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(GarmentProductionStatus $garmentProductionStatus)
    {
        return view('apps.productions.garment-production-statuses.edit', compact('garmentProductionStatus'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateGarmentProductionStatusRequest $request, GarmentProductionStatus $garmentProductionStatus)
    {
        $garmentProductionStatus->update([
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('productions.garment-production-statuses.index')
            ->with('success', 'Garment Production Status updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(GarmentProductionStatus $garmentProductionStatus)
    {
        $garmentProductionStatus->delete();

        return redirect()->route('productions.garment-production-statuses.index')
            ->with('success', 'Garment Production Status deleted successfully.');
    }
}
