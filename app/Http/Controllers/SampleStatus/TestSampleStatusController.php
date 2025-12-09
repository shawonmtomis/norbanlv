<?php

namespace App\Http\Controllers\SampleStatus;

use App\Http\Controllers\Controller;
use App\Models\SampleStatus\TestSampleStatus;
use App\Http\Requests\SampleStatus\StoreTestSampleStatusRequest;
use App\Http\Requests\SampleStatus\UpdateTestSampleStatusRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TestSampleStatusController extends Controller
{
    public function index(): View
    {
        $testSampleStatuses = TestSampleStatus::latest()->get();
        return view('apps.sample-status.test-sample-statuses.index', compact('testSampleStatuses'));
    }

    public function create(): View
    {
        return view('apps.sample-status.test-sample-statuses.create');
    }

    public function store(StoreTestSampleStatusRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        
        TestSampleStatus::create($data);

        return redirect()->route('samplestatus.test-sample-statuses.index')
            ->with('success', 'Test Sample Status created successfully.');
    }

    public function show(TestSampleStatus $testSampleStatus): View
    {
        return view('apps.sample-status.test-sample-statuses.show', compact('testSampleStatus'));
    }

    public function edit(TestSampleStatus $testSampleStatus): View
    {
        return view('apps.sample-status.test-sample-statuses.edit', compact('testSampleStatus'));
    }

    public function update(UpdateTestSampleStatusRequest $request, TestSampleStatus $testSampleStatus): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        
        $testSampleStatus->update($data);

        return redirect()->route('samplestatus.test-sample-statuses.index')
            ->with('success', 'Test Sample Status updated successfully.');
    }

    public function destroy(TestSampleStatus $testSampleStatus): RedirectResponse
    {
        $testSampleStatus->delete();

        return redirect()->route('samplestatus.test-sample-statuses.index')
            ->with('success', 'Test Sample Status deleted successfully.');
    }
}
