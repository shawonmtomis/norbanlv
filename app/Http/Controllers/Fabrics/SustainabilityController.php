<?php

namespace App\Http\Controllers\Fabrics;

use App\Http\Controllers\Controller;
use App\Models\Fabrics\Sustainability;
use App\Http\Requests\Fabrics\StoreSustainabilityRequest;
use App\Http\Requests\Fabrics\UpdateSustainabilityRequest;

class SustainabilityController extends Controller
{
    public function index()
    {
        $sustainabilities = Sustainability::orderBy('name')->get();
        return view('apps.fabrics.sustainabilities.index', compact('sustainabilities'));
    }

    public function create()
    {
        return view('apps.fabrics.sustainabilities.create');
    }

    public function store(StoreSustainabilityRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        Sustainability::create($data);
        return redirect()->route('fabrics.sustainabilities.index')->with('success', 'Sustainability created successfully.');
    }

    public function show(Sustainability $sustainability)
    {
        return view('apps.fabrics.sustainabilities.show', compact('sustainability'));
    }

    public function edit(Sustainability $sustainability)
    {
        return view('apps.fabrics.sustainabilities.edit', compact('sustainability'));
    }

    public function update(UpdateSustainabilityRequest $request, Sustainability $sustainability)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $sustainability->update($data);
        return redirect()->route('fabrics.sustainabilities.index')->with('success', 'Sustainability updated successfully.');
    }

    public function destroy(Sustainability $sustainability)
    {
        $sustainability->delete();
        return redirect()->route('fabrics.sustainabilities.index')->with('success', 'Sustainability deleted successfully.');
    }
}
