<?php

namespace App\Http\Controllers\Yarns;

use App\Http\Controllers\Controller;
use App\Models\Yarns\YarnCount;
use App\Http\Requests\Yarns\StoreYarnCountRequest;
use App\Http\Requests\Yarns\UpdateYarnCountRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class YarnCountController extends Controller
{
    public function index(): View
    {
        $yarnCounts = YarnCount::latest()->get();
        return view('apps.yarns.yarn-counts.index', compact('yarnCounts'));
    }

    public function create(): View
    {
        return view('apps.yarns.yarn-counts.create');
    }

    public function store(StoreYarnCountRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        
        YarnCount::create($data);

        return redirect()->route('yarns.yarn-counts.index')
            ->with('success', 'Yarn Count created successfully.');
    }

    public function show(YarnCount $yarnCount): View
    {
        return view('apps.yarns.yarn-counts.show', compact('yarnCount'));
    }

    public function edit(YarnCount $yarnCount): View
    {
        return view('apps.yarns.yarn-counts.edit', compact('yarnCount'));
    }

    public function update(UpdateYarnCountRequest $request, YarnCount $yarnCount): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        
        $yarnCount->update($data);

        return redirect()->route('yarns.yarn-counts.index')
            ->with('success', 'Yarn Count updated successfully.');
    }

    public function destroy(YarnCount $yarnCount): RedirectResponse
    {
        $yarnCount->delete();

        return redirect()->route('yarns.yarn-counts.index')
            ->with('success', 'Yarn Count deleted successfully.');
    }
}
