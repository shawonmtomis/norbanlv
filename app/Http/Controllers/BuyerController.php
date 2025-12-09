<?php

namespace App\Http\Controllers;

use App\Models\Buyer;
use App\Http\Requests\StoreBuyerRequest;
use App\Http\Requests\UpdateBuyerRequest;
use Illuminate\Http\Request;

class BuyerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $buyers = Buyer::latest()->get();
        return view('apps.system.buyers.index', compact('buyers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('apps.system.buyers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBuyerRequest $request)
    {
        Buyer::create($request->validated());
        return redirect()->route('system.buyers.index')->with('success', 'Buyer created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Buyer $buyer)
    {
        return view('apps.system.buyers.show', compact('buyer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Buyer $buyer)
    {
        return view('apps.system.buyers.edit', compact('buyer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBuyerRequest $request, Buyer $buyer)
    {
        $buyer->update($request->validated());
        return redirect()->route('system.buyers.index')->with('success', 'Buyer updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Buyer $buyer)
    {
        $buyer->delete();
        return redirect()->route('system.buyers.index')->with('success', 'Buyer deleted successfully.');
    }
}
