<?php

namespace App\Http\Controllers\PriceAndPurchase;

use App\Http\Controllers\Controller;
use App\Models\PriceAndPurchase\PriceStatus;
use App\Http\Requests\PriceAndPurchase\StorePriceStatusRequest;
use App\Http\Requests\PriceAndPurchase\UpdatePriceStatusRequest;

class PriceStatusController extends Controller
{
    public function index()
    {
        $priceStatuses = PriceStatus::orderBy('name')->get();
        return view('apps.priceandpurchase.price-statuses.index', compact('priceStatuses'));
    }

    public function create()
    {
        return view('apps.priceandpurchase.price-statuses.create');
    }

    public function store(StorePriceStatusRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        PriceStatus::create($data);
        return redirect()->route('priceandpurchase.price-statuses.index')->with('success', 'Price Status created successfully.');
    }

    public function show(PriceStatus $priceStatus)
    {
        return view('apps.priceandpurchase.price-statuses.show', compact('priceStatus'));
    }

    public function edit(PriceStatus $priceStatus)
    {
        return view('apps.priceandpurchase.price-statuses.edit', compact('priceStatus'));
    }

    public function update(UpdatePriceStatusRequest $request, PriceStatus $priceStatus)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $priceStatus->update($data);
        return redirect()->route('priceandpurchase.price-statuses.index')->with('success', 'Price Status updated successfully.');
    }

    public function destroy(PriceStatus $priceStatus)
    {
        $priceStatus->delete();
        return redirect()->route('priceandpurchase.price-statuses.index')->with('success', 'Price Status deleted successfully.');
    }
}
