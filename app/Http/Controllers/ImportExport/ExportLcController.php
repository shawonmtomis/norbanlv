<?php

namespace App\Http\Controllers\ImportExport;

use App\Http\Controllers\Controller;
use App\Models\ImportExport\File;
use App\Models\ImportExport\ExportLc;
use App\Http\Requests\ImportExport\StoreExportLcRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExportLcController extends Controller
{
    /**
     * Show the form for creating a new export LC.
     */
    public function create(File $file)
    {
        return view('import-export.export-lcs.create', compact('file'));
    }

    /**
     * Store a newly created export LC in storage.
     */
    public function store(StoreExportLcRequest $request, File $file)
    {
        try {
            $validatedData = $request->validated();
            $validatedData['file_id'] = $file->id;

            // Convert empty strings to null for proper nullable handling
            foreach (['order_qty', 'order_value', 'per_pcs_yarn', 'yarn_required'] as $field) {
                if (isset($validatedData[$field]) && ($validatedData[$field] === '' || $validatedData[$field] === null)) {
                    $validatedData[$field] = null;
                }
            }

            $exportLc = ExportLc::create($validatedData);

            // Log Export LC creation activity
            $remarks = "Export LC created - {$validatedData['export_lc_no']} (Order: {$validatedData['order_qty']} pcs, Value: $" . number_format($validatedData['order_value'], 2) . ") - File status updated";
            $file->logActivity($remarks, Auth::id());

            // Update file status if this is the first export LC
            if ($file->exportLcs->count() === 1 && $file->status === 'created') {
                $file->updateStatus('export_lc_opened', 'Export LC created', Auth::id());
            }

            return redirect()->route('import-export.files.show', $file)
                ->with('success', 'Export LC created successfully.');
        } catch (\Exception $e) {
            \Log::error('Export LC creation failed: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create Export LC. Please try again.');
        }
    }

    /**
     * Show the form for editing the specified export LC.
     */
    public function edit(File $file, ExportLc $exportLc)
    {
        // Ensure export LC belongs to file
        if ($exportLc->file_id !== $file->id) {
            abort(404);
        }

        return view('import-export.export-lcs.edit', compact('file', 'exportLc'));
    }

    /**
     * Update the specified export LC in storage.
     */
    public function update(StoreExportLcRequest $request, File $file, ExportLc $exportLc)
    {
        // Ensure export LC belongs to file
        if ($exportLc->file_id !== $file->id) {
            abort(404);
        }

        $validatedData = $request->validated();

        // Auto-calculate yarn_required if per_pcs_yarn is provided
        if (isset($validatedData['per_pcs_yarn']) && isset($validatedData['order_qty'])) {
            if (empty($validatedData['yarn_required']) || $request->has('auto_calculate')) {
                $validatedData['yarn_required'] = $validatedData['per_pcs_yarn'] * $validatedData['order_qty'];
            }
        }

        $oldOrderQty = $exportLc->order_qty;
        $oldOrderValue = $exportLc->order_value;
        
        $exportLc->update($validatedData);

        // Log Export LC update activity
        $changes = [];
        if ($oldOrderQty != $validatedData['order_qty']) {
            $changes[] = "Order Qty: {$oldOrderQty} → {$validatedData['order_qty']} pcs";
        }
        if ($oldOrderValue != $validatedData['order_value']) {
            $changes[] = "Order Value: $" . number_format($oldOrderValue, 2) . " → $" . number_format($validatedData['order_value'], 2);
        }
        
        $changeText = !empty($changes) ? ' (' . implode(', ', $changes) . ')' : '';
        $remarks = "Export LC updated - {$validatedData['export_lc_no']}{$changeText} - File recalculated";
        $file->logActivity($remarks, Auth::id());

        return redirect()->route('import-export.files.show', $file)
            ->with('success', 'Export LC updated successfully.');
    }

    /**
     * Remove the specified export LC from storage.
     */
    public function destroy(File $file, ExportLc $exportLc)
    {
        // Ensure export LC belongs to file
        if ($exportLc->file_id !== $file->id) {
            abort(404);
        }

        $exportLcInfo = $exportLc->export_lc_no;
        $orderQty = $exportLc->order_qty;
        $orderValue = $exportLc->order_value;
        
        $exportLc->delete();

        // Log Export LC deletion activity
        $remarks = "Export LC deleted - {$exportLcInfo} (Order: {$orderQty} pcs, Value: $" . number_format($orderValue, 2) . ") - File status updated";
        $file->logActivity($remarks, Auth::id());

        // Update file status - if no more Export LCs remain, set status back to 'created'
        $file->refresh();
        if ($file->exportLcs()->count() === 0) {
            $file->updateStatus('created', 'Last Export LC deleted', Auth::id());
        } else {
            $file->updateStatus(null, 'Export LC deleted: ' . $exportLcInfo, Auth::id());
        }

        return redirect()->route('import-export.files.show', $file)
            ->with('success', 'Export LC deleted successfully.');
    }

    /**
     * Sync export LC data from ERP system (API endpoint).
     */
    public function syncFromErp(Request $request)
    {
        $request->validate([
            'file_no' => 'required|string|exists:lc_infos,file_no',
            'export_lc_no' => 'required|string',
            'export_lc_date' => 'required|date',
            'order_qty' => 'required|integer|min:1',
            'order_value' => 'required|numeric|min:0',
            'per_pcs_yarn' => 'nullable|numeric|min:0',
            'yarn_required' => 'nullable|numeric|min:0',
        ]);

        try {
            $file = \App\Models\ImportExport\File::where('file_no', $request->file_no)->firstOrFail();

            $exportLc = ExportLc::updateOrCreate(
                ['file_id' => $file->id],
                [
                    'export_lc_no' => $request->export_lc_no,
                    'export_lc_date' => $request->export_lc_date,
                    'order_qty' => $request->order_qty,
                    'order_value' => $request->order_value,
                    'per_pcs_yarn' => $request->per_pcs_yarn,
                    'yarn_required' => $request->yarn_required ?? ($request->per_pcs_yarn ? $request->per_pcs_yarn * $request->order_qty : null),
                ]
            );

            $file->updateStatus('export_lc_opened', 'Synced from ERP', auth()->id() ?? 1);

            return response()->json([
                'success' => true,
                'message' => 'Export LC synced successfully',
                'export_lc' => $exportLc,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error syncing export LC: ' . $e->getMessage(),
            ], 500);
        }
    }
}

