<?php

namespace App\Http\Controllers\StylingDetails;

use App\Http\Controllers\Controller;
use App\Models\StylingDetails\WovenTrim;
use App\Http\Requests\StylingDetails\StoreWovenTrimRequest;
use App\Http\Requests\StylingDetails\UpdateWovenTrimRequest;

class WovenTrimController extends Controller
{
    public function index()
    {
        $wovenTrims = WovenTrim::orderBy('name')->get();
        return view('apps.styling-details.woven-trims.index', compact('wovenTrims'));
    }

    public function create()
    {
        return view('apps.styling-details.woven-trims.create');
    }

    public function store(StoreWovenTrimRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        WovenTrim::create($data);
        return redirect()->route('stylingdetails.woven-trims.index')->with('success', 'Woven Trim created successfully.');
    }

    public function show(WovenTrim $wovenTrim)
    {
        return view('apps.styling-details.woven-trims.show', compact('wovenTrim'));
    }

    public function edit(WovenTrim $wovenTrim)
    {
        return view('apps.styling-details.woven-trims.edit', compact('wovenTrim'));
    }

    public function update(UpdateWovenTrimRequest $request, WovenTrim $wovenTrim)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $wovenTrim->update($data);
        return redirect()->route('stylingdetails.woven-trims.index')->with('success', 'Woven Trim updated successfully.');
    }

    public function destroy(WovenTrim $wovenTrim)
    {
        $wovenTrim->delete();
        return redirect()->route('stylingdetails.woven-trims.index')->with('success', 'Woven Trim deleted successfully.');
    }
}
