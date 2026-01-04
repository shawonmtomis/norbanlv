@extends('layouts.vertical', ['title' => $title ?? 'Buyer Month Wise Report'])

@section('title', $title ?? 'Buyer Month Wise Report')

@push('css')
<!-- Add any additional CSS here -->
@endpush

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Summary Cards - Moved to Top -->
            <div class="row mb-3" id="summaryCards">
                <div class="col-md-3">
                    <div class="card text-white bg-primary">
                        <div class="card-body text-center">
                            <h5 class="card-title">Total Orders</h5>
                            <h2 id="totalOrders">0</h2>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="card text-white bg-success">
                        <div class="card-body text-center">
                            <h5 class="card-title">Total Quantity</h5>
                            <h2 id="totalQuantity">0</h2>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="card text-white bg-info">
                        <div class="card-body text-center">
                            <h5 class="card-title">Total Styles</h5>
                            <h2 id="totalStyles">0</h2>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="card text-white bg-warning">
                        <div class="card-body text-center">
                            <h5 class="card-title">Total Value</h5>
                            <h2 id="totalValue">$0</h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">
                        <i class="fas fa-chart-bar"></i> {{ $title ?? 'Buyer Month Wise Report' }}
                    </h3>
                    <a href="{{ route('order-summary.reports.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Back to Reports
                    </a>
                </div>
                
                <div class="card-body">
                    <!-- Compact Filters in One Line -->
                    <form id="reportFilters" class="row g-3 mb-4 align-items-end">
                        <div class="col-md-2">
                            <label for="type" class="form-label">Report Type</label>
                            <select class="form-select" id="type" name="type" required>
                                <option value="ldd" {{ request('type') == 'ldd' ? 'selected' : '' }}>LDD Wise</option>
                                <option value="rfi" {{ request('type') == 'rfi' ? 'selected' : '' }}>RFI Wise</option>
                            </select>
                        </div>
                        
                        <div class="col-md-2">
                            <label for="start_date" class="form-label">Start Date</label>
                            <input type="date" class="form-control" id="start_date" name="date_from" 
                                   value="{{ request('date_from', $dateFrom ?? '2025-01-01') }}">
                        </div>
                        
                        <div class="col-md-2">
                            <label for="end_date" class="form-label">End Date</label>
                            <input type="date" class="form-control" id="end_date" name="date_to" 
                                   value="{{ request('date_to', $dateTo ?? '2027-12-31') }}">
                        </div>
                        
                        <div class="col-md-2">
                            <label for="buyer" class="form-label">Buyer</label>
                            <select class="form-select" id="buyer" name="buyer">
                                <option value="">All Buyers</option>
                                <!-- Options will be loaded dynamically -->
                            </select>
                        </div>
                        
                        <div class="col-md-2">
                            <label for="department" class="form-label">Department</label>
                            <select class="form-select" id="department" name="department">
                                <option value="">All Departments</option>
                                <!-- Options will be loaded dynamically -->
                            </select>
                        </div>
                        
                        <div class="col-md-2">
                            <div class="d-flex align-items-center gap-2">
                                <button type="submit" class="btn btn-success btn-sm">
                                    <i class="fas fa-search"></i> Filter
                                </button>
                                <!-- Toggle Switch -->
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="autoRefreshToggle" checked>
                                    <label class="form-check-label" for="autoRefreshToggle"></label>
                                </div>
                                <!-- Export Buttons -->
                                <div class="btn-group">
                                    <button type="button" class="btn btn-success btn-sm" onclick="exportReport('excel')">
                                        <i class="fas fa-file-excel"></i>
                                    </button>
                                    <button type="button" class="btn btn-danger btn-sm" onclick="exportReport('pdf')">
                                        <i class="fas fa-file-pdf"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                    
                    <!-- Loading indicator -->
                    <div id="loading" class="text-center" style="display: none;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Loading report data...</p>
                    </div>
                    
                    <!-- Pivot Table Container -->
                    <div id="pivotTableContainer">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped" id="pivotTable">
                                <thead class="table-dark"></thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Custom pivot table styles */
#pivotTable {
    font-size: 12px;
}

#pivotTable th {
    background-color: #343a40 !important;
    color: white !important;
    text-align: center;
    vertical-align: middle;
    white-space: nowrap;
    padding: 8px;
}

#pivotTable td {
    text-align: center;
    vertical-align: middle;
    padding: 6px;
}

#pivotTable .buyer-row {
    background-color: #f8f9fa;
    font-weight: bold;
}

#pivotTable .department-row {
    background-color: #e9ecef;
    padding-left: 20px;
}

#pivotTable .total-row {
    background-color: #d4edda;
    font-weight: bold;
}

#pivotTable .grand-total-col {
    background-color: #d1ecf1;
    font-weight: bold;
}

/* Responsive table styles */
@media (max-width: 768px) {
    #pivotTable {
        font-size: 10px;
    }
    
    #pivotTable th, 
    #pivotTable td {
        padding: 4px;
    }
}

/* Fixed first column */
.table-fixed-header {
    position: sticky;
    left: 0;
    background-color: white;
    z-index: 10;
}
</style>

@endsection

@push('js')
<!-- Ensure jQuery is loaded -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// Wait for jQuery to be available
(function($) {
    'use strict';
    
    // Ensure jQuery is working
    console.log('jQuery loaded, version:', $.fn.jquery);
    
    $(document).ready(function() {
        console.log('Document ready, initializing...');
        
        // Load buyer options first
        loadBuyerOptions();
        
        // Load initial data
        loadPivotData();
        
        // Form submission
        $('#reportFilters').on('submit', function(e) {
            e.preventDefault();
            loadPivotData();
        });
        
        // Auto refresh toggle functionality
        $('#autoRefreshToggle').on('change', function() {
            if ($(this).is(':checked')) {
                startAutoRefresh();
            } else {
                stopAutoRefresh();
            }
        });
        
        // Start auto refresh if toggle is checked
        if ($('#autoRefreshToggle').is(':checked')) {
            startAutoRefresh();
        }
    });

    let autoRefreshInterval;

    function startAutoRefresh() {
        // Refresh every 30 seconds
        autoRefreshInterval = setInterval(function() {
            loadPivotData();
        }, 30000);
    }

    function stopAutoRefresh() {
        if (autoRefreshInterval) {
            clearInterval(autoRefreshInterval);
            autoRefreshInterval = null;
        }
    }

    function loadBuyerOptions() {
        console.log('Loading filter options...');
        
        // Fallback data in case AJAX fails
        const fallbackBuyers = ['H&M', 'Zara', 'GAP'];
        const fallbackDepartments = ['Casual Wear', 'Sportswear', 'Formal Wear', 'Dresses', 'Shirts & Trousers', 'Toddler Collection'];
        
        $.ajax({
            url: "{{ route('order-summary.reports.filter-options') }}",
            type: 'GET',
            timeout: 10000, // 10 second timeout
            success: function(response) {
                console.log('Filter options loaded successfully:', response);
                
                // Populate buyers dropdown
                if (response.buyers && response.buyers.length > 0) {
                    populateBuyerDropdown(response.buyers);
                    console.log('Buyers loaded from server:', response.buyers.length);
                } else {
                    console.log('No buyers in server response, using fallback');
                    populateBuyerDropdown(fallbackBuyers);
                }
                
                // Populate departments dropdown
                if (response.departments && response.departments.length > 0) {
                    populateDepartmentDropdown(response.departments);
                    console.log('Departments loaded from server:', response.departments.length);
                } else {
                    console.log('No departments in server response, using fallback');
                    populateDepartmentDropdown(fallbackDepartments);
                }
            },
            error: function(xhr, status, error) {
                console.error('Error loading filter options:', error);
                console.error('Status:', status);
                console.error('XHR Response:', xhr.responseText);
                console.error('XHR Status:', xhr.status);
                
                // Use fallback data
                console.log('Using fallback data due to AJAX error');
                populateBuyerDropdown(fallbackBuyers);
                populateDepartmentDropdown(fallbackDepartments);
            }
        });
    }

    function populateBuyerDropdown(buyers) {
        const buyerSelect = $('#buyer');
        buyerSelect.empty();
        buyerSelect.append('<option value="">All Buyers</option>');
        
        buyers.forEach(function(buyer) {
            if (buyer) {
                buyerSelect.append('<option value="' + buyer + '">' + buyer + '</option>');
            }
        });
        
        // Set selected value if exists
        const selectedBuyer = "{{ request('buyer') }}";
        if (selectedBuyer) {
            buyerSelect.val(selectedBuyer);
        }
    }

    function populateDepartmentDropdown(departments) {
        const deptSelect = $('#department');
        deptSelect.empty();
        deptSelect.append('<option value="">All Departments</option>');
        
        departments.forEach(function(dept) {
            if (dept) {
                deptSelect.append('<option value="' + dept + '">' + dept + '</option>');
            }
        });
        
        // Set selected value if exists
        const selectedDept = "{{ request('department') }}";
        if (selectedDept) {
            deptSelect.val(selectedDept);
        }
    }

    function loadPivotData() {
        const formData = new FormData($('#reportFilters')[0]);
        const type = formData.get('type');
        
        $('#loading').show();
        $('#pivotTableContainer').hide();
        $('#summaryCards').hide();
        
        // Determine the correct route based on type
        const route = type === 'ldd' 
            ? "{{ route('order-summary.reports.buyer-month-ldd') }}"
            : "{{ route('order-summary.reports.buyer-month-rfi') }}";
        
        $.ajax({
            url: route,
            type: 'GET',
            data: Object.fromEntries(formData),
            success: function(response) {
                console.log('Response received:', response);
                if (response && response.pivot_data) {
                    console.log('Calling generatePivotTable with data...');
                    generatePivotTable(response.pivot_data, response.months, response.month_labels);
                    console.log('Calling updateSummaryCards with totals...');
                    updateSummaryCards(response.totals);
                } else {
                    console.log('No data in response');
                    $('#pivotTableContainer').find('tbody').html('<tr><td colspan="100%" class="text-center">No data found for the selected criteria</td></tr>');
                }
                $('#loading').hide();
                $('#pivotTableContainer').show();
                $('#summaryCards').show();
            },
            error: function(xhr, status, error) {
                console.error('Error loading data:', error);
                console.error('XHR Response:', xhr.responseText);
                $('#loading').hide();
                
                if (xhr.status === 404) {
                    alert('Route not found. Please check if the route is properly defined.');
                } else if (xhr.status === 500) {
                    alert('Server error: ' + (xhr.responseJSON?.message || 'Internal server error'));
                } else {
                    alert('Error loading report data: ' + error);
                }
            }
        });
    }

    function generatePivotTable(pivotData, months, monthLabels) {
        const table = $('#pivotTable');
        const thead = table.find('thead');
        const tbody = table.find('tbody');
        
        // Clear existing content
        thead.empty();
        tbody.empty();
        
        if (!pivotData || Object.keys(pivotData).length === 0) {
            tbody.append('<tr><td colspan="100%" class="text-center">No data found</td></tr>');
            return;
        }
        
        // Generate table header
        generateTableHeader(thead, monthLabels);
        
        // Generate table body
        generateTableBody(tbody, pivotData, months, monthLabels);
    }

    function generateTableHeader(thead, monthLabels) {
        let headerRow = '<tr>';
        headerRow += '<th class="table-fixed-header">Buyer / Department</th>';
        
        monthLabels.forEach(monthLabel => {
            headerRow += `
                <th colspan="3" style="background-color: #495057 !important;">${monthLabel}</th>
            `;
        });
        
        headerRow += '<th colspan="3" class="grand-total-col">Grand Total</th>';
        headerRow += '</tr>';
        
        let subHeaderRow = '<tr>';
        subHeaderRow += '<th class="table-fixed-header"></th>';
        
        monthLabels.forEach(monthLabel => {
            subHeaderRow += '<th style="background-color: #6c757d !important;">Qty</th>';
            subHeaderRow += '<th style="background-color: #6c757d !important;">Styles</th>';
            subHeaderRow += '<th style="background-color: #6c757d !important;">Value</th>';
        });
        
        subHeaderRow += '<th class="grand-total-col">Qty</th>';
        subHeaderRow += '<th class="grand-total-col">Styles</th>';
        subHeaderRow += '<th class="grand-total-col">Value</th>';
        subHeaderRow += '</tr>';
        
        thead.append(headerRow);
        thead.append(subHeaderRow);
    }

    function generateTableBody(tbody, pivotData, months, monthLabels) {
        let grandTotals = {
            order_qty: 0,
            number_of_style: 0,
            order_value: 0,
            byMonth: {}
        };
        
        // Initialize monthly grand totals
        months.forEach(month => {
            grandTotals.byMonth[month] = {
                order_qty: 0,
                number_of_style: 0,
                order_value: 0
            };
        });
        
        Object.entries(pivotData).forEach(([buyerKey, buyerData]) => {
            // Buyer header row
            let buyerRow = `<tr class="buyer-row">`;
            buyerRow += `<td class="table-fixed-header"><strong>${buyerData.buyer}</strong></td>`;
            
            // Add monthly data to buyer row
            months.forEach(month => {
                let monthTotal = { order_qty: 0, number_of_style: 0, order_value: 0 };
                
                // Sum all departments for this buyer and month
                Object.values(buyerData.departments).forEach(deptData => {
                    if (deptData.months[month]) {
                        monthTotal.order_qty += deptData.months[month].order_qty;
                        monthTotal.number_of_style += deptData.months[month].number_of_style;
                        monthTotal.order_value += deptData.months[month].order_value;
                    }
                });
                
                buyerRow += `<td>${formatNumber(monthTotal.order_qty)}</td>`;
                buyerRow += `<td>${formatNumber(monthTotal.number_of_style)}</td>`;
                buyerRow += `<td>$${formatNumber(monthTotal.order_value)}</td>`;
                
                // Add to grand totals
                grandTotals.byMonth[month].order_qty += monthTotal.order_qty;
                grandTotals.byMonth[month].number_of_style += monthTotal.number_of_style;
                grandTotals.byMonth[month].order_value += monthTotal.order_value;
            });
            
            buyerRow += `<td class="grand-total-col">${formatNumber(buyerData.totals.order_qty)}</td>`;
            buyerRow += `<td class="grand-total-col">${formatNumber(buyerData.totals.number_of_style)}</td>`;
            buyerRow += `<td class="grand-total-col">$${formatNumber(buyerData.totals.order_value)}</td>`;
            buyerRow += '</tr>';
            
            tbody.append(buyerRow);
            
            // Add to grand totals
            grandTotals.order_qty += buyerData.totals.order_qty;
            grandTotals.number_of_style += buyerData.totals.number_of_style;
            grandTotals.order_value += buyerData.totals.order_value;
            
            // Department rows
            Object.entries(buyerData.departments).forEach(([deptKey, deptData]) => {
                let deptRow = `<tr class="department-row">`;
                deptRow += `<td class="table-fixed-header">&nbsp;&nbsp;&nbsp;${deptData.department}</td>`;
                
                months.forEach(month => {
                    const monthData = deptData.months[month] || { order_qty: 0, number_of_style: 0, order_value: 0 };
                    deptRow += `<td>${formatNumber(monthData.order_qty)}</td>`;
                    deptRow += `<td>${formatNumber(monthData.number_of_style)}</td>`;
                    deptRow += `<td>$${formatNumber(monthData.order_value)}</td>`;
                });
                
                deptRow += `<td class="grand-total-col">${formatNumber(deptData.totals.order_qty)}</td>`;
                deptRow += `<td class="grand-total-col">${formatNumber(deptData.totals.number_of_style)}</td>`;
                deptRow += `<td class="grand-total-col">$${formatNumber(deptData.totals.order_value)}</td>`;
                deptRow += '</tr>';
                
                tbody.append(deptRow);
            });
        });
        
        // Grand total row
        let grandTotalRow = `<tr class="total-row">`;
        grandTotalRow += `<td class="table-fixed-header"><strong>GRAND TOTAL</strong></td>`;
        
        months.forEach(month => {
            grandTotalRow += `<td><strong>${formatNumber(grandTotals.byMonth[month].order_qty)}</strong></td>`;
            grandTotalRow += `<td><strong>${formatNumber(grandTotals.byMonth[month].number_of_style)}</strong></td>`;
            grandTotalRow += `<td><strong>$${formatNumber(grandTotals.byMonth[month].order_value)}</strong></td>`;
        });
        
        grandTotalRow += `<td class="grand-total-col"><strong>${formatNumber(grandTotals.order_qty)}</strong></td>`;
        grandTotalRow += `<td class="grand-total-col"><strong>${formatNumber(grandTotals.number_of_style)}</strong></td>`;
        grandTotalRow += `<td class="grand-total-col"><strong>$${formatNumber(grandTotals.order_value)}</strong></td>`;
        grandTotalRow += '</tr>';
        
        tbody.append(grandTotalRow);
    }

    function updateSummaryCards(summary) {
        if (summary) {
            $('#totalOrders').text(formatNumber(summary.order_qty || 0));
            $('#totalQuantity').text(formatNumber(summary.order_qty || 0));
            $('#totalStyles').text(formatNumber(summary.number_of_style || 0));
            $('#totalValue').text('$' + formatNumber(summary.order_value || 0));
        }
    }

    function formatNumber(num) {
        if (num === null || num === undefined || num === 0) {
            return '-';
        }
        return parseFloat(num).toLocaleString();
    }

    // Make functions globally available
    window.exportReport = function(format) {
        const formData = $('#reportFilters').serialize();
        const reportType = $('#type').val(); // ldd or rfi
        const url = `{{ route("order-summary.reports.export", ":format") }}`.replace(':format', format);
        const exportUrl = url + '?' + formData + '&report_type=buyer_month_wise&type=' + reportType;
        
        console.log('Export URL:', exportUrl); // Debug
        window.open(exportUrl, '_blank');
    };
    
})(jQuery);
</script>
@endpush