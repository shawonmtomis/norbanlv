<?php

namespace App\Http\Controllers\SampleStatus;

use App\Http\Controllers\Controller;
use App\Models\SampleStatus\FirstProtoStatus;
use App\Http\Requests\SampleStatus\StoreFirstProtoStatusRequest;
use App\Http\Requests\SampleStatus\UpdateFirstProtoStatusRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FirstProtoStatusController extends Controller
{
    public function index(): View
    {
        $firstProtoStatuses = FirstProtoStatus::latest()->get();
        return view('apps.sample-status.first-proto-statuses.index', compact('firstProtoStatuses'));
    }

    public function create(): View
    {
        return view('apps.sample-status.first-proto-statuses.create');
    }

    public function store(StoreFirstProtoStatusRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        
        FirstProtoStatus::create($data);

        return redirect()->route('samplestatus.first-proto-statuses.index')
            ->with('success', 'First/Proto Status created successfully.');
    }

    public function show(FirstProtoStatus $firstProtoStatus): View
    {
        return view('apps.sample-status.first-proto-statuses.show', compact('firstProtoStatus'));
    }

    public function edit(FirstProtoStatus $firstProtoStatus): View
    {
        return view('apps.sample-status.first-proto-statuses.edit', compact('firstProtoStatus'));
    }

    public function update(UpdateFirstProtoStatusRequest $request, FirstProtoStatus $firstProtoStatus): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        
        $firstProtoStatus->update($data);

        return redirect()->route('samplestatus.first-proto-statuses.index')
            ->with('success', 'First/Proto Status updated successfully.');
    }

    public function destroy(FirstProtoStatus $firstProtoStatus): RedirectResponse
    {
        $firstProtoStatus->delete();

        return redirect()->route('samplestatus.first-proto-statuses.index')
            ->with('success', 'First/Proto Status deleted successfully.');
    }
}
