<?php

namespace App\Http\Controllers\System;

use App\Http\Controllers\Controller;
use App\Models\System\Factory;
use Illuminate\Http\Request;
use App\Http\Requests\StoreFactoryRequest;
use App\Http\Requests\UpdateFactoryRequest;

class FactoryController extends Controller
{
    public function index()
    {
        $factories = Factory::withCount('locations')->paginate(15);
        return view('system.factories.index', compact('factories'));
    }

    public function create()
    {
        return view('system.factories.create');
    }

    public function store(StoreFactoryRequest $request)
    {
        Factory::create($request->validated());
        return redirect()->route('system.factories.index')->with('success', 'Factory created successfully');
    }

    public function show(Factory $factory)
    {
        $factory->load('locations.departments');
        return view('system.factories.show', compact('factory'));
    }

    public function edit(Factory $factory)
    {
        $factory->load('locations');
        return view('system.factories.edit', compact('factory'));
    }

    public function update(UpdateFactoryRequest $request, Factory $factory)
    {
        $factory->update($request->validated());
        return redirect()->route('system.factories.index')->with('success', 'Factory updated successfully');
    }

    public function destroy(Factory $factory)
    {
        $factory->delete();
        return redirect()->route('system.factories.index')->with('success', 'Factory deleted successfully');
    }
}
