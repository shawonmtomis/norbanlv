<?php

namespace App\Http\Controllers;

use App\Models\Dept;
use App\Models\Buyer;
use App\Models\Brand;
use App\Http\Requests\StoreDeptRequest;
use App\Http\Requests\UpdateDeptRequest;
use Illuminate\Http\Request;

class DeptController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $depts = Dept::with(['buyer', 'brand'])->latest()->get();
        return view('apps.system.depts.index', compact('depts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $buyers = Buyer::where('is_active', true)->orderBy('name')->get();
        return view('apps.system.depts.create', compact('buyers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDeptRequest $request)
    {
        Dept::create($request->validated());
        return redirect()->route('system.depts.index')->with('success', 'Department created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Dept $dept)
    {
        $dept->load(['buyer', 'brand']);
        return view('apps.system.depts.show', compact('dept'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dept $dept)
    {
        $buyers = Buyer::where('is_active', true)->orderBy('name')->get();
        $brands = Brand::where('buyer_id', $dept->buyer_id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
        
        return view('apps.system.depts.edit', compact('dept', 'buyers', 'brands'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDeptRequest $request, Dept $dept)
    {
        $dept->update($request->validated());
        return redirect()->route('system.depts.index')->with('success', 'Department updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dept $dept)
    {
        $dept->delete();
        return redirect()->route('system.depts.index')->with('success', 'Department deleted successfully.');
    }

    /**
     * Get depts by brand (API endpoint for cascading dropdown).
     */
    public function getByBrand($brandId)
    {
        $depts = Dept::where('brand_id', $brandId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);
        
        return response()->json($depts);
    }
}
