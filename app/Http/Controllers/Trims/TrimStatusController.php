<?php

namespace App\Http\Controllers\Trims;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trims\StoreTrimStatusRequest;
use App\Http\Requests\Trims\UpdateTrimStatusRequest;
use App\Models\Trims\TrimStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TrimStatusController extends Controller
{
    public function index(): View
    {
        $trimStatuses = TrimStatus::latest()->get();
        return view('apps.trims.trim-statuses.index', compact('trimStatuses'));
    }

    public function create(): View
    {
        return view('apps.trims.trim-statuses.create');
    }

    public function store(StoreTrimStatusRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        TrimStatus::create($data);
        return redirect()->route('trims.trim-statuses.index')->with('success', 'Trim Status created successfully');
    }

    public function show(TrimStatus $trim_status): View
    {
        return view('apps.trims.trim-statuses.show', ['trimStatus' => $trim_status]);
    }

    public function edit(TrimStatus $trim_status): View
    {
        return view('apps.trims.trim-statuses.edit', ['trimStatus' => $trim_status]);
    }

    public function update(UpdateTrimStatusRequest $request, TrimStatus $trim_status): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $trim_status->update($data);
        return redirect()->route('trims.trim-statuses.index')->with('success', 'Trim Status updated successfully');
    }

    public function destroy(TrimStatus $trim_status): RedirectResponse
    {
        $trim_status->delete();
        return redirect()->route('trims.trim-statuses.index')->with('success', 'Trim Status deleted successfully');
    }
}
