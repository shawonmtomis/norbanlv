<?php

namespace App\Http\Controllers\Fabrics;

use App\Http\Controllers\Controller;
use App\Models\Fabrics\WashInfoAtGarmenting;
use App\Http\Requests\Fabrics\StoreWashInfoAtGarmentingRequest;
use App\Http\Requests\Fabrics\UpdateWashInfoAtGarmentingRequest;

class WashInfoAtGarmentingController extends Controller
{
    public function index()
    {
        $washInfoAtGarmentings = WashInfoAtGarmenting::orderBy('name')->get();
        return view('apps.fabrics.wash-info-at-garmentings.index', compact('washInfoAtGarmentings'));
    }

    public function create()
    {
        return view('apps.fabrics.wash-info-at-garmentings.create');
    }

    public function store(StoreWashInfoAtGarmentingRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        WashInfoAtGarmenting::create($data);
        return redirect()->route('fabrics.wash-info-at-garmentings.index')->with('success', 'Wash Info At Garmenting created successfully.');
    }

    public function show(WashInfoAtGarmenting $washInfoAtGarmenting)
    {
        return view('apps.fabrics.wash-info-at-garmentings.show', compact('washInfoAtGarmenting'));
    }

    public function edit(WashInfoAtGarmenting $washInfoAtGarmenting)
    {
        return view('apps.fabrics.wash-info-at-garmentings.edit', compact('washInfoAtGarmenting'));
    }

    public function update(UpdateWashInfoAtGarmentingRequest $request, WashInfoAtGarmenting $washInfoAtGarmenting)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $washInfoAtGarmenting->update($data);
        return redirect()->route('fabrics.wash-info-at-garmentings.index')->with('success', 'Wash Info At Garmenting updated successfully.');
    }

    public function destroy(WashInfoAtGarmenting $washInfoAtGarmenting)
    {
        $washInfoAtGarmenting->delete();
        return redirect()->route('fabrics.wash-info-at-garmentings.index')->with('success', 'Wash Info At Garmenting deleted successfully.');
    }
}
