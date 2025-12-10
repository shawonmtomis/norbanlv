<?php

namespace App\Http\Controllers\Api\ImportExport;

use App\Http\Controllers\Controller;
use App\Models\ImportExport\File;
use App\Models\ImportExport\ExportLc;
use App\Models\ImportExport\BtbLc;
use App\Models\ImportExport\LcYarnReceipt;
use App\Models\ImportExport\ExportBill;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class ErpSyncController extends Controller
{
    /**
     * Sync file data from ERP system.
     */
    public function syncFile(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'file_no' => 'required|string|unique:lc_infos,file_no',
            'factory_id' => 'nullable|exists:system_factories,id',
            'buyer_id' => 'nullable|exists:buyers,id',
            'item_id' => 'nullable|exists:items,id',
            'bank_id' => 'nullable|exists:banks,id',
            'ud_no' => 'nullable|string',
            'ud_date' => 'nullable|date',
            'job_no' => 'nullable|string',
            'shipment_start_date' => 'nullable|date',
            'shipment_end_date' => 'nullable|date',
            'order_qty' => 'nullable|integer|min:0',
            'order_value' => 'nullable|numeric|min:0',
            'yarn_required' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $file = File::create([
                'file_no' => $request->file_no,
                'factory_id' => $request->factory_id,
                'buyer_id' => $request->buyer_id,
                'item_id' => $request->item_id,
                'bank_id' => $request->bank_id,
                'ud_no' => $request->ud_no,
                'ud_date' => $request->ud_date,
                'job_no' => $request->job_no,
                'shipment_start_date' => $request->shipment_start_date,
                'shipment_end_date' => $request->shipment_end_date,
                'order_qty' => $request->order_qty,
                'order_value' => $request->order_value,
                'yarn_required' => $request->yarn_required,
                'status' => 'created',
                'created_by' => 1, // System user
            ]);

            return response()->json([
                'success' => true,
                'message' => 'File synced successfully',
                'data' => [
                    'file_id' => $file->id,
                    'file_no' => $file->file_no,
                    'status' => $file->status,
                ],
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error syncing file: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Sync export LC data from ERP system.
     */
    public function syncExportLc(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'file_no' => 'required|string|exists:lc_infos,file_no',
            'export_lc_no' => 'required|string',
            'export_lc_date' => 'required|date',
            'order_qty' => 'required|integer|min:1',
            'order_value' => 'required|numeric|min:0',
            'per_pcs_yarn' => 'nullable|numeric|min:0',
            'yarn_required' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $file = File::where('file_no', $request->file_no)->firstOrFail();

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

            $file->updateStatus('export_lc_opened', 'Synced from ERP', 1);

            return response()->json([
                'success' => true,
                'message' => 'Export LC synced successfully',
                'data' => [
                    'export_lc_id' => $exportLc->id,
                    'export_lc_no' => $exportLc->export_lc_no,
                    'file_status' => $file->fresh()->status,
                ],
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error syncing export LC: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Sync BTB LC data from ERP system.
     */
    public function syncBtbLc(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'file_no' => 'required|string|exists:lc_infos,file_no',
            'btb_lc_no' => 'required|string',
            'btb_lc_date' => 'required|date',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'btb_lc_qty_kgs' => 'required|numeric|min:0',
            'btb_lc_value' => 'required|numeric|min:0',
            'accessories_item' => 'nullable|string',
            'rmg_qty' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $file = File::where('file_no', $request->file_no)->firstOrFail();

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
                $file->updateStatus('btb_lc_opened', 'Synced from ERP', 1);
            }

            return response()->json([
                'success' => true,
                'message' => 'BTB LC synced successfully',
                'data' => [
                    'btb_lc_id' => $btbLc->id,
                    'btb_lc_no' => $btbLc->btb_lc_no,
                    'file_status' => $file->fresh()->status,
                ],
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error syncing BTB LC: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Sync yarn receipt data from ERP system.
     */
    public function syncYarnReceipt(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'file_no' => 'required|string|exists:lc_infos,file_no',
            'yarn_received_qty' => 'required|numeric|min:0',
            'bill_entry_no' => 'nullable|string',
            'btmea_no' => 'nullable|string',
            'received_date' => 'nullable|date',
            'btb_lc_id' => 'nullable|exists:btb_lcs,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $file = File::where('file_no', $request->file_no)->firstOrFail();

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
            $file->logActivity($remarks, 1);

            return response()->json([
                'success' => true,
                'message' => 'Yarn receipt synced successfully',
                'data' => [
                    'receipt_id' => $receipt->id,
                    'yarn_received_qty' => $receipt->yarn_received_qty,
                    'file_status' => $file->fresh()->status,
                    'yarn_balance' => $file->calculateYarnBalance(),
                ],
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error syncing yarn receipt: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Sync export bill data from ERP system.
     */
    public function syncExportBill(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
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

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $file = File::where('file_no', $request->file_no)->firstOrFail();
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

            // Update file status
            $file->refresh();
            if ($file->status === 'yarn_received') {
                $file->updateStatus('export_bills_added', 'Export bill synced from ERP: ' . $request->invoice_no, 1);
            }
            
            // Check realization status
            $pendingRealization = $file->calculatePendingRealization();
            if ($pendingRealization <= 0 && $file->status !== 'realization_completed') {
                $file->updateStatus('realization_completed', 'Realization completed via ERP sync', 1);
            }

            return response()->json([
                'success' => true,
                'message' => 'Export bill synced successfully',
                'data' => [
                    'export_bill_id' => $exportBill->id,
                    'invoice_no' => $exportBill->invoice_no,
                    'file_status' => $file->fresh()->status,
                    'pending_realization' => $file->calculatePendingRealization(),
                    'total_realized' => $file->getTotalRealizedAmount(),
                ],
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error syncing export bill: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get file status and summary for ERP system.
     */
    public function getFileStatus(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'file_no' => 'required|string|exists:lc_infos,file_no',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $file = File::where('file_no', $request->file_no)
                ->with(['exportLc', 'btbLcs', 'yarnReceipts', 'exportBills'])
                ->firstOrFail();

            return response()->json([
                'success' => true,
                'data' => [
                    'file_no' => $file->file_no,
                    'status' => $file->status,
                    'yarn_summary' => [
                        'yarn_required' => $file->exportLc?->yarn_required ?? $file->yarn_required ?? 0,
                        'yarn_received' => $file->getTotalYarnReceived(),
                        'yarn_balance' => $file->calculateYarnBalance(),
                    ],
                    'export_summary' => [
                        'order_qty' => $file->exportLc?->order_qty ?? $file->order_qty ?? 0,
                        'total_export_qty' => $file->getTotalExportQty(),
                        'export_balance' => $file->calculateExportBalance(),
                    ],
                    'financial_summary' => [
                        'lc_value' => $file->exportLc?->order_value ?? $file->order_value ?? 0,
                        'total_invoice_value' => $file->getTotalInvoiceValue(),
                        'total_realized' => $file->getTotalRealizedAmount(),
                        'pending_realization' => $file->calculatePendingRealization(),
                    ],
                    'counts' => [
                        'btb_lcs' => $file->btbLcs->count(),
                        'yarn_receipts' => $file->yarnReceipts->count(),
                        'export_bills' => $file->exportBills->count(),
                    ],
                    'last_updated' => $file->updated_at->toISOString(),
                ],
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching file status: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Bulk sync data from ERP system.
     */
    public function bulkSync(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'data' => 'required|array',
            'data.*.type' => 'required|in:file,export_lc,btb_lc,yarn_receipt,export_bill',
            'data.*.payload' => 'required|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $results = [];
        $errors = [];

        DB::beginTransaction();
        try {
            foreach ($request->data as $index => $item) {
                $fakeRequest = new Request($item['payload']);
                
                switch ($item['type']) {
                    case 'file':
                        $result = $this->syncFile($fakeRequest);
                        break;
                    case 'export_lc':
                        $result = $this->syncExportLc($fakeRequest);
                        break;
                    case 'btb_lc':
                        $result = $this->syncBtbLc($fakeRequest);
                        break;
                    case 'yarn_receipt':
                        $result = $this->syncYarnReceipt($fakeRequest);
                        break;
                    case 'export_bill':
                        $result = $this->syncExportBill($fakeRequest);
                        break;
                    default:
                        throw new \InvalidArgumentException('Invalid sync type');
                }

                $results[] = [
                    'index' => $index,
                    'type' => $item['type'],
                    'result' => json_decode($result->getContent(), true),
                ];
                
                if ($result->getStatusCode() >= 400) {
                    throw new \Exception('Sync failed at index ' . $index);
                }
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Bulk sync completed successfully',
                'results' => $results,
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Bulk sync failed: ' . $e->getMessage(),
                'results' => $results,
            ], 500);
        }
    }
}