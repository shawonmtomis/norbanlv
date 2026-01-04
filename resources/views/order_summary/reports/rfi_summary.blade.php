@extends('layouts.vertical', ['title' => 'RFI wise Pending Summary'])

@section('content')

@include('layouts.partials.page-title', [
    'subtitle' => 'Order Summary Reports',
    'title' => 'RFI wise Pending Summary'
])

<!-- Summary Stats Cards - Moved to Top -->
<div class="row mb-3" id="summaryStats">
    <div class="col-md-3">
        <div class="card border-danger">
            <div class="card-body text-center">
                <h3 class="text-danger mb-1" id="overdueCount">-</h3>
                <p class="text-muted mb-0">🔴 Overdue</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-warning">
            <div class="card-body text-center">
                <h3 class="text-warning mb-1" id="urgentCount">-</h3>
                <p class="text-muted mb-0">🟡 Urgent (≤3d)</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-info">
            <div class="card-body text-center">
                <h3 class="text-info mb-1" id="warningCount">-</h3>
                <p class="text-muted mb-0">🟠 Warning (≤7d)</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-success">
            <div class="card-body text-center">
                <h3 class="text-success mb-1" id="normalCount">-</h3>
                <p class="text-muted mb-0">🟢 Normal (>7d)</p>
            </div>
        </div>
    </div>
</div>

<!-- Compact Filter Panel -->
<div class="card mb-3">
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col">
                <h5 class="card-title mb-0">
                    <i class="mdi mdi-filter-variant"></i> Filters & Report Type
                </h5>
            </div>
            <div class="col-auto">
                <a href="{{ route('order-summary.reports.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="mdi mdi-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <form id="reportFilterForm" class="row g-3 align-items-end">
            <!-- Report Type Selection -->
            <div class="col-md-2">
                <label class="form-label">Report Type</label>
                <select class="form-select" id="reportType" name="type">
                    <option value="fabric_booking_pending" {{ request('type') == 'fabric_booking_pending' ? 'selected' : '' }}>
                        🧵 Fabric Booking
                    </option>
                    <option value="trims_booking_pending" {{ request('type') == 'trims_booking_pending' ? 'selected' : '' }}>
                        ✂️ Trims Booking
                    </option>
                    <option value="base_hanger_pending" {{ request('type') == 'base_hanger_pending' ? 'selected' : '' }}>
                        🏷️ Base Hanger
                    </option>
                    <option value="black_seal_pending" {{ request('type') == 'black_seal_pending' ? 'selected' : '' }}>
                        ⚫ Black Seal
                    </option>
                    <option value="ffp_gss_pending" {{ request('type') == 'ffp_gss_pending' ? 'selected' : '' }}>
                        ✅ FFP/GSS
                    </option>
                </select>
            </div>

            <!-- Date Filters -->
            <div class="col-md-2">
                <label class="form-label">RFI From</label>
                <input type="date" class="form-control" id="dateFrom" name="date_from" 
                       value="{{ request('date_from', '2025-01-01') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">RFI To</label>
                <input type="date" class="form-control" id="dateTo" name="date_to" 
                       value="{{ request('date_to', '2027-12-31') }}">
            </div>

            <!-- Buyer Filter -->
            <div class="col-md-2">
                <label class="form-label">Buyer</label>
                <select class="form-select" id="buyerFilter" name="buyer[]" multiple>
                    <!-- Options will be loaded via AJAX -->
                </select>
            </div>

            <!-- Item Filter -->
            <div class="col-md-2">
                <label class="form-label">Item</label>
                <select class="form-select" id="itemFilter" name="item[]" multiple>
                    <!-- Options will be loaded via AJAX -->
                </select>
            </div>

            <!-- Action Buttons -->
            <div class="col-md-2">
                <div class="d-flex align-items-center gap-2">
                    <button type="submit" class="btn btn-success btn-sm">
                        <i class="mdi mdi-magnify"></i> Filter
                    </button>
                    <!-- Toggle Switch -->
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="autoRefreshToggle" checked>
                        <label class="form-check-label" for="autoRefreshToggle"></label>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Report Data Table -->
<div class="card">
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col">
                <h5 class="card-title mb-0" id="reportTitle">Report Data</h5>
            </div>
            <div class="col-auto">
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-success btn-sm me-1" onclick="exportReport('excel')">
                        <i class="mdi mdi-microsoft-excel"></i> Export Excel
                    </button>
                    <button type="button" class="btn btn-danger btn-sm me-1" onclick="exportReport('pdf')">
                        <i class="mdi mdi-file-pdf"></i> Export PDF
                    </button>
                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="refreshReport()">
                        <i class="mdi mdi-refresh"></i> Refresh
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="card-body">
        <!-- Loading State -->
        <div id="loadingState" class="text-center py-4" style="display: none;">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2 text-muted">Loading report data...</p>
        </div>

        <!-- Data Table -->
        <div class="table-responsive" id="reportTable" style="display: none;">
            <table class="table table-bordered table-striped" id="pendingDataTable">
                <thead class="table-dark">
                    <tr>
                        <th>Urgency</th>
                        <th>Buyer</th>
                        <th>Item</th>
                        <th>Style</th>
                        <th>Job No</th>
                        <th>PO Number</th>
                        <th>RFI Date</th>
                        <th>Days to RFI</th>
                        <th>Pending Type</th>
                        <th>Quantity (PCS)</th>
                        <th>FOB Value</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data will be loaded via AJAX -->
                </tbody>
            </table>
        </div>

        <!-- Empty State -->
        <div id="emptyState" class="text-center py-5" style="display: none;">
            <i class="mdi mdi-inbox-remove text-muted" style="font-size: 48px;"></i>
            <h5 class="mt-3 text-muted">No Pending Items Found</h5>
            <p class="text-muted">Try adjusting your filters or date range</p>
        </div>
    </div>
</div>

@endsection

@push('js')
<script>
let currentReportData = [];

$(document).ready(function() {
    // Load initial data
    loadFilterOptions();
    loadReportData();
    
    // Form submission
    $('#reportFilterForm').on('submit', function(e) {
        e.preventDefault();
        loadReportData();
    });
    
    // Report type change
    $('#reportType').on('change', function() {
        updateReportTitle();
        loadReportData();
    });
    
    // Auto refresh toggle functionality
    $('#autoRefreshToggle').on('change', function() {
        if ($(this).is(':checked')) {
            startAutoRefresh();
        } else {
            stopAutoRefresh();
        }
    });
    
    updateReportTitle();
    
    // Start auto refresh if toggle is checked
    if ($('#autoRefreshToggle').is(':checked')) {
        startAutoRefresh();
    }
});

let autoRefreshInterval;

function startAutoRefresh() {
    // Refresh every 30 seconds
    autoRefreshInterval = setInterval(function() {
        loadReportData();
    }, 30000);
}

function stopAutoRefresh() {
    if (autoRefreshInterval) {
        clearInterval(autoRefreshInterval);
        autoRefreshInterval = null;
    }
}

function loadFilterOptions() {
    $.get('{{ route("order-summary.reports.filter-options") }}', function(data) {
        // Populate buyer dropdown with Select All
        const buyerSelect = $('#buyerFilter');
        buyerSelect.empty();
        buyerSelect.append('<option value="" data-select-all="true">🔘 Select All Buyers</option>');
        data.buyers.forEach(buyer => {
            buyerSelect.append(`<option value="${buyer}">${buyer}</option>`);
        });
        
        // Populate item dropdown with Select All
        const itemSelect = $('#itemFilter');
        itemSelect.empty();
        itemSelect.append('<option value="" data-select-all="true">🔘 Select All Items</option>');
        data.items.forEach(item => {
            itemSelect.append(`<option value="${item}">${item}</option>`);
        });
        
        // Add Select All functionality
        addSelectAllFunctionality(buyerSelect);
        addSelectAllFunctionality(itemSelect);
    }).fail(function() {
        console.error('Failed to load filter options');
    });
}

function loadReportData() {
    $('#loadingState').show();
    $('#reportTable').hide();
    $('#emptyState').hide();
    
    const formData = $('#reportFilterForm').serialize();
    
    $.get('{{ route("order-summary.reports.rfi-summary") }}?' + formData, function(data) {
        currentReportData = data;
        renderReportTable(data);
        updateSummaryStats(data);
    }).fail(function() {
        $('#loadingState').hide();
        $('#emptyState').show();
        console.error('Failed to load report data');
    });
}

function renderReportTable(data) {
    $('#loadingState').hide();
    
    if (!data || data.length === 0) {
        $('#emptyState').show();
        return;
    }
    
    const tbody = $('#pendingDataTable tbody');
    tbody.empty();
    
    data.forEach(item => {
        const urgencyBadge = getUrgencyBadge(item.urgency_level);
        const row = `
            <tr class="${getRowClass(item.urgency_level)}">
                <td>${urgencyBadge}</td>
                <td>${item.buyer || '-'}</td>
                <td>${item.item || '-'}</td>
                <td>${item.style_number_name || '-'}</td>
                <td>${item.job_no || '-'}</td>
                <td>${item.po_number || '-'}</td>
                <td>${formatDate(item.po_wise_rfi_sd)}</td>
                <td>
                    <span class="${getDaysClass(item.days_to_rfi)}">
                        ${item.days_to_rfi !== null ? '(' + Math.round(item.days_to_rfi) + ' Days)' : '-'}
                    </span>
                </td>
                <td>
                    <span class="badge bg-secondary">${item.pending_type || '-'}</span>
                </td>
                <td>${formatNumber(item.quantity_pcs)}</td>
                <td>$${formatNumber(item.fob_value)}</td>
                <td>${getStatusBadge(item)}</td>
            </tr>
        `;
        tbody.append(row);
    });
    
    $('#reportTable').show();
}

function updateSummaryStats(data) {
    const stats = {
        overdue: 0,
        urgent: 0,
        warning: 0,
        normal: 0
    };
    
    data.forEach(item => {
        switch(item.urgency_level) {
            case 'overdue':
                stats.overdue++;
                break;
            case 'urgent':
                stats.urgent++;
                break;
            case 'warning':
                stats.warning++;
                break;
            case 'normal':
                stats.normal++;
                break;
        }
    });
    
    $('#overdueCount').text(stats.overdue);
    $('#urgentCount').text(stats.urgent);
    $('#warningCount').text(stats.warning);
    $('#normalCount').text(stats.normal);
}

function getUrgencyBadge(level) {
    switch(level) {
        case 'overdue':
            return '<span class="badge bg-danger">🔴 Overdue</span>';
        case 'urgent':
            return '<span class="badge bg-warning">🟡 Urgent</span>';
        case 'warning':
            return '<span class="badge bg-info">🟠 Warning</span>';
        case 'normal':
            return '<span class="badge bg-success">🟢 Normal</span>';
        default:
            return '<span class="badge bg-secondary">-</span>';
    }
}

function getRowClass(level) {
    switch(level) {
        case 'overdue':
            return 'table-danger';
        case 'urgent':
            return 'table-warning';
        case 'warning':
            return 'table-info';
        default:
            return '';
    }
}

function getDaysClass(days) {
    if (days <= 0) return 'text-danger fw-bold';
    if (days <= 3) return 'text-warning fw-bold';
    if (days <= 7) return 'text-info';
    return 'text-success';
}

function getStatusBadge(item) {
    // This will depend on the report type and status fields
    return '<span class="badge bg-warning">Pending</span>';
}

function updateReportTitle() {
    const reportType = $('#reportType option:selected').text();
    $('#reportTitle').text(reportType + ' - Report Data');
}

function formatDate(dateString) {
    if (!dateString) return '-';
    return new Date(dateString).toLocaleDateString('en-GB');
}

function formatNumber(number) {
    if (!number) return '0';
    return new Intl.NumberFormat().format(number);
}

function refreshReport() {
    loadReportData();
}

function exportReport(format) {
    const formData = $('#reportFilterForm').serialize();
    const url = `{{ route("order-summary.reports.export", ":format") }}`.replace(':format', format);
    const exportUrl = url + '?' + formData + '&report_type=rfi_wise';
    
    console.log('Export URL:', exportUrl); // Debug
    window.open(exportUrl, '_blank');
}

function addSelectAllFunctionality(selectElement) {
    selectElement.on('change', function() {
        const selectedOptions = $(this).val();
        const selectAllOption = $(this).find('option[data-select-all="true"]');
        
        if (selectedOptions && selectedOptions.includes('')) {
            // If "Select All" is chosen, select all other options
            const allValues = [];
            $(this).find('option:not([data-select-all="true"])').each(function() {
                allValues.push($(this).val());
            });
            $(this).val(allValues);
        }
    });
}
</script>
@endpush