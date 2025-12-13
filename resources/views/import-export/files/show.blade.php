@extends('layouts.vertical', ['title' => 'File Summary - ' . $file->file_no])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Import Export Statement', 'title' => 'File Summary: ' . $file->file_no])

<style>
    .slim-btn {
        font-size: 11px !important;
        padding: 4px 10px !important;
        line-height: 1.1 !important;
        border-radius: 3px !important;
    }
</style>

<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">

            <!-- LEFT SIDE : Status Badge -->
            <div>
                <span class="badge bg-{{ $file->status_badge }} fs-6">
                    {{ ucfirst(str_replace('_', ' ', $file->status)) }}
                </span>
            </div>

            <!-- RIGHT SIDE : ACTION BUTTONS -->
            <div class="d-flex gap-1 flex-wrap justify-content-end">

                <a href="{{ route('import-export.files.btb-lcs.create', $file) }}"
                   class="btn btn-primary slim-btn">
                    <i class="ti ti-plus"></i> BTB LC
                </a>

                <a href="{{ route('import-export.files.yarn-receipts.create', $file) }}"
                   class="btn btn-success slim-btn">
                    <i class="ti ti-plus"></i> Yarn Receipt
                </a>

                <a href="{{ route('import-export.files.export-bills.create', $file) }}"
                   class="btn btn-info slim-btn">
                    <i class="ti ti-plus"></i> Export Bill
                </a>

                @if(!$file->exportLc)
                <a href="{{ route('import-export.files.export-lcs.create', $file) }}"
                   class="btn btn-warning slim-btn">
                    <i class="ti ti-plus"></i> Export LC
                </a>
                @endif

                <a href="{{ route('import-export.files.export', $file) }}?format=pdf"
                   class="btn btn-outline-secondary slim-btn">
                    <i class="ti ti-file-type-pdf"></i> PDF
                </a>

                <a href="{{ route('import-export.files.export', $file) }}?format=excel"
                   class="btn btn-outline-secondary slim-btn">
                    <i class="ti ti-file-type-xls"></i> Excel
                </a>

                <a href="{{ route('import-export.files.edit', $file) }}"
                   class="btn btn-outline-primary slim-btn">
                    <i class="ti ti-pencil"></i> Edit
                </a>

                <a href="{{ route('import-export.files.index') }}"
                   class="btn btn-outline-secondary slim-btn">
                    <i class="ti ti-arrow-left"></i> Back
                </a>

            </div>
        </div>
    </div>
</div>


    <!-- File Info Card -->
    <div class="row mb-1">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="ti ti-file me-2"></i>File Information
                    </h4>
                </div>
                <div class="card-body p-2">
    <div class="row g-0 border">
        <!-- LEFT SIDE -->
        <div class="col-md-6 border-end p-2">
            <div class="row mb-1">
                <div class="col-5 text-mid">File No :</div>
                <div class="col-5 fw-bold text-small">{{ $file->file_no }}</div>
            </div>

            <div class="row mb-1">
                <div class="col-5 text-mid">Factory :</div>
                <div class="col-5 fw-bold text-small">{{ $file->factory->name ?? 'N/A' }}</div>
            </div>

            <div class="row mb-1">
                <div class="col-5 text-mid">Item :</div>
                <div class="col-5 fw-bold text-small">{{ $file->item->name ?? 'N/A' }}</div>
            </div>

            <div class="row mb-1">
                <div class="col-5 text-mid">UD Date :</div>
                <div class="col-5 fw-bold text-small">{{ $file->ud_date ? $file->ud_date->format('d M Y') : 'N/A' }}</div>
            </div>

            <div class="row mb-1">
                <div class="col-5 text-mid">Shipment Start :</div>
                <div class="col-5 fw-bold text-small">{{ $file->shipment_start_date ? $file->shipment_start_date->format('d M Y') : 'N/A' }}</div>
            </div>
        </div>

        <!-- RIGHT SIDE -->
        <div class="col-md-6 p-2">
            <div class="row mb-1">
                <div class="col-5 text-mid">Buyer :</div>
                <div class="col-5 fw-bold text-small">{{ $file->buyer->name ?? 'N/A' }}</div>
            </div>

            <div class="row mb-1">
                <div class="col-5 text-mid">Bank :</div>
                <div class="col-5 fw-bold text-small">{{ $file->bank->name ?? 'N/A' }}</div>
            </div>

            <div class="row mb-1">
                <div class="col-5 text-mid">UD No :</div>
                <div class="col-5 fw-bold text-small">{{ $file->ud_no ?? 'N/A' }}</div>
            </div>

            <div class="row mb-1">
                <div class="col-5 text-mid">Job No :</div>
                <div class="col-5 fw-bold text-small">{{ $file->job_no ?? 'N/A' }}</div>
            </div>

            <div class="row mb-1">
                <div class="col-5 text-mid">Shipment End :</div>
                <div class="col-5 fw-bold text-small">{{ $file->shipment_end_date ? $file->shipment_end_date->format('d M Y') : 'N/A' }}</div>
            </div>
        </div>
    </div>
</div>

            </div>
        </div>
    </div>

    <!-- Export LCs Summary -->
    <div class="row mb-1">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="ti ti-file-export me-2"></i>Export LCs Summary ({{ $file->exportLcs->count() }})
                    </h4>
                    <a href="{{ route('import-export.files.export-lcs.create', $file) }}" class="btn btn-xs btn-primary" style="font-size: 11px; padding: 2px 6px;">
                        <i class="ti ti-plus" style="font-size: 10px;"></i>Add Export LC
                    </a>
                </div>
                <div class="card-body">
                    @if($file->exportLcs->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-borderless">
                                <thead>
                                    <tr>
                                        <th>LC No</th>
                                        <th>Date</th>
                                        <th>Order Qty</th>
                                        <th>Order Value</th>
                                        <th>Yarn Required</th>
                                        <th>Per Pcs Yarn</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($file->exportLcs as $exportLc)
                                    <tr>
                                        <td>{{ $exportLc->export_lc_no }}</td>
                                        <td>{{ $exportLc->export_lc_date->format('d M Y') }}</td>
                                        <td>{{ number_format($exportLc->order_qty) }} Pcs</td>
                                        <td>${{ number_format($exportLc->order_value, 2) }}</td>
                                        <td>{{ number_format($exportLc->yarn_required, 2) }} Kgs</td>
                                        <td>{{ $exportLc->per_pcs_yarn ? number_format($exportLc->per_pcs_yarn, 2) . ' Kgs' : '-' }}</td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('import-export.files.export-lcs.edit', [$file, $exportLc]) }}" class="text-primary btn btn-sm btn-outline-primary p-0 border-0 bg-transparent">
                                                    <i class="ti ti-pencil"></i>
                                                </a>
                                                <button type="button" class="text-danger btn btn-sm btn-outline-danger p-0 border-0 bg-transparent" onclick="deleteExportLc({{ $exportLc->id }})">
                                                    <i class="ti ti-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="table-secondary">
                                        <th colspan="2">Total</th>
                                        <th>{{ number_format($file->exportLcs->sum('order_qty')) }} Pcs</th>
                                        <th>${{ number_format($file->exportLcs->sum('order_value'), 2) }}</th>
                                        <th>{{ number_format($file->exportLcs->sum('yarn_required'), 2) }} Kgs</th>
                                        <th colspan="2">-</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info mb-0">
                            <i class="ti ti-info-circle me-2"></i>No Export LC added yet. 
                            <a href="{{ route('import-export.files.export-lcs.create', $file) }}" class="alert-link">Add Export LC</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Yarn Summary Card -->
    <style>
        .summary-card {
            padding: 10px 12px !important;
            border-width: 1.5px !important;
        }
        .summary-card h5 {
            font-size: 14px;
            margin-bottom: 4px;
        }
        .summary-card h3 {
            font-size: 20px;
            margin: 0;
            font-weight: 600;
        }
        .balance-badge {
            position: absolute;
            top: 6px;
            right: 10px;
            font-size: 10px;
            padding: 3px 6px;
        }
    </style>

    <div class="row mb-1">

        <!-- Yarn Required -->
        <div class="col-md-4">
            <div class="card border-{{ $file->yarn_balance_color }} summary-card">
                <div class="card-body text-center p-2">
                    <h5 class="text-muted">Yarn Required</h5>
                    <h3>{{ number_format($file->yarn_required, 2) }} Kgs</h3>
                </div>
            </div>
        </div>

        <!-- Yarn Received -->
        <div class="col-md-4">
            <div class="card border-{{ $file->yarn_balance_color }} summary-card">
                <div class="card-body text-center p-2">
                    <h5 class="text-muted">Yarn Received</h5>
                    <h3>{{ number_format($file->getTotalYarnReceived(), 2) }} Kgs</h3>
                </div>
            </div>
        </div>

        <!-- Yarn Balance -->
        <div class="col-md-4">
            <div class="card border-{{ $file->yarn_balance_color }} summary-card position-relative">
                
                <!-- Top Right Status Badge -->
                @if($yarnBalance == 0)
                    <span class="badge bg-success balance-badge">Complete</span>
                @elseif($file->getTotalYarnReceived() > 0)
                    <span class="badge bg-warning balance-badge">Partial</span>
                @else
                    <span class="badge bg-danger balance-badge">Pending</span>
                @endif

                <div class="card-body text-center p-2">
                    <h5 class="text-muted">Yarn Balance</h5>
                    <h3 class="text-{{ $file->yarn_balance_color }}">
                        {{ number_format($yarnBalance, 2) }} Kgs
                    </h3>
                </div>
            </div>
        </div>

    </div>


    <!-- BTB LC Summary Table -->
    <div class="row mb-1">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="ti ti-file-import me-2"></i>BTB LC Summary
                    </h4>
                    <a href="{{ route('import-export.files.btb-lcs.create', $file) }}" class="btn btn-xs btn-primary" style="font-size: 11px; padding: 2px 6px;">
                        <i class="ti ti-plus" style="font-size: 10px;"></i>Add BTB LC
                    </a>
                </div>
                <div class="card-body">
                    @if($btbLcsWithSummary->count() > 0)
                        <div class="table-responsive" style="overflow-x: auto; white-space: nowrap;">
                            <table class="table table-bordered table-hover" style="min-width: 1700px;">
                                <thead>
                                    <tr>
                                        <th style="min-width: 100px;">BTB LC No</th>
                                        <th style="min-width: 90px;">Date</th>
                                        <th style="min-width: 120px;">Export LC</th>
                                        <th style="min-width: 240px;">Supplier</th>
                                        <th style="min-width: 100px;">Accessories Item</th>
                                        <th style="min-width: 80px;">BTB Qtyx (Kgs)</th>
                                        <th style="min-width: 80px;">BTB LC Value</th>
                                        <th style="min-width: 80px;">RMG Qty</th>
                                        <th style="min-width: 100px;">UD AMD No</th>
                                        <th style="min-width: 70px;">Yarn Qty in UD (Kgs)</th>
                                        <th style="min-width: 70px;">RMG Qty in UD (Kgs)</th>
                                        <th style="min-width: 70px;">Yarn Received</th>
                                        <th style="min-width: 70px;">Balance</th>
                                        <th style="min-width: 50px;">Status</th>
                                        <th style="min-width: 200px;">Remarks</th>
                                        <th style="min-width: 50px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($btbLcsWithSummary as $item)
                                        @php $btbLc = $item['btbLc']; @endphp
                                        <tr>
                                            <td>{{ $btbLc->btb_lc_no }}</td>
                                            <td>{{ $btbLc->btb_lc_date->format('d M Y') }}</td>
                                            <td>{{ $btbLc->exportLc ? $btbLc->exportLc->export_lc_no : 'N/A' }}</td>
                                            <td>{{ $btbLc->supplier ? $btbLc->supplier->name : 'N/A' }}</td>
                                            <td>{{ $btbLc->accessories_item ?? 'N/A' }}</td>
                                            <td>{{ number_format($btbLc->btb_lc_qty_kgs, 2) }}</td>
                                            <td>${{ number_format($btbLc->btb_lc_value, 2) }}</td>
                                            <td>{{ number_format($btbLc->rmg_qty, 2) }}</td>
                                            <td>{{ $btbLc->ud_amd_no ?? 'N/A' }}</td>
                                            <td>{{ $btbLc->yarn_qty_in_ud ? number_format($btbLc->yarn_qty_in_ud, 2) : 'N/A' }}</td>
                                            <td>{{ $btbLc->rmg_qty_in_ud ? number_format($btbLc->rmg_qty_in_ud, 2) : 'N/A' }}</td>
                                            <td>{{ number_format($item['yarn_received'], 2) }}</td>
                                            <td>{{ number_format($item['yarn_balance'], 2) }}</td>
                                            <td>
                                                <span class="badge bg-{{ $btbLc->status_badge }}">
                                                    {{ ucfirst($btbLc->status) }}
                                                </span>
                                            </td>
                                            <td>{{ $btbLc->remarks ?? 'N/A' }}</td>
                                            <td>
                                                <a href="{{ route('import-export.files.btb-lcs.edit', [$file, $btbLc]) }}" class="text-primary btn btn-sm btn-outline-primary p-0 border-0 bg-transparent">
                                                    <i class="ti ti-pencil"></i>
                                                </a>
                                                <form action="{{ route('import-export.files.btb-lcs.destroy', [$file, $btbLc]) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-danger btn btn-sm btn-outline-danger p-0 border-0 bg-transparent">
                                                        <i class="ti ti-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="table-info">
                                        <th colspan="5">Total</th>
                                        <th>{{ number_format($file->btbLcs->sum('btb_lc_qty_kgs'), 2) }}</th>
                                        <th>${{ number_format($file->btbLcs->sum('btb_lc_value'), 2) }}</th>
                                        <th>{{ number_format($file->btbLcs->sum('rmg_qty'), 2) }}</th>
                                        <th>-</th>
                                        <th>{{ $file->btbLcs->sum('yarn_qty_in_ud') ? number_format($file->btbLcs->sum('yarn_qty_in_ud'), 2) : 'N/A' }}</th>
                                        <th>{{ $file->btbLcs->sum('rmg_qty_in_ud') ? number_format($file->btbLcs->sum('rmg_qty_in_ud'), 2) : 'N/A' }}</th>
                                        <th>{{ number_format($file->getTotalYarnReceived(), 2) }}</th>
                                        <th>{{ number_format($yarnBalance, 2) }}</th>
                                        <th colspan="3"></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info mb-0">
                            <i class="ti ti-info-circle me-2"></i>No BTB LC added yet. 
                            <a href="{{ route('import-export.files.btb-lcs.create', $file) }}" class="alert-link">Add BTB LC</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Yarn Receipts Summary Table -->
    <div class="row mb-1">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="ti ti-package-import me-2"></i>Yarn Receipts Summary ({{ $file->yarnReceipts->count() }})
                    </h4>
                    <a href="{{ route('import-export.files.yarn-receipts.create', $file) }}" class="btn btn-xs btn-primary" style="font-size: 11px; padding: 2px 6px;">
                        <i class="ti ti-plus" style="font-size: 10px;"></i>Add Yarn Receipt
                    </a>
                </div>
                <div class="card-body">
                    @if($file->yarnReceipts->count() > 0)
                        <div class="table-responsive" style="overflow-x: auto; white-space: nowrap;">
                            <table class="table table-bordered table-hover" style="min-width: 1000px;">
                                <thead>
                                    <tr>
                                        <th style="min-width: 120px;">BTB LC</th>
                                        <th style="min-width: 120px;">Yarn Received Qty (Kgs)</th>
                                        <th style="min-width: 120px;">Received Date</th>
                                        <th style="min-width: 120px;">Bill Entry No</th>
                                        <th style="min-width: 120px;">BTMEA No</th>
                                        <th style="min-width: 120px;">Entry Date</th>
                                        <th style="min-width: 200px;">Remarks</th>
                                        <th style="min-width: 50px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($file->yarnReceipts as $receipt)
                                        <tr>
                                            <td>{{ $receipt->btbLc ? $receipt->btbLc->btb_lc_no : 'N/A' }}</td>
                                            <td>{{ number_format($receipt->yarn_received_qty, 2) }}</td>
                                            <td>{{ $receipt->received_date ? $receipt->received_date->format('d M Y') : 'N/A' }}</td>
                                            <td>{{ $receipt->bill_entry_no ?? 'N/A' }}</td>
                                            <td>{{ $receipt->btmea_no ?? 'N/A' }}</td>
                                            <td>{{ $receipt->entry_date ? $receipt->entry_date->format('d M Y') : 'N/A' }}</td>
                                            <td>{{ $receipt->remarks ?? 'N/A' }}</td>
                                            <td>
                                                <a href="{{ route('import-export.files.yarn-receipts.edit', [$file, $receipt]) }}" class="text-primary btn btn-sm btn-outline-primary p-0 border-0 bg-transparent">
                                                    <i class="ti ti-pencil"></i>
                                                </a>
                                                <form action="{{ route('import-export.files.yarn-receipts.destroy', [$file, $receipt]) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-danger btn btn-sm btn-outline-danger p-0 border-0 bg-transparent">
                                                        <i class="ti ti-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="table-success">
                                        <th>Total</th>
                                        <th>{{ number_format($file->getTotalYarnReceived(), 2) }} Kgs</th>
                                        <th colspan="6"></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info mb-0">
                            <i class="ti ti-info-circle me-2"></i>No Yarn Receipt added yet. 
                            <a href="{{ route('import-export.files.yarn-receipts.create', $file) }}" class="alert-link">Add Yarn Receipt</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Export Bills Summary Table -->
    <div class="row mb-1">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="ti ti-receipt me-2"></i>Export Bills / Invoices Summary
                    </h4>
                    <a href="{{ route('import-export.files.export-bills.create', $file) }}" class="btn btn-xs btn-primary" style="font-size: 11px; padding: 2px 6px;">
                        <i class="ti ti-plus" style="font-size: 10px;"></i>Add Export Bill
                    </a>
                </div>
                <div class="card-body">
                    @if($file->exportBills->count() > 0)
                        <div class="table-responsive" style="overflow-x: auto; white-space: nowrap;">
                            <table class="table table-bordered table-hover" style="min-width: 2000px;">
                                <thead>
                                    <tr>
                                        <th style="min-width: 100px;">Invoice No</th>
                                        <th style="min-width: 90px;">Invoice Date</th>
                                        <th style="min-width: 60px;">Exp No</th>
                                        <th style="min-width: 90px;">Exp Date</th>
                                        <th style="min-width: 70px;">Export Qty</th>
                                        <th style="min-width: 70px;">Net Weight</th>
                                        <th style="min-width: 70px;">Invoice Value</th>
                                        <th style="min-width: 70px;">Realized Amount</th>
                                        <th style="min-width: 70px;">Realization Date</th>
                                        <th style="min-width: 70px;">Short Realized</th>
                                        <th style="min-width: 100px;">BL/AWB</th>
                                        <th style="min-width: 90px;">BL/AWB Date</th>
                                        <th style="min-width: 90px;">Shipping Bill</th>
                                        <th style="min-width: 90px;">Shipping Bill Date</th>
                                        <th style="min-width: 100px;">Bank Bill</th>
                                        <th style="min-width: 90px;">Bank Bill Date</th>
                                        <th style="min-width: 120px;">Master LC No</th>
                                        <th style="min-width: 90px;">Master LC Date</th>
                                        <th style="min-width: 200px;">Remarks</th>
                                        <th style="min-width: 50px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($file->exportBills as $bill)
                                        <tr>
                                            <td>{{ $bill->invoice_no }}</td>
                                            <td>{{ $bill->invoice_date->format('d M Y') }}</td>
                                            <td>{{ $bill->exp_no ?? 'N/A' }}</td>
                                            <td>{{ $bill->exp_date ? $bill->exp_date->format('d M Y') : 'N/A' }}</td>
                                            <td>{{ number_format($bill->export_qty) }}</td>
                                            <td>{{ number_format($bill->net_weight, 2) }}</td>
                                            <td>${{ number_format($bill->invoice_value, 2) }}</td>
                                            <td>${{ number_format($bill->realized_amount, 2) }}</td>
                                            <td>{{ $bill->realization_date ? $bill->realization_date->format('d M Y') : 'N/A' }}</td>
                                            <td>${{ number_format($bill->short_realized_amount, 2) }}</td>
                                            <td>{{ $bill->bl_awb ?? 'N/A' }}</td>
                                            <td>{{ $bill->bl_awb_date ? $bill->bl_awb_date->format('d M Y') : 'N/A' }}</td>
                                            <td>{{ $bill->shipping_bill ?? 'N/A' }}</td>
                                            <td>{{ $bill->shipping_bill_date ? $bill->shipping_bill_date->format('d M Y') : 'N/A' }}</td>
                                            <td>{{ $bill->bank_bill ?? 'N/A' }}</td>
                                            <td>{{ $bill->bank_bill_date ? $bill->bank_bill_date->format('d M Y') : 'N/A' }}</td>
                                            <td>{{ $bill->master_lc_no ?? 'N/A' }}</td>
                                            <td>{{ $bill->master_lc_date ? $bill->master_lc_date->format('d M Y') : 'N/A' }}</td>
                                            <td>{{ $bill->remarks ?? 'N/A' }}</td>
                                            <td>
                                                <a href="{{ route('import-export.files.export-bills.edit', [$file, $bill]) }}" class="text-primary btn btn-sm btn-outline-primary p-0 border-0 bg-transparent">
                                                    <i class="ti ti-pencil"></i>
                                                </a>
                                                <form action="{{ route('import-export.files.export-bills.destroy', [$file, $bill]) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-danger btn btn-sm btn-outline-danger p-0 border-0 bg-transparent">
                                                        <i class="ti ti-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="table-info">
                                        <th colspan="4">Total</th>
                                        <th>{{ number_format($file->getTotalExportQty()) }}</th>
                                        <th>{{ number_format($file->exportBills->sum('net_weight'), 2) }}</th>
                                        <th>${{ number_format($file->getTotalInvoiceValue(), 2) }}</th>
                                        <th>${{ number_format($file->getTotalRealizedAmount(), 2) }}</th>
                                        <th colspan="1"></th>
                                        <th>${{ number_format($file->getTotalShortRealized(), 2) }}</th>
                                        <th colspan="9"></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info mb-0">
                            <i class="ti ti-info-circle me-2"></i>No Export Bills added yet. 
                            <a href="{{ route('import-export.files.export-bills.create', $file) }}" class="alert-link">Add Export Bill</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Financial Realization Summary -->
    <div class="row mb-1">
        <div class="col-12">
            <div class="card border-{{ $file->pending_realization_color }}">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="ti ti-currency-dollar me-2"></i>Financial Realization Summary
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <p class="mb-1"><strong>LC Value:</strong></p>
                            <h4 class="mb-0">${{ number_format($file->exportLcs->sum('order_value') ?: $file->order_value, 2) }}</h4>
                        </div>
                        <div class="col-md-3">
                            <p class="mb-1"><strong>Total Invoice Value:</strong></p>
                            <h4 class="mb-0">${{ number_format($file->getTotalInvoiceValue(), 2) }}</h4>
                        </div>
                        <div class="col-md-3">
                            <p class="mb-1"><strong>Total Realized:</strong></p>
                            <h4 class="mb-0 text-success">${{ number_format($file->getTotalRealizedAmount(), 2) }}</h4>
                        </div>
                        <div class="col-md-3">
                            <p class="mb-1"><strong>Pending Realization:</strong></p>
                            <h4 class="mb-0 text-{{ $file->pending_realization_color }}">
                                ${{ number_format($pendingRealization, 2) }}
                            </h4>
                            @if($pendingRealization == 0 && $file->getTotalRealizedAmount() > 0)
                                <span class="badge bg-success">Complete</span>
                            @elseif($pendingRealization > 0 && $file->getTotalRealizedAmount() > 0)
                                <span class="badge bg-warning">Partial</span>
                            @else
                                <span class="badge bg-danger">Pending</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Export Balance Summary -->
    <div class="row mb-1">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="ti ti-package me-2"></i>Export Balance Summary
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <p class="mb-1"><strong>Order Qty:</strong></p>
                            <h4 class="mb-0">{{ number_format($file->exportLcs->sum('order_qty') ?: $file->order_qty) }} Pcs</h4>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-1"><strong>Total Export Qty:</strong></p>
                            <h4 class="mb-0">{{ number_format($file->getTotalExportQty()) }} Pcs</h4>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-1"><strong>Export Balance:</strong></p>
                            <h4 class="mb-0 {{ $exportBalance > 0 ? 'text-warning' : 'text-success' }}">
                                {{ number_format($exportBalance) }} Pcs
                            </h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Status History -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="ti ti-history me-2"></i>Status History
                    </h4>
                    <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#statusHistoryCollapse" aria-expanded="false">
                        <i class="ti ti-chevron-down"></i>
                    </button>
                </div>
                <div class="collapse" id="statusHistoryCollapse">
                    <div class="card-body">
                        @if($file->statusLogs && $file->statusLogs->count() > 0)
                            <div class="timeline">
                                @foreach($file->statusLogs->sortByDesc('created_at') as $log)
                                    <div class="timeline-item">
                                        <div class="timeline-marker bg-{{ $log->new_status === 'realization_completed' || $log->new_status === 'closed' ? 'success' : ($log->new_status === 'created' ? 'secondary' : 'primary') }}"></div>
                                        <div class="timeline-content">
                                            <h6 class="mb-1">
                                                <span class="badge bg-{{ $log->new_status === 'realization_completed' || $log->new_status === 'closed' ? 'success' : ($log->new_status === 'created' ? 'secondary' : 'primary') }}">
                                                    {{ ucwords(str_replace('_', ' ', $log->new_status)) }}
                                                </span>
                                                <small class="text-muted ms-2">{{ $log->created_at->format('d M Y, g:i A') }}</small>
                                            </h6>
                                            @if($log->remarks)
                                                <p class="text-muted mb-1">{{ $log->remarks }}</p>
                                            @endif
                                            @if($log->updater)
                                                <small class="text-muted">Updated by: {{ $log->updater->name }}</small>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="timeline">
                                <!-- Current Status -->
                                <div class="timeline-item">
                                    <div class="timeline-marker bg-{{ $file->status === 'realization_completed' || $file->status === 'closed' ? 'success' : ($file->status === 'created' ? 'secondary' : 'primary') }}"></div>
                                    <div class="timeline-content">
                                        <h6 class="mb-1">
                                            <span class="badge bg-{{ $file->status_badge }}">
                                                {{ ucwords(str_replace('_', ' ', $file->status)) }}
                                            </span>
                                            <small class="text-muted ms-2">Current Status</small>
                                        </h6>
                                        <p class="text-muted mb-1">File is currently in {{ ucwords(str_replace('_', ' ', $file->status)) }} status</p>
                                        <small class="text-muted">Last updated: {{ $file->updated_at->format('d M Y, g:i A') }}</small>
                                    </div>
                                </div>
                                
                                <!-- Created Status -->
                                <div class="timeline-item">
                                    <div class="timeline-marker bg-secondary"></div>
                                    <div class="timeline-content">
                                        <h6 class="mb-1">
                                            <span class="badge bg-secondary">Created</span>
                                            <small class="text-muted ms-2">{{ $file->created_at->format('d M Y, g:i A') }}</small>
                                        </h6>
                                        <p class="text-muted mb-1">File {{ $file->file_no }} was created</p>
                                        @if($file->creator)
                                            <small class="text-muted">Created by: {{ $file->creator->name }}</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

<style>
.timeline {
    position: relative;
    padding: 0;
}

.timeline-item {
    position: relative;
    padding-left: 30px;
    margin-bottom: 20px;
}

.timeline-item:not(:last-child)::before {
    content: '';
    position: absolute;
    left: 8px;
    top: 20px;
    bottom: -20px;
    width: 2px;
    background-color: #dee2e6;
}

.timeline-marker {
    position: absolute;
    left: 0;
    top: 5px;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    border: 2px solid #fff;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.timeline-content {
    background: #f8f9fa;
    padding: 10px 15px;
    border-radius: 8px;
    border-left: 3px solid #007bff;
}
</style>

<script>
function deleteExportLc(exportLcId) {
    if (confirm('Are you sure you want to delete this Export LC? This action cannot be undone.')) {
        // Create a form to submit DELETE request
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/apps/import-export/files/{{ $file->id }}/export-lcs/${exportLcId}`;
        
        // Add CSRF token
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '{{ csrf_token() }}';
        form.appendChild(csrfInput);
        
        // Add method override for DELETE
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        form.appendChild(methodInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

