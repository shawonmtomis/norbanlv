<?php

namespace App\Http\Controllers\StylingDetails;

use App\Http\Controllers\Controller;
use App\Http\Requests\StylingDetails\StorePartRequest;
use App\Http\Requests\StylingDetails\UpdatePartRequest;
use App\Models\StylingDetails\Part;
use Illuminate\Http\Request;

class PartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $parts = Part::latest()->get();
        return view('apps.styling-details.parts.index', compact('parts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('apps.styling-details.parts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePartRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->has('is_active');
        
        Part::create($data);

        return redirect()->route('stylingdetails.parts.index')
            ->with('success', 'Part created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Part $part)
    {
        return view('apps.styling-details.parts.show', compact('part'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Part $part)
    {
        return view('apps.styling-details.parts.edit', compact('part'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePartRequest $request, Part $part)
    {
        $data = $request->validated();
        $data['is_active'] = $request->has('is_active');
        
        $part->update($data);

        return redirect()->route('stylingdetails.parts.index')
            ->with('success', 'Part updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Part $part)
    {
        $part->delete();

        return redirect()->route('stylingdetails.parts.index')
            ->with('success', 'Part deleted successfully.');
    }
}
