<?php

namespace App\Http\Controllers\SampleStatus;

use App\Http\Controllers\Controller;
use App\Models\SampleStatus\GssPpStatus;
use App\Http\Requests\SampleStatus\StoreGssPpStatusRequest;
use App\Http\Requests\SampleStatus\UpdateGssPpStatusRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GssPpStatusController extends Controller
{
    public function index(): View
    {
        $gssPpStatuses = GssPpStatus::latest()->get();
        return view('apps.sample-status.gss-pp-statuses.index', compact('gssPpStatuses'));
    }

    public function create(): View
    {
        return view('apps.sample-status.gss-pp-statuses.create');
    }

    public function store(StoreGssPpStatusRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        
        GssPpStatus::create($data);

        return redirect()->route('samplestatus.gss-pp-statuses.index')
            ->with('success', 'GSS/PP Status created successfully.');
    }

    public function show(GssPpStatus $gssPpStatus): View
    {
        return view('apps.sample-status.gss-pp-statuses.show', compact('gssPpStatus'));
    }

    public function edit(GssPpStatus $gssPpStatus): View
    {
        return view('apps.sample-status.gss-pp-statuses.edit', compact('gssPpStatus'));
    }

    public function update(UpdateGssPpStatusRequest $request, GssPpStatus $gssPpStatus): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        
        $gssPpStatus->update($data);

        return redirect()->route('samplestatus.gss-pp-statuses.index')
            ->with('success', 'GSS/PP Status updated successfully.');
    }

    public function destroy(GssPpStatus $gssPpStatus): RedirectResponse
    {
        $gssPpStatus->delete();

        return redirect()->route('samplestatus.gss-pp-statuses.index')
            ->with('success', 'GSS/PP Status deleted successfully.');
    }
}
