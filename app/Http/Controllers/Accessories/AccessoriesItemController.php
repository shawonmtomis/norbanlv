<?php

namespace App\Http\Controllers\Accessories;

use App\Http\Controllers\Controller;
use App\Models\Accessories\AccessoriesItem;
use App\Http\Requests\Accessories\StoreAccessoriesItemRequest;
use App\Http\Requests\Accessories\UpdateAccessoriesItemRequest;

class AccessoriesItemController extends Controller
{
    public function index()
    {
        $query = AccessoriesItem::query();
        if (request('search')) {
            $search = request('search');
            $query->where('name', 'like', "%$search%")
                  ->orWhere('description', 'like', "%$search%");
        }
        $accessoriesItems = $query->orderBy('name')->paginate(10);
        return view('apps.accessories.accessories-item.index', compact('accessoriesItems'));
    }

    public function create()
    {
        return view('apps.accessories.accessories-item.create');
    }

    public function store(StoreAccessoriesItemRequest $request)
    {
        AccessoriesItem::create($request->validated());
        return redirect()->route('accessories.accessories-item.index')->with('success', 'Accessories Item created successfully.');
    }

    public function show(AccessoriesItem $accessoriesItem)
    {
        return view('apps.accessories.accessories-item.show', compact('accessoriesItem'));
    }

    public function edit(AccessoriesItem $accessoriesItem)
    {
        return view('apps.accessories.accessories-item.edit', compact('accessoriesItem'));
    }

    public function update(UpdateAccessoriesItemRequest $request, AccessoriesItem $accessoriesItem)
    {
        $accessoriesItem->update($request->validated());
        return redirect()->route('accessories.accessories-item.index')->with('success', 'Accessories Item updated successfully.');
    }

    public function destroy(AccessoriesItem $accessoriesItem)
    {
        $accessoriesItem->delete();
        return redirect()->route('accessories.accessories-item.index')->with('success', 'Accessories Item deleted successfully.');
    }
}