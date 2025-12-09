<?php

namespace App\Http\Controllers\Yarns;

use App\Http\Controllers\Controller;
use App\Models\Yarns\YarnMillName;
use App\Http\Requests\Yarns\StoreYarnMillNameRequest;
use App\Http\Requests\Yarns\UpdateYarnMillNameRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class YarnMillNameController extends Controller
{
    public function index(): View
    {
        $yarnMillNames = YarnMillName::latest()->get();
        return view('apps.yarns.yarn-mill-names.index', compact('yarnMillNames'));
    }

    public function create(): View
    {
        return view('apps.yarns.yarn-mill-names.create');
    }

    public function store(StoreYarnMillNameRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        
        YarnMillName::create($data);

        return redirect()->route('yarns.yarn-mill-names.index')
            ->with('success', 'Yarn Mill Name created successfully.');
    }

    public function show(YarnMillName $yarnMillName): View
    {
        return view('apps.yarns.yarn-mill-names.show', compact('yarnMillName'));
    }

    public function edit(YarnMillName $yarnMillName): View
    {
        return view('apps.yarns.yarn-mill-names.edit', compact('yarnMillName'));
    }

    public function update(UpdateYarnMillNameRequest $request, YarnMillName $yarnMillName): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        
        $yarnMillName->update($data);

        return redirect()->route('yarns.yarn-mill-names.index')
            ->with('success', 'Yarn Mill Name updated successfully.');
    }

    public function destroy(YarnMillName $yarnMillName): RedirectResponse
    {
        $yarnMillName->delete();

        return redirect()->route('yarns.yarn-mill-names.index')
            ->with('success', 'Yarn Mill Name deleted successfully.');
    }
}
