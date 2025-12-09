<?php

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use App\Models\System\Factory;
use App\Models\System\Location;
use Illuminate\Http\Request;
use App\Http\Requests\StoreLocationRequest;
use App\Http\Requests\UpdateLocationRequest;

class LocationController extends Controller
{
    public function index()
    {
        $locations = Location::with('factory')->paginate(15);
        return view('system.locations.index', compact('locations'));
    }

    public function getByFactory(Factory $factory)
    {
        return response()->json($factory->locations()->where('is_active', true)->get(['id', 'name']));
    }

    public function create()
    {
        $factories = Factory::where('is_active', true)->get();
        return view('system.locations.create', compact('factories'));
    }

    public function store(StoreLocationRequest $request)
    {
        Location::create($request->validated());
        return redirect()->route('system.locations.index')->with('success', 'Location created successfully');
    }

    public function show(Location $location)
    {
        $location->load(['factory', 'departments']);
        return view('system.locations.show', compact('location'));
    }

    public function edit(Location $location)
    {
        $factories = Factory::where('is_active', true)->get();
        return view('system.locations.edit', compact('location', 'factories'));
    }

    public function update(UpdateLocationRequest $request, Location $location)
    {
        $location->update($request->validated());
        return redirect()->route('system.locations.index')->with('success', 'Location updated successfully');
    }

    public function destroy(Location $location)
    {
        $location->delete();
        return redirect()->route('system.locations.index')->with('success','Location deleted successfully');
    }
}
