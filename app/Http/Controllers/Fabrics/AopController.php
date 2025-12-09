<?php

namespace App\Http\Controllers\Fabrics;

use App\Http\Controllers\Controller;
use App\Models\Fabrics\Aop;
use App\Http\Requests\Fabrics\StoreAopRequest;
use App\Http\Requests\Fabrics\UpdateAopRequest;

class AopController extends Controller
{
    public function index()
    {
        $aops = Aop::orderBy('name')->get();
        return view('apps.fabrics.aops.index', compact('aops'));
    }

    public function create()
    {
        return view('apps.fabrics.aops.create');
    }

    public function store(StoreAopRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        Aop::create($data);
        return redirect()->route('fabrics.aops.index')->with('success', 'AOP created successfully.');
    }

    public function show(Aop $aop)
    {
        return view('apps.fabrics.aops.show', compact('aop'));
    }

    public function edit(Aop $aop)
    {
        return view('apps.fabrics.aops.edit', compact('aop'));
    }

    public function update(UpdateAopRequest $request, Aop $aop)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $aop->update($data);
        return redirect()->route('fabrics.aops.index')->with('success', 'AOP updated successfully.');
    }

    public function destroy(Aop $aop)
    {
        $aop->delete();
        return redirect()->route('fabrics.aops.index')->with('success', 'AOP deleted successfully.');
    }
}
