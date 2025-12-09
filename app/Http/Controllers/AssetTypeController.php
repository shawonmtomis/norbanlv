<?php

namespace App\Http\Controllers;

use App\Models\AssetType;
use Illuminate\Http\Request;

/**
 * AssetTypeController
 *
 * Basic CRUD controller for managing asset types. Provides actions to list
 * existing types, add new ones, edit and delete. Validation is kept simple
 * and should be extended to meet your needs.
 */
class AssetTypeController extends Controller
{
    public function index()
    {
        $types = AssetType::orderBy('name')->paginate(15);
        return view('asset_types.index', compact('types'));
    }
    public function create()
    {
        return view('asset_types.create');
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:asset_types,name',
            'description' => 'nullable|string',
            'useful_life_months' => 'nullable|integer|min:0',
            'warranty_months' => 'nullable|integer|min:0',
            'active' => 'boolean'
        ]);
        AssetType::create($validated);
        return redirect()->route('asset-types.index')->with('ok', 'Asset type created');
    }
    public function edit(AssetType $assetType)
    {
        return view('asset_types.edit', ['type' => $assetType]);
    }
    public function update(Request $request, AssetType $assetType)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:asset_types,name,' . $assetType->id,
            'description' => 'nullable|string',
            'useful_life_months' => 'nullable|integer|min:0',
            'warranty_months' => 'nullable|integer|min:0',
            'active' => 'boolean'
        ]);
        $assetType->update($validated);
        return redirect()->route('asset-types.index')->with('ok', 'Asset type updated');
    }
    public function destroy(AssetType $assetType)
    {
        $assetType->delete();
        return redirect()->route('asset-types.index')->with('ok', 'Asset type deleted');
    }
}