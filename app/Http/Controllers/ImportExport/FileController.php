<?php

namespace App\Http\Controllers\ImportExport;

use App\Http\Controllers\Controller;
use App\Models\ImportExport\File;
use App\Http\Requests\ImportExport\StoreFileRequest;
use App\Http\Requests\ImportExport\UpdateFileRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FileController extends Controller
{
    /**
     * Display a listing of the files.
     */
    public function index(Request $request)
    {
        $query = File::with(['factory', 'buyer', 'item', 'bank', 'exportLcs']);

        // Search functionality
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('file_no', 'like', "%{$request->search}%")
                  ->orWhere('job_no', 'like', "%{$request->search}%")
                  ->orWhere('export_lc_no', 'like', "%{$request->search}%")
                  ->orWhere('ud_no', 'like', "%{$request->search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by buyer
        if ($request->filled('buyer_id')) {
            $query->where('buyer_id', $request->buyer_id);
        }

        // Filter by bank
        if ($request->filled('bank_id')) {
            $query->where('bank_id', $request->bank_id);
        }

        // Filter by factory
        if ($request->filled('factory_id')) {
            $query->where('factory_id', $request->factory_id);
        }

        // Date range filters
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Filter-based statistics (calculated from filtered results before pagination)
        $filteredFilesQuery = clone $query; // Clone the query to avoid affecting pagination
        $filteredFiles = $filteredFilesQuery->get(); // Get all filtered files for calculations
        
        $filterStats = [
            'total_order_qty' => $filteredFiles->sum(function($file) {
                return $file->exportLcs->sum('order_qty') ?: ($file->order_qty ?: 0);
            }),
            'total_order_value' => $filteredFiles->sum(function($file) {
                return $file->exportLcs->sum('order_value') ?: ($file->order_value ?: 0);
            }),
            'total_yarn_required' => $filteredFiles->sum(function($file) {
                return $file->exportLcs->sum('yarn_required') ?: ($file->yarn_required ?: 0);
            }),
            'total_yarn_received' => $filteredFiles->sum(function($file) {
                return $file->getTotalYarnReceived();
            }),
            'total_btb_lc_qty' => $filteredFiles->sum(function($file) {
                return $file->btbLcs->sum('btb_lc_qty_kgs');
            }),
            'total_btb_lc_value' => $filteredFiles->sum(function($file) {
                return $file->btbLcs->sum('btb_lc_value');
            }),
            'total_export_qty' => $filteredFiles->sum(function($file) {
                return $file->getTotalExportQty();
            }),
            'total_net_weight' => $filteredFiles->sum(function($file) {
                return $file->exportBills->sum('net_weight');
            }),
            'total_invoice_value' => $filteredFiles->sum(function($file) {
                return $file->getTotalInvoiceValue();
            }),
            'total_realized_amount' => $filteredFiles->sum(function($file) {
                return $file->getTotalRealizedAmount();
            }),
            'total_pending_realization' => $filteredFiles->sum(function($file) {
                return $file->calculatePendingRealization();
            }),
            'total_short_realized' => $filteredFiles->sum(function($file) {
                return $file->getTotalShortRealized();
            }),
        ];

        // Filter-based status counts
        // Note: Status progression is: created -> export_lc_opened -> btb_lc_opened -> yarn_received -> export_bills_added -> realization_completed -> closed
        // A file with both Export LCs and BTB LCs will be in "btb_lc_opened" status, not "export_lc_opened"
        $filterStatusStats = [
            'total' => $filteredFiles->count(),
            'export_lc_opened' => $filteredFiles->where('status', 'export_lc_opened')->count(),
            'btb_lc_opened' => $filteredFiles->where('status', 'btb_lc_opened')->count(),
            'realization_completed' => $filteredFiles->where('status', 'realization_completed')->count(),
            'closed' => $filteredFiles->where('status', 'closed')->count(),
        ];

        // Pagination
        $perPage = $request->get('per_page', 15);
        $files = $query->paginate($perPage);

        // Statistics
        $statistics = [
            'total' => File::count(),
            'created' => File::where('status', 'created')->count(),
            'export_lc_opened' => File::where('status', 'export_lc_opened')->count(),
            'btb_lc_opened' => File::where('status', 'btb_lc_opened')->count(),
            'yarn_received' => File::where('status', 'yarn_received')->count(),
            'export_bills_added' => File::where('status', 'export_bills_added')->count(),
            'realization_completed' => File::where('status', 'realization_completed')->count(),
            'closed' => File::where('status', 'closed')->count(),
        ];

        // Filter options for dropdowns
        $buyers = \App\Models\Buyer::orderBy('name')->get();
        $banks = \App\Models\System\Bank::orderBy('name')->get();
        $factories = \App\Models\System\Factory::orderBy('name')->get();

        // Export to Excel if requested
        if ($request->get('export') === 'excel') {
            return $this->exportToExcel($files, $request);
        }

        return view('import-export.files.index', compact('files', 'statistics', 'filterStats', 'filterStatusStats', 'buyers', 'banks', 'factories'));
    }

    /**
     * Show the form for creating a new file.
     */
    public function create()
    {
        $factories = \App\Models\System\Factory::orderBy('name')->get();
        $buyers = \App\Models\Buyer::orderBy('name')->get();
        $items = \App\Models\Style\Item::orderBy('name')->get();
        $banks = \App\Models\System\Bank::orderBy('name')->get();
        
        return view('import-export.files.create', compact('factories', 'buyers', 'items', 'banks'));
    }

    /**
     * Store a newly created file in storage.
     */
    public function store(StoreFileRequest $request)
    {
        $validatedData = $request->validated();
        $validatedData['created_by'] = Auth::id();
        $validatedData['status'] = 'created';

        $file = File::create($validatedData);

        return redirect()->route('import-export.files.show', $file)
            ->with('success', 'File created successfully. File No: ' . $file->file_no);
    }

    /**
     * Display the specified file (Summary Dashboard).
     */
    public function show(File $file)
    {
        $file->load([
            'factory',
            'buyer',
            'item',
            'bank',
            'exportLcs',
            'btbLcs.supplier',
            'yarnReceipts.btbLc',
            'exportBills',
            'statusLogs.updater'
        ]);

        // Calculate summaries
        $yarnBalance = $file->calculateYarnBalance();
        $exportBalance = $file->calculateExportBalance();
        $pendingRealization = $file->calculatePendingRealization();

        // BTB LC summaries with yarn received
        $btbLcsWithSummary = $file->btbLcs->map(function ($btbLc) {
            return [
                'btbLc' => $btbLc,
                'yarn_received' => $btbLc->getYarnReceived(),
                'yarn_balance' => $btbLc->getYarnBalance(),
            ];
        });

        return view('import-export.files.show', compact(
            'file',
            'yarnBalance',
            'exportBalance',
            'pendingRealization',
            'btbLcsWithSummary'
        ));
    }

    /**
     * Show the form for editing the specified file.
     */
    public function edit(File $file)
    {
        $file->load(['factory', 'buyer', 'item', 'bank']);
        $factories = \App\Models\System\Factory::orderBy('name')->get();
        $buyers = \App\Models\Buyer::orderBy('name')->get();
        $items = \App\Models\Style\Item::orderBy('name')->get();
        $banks = \App\Models\System\Bank::orderBy('name')->get();
        
        return view('import-export.files.edit', compact('file', 'factories', 'buyers', 'items', 'banks'));
    }

    /**
     * Update the specified file in storage.
     */
    public function update(UpdateFileRequest $request, File $file)
    {
        $validatedData = $request->validated();
        $validatedData['updated_by'] = Auth::id();

        $file->update($validatedData);
        
        // Update status if needed
        $file->updateStatus(null, 'File updated', Auth::id());

        return redirect()->route('import-export.files.show', $file)
            ->with('success', 'File updated successfully.');
    }

    /**
     * Remove the specified file from storage.
     */
    public function destroy(File $file)
    {
        $fileNo = $file->file_no;
        $file->delete();

        return redirect()->route('import-export.files.index')
            ->with('success', 'File deleted successfully. File No: ' . $fileNo);
    }

    /**
     * Export file summary to PDF/Excel.
     */
    public function export(Request $request, File $file)
    {
        $file->load([
            'factory',
            'buyer',
            'item',
            'bank',
            'exportLcs',
            'btbLcs.supplier',
            'yarnReceipts.btbLc',
            'exportBills'
        ]);

        $format = $request->get('format', 'json'); // json, pdf, excel

        if ($format === 'json') {
            return response()->json([
                'file' => $file,
                'file_info' => [
                    'file_no' => $file->file_no,
                    'factory' => $file->factory?->name,
                    'buyer' => $file->buyer?->name,
                    'item' => $file->item?->name,
                    'bank' => $file->bank?->name,
                    'job_no' => $file->job_no,
                    'ud_no' => $file->ud_no,
                    'ud_date' => $file->ud_date?->format('Y-m-d'),
                ],
                'export_lcs' => $file->exportLcs->map(function ($exportLc) {
                    return [
                        'export_lc_no' => $exportLc->export_lc_no,
                        'export_lc_date' => $exportLc->export_lc_date->format('Y-m-d'),
                        'order_qty' => $exportLc->order_qty,
                        'order_value' => $exportLc->order_value,
                        'yarn_required' => $exportLc->yarn_required,
                    ];
                }),
                'btb_lcs' => $file->btbLcs->map(function ($btbLc) {
                    return [
                        'btb_lc_no' => $btbLc->btb_lc_no,
                        'supplier' => $btbLc->supplier?->name,
                        'btb_lc_qty_kgs' => $btbLc->btb_lc_qty_kgs,
                        'btb_lc_value' => $btbLc->btb_lc_value,
                        'yarn_received' => $btbLc->getYarnReceived(),
                        'status' => $btbLc->status,
                    ];
                }),
                'yarn_summary' => [
                    'yarn_required' => $file->yarn_required,
                    'yarn_received' => $file->getTotalYarnReceived(),
                    'yarn_balance' => $file->calculateYarnBalance(),
                ],
                'export_bills' => $file->exportBills->map(function ($bill) {
                    return [
                        'invoice_no' => $bill->invoice_no,
                        'invoice_date' => $bill->invoice_date->format('Y-m-d'),
                        'export_qty' => $bill->export_qty,
                        'invoice_value' => $bill->invoice_value,
                        'realized_amount' => $bill->realized_amount,
                        'short_realized_amount' => $bill->short_realized_amount,
                    ];
                }),
                'financial_summary' => [
                    'lc_value' => $file->exportLcs->sum('order_value') ?: ($file->order_value ?: 0),
                    'total_invoice_value' => $file->getTotalInvoiceValue(),
                    'total_realized' => $file->getTotalRealizedAmount(),
                    'pending_realization' => $file->calculatePendingRealization(),
                ],
                'export_summary' => [
                    'order_qty' => $file->exportLcs->sum('order_qty') ?: ($file->order_qty ?: 0),
                    'total_export_qty' => $file->getTotalExportQty(),
                    'export_balance' => $file->calculateExportBalance(),
                ],
            ]);
        }

        // Handle PDF export
        if ($format === 'pdf') {
            return $this->exportToPdf($file);
        }

        // Handle Excel export
        if ($format === 'excel') {
            return $this->exportFileSummaryToExcel($file);
        }
        
        return redirect()->route('import-export.files.show', $file)
            ->with('error', 'Invalid export format specified.');
    }

    /**
     * Sync file data from ERP system (API endpoint).
     */
    public function syncFromErp(Request $request)
    {
        $request->validate([
            'file_no' => 'required|string',
            'factory_id' => 'nullable|exists:system_factories,id',
            'buyer_id' => 'nullable|exists:buyers,id',
            'item_id' => 'nullable|exists:items,id',
            'bank_id' => 'nullable|exists:banks,id',
            'job_no' => 'nullable|string',
            'order_qty' => 'nullable|integer',
            'order_value' => 'nullable|numeric',
        ]);

        try {
            $file = File::updateOrCreate(
                ['file_no' => $request->file_no],
                [
                    'factory_id' => $request->factory_id,
                    'buyer_id' => $request->buyer_id,
                    'item_id' => $request->item_id,
                    'bank_id' => $request->bank_id,
                    'job_no' => $request->job_no,
                    'order_qty' => $request->order_qty ?? 0,
                    'order_value' => $request->order_value ?? 0,
                    'status' => 'created',
                    'created_by' => auth()->id() ?? 1,
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'File synced successfully',
                'file' => $file,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error syncing file: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Export files list to Excel.
     */
    private function exportToExcel($files, Request $request)
    {
        // Create CSV content
        $headers = [
            'File No',
            'Factory',
            'Buyer', 
            'Bank',
            'Job No',
            'Export LC No',
            'Order Qty',
            'Order Value',
            'Yarn Required',
            'Yarn Received',
            'Yarn Balance',
            'Export Qty',
            'Export Balance',
            'Invoice Value',
            'Realized Amount',
            'Pending Realization',
            'Status',
            'Created Date'
        ];

        $fileName = 'import_export_files_' . date('Y-m-d_His') . '.csv';
        
        $callback = function() use ($files, $headers) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $headers);

            foreach ($files as $fileItem) {
                $yarnBalance = $fileItem->calculateYarnBalance();
                $exportBalance = $fileItem->calculateExportBalance();
                $pendingRealization = $fileItem->calculatePendingRealization();
                
                fputcsv($file, [
                    $fileItem->file_no,
                    $fileItem->factory?->name ?? 'N/A',
                    $fileItem->buyer?->name ?? 'N/A',
                    $fileItem->bank?->name ?? 'N/A',
                    $fileItem->job_no ?? 'N/A',
                    $fileItem->exportLcs->pluck('export_lc_no')->implode(', ') ?: ($fileItem->export_lc_no ?? 'N/A'),
                    $fileItem->exportLcs->sum('order_qty') ?: ($fileItem->order_qty ?? 0),
                    $fileItem->exportLcs->sum('order_value') ?: ($fileItem->order_value ?? 0),
                    $fileItem->exportLcs->sum('yarn_required') ?: ($fileItem->yarn_required ?? 0),
                    $fileItem->getTotalYarnReceived(),
                    $yarnBalance,
                    $fileItem->getTotalExportQty(),
                    $exportBalance,
                    $fileItem->getTotalInvoiceValue(),
                    $fileItem->getTotalRealizedAmount(),
                    $pendingRealization,
                    ucfirst(str_replace('_', ' ', $fileItem->status)),
                    $fileItem->created_at->format('Y-m-d H:i:s')
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"'
        ]);
    }

    /**
     * Export single file summary to PDF.
     */
    private function exportToPdf(File $file)
    {
        $file->load([
            'factory', 'buyer', 'item', 'bank', 'exportLcs', 
            'btbLcs.supplier', 'yarnReceipts.btbLc', 'exportBills', 'statusLogs.updater'
        ]);

        // Calculate summaries
        $yarnBalance = $file->calculateYarnBalance();
        $exportBalance = $file->calculateExportBalance();
        $pendingRealization = $file->calculatePendingRealization();

        // BTB LC summaries
        $btbLcsWithSummary = $file->btbLcs->map(function ($btbLc) {
            return [
                'btbLc' => $btbLc,
                'yarn_received' => $btbLc->getYarnReceived(),
                'yarn_balance' => $btbLc->getYarnBalance(),
            ];
        });

        $data = [
            'file' => $file,
            'yarnBalance' => $yarnBalance,
            'exportBalance' => $exportBalance,
            'pendingRealization' => $pendingRealization,
            'btbLcsWithSummary' => $btbLcsWithSummary,
            'exportDate' => now()->format('d M Y, g:i A'),
        ];

        // Create PDF using basic HTML to PDF conversion
        $html = view('import-export.reports.file-summary-pdf', $data)->render();
        
        $fileName = 'file_summary_' . $file->file_no . '_' . date('Ymd_His') . '.pdf';
        
        // Using basic PDF generation - you can enhance this with dompdf if installed
        return response($html, 200, [
            'Content-Type' => 'text/html',
            'Content-Disposition' => 'inline; filename="' . $fileName . '"'
        ]);
    }

    /**
     * Export single file summary to Excel.
     */
    private function exportFileSummaryToExcel(File $file)
    {
        $file->load([
            'factory', 'buyer', 'item', 'bank', 'exportLc', 
            'btbLcs.supplier', 'yarnReceipts', 'exportBills'
        ]);

        $fileName = 'file_summary_' . $file->file_no . '_' . date('Ymd_His') . '.csv';
        
        $callback = function() use ($file) {
            $output = fopen('php://output', 'w');
            
            // File Info Section
            fputcsv($output, ['IMPORT EXPORT FILE SUMMARY']);
            fputcsv($output, []);
            fputcsv($output, ['File Information']);
            fputcsv($output, ['File No', $file->file_no]);
            fputcsv($output, ['Factory', $file->factory?->name ?? 'N/A']);
            fputcsv($output, ['Buyer', $file->buyer?->name ?? 'N/A']);
            fputcsv($output, ['Bank', $file->bank?->name ?? 'N/A']);
            fputcsv($output, ['Job No', $file->job_no ?? 'N/A']);
            fputcsv($output, ['Status', ucfirst(str_replace('_', ' ', $file->status))]);
            fputcsv($output, []);

            // Export LC Section
            if ($file->exportLc) {
                fputcsv($output, ['Export LC Information']);
                fputcsv($output, ['Export LC No', $file->exportLc->export_lc_no]);
                fputcsv($output, ['Export LC Date', $file->exportLc->export_lc_date->format('d M Y')]);
                fputcsv($output, ['Order Qty', number_format($file->exportLc->order_qty) . ' Pcs']);
                fputcsv($output, ['Order Value', '$' . number_format($file->exportLc->order_value, 2)]);
                fputcsv($output, ['Yarn Required', number_format($file->exportLc->yarn_required, 3) . ' Kgs']);
                fputcsv($output, []);
            }

            // Yarn Summary
            fputcsv($output, ['Yarn Summary']);
            fputcsv($output, ['Yarn Required', number_format($file->exportLc?->yarn_required ?? $file->yarn_required ?? 0, 3) . ' Kgs']);
            fputcsv($output, ['Yarn Received', number_format($file->getTotalYarnReceived(), 3) . ' Kgs']);
            fputcsv($output, ['Yarn Balance', number_format($file->calculateYarnBalance(), 3) . ' Kgs']);
            fputcsv($output, []);

            // BTB LC Details
            fputcsv($output, ['BTB LC Details']);
            fputcsv($output, ['BTB LC No', 'Date', 'Supplier', 'Qty (Kgs)', 'Value', 'RMG Qty', 'Yarn Received', 'Balance', 'Status']);
            foreach ($file->btbLcs as $btbLc) {
                fputcsv($output, [
                    $btbLc->btb_lc_no,
                    $btbLc->btb_lc_date->format('d M Y'),
                    $btbLc->supplier?->name ?? 'N/A',
                    number_format($btbLc->btb_lc_qty_kgs, 3),
                    '$' . number_format($btbLc->btb_lc_value, 2),
                    number_format($btbLc->rmg_qty, 3),
                    number_format($btbLc->getYarnReceived(), 3),
                    number_format($btbLc->getYarnBalance(), 3),
                    ucfirst($btbLc->status)
                ]);
            }
            fputcsv($output, []);

            // Export Bills Details
            fputcsv($output, ['Export Bills Details']);
            fputcsv($output, ['Invoice No', 'Date', 'Exp No', 'Export Qty', 'Invoice Value', 'Realized Amount', 'Short Realized', 'Realization Date']);
            foreach ($file->exportBills as $bill) {
                fputcsv($output, [
                    $bill->invoice_no,
                    $bill->invoice_date->format('d M Y'),
                    $bill->exp_no ?? 'N/A',
                    number_format($bill->export_qty) . ' Pcs',
                    '$' . number_format($bill->invoice_value, 2),
                    '$' . number_format($bill->realized_amount, 2),
                    '$' . number_format($bill->short_realized_amount, 2),
                    $bill->realization_date ? $bill->realization_date->format('d M Y') : 'N/A'
                ]);
            }
            fputcsv($output, []);

            // Financial Summary
            fputcsv($output, ['Financial Summary']);
            fputcsv($output, ['LC Value', '$' . number_format($file->exportLc ? $file->exportLc->order_value : $file->order_value, 2)]);
            fputcsv($output, ['Total Invoice Value', '$' . number_format($file->getTotalInvoiceValue(), 2)]);
            fputcsv($output, ['Total Realized', '$' . number_format($file->getTotalRealizedAmount(), 2)]);
            fputcsv($output, ['Pending Realization', '$' . number_format($file->calculatePendingRealization(), 2)]);
            fputcsv($output, []);

            // Export Summary
            fputcsv($output, ['Export Summary']);
            fputcsv($output, ['Order Qty', number_format($file->exportLc ? $file->exportLc->order_qty : $file->order_qty) . ' Pcs']);
            fputcsv($output, ['Total Export Qty', number_format($file->getTotalExportQty()) . ' Pcs']);
            fputcsv($output, ['Export Balance', number_format($file->calculateExportBalance()) . ' Pcs']);
            fputcsv($output, []);

            fputcsv($output, ['Generated on', now()->format('d M Y, g:i A')]);
            
            fclose($output);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"'
        ]);
    }
}

