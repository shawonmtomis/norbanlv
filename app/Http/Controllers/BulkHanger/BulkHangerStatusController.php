<?php

namespace App\Http\Controllers\BulkHanger;

use App\Http\Controllers\Controller;
use App\Models\BulkHanger\BulkHangerStatus;
use App\Http\Requests\BulkHanger\StoreBulkHangerStatusRequest;
use App\Http\Requests\BulkHanger\UpdateBulkHangerStatusRequest;
use Illuminate\Http\Request;

class BulkHangerStatusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bulkHangerStatuses = BulkHangerStatus::all();
        return view('apps.bulk-hanger.bulk-hanger-statuses.index', compact('bulkHangerStatuses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('apps.bulk-hanger.bulk-hanger-statuses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBulkHangerStatusRequest $request)
    {
        BulkHangerStatus::create([
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('bulkhanger.bulk-hanger-statuses.index')
            ->with('success', 'Bulk Hanger Status created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(BulkHangerStatus $bulkHangerStatus)
    {
        return view('apps.bulk-hanger.bulk-hanger-statuses.show', compact('bulkHangerStatus'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BulkHangerStatus $bulkHangerStatus)
    {
        return view('apps.bulk-hanger.bulk-hanger-statuses.edit', compact('bulkHangerStatus'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBulkHangerStatusRequest $request, BulkHangerStatus $bulkHangerStatus)
    {
        $bulkHangerStatus->update([
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('bulkhanger.bulk-hanger-statuses.index')
            ->with('success', 'Bulk Hanger Status updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BulkHangerStatus $bulkHangerStatus)
    {
        $bulkHangerStatus->delete();

        return redirect()->route('bulkhanger.bulk-hanger-statuses.index')
            ->with('success', 'Bulk Hanger Status deleted successfully.');
    }
}
