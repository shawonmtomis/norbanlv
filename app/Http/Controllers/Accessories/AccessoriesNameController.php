<?php

namespace App\Http\Controllers\Accessories;

use App\Http\Controllers\Controller;
use App\Models\Accessories\AccessoriesName;
use App\Http\Requests\Accessories\StoreAccessoriesNameRequest;
use App\Http\Requests\Accessories\UpdateAccessoriesNameRequest;
use Illuminate\Http\Request;

class AccessoriesNameController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = AccessoriesName::with('accessoriesItem');
        if (request('search')) {
            $search = request('search');
            $query->where('name', 'like', "%$search%")
                  ->orWhere('description', 'like', "%$search%");
        }
        $accessoriesNames = $query->orderBy('created_at', 'desc')->paginate(10);
        return view('apps.accessories.accessories-name.index', compact('accessoriesNames'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $accessoriesItems = \App\Models\Accessories\AccessoriesItem::orderBy('name')->get();
        return view('apps.accessories.accessories-name.create', compact('accessoriesItems'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAccessoriesNameRequest $request)
    {
        AccessoriesName::create($request->validated());

        return redirect()->route('accessories.accessories-name.index')
            ->with('success', 'Accessories Name created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(AccessoriesName $accessoriesName)
    {
        return view('apps.accessories.accessories-name.show', compact('accessoriesName'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AccessoriesName $accessoriesName)
    {
        $accessoriesItems = \App\Models\Accessories\AccessoriesItem::orderBy('name')->get();
        return view('apps.accessories.accessories-name.edit', compact('accessoriesName', 'accessoriesItems'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAccessoriesNameRequest $request, AccessoriesName $accessoriesName)
    {
        $accessoriesName->update($request->validated());

        return redirect()->route('accessories.accessories-name.index')
            ->with('success', 'Accessories Name updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AccessoriesName $accessoriesName)
    {
        $accessoriesName->delete();

        return redirect()->route('accessories.accessories-name.index')
            ->with('success', 'Accessories Name deleted successfully.');
    }
}