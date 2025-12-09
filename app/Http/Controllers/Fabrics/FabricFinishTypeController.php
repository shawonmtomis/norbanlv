<?php

namespace App\Http\Controllers\Fabrics;

use App\Http\Controllers\Controller;
use App\Models\Fabrics\FabricFinishType;
use App\Http\Requests\Fabrics\StoreFabricFinishTypeRequest;
use App\Http\Requests\Fabrics\UpdateFabricFinishTypeRequest;

class FabricFinishTypeController extends Controller
{
    public function index()
    {
        $fabricFinishTypes = FabricFinishType::orderBy('name')->get();
        return view('apps.fabrics.fabric-finish-types.index', compact('fabricFinishTypes'));
    }

    public function create()
    {
        return view('apps.fabrics.fabric-finish-types.create');
    }

    public function store(StoreFabricFinishTypeRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        FabricFinishType::create($data);
        return redirect()->route('fabrics.fabric-finish-types.index')->with('success', 'Fabric Finish Type created successfully.');
    }

    public function show(FabricFinishType $fabricFinishType)
    {
        return view('apps.fabrics.fabric-finish-types.show', compact('fabricFinishType'));
    }

    public function edit(FabricFinishType $fabricFinishType)
    {
        return view('apps.fabrics.fabric-finish-types.edit', compact('fabricFinishType'));
    }

    public function update(UpdateFabricFinishTypeRequest $request, FabricFinishType $fabricFinishType)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $fabricFinishType->update($data);
        return redirect()->route('fabrics.fabric-finish-types.index')->with('success', 'Fabric Finish Type updated successfully.');
    }

    public function destroy(FabricFinishType $fabricFinishType)
    {
        $fabricFinishType->delete();
        return redirect()->route('fabrics.fabric-finish-types.index')->with('success', 'Fabric Finish Type deleted successfully.');
    }
}
