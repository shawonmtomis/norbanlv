<?php

namespace App\Http\Controllers\SampleStatus;

use App\Http\Controllers\Controller;
use App\Models\SampleStatus\BaseHangerStatus;
use App\Http\Requests\SampleStatus\StoreBaseHangerStatusRequest;
use App\Http\Requests\SampleStatus\UpdateBaseHangerStatusRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BaseHangerStatusController extends Controller
{
    public function index(): View
    {
        $baseHangerStatuses = BaseHangerStatus::latest()->get();
        return view('apps.sample-status.base-hanger-statuses.index', compact('baseHangerStatuses'));
    }

    public function create(): View
    {
        return view('apps.sample-status.base-hanger-statuses.create');
    }

    public function store(StoreBaseHangerStatusRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        
        BaseHangerStatus::create($data);

        return redirect()->route('samplestatus.base-hanger-statuses.index')
            ->with('success', 'Base Hanger Status created successfully.');
    }

    public function show(BaseHangerStatus $baseHangerStatus): View
    {
        return view('apps.sample-status.base-hanger-statuses.show', compact('baseHangerStatus'));
    }

    public function edit(BaseHangerStatus $baseHangerStatus): View
    {
        return view('apps.sample-status.base-hanger-statuses.edit', compact('baseHangerStatus'));
    }

    public function update(UpdateBaseHangerStatusRequest $request, BaseHangerStatus $baseHangerStatus): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        
        $baseHangerStatus->update($data);

        return redirect()->route('samplestatus.base-hanger-statuses.index')
            ->with('success', 'Base Hanger Status updated successfully.');
    }

    public function destroy(BaseHangerStatus $baseHangerStatus): RedirectResponse
    {
        $baseHangerStatus->delete();

        return redirect()->route('samplestatus.base-hanger-statuses.index')
            ->with('success', 'Base Hanger Status deleted successfully.');
    }
}
