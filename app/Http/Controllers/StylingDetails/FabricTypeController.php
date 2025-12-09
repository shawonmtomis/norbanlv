<?php

namespace App\Http\Controllers\StylingDetails;

use App\Http\Controllers\Controller;
use App\Models\StylingDetails\FabricType;
use App\Http\Requests\StylingDetails\StoreFabricTypeRequest;
use App\Http\Requests\StylingDetails\UpdateFabricTypeRequest;

class FabricTypeController extends Controller
{
    public function index()
    {
        $fabricTypes = FabricType::orderBy('name')->get();
        return view('apps.styling-details.fabric-types.index', compact('fabricTypes'));
    }

    public function create()
    {
        return view('apps.styling-details.fabric-types.create');
    }

    public function store(StoreFabricTypeRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        FabricType::create($data);
        return redirect()->route('stylingdetails.fabric-types.index')->with('success', 'Fabric Type created successfully.');
    }

    public function show(FabricType $fabricType)
    {
        return view('apps.styling-details.fabric-types.show', compact('fabricType'));
    }

    public function edit(FabricType $fabricType)
    {
        return view('apps.styling-details.fabric-types.edit', compact('fabricType'));
    }

    public function update(UpdateFabricTypeRequest $request, FabricType $fabricType)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $fabricType->update($data);
        return redirect()->route('stylingdetails.fabric-types.index')->with('success', 'Fabric Type updated successfully.');
    }

    public function destroy(FabricType $fabricType)
    {
        $fabricType->delete();
        return redirect()->route('stylingdetails.fabric-types.index')->with('success', 'Fabric Type deleted successfully.');
    }
}
