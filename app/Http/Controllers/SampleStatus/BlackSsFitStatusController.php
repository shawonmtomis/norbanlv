<?php

namespace App\Http\Controllers\SampleStatus;

use App\Http\Controllers\Controller;
use App\Models\SampleStatus\BlackSsFitStatus;
use App\Http\Requests\SampleStatus\StoreBlackSsFitStatusRequest;
use App\Http\Requests\SampleStatus\UpdateBlackSsFitStatusRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BlackSsFitStatusController extends Controller
{
    public function index(): View
    {
        $blackSsFitStatuses = BlackSsFitStatus::latest()->get();
        return view('apps.sample-status.black-ss-fit-statuses.index', compact('blackSsFitStatuses'));
    }

    public function create(): View
    {
        return view('apps.sample-status.black-ss-fit-statuses.create');
    }

    public function store(StoreBlackSsFitStatusRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        
        BlackSsFitStatus::create($data);

        return redirect()->route('samplestatus.black-ss-fit-statuses.index')
            ->with('success', 'Black SS/Fit Status created successfully.');
    }

    public function show(BlackSsFitStatus $blackSsFitStatus): View
    {
        return view('apps.sample-status.black-ss-fit-statuses.show', compact('blackSsFitStatus'));
    }

    public function edit(BlackSsFitStatus $blackSsFitStatus): View
    {
        return view('apps.sample-status.black-ss-fit-statuses.edit', compact('blackSsFitStatus'));
    }

    public function update(UpdateBlackSsFitStatusRequest $request, BlackSsFitStatus $blackSsFitStatus): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        
        $blackSsFitStatus->update($data);

        return redirect()->route('samplestatus.black-ss-fit-statuses.index')
            ->with('success', 'Black SS/Fit Status updated successfully.');
    }

    public function destroy(BlackSsFitStatus $blackSsFitStatus): RedirectResponse
    {
        $blackSsFitStatus->delete();

        return redirect()->route('samplestatus.black-ss-fit-statuses.index')
            ->with('success', 'Black SS/Fit Status deleted successfully.');
    }
}
