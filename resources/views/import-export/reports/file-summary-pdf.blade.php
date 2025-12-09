<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Import Export File Summary - {{ $file->file_no }}</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            font-size: 12px; 
            margin: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .company-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .report-title {
            font-size: 16px;
            color: #333;
        }
        .section {
            margin-bottom: 20px;
            page-break-inside: avoid;
        }
        .section-title {
            background-color: #f8f9fa;
            padding: 8px;
            border: 1px solid #ddd;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .info-table th, .info-table td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: left;
        }
        .info-table th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        .two-column {
            display: flex;
            justify-content: space-between;
        }
        .column {
            width: 48%;
        }
        .status-badge {
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
        }
        .status-success { background-color: #d4edda; color: #155724; }
        .status-warning { background-color: #fff3cd; color: #856404; }
        .status-danger { background-color: #f8d7da; color: #721c24; }
        .text-success { color: #28a745; font-weight: bold; }
        .text-warning { color: #ffc107; font-weight: bold; }
        .text-danger { color: #dc3545; font-weight: bold; }
        .summary-cards {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }
        .summary-card {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
            width: 23%;
        }
        .summary-card h4 {
            margin: 0;
            font-size: 18px;
        }
        .summary-card p {
            margin: 5px 0 0 0;
            color: #666;
            font-size: 11px;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="company-name">Norban Limited</div>
        <div class="report-title">Import Export File Summary Report</div>
        <div>File No: {{ $file->file_no }} | Generated on: {{ $exportDate }}</div>
    </div>

    <!-- File Information -->
    <div class="section">
        <div class="section-title">File Information</div>
        <table class="info-table">
            <tr>
                <th width="20%">File No</th>
                <td width="30%">{{ $file->file_no }}</td>
                <th width="20%">Status</th>
                <td width="30%">
                    <span class="status-badge status-{{ $file->yarn_balance_color }}">
                        {{ ucfirst(str_replace('_', ' ', $file->status)) }}
                    </span>
                </td>
            </tr>
            <tr>
                <th>Factory</th>
                <td>{{ $file->factory?->name ?? 'N/A' }}</td>
                <th>Buyer</th>
                <td>{{ $file->buyer?->name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Bank</th>
                <td>{{ $file->bank?->name ?? 'N/A' }}</td>
                <th>Item</th>
                <td>{{ $file->item?->name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Job No</th>
                <td>{{ $file->job_no ?? 'N/A' }}</td>
                <th>UD No</th>
                <td>{{ $file->ud_no ?? 'N/A' }} {{ $file->ud_date ? '(' . $file->ud_date->format('d M Y') . ')' : '' }}</td>
            </tr>
        </table>
    </div>

    <!-- Export LC Summary -->
    @if($file->exportLc)
    <div class="section">
        <div class="section-title">Export LC Summary</div>
        <table class="info-table">
            <tr>
                <th>Export LC No</th>
                <td>{{ $file->exportLc->export_lc_no }}</td>
                <th>Export LC Date</th>
                <td>{{ $file->exportLc->export_lc_date->format('d M Y') }}</td>
            </tr>
            <tr>
                <th>Order Qty</th>
                <td>{{ number_format($file->exportLc->order_qty) }} Pcs</td>
                <th>Order Value</th>
                <td>${{ number_format($file->exportLc->order_value, 2) }}</td>
            </tr>
            <tr>
                <th>Yarn Required</th>
                <td colspan="3">{{ number_format($file->exportLc->yarn_required, 3) }} Kgs</td>
            </tr>
        </table>
    </div>
    @endif

    <!-- Summary Cards -->
    <div class="section">
        <div class="section-title">Key Metrics Summary</div>
        <div class="summary-cards">
            <div class="summary-card">
                <h4 class="text-{{ $yarnBalance == 0 ? 'success' : ($file->getTotalYarnReceived() > 0 ? 'warning' : 'danger') }}">
                    {{ number_format($yarnBalance, 2) }} Kgs
                </h4>
                <p>Yarn Balance</p>
            </div>
            <div class="summary-card">
                <h4 class="text-{{ $exportBalance == 0 ? 'success' : 'warning' }}">
                    {{ number_format($exportBalance) }} Pcs
                </h4>
                <p>Export Balance</p>
            </div>
            <div class="summary-card">
                <h4 class="text-{{ $pendingRealization == 0 ? 'success' : ($file->getTotalRealizedAmount() > 0 ? 'warning' : 'danger') }}">
                    ${{ number_format($pendingRealization, 2) }}
                </h4>
                <p>Pending Realization</p>
            </div>
            <div class="summary-card">
                <h4>${{ number_format($file->getTotalRealizedAmount(), 2) }}</h4>
                <p>Total Realized</p>
            </div>
        </div>
    </div>

    <!-- BTB LC Details -->
    @if($file->btbLcs->count() > 0)
    <div class="section">
        <div class="section-title">BTB LC Summary</div>
        <table class="info-table">
            <thead>
                <tr>
                    <th>BTB LC No</th>
                    <th>Date</th>
                    <th>Supplier</th>
                    <th>Qty (Kgs)</th>
                    <th>Value</th>
                    <th>Yarn Received</th>
                    <th>Balance</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($btbLcsWithSummary as $item)
                    @php $btbLc = $item['btbLc']; @endphp
                    <tr>
                        <td>{{ $btbLc->btb_lc_no }}</td>
                        <td>{{ $btbLc->btb_lc_date->format('d M Y') }}</td>
                        <td>{{ $btbLc->supplier?->name ?? 'N/A' }}</td>
                        <td>{{ number_format($btbLc->btb_lc_qty_kgs, 3) }}</td>
                        <td>${{ number_format($btbLc->btb_lc_value, 2) }}</td>
                        <td>{{ number_format($item['yarn_received'], 3) }}</td>
                        <td>{{ number_format($item['yarn_balance'], 3) }}</td>
                        <td>
                            <span class="status-badge status-{{ $btbLc->status_badge }}">
                                {{ ucfirst($btbLc->status) }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Export Bills Details -->
    @if($file->exportBills->count() > 0)
    <div class="section">
        <div class="section-title">Export Bills Summary</div>
        <table class="info-table">
            <thead>
                <tr>
                    <th>Invoice No</th>
                    <th>Date</th>
                    <th>Exp No</th>
                    <th>Export Qty</th>
                    <th>Invoice Value</th>
                    <th>Realized Amount</th>
                    <th>Short Realized</th>
                </tr>
            </thead>
            <tbody>
                @foreach($file->exportBills as $bill)
                    <tr>
                        <td>{{ $bill->invoice_no }}</td>
                        <td>{{ $bill->invoice_date->format('d M Y') }}</td>
                        <td>{{ $bill->exp_no ?? 'N/A' }}</td>
                        <td>{{ number_format($bill->export_qty) }}</td>
                        <td>${{ number_format($bill->invoice_value, 2) }}</td>
                        <td>${{ number_format($bill->realized_amount, 2) }}</td>
                        <td>${{ number_format($bill->short_realized_amount, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr style="background-color: #f8f9fa; font-weight: bold;">
                    <td colspan="3">Total</td>
                    <td>{{ number_format($file->getTotalExportQty()) }}</td>
                    <td>${{ number_format($file->getTotalInvoiceValue(), 2) }}</td>
                    <td>${{ number_format($file->getTotalRealizedAmount(), 2) }}</td>
                    <td>${{ number_format($file->getTotalShortRealized(), 2) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
    @endif

    <!-- Financial Summary -->
    <div class="section">
        <div class="section-title">Financial Realization Summary</div>
        <table class="info-table">
            <tr>
                <th>LC Value</th>
                <td>${{ number_format($file->exportLc ? $file->exportLc->order_value : $file->order_value, 2) }}</td>
                <th>Total Invoice Value</th>
                <td>${{ number_format($file->getTotalInvoiceValue(), 2) }}</td>
            </tr>
            <tr>
                <th>Total Realized</th>
                <td class="text-success">${{ number_format($file->getTotalRealizedAmount(), 2) }}</td>
                <th>Pending Realization</th>
                <td class="text-{{ $pendingRealization == 0 ? 'success' : ($file->getTotalRealizedAmount() > 0 ? 'warning' : 'danger') }}">
                    ${{ number_format($pendingRealization, 2) }}
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p>This is a computer generated report from Norban Limited Import Export System.</p>
        <p>Report generated on {{ $exportDate }} by {{ auth()->user()?->name ?? 'System' }}</p>
    </div>
</body>
</html>