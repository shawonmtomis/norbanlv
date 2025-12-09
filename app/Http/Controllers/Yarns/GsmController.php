<?php

namespace App\Http\Controllers\Yarns;

use App\Http\Controllers\Controller;
use App\Models\Yarns\Gsm;
use App\Http\Requests\Yarns\StoreGsmRequest;
use App\Http\Requests\Yarns\UpdateGsmRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GsmController extends Controller
{
    public function index(): View
    {
        $gsms = Gsm::latest()->get();
        return view('apps.yarns.gsms.index', compact('gsms'));
    }

    public function create(): View
    {
        return view('apps.yarns.gsms.create');
    }

    public function store(StoreGsmRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        
        Gsm::create($data);

        return redirect()->route('yarns.gsms.index')
            ->with('success', 'Gsm created successfully.');
    }

    public function show(Gsm $gsm): View
    {
        return view('apps.yarns.gsms.show', compact('gsm'));
    }

    public function edit(Gsm $gsm): View
    {
        return view('apps.yarns.gsms.edit', compact('gsm'));
    }

    public function update(UpdateGsmRequest $request, Gsm $gsm): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        
        $gsm->update($data);

        return redirect()->route('yarns.gsms.index')
            ->with('success', 'Gsm updated successfully.');
    }

    public function destroy(Gsm $gsm): RedirectResponse
    {
        $gsm->delete();

        return redirect()->route('yarns.gsms.index')
            ->with('success', 'Gsm deleted successfully.');
    }
}
