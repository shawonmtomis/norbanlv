<?php

namespace App\Http\Controllers\SampleStatus;

use App\Http\Controllers\Controller;
use App\Models\SampleStatus\FfpStatus;
use App\Http\Requests\SampleStatus\StoreFfpStatusRequest;
use App\Http\Requests\SampleStatus\UpdateFfpStatusRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FfpStatusController extends Controller
{
    public function index(): View
    {
        $ffpStatuses = FfpStatus::latest()->get();
        return view('apps.sample-status.ffp-statuses.index', compact('ffpStatuses'));
    }

    public function create(): View
    {
        return view('apps.sample-status.ffp-statuses.create');
    }

    public function store(StoreFfpStatusRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        
        FfpStatus::create($data);

        return redirect()->route('samplestatus.ffp-statuses.index')
            ->with('success', 'FFP Status created successfully.');
    }

    public function show(FfpStatus $ffpStatus): View
    {
        return view('apps.sample-status.ffp-statuses.show', compact('ffpStatus'));
    }

    public function edit(FfpStatus $ffpStatus): View
    {
        return view('apps.sample-status.ffp-statuses.edit', compact('ffpStatus'));
    }

    public function update(UpdateFfpStatusRequest $request, FfpStatus $ffpStatus): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        
        $ffpStatus->update($data);

        return redirect()->route('samplestatus.ffp-statuses.index')
            ->with('success', 'FFP Status updated successfully.');
    }

    public function destroy(FfpStatus $ffpStatus): RedirectResponse
    {
        $ffpStatus->delete();

        return redirect()->route('samplestatus.ffp-statuses.index')
            ->with('success', 'FFP Status deleted successfully.');
    }
}
