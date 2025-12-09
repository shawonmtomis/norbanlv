<?php

namespace App\Http\Controllers\Productions;

use App\Http\Controllers\Controller;
use App\Models\Productions\ProductionFileStatus;
use App\Http\Requests\Productions\StoreProductionFileStatusRequest;
use App\Http\Requests\Productions\UpdateProductionFileStatusRequest;
use Illuminate\Http\Request;

class ProductionFileStatusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $productionFileStatuses = ProductionFileStatus::all();
        return view('apps.productions.production-file-statuses.index', compact('productionFileStatuses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('apps.productions.production-file-statuses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductionFileStatusRequest $request)
    {
        ProductionFileStatus::create([
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('productions.production-file-statuses.index')
            ->with('success', 'Production File Status created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ProductionFileStatus $productionFileStatus)
    {
        return view('apps.productions.production-file-statuses.show', compact('productionFileStatus'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductionFileStatus $productionFileStatus)
    {
        return view('apps.productions.production-file-statuses.edit', compact('productionFileStatus'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductionFileStatusRequest $request, ProductionFileStatus $productionFileStatus)
    {
        $productionFileStatus->update([
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('productions.production-file-statuses.index')
            ->with('success', 'Production File Status updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProductionFileStatus $productionFileStatus)
    {
        $productionFileStatus->delete();

        return redirect()->route('productions.production-file-statuses.index')
            ->with('success', 'Production File Status deleted successfully.');
    }
}
