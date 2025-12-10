<?php

namespace App\Http\Controllers\ImportExport;

use App\Http\Controllers\Controller;
use App\Models\ImportExport\File;
use App\Models\ImportExport\BtbLc;
use App\Http\Requests\ImportExport\StoreBtbLcRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BtbLcController extends Controller
{
    /**
     * Show the form for creating a new BTB LC.
     */
    public function create(File $file)
    {
        $file->load('exportLcs');
        return view('import-export.btb-lcs.create', compact('file'));
    }

    /**
     * Store a newly created BTB LC in storage.
     */
    public function store(StoreBtbLcRequest $request, File $file)
    {
        try {
            $validatedData = $request->validated();
            $validatedData['file_id'] = $file->id;
            $validatedData['status'] = 'open';

            $btbLc = BtbLc::create($validatedData);

            // Log BTB LC creation activity
            $supplierName = $btbLc->supplier ? $btbLc->supplier->name : 'N/A';
            $remarks = "BTB LC created - {$validatedData['btb_lc_no']} (Supplier: {$supplierName}, Qty: {$validatedData['btb_lc_qty_kgs']} kgs, Value: $" . number_format($validatedData['btb_lc_value'], 2) . ") - File status updated";
            $file->logActivity($remarks, Auth::id());

            // Update file status
            if ($file->status === 'export_lc_opened') {
                $file->updateStatus('btb_lc_opened', 'First BTB LC created', Auth::id());
            }

            return redirect()->route('import-export.files.show', $file)
                ->with('success', 'BTB LC created successfully.');
        } catch (\Exception $e) {
            \Log::error('BTB LC creation failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'input' => $request->all()
            ]);
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create BTB LC. Error: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified BTB LC.
     */
    public function edit(File $file, BtbLc $btbLc)
    {
        // Ensure BTB LC belongs to file
        if ($btbLc->file_id !== $file->id) {
            abort(404);
        }

        $file->load('exportLcs');
        $btbLc->load('supplier');
        return view('import-export.btb-lcs.edit', compact('file', 'btbLc'));
    }

    /**
     * Update the specified BTB LC in storage.
     */
    public function update(StoreBtbLcRequest $request, File $file, BtbLc $btbLc)
    {
        // Ensure BTB LC belongs to file
        if ($btbLc->file_id !== $file->id) {
            abort(404);
        }

        $validatedData = $request->validated();
        $oldQty = $btbLc->btb_lc_qty_kgs;
        $oldValue = $btbLc->btb_lc_value;
        $oldStatus = $btbLc->status;
        
        $btbLc->update($validatedData);
        
        // Log BTB LC update activity
        $changes = [];
        if ($oldQty != $validatedData['btb_lc_qty_kgs']) {
            $changes[] = "Qty: {$oldQty} → {$validatedData['btb_lc_qty_kgs']} kgs";
        }
        if ($oldValue != $validatedData['btb_lc_value']) {
            $changes[] = "Value: $" . number_format($oldValue, 2) . " → $" . number_format($validatedData['btb_lc_value'], 2);
        }
        
        $changeText = !empty($changes) ? ' (' . implode(', ', $changes) . ')' : '';
        $remarks = "BTB LC updated - {$validatedData['btb_lc_no']}{$changeText} - File recalculated";
        $file->logActivity($remarks, Auth::id());

        // Status will be auto-updated by model updateStatus method

        return redirect()->route('import-export.files.show', $file)
            ->with('success', 'BTB LC updated successfully.');
    }

    /**
     * Remove the specified BTB LC from storage.
     */
    public function destroy(File $file, BtbLc $btbLc)
    {
        // Ensure BTB LC belongs to file
        if ($btbLc->file_id !== $file->id) {
            abort(404);
        }

        $btbLcInfo = $btbLc->btb_lc_no;
        $btbLcQty = $btbLc->btb_lc_qty_kgs;
        $btbLcValue = $btbLc->btb_lc_value;
        
        $btbLc->delete();

        // Log BTB LC deletion activity
        $remarks = "BTB LC deleted - {$btbLcInfo} (Qty: {$btbLcQty} kgs, Value: $" . number_format($btbLcValue, 2) . ") - File status updated";
        $file->logActivity($remarks, Auth::id());

        // Update file status if no BTB LCs remain
        if ($file->btbLcs->isEmpty() && $file->status === 'btb_lc_opened') {
            $file->updateStatus('export_lc_opened', 'All BTB LCs deleted - Export LC status reverted', Auth::id());
        }

        return redirect()->route('import-export.files.show', $file)
            ->with('success', 'BTB LC deleted successfully.');
    }

    /**
     * Sync BTB LC data from ERP system (API endpoint).
     */
    public function syncFromErp(Request $request)
    {
        $request->validate([
            'file_no' => 'required|string|exists:lc_infos,file_no',
            'btb_lc_no' => 'required|string',
            'btb_lc_date' => 'required|date',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'btb_lc_qty_kgs' => 'required|numeric|min:0',
            'btb_lc_value' => 'required|numeric|min:0',
        ]);

        try {
            $file = \App\Models\ImportExport\File::where('file_no', $request->file_no)->firstOrFail();

            $btbLc = BtbLc::create([
                'file_id' => $file->id,
                'supplier_id' => $request->supplier_id,
                'btb_lc_no' => $request->btb_lc_no,
                'btb_lc_date' => $request->btb_lc_date,
                'btb_lc_qty_kgs' => $request->btb_lc_qty_kgs,
                'btb_lc_value' => $request->btb_lc_value,
                'accessories_item' => $request->accessories_item,
                'rmg_qty' => $request->rmg_qty ?? 0,
                'status' => 'open',
            ]);

            if ($file->status === 'export_lc_opened') {
                $file->updateStatus('btb_lc_opened', 'Synced from ERP', auth()->id() ?? 1);
            }

            return response()->json([
                'success' => true,
                'message' => 'BTB LC synced successfully',
                'btb_lc' => $btbLc,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error syncing BTB LC: ' . $e->getMessage(),
            ], 500);
        }
    }
}

