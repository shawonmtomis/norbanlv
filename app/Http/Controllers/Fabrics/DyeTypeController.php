<?php

namespace App\Http\Controllers\Fabrics;

use App\Http\Controllers\Controller;
use App\Models\Fabrics\DyeType;
use App\Http\Requests\Fabrics\StoreDyeTypeRequest;
use App\Http\Requests\Fabrics\UpdateDyeTypeRequest;

class DyeTypeController extends Controller
{
    public function index()
    {
        $dyeTypes = DyeType::orderBy('name')->get();
        return view('apps.fabrics.dye-types.index', compact('dyeTypes'));
    }

    public function create()
    {
        return view('apps.fabrics.dye-types.create');
    }

    public function store(StoreDyeTypeRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        DyeType::create($data);
        return redirect()->route('fabrics.dye-types.index')->with('success', 'Dye Type created successfully.');
    }

    public function show(DyeType $dyeType)
    {
        return view('apps.fabrics.dye-types.show', compact('dyeType'));
    }

    public function edit(DyeType $dyeType)
    {
        return view('apps.fabrics.dye-types.edit', compact('dyeType'));
    }

    public function update(UpdateDyeTypeRequest $request, DyeType $dyeType)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $dyeType->update($data);
        return redirect()->route('fabrics.dye-types.index')->with('success', 'Dye Type updated successfully.');
    }

    public function destroy(DyeType $dyeType)
    {
        $dyeType->delete();
        return redirect()->route('fabrics.dye-types.index')->with('success', 'Dye Type deleted successfully.');
    }
}
