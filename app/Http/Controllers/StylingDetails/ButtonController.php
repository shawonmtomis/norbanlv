<?php

namespace App\Http\Controllers\StylingDetails;

use App\Http\Controllers\Controller;
use App\Models\StylingDetails\Button;
use App\Http\Requests\StylingDetails\StoreButtonRequest;
use App\Http\Requests\StylingDetails\UpdateButtonRequest;

class ButtonController extends Controller
{
    public function index()
    {
        $buttons = Button::orderBy('name')->get();
        return view('apps.styling-details.buttons.index', compact('buttons'));
    }

    public function create()
    {
        return view('apps.styling-details.buttons.create');
    }

    public function store(StoreButtonRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        Button::create($data);
        return redirect()->route('stylingdetails.buttons.index')->with('success', 'Button created successfully.');
    }

    public function show(Button $button)
    {
        return view('apps.styling-details.buttons.show', compact('button'));
    }

    public function edit(Button $button)
    {
        return view('apps.styling-details.buttons.edit', compact('button'));
    }

    public function update(UpdateButtonRequest $request, Button $button)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $button->update($data);
        return redirect()->route('stylingdetails.buttons.index')->with('success', 'Button updated successfully.');
    }

    public function destroy(Button $button)
    {
        $button->delete();
        return redirect()->route('stylingdetails.buttons.index')->with('success', 'Button deleted successfully.');
    }
}
