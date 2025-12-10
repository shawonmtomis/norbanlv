<?php

namespace App\Http\Controllers\ImportExport;

use App\Http\Controllers\Controller;
use App\Models\ImportExport\File;
use App\Models\ImportExport\LcYarnReceipt;
use App\Http\Requests\ImportExport\StoreYarnReceiptRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class YarnReceiptController extends Controller
{
    /**
     * Show the form for creating a new yarn receipt.
     */
    public function create(File $file)
    {
        $btbLcs = $file->btbLcs;
        return view('import-export.yarn-receipts.create', compact('file', 'btbLcs'));
    }

    /**
     * Store a newly created yarn receipt in storage.
     */
    public function store(StoreYarnReceiptRequest $request, File $file)
    {
        try {
            $validatedData = $request->validated();
            $validatedData['file_id'] = $file->id;

            $receipt = LcYarnReceipt::create($validatedData);

            // Update BTB LC status if btb_lc_id is provided
            if ($receipt->btb_lc_id) {
                $receipt->btbLc->updateStatus();
            }

            // Log yarn receipt creation activity (after BTB LC update to avoid conflicts)
            $receiptInfo = $validatedData['bill_entry_no'] ?? $validatedData['btmea_no'];
            $remarks = "Yarn receipt created - {$receiptInfo} (Qty: {$validatedData['yarn_received_qty']}) - File yarn balance updated";
            $file->logActivity($remarks, Auth::id());

            return redirect()->route('import-export.files.show', $file)
                ->with('success', 'Yarn receipt added successfully.');
        } catch (\Exception $e) {
            \Log::error('Yarn Receipt creation failed: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create Yarn Receipt. Please try again.');
        }
    }

    /**
     * Show the form for editing the specified yarn receipt.
     */
    public function edit(File $file, LcYarnReceipt $yarnReceipt)
    {
        // Ensure receipt belongs to file
        if ($yarnReceipt->file_id !== $file->id) {
            abort(404);
        }

        $btbLcs = $file->btbLcs;
        return view('import-export.yarn-receipts.edit', compact('file', 'yarnReceipt', 'btbLcs'));
    }

    /**
     * Update the specified yarn receipt in storage.
     */
    public function update(StoreYarnReceiptRequest $request, File $file, LcYarnReceipt $yarnReceipt)
    {
        // Ensure receipt belongs to file
        if ($yarnReceipt->file_id !== $file->id) {
            abort(404);
        }

        $oldQty = $yarnReceipt->yarn_received_qty;
        $validatedData = $request->validated();
        $yarnReceipt->update($validatedData);

        // Update BTB LC status if btb_lc_id is provided
        if ($yarnReceipt->btb_lc_id) {
            $yarnReceipt->btbLc->updateStatus();
        }

        // Log yarn receipt update activity (after BTB LC update to avoid conflicts)
        $receiptInfo = $validatedData['bill_entry_no'] ?? $validatedData['btmea_no'];
        $remarks = "Yarn receipt updated - {$receiptInfo} (Qty: {$oldQty} → {$validatedData['yarn_received_qty']}) - File yarn balance recalculated";
        $file->logActivity($remarks, Auth::id());

        return redirect()->route('import-export.files.show', $file)
            ->with('success', 'Yarn receipt updated successfully.');
    }

    /**
     * Remove the specified yarn receipt from storage.
     */
    public function destroy(File $file, LcYarnReceipt $yarnReceipt)
    {
        // Ensure receipt belongs to file
        if ($yarnReceipt->file_id !== $file->id) {
            abort(404);
        }

        $receiptInfo = $yarnReceipt->bill_entry_no ?? $yarnReceipt->btmea_no ?? 'Receipt';
        $deletedQty = $yarnReceipt->yarn_received_qty;
        $btbLc = $yarnReceipt->btbLc; // Store reference before deletion
        
        $yarnReceipt->delete();

        // Update BTB LC status if it was linked
        if ($btbLc) {
            $btbLc->updateStatus();
        }

        // Log yarn receipt deletion activity (after BTB LC update to avoid conflicts)
        $remarks = "Yarn receipt deleted - {$receiptInfo} (Qty: {$deletedQty}) - File yarn balance recalculated";
        $file->logActivity($remarks, Auth::id());

        return redirect()->route('import-export.files.show', $file)
            ->with('success', 'Yarn receipt deleted successfully.');
    }

    /**
     * Sync yarn receipt data from ERP system (API endpoint).
     */
    public function syncFromErp(Request $request)
    {
        $request->validate([
            'file_no' => 'required|string|exists:lc_infos,file_no',
            'yarn_received_qty' => 'required|numeric|min:0',
            'bill_entry_no' => 'nullable|string',
            'btmea_no' => 'nullable|string',
            'received_date' => 'nullable|date',
            'btb_lc_id' => 'nullable|exists:btb_lcs,id',
        ]);

        try {
            $file = \App\Models\ImportExport\File::where('file_no', $request->file_no)->firstOrFail();

            $receipt = LcYarnReceipt::create([
                'file_id' => $file->id,
                'btb_lc_id' => $request->btb_lc_id,
                'bill_entry_no' => $request->bill_entry_no,
                'btmea_no' => $request->btmea_no,
                'yarn_received_qty' => $request->yarn_received_qty,
                'received_date' => $request->received_date ?? now(),
            ]);

            // Update BTB LC status if btb_lc_id is provided
            if ($receipt->btb_lc_id && $receipt->btbLc) {
                $receipt->btbLc->updateStatus();
            }

            // Log ERP sync activity (after BTB LC update to avoid conflicts)
            $receiptInfo = $request->bill_entry_no ?? $request->btmea_no;
            $remarks = "Yarn receipt synchronized from ERP system - {$receiptInfo} (Qty: {$request->yarn_received_qty}) - File updated";
            $file->logActivity($remarks, auth()->id() ?? 1);

            return response()->json([
                'success' => true,
                'message' => 'Yarn receipt synced successfully',
                'receipt' => $receipt,
                'file_status' => $file->status,
                'yarn_balance' => $file->calculateYarnBalance(),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error syncing yarn receipt: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get BTB LC balance for yarn receipt form.
     */
    public function getBtbLcBalance(Request $request)
    {
        $request->validate([
            'btb_lc_id' => 'required|integer|exists:btb_lcs,id'
        ]);

        try {
            $btbLc = \App\Models\ImportExport\BtbLc::findOrFail($request->btb_lc_id);
            
            // Calculate already received quantity for this BTB LC
            $receivedQty = $btbLc->yarnReceipts()->sum('yarn_received_qty');
            
            // Calculate balance (LC Quantity - Already Received)
            $balance = $btbLc->btb_lc_qty_kgs - $receivedQty;
            
            return response()->json([
                'success' => true,
                'lc_qty' => $btbLc->btb_lc_qty_kgs,
                'received_qty' => $receivedQty,
                'balance_qty' => $balance,
                'lc_no' => $btbLc->btb_lc_no,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching BTB LC balance: ' . $e->getMessage(),
            ], 500);
        }
    }
}

