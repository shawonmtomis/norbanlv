<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Buyer;
use App\Http\Requests\StoreBrandRequest;
use App\Http\Requests\UpdateBrandRequest;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $brands = Brand::with('buyer')->latest()->get();
        return view('apps.system.brands.index', compact('brands'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $buyers = Buyer::where('is_active', true)->orderBy('name')->get();
        return view('apps.system.brands.create', compact('buyers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBrandRequest $request)
    {
        Brand::create($request->validated());
        return redirect()->route('system.brands.index')->with('success', 'Brand created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Brand $brand)
    {
        $brand->load('buyer');
        return view('apps.system.brands.show', compact('brand'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Brand $brand)
    {
        $buyers = Buyer::where('is_active', true)->orderBy('name')->get();
        return view('apps.system.brands.edit', compact('brand', 'buyers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBrandRequest $request, Brand $brand)
    {
        $brand->update($request->validated());
        return redirect()->route('system.brands.index')->with('success', 'Brand updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Brand $brand)
    {
        $brand->delete();
        return redirect()->route('system.brands.index')->with('success', 'Brand deleted successfully.');
    }

    /**
     * Get brands by buyer (API endpoint for cascading dropdown).
     */
    public function getByBuyer($buyerId)
    {
        $brands = Brand::where('buyer_id', $buyerId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);
        
        return response()->json($brands);
    }
}
