<?php

namespace App\Http\Controllers\StylingDetails;

use App\Http\Controllers\Controller;
use App\Models\StylingDetails\Embellishment;
use App\Http\Requests\StylingDetails\StoreEmbellishmentRequest;
use App\Http\Requests\StylingDetails\UpdateEmbellishmentRequest;

class EmbellishmentController extends Controller
{
    public function index()
    {
        $embellishments = Embellishment::orderBy('name')->get();
        return view('apps.styling-details.embellishments.index', compact('embellishments'));
    }

    public function create()
    {
        return view('apps.styling-details.embellishments.create');
    }

    public function store(StoreEmbellishmentRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        Embellishment::create($data);
        return redirect()->route('stylingdetails.embellishments.index')->with('success', 'Embellishment created successfully.');
    }

    public function show(Embellishment $embellishment)
    {
        return view('apps.styling-details.embellishments.show', compact('embellishment'));
    }

    public function edit(Embellishment $embellishment)
    {
        return view('apps.styling-details.embellishments.edit', compact('embellishment'));
    }

    public function update(UpdateEmbellishmentRequest $request, Embellishment $embellishment)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $embellishment->update($data);
        return redirect()->route('stylingdetails.embellishments.index')->with('success', 'Embellishment updated successfully.');
    }

    public function destroy(Embellishment $embellishment)
    {
        $embellishment->delete();
        return redirect()->route('stylingdetails.embellishments.index')->with('success', 'Embellishment deleted successfully.');
    }
}
