<?php

namespace App\Http\Controllers\StylingDetails;

use App\Http\Controllers\Controller;
use App\Models\StylingDetails\Zipper;
use App\Http\Requests\StylingDetails\StoreZipperRequest;
use App\Http\Requests\StylingDetails\UpdateZipperRequest;

class ZipperController extends Controller
{
    public function index()
    {
        $zippers = Zipper::orderBy('name')->get();
        return view('apps.styling-details.zippers.index', compact('zippers'));
    }

    public function create()
    {
        return view('apps.styling-details.zippers.create');
    }

    public function store(StoreZipperRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        Zipper::create($data);
        return redirect()->route('stylingdetails.zippers.index')->with('success', 'Zipper created successfully.');
    }

    public function show(Zipper $zipper)
    {
        return view('apps.styling-details.zippers.show', compact('zipper'));
    }

    public function edit(Zipper $zipper)
    {
        return view('apps.styling-details.zippers.edit', compact('zipper'));
    }

    public function update(UpdateZipperRequest $request, Zipper $zipper)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $zipper->update($data);
        return redirect()->route('stylingdetails.zippers.index')->with('success', 'Zipper updated successfully.');
    }

    public function destroy(Zipper $zipper)
    {
        $zipper->delete();
        return redirect()->route('stylingdetails.zippers.index')->with('success', 'Zipper deleted successfully.');
    }
}
