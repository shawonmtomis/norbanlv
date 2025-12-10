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
        $btbLc->update($validatedData);

        // Status will be auto-updated by model boot method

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

        $btbLc->delete();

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

