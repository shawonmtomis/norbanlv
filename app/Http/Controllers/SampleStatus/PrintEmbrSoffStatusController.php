<?php

namespace App\Http\Controllers\SampleStatus;

use App\Http\Controllers\Controller;
use App\Models\SampleStatus\PrintEmbrSoffStatus;
use App\Http\Requests\SampleStatus\StorePrintEmbrSoffStatusRequest;
use App\Http\Requests\SampleStatus\UpdatePrintEmbrSoffStatusRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PrintEmbrSoffStatusController extends Controller
{
    public function index(): View
    {
        $printEmbrSoffStatuses = PrintEmbrSoffStatus::latest()->get();
        return view('apps.sample-status.print-embr-soff-statuses.index', compact('printEmbrSoffStatuses'));
    }

    public function create(): View
    {
        return view('apps.sample-status.print-embr-soff-statuses.create');
    }

    public function store(StorePrintEmbrSoffStatusRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        
        PrintEmbrSoffStatus::create($data);

        return redirect()->route('samplestatus.print-embr-soff-statuses.index')
            ->with('success', 'Print/Embr. S/Off Status created successfully.');
    }

    public function show(PrintEmbrSoffStatus $printEmbrSoffStatus): View
    {
        return view('apps.sample-status.print-embr-soff-statuses.show', compact('printEmbrSoffStatus'));
    }

    public function edit(PrintEmbrSoffStatus $printEmbrSoffStatus): View
    {
        return view('apps.sample-status.print-embr-soff-statuses.edit', compact('printEmbrSoffStatus'));
    }

    public function update(UpdatePrintEmbrSoffStatusRequest $request, PrintEmbrSoffStatus $printEmbrSoffStatus): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        
        $printEmbrSoffStatus->update($data);

        return redirect()->route('samplestatus.print-embr-soff-statuses.index')
            ->with('success', 'Print/Embr. S/Off Status updated successfully.');
    }

    public function destroy(PrintEmbrSoffStatus $printEmbrSoffStatus): RedirectResponse
    {
        $printEmbrSoffStatus->delete();

        return redirect()->route('samplestatus.print-embr-soff-statuses.index')
            ->with('success', 'Print/Embr. S/Off Status deleted successfully.');
    }
}
