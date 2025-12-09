<?php

namespace App\Http\Controllers\Accessories;

use App\Http\Controllers\Controller;
use App\Models\Accessories\AccessoriesUnit;
use App\Http\Requests\Accessories\StoreAccessoriesUnitRequest;
use App\Http\Requests\Accessories\UpdateAccessoriesUnitRequest;
use Illuminate\Http\Request;

class AccessoriesUnitController extends Controller
{
    public function index()
    {
        $query = AccessoriesUnit::query();
        if (request('search')) {
            $search = request('search');
            $query->where('name', 'like', "%$search%")
                  ->orWhere('description', 'like', "%$search%");
        }
        $accessoriesUnits = $query->orderBy('name')->paginate(10);
        return view('apps.accessories.accessories-unit.index', compact('accessoriesUnits'));
    }

    public function create()
    {
        return view('apps.accessories.accessories-unit.create');
    }

    public function store(StoreAccessoriesUnitRequest $request)
    {
        AccessoriesUnit::create($request->validated());
        return redirect()->route('accessories.accessories-unit.index')->with('success', 'Accessories Unit created successfully.');
    }

    public function show(AccessoriesUnit $accessoriesUnit)
    {
        return view('apps.accessories.accessories-unit.show', compact('accessoriesUnit'));
    }

    public function edit(AccessoriesUnit $accessoriesUnit)
    {
        return view('apps.accessories.accessories-unit.edit', compact('accessoriesUnit'));
    }

    public function update(UpdateAccessoriesUnitRequest $request, AccessoriesUnit $accessoriesUnit)
    {
        $accessoriesUnit->update($request->validated());
        return redirect()->route('accessories.accessories-unit.index')->with('success', 'Accessories Unit updated successfully.');
    }

    public function destroy(AccessoriesUnit $accessoriesUnit)
    {
        $accessoriesUnit->delete();
        return redirect()->route('accessories.accessories-unit.index')->with('success', 'Accessories Unit deleted successfully.');
    }
}