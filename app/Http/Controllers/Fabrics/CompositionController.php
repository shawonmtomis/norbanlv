<?php

namespace App\Http\Controllers\Fabrics;

use App\Http\Controllers\Controller;
use App\Models\Fabrics\Composition;
use App\Http\Requests\Fabrics\StoreCompositionRequest;
use App\Http\Requests\Fabrics\UpdateCompositionRequest;

class CompositionController extends Controller
{
    public function index()
    {
        $compositions = Composition::orderBy('name')->get();
        return view('apps.fabrics.compositions.index', compact('compositions'));
    }

    public function create()
    {
        return view('apps.fabrics.compositions.create');
    }

    public function store(StoreCompositionRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        Composition::create($data);
        return redirect()->route('fabrics.compositions.index')->with('success', 'Composition created successfully.');
    }

    public function show(Composition $composition)
    {
        return view('apps.fabrics.compositions.show', compact('composition'));
    }

    public function edit(Composition $composition)
    {
        return view('apps.fabrics.compositions.edit', compact('composition'));
    }

    public function update(UpdateCompositionRequest $request, Composition $composition)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $composition->update($data);
        return redirect()->route('fabrics.compositions.index')->with('success', 'Composition updated successfully.');
    }

    public function destroy(Composition $composition)
    {
        $composition->delete();
        return redirect()->route('fabrics.compositions.index')->with('success', 'Composition deleted successfully.');
    }
}
