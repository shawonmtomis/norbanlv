<?php

namespace App\Http\Controllers\ImportExport;

use App\Http\Controllers\Controller;
use App\Models\ImportExport\File;
use App\Models\ImportExport\ExportBill;
use App\Http\Requests\ImportExport\StoreExportBillRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExportBillController extends Controller
{
    /**
     * Show the form for creating a new export bill.
     */
    public function create(File $file)
    {
        $file->load('exportLcs');
        return view('import-export.export-bills.create', compact('file'));
    }

    /**
     * Store a newly created export bill in storage.
     */
    public function store(StoreExportBillRequest $request, File $file)
    {
        try {
            $validatedData = $request->validated();
            $validatedData['file_id'] = $file->id;

            // Auto-calculate short_realized_amount
            if (isset($validatedData['invoice_value']) && isset($validatedData['realized_amount'])) {
                $validatedData['short_realized_amount'] = max(0, $validatedData['invoice_value'] - $validatedData['realized_amount']);
            }

            $exportBill = ExportBill::create($validatedData);

            // Log Export Bill creation activity
            $realizedText = isset($validatedData['realized_amount']) && $validatedData['realized_amount'] > 0 
                ? ", Realized: $" . number_format($validatedData['realized_amount'], 2) : '';
            $remarks = "Export bill created - {$validatedData['invoice_no']} (Qty: {$validatedData['export_qty']} pcs, Value: $" . number_format($validatedData['invoice_value'], 2) . "{$realizedText}) - File financial status updated";
            $file->logActivity($remarks, Auth::id());

            // Update file status based on business logic
            
            // Check if this is the first export bill
            if ($file->status === 'yarn_received') {
                $file->updateStatus('export_bills_added', 'Export bill added: ' . $validatedData['invoice_no'], Auth::id());
            }
            
            // Check if realization is completed
            $this->updateRealizationStatus($file, 'Export bill added');

            return redirect()->route('import-export.files.show', $file)
                ->with('success', 'Export bill added successfully.');
        } catch (\Exception $e) {
            \Log::error('Export Bill creation failed: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create Export Bill. Please try again.');
        }
    }

    /**
     * Show the form for editing the specified export bill.
     */
    public function edit(File $file, ExportBill $exportBill)
    {
        // Ensure export bill belongs to file
        if ($exportBill->file_id !== $file->id) {
            abort(404);
        }

        return view('import-export.export-bills.edit', compact('file', 'exportBill'));
    }

    /**
     * Update the specified export bill in storage.
     */
    public function update(StoreExportBillRequest $request, File $file, ExportBill $exportBill)
    {
        // Ensure export bill belongs to file
        if ($exportBill->file_id !== $file->id) {
            abort(404);
        }

        $oldInvoiceValue = $exportBill->invoice_value;
        $oldRealizedAmount = $exportBill->realized_amount;
        
        $validatedData = $request->validated();

        // Auto-calculate short_realized_amount
        if (isset($validatedData['invoice_value']) && isset($validatedData['realized_amount'])) {
            $validatedData['short_realized_amount'] = max(0, $validatedData['invoice_value'] - $validatedData['realized_amount']);
        }

        $exportBill->update($validatedData);

        // Log Export Bill update activity
        $changes = [];
        if ($oldInvoiceValue != $validatedData['invoice_value']) {
            $changes[] = "Invoice Value: $" . number_format($oldInvoiceValue, 2) . " → $" . number_format($validatedData['invoice_value'], 2);
        }
        if ($oldRealizedAmount != ($validatedData['realized_amount'] ?? 0)) {
            $changes[] = "Realized: $" . number_format($oldRealizedAmount, 2) . " → $" . number_format($validatedData['realized_amount'] ?? 0, 2);
        }
        
        $changeText = !empty($changes) ? ' (' . implode(', ', $changes) . ')' : '';
        $remarks = "Export bill updated - {$validatedData['invoice_no']}{$changeText} - File financial status recalculated";
        $file->logActivity($remarks, Auth::id());

        // Update file status based on realization changes
        $this->updateRealizationStatus($file, 'Export bill updated: ' . $validatedData['invoice_no'] . ' (Realized: ' . $oldRealizedAmount . ' → ' . ($validatedData['realized_amount'] ?? 0) . ')');

        return redirect()->route('import-export.files.show', $file)
            ->with('success', 'Export bill updated successfully.');
    }

    /**
     * Remove the specified export bill from storage.
     */
    public function destroy(File $file, ExportBill $exportBill)
    {
        // Ensure export bill belongs to file
        if ($exportBill->file_id !== $file->id) {
            abort(404);
        }

        $billInfo = $exportBill->invoice_no;
        $deletedQty = $exportBill->export_qty;
        $deletedValue = $exportBill->invoice_value;
        $deletedRealized = $exportBill->realized_amount;
        
        $exportBill->delete();

        // Log Export Bill deletion activity
        $remarks = "Export bill deleted - {$billInfo} (Qty: {$deletedQty} pcs, Value: $" . number_format($deletedValue, 2) . ", Realized: $" . number_format($deletedRealized, 2) . ") - File financial status updated";
        $file->logActivity($remarks, Auth::id());

        // Update file status after deletion
        
        // If no export bills remain, update status accordingly
        if ($file->exportBills->isEmpty()) {
            if (in_array($file->status, ['export_bills_added', 'realization_completed'])) {
                $file->updateStatus('yarn_received', 'All export bills deleted', Auth::id());
            }
        } else {
            // Check realization status with remaining bills
            $this->updateRealizationStatus($file, 'Export bill deleted: ' . $billInfo . ' (Value: ' . $deletedValue . ', Realized: ' . $deletedRealized . ')');
        }

        return redirect()->route('import-export.files.show', $file)
            ->with('success', 'Export bill deleted successfully.');
    }

    /**
     * Sync export bill data from ERP system (API endpoint).
     */
    public function syncFromErp(Request $request)
    {
        $request->validate([
            'file_no' => 'required|string|exists:lc_infos,file_no',
            'invoice_no' => 'required|string',
            'invoice_date' => 'required|date',
            'export_qty' => 'required|integer|min:1',
            'invoice_value' => 'required|numeric|min:0',
            'realized_amount' => 'nullable|numeric|min:0',
            'exp_no' => 'nullable|string',
            'exp_date' => 'nullable|date',
            'net_weight' => 'nullable|numeric|min:0',
            'realization_date' => 'nullable|date',
            'bl_awb' => 'nullable|string',
            'shipping_bill' => 'nullable|string',
            'bank_bill' => 'nullable|string',
            'master_lc_no' => 'nullable|string',
        ]);

        try {
            $file = \App\Models\ImportExport\File::where('file_no', $request->file_no)->firstOrFail();

            $realizedAmount = $request->realized_amount ?? 0;
            $shortRealized = max(0, $request->invoice_value - $realizedAmount);

            $exportBill = ExportBill::create([
                'file_id' => $file->id,
                'invoice_no' => $request->invoice_no,
                'invoice_date' => $request->invoice_date,
                'exp_no' => $request->exp_no,
                'exp_date' => $request->exp_date,
                'export_qty' => $request->export_qty,
                'net_weight' => $request->net_weight ?? 0,
                'invoice_value' => $request->invoice_value,
                'realized_amount' => $realizedAmount,
                'realization_date' => $request->realization_date,
                'short_realized_amount' => $shortRealized,
                'bl_awb' => $request->bl_awb,
                'shipping_bill' => $request->shipping_bill,
                'bank_bill' => $request->bank_bill,
                'master_lc_no' => $request->master_lc_no,
            ]);

            // Log Export Bill sync activity
            $realizedText = $realizedAmount > 0 ? ", Realized: $" . number_format($realizedAmount, 2) : '';
            $remarks = "Export bill synchronized from ERP system - {$request->invoice_no} (Qty: {$request->export_qty} pcs, Value: $" . number_format($request->invoice_value, 2) . "{$realizedText}) - File financial status updated";
            $file->logActivity($remarks, auth()->id() ?? 1);

            // Update file status
            if ($file->status === 'yarn_received') {
                $file->updateStatus('export_bills_added', 'Export bill synced from ERP: ' . $request->invoice_no, auth()->id() ?? 1);
            }
            
            // Check realization status
            $this->updateRealizationStatus($file, 'Export bill synced from ERP');

            return response()->json([
                'success' => true,
                'message' => 'Export bill synced successfully',
                'export_bill' => $exportBill,
                'file_status' => $file->status,
                'pending_realization' => $file->calculatePendingRealization(),
                'total_realized' => $file->getTotalRealizedAmount(),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error syncing export bill: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update file realization status based on current financial state.
     */
    private function updateRealizationStatus(File $file, string $remarks = ''): void
    {
        $pendingRealization = $file->calculatePendingRealization();
        $totalRealized = $file->getTotalRealizedAmount();
        
        // If fully realized and status is not already realization_completed
        if ($pendingRealization <= 0 && $totalRealized > 0 && $file->status !== 'realization_completed') {
            $file->updateStatus('realization_completed', 'Realization completed. ' . $remarks, Auth::id());
        }
        // If partially realized but was previously marked as completed
        elseif ($pendingRealization > 0 && $file->status === 'realization_completed') {
            $file->updateStatus('export_bills_added', 'Realization pending. ' . $remarks, Auth::id());
        }
        // If has export bills but status is not updated
        elseif (!$file->exportBills->isEmpty() && $file->status === 'yarn_received') {
            $file->updateStatus('export_bills_added', 'Export bills exist. ' . $remarks, Auth::id());
        }
    }
}

