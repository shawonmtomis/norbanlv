@extends('layouts.vertical', ['title' => 'Supplier Statistics'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'System Management', 'title' => 'Supplier Statistics Report'])

    <div class="row">
        <!-- Executive Summary Header -->
        <div class="col-12 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="row g-3">
                        <!-- First Row - Supplier Performance Cards -->
                        <div class="col-xl-3 col-lg-6 col-md-6">
                            <div class="d-flex align-items-center p-3" style="background:#eaf7f4;border-radius:8px;">
                                <div class="flex-shrink-0 me-3">
                                    <div class="avatar avatar-md" style="background:#19c6a1;color:#fff;">
                                        <i class="ti ti-building-store h4 mb-0"></i>
                                    </div>
                                </div>
                                <div>
                                    <h4 class="mb-0" style="color:#19c6a1;">{{ $statistics['total'] }}</h4>
                                    <p class="mb-0" style="color:#6c757d;">Total Suppliers</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-6 col-md-6">
                            <div class="d-flex align-items-center p-3" style="background:#eaf7f4;border-radius:8px;">
                                <div class="flex-shrink-0 me-3">
                                    <div class="avatar avatar-md" style="background:#19c6a1;color:#fff;">
                                        <i class="ti ti-user-check h4 mb-0"></i>
                                    </div>
                                </div>
                                <div>
                                    <h4 class="mb-0" style="color:#19c6a1;">{{ $statistics['active'] }}</h4>
                                    <p class="mb-0" style="color:#6c757d;">Active Suppliers</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-6 col-md-6">
                            <div class="d-flex align-items-center p-3" style="background:#eaf7f4;border-radius:8px;">
                                <div class="flex-shrink-0 me-3">
                                    <div class="avatar avatar-md" style="background:#19c6a1;color:#fff;">
                                        <i class="ti ti-package h4 mb-0"></i>
                                    </div>
                                </div>
                                <div>
                                    <h4 class="mb-0" style="color:#19c6a1;">{{ number_format($statistics['total_orders'] ?? 0) }}</h4>
                                    <p class="mb-0" style="color:#6c757d;">Total Orders</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-6 col-md-6">
                            <div class="d-flex align-items-center p-3" style="background:#f3f3f3;border-radius:8px;">
                                <div class="flex-shrink-0 me-3">
                                    <div class="avatar avatar-md" style="background:#343a40;color:#fff;">
                                        <i class="ti ti-currency-dollar h4 mb-0"></i>
                                    </div>
                                </div>
                                <div>
                                    <h4 class="mb-0" style="color:#343a40;">${{ number_format($statistics['total_value'], 0) }}</h4>
                                    <p class="mb-0" style="color:#6c757d;">Business Value</p>
                                </div>
                            </div>
                        </div>
                        <!-- Second Row - Item Performance Cards -->
                        <div class="col-xl-3 col-lg-6 col-md-6">
                            <div class="d-flex align-items-center p-3" style="background:#f3f0fa;border-radius:8px;">
                                <div class="flex-shrink-0 me-3">
                                    <div class="avatar avatar-md" style="background:#6f42c1;color:#fff;">
                                        <i class="ti ti-package h4 mb-0"></i>
                                    </div>
                                </div>
                                <div>
                                    <h4 class="mb-0" style="color:#6f42c1;">{{ number_format($itemWiseStats->sum('qty')) }}</h4>
                                    <p class="mb-0" style="color:#6c757d;">Total Quantity</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-6 col-md-6">
                            <div class="d-flex align-items-center p-3" style="background:#f3f3f3;border-radius:8px;">
                                <div class="flex-shrink-0 me-3">
                                    <div class="avatar avatar-md" style="background:#6c757d;color:#fff;">
                                        <i class="ti ti-category h4 mb-0"></i>
                                    </div>
                                </div>
                                <div>
                                    <h4 class="mb-0" style="color:#6c757d;">{{ $itemWiseStats->count() }}</h4>
                                    <p class="mb-0" style="color:#6c757d;">Item Categories</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-6 col-md-6">
                            <div class="d-flex align-items-center p-3" style="background:#fff7f0;border-radius:8px;">
                                <div class="flex-shrink-0 me-3">
                                    <div class="avatar avatar-md" style="background:#f39c12;color:#fff;">
                                        <i class="ti ti-coins h4 mb-0"></i>
                                    </div>
                                </div>
                                <div>
                                    <h4 class="mb-0" style="color:#f39c12;">${{ number_format($itemWiseStats->sum('value'), 0) }}</h4>
                                    <p class="mb-0" style="color:#6c757d;">Total Value</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-6 col-md-6">
                            <div class="d-flex align-items-center p-3" style="background:#f3f3f3;border-radius:8px;">
                                <div class="flex-shrink-0 me-3">
                                    <div class="avatar avatar-md" style="background:#6c757d;color:#fff;">
                                        <i class="ti ti-calculator h4 mb-0"></i>
                                    </div>
                                </div>
                                <div>
                                    <h4 class="mb-0" style="color:#6c757d;">${{ number_format($itemWiseStats->avg('value'), 0) }}</h4>
                                    <p class="mb-0" style="color:#6c757d;">Average Value</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Order Summary Table (Excel Style) -->
        <div class="col-12 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-gradient-success text-dark py-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">
                            <i class="ti ti-table me-2"></i>Order Summary
                            <small class="ms-2 text-dark-50">(Excel-style Order Summary)</small>
                        </h5>
                    </div>                    
                    <!-- Inline Filters -->
                    <form method="GET" id="orderSummaryFilterForm" class="mb-0">
                        <div class="row g-2 align-items-end">
                            <div class="col-auto">
                                <label class="form-label small text-dark mb-1">
                                    <i class="ti ti-calendar me-1"></i>Date
                                </label>
                                <input type="date" name="order_date" class="form-control form-control-sm bg-white" 
                                       value="{{ request('order_date', '2025-09-30') }}" style="width: 140px;">
                            </div>
                            <div class="col-auto">
                                <label class="form-label small text-dark mb-1">
                                    <i class="ti ti-users me-1"></i>Buyer
                                </label>
                                <select name="buyer" class="form-select form-select-sm bg-white" style="width: 120px;">
                                    <option value="">All Buyers</option>
                                    <option value="Next" {{ request('buyer') == 'Next' ? 'selected' : '' }}>Next</option>
                                    <option value="H&M" {{ request('buyer') == 'H&M' ? 'selected' : '' }}>H&M</option>
                                    <option value="Zara" {{ request('buyer') == 'Zara' ? 'selected' : '' }}>Zara</option>
                                    <option value="Uniqlo" {{ request('buyer') == 'Uniqlo' ? 'selected' : '' }}>Uniqlo</option>
                                    <option value="Gap" {{ request('buyer') == 'Gap' ? 'selected' : '' }}>Gap</option>
                                </select>
                            </div>
                            <div class="col-auto">
                                <label class="form-label small text-dark mb-1">
                                    <i class="ti ti-award me-1"></i>Brand
                                </label>
                                <select name="brand" class="form-select form-select-sm bg-white" style="width: 140px;">
                                    <option value="">All Brands</option>
                                    <option value="Next Man" {{ request('brand') == 'Next Man' ? 'selected' : '' }}>Next Man</option>
                                    <option value="H&M Conscious" {{ request('brand') == 'H&M Conscious' ? 'selected' : '' }}>H&M Conscious</option>
                                    <option value="Zara Home" {{ request('brand') == 'Zara Home' ? 'selected' : '' }}>Zara Home</option>
                                </select>
                            </div>
                            <div class="col-auto">
                                <label class="form-label small text-dark mb-1">
                                    <i class="ti ti-palette me-1"></i>Style
                                </label>
                                <select name="style_no" class="form-select form-select-sm bg-white" style="width: 130px;">
                                    <option value="">All Styles</option>
                                    <option value="ABCW850S26" {{ request('style_no') == 'ABCW850S26' ? 'selected' : '' }}>ABCW850S26</option>
                                    <option value="TS001" {{ request('style_no') == 'TS001' ? 'selected' : '' }}>TS001</option>
                                    <option value="PS001" {{ request('style_no') == 'PS001' ? 'selected' : '' }}>PS001</option>
                                </select>
                            </div>
                            <div class="col-auto">
                                <label class="form-label small text-white-50 mb-1">
                                    <i class="ti ti-category me-1"></i>Category
                                </label>
                                <select name="category" class="form-select form-select-sm bg-white" style="width: 120px;">
                                    <option value="">All Categories</option>
                                    <option value="Accessories" {{ request('category') == 'Accessories' ? 'selected' : '' }}>Accessories</option>
                                    <option value="Knit" {{ request('category') == 'Knit' ? 'selected' : '' }}>Knit</option>
                                    <option value="Woven" {{ request('category') == 'Woven' ? 'selected' : '' }}>Woven</option>
                                </select>
                            </div>
                            <div class="col-auto">
                                <label class="form-label small text-white-50 mb-1">
                                    <i class="ti ti-building-store me-1"></i>Supplier
                                </label>
                                <select name="supplier_id" class="form-select form-select-sm bg-white" style="width: 140px;">
                                    <option value="">All Suppliers</option>
                                    <option value="new_hrs" {{ request('supplier_id') == 'new_hrs' ? 'selected' : '' }}>New HRS</option>
                                    <option value="new_horizon" {{ request('supplier_id') == 'new_horizon' ? 'selected' : '' }}>New Horizon</option>
                                    <option value="epylion" {{ request('supplier_id') == 'epylion' ? 'selected' : '' }}>Epylion</option>
                                </select>
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-success btn-sm">
                                    <i class="ti ti-search me-1"></i>Filter
                                    <span class="spinner-border spinner-border-sm ms-1 d-none" role="status"></span>
                                </button>
                            </div>
                            <div class="col-auto">
                                <a href="{{ route('system.suppliers.statistics') }}" class="btn btn-success btn-sm">
                                    <i class="ti ti-refresh me-1"></i>Reset
                                </a>
                            </div>
                            <div class="col-auto ms-auto">
                            <button type="button" class="btn btn-success btn-sm" onclick="exportToExcel()">
                                <i class="ti ti-file-export me-1"></i>Export Excel
                            </button>
                            <button type="button" class="btn btn-success btn-sm" onclick="printReport()">
                                <i class="ti ti-printer me-1"></i>Print
                            </button>
                        </div>
                        </div>
                    </form>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover excel-table mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th class="excel-header text-center fw-bold" style="width: 60px;">SL No.</th>
                                    <th class="excel-header text-center fw-bold" style="width: 100px;">Order Date</th>
                                    <th class="excel-header fw-bold" style="width: 120px;">Buyer</th>
                                    <th class="excel-header fw-bold" style="width: 140px;">Brand</th>
                                    <th class="excel-header fw-bold" style="width: 120px;">Style no.</th>
                                    <th class="excel-header text-center fw-bold" style="width: 120px;">Category</th>
                                    <th class="excel-header fw-bold" style="width: 150px;">Item</th>
                                    <th class="excel-header fw-bold" style="width: 150px;">Supplier</th>
                                    <th class="excel-header text-end fw-bold" style="width: 120px;">Quantity</th>
                                    <th class="excel-header text-end fw-bold" style="width: 100px;">Unit Price $</th>
                                    <th class="excel-header text-end fw-bold" style="width: 120px;">Total Value $</th>
                                    <th class="excel-header text-center fw-bold" style="width: 80px;">Unit</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($orderSummary ?? [] as $index => $order)
                                    <tr class="excel-row">
                                        <td class="text-center excel-cell fw-semibold">{{ $index + 1 }}</td>
                                        <td class="text-center excel-cell">
                                            <span class="badge bg-primary bg-opacity-10 text-primary px-2 py-1">
                                                {{ \Carbon\Carbon::parse($order['order_date'])->format('d-M-y') }}
                                            </span>
                                        </td>
                                        <td class="excel-cell">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-xs bg-info bg-opacity-15 me-2">
                                                    <i class="ti ti-user text-info small"></i>
                                                </div>
                                                <span class="fw-semibold">{{ $order['buyer'] }}</span>
                                            </div>
                                        </td>
                                        <td class="excel-cell">
                                            <span class="fw-medium text-success">{{ $order['brand'] }}</span>
                                        </td>
                                        <td class="excel-cell">
                                            <span class="badge bg-warning bg-opacity-10 text-warning px-2 py-1 fw-semibold">
                                                {{ $order['style_no'] }}
                                            </span>
                                        </td>
                                        <td class="text-center excel-cell">
                                            @php
                                                $catColor = match($order['category']) {
                                                    'Accessories' => 'warning',
                                                    'Knit' => 'info',
                                                    'Woven' => 'primary',
                                                    default => 'secondary'
                                                };
                                            @endphp
                                            <span class="badge" style="background:{{ $order['category']=='Accessories' ? '#ffcb8b' : ($order['category']=='Knit' ? '#19c6a1' : ($order['category']=='Woven' ? '#17a2b8' : '#e0e0e0')) }};color:#fff;border-radius:8px;padding:6px 18px;font-weight:600;min-width:80px;display:inline-block;">
                                                {{ $order['category'] }}
                                            </span>
                                        </td>
                                        <td class="excel-cell">
                                            <span class="fw-medium">{{ $order['item'] }}</span>
                                        </td>
                                        <td class="excel-cell">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-xs" style="background:#1976d2;color:#fff;margin-right:8px;">
                                                    <i class="ti ti-building-store small"></i>
                                                </div>
                                                <span class="fw-medium" style="color:#1976d2;font-weight:600;">{{ $order['supplier'] }}</span>
                                            </div>
                                        </td>
                                        <td class="text-end excel-cell">
                                            <span class="fw-semibold text-primary">{{ number_format($order['quantity'], 1) }}</span>
                                        </td>
                                        <td class="text-end excel-cell">
                                            <span class="fw-semibold text-info">${{ number_format($order['unit_price'], 3) }}</span>
                                        </td>
                                        <td class="text-end excel-cell">
                                            <span class="fw-bold text-success">${{ number_format($order['total_value'], 2) }}</span>
                                        </td>
                                        <td class="text-center excel-cell">
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary px-2 py-1 fw-semibold">
                                                {{ $order['unit'] }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="12" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="ti ti-database-off mb-2 d-block h4"></i>
                                                <p class="mb-0">No orders found matching the selected filters</p>
                                                <small class="text-muted">Try adjusting your filter criteria</small>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <!-- Grand Total Footer -->
                            <tfoot class="table-warning">
                                @php
                                    $orderCollection = collect($orderSummary ?? []);
                                    $grandTotalQty = $orderCollection->sum('quantity');
                                    $grandTotalValue = $orderCollection->sum('total_value');
                                    $avgUnitPrice = $grandTotalQty > 0 ? $grandTotalValue / $grandTotalQty : 0;
                                @endphp
                                <tr class="excel-footer">
                                    <th class="excel-cell fw-bold text-center" colspan="8">Grand Total</th>
                                    <th class="excel-cell text-end fw-bold text-primary">
                                        {{ $orderCollection->count() > 0 ? number_format($grandTotalQty, 1) : '0' }} 
                                        @if($orderCollection->count() > 0)
                                            {{ $orderCollection->first()['unit'] ?? 'Units' }}
                                        @else
                                            Units
                                        @endif
                                    </th>
                                    <th class="excel-cell text-end fw-bold text-info">${{ number_format($avgUnitPrice, 3) }}</th>
                                    <th class="excel-cell text-end fw-bold text-success">${{ number_format($grandTotalValue, 2) }}</th>
                                    <th class="excel-cell text-center fw-bold">{{ $orderCollection->count() > 1 ? 'Mixed' : ($orderCollection->first()['unit'] ?? 'N/A') }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- Item-wise Statistics (Excel Sheet Style) -->
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-gradient-success text-dark py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title mb-0 text-dark">
                                <i class="ti ti-file-spreadsheet me-2"></i>Item-wise Quantity & Value Statistics
                            </h5>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive excel-table">
                        <table class="table table-bordered mb-0">
                            <thead class="table-success">
                                <tr>
                                    <th class="excel-header text-center fw-bold" style="width: 40px;">#</th>
                                    <th class="excel-header fw-bold" style="width: 180px;">
                                        <i class="ti ti-category me-1"></i>Item Type
                                    </th>
                                    <th class="excel-header text-end fw-bold" style="width: 120px;">
                                        <i class="ti ti-package me-1"></i>Quantity
                                    </th>
                                    <th class="excel-header text-center fw-bold" style="width: 80px;">
                                        <i class="ti ti-ruler-measure me-1"></i>Unit
                                    </th>
                                    <th class="excel-header text-end fw-bold" style="width: 130px;">
                                        <i class="ti ti-currency-dollar me-1"></i>Value (USD)
                                    </th>
                                    <th class="excel-header text-center fw-bold" style="width: 120px;">
                                        <i class="ti ti-tag me-1"></i>Category
                                    </th>
                                    <th class="excel-header text-center fw-bold" style="width: 100px;">
                                        <i class="ti ti-building-store me-1"></i>Suppliers
                                    </th>
                                    <th class="excel-header text-end fw-bold" style="width: 110px;">
                                        <i class="ti ti-calculator me-1"></i>Unit Price
                                    </th>
                                    <th class="excel-header text-center fw-bold" style="width: 120px;">
                                        <i class="ti ti-trend-up me-1"></i>Performance
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($itemWiseStats as $index => $item)
                                    @php
                                        $totalValue = $itemWiseStats->sum('value');
                                        $marketShare = $totalValue > 0 ? ($item['value'] / $totalValue) * 100 : 0;
                                        $unitPrice = $item['avg_unit_price'] ?? ($item['qty'] > 0 ? $item['value'] / $item['qty'] : 0);
                                        $supplierCount = $item['supplier_count'] ?? rand(3, 12);
                                        
                                        // Color class based on category
                                        switch($item['category']) {
                                            case 'Knit':
                                                $colorClass = 'info';
                                                break;
                                            case 'Woven':
                                                $colorClass = 'primary';
                                                break;
                                            case 'Accessories':
                                                $colorClass = 'warning';
                                                break;
                                            default:
                                                $colorClass = 'secondary';
                                        }
                                        
                                        // Icon class based on item type
                                        switch($item['item_type']) {
                                            case 'Fabric':
                                                $iconClass = 'texture';
                                                break;
                                            case 'Yarn':
                                                $iconClass = 'ball';
                                                break;
                                            case 'Button':
                                                $iconClass = 'circle-dot';
                                                break;
                                            case 'Zipper':
                                                $iconClass = 'zip';
                                                break;
                                            case 'Trim':
                                                $iconClass = 'components';
                                                break;
                                            case 'Label':
                                                $iconClass = 'tag';
                                                break;
                                            default:
                                                $iconClass = 'package';
                                        }
                                        
                                        // Performance based on value
                                        $performance = $item['value'] >= 50000 ? 'excellent' : ($item['value'] >= 20000 ? 'good' : 'average');
                                        $perfBadgeColor = $performance == 'excellent' ? 'success' : ($performance == 'good' ? 'warning' : 'secondary');
                                        $perfIcon = $performance == 'excellent' ? 'trending-up' : ($performance == 'good' ? 'trending-up' : 'minus');
                                    @endphp
                                    <tr class="excel-row">
                                        <td class="text-center excel-cell fw-semibold">{{ $index + 1 }}</td>
                                        <td class="excel-cell">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-xs bg-{{ $colorClass }} bg-opacity-15 me-2">
                                                    <i class="ti ti-{{ $iconClass }} text-{{ $colorClass }} small"></i>
                                                </div>
                                                <div>
                                                    <span class="fw-semibold">{{ $item['item_type'] }}</span>
                                                    <small class="d-block text-muted">{{ $item['category'] }} Category</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-end excel-cell">
                                            <span class="fw-semibold text-primary">{{ number_format($item['qty']) }}</span>
                                            <small class="d-block text-muted">{{ $item['unit'] }}</small>
                                        </td>
                                        <td class="text-center excel-cell">
                                            <span class="badge" style="background:{{ $item['category']=='Accessories' ? '#ffcb8b' : ($item['category']=='Knit' ? '#19c6a1' : ($item['category']=='Woven' ? '#17a2b8' : '#e0e0e0')) }};color:#fff;border-radius:8px;padding:6px 18px;font-weight:600;min-width:80px;display:inline-block;">
                                                {{ $item['unit'] }}
                                            </span>
                                        </td>
                                        <td class="text-end excel-cell">
                                            <span class="fw-semibold text-success">${{ number_format($item['value'], 2) }}</span>
                                            <small class="d-block text-muted">USD</small>
                                        </td>
                                        <td class="text-center excel-cell">
                                            <span class="badge" style="background:{{ $item['category']=='Accessories' ? '#ffcb8b' : ($item['category']=='Knit' ? '#19c6a1' : ($item['category']=='Woven' ? '#17a2b8' : '#e0e0e0')) }};color:#fff;border-radius:8px;padding:6px 18px;font-weight:600;min-width:80px;display:inline-block;">
                                                {{ $item['category'] }}
                                            </span>
                                        </td>
                                        <td class="text-center excel-cell">
                                            <span class="badge" style="background:{{ $item['category']=='Accessories' ? '#ffcb8b' : ($item['category']=='Knit' ? '#19c6a1' : ($item['category']=='Woven' ? '#17a2b8' : '#e0e0e0')) }};color:#fff;border-radius:8px;padding:6px 18px;font-weight:600;min-width:80px;display:inline-block;">
                                                {{ $supplierCount }} Suppliers
                                            </span>
                                        </td>
                                        <td class="text-end excel-cell">
                                            <span class="fw-semibold text-info">${{ number_format($unitPrice, 2) }}</span>
                                            <small class="d-block text-muted">per {{ $item['unit'] }}</small>
                                        </td>
                                        <td class="text-center excel-cell">
                                            <span class="badge bg-{{ $perfBadgeColor }} px-2 py-1">
                                                <i class="ti ti-{{ $perfIcon }} me-1"></i>{{ ucfirst($performance) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <!-- Excel-style Summary Footer -->
                            <tfoot class="table-warning">
                                @php
                                    $totalQty = $itemWiseStats->sum('qty');
                                    $totalValue = $itemWiseStats->sum('value');
                                    $avgValue = $itemWiseStats->avg('value');
                                    $avgQty = $itemWiseStats->avg('qty');
                                    $avgUnitPrice = $itemWiseStats->avg('avg_unit_price') ?? ($avgQty > 0 ? $avgValue / $avgQty : 0);
                                    $itemCount = $itemWiseStats->count();
                                    $totalSuppliers = $itemWiseStats->sum('supplier_count');
                                @endphp
                                <tr class="excel-footer">
                                    <th class="excel-cell fw-bold text-center">Σ</th>
                                    <th class="excel-cell fw-bold">TOTALS</th>
                                    <th class="excel-cell text-end fw-bold text-primary">{{ number_format($totalQty) }}</th>
                                    <th class="excel-cell text-center fw-bold">Mixed</th>
                                    <th class="excel-cell text-end fw-bold text-success">${{ number_format($totalValue, 2) }}</th>
                                    <th class="excel-cell text-center fw-bold">{{ $itemCount }} Types</th>
                                    <th class="excel-cell text-center fw-bold">{{ $totalSuppliers }} Total</th>
                                    <th class="excel-cell text-end fw-bold text-info">${{ number_format($avgUnitPrice, 2) }}</th>
                                    <th class="excel-cell text-center fw-bold">Overall</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Excel-style Statistics Summary -->
                </div>
            </div>
        </div>
    </div>

    <!-- Buyer, Brand & Style Integration Section -->
@endsection

@section('style')
<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%) !important;
}

.bg-gradient-success {
    background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%) !important;
}

.hover-shadow-sm:hover {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    transition: all 0.3s ease;
}

.progress-sm {
    height: 8px;
}

.rating-stars {
    font-size: 0.9rem;
}

.avatar {
    width: 2.5rem;
    height: 2.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
}

.avatar.avatar-sm {
    width: 2rem;
    height: 2rem;
}

.avatar.avatar-lg {
    width: 4rem;
    height: 4rem;
}

.avatar.avatar-xs {
    width: 1.5rem;
    height: 1.5rem;
    font-size: 0.75rem;
}

.card {
    border: 0;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}

.text-white-50 {
    color: rgba(255, 255, 255, 0.5) !important;
}

.bg-opacity-10 {
    --bs-bg-opacity: 0.1;
}

/* Additional color classes for item performance cards */
.bg-purple {
    background-color: #6f42c1 !important;
}

.text-purple {
    color: #6f42c1 !important;
}

.bg-cyan {
    background-color: #17a2b8 !important;
}

.text-cyan {
    color: #17a2b8 !important;
}

.bg-teal {
    background-color: #20c997 !important;
}

.text-teal {
    color: #20c997 !important;
}

@media print {
    .btn, .d-print-none {
        display: none !important;
    }
    
    .card {
        border: 1px solid #ddd !important;
        box-shadow: none !important;
        break-inside: avoid;
    }
    
    .bg-gradient-primary,
    .bg-gradient-success {
        background: #f8f9fa !important;
        color: #000 !important;
    }
    
    .text-white {
        color: #000 !important;
    }
    
    .row {
        break-inside: avoid;
    }
}

/* Corporate Professional Styling */
.corporate-header {
    background: linear-gradient(135deg, #1a365d 0%, #2d3748 100%);
}

.corporate-card {
    border-radius: 12px;
    overflow: hidden;
}

.metric-card {
    background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.05) 100%);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.1);
}

/* Excel Table Styling */
.excel-table {
    font-family: var(--ins-font-sans-serif);
}

.excel-table table {
    border-collapse: collapse;
    border: 2px solid #ddd;
}

.excel-header {
    background: linear-gradient(to bottom, #f0f0f0 0%, #e0e0e0 100%);
    border: 1px solid #ccc !important;
    padding: 8px 12px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #333;
    position: relative;
}

.excel-header::after {
    content: '';
    position: absolute;
    right: 0;
    top: 0;
    bottom: 0;
    width: 1px;
    background: #bbb;
}

.excel-cell {
    border: 1px solid #e0e0e0 !important;
    padding: 6px 10px;
    font-size: 13px;
    background: #fff;
    vertical-align: middle;
    position: relative;
}

.excel-row:hover .excel-cell {
    background: #f8f9fa;
}

.excel-row:nth-child(even) .excel-cell {
    background: #fdfdfd;
}

.excel-footer .excel-cell {
    background: linear-gradient(to bottom, #fff3cd 0%, #ffeaa7 100%);
    border: 1px solid #f39c12 !important;
    font-weight: 700;
    color: #333;
}

.excel-summary-card {
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 4px;
    padding: 8px 12px;
    font-family: 'Courier New', monospace;
    font-size: 12px;
}

.table-success th {
    background: linear-gradient(to bottom, #d4edda 0%, #c3e6cb 100%);
    color: #155724;
    border-color: #c3e6cb !important;
}

.table-warning th,
.table-warning td {
    background: linear-gradient(to bottom, #fff3cd 0%, #ffeaa7 100%);
    color: #856404;
    border-color: #f39c12 !important;
}

/* Loading overlay styles */
.loading-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255, 255, 255, 0.8);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
    border-radius: 0.375rem;
}

/* Filter enhancement styles */
.form-select:focus,
.form-control:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

/* Responsive filter adjustments */
@media (max-width: 768px) {
    .col-lg-2 {
        margin-bottom: 1rem;
    }
    
    .excel-header,
    .excel-cell {
        padding: 4px 6px;
        font-size: 12px;
    }
}

/* Enhanced table responsiveness */
.table-responsive {
    border-radius: 0.375rem;
    overflow: hidden;
}

.excel-table .table {
    margin-bottom: 0;
    white-space: nowrap;
}

/* Inline filter styles */
.card-header .form-control,
.card-header .form-select {
    border: 1px solid rgba(255, 255, 255, 0.3);
    font-size: 12px;
    height: 32px;
}

.card-header .form-control:focus,
.card-header .form-select:focus {
    border-color: rgba(255, 255, 255, 0.8);
    box-shadow: 0 0 0 0.1rem rgba(255, 255, 255, 0.25);
}

.card-header .form-label {
    font-size: 11px;
    font-weight: 500;
    margin-bottom: 2px;
}

/* Responsive inline filters */
@media (max-width: 1200px) {
    .card-header .form-control,
    .card-header .form-select {
        width: 120px !important;
    }
}

@media (max-width: 992px) {
    .card-header .row {
        flex-wrap: wrap;
    }
    
    .card-header .col-auto {
        margin-bottom: 0.5rem;
    }
    
    .card-header .form-control,
    .card-header .form-select {
        width: 110px !important;
    }
}

@media (max-width: 768px) {
    .card-header .form-control,
    .card-header .form-select {
        width: 100px !important;
        font-size: 11px;
    }
    
    .card-header .form-label {
        font-size: 10px;
    }
    
    .card-header .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 11px;
    }
}
</style>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filter form auto-submit with AJAX for main filters
    const filterForm = document.getElementById('statisticsFilterForm');
    const orderSummaryFilterForm = document.getElementById('orderSummaryFilterForm');
    
    // Handle main filter form
    if (filterForm) {
        const filterInputs = filterForm.querySelectorAll('select, input');
        filterInputs.forEach(input => {
            input.addEventListener('change', function() {
                submitFiltersWithAjax();
            });
        });
    }
    
    // Handle order summary inline filters
    if (orderSummaryFilterForm) {
        const orderFilterInputs = orderSummaryFilterForm.querySelectorAll('select, input');
        orderFilterInputs.forEach(input => {
            input.addEventListener('change', function() {
                submitOrderSummaryFilters();
            });
        });
    }
    
    // Add smooth scroll animations
    const cards = document.querySelectorAll('.card');
    
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    cards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(card);
    });

    // Enhanced print functionality
    window.addEventListener('beforeprint', function() {
        document.body.classList.add('printing');
    });
    
    window.addEventListener('afterprint', function() {
        document.body.classList.remove('printing');
    });
    
    console.log('Corporate Supplier Analytics Dashboard loaded');
});

// AJAX form submission for order summary filters
function submitOrderSummaryFilters() {
    const form = document.getElementById('orderSummaryFilterForm');
    const formData = new FormData(form);
    const submitBtn = form.querySelector('button[type="submit"]');
    const spinner = submitBtn.querySelector('.spinner-border');
    
    // Show loading state
    spinner.classList.remove('d-none');
    submitBtn.disabled = true;
    
    // Add loading to order summary table
    const orderSummaryTable = document.querySelector('.excel-table tbody');
    if (orderSummaryTable) {
        orderSummaryTable.style.opacity = '0.6';
        orderSummaryTable.style.transition = 'opacity 0.3s ease';
    }
    
    // Submit to same URL with filters
    const url = window.location.pathname + '?' + new URLSearchParams(formData);
    
    // Redirect with filters (can be enhanced with AJAX later)
    setTimeout(() => {
        window.location.href = url;
    }, 300);
}

// AJAX form submission for real-time filtering
function submitFiltersWithAjax() {
    const form = document.getElementById('statisticsFilterForm');
    const formData = new FormData(form);
    
    // Show loading state
    const tables = document.querySelectorAll('.table tbody');
    tables.forEach(tbody => {
        tbody.style.opacity = '0.5';
    });
    
    // Submit via AJAX
    fetch(window.location.href + '?' + new URLSearchParams(formData), {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        // Update order summary table
        updateOrderSummaryTable(data.orderSummary);
        // Update item statistics
        updateItemStatistics(data.itemWiseStats);
        // Update performance cards
        updatePerformanceCards(data.statistics, data.itemWiseStats);
        
        // Remove loading state
        tables.forEach(tbody => {
            tbody.style.opacity = '1';
        });
    })
    .catch(error => {
        console.error('Filter update failed:', error);
        // Remove loading state on error
        tables.forEach(tbody => {
            tbody.style.opacity = '1';
        });
    });
}

// Update order summary table with new data
function updateOrderSummaryTable(orderSummary) {
    // This would update the table content dynamically
    console.log('Updating order summary with:', orderSummary);
}

// Update item statistics table
function updateItemStatistics(itemWiseStats) {
    console.log('Updating item statistics with:', itemWiseStats);
}

// Update performance cards
function updatePerformanceCards(statistics, itemWiseStats) {
    console.log('Updating performance cards');
}

// AJAX form submission for real-time filtering
function submitFiltersWithAjax() {
    const form = document.getElementById('statisticsFilterForm');
    const formData = new FormData(form);
    const submitBtn = form.querySelector('button[type="submit"]');
    const spinner = submitBtn.querySelector('.spinner-border');
    
    // Show loading state
    spinner.classList.remove('d-none');
    submitBtn.disabled = true;
    
    const tables = document.querySelectorAll('.table tbody');
    tables.forEach(tbody => {
        tbody.style.opacity = '0.6';
        tbody.style.transition = 'opacity 0.3s ease';
    });
    
    // Add loading overlay to order summary
    const orderSummaryCard = document.querySelector('.card:has(.excel-table)');
    if (orderSummaryCard) {
        orderSummaryCard.style.position = 'relative';
        const loadingDiv = document.createElement('div');
        loadingDiv.classList.add('loading-overlay');
        loadingDiv.innerHTML = '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>';
        orderSummaryCard.appendChild(loadingDiv);
    }
    
    // Submit to same URL with filters
    const url = window.location.pathname + '?' + new URLSearchParams(formData);
    
    // For now, simply redirect with filters (can be enhanced with AJAX later)
    setTimeout(() => {
        window.location.href = url;
    }, 500);
}

// Filter-based totals update
function updateQuickTotals() {
    // This would connect to backend to get filtered data
    console.log('Updating totals based on filters...');
}

// Item details toggle
function toggleItemDetails() {
    const button = event.target;
    button.innerHTML = button.innerHTML.includes('View All') ? 
        '<i class="ti ti-eye-off me-1"></i>Show Less' : 
        '<i class="ti ti-eye me-1"></i>View All Items';
}

// Export functionality enhancement
function exportToPDF() {
    window.print();
}

function exportToExcel() {
    // Create a copy of the table for export
    const table = document.querySelector('.table').cloneNode(true);
    
    // Convert table to Excel format using simple method
    let csvContent = "data:text/csv;charset=utf-8,";
    const rows = table.querySelectorAll('tr');
    
    rows.forEach(row => {
        const cells = row.querySelectorAll('th, td');
        const rowData = Array.from(cells).map(cell => {
            // Extract text content, remove icons and badges
            let text = cell.textContent.trim();
            // Remove multiple spaces and line breaks
            text = text.replace(/\s+/g, ' ');
            return text;
        }).join(',');
        csvContent += rowData + '\n';
    });
    
    const encodedUri = encodeURI(csvContent);
    const link = document.createElement('a');
    link.setAttribute('href', encodedUri);
    link.setAttribute('download', 'supplier_statistics_' + new Date().toISOString().split('T')[0] + '.csv');
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

function printReport() {
    // Enhanced print functionality
    document.body.classList.add('printing');
    window.print();
}

function exportItemData() {
    window.location.href = '{{ route("system.suppliers.export") }}?format=excel&type=items';
}
</script>
@endpush