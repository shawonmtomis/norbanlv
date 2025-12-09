<?php

namespace App\Http\Controllers\PriceAndPurchase;

use App\Http\Controllers\Controller;
use App\Models\PriceAndPurchase\ShortOrderStatus;
use App\Http\Requests\PriceAndPurchase\StoreShortOrderStatusRequest;
use App\Http\Requests\PriceAndPurchase\UpdateShortOrderStatusRequest;

class ShortOrderStatusController extends Controller
{
    public function index()
    {
        $shortOrderStatuses = ShortOrderStatus::orderBy('name')->get();
        return view('apps.priceandpurchase.short-order-statuses.index', compact('shortOrderStatuses'));
    }

    public function create()
    {
        return view('apps.priceandpurchase.short-order-statuses.create');
    }

    public function store(StoreShortOrderStatusRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        ShortOrderStatus::create($data);
        return redirect()->route('priceandpurchase.short-order-statuses.index')->with('success', 'Short Order Status created successfully.');
    }

    public function show(ShortOrderStatus $shortOrderStatus)
    {
        return view('apps.priceandpurchase.short-order-statuses.show', compact('shortOrderStatus'));
    }

    public function edit(ShortOrderStatus $shortOrderStatus)
    {
        return view('apps.priceandpurchase.short-order-statuses.edit', compact('shortOrderStatus'));
    }

    public function update(UpdateShortOrderStatusRequest $request, ShortOrderStatus $shortOrderStatus)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $shortOrderStatus->update($data);
        return redirect()->route('priceandpurchase.short-order-statuses.index')->with('success', 'Short Order Status updated successfully.');
    }

    public function destroy(ShortOrderStatus $shortOrderStatus)
    {
        $shortOrderStatus->delete();
        return redirect()->route('priceandpurchase.short-order-statuses.index')->with('success', 'Short Order Status deleted successfully.');
    }
}
