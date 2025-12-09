<?php

namespace App\Http\Controllers\Yarns;

use App\Http\Controllers\Controller;
use App\Models\Yarns\YarnType;
use App\Http\Requests\Yarns\StoreYarnTypeRequest;
use App\Http\Requests\Yarns\UpdateYarnTypeRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class YarnTypeController extends Controller
{
    public function index(): View
    {
        $yarnTypes = YarnType::latest()->get();
        return view('apps.yarns.yarn-types.index', compact('yarnTypes'));
    }

    public function create(): View
    {
        return view('apps.yarns.yarn-types.create');
    }

    public function store(StoreYarnTypeRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        
        YarnType::create($data);

        return redirect()->route('yarns.yarn-types.index')
            ->with('success', 'Yarn Type created successfully.');
    }

    public function show(YarnType $yarnType): View
    {
        return view('apps.yarns.yarn-types.show', compact('yarnType'));
    }

    public function edit(YarnType $yarnType): View
    {
        return view('apps.yarns.yarn-types.edit', compact('yarnType'));
    }

    public function update(UpdateYarnTypeRequest $request, YarnType $yarnType): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        
        $yarnType->update($data);

        return redirect()->route('yarns.yarn-types.index')
            ->with('success', 'Yarn Type updated successfully.');
    }

    public function destroy(YarnType $yarnType): RedirectResponse
    {
        $yarnType->delete();

        return redirect()->route('yarns.yarn-types.index')
            ->with('success', 'Yarn Type deleted successfully.');
    }
}
