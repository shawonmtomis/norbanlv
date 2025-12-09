<?php

namespace App\Http\Controllers\Style;

use App\Http\Controllers\Controller;
use App\Models\Style\OrderType;
use App\Http\Requests\Style\StoreOrderTypeRequest;
use App\Http\Requests\Style\UpdateOrderTypeRequest;
use Illuminate\Http\Request;

class OrderTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orderTypes = OrderType::orderBy('name')->get();
        return view('apps.style.order-types.index', compact('orderTypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('apps.style.order-types.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreOrderTypeRequest $request)
    {
        OrderType::create($request->validated());

        return redirect()->route('style.order-types.index')
            ->with('success', 'Order Type created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(OrderType $orderType)
    {
        return view('apps.style.order-types.show', compact('orderType'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(OrderType $orderType)
    {
        return view('apps.style.order-types.edit', compact('orderType'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateOrderTypeRequest $request, OrderType $orderType)
    {
        $data = $request->validated();
        $data['is_active'] = $request->has('is_active') ? true : false;
        $orderType->update($data);

        return redirect()->route('style.order-types.index')
            ->with('success', 'Order Type updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(OrderType $orderType)
    {
        $orderType->delete();

        return redirect()->route('style.order-types.index')
            ->with('success', 'Order Type deleted successfully.');
    }
}
