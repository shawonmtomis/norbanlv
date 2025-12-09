<?php

namespace App\Http\Controllers\Fabrics;

use App\Http\Controllers\Controller;
use App\Models\Fabrics\FabricStatus;
use App\Http\Requests\Fabrics\StoreFabricStatusRequest;
use App\Http\Requests\Fabrics\UpdateFabricStatusRequest;

class FabricStatusController extends Controller
{
    public function index()
    {
        $fabricStatuses = FabricStatus::orderBy('name')->get();
        return view('apps.fabrics.fabric-statuses.index', compact('fabricStatuses'));
    }

    public function create()
    {
        return view('apps.fabrics.fabric-statuses.create');
    }

    public function store(StoreFabricStatusRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        FabricStatus::create($data);
        return redirect()->route('fabrics.fabric-statuses.index')->with('success', 'Fabric Status created successfully.');
    }

    public function show(FabricStatus $fabricStatus)
    {
        return view('apps.fabrics.fabric-statuses.show', compact('fabricStatus'));
    }

    public function edit(FabricStatus $fabricStatus)
    {
        return view('apps.fabrics.fabric-statuses.edit', compact('fabricStatus'));
    }

    public function update(UpdateFabricStatusRequest $request, FabricStatus $fabricStatus)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $fabricStatus->update($data);
        return redirect()->route('fabrics.fabric-statuses.index')->with('success', 'Fabric Status updated successfully.');
    }

    public function destroy(FabricStatus $fabricStatus)
    {
        $fabricStatus->delete();
        return redirect()->route('fabrics.fabric-statuses.index')->with('success', 'Fabric Status deleted successfully.');
    }
}
