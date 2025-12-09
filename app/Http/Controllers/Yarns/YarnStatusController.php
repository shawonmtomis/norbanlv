<?php

namespace App\Http\Controllers\Yarns;

use App\Http\Controllers\Controller;
use App\Models\Yarns\YarnStatus;
use App\Http\Requests\Yarns\StoreYarnStatusRequest;
use App\Http\Requests\Yarns\UpdateYarnStatusRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class YarnStatusController extends Controller
{
    public function index(): View
    {
        $yarnStatuses = YarnStatus::latest()->get();
        return view('apps.yarns.yarn-statuses.index', compact('yarnStatuses'));
    }

    public function create(): View
    {
        return view('apps.yarns.yarn-statuses.create');
    }

    public function store(StoreYarnStatusRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        
        YarnStatus::create($data);

        return redirect()->route('yarns.yarn-statuses.index')
            ->with('success', 'Yarn Status created successfully.');
    }

    public function show(YarnStatus $yarnStatus): View
    {
        return view('apps.yarns.yarn-statuses.show', compact('yarnStatus'));
    }

    public function edit(YarnStatus $yarnStatus): View
    {
        return view('apps.yarns.yarn-statuses.edit', compact('yarnStatus'));
    }

    public function update(UpdateYarnStatusRequest $request, YarnStatus $yarnStatus): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        
        $yarnStatus->update($data);

        return redirect()->route('yarns.yarn-statuses.index')
            ->with('success', 'Yarn Status updated successfully.');
    }

    public function destroy(YarnStatus $yarnStatus): RedirectResponse
    {
        $yarnStatus->delete();

        return redirect()->route('yarns.yarn-statuses.index')
            ->with('success', 'Yarn Status deleted successfully.');
    }
}
