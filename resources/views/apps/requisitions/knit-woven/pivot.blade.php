@extends('layouts.vertical', ['title' => 'Knit & Woven Pivot'])

@section('css')
    {{-- Ensure Select2 CSS is present. If you prefer Vite-bundled CSS only, remove the CDN link after verifying builds. --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
@endsection
    <style>
        /* Force Select2 search box to display */
        .select2-container--bootstrap-5 .select2-dropdown .select2-search {
            display: block !important;
        }
        .select2-container--bootstrap-5 .select2-search--dropdown .select2-search__field {
            display: block !important;
            width: 100% !important;
        }
        
        /* Make Select2 dropdown text smaller */
        .select2-container--bootstrap-5 .select2-selection {
            font-size: 0.60rem !important; /* Even smaller */
            min-height: calc(1.5em + 0.25rem + 2px) !important;
        }
        .select2-container--bootstrap-5 .select2-selection__rendered {
            line-height: calc(1.5em + 0.25rem) !important;
            padding: 0.125rem 0.375rem !important;
            font-size: 0.60rem !important;
        }
        .select2-container--bootstrap-5 .select2-results__option {
            font-size: 0.60rem !important;
            padding: 0.2rem 0.4rem !important;
        }
        .select2-container--bootstrap-5 .select2-dropdown {
            font-size: 0.60rem !important;
        }
        .select2-container--bootstrap-5 .select2-search--dropdown .select2-search__field {
            font-size: 0.60rem !important;
            padding: 0.25rem 0.5rem !important;
        }
        
        /* Multi-select tags styling */
        .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice {
            font-size: 0.60rem !important;
            padding: 0.1rem 0.3rem !important;
        }
        .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice__remove {
            font-size: 0.60rem !important;
        }
        
        /* Fixed height for multi-select with horizontal scroll */
        .select2-container--bootstrap-5 .select2-selection--multiple {
            min-height: calc(1.5em + 0.5rem + 2px) !important;
            max-height: calc(1.5em + 0.5rem + 2px) !important;
            overflow-x: auto !important;
            overflow-y: hidden !important;
            display: flex !important;
            flex-wrap: nowrap !important;
            align-items: center !important;
        }
        .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__rendered {
            display: flex !important;
            flex-wrap: nowrap !important;
            padding: 0.125rem 0.375rem !important;
            white-space: nowrap !important;
        }
        .select2-container--bootstrap-5 .select2-selection--multiple .select2-search {
            display: inline-block !important;
            margin: 0 !important;
        }
        
        /* Custom height for filter fields */
        #buyer_filter, #brand_filter, #style_filter, #item_filter, #job_no_filter, #contract_filter {
            min-height: 40px !important;
            height: 40px !important;
        }
        
        /* Select2 filter fields height override */
        #buyer_filter + .select2-container .select2-selection--multiple,
        #brand_filter + .select2-container .select2-selection--multiple,
        #style_filter + .select2-container .select2-selection--multiple,
        #item_filter + .select2-container .select2-selection--multiple,
        #job_no_filter + .select2-container .select2-selection--multiple,
        #contract_filter + .select2-container .select2-selection--multiple {
            min-height: 40px !important;
            max-height: 40px !important;
        }
        
        /* Hide dropdown arrow icon */
        .select2-container--bootstrap-5 .select2-selection__arrow {
            display: none !important;
        }
        .select2-container--bootstrap-5 .select2-selection--single {
            padding-right: 0.375rem !important; /* Remove extra space for arrow */
        }
        
        /* Summary cards styling */
        .bg-purple {
            background-color: #6f42c1 !important;
        }
        
        /* Budget action buttons styling */
        #budget-action-buttons {
            animation: fadeIn 0.3s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-5px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Edit mode styling */
        .editable-field {
            background-color: #fff3cd !important;
            border: 2px solid #ffc107 !important;
            box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.25) !important;
        }
        
        .edit-mode-highlight {
            background-color: #d4edda !important;
            border-left: 4px solid #28a745 !important;
            padding: 0.5rem !important;
        }
        
        .avatar-sm {
            height: 3rem;
            width: 3rem;
        }
        
        .avatar-title {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
            width: 100%;
        }
        
        .display-6 {
            font-size: 1.25rem;
        }
        
        .rotating {
            animation: rotate 1s linear infinite;
        }
        
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
    </style>
@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Pivot Summary', 'title' => 'Knit & Woven Pivot'])
    
    {{-- Selected Requisitions Alert --}}
    @if(isset($selectedRequisitionsInfo))
    <div class="alert alert-info alert-dismissible fade show mb-3" role="alert">
        <div class="d-flex align-items-center">
            <i class="ti ti-info-circle me-2"></i>
            <div>
                <strong>Budget Analysis for Selected Requisitions:</strong>
                <span class="ms-2">
                    Total: <span class="badge bg-primary">{{ $selectedRequisitionsInfo['total_selected'] }}</span>
                    Knit: <span class="badge bg-success">{{ $selectedRequisitionsInfo['knit_count'] }}</span>
                    Woven: <span class="badge bg-warning">{{ $selectedRequisitionsInfo['woven_count'] }}</span>
                </span>
            </div>
            <div class="ms-auto">
                <a href="{{ route('requisitions.knit-woven.pivot') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="ti ti-arrow-left me-1"></i> View All
                </a>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        {{-- Hidden inputs to preserve selection --}}
        <input type="hidden" id="selected_ids" value="{{ $selectedRequisitionsInfo['ids'] }}">
        <input type="hidden" id="selected_types" value="{{ $selectedRequisitionsInfo['types'] }}">
    </div>
    @endif
    
    <div class="row justify-content-center">
        <div class="col-xxl-12">
            <!-- Filter card -->
            <div class="card p-3 mb-3">
                <form id="filterForm" method="GET" action="{{ route('requisitions.knit-woven.pivot') }}">
                    {{-- Hidden fields for selected requisitions --}}
                    @if(isset($selectedRequisitionsInfo))
                        <input type="hidden" name="selected_ids" value="{{ $selectedRequisitionsInfo['ids'] }}">
                        <input type="hidden" name="selected_types" value="{{ $selectedRequisitionsInfo['types'] }}">
                    @endif
                    
                    {{-- First Line: Buyer, Brand, Style, Item, Job No, Contract No --}}
                    <div class="row g-2 mb-2">
                        <div class="col-md-2">
                            <label class="form-label">Buyer</label>
                            <select name="buyer_id[]" id="buyer_filter" class="form-select corporate-field" multiple>
                                @foreach($buyers as $b)
                                    @php
                                        $isSelected = in_array($b->id, (array)request('buyer_id', []));
                                        $isAutoSelected = isset($autoPopulatedFilters['buyer_ids']) && in_array($b->id, $autoPopulatedFilters['buyer_ids']) && !request()->hasAny(['buyer_id', 'brand_id', 'style']);
                                    @endphp
                                    <option value="{{ $b->id }}" {{ $isSelected || $isAutoSelected ? 'selected' : '' }}>{{ $b->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Brand</label>
                            <select name="brand_id[]" id="brand_filter" class="form-select corporate-field" multiple>
                                @foreach($brands as $b)
                                    @php
                                        $isSelected = in_array($b->id, (array)request('brand_id', []));
                                        $isAutoSelected = isset($autoPopulatedFilters['brand_ids']) && in_array($b->id, $autoPopulatedFilters['brand_ids']) && !request()->hasAny(['buyer_id', 'brand_id', 'style']);
                                    @endphp
                                    <option value="{{ $b->id }}" {{ $isSelected || $isAutoSelected ? 'selected' : '' }}>{{ $b->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label for="style" class="form-label">Style</label>
                            <select name="style[]" id="style_filter" class="form-select corporate-field" multiple>
                                @foreach($stylesList as $st)
                                    @php
                                        $isSelected = in_array($st, (array)request('style', []));
                                        $isAutoSelected = isset($autoPopulatedFilters['styles']) && in_array($st, $autoPopulatedFilters['styles']) && !request()->hasAny(['buyer_id', 'brand_id', 'style']);
                                    @endphp
                                    <option value="{{ $st }}" {{ $isSelected || $isAutoSelected ? 'selected' : '' }}>{{ $st }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Item</label>
                            <select name="item_id[]" id="item_filter" class="form-select corporate-field" multiple>
                                @foreach($itemNames as $itemId => $item)
                                    @php
                                        $isSelected = in_array($itemId, (array)request('item_id', []));
                                        $isAutoSelected = isset($autoPopulatedFilters['item_ids']) && in_array($itemId, $autoPopulatedFilters['item_ids']) && !request()->hasAny(['buyer_id', 'brand_id', 'style']);
                                    @endphp
                                    <option value="{{ $itemId }}" {{ $isSelected || $isAutoSelected ? 'selected' : '' }}>{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Job No</label>
                            <select name="job_no[]" id="job_no_filter" class="form-select corporate-field" multiple>
                                @foreach($jobNumbersList as $jn)
                                    @php
                                        $isSelected = in_array($jn, (array)request('job_no', []));
                                        $isAutoSelected = isset($autoPopulatedFilters['job_numbers']) && in_array($jn, $autoPopulatedFilters['job_numbers']) && !request()->hasAny(['buyer_id', 'brand_id', 'style']);
                                    @endphp
                                    <option value="{{ $jn }}" {{ $isSelected || $isAutoSelected ? 'selected' : '' }}>{{ $jn }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Contract No.</label>
                            <select name="contract_number[]" id="contract_filter" class="form-select corporate-field" multiple>
                                @foreach($contracts as $cn)
                                    @php
                                        $isSelected = in_array($cn, (array)request('contract_number', []));
                                        $isAutoSelected = isset($autoPopulatedFilters['contract_numbers']) && in_array($cn, $autoPopulatedFilters['contract_numbers']) && !request()->hasAny(['buyer_id', 'brand_id', 'style']);
                                    @endphp
                                    <option value="{{ $cn }}" {{ $isSelected || $isAutoSelected ? 'selected' : '' }}>{{ $cn }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <input type="hidden" name="entry_type" id="entry_type_hidden" value="{{ $entryType ?? 'all' }}">

                    {{-- Second Line: All Date Filters + Buttons --}}
                    <div class="row g-2 align-items-end">
                        <div class="col-md-2">
                            <div class="border rounded p-2">
                                <div class="row g-1">
                                    <div class="col-6">
                                        <label class="form-label small mb-1">Entry From</label>
                                        <input type="date" name="entry_date_from" value="{{ request('entry_date_from') }}" class="form-control form-control-sm corporate-field">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small mb-1">Entry To</label>
                                        <input type="date" name="entry_date_to" value="{{ request('entry_date_to') }}" class="form-control form-control-sm">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="border rounded p-2">
                                <div class="row g-1">
                                    <div class="col-6">
                                        <label class="form-label small mb-1">Delivery From</label>
                                        <input type="date" name="delivery_date_from" value="{{ request('delivery_date_from') }}" class="form-control form-control-sm corporate-field">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small mb-1">Delivery To</label>
                                        <input type="date" name="delivery_date_to" value="{{ request('delivery_date_to') }}" class="form-control form-control-sm">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="border rounded p-2">
                                <div class="row g-1">
                                    <div class="col-6">
                                        <label class="form-label small mb-1">Order Booking From</label>
                                        <input type="date" name="order_booking_date_from" value="{{ request('order_booking_date_from') }}" class="form-control form-control-sm">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small mb-1">Order Booking To</label>
                                        <input type="date" name="order_booking_date_to" value="{{ request('order_booking_date_to') }}" class="form-control form-control-sm">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="border rounded p-2">
                                <div class="row g-1">
                                    <div class="col-6">
                                        <label class="form-label small mb-1">PO-wise RFI/SD From</label>
                                        <input type="date" name="rfi_sd_date_from" value="{{ request('rfi_sd_date_from') }}" class="form-control form-control-sm">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small mb-1">PO-wise RFI/SD To</label>
                                        <input type="date" name="rfi_sd_date_to" value="{{ request('rfi_sd_date_to') }}" class="form-control form-control-sm">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="border rounded p-2">
                                <div class="row g-1">
                                    <div class="col-6">
                                        <label class="form-label small mb-1">Yarn Booking From</label>
                                        <input type="date" name="yarn_booking_date_from" value="{{ request('yarn_booking_date_from') }}" class="form-control form-control-sm">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small mb-1">Yarn Booking To</label>
                                        <input type="date" name="yarn_booking_date_to" value="{{ request('yarn_booking_date_to') }}" class="form-control form-control-sm">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-2 d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-sm flex-fill" id="filterButton">
                                <i class="ti ti-filter me-1"></i> <span id="filterButtonText">Filter</span>
                            </button>
                            @if(isset($selectedRequisitionsInfo))
                                <a href="{{ route('requisitions.knit-woven.pivot', ['selected_ids' => $selectedRequisitionsInfo['ids'], 'selected_types' => $selectedRequisitionsInfo['types']]) }}" class="btn btn-secondary btn-sm flex-fill">
                                    <i class="ti ti-x me-1"></i> Clear
                                </a>
                            @else
                                <a href="{{ route('requisitions.knit-woven.pivot') }}" class="btn btn-secondary btn-sm flex-fill">
                                    <i class="ti ti-x me-1"></i> Clear
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
            <div class="d-flex justify-content-end gap-2 mb-3">
                <a href="{{ route('final-budgets') }}" class="btn btn-sm btn-outline-primary">Final Budgets</a>
                @if($filterApplied && (!isset($showResults) || $showResults))
                    <button type="button" id="add-supplier-btn" class="btn btn-sm btn-outline-success">Add Supplier</button>
                    <button type="button" id="remove-supplier-btn" class="btn btn-sm btn-outline-danger">Remove Supplier</button>
                @endif
            </div>
            </div>

            @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
            @endif


            <!-- Page header and Item Wise summary similar to the knit yarn pivot -->
            <div class="d-flex gap-4 mt-3 flex-wrap">
                <div class="flex-grow-1">
                    <h4 class="fs-xl mb-1">
                        {{ 'Pre-Budget Approval' }}
                        @if($filterApplied && (!isset($showResults) || $showResults) && !empty($factoryName))
                            : {{ $factoryName }}
                        @endif
                    </h4>
                    @if($filterApplied && (!isset($showResults) || $showResults) && ($headerBuyerName || $contractNoHeader || $deliveryDateHeader))
                        @php
                            $detailParts = [];
                            if(!empty($headerBuyerName)) {
                                $detailParts[] = 'Buyer: ' . $headerBuyerName;
                            }
                            if(!empty($contractNoHeader)) {
                                $detailParts[] = 'Contract No: ' . $contractNoHeader;
                            }
                            if(!empty($deliveryDateHeader)) {
                                $detailParts[] = 'Shipping Date: ' . $deliveryDateHeader;
                            }
                        @endphp
                        <p class="fw-semibold mb-0" style="font-size: 14px;">
                            @foreach($detailParts as $part)
                                <span>{{ $part }}</span><br>
                            @endforeach
                        </p>
                    @endif
                </div>
                @if(($filterApplied && (!isset($showResults) || $showResults)) && isset($itemSummary) && count($itemSummary))
                <div class="card shadow col-xxl-4 col-lg-10 mb-3 ms-auto">
                    <div class="card-body p-2">
                        <h5 class="mb-2 fw-bold border rounded px-2 py-1" style="font-size: 16px; color:#0d6efd;">Item Wise Summary</h5>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered table-striped align-middle" id="item-summary-table">
                                <thead>
                                    <tr>
                                        <th>Order Type</th>
                                        <th>Dept.</th>
                                        <th>Item</th>
                                        <th>No of Style</th>
                                        <th>Order Qty</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($itemSummary as $it)
                                    <tr>
                                        <td>{{ $it->order_type }}</td>
                                        <td>{{ $it->department }}</td>
                                        <td>{{ optional($itemNames->get($it->item_id))->name }}</td>
                                        <td>{{ number_format($it->count_styles ?? 0) }}</td>
                                        <td>{{ number_format($it->sum_order_qty ?? 0) }} Pcs</td>
                                    </tr>
                                    @endforeach
                                    <tr class="fw-bold">
                                        <td colspan="3" class="text-end">Grand Total</td>
                                        <td>{{ number_format($itemTotals['count_styles'] ?? 0) }}</td>
                                        <td>{{ number_format($itemTotals['sum_order_qty'] ?? 0) }} Pcs</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- Big tables: moved to the summary area to replace small cards earlier in the view; original block removed. -->
                @endif
            </div>

                @if($filterApplied && (!isset($showResults) || $showResults))
                <form id="pivot-update-form" method="POST" action="{{ route('requisitions.knit-woven.pivot.update') }}">
                    @csrf
                    {{-- Include selected requisitions data --}}
                    @if(isset($selectedRequisitionsInfo))
                        <input type="hidden" name="selected_ids" value="{{ $selectedRequisitionsInfo['ids'] }}">
                        <input type="hidden" name="selected_types" value="{{ $selectedRequisitionsInfo['types'] }}">
                    @endif
                    @if(isset($filters) && is_array($filters))
                        @foreach($filters as $key => $value)
                            @if(is_array($value))
                                @foreach($value as $v)
                                    <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                                @endforeach
                            @else
                                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                            @endif
                        @endforeach
                    @endif
                    <input type="hidden" name="others" value="{{ isset($others) ? $others : 0 }}" id="others-hidden">
                    <input type="hidden" name="total_fob_value" value="{{ $overallTotals['total_fob'] ?? 0 }}" id="total-fob-hidden">
                    <input type="hidden" name="source_pivot_id" id="source-pivot-id" value="">
                    <div class="row">
                        <!-- Knit Yarn table -->
                        <div class="col-xxl-12 mb-4">
                            <div class="card shadow">
                                <div class="card-body p-2">
                                    <h5 class="mb-2 fw-bold border rounded px-2 py-1" style="font-size: 16px; color:#0d6efd;">Knit Yarn Requisition</h5>
                                    <div class="table-responsive">
                                        <table id="yarn-table" class="table table-sm table-bordered table-striped align-middle table-excel">
                                            <thead>
                                                <tr>
                                                    <th>S/L</th>
                                                    <th>Yarn Count</th>
                                                    <th>Composition</th>
                                                    <th>Fabric Type</th>
                                                    <th>Total Req Yarn (Kg)</th>
                                                    <th>Use from Stock (Kg)</th>
                                                    <th>Need to Purchase (Kg)</th>
                                                    {{-- Price column is marked with price-col for vendor insertion logic --}}
                                                    @for($i = 0; $i < $maxVendorCount; $i++)
                                                        <th>
                                                            <select name="yarn_supplier_headers[{{ $i }}][supplier_id]" class="form-select form-select-sm">
                                                                <option value="">-- Select Supplier --</option>
                                                                @foreach($suppliers as $supplier)
                                                                    <option value="{{ $supplier->id }}" {{ (isset($yarnSupplierHeaders[$i]) && $yarnSupplierHeaders[$i] == $supplier->id) ? 'selected' : '' }}>{{ $supplier->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </th>
                                                    @endfor
                                                    <th class="price-col">Yarn Price (USD/Kg)</th>
                                                    <th class="price-col">Yarn Value (USD)</th>
                                                    <th>Remarks</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php $yarnIndex = 0; @endphp
                                                @foreach($yarnGroups as $yg)
                                                    <tr class="yarn-row" data-row-index="{{ $yarnIndex }}">
                                                        <td>{{ ++$yarnIndex }}</td>
                                                        <td>{{ $yg->yarn_count }}</td>
                                                        <td>{{ $yg->composition }}</td>
                                                        <td>{{ $yg->fabric_type }}</td>
                                                        <td class="yarn-req-cell">{{ number_format($yg->sum_total_req_yarn, 2) }} kg</td>
                                                        <td><input type="number" step="0.001" class="form-control form-control-sm yarn-stock-input" name="yarn_stock[{{ $yarnIndex - 1 }}]" value="{{ isset($yg->use_from_stock) ? number_format($yg->use_from_stock, 3, '.', '') : '' }}"></td>
                                                        <td><input type="number" step="0.001" class="form-control form-control-sm yarn-need-input" name="yarn_need[{{ $yarnIndex - 1 }}]" value="{{ isset($yg->need_to_purchase) ? number_format($yg->need_to_purchase, 3, '.', '') : '' }}"></td>
                                                        @for($i = 0; $i < $maxVendorCount; $i++)
                                                            <td>
                                                                <input type="number" step="0.01" class="form-control form-control-sm yarn-supplier-price-input" name="yarn_supplier_prices[{{ $yarnIndex - 1 }}][{{ $i }}][price]" value="{{ isset($yg->supplier_prices[$i]['price']) ? number_format($yg->supplier_prices[$i]['price'], 2, '.', '') : '' }}">
                                                                    <input type="hidden" name="yarn_supplier_prices[{{ $yarnIndex - 1 }}][{{ $i }}][supplier_id]" value="{{ isset($yg->supplier_prices[$i]['supplier_id']) ? $yg->supplier_prices[$i]['supplier_id'] : '' }}">
                                                            </td>
                                                        @endfor
                                                        <td>
                                                            <input type="number" step="0.0001" min="0" class="form-control form-control-sm yarn-price-input" name="yarn_price[{{ $yarnIndex - 1 }}]" value="{{ isset($yg->manual_price) ? number_format($yg->manual_price, 4, '.', '') : '' }}">
                                                        </td>
                                                        <td class="yarn-value-cell" data-value="{{ $yg->row_value ?? 0 }}">{{ number_format($yg->row_value ?? 0, 2) }}</td>
                                                        <td><input type="text" class="form-control form-control-sm yarn-remark-input" name="yarn_remarks[{{ $yarnIndex - 1 }}]" value="{{ isset($yarnRemarks[$yarnIndex - 1]) ? $yarnRemarks[$yarnIndex - 1] : '' }}"></td>
                                                    </tr>
                                                @endforeach
                                                <!-- Totals row -->
                                                <tr class="fw-bold">
                                                    <td colspan="4" class="text-end">Grand Total</td>
                                                    <td id="yarn-total-req">{{ number_format($totals['yarn_total_req'], 2) }}</td>
                                                    <td id="yarn-total-stock">{{ number_format($totals['yarn_use_from_stock'], 2) }}</td>
                                                    <td id="yarn-total-need">{{ number_format($totals['yarn_need_to_purchase'], 2) }}</td>
                                                    @for($i = 0; $i < $maxVendorCount; $i++)
                                                        <td></td>
                                                    @endfor
                                                    <td></td>
                                                    <td id="yarn-total-cost">{{ number_format($totals['yarn_cost'], 2) }}</td>
                                                    <td></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Woven Fabric table -->
                        <div class="col-xxl-12 mb-4">
                            <div class="card shadow">
                                <div class="card-body p-2">
                                    <h5 class="mb-2 fw-bold border rounded px-2 py-1" style="font-size: 16px; color:#0d6efd;">Woven Fabric Requisition</h5>
                                    <div class="table-responsive">
                                        <table id="woven-table" class="table table-sm table-bordered table-striped align-middle table-excel">
                                            <thead>
                                                <tr>
                                                    <th>S/L</th>
                                                    <th>Style</th>
                                                    <th>Composition</th>
                                                    <th>Fabrication</th>
                                                    <th>Total Req Fabric (Yds)</th>
                                                    <th>Use from Stock (Yds)</th>
                                                    <th>Need to Purchase (Yds)</th>
                                                    @for($i = 0; $i < $maxVendorCount; $i++)
                                                        <th>
                                                            <select name="woven_supplier_headers[{{ $i }}][supplier_id]" class="form-select form-select-sm">
                                                                <option value="">-- Select Supplier --</option>
                                                                @foreach($suppliers as $supplier)
                                                                    <option value="{{ $supplier->id }}" {{ (isset($wovenSupplierHeaders[$i]) && $wovenSupplierHeaders[$i] == $supplier->id) ? 'selected' : '' }}>{{ $supplier->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </th>
                                                    @endfor
                                                    <th class="price-col">Fabric Price (USD/Yd)</th>
                                                    <th class="price-col">Fabric Value (USD)</th>
                                                    <th>Remarks</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php $wovenIndex = 0; @endphp
                                                @foreach($wovenGroups as $wg)
                                                    <tr class="woven-row" data-row-index="{{ $wovenIndex }}">
                                                        <td>{{ ++$wovenIndex }}</td>
                                                        <td>{{ $wg->style }}</td>
                                                        <td>{{ $wg->composition }}</td>
                                                        <td>{{ $wg->fabrication }}</td>
                                                        <td class="woven-req-cell">{{ number_format($wg->sum_total_req_fabric, 2) }} yds</td>
                                                        <td><input type="number" step="0.001" class="form-control form-control-sm woven-stock-input" name="woven_stock[{{ $wovenIndex - 1 }}]" value="{{ isset($wg->use_from_stock) ? number_format($wg->use_from_stock, 3, '.', '') : '' }}"></td>
                                                        <td><input type="number" step="0.001" class="form-control form-control-sm woven-need-input" name="woven_need[{{ $wovenIndex - 1 }}]" value="{{ isset($wg->need_to_purchase) ? number_format($wg->need_to_purchase, 3, '.', '') : '' }}"></td>
                                                        @for($i = 0; $i < $maxVendorCount; $i++)
                                                            <td>
                                                                <input type="number" step="0.01" class="form-control form-control-sm woven-supplier-price-input" name="woven_supplier_prices[{{ $wovenIndex - 1 }}][{{ $i }}][price]" value="{{ isset($wg->supplier_prices[$i]['price']) ? number_format($wg->supplier_prices[$i]['price'], 2, '.', '') : '' }}">
                                                                <input type="hidden" name="woven_supplier_prices[{{ $wovenIndex - 1 }}][{{ $i }}][supplier_id]" value="{{ isset($wg->supplier_prices[$i]['supplier_id']) ? $wg->supplier_prices[$i]['supplier_id'] : '' }}">
                                                            </td>
                                                        @endfor
                                                        <td>
                                                            <input type="number" step="0.0001" min="0" class="form-control form-control-sm woven-price-input" name="woven_price[{{ $wovenIndex - 1 }}]" value="{{ isset($wg->manual_price) ? number_format($wg->manual_price, 4, '.', '') : '' }}">
                                                        </td>
                                                        <td class="woven-value-cell" data-value="{{ $wg->row_value ?? 0 }}">{{ number_format($wg->row_value ?? 0, 2) }}</td>
                                                        <td><input type="text" class="form-control form-control-sm woven-remark-input" name="woven_remarks[{{ $wovenIndex - 1 }}]" value="{{ isset($wovenRemarks[$wovenIndex - 1]) ? $wovenRemarks[$wovenIndex - 1] : '' }}"></td>
                                                    </tr>
                                                @endforeach
                                                <tr class="fw-bold">
                                                    <td colspan="4" class="text-end">Grand Total</td>
                                                    <td id="woven-total-req">{{ number_format($totals['woven_total_req'], 2) }}</td>
                                                    <td id="woven-total-stock">{{ number_format($totals['woven_use_from_stock'], 2) }}</td>
                                                    <td id="woven-total-need">{{ number_format($totals['woven_need_to_purchase'], 2) }}</td>
                                                    @for($i = 0; $i < $maxVendorCount; $i++)
                                                        <td></td>
                                                    @endfor
                                                    <td></td>
                                                    <td id="woven-total-cost">{{ number_format($totals['woven_cost'], 2) }}</td>
                                                    <td></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- The rest of the view (summaries, costs, print, finalize) is similar to the pivot template
                             but shortened for brevity in this module.  The logic mirrors the working pivot view. -->
                        <div class="col-xxl-12 mb-3">
                            <div class="row">
                                <div class="col-xxl-8 col-lg-8">
                                    @php
                                        // Fabrication wise Yarn summary
                                        $fabricationYarn = [];
                                        foreach ($yarnGroups ?? [] as $yg) {
                                            $f = $yg->fabric_type ?? ($yg->fabrication ?? 'Unknown');
                                            $fabricationYarn[$f]['order_count'] = ($fabricationYarn[$f]['order_count'] ?? 0) + 1;
                                            $fabricationYarn[$f]['total_yarn'] = ($fabricationYarn[$f]['total_yarn'] ?? 0) + (float) ($yg->sum_total_req_yarn ?? 0);
                                        }
                                        // Delivery date wise Yarn summary
                                        // Use the dedicated delivery summary query returned by the controller
                                        $deliveryYarn = [];
                                        foreach ($deliverySummaryYarn ?? [] as $ds) {
                                            $d = $ds->delivery_date ?? null;
                                            $key = $d ? (is_string($d) ? date('Y-m-d', strtotime($d)) : (method_exists($d, 'format') ? $d->format('Y-m-d') : (string) $d)) : 'N/A';
                                            $deliveryYarn[$key] = [
                                                'count_styles' => (int) ($ds->count_styles ?? 0),
                                                'total_order_qty' => (int) ($ds->sum_order_qty ?? 0),
                                                'total_order_value' => (float) ($ds->sum_fob_value ?? 0),
                                                'total_yarn' => (float) ($ds->sum_total_req_yarn ?? 0),
                                            ];
                                        }
                                        // Fabrication wise Woven summary
                                        $fabricationWoven = [];
                                        foreach ($wovenGroups ?? [] as $wg) {
                                            $f = $wg->fabrication ?? ($wg->fabric_type ?? 'Unknown');
                                            $fabricationWoven[$f]['order_count'] = ($fabricationWoven[$f]['order_count'] ?? 0) + 1;
                                            $fabricationWoven[$f]['total_fabric'] = ($fabricationWoven[$f]['total_fabric'] ?? 0) + (float) ($wg->sum_total_req_fabric ?? 0);
                                        }
                                        // Delivery date wise Woven summary
                                        // Use the dedicated delivery summary query returned by the controller
                                        $deliveryWoven = [];
                                        foreach ($deliverySummaryWoven ?? [] as $dw) {
                                            $d = $dw->delivery_date ?? null;
                                            $key = $d ? (is_string($d) ? date('Y-m-d', strtotime($d)) : (method_exists($d, 'format') ? $d->format('Y-m-d') : (string) $d)) : 'N/A';
                                            $deliveryWoven[$key] = [
                                                'count_styles' => (int) ($dw->count_styles ?? 0),
                                                'total_order_qty' => (int) ($dw->sum_order_qty ?? 0),
                                                'total_order_value' => (float) ($dw->sum_fob_value ?? 0),
                                                'total_fabric' => (float) ($dw->sum_total_req_yarn ?? 0),
                                            ];
                                        }
                                        // Knitting & Dyeing & Accessories summary available values
                                        $knitOverride = $overrideKnit ?? null;
                                        $dyeOverride = $overrideDye ?? null;
                                        $accOverride = $overrideAcc ?? null;
                                        $embOverride = $overrideEmb ?? null;
                                    @endphp
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="card shadow">
                                                <div class="card-body p-2">
                                                    <h6 class="fw-bold mb-2">Fabrication Wise QTY / Yarn KG</h6>
                                                    <div class="table-responsive">
                                                        <table class="table table-sm table-bordered table-striped mb-0">
                                                            <thead><tr><th>Fabrication</th><th>Orders</th><th>Total Yarn (Kg)</th></tr></thead>
                                                            <tbody>
                                                                @foreach($fabricationYarn as $fab => $vals)
                                                                    <tr>
                                                                        <td>{{ $fab }}</td>
                                                                        <td>{{ number_format($vals['order_count'] ?? 0) }}</td>
                                                                        <td>{{ number_format($vals['total_yarn'] ?? 0, 2) }}</td>
                                                                    </tr>
                                                                @endforeach
                                                                <tr class="fw-bold"><td>Total</td><td>{{ number_format(array_sum(array_column($fabricationYarn ?: [], 'order_count')) ?? 0) }}</td><td>{{ number_format(array_sum(array_column($fabricationYarn ?: [], 'total_yarn')) ?? 0, 2) }}</td></tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card shadow">
                                                <div class="card-body p-2">
                                                    <h6 class="fw-bold mb-2">Delivery Date Wise Summary (Yarn)</h6>
                                                    <div class="table-responsive">
                                                        <table class="table table-sm table-bordered table-striped mb-0">
                                                            <thead><tr><th>Delivery Date</th><th>Total No of Style</th><th>Total Order Qty</th><th>Total Order Value</th><th>Total Req Yarn (Kg)</th></tr></thead>
                                                            <tbody>
                                                                @foreach($deliveryYarn as $date => $vals)
                                                                    @php
                                                                        // Determine a safe localized display value for the delivery date.
                                                                        // Use d-m-Y formatting for localized display, fallback to 'N/A'.
                                                                        $displayDate = 'N/A';
                                                                        if (is_object($date) && method_exists($date, 'format')) {
                                                                            $displayDate = $date->format('d-m-Y');
                                                                        } else {
                                                                            $raw = (string) ($date ?? '');
                                                                            if (strtolower($raw) === 'n/a' || trim($raw) === '') {
                                                                                $displayDate = 'N/A';
                                                                            } else {
                                                                                $ts = strtotime($raw);
                                                                                if ($ts !== false && $raw !== '0000-00-00') {
                                                                                    $displayDate = date('d-m-Y', $ts);
                                                                                } else {
                                                                                    // Keep raw value if it's not a typical date string (e.g., textual label)
                                                                                    $displayDate = $raw ?: 'N/A';
                                                                                }
                                                                            }
                                                                        }
                                                                    @endphp
                                                                    <tr>
                                                                        <td>{{ $displayDate }}</td>
                                                                        <td>{{ number_format($vals['count_styles'] ?? 0) }}</td>
                                                                        <td>{{ number_format($vals['total_order_qty'] ?? 0) }}</td>
                                                                        <td>${{ number_format($vals['total_order_value'] ?? 0, 2) }}</td>
                                                                        <td>{{ number_format($vals['total_yarn'] ?? 0, 2) }}</td>
                                                                    </tr>
                                                                @endforeach
                                                                @php
                                                                    $deliveryYarnTotals = [
                                                                        'count_styles' => array_sum(array_column($deliveryYarn ?: [], 'count_styles')),
                                                                        'total_order_qty' => array_sum(array_column($deliveryYarn ?: [], 'total_order_qty')),
                                                                        'total_order_value' => array_sum(array_column($deliveryYarn ?: [], 'total_order_value')),
                                                                        'total_yarn' => array_sum(array_column($deliveryYarn ?: [], 'total_yarn')),
                                                                    ];
                                                                @endphp
                                                                <tr class="fw-bold">
                                                                    <td>Grand Total</td>
                                                                    <td>{{ number_format($deliveryYarnTotals['count_styles'] ?? 0) }}</td>
                                                                    <td>{{ number_format($deliveryYarnTotals['total_order_qty'] ?? 0) }}</td>
                                                                    <td>${{ number_format($deliveryYarnTotals['total_order_value'] ?? 0, 2) }}</td>
                                                                    <td>{{ number_format($deliveryYarnTotals['total_yarn'] ?? 0, 2) }}</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card shadow">
                                                <div class="card-body p-2">
                                                    <h6 class="fw-bold mb-2">Fabrication Wise QTY / Fabric Yds</h6>
                                                    <div class="table-responsive">
                                                        <table class="table table-sm table-bordered table-striped mb-0">
                                                            <thead><tr><th>Fabrication</th><th>Orders</th><th>Total Fabric (yds)</th></tr></thead>
                                                            <tbody>
                                                                @foreach($fabricationWoven as $fab => $vals)
                                                                    <tr>
                                                                        <td>{{ $fab }}</td>
                                                                        <td>{{ number_format($vals['order_count'] ?? 0) }}</td>
                                                                        <td>{{ number_format($vals['total_fabric'] ?? 0, 2) }}</td>
                                                                    </tr>
                                                                @endforeach
                                                                @php
                                                                    $fabricationWovenTotals = [
                                                                        'order_count' => array_sum(array_column($fabricationWoven ?: [], 'order_count')),
                                                                        'total_fabric' => array_sum(array_column($fabricationWoven ?: [], 'total_fabric')),
                                                                    ];
                                                                @endphp
                                                                <tr class="fw-bold"><td>Total</td><td>{{ number_format($fabricationWovenTotals['order_count'] ?? 0) }}</td><td>{{ number_format($fabricationWovenTotals['total_fabric'] ?? 0, 2) }}</td></tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card shadow">
                                                <div class="card-body p-2">
                                                    <h6 class="fw-bold mb-2">Delivery Date Wise Summary (Woven)</h6>
                                                    <div class="table-responsive">
                                                        <table class="table table-sm table-bordered table-striped mb-0">
                                                            <thead><tr><th>Delivery Date</th><th>Total No of Style</th><th>Total Order Qty</th><th>Total Order Value</th><th>Total Req Yarn (Yds)</th></tr></thead>
                                                            <tbody>
                                                                @foreach($deliveryWoven as $date => $vals)
                                                                    @php
                                                                        $displayDate = 'N/A';
                                                                        if (is_object($date) && method_exists($date, 'format')) {
                                                                            $displayDate = $date->format('d-m-Y');
                                                                        } else {
                                                                            $raw = (string) ($date ?? '');
                                                                            if (strtolower($raw) === 'n/a' || trim($raw) === '') {
                                                                                $displayDate = 'N/A';
                                                                            } else {
                                                                                $ts = strtotime($raw);
                                                                                if ($ts !== false && $raw !== '0000-00-00') {
                                                                                    $displayDate = date('d-m-Y', $ts);
                                                                                } else {
                                                                                    $displayDate = $raw ?: 'N/A';
                                                                                }
                                                                            }
                                                                        }
                                                                    @endphp
                                                                    <tr>
                                                                        <td>{{ $displayDate }}</td>
                                                                        <td>{{ number_format($vals['count_styles'] ?? 0) }}</td>
                                                                        <td>{{ number_format($vals['total_order_qty'] ?? 0) }}</td>
                                                                        <td>${{ number_format($vals['total_order_value'] ?? 0, 2) }}</td>
                                                                        <td>{{ number_format($vals['total_fabric'] ?? 0, 2) }}</td>
                                                                    </tr>
                                                                @endforeach
                                                                @php
                                                                    $deliveryWovenTotals = [
                                                                        'count_styles' => array_sum(array_column($deliveryWoven ?: [], 'count_styles')),
                                                                        'total_order_qty' => array_sum(array_column($deliveryWoven ?: [], 'total_order_qty')),
                                                                        'total_order_value' => array_sum(array_column($deliveryWoven ?: [], 'total_order_value')),
                                                                        'total_fabric' => array_sum(array_column($deliveryWoven ?: [], 'total_fabric')),
                                                                    ];
                                                                @endphp
                                                                <tr class="fw-bold">
                                                                    <td>Grand Total</td>
                                                                    <td>{{ number_format($deliveryWovenTotals['count_styles'] ?? 0) }}</td>
                                                                    <td>{{ number_format($deliveryWovenTotals['total_order_qty'] ?? 0) }}</td>
                                                                    <td>${{ number_format($deliveryWovenTotals['total_order_value'] ?? 0, 2) }}</td>
                                                                    <td>{{ number_format($deliveryWovenTotals['total_fabric'] ?? 0, 2) }}</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Replaced: Big Knit/Dye and Accessories tables (moved here to replace the small summary cards) -->
                                    </div>
                                </div>
                                <div class="col-xxl-4 col-lg-4 mb-3 d-flex flex-column">
                                    <div class="card shadow flex-grow-1">
                                        <div class="card-body p-2">
                                            <div class="fw-bold mb-2" style="font-size: 16px; background-color: #dbe7f9; padding: 4px; color:#0d6efd;">
                                                Total FOB Value: ${{ number_format($overallTotals['total_fob'], 2) }}
                                            </div>
                                            <div class="table-responsive" data-total-fob="{{ $overallTotals['total_fob'] ?? 0 }}">
                                                <table class="table table-sm table-bordered table-striped align-middle" id="cost-breakdown-table">
                                                    <thead>
                                                        <tr>
                                                            <th>Component</th>
                                                            <th>Cost (USD)</th>
                                                            <th>% of FOB</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>Yarn Cost</td>
                                                            <td id="cost-yarn">{{ number_format($totals['yarn_cost'], 2) }}</td>
                                                            <td id="perc-yarn">{{ number_format($percent['yarn'], 2) }}%</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Knitting Cost</td>
                                                            <td>
                                                                <input type="number" step="0.01" class="form-control form-control-sm cost-override-input" id="cost-knit-input" name="knit_cost_override" value="{{ $overrideKnit !== null && $overrideKnit !== '' ? number_format($overrideKnit, 2, '.', '') : '' }}" data-manual="{{ ($overrideKnit !== null && $overrideKnit !== '') ? 'true' : 'false' }}">
                                                            </td>
                                                            <td id="perc-knit">{{ number_format($percent['knit'], 2) }}%</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Dyeing Finishing Cost</td>
                                                            <td>
                                                                <input type="number" step="0.01" class="form-control form-control-sm cost-override-input" id="cost-dye-input" name="dye_cost_override" value="{{ $overrideDye !== null && $overrideDye !== '' ? number_format($overrideDye, 2, '.', '') : '' }}" data-manual="{{ ($overrideDye !== null && $overrideDye !== '') ? 'true' : 'false' }}">
                                                            </td>
                                                            <td id="perc-dye">{{ number_format($percent['dye'], 2) }}%</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Woven Fabric Cost</td>
                                                            <td id="cost-woven">{{ number_format($totals['woven_cost'], 2) }}</td>
                                                            <td id="perc-woven">{{ number_format($percent['woven'], 2) }}%</td>
                                                        </tr>
                                                        <tr class="fw-bold">
                                                            <td>Total Fabric Cost</td>
                                                            <td id="cost-fabric-total">{{ number_format($totalFabricCost, 2) }}</td>
                                                            <td id="perc-fabric-total">{{ number_format($percent['fabric_total'], 2) }}%</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Accessories Cost</td>
                                                            <td>
                                                                <input type="number" step="0.01" class="form-control form-control-sm cost-override-input" id="cost-acc-input" name="acc_cost_override" value="{{ $overrideAcc !== null && $overrideAcc !== '' ? number_format($overrideAcc, 2, '.', '') : '' }}" data-manual="{{ ($overrideAcc !== null && $overrideAcc !== '') ? 'true' : 'false' }}">
                                                            </td>
                                                            <td id="perc-acc">{{ number_format($percent['acc'], 2) }}%</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Embellishment Cost</td>
                                                            <td>
                                                                <input type="number" step="0.01" class="form-control form-control-sm cost-override-input" id="cost-emb-input" name="emb_cost_override" value="{{ $overrideEmb !== null && $overrideEmb !== '' ? number_format($overrideEmb, 2, '.', '') : '' }}" data-manual="{{ ($overrideEmb !== null && $overrideEmb !== '') ? 'true' : 'false' }}">
                                                            </td>
                                                            <td id="perc-emb">{{ number_format($percent['emb'], 2) }}%</td>
                                                        </tr>
                                                        <tr class="fw-bold">
                                                            <td>Sub Total Cost</td>
                                                            <td id="cost-sub-total">{{ number_format($subTotal, 2) }}</td>
                                                            <td id="perc-sub-total">{{ number_format($percent['sub_total'], 2) }}%</td>
                                                        </tr>
                                                        <tr class="fw-bold" style="font-size: 16px; background-color: #dbe7f9; padding: 4px; color:#0d6efd;">
                                                            <td>CM, Utilities, Rent &amp; Others</td>
                                                            <td id="cost-others">{{ number_format($others, 2) }}</td>
                                                            <td id="perc-others">{{ number_format($percent['others'], 2) }}%</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                                            <div class="col-xxl-6 col-lg-6 mb-3">
                                                <div class="card shadow h-100">
                                                    <div class="card-body p-2 d-flex flex-column">
                                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                                            <h5 class="mb-0 fw-bold border rounded px-2 py-1" style="font-size: 16px; color:#0d6efd;">Knitting & Dyeing Cost</h5>
                                                            <div class="mb-0 d-flex align-items-center">
                                                                <label for="dollar-rate" class="form-label mb-0 me-2">Dollar Rate (BDT)</label>
                                                                <input type="number" step="0.01" class="form-control form-control-sm" id="dollar-rate" name="dollar_rate" value="{{ $dollarRate ?? '' }}" style="width: 90px;">
                                                            </div>
                                                        </div>
                                                        <div class="table-responsive flex-grow-1">
                                                            <table class="table table-sm table-bordered table-striped align-middle fabric-summary-table" id="knit-dye-table">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Fabric Type</th>
                                                                        <th>Fabrication</th>
                                                                        <th>Qty (Kg)</th>
                                                                        <th>Knitting Cost in BDT</th>
                                                                        <th>Knitting Cost (USD)</th>
                                                                        <th>Dyeing Cost in BDT</th>
                                                                        <th>Dyeing Cost (USD)</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @php $totalKnitUsd = 0; $totalDyeUsd = 0; $totalQtyKnit = 0; @endphp
                                                                    @foreach($fabricSummaryYarn as $loopIndex => $fs)
                                                                        @php
                                                                            $qtyKg = $fs->qty_kg ?? 0;
                                                                            $totalQtyKnit += $qtyKg;
                                                                            $kBdt = isset($knitCostRows[$loopIndex]) && is_numeric($knitCostRows[$loopIndex]) ? (float)$knitCostRows[$loopIndex] : 0;
                                                                            $dBdt = isset($dyeCostRows[$loopIndex]) && is_numeric($dyeCostRows[$loopIndex]) ? (float)$dyeCostRows[$loopIndex] : 0;
                                                                            $kUsd = ($dollarRate && $dollarRate > 0) ? ($qtyKg * $kBdt) / $dollarRate : 0;
                                                                            $dUsd = ($dollarRate && $dollarRate > 0) ? ($qtyKg * $dBdt) / $dollarRate : 0;
                                                                            $totalKnitUsd += $kUsd;
                                                                            $totalDyeUsd += $dUsd;
                                                                        @endphp
                                                                        <tr data-row-index="{{ $loopIndex }}" data-qty="{{ $qtyKg }}">
                                                                            <td>{{ $fs->fabric_type }}</td>
                                                                            <td>{{ $fs->fabrication ?? $fs->fabric_type }}</td>
                                                                            <td>{{ number_format($qtyKg, 2) }}</td>
                                                                            <td><input type="number" step="0.01" class="form-control form-control-sm knit-cost-input" name="knit_cost_bdt[{{ $loopIndex }}]" value="{{ $kBdt }}"></td>
                                                                            <td class="text-end knit-usd-cell">{{ $kUsd > 0 ? '$' . number_format($kUsd, 2) : '$0.00' }}</td>
                                                                            <td><input type="number" step="0.01" class="form-control form-control-sm dye-cost-input" name="dye_cost_bdt[{{ $loopIndex }}]" value="{{ $dBdt }}"></td>
                                                                            <td class="text-end dye-usd-cell">{{ $dUsd > 0 ? '$' . number_format($dUsd, 2) : '$0.00' }}</td>
                                                                        </tr>
                                                                    @endforeach
                                                                    <tr class="fw-bold">
                                                                        <td colspan="2" class="text-end">Total</td>
                                                                        <td>{{ number_format($totalQtyKnit, 2) }}</td>
                                                                        <td></td>
                                                                        <td id="total-knit-usd">{{ $totalKnitUsd > 0 ? '$' . number_format($totalKnitUsd, 2) : '$0.00' }}</td>
                                                                        <td></td>
                                                                        <td id="total-dye-usd">{{ $totalDyeUsd > 0 ? '$' . number_format($totalDyeUsd, 2) : '$0.00' }}</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xxl-6 col-lg-6 mb-3">
                                                <div class="card shadow h-100">
                                                    <div class="card-body p-2 d-flex flex-column">
                                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                                            <h5 class="mb-2 fw-bold border rounded px-2 py-1" style="font-size: 16px; color:#0d6efd;">Accessories &amp; Embellishment Cost <small id="accessories-input-currency-label" class="text-muted ms-2">(Inputs: USD)</small></h5>
                                                            <div class="mb-0 d-flex align-items-center">
                                                                <label for="accessories-currency" class="form-label mb-0 me-2 small">Currency</label>
                                                                <select id="accessories-currency" class="form-select form-select-sm" style="width:100px;">
                                                                    <option value="USD" selected>USD</option>
                                                                    <option value="BDT">BDT</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="table-responsive flex-grow-1">
                                                            <table class="table table-sm table-bordered table-striped align-middle style-summary-table table-excel" id="accessories-table">
                                                                <thead>
                                                                    <tr>
                                                                        <th>SL No</th>
                                                                        <th>Style No</th>
                                                                        <th>Order Qty (Pcs)</th>
                                                                        <th>Qty/Dz</th>
                                                                        <th>TrimsCost/Dz</th>
                                                                        <th>Accessories Cost (USD)</th>
                                                                        <th>Embellishment Cost/Dz</th>
                                                                        <th>Embellishment Cost (USD)</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @php $accTotal = 0; $embTotal = 0; $totalOrderQty = 0; @endphp
                                                                    @foreach($styleSummary as $sIndex => $ss)
                                                                        @php
                                                                            $qtyPcs = $ss->order_qty ?? 0;
                                                                            $qtyDz  = $qtyPcs / 12.0;
                                                                            $totalOrderQty += $qtyPcs;
                                                                            $trimDz = isset($trimCostRows[$sIndex]) && is_numeric($trimCostRows[$sIndex]) ? (float)$trimCostRows[$sIndex] : 0;
                                                                            $embDz  = isset($embCostRows[$sIndex]) && is_numeric($embCostRows[$sIndex]) ? (float)$embCostRows[$sIndex] : 0;
                                                                            $trimVal = $qtyDz * $trimDz;
                                                                            $embVal  = $qtyDz * $embDz;
                                                                            $accTotal += $trimVal;
                                                                            $embTotal += $embVal;
                                                                        @endphp
                                                                        <tr data-style-index="{{ $sIndex }}" data-order-qty="{{ $qtyPcs }}">
                                                                            <td>{{ $sIndex + 1 }}</td>
                                                                            <td>{{ $ss->style }}</td>
                                                                            <td>{{ number_format($qtyPcs) }}</td>
                                                                            <td>{{ number_format($qtyDz, 2) }}</td>
                                                                            <td><input type="number" step="0.01" class="form-control form-control-sm trim-cost-input" name="trims_cost_dz[{{ $sIndex }}]" value="{{ $trimDz }}"></td>
                                                                            <td class="text-end trim-usd-cell">{{ $trimVal > 0 ? '$' . number_format($trimVal, 2) : '$0.00' }}</td>
                                                                            <td><input type="number" step="0.01" class="form-control form-control-sm emb-cost-input" name="emb_cost_dz[{{ $sIndex }}]" value="{{ $embDz }}"></td>
                                                                            <td class="text-end emb-usd-cell">{{ $embVal > 0 ? '$' . number_format($embVal, 2) : '$0.00' }}</td>
                                                                        </tr>
                                                                    @endforeach
                                                                    <tr class="fw-bold">
                                                                        <td colspan="2" class="text-end">Total</td>
                                                                        <td>{{ number_format($totalOrderQty) }}</td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td id="total-trim-cost">{{ $accTotal > 0 ? '$' . number_format($accTotal, 2) : '$0.00' }}</td>
                                                                        <td></td>
                                                                        <td id="total-emb-cost">{{ $embTotal > 0 ? '$' . number_format($embTotal, 2) : '$0.00' }}</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                    </div>
                </form>
                @else
                    @if(request('load_snapshot'))
                        <div class="alert alert-success">
                            <i class="ti ti-check-circle me-2"></i>
                            <strong>Finalized Budget Loaded Successfully!</strong> 
                            <br>Budget data has been loaded from snapshot. You can now edit or print the budget using the buttons below.
                        </div>
                    @elseif(isset($showResults) && !$showResults)
                        <div class="alert alert-warning">
                            <i class="ti ti-filter me-2"></i>
                            <strong>Filters have been auto-populated based on your selected requisitions.</strong> 
                            <br>Click <strong>"Update Pivot"</strong> button below to view the pivot results.
                        </div>
                    @else
                        <div class="alert alert-info">Please apply filters to view pivot results.</div>
                    @endif
                @endif
                <div class="mt-3 d-flex gap-2 align-items-center">
                    <!-- Update pivot button submits the main form -->
                    <button type="submit" class="btn btn-success btn-sm" form="pivot-update-form">Update Pivot</button>
                    <!-- Finalise budget button (handled via JS) -->
                    @can('finalize', \App\Models\RequisitionPivot::class)
                        <button type="button" class="btn btn-warning btn-sm" id="finalize-btn">Finalize Budget</button>
                    @endcan
                    <!-- Print button triggers hidden print form submission -->
                    <button type="button" class="btn btn-primary btn-sm" id="print-button">Print</button>
                    <div class="ms-3 d-flex gap-2 align-items-center">
                        <select id="load-snapshot-select" class="form-select form-select-sm">
                            <option value="">-- Load Finalized Pivot --</option>
                            @foreach($recentPivots as $rp)
                                <option value="{{ $rp->id }}">{{ $rp->name ?? 'Pivot #' . $rp->id }} ({{ $rp->finalized_at }})</option>
                            @endforeach
                        </select>
                        <button type="button" class="btn btn-outline-secondary btn-sm" id="load-snapshot-btn">Load</button>
                        <!-- Budget action buttons - shown after loading snapshot -->
                        <div id="budget-action-buttons" class="d-flex gap-2" style="display:{{ request('load_snapshot') ? 'flex' : 'none' }}!important;">
                            @can('finalize', \App\Models\RequisitionPivot::class)
                                <button type="button" class="btn btn-warning btn-sm" id="budget-edit-btn">
                                    <i class="ti ti-edit me-1"></i>Budget Edit
                                </button>
                            @endcan
                            <button type="button" class="btn btn-outline-primary btn-sm" id="budget-print-btn">
                                <i class="ti ti-printer me-1"></i>Budget Print
                            </button>
                        </div>
                        <!-- Hidden field to store loaded pivot ID -->
                        <input type="hidden" id="loaded-pivot-id" value="{{ request('load_snapshot', '') }}">
                    </div>
                </div>
            
        </div>
    @endsection

@section('scripts')
    <!-- Load Select2 JS for enhanced filter selects on the pivot page -->
    {{-- Select2 JS is bundled and included by Vite (resources/js/app.js) - avoid CDN loading to prevent duplicate imports --}}
<script>
// The script is intentionally shorter than the full pivot template above —
// we only include the core modularized parts for recalculation and vendor logic.
// Parsing and event logic follows the conventions used in the original pivot module.
document.addEventListener('DOMContentLoaded', function () {
    console.info('[pivot] Knit & Woven pivot script loaded. Toggle detailed logs: window.debugPivot = true');
    // Optional debugging flag: set window.debugPivot = true in browser console to enable debug logs
    window.debugPivot = window.debugPivot || false;
    
    // Function to ensure selected requisitions are maintained in form submissions
    function ensureSelectedRequisitionsInForm() {
        const selectedIds = document.getElementById('selected_ids');
        const selectedTypes = document.getElementById('selected_types');
        
        if (selectedIds && selectedTypes) {
            // Add hidden inputs to filter form if they don't exist
            const filterForm = document.getElementById('filterForm');
            if (filterForm) {
                let existingIdsInput = filterForm.querySelector('input[name="selected_ids"]');
                let existingTypesInput = filterForm.querySelector('input[name="selected_types"]');
                
                if (!existingIdsInput) {
                    existingIdsInput = document.createElement('input');
                    existingIdsInput.type = 'hidden';
                    existingIdsInput.name = 'selected_ids';
                    filterForm.appendChild(existingIdsInput);
                }
                if (!existingTypesInput) {
                    existingTypesInput = document.createElement('input');
                    existingTypesInput.type = 'hidden';
                    existingTypesInput.name = 'selected_types';
                    filterForm.appendChild(existingTypesInput);
                }
                
                existingIdsInput.value = selectedIds.value;
                existingTypesInput.value = selectedTypes.value;
            }
            
            // Add to any other forms that might exist (pivot operations)
            document.querySelectorAll('form[action*="pivot"]').forEach(function(form) {
                if (form.id === 'filterForm') return; // Skip filter form, already handled
                
                let idsInput = form.querySelector('input[name="selected_ids"]');
                let typesInput = form.querySelector('input[name="selected_types"]');
                
                if (!idsInput) {
                    idsInput = document.createElement('input');
                    idsInput.type = 'hidden';
                    idsInput.name = 'selected_ids';
                    form.appendChild(idsInput);
                }
                if (!typesInput) {
                    typesInput = document.createElement('input');
                    typesInput.type = 'hidden';
                    typesInput.name = 'selected_types';
                    form.appendChild(typesInput);
                }
                
                idsInput.value = selectedIds.value;
                typesInput.value = selectedTypes.value;
            });
        }
    }
    
    // Call function on page load and before any form submission
    ensureSelectedRequisitionsInForm();
    
    // Hook into form submissions to ensure selected requisitions are maintained
    document.addEventListener('submit', function(e) {
        if (e.target.tagName === 'FORM') {
            ensureSelectedRequisitionsInForm();
        }
    });
    
    function parseNumber(value) {
        if (typeof value === 'string') {
            value = value.replace(/[^0-9.\-]/g, '');
        }
        const num = parseFloat(value);
        return isNaN(num) ? 0 : num;
    }

    function updateYarnRow(row) {
        if (window.debugPivot) console.debug('[pivot] updateYarnRow', row && row.getAttribute ? row.getAttribute('data-row-index') : null);
        if (!row) return;
        const stockInput = row.querySelector('.yarn-stock-input');
        const needInput  = row.querySelector('.yarn-need-input');
        const priceInput = row.querySelector('.yarn-price-input');
        const valueCell = row.querySelector('.yarn-value-cell');
        const stock = parseNumber(stockInput && stockInput.value ? stockInput.value : 0) || 0;
        const need  = parseNumber(needInput && needInput.value ? needInput.value : 0) || 0;
        let price = parseNumber(priceInput && priceInput.value ? priceInput.value : 0);
        // Fallback: if base price is not provided, use minimum supplier/vendor price (informational)
        if ((!price || price === 0) && row) {
            const supplierPrices = Array.from(row.querySelectorAll('.yarn-supplier-price-input, .yarn-vendor-price-input'))
                .map(i => parseNumber(i && i.value ? i.value : 0)).filter(v => v > 0);
            if (supplierPrices.length > 0) {
                const minSupplierPrice = Math.min.apply(null, supplierPrices);
                if (minSupplierPrice > 0) {
                    price = minSupplierPrice;
                    if (window.debugPivot) console.debug('[pivot] updateYarnRow: using fallback supplier price', price, 'for row', row.getAttribute('data-row-index'));
                }
            }
        }
        let val = 0;
        if (!isNaN(price) && price > 0) {
            val = (stock + need) * price;
        }
        if (valueCell) {
            valueCell.textContent = val > 0 ? val.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) : '0.00';
            valueCell.dataset.value = val;
        }
    }

    function updateYarnTotals() {
        let totalReq = 0; let totalStock = 0; let totalNeed = 0; let totalCost = 0;
        document.querySelectorAll('tr.yarn-row').forEach(function (row) {
            const reqCell = row.querySelector('.yarn-req-cell');
            const reqVal = parseNumber(reqCell ? reqCell.textContent : '0');
            const stockVal = parseNumber(row.querySelector('.yarn-stock-input')?.value || 0);
            const needVal  = parseNumber(row.querySelector('.yarn-need-input')?.value || 0);
            const valCell = row.querySelector('.yarn-value-cell');
            const costVal = parseNumber(valCell ? valCell.dataset.value : 0);
            totalReq += reqVal; totalStock += stockVal; totalNeed += needVal; totalCost += costVal;
        });
        const reqEl   = document.getElementById('yarn-total-req');
        const stockEl = document.getElementById('yarn-total-stock');
        const needEl  = document.getElementById('yarn-total-need');
        const costEl  = document.getElementById('yarn-total-cost');
        if (reqEl) reqEl.textContent   = totalReq.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        if (stockEl) stockEl.textContent = totalStock.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        if (needEl) needEl.textContent  = totalNeed.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        if (costEl) costEl.textContent  = totalCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        window.currentYarnCost = totalCost;
    }

    // Woven versions
    function updateWovenRow(row) {
        if (window.debugPivot) console.debug('[pivot] updateWovenRow', row && row.getAttribute ? row.getAttribute('data-row-index') : null);
        if (!row) return;
        const stockInput = row.querySelector('.woven-stock-input');
        const needInput  = row.querySelector('.woven-need-input');
        const priceInput = row.querySelector('.woven-price-input');
        const valueCell  = row.querySelector('.woven-value-cell');
        const stock = parseNumber(stockInput && stockInput.value ? stockInput.value : 0) || 0;
        const need  = parseNumber(needInput && needInput.value ? needInput.value : 0) || 0;
        let price = parseNumber(priceInput && priceInput.value ? priceInput.value : 0);
        // Fallback: if base price is not provided, use minimum supplier/vendor price (informational)
        if ((!price || price === 0) && row) {
            const supplierPrices = Array.from(row.querySelectorAll('.woven-supplier-price-input, .woven-vendor-price-input'))
                .map(i => parseNumber(i && i.value ? i.value : 0)).filter(v => v > 0);
            if (supplierPrices.length > 0) {
                const minSupplierPrice = Math.min.apply(null, supplierPrices);
                if (minSupplierPrice > 0) {
                    price = minSupplierPrice;
                    if (window.debugPivot) console.debug('[pivot] updateWovenRow: using fallback supplier price', price, 'for row', row.getAttribute('data-row-index'));
                }
            }
        }
        let val = 0;
        if (!isNaN(price) && price > 0) {
            val = (stock + need) * price;
        }
        if (valueCell) {
            valueCell.textContent = val > 0 ? val.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) : '0.00';
            valueCell.dataset.value = val;
        }
    }
    function updateWovenTotals() {
        let totalReq = 0; let totalStock = 0; let totalNeed = 0; let totalCost = 0;
        document.querySelectorAll('tr.woven-row').forEach(function (row) {
            const reqCell = row.querySelector('.woven-req-cell');
            const reqVal = parseNumber(reqCell ? reqCell.textContent : '0');
            const stockVal = parseNumber(row.querySelector('.woven-stock-input')?.value || 0);
            const needVal  = parseNumber(row.querySelector('.woven-need-input')?.value || 0);
            const valCell  = row.querySelector('.woven-value-cell');
            const costVal  = parseNumber(valCell ? valCell.dataset.value : 0);
            totalReq += reqVal; totalStock += stockVal; totalNeed += needVal; totalCost += costVal;
        });
        const reqEl   = document.getElementById('woven-total-req');
        const stockEl = document.getElementById('woven-total-stock');
        const needEl  = document.getElementById('woven-total-need');
        const costEl  = document.getElementById('woven-total-cost');
        if (reqEl) reqEl.textContent   = totalReq.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        if (stockEl) stockEl.textContent = totalStock.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        if (needEl) needEl.textContent  = totalNeed.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        if (costEl) costEl.textContent  = totalCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        window.currentWovenCost = totalCost;
    }

    function attachEvents() {
        document.querySelectorAll('.yarn-stock-input, .yarn-need-input, .yarn-price-input').forEach(function (el) {
            // Avoid attaching the same listener multiple times when DOM is updated
            if (el.dataset.listener === 'true') return;
            el.dataset.listener = 'true';
            el.addEventListener('input', function () {
                const row = el.closest('tr');
                updateYarnRow(row); updateYarnTotals(); updateCostBreakdown();
            });
        });
        document.querySelectorAll('.woven-stock-input, .woven-need-input, .woven-price-input').forEach(function (el) {
            if (el.dataset.listener === 'true') return;
            el.dataset.listener = 'true';
            el.addEventListener('input', function () {
                const row = el.closest('tr');
                updateWovenRow(row); updateWovenTotals(); updateCostBreakdown();
            });
        });

        // Compute values for each row immediately after listeners are attached
        document.querySelectorAll('tr.yarn-row').forEach(function (row) {
            updateYarnRow(row);
        });
        document.querySelectorAll('tr.woven-row').forEach(function (row) {
            updateWovenRow(row);
        });

        // Attach listeners to knit/dye inputs if present
        document.querySelectorAll('.knit-cost-input, .dye-cost-input, #dollar-rate').forEach(function (el) {
            if (el.dataset.listener === 'true') return; el.dataset.listener = 'true';
            el.addEventListener('input', function () { updateKnitDyeCosts(); updateAccessoriesCosts(); });
            el.addEventListener('change', function () { updateKnitDyeCosts(); updateAccessoriesCosts(); });
            el.addEventListener('keyup', function () { updateKnitDyeCosts(); updateAccessoriesCosts(); });
        });
        // Attach listeners to accessories inputs if present
        document.querySelectorAll('.trim-cost-input, .emb-cost-input').forEach(function (el) {
            if (el.dataset.listener === 'true') return; el.dataset.listener = 'true';
            el.addEventListener('input', function () { updateAccessoriesCosts(); });
            el.addEventListener('change', function () { updateAccessoriesCosts(); });
            el.addEventListener('keyup', function () { updateAccessoriesCosts(); });
        });
        // When override cost inputs change, toggle the manual flag and recalc cost breakdown
        document.querySelectorAll('.cost-override-input').forEach(function (el) {
            if (el.dataset.listener === 'true') return; el.dataset.listener = 'true';
            el.addEventListener('input', function () {
                if (this.value.trim() === '') this.dataset.manual = 'false'; else this.dataset.manual = 'true';
                updateCostBreakdown();
            });
            el.addEventListener('change', function () {
                if (this.value.trim() === '') this.dataset.manual = 'false'; else this.dataset.manual = 'true';
                updateCostBreakdown();
            });
        });
        // When supplier/vendor price inputs change, update row totals and cost breakdown
        document.querySelectorAll('.yarn-supplier-price-input, .yarn-vendor-price-input').forEach(function (el) {
            if (el.dataset.listener === 'true') return; el.dataset.listener = 'true';
            el.addEventListener('input', function () { const row = el.closest('tr'); updateYarnRow(row); updateYarnTotals(); updateCostBreakdown(); });
            el.addEventListener('change', function () { const row = el.closest('tr'); updateYarnRow(row); updateYarnTotals(); updateCostBreakdown(); });
            el.addEventListener('keyup', function () { const row = el.closest('tr'); updateYarnRow(row); updateYarnTotals(); updateCostBreakdown(); });
        });
        document.querySelectorAll('.woven-supplier-price-input, .woven-vendor-price-input').forEach(function (el) {
            if (el.dataset.listener === 'true') return; el.dataset.listener = 'true';
            el.addEventListener('input', function () { const row = el.closest('tr'); updateWovenRow(row); updateWovenTotals(); updateCostBreakdown(); });
            el.addEventListener('change', function () { const row = el.closest('tr'); updateWovenRow(row); updateWovenTotals(); updateCostBreakdown(); });
            el.addEventListener('keyup', function () { const row = el.closest('tr'); updateWovenRow(row); updateWovenTotals(); updateCostBreakdown(); });
        });
        // When header supplier selects change, update the corresponding hidden supplier_id inputs in rows
        document.querySelectorAll('select[name^="yarn_supplier_headers"], select[name^="woven_supplier_headers"]').forEach(function (sel) {
            if (sel.dataset.listener === 'true') return;
            sel.dataset.listener = 'true';
            sel.addEventListener('change', function (e) {
                const val = this.value || '';
                this.dataset.supplierId = val;
                const tableIdInner = (this.name && this.name.indexOf('yarn_supplier_headers') !== -1) ? 'yarn-table' : 'woven-table';
                const prefixInner  = (tableIdInner === 'yarn-table') ? 'yarn_supplier_prices' : 'woven_supplier_prices';
                // Find the column index of this header
                const headerSelects = Array.from(this.closest('thead')?.querySelectorAll('select') || []);
                const headerIndex = headerSelects.indexOf(this);
                const tableInner = document.getElementById(tableIdInner);
                if (tableInner && headerIndex >= 0) {
                    tableInner.querySelectorAll('tbody tr').forEach(function(row) {
                        const rowIndexAttr = row.getAttribute('data-row-index') || 0;
                        const idInput = row.querySelector(`[name^="${prefixInner}"][name*="[${rowIndexAttr}]"][name*="[${headerIndex}]"][name$="[supplier_id]"]`);
                        if (idInput) idInput.value = val;
                    });
                }
            });
        });
        // Event delegation: ensures input events on dynamically inserted cells are captured
        function delegateTable(tableId, handlers) {
            const table = document.getElementById(tableId);
            if (!table) return;
            if (table.dataset.delegated === 'true') return;
            table.dataset.delegated = 'true';
            table.addEventListener('input', function (e) {
                const tgt = e.target;
                if (!tgt) return;
                if (window.debugPivot) console.debug('[pivot] delegateTable', tableId, 'event on', tgt.className, tgt.name || tgt.id || tgt.getAttribute('name'));
                // Yarn table inputs
                if (tableId === 'yarn-table') {
                    if (tgt.matches('.yarn-stock-input, .yarn-need-input, .yarn-price-input, .yarn-supplier-price-input, .yarn-vendor-price-input')) {
                        const row = tgt.closest('tr');
                        updateYarnRow(row); updateYarnTotals(); updateCostBreakdown();
                    }
                }
                // Woven table inputs
                if (tableId === 'woven-table') {
                    if (tgt.matches('.woven-stock-input, .woven-need-input, .woven-price-input, .woven-supplier-price-input, .woven-vendor-price-input')) {
                        const row = tgt.closest('tr');
                        updateWovenRow(row); updateWovenTotals(); updateCostBreakdown();
                    }
                }
            });
            table.addEventListener('change', function (e) {
                // Share handler with input: reuse same logic
                const tgt = e.target; if (!tgt) return;
                if (window.debugPivot) console.debug('[pivot] delegateTable(change)', tableId, 'event on', tgt.className, tgt.name || tgt.id || tgt.getAttribute('name'));
                if (tableId === 'yarn-table') {
                    if (tgt.matches('.yarn-stock-input, .yarn-need-input, .yarn-price-input, .yarn-supplier-price-input, .yarn-vendor-price-input')) {
                        const row = tgt.closest('tr'); updateYarnRow(row); updateYarnTotals(); updateCostBreakdown();
                    }
                }
                if (tableId === 'woven-table') {
                    if (tgt.matches('.woven-stock-input, .woven-need-input, .woven-price-input, .woven-supplier-price-input, .woven-vendor-price-input')) {
                        const row = tgt.closest('tr'); updateWovenRow(row); updateWovenTotals(); updateCostBreakdown();
                    }
                }
            });
            table.addEventListener('keyup', function (e) {
                const tgt = e.target; if (!tgt) return; if (window.debugPivot) console.debug('[pivot] delegateTable(keyup)', tableId, 'event on', tgt.className);
                if (tableId === 'yarn-table' && tgt.matches('.yarn-stock-input, .yarn-need-input, .yarn-price-input, .yarn-supplier-price-input, .yarn-vendor-price-input')) { const row = tgt.closest('tr'); updateYarnRow(row); updateYarnTotals(); updateCostBreakdown(); }
                if (tableId === 'woven-table' && tgt.matches('.woven-stock-input, .woven-need-input, .woven-price-input, .woven-supplier-price-input, .woven-vendor-price-input')) { const row = tgt.closest('tr'); updateWovenRow(row); updateWovenTotals(); updateCostBreakdown(); }
            });
        }
        delegateTable('yarn-table'); delegateTable('woven-table');
    }

    // Vendor column add/remove using a stable price column marker (.price-col)
    (function() {
        const suppliersData = @json($suppliers->map(fn($m) => ['id' => $m->id, 'name' => $m->name]));
        let supplierCount = {{ $maxVendorCount }};
        function createSupplierSelect(tableId, index) {
            const select = document.createElement('select');
            select.className = 'form-select form-select-sm';
            const prefix = (tableId === 'yarn-table') ? 'yarn_supplier_headers' : 'woven_supplier_headers';
            select.name = `${prefix}[${index}][supplier_id]`;
            const def = document.createElement('option'); def.value = ''; def.textContent = '-- Select Supplier --'; select.appendChild(def);
            suppliersData.forEach(function(m) { const opt = document.createElement('option'); opt.value = m.id; opt.textContent = m.name; select.appendChild(opt); });
            return select;
        }
        function findInsertIndexBeforePrice(headerRow) {
            // look for explicit price-col marker
            const priceHeader = headerRow.querySelector('.price-col');
            if (priceHeader) return Array.prototype.indexOf.call(headerRow.children, priceHeader);
            // fallback: search for headers containing 'Price' text (Yarn/Fabric)
            for (let i = 0; i < headerRow.children.length; i++) {
                const th = headerRow.children[i];
                if (th && th.textContent && th.textContent.toLowerCase().indexOf('price') !== -1) {
                    return i;
                }
            }
            // if none found, default to third-from-last as before
            return Math.max(0, headerRow.children.length - 3);
        }
        function addSupplierColumn(tableId) {
            const table = document.getElementById(tableId); if (!table) return;
            const headerRow = table.querySelector('thead tr'); if (!headerRow) return;
            const insertIndex = findInsertIndexBeforePrice(headerRow);
            const th = document.createElement('th');
            const selectEl = createSupplierSelect(tableId, supplierCount);
            selectEl.dataset.supplierId = selectEl.value || '';
            if (!selectEl.dataset.bound) {
                selectEl.dataset.bound = 'true';
                selectEl.addEventListener('change', function(e) {
                    const val = this.value || '';
                    this.dataset.supplierId = val;
                    const tableIdInner = (this.name && this.name.indexOf('yarn_supplier_headers') !== -1) ? 'yarn-table' : 'woven-table';
                    const prefixInner  = (tableIdInner === 'yarn-table') ? 'yarn_supplier_prices' : 'woven_supplier_prices';
                    const headerIndex = supplierCount;
                    const tableInner = document.getElementById(tableIdInner);
                    if (tableInner) {
                        tableInner.querySelectorAll('tbody tr').forEach(function(row) {
                            const rowIndexAttr = row.getAttribute('data-row-index') || 0;
                            const idInput = row.querySelector(`[name^="${prefixInner}"][name*="[${rowIndexAttr}]"][name*="[${headerIndex}]"][name$="[supplier_id]"]`);
                            if (idInput) idInput.value = val;
                        });
                    }
                });
            }
            th.appendChild(selectEl);
            headerRow.insertBefore(th, headerRow.children[insertIndex]);
            table.querySelectorAll('tbody tr').forEach(function(row) {
                const isTotalRow = row.classList.contains('fw-bold');
                const rowIndexAttr = row.getAttribute('data-row-index') || 0;
                // Find a robust insertion point in the row: prefer the price input cell,
                // then the value cell, then the total cost cell, then a third-from-last fallback.
                let priceCell = null; let valueCell = null; let costCell = null;
                if (tableId === 'yarn-table') {
                    priceCell = row.querySelector('.yarn-price-input')?.closest('td');
                    valueCell = row.querySelector('.yarn-value-cell')?.closest('td');
                    costCell  = row.querySelector('#yarn-total-cost')?.closest('td');
                } else {
                    priceCell = row.querySelector('.woven-price-input')?.closest('td');
                    valueCell = row.querySelector('.woven-value-cell')?.closest('td');
                    costCell  = row.querySelector('#woven-total-cost')?.closest('td');
                }
                const td = document.createElement('td');
                // If we didn't find a price cell (totals row or variant markup), insert before third-from-last cell
                const insertBeforeEl = priceCell || valueCell || costCell || row.children[Math.max(0, row.children.length - 3)];
                    if (!isTotalRow) {
                    const input = document.createElement('input'); input.type = 'number'; input.step = '0.01'; input.className = 'form-control form-control-sm ' + (tableId === 'yarn-table' ? 'yarn-supplier-price-input' : 'woven-supplier-price-input');
                    input.name = `${tableId === 'yarn-table' ? 'yarn_supplier_prices' : 'woven_supplier_prices'}[${rowIndexAttr}][${supplierCount}][price]`;
                    // Attach listener so supplier price changes also trigger recalculation of the row
                    input.addEventListener('input', function(e) {
                        if (tableId === 'yarn-table') updateYarnRow(row);
                        else updateWovenRow(row);
                        updateYarnTotals(); updateWovenTotals(); updateCostBreakdown();
                    });
                    // Do NOT attach a recalculation listener to supplier price inputs — supplier columns are informational only and don't change computed values.
                    td.appendChild(input);
                    const hidden = document.createElement('input'); hidden.type = 'hidden'; hidden.name = `${tableId === 'yarn-table' ? 'yarn_supplier_prices' : 'woven_supplier_prices'}[${rowIndexAttr}][${supplierCount}][supplier_id]`;
                    // If header select has a supplier selected, set the hidden input value accordingly
                    try { const headerSel = headerRow.querySelectorAll('select[name^="yarn_supplier_headers"], select[name^="woven_supplier_headers"]')[supplierCount]; if (headerSel && (headerSel.dataset.supplierId || headerSel.value)) hidden.value = headerSel.dataset.supplierId || headerSel.value; } catch(e) {}
                    td.appendChild(hidden);
                }
                if (insertBeforeEl) row.insertBefore(td, insertBeforeEl); else row.appendChild(td);
            });
        }
        function removeSupplierColumn(tableId) {
            if (supplierCount <= 0) return;
            const table = document.getElementById(tableId); if (!table) return;
            const headerRow = table.querySelector('thead tr'); if (!headerRow) return;
            const priceIndex = findInsertIndexBeforePrice(headerRow);
            // Remove the header immediately before the price column (if exists)
            if (headerRow.children[priceIndex - 1]) headerRow.removeChild(headerRow.children[priceIndex - 1]);
            table.querySelectorAll('tbody tr').forEach(function(row) {
                // Find the corresponding price/value/cost cell in the row; fallback to third-from-last
                let priceCell = null; let valueCell = null; let costCell = null;
                if (tableId === 'yarn-table') {
                    priceCell = row.querySelector('.yarn-price-input')?.closest('td');
                    valueCell = row.querySelector('.yarn-value-cell')?.closest('td');
                    costCell  = row.querySelector('#yarn-total-cost')?.closest('td');
                } else {
                    priceCell = row.querySelector('.woven-price-input')?.closest('td');
                    valueCell = row.querySelector('.woven-value-cell')?.closest('td');
                    costCell  = row.querySelector('#woven-total-cost')?.closest('td');
                }
                // Determine which adjacent cell to delete: choose the cell immediately before
                // the price/value/cost cell if found; otherwise use a third-from-last fallback.
                let removeCell = null;
                if (priceCell) removeCell = priceCell.previousElementSibling;
                else if (valueCell) removeCell = valueCell.previousElementSibling;
                else if (costCell) removeCell = costCell.previousElementSibling;
                else removeCell = row.children[Math.max(0, row.children.length - 4)];
                if (removeCell) row.removeChild(removeCell);
            });
        }
        const addBtn = document.getElementById('add-supplier-btn'); const removeBtn = document.getElementById('remove-supplier-btn');
        const addVendorBtn = document.getElementById('add-vendor-btn'); const removeVendorBtn = document.getElementById('remove-vendor-btn');
        function addCols() { addSupplierColumn('yarn-table'); addSupplierColumn('woven-table'); supplierCount++; updateYarnTotals(); updateWovenTotals(); updateCostBreakdown(); }
        function removeCols() { if (supplierCount <= 0) return; removeSupplierColumn('yarn-table'); removeSupplierColumn('woven-table'); supplierCount--; updateYarnTotals(); updateWovenTotals(); updateCostBreakdown(); }
            if (addBtn) addBtn.addEventListener('click', function(e){ e.preventDefault(); addCols(); attachEvents(); });
            if (removeBtn) removeBtn.addEventListener('click', function(e){ e.preventDefault(); removeCols(); attachEvents(); });
            if (addVendorBtn) addVendorBtn.addEventListener('click', function(e){ e.preventDefault(); addCols(); attachEvents(); });
            if (removeVendorBtn) removeVendorBtn.addEventListener('click', function(e){ e.preventDefault(); removeCols(); attachEvents(); });
    })();

    function updateKnitDyeCosts() {
        let totalKnit = 0;
        let totalDye  = 0;
        const dollarRateInput = document.getElementById('dollar-rate');
        const dollarRate = parseFloat(dollarRateInput && dollarRateInput.value ? dollarRateInput.value : 0);
        document.querySelectorAll('#knit-dye-table tr[data-qty]').forEach(function (row) {
            const qty = parseNumber(row.dataset.qty);
            const knitInput = row.querySelector('.knit-cost-input');
            const dyeInput  = row.querySelector('.dye-cost-input');
            const knitCell  = row.querySelector('.knit-usd-cell');
            const dyeCell   = row.querySelector('.dye-usd-cell');
            const knitBdt = parseNumber(knitInput && knitInput.value ? knitInput.value : 0);
            const dyeBdt  = parseNumber(dyeInput && dyeInput.value ? dyeInput.value : 0);
            let knitUsd = 0;
            let dyeUsd  = 0;
            if (dollarRate > 0) {
                knitUsd = (qty * knitBdt) / dollarRate;
                dyeUsd  = (qty * dyeBdt) / dollarRate;
            }
            if (knitCell) {
                knitCell.textContent = knitUsd > 0 ? '$' + knitUsd.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) : '$0.00';
            }
            if (dyeCell) {
                dyeCell.textContent = dyeUsd > 0 ? '$' + dyeUsd.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) : '$0.00';
            }
            totalKnit += knitUsd;
            totalDye  += dyeUsd;
        });
        const totKnitEl = document.getElementById('total-knit-usd');
        const totDyeEl  = document.getElementById('total-dye-usd');
        if (totKnitEl) totKnitEl.textContent = totalKnit > 0 ? '$' + totalKnit.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) : '$0.00';
        if (totDyeEl)  totDyeEl.textContent  = totalDye > 0  ? '$' + totalDye.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })  : '$0.00';
        window.currentKnitCost = totalKnit;
        window.currentDyeCost  = totalDye;
        if (typeof updateCostBreakdown === 'function') updateCostBreakdown();
    }

    function updateAccessoriesCosts() {
        let totalTrim = 0;
        let totalEmb  = 0;
        const accessoriesCurrency = (document.getElementById('accessories-currency') && document.getElementById('accessories-currency').value) ? document.getElementById('accessories-currency').value : 'USD';
        const dollarRateInput = document.getElementById('dollar-rate');
        const dollarRate = parseFloat(dollarRateInput && dollarRateInput.value ? dollarRateInput.value : 0);
        document.querySelectorAll('#accessories-table tr[data-order-qty]').forEach(function (row) {
            const orderQty = parseNumber(row.dataset.orderQty || 0);
            const qtyDz = orderQty / 12.0;
            const trimInput = row.querySelector('.trim-cost-input');
            const embInput  = row.querySelector('.emb-cost-input');
            const trimCell  = row.querySelector('.trim-usd-cell');
            const embCell   = row.querySelector('.emb-usd-cell');
            const trimDz = parseNumber(trimInput && trimInput.value ? trimInput.value : 0);
            const embDz  = parseNumber(embInput && embInput.value ? embInput.value : 0);
            // Convert to USD if the inputs are in BDT, otherwise treat inputs as USD per Dz
            let trimVal = 0;
            let embVal = 0;
            if (accessoriesCurrency === 'BDT') {
                // Guard dollar rate
                if (dollarRate > 0) {
                    trimVal = (qtyDz * trimDz) / dollarRate;
                    embVal  = (qtyDz * embDz) / dollarRate;
                } else {
                    // If no valid dollar rate, treat values as zero until a proper conversion rate is supplied
                    trimVal = 0; embVal = 0;
                }
            } else {
                trimVal = qtyDz * trimDz;
                embVal  = qtyDz * embDz;
            }
            if (trimCell) trimCell.textContent = trimVal > 0 ? '$' + trimVal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) : '$0.00';
            if (embCell)  embCell.textContent  = embVal  > 0 ? '$' + embVal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })  : '$0.00';
            totalTrim += trimVal;
            totalEmb  += embVal;
        });
        const totTrimEl = document.getElementById('total-trim-cost');
        const totEmbEl  = document.getElementById('total-emb-cost');
        if (totTrimEl) totTrimEl.textContent = totalTrim > 0 ? '$' + totalTrim.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) : '$0.00';
        if (totEmbEl)  totEmbEl.textContent  = totalEmb  > 0 ? '$' + totalEmb.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) : '$0.00';
        window.currentAccCost = totalTrim;
        window.currentEmbCost = totalEmb;
        if (typeof updateCostBreakdown === 'function') updateCostBreakdown();
    }

    function updateCostBreakdown() {
        // Determine base costs from live calculations
        const yarnCost  = window.currentYarnCost || 0;
        const wovenCost = window.currentWovenCost || 0;
        const computedKnit = window.currentKnitCost || 0;
        const computedDye  = window.currentDyeCost || 0;
        const computedAcc  = window.currentAccCost || 0;
        const computedEmb  = window.currentEmbCost || 0;
        // Read override values from cost breakdown inputs where dataset.manual === 'true'
        const knitInputEl = document.getElementById('cost-knit-input');
        const dyeInputEl  = document.getElementById('cost-dye-input');
        const accInputEl  = document.getElementById('cost-acc-input');
        const embInputEl  = document.getElementById('cost-emb-input');
        const overrideKnitVal = (knitInputEl && knitInputEl.dataset.manual === 'true' && knitInputEl.value.trim() !== '') ? parseNumber(knitInputEl.value) : null;
        const overrideDyeVal  = (dyeInputEl  && dyeInputEl.dataset.manual === 'true'  && dyeInputEl.value.trim()  !== '') ? parseNumber(dyeInputEl.value)  : null;
        const overrideAccVal  = (accInputEl  && accInputEl.dataset.manual === 'true'  && accInputEl.value.trim()  !== '') ? parseNumber(accInputEl.value)  : null;
        const overrideEmbVal  = (embInputEl  && embInputEl.dataset.manual === 'true'  && embInputEl.value.trim()  !== '') ? parseNumber(embInputEl.value)  : null;
        const knitCost  = overrideKnitVal !== null ? overrideKnitVal : computedKnit;
        const dyeCost   = overrideDyeVal  !== null ? overrideDyeVal  : computedDye;
        const accCost   = overrideAccVal  !== null ? overrideAccVal  : computedAcc;
        const embCost   = overrideEmbVal  !== null ? overrideEmbVal  : computedEmb;
        // Compute totals
        const totalFabricCost = yarnCost + wovenCost + knitCost + dyeCost;
        const totalFob = parseNumber(document.querySelector('.table-responsive[data-total-fob]')?.dataset.totalFob || 0);
        const balanceAmount = totalFob - totalFabricCost;
        const subTotalCost = accCost + embCost;
        const others = balanceAmount - subTotalCost;
        // Compute percentages against FOB; avoid division by zero
        const denom = totalFob > 0 ? totalFob : 1;
        const pYarn  = (yarnCost  / denom) * 100;
        const pWoven = (wovenCost / denom) * 100;
        const pKnit  = (knitCost  / denom) * 100;
        const pDye   = (dyeCost   / denom) * 100;
        const pAcc   = (accCost   / denom) * 100;
        const pEmb   = (embCost   / denom) * 100;
        const pFabricTotal = (totalFabricCost / denom) * 100;
        const pSubTotal    = (subTotalCost / denom) * 100;
        const pOthers      = (others / denom) * 100;
        function setCellText(id, value, decimals = 2) {
            const el = document.getElementById(id);
            if (!el) return;
            let text = value.toLocaleString('en-US', { minimumFractionDigits: decimals, maximumFractionDigits: decimals });
            if (id.startsWith('cost-')) text = '$' + text;
            else if (id.startsWith('perc-')) text = text + '%';
            el.textContent = text;
        }
        setCellText('cost-yarn', yarnCost);
        setCellText('perc-yarn', pYarn);
        setCellText('cost-woven', wovenCost);
        setCellText('perc-woven', pWoven);
        setCellText('perc-knit', pKnit);
        setCellText('perc-dye', pDye);
        setCellText('cost-fabric-total', totalFabricCost);
        setCellText('perc-fabric-total', pFabricTotal);
        setCellText('perc-acc', pAcc);
        setCellText('perc-emb', pEmb);
        setCellText('cost-sub-total', subTotalCost);
        setCellText('perc-sub-total', pSubTotal);
        setCellText('cost-others', others);
        setCellText('perc-others', pOthers);
        // Also update the small card displays for knitting/dye/accessories shown on the left
        const kDisp = document.getElementById('knit-cost-display'); if (kDisp) kDisp.textContent = knitCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        const dDisp = document.getElementById('dye-cost-display'); if (dDisp) dDisp.textContent = dyeCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        const aDisp = document.getElementById('acc-cost-display'); if (aDisp) aDisp.textContent = accCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        const eDisp = document.getElementById('emb-cost-display'); if (eDisp) eDisp.textContent = embCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        // Populate cost inputs with computed values when not manually overridden
        const numberFormatOptions = { minimumFractionDigits: 2, maximumFractionDigits: 2, useGrouping: false };
        if (knitInputEl && knitInputEl.dataset.manual !== 'true') knitInputEl.value = knitCost.toLocaleString('en-US', numberFormatOptions);
        if (dyeInputEl && dyeInputEl.dataset.manual !== 'true')  dyeInputEl.value  = dyeCost.toLocaleString('en-US', numberFormatOptions);
        if (accInputEl && accInputEl.dataset.manual !== 'true')  accInputEl.value  = accCost.toLocaleString('en-US', numberFormatOptions);
        if (embInputEl && embInputEl.dataset.manual !== 'true')  embInputEl.value  = embCost.toLocaleString('en-US', numberFormatOptions);
    }
    updateYarnTotals(); updateWovenTotals(); updateKnitDyeCosts(); updateAccessoriesCosts(); updateCostBreakdown();
    // Ensure attachEvents is called; if tables are rendered later, retry a few times
    let _attachAttempts = 0;
    function ensureAttachEvents() {
        _attachAttempts++;
        attachEvents();
        // If yarn/woven totals elements exist, we assume attach succeeded; otherwise retry a few times
        if (!document.getElementById('yarn-total-cost') && _attachAttempts < 5) {
            setTimeout(ensureAttachEvents, 200 * _attachAttempts);
        }
    }
    ensureAttachEvents();

    // Accessories currency selector: control how accessories inputs are interpreted
    const accessoriesCurrencySelect = document.getElementById('accessories-currency');
    if (accessoriesCurrencySelect) {
        const label = document.getElementById('accessories-input-currency-label');
        const labelSmall = document.getElementById('accessories-input-currency-label-small');
        // Update header label initially
        if (label) label.textContent = '(Inputs: ' + accessoriesCurrencySelect.value + ')';
        if (labelSmall) labelSmall.textContent = '(Inputs: ' + accessoriesCurrencySelect.value + ')';
        // Also update optional accessories table headers if present
        const trimHeaderInit = document.getElementById('trims-cost-dz-header');
        const embHeaderInit  = document.getElementById('emb-cost-dz-header');
        if (trimHeaderInit) trimHeaderInit.textContent = 'TrimsCost/Dz (' + accessoriesCurrencySelect.value + ')';
        if (embHeaderInit)  embHeaderInit.textContent  = 'Embellishment Cost/Dz (' + accessoriesCurrencySelect.value + ')';
        accessoriesCurrencySelect.addEventListener('change', function () {
            // Update any detailed header cells if present
            const trimHeader = document.getElementById('trims-cost-dz-header');
            const embHeader  = document.getElementById('emb-cost-dz-header');
            if (trimHeader) trimHeader.textContent = 'TrimsCost/Dz (' + accessoriesCurrencySelect.value + ')';
            if (embHeader) embHeader.textContent = 'Embellishment Cost/Dz (' + accessoriesCurrencySelect.value + ')';
            if (label) label.textContent = '(Inputs: ' + accessoriesCurrencySelect.value + ')';
            if (labelSmall) labelSmall.textContent = '(Inputs: ' + accessoriesCurrencySelect.value + ')';
            // Recompute accessories costs with the new currency
            updateAccessoriesCosts();
        });
    }

    // Initialize Select2 on filter selects (if available) and auto-submit on change.
    (function () {
        function initSelect2Pivot() {
            if (window.debugPivot) console.log('[pivot] Initializing select2 for pivot filters. jQuery:', typeof jQuery !== 'undefined', 'select2:', !!(jQuery && jQuery.fn && jQuery.fn.select2));
            if (typeof jQuery === 'undefined' || typeof jQuery.fn.select2 === 'undefined') {
                if (window.debugPivot) console.warn('[pivot] select2 not installed on this page');
                return;
            }
            // Mirror the index behavior: initialize all selects in filterForm and DO NOT auto-submit on change.
            jQuery('#filterForm select').each(function() {
                const $select = jQuery(this);
                if ($select.data('select2')) { $select.select2('destroy'); }
                const isMultiple = $select.prop('multiple');
                $select.select2({
                    theme: 'bootstrap-5',
                    width: '100%',
                    placeholder: isMultiple ? 'Select multiple...' : ($select.attr('placeholder') || 'Select...'),
                    allowClear: true,
                    minimumResultsForSearch: 0,
                    closeOnSelect: !isMultiple,
                });
                $select.trigger('change');
            });
        }

        // If select2 isn't present, dynamically load it from CDN and initialize once loaded.
        try {
            if (typeof jQuery === 'undefined') {
                if (window.debugPivot) console.warn('[pivot] jQuery is not present. init aborted.');
            } else if (typeof jQuery.fn.select2 === 'undefined') {
                // add script dynamically
                const script = document.createElement('script');
                script.src = 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.full.min.js';
                script.onload = function() { initSelect2Pivot(); };
                script.onerror = function(e) { if (window.debugPivot) console.warn('[pivot] select2 script failed to load', e); };
                document.head.appendChild(script);
            } else {
                initSelect2Pivot();
            }
        } catch (e) {
            if (window.debugPivot) console.warn('[pivot] select2 dynamic load error', e);
        }
    })();

    /**
     * Apply a finalized snapshot into current pivot table
     */
    function applySnapshot(snapshot) {
        if (!snapshot) return;
        const normalize = (s) => (typeof s === 'string' ? s.trim().toLowerCase() : '');
        let unmatchedCount = 0;
        // Apply headers
        const yarnHeaders = snapshot.supplier_headers?.yarn || [];
        const wovenHeaders = snapshot.supplier_headers?.woven || [];
            function ensureHeaderColumns(tableId, headers) {
            const table = document.getElementById(tableId);
            if (!table) return;
            const headerRow = table.querySelector('thead tr');
            let headerSelects = headerRow.querySelectorAll('select[name^="yarn_supplier_headers"], select[name^="woven_supplier_headers"]');
            let currentCount = headerSelects.length;
            const needed = headers.length;
            while (currentCount < needed) { addSupplierColumn(tableId); headerSelects = headerRow.querySelectorAll('select[name^="yarn_supplier_headers"], select[name^="woven_supplier_headers"]'); currentCount = headerSelects.length; }
            while (currentCount > needed) { removeSupplierColumn(tableId); headerSelects = headerRow.querySelectorAll('select[name^="yarn_supplier_headers"], select[name^="woven_supplier_headers"]'); currentCount = headerSelects.length; }
        }

        // Append a new row to the table using snapshot row data
        function appendRowFromSnapshot(type, r) {
            const tableId = (type === 'yarn') ? 'yarn-table' : 'woven-table';
            const table = document.getElementById(tableId); if (!table) return null;
            const tbody = table.querySelector('tbody'); if (!tbody) return null;
            const rowSelector = (type === 'yarn') ? 'tr.yarn-row' : 'tr.woven-row';
            const trs = Array.from(tbody.querySelectorAll(rowSelector));
            // Determine next index
            let maxIdx = -1; trs.forEach(function(tr) { const idx = parseInt(tr.getAttribute('data-row-index') || '0'); if (!isNaN(idx)) maxIdx = Math.max(maxIdx, idx); });
            const newIndex = maxIdx + 1;
            const headerCount = table.querySelectorAll('thead tr select').length;
            const headerRow = table.querySelector('thead tr');
            const headerSelects = headerRow ? headerRow.querySelectorAll('select[name^="yarn_supplier_headers"], select[name^="woven_supplier_headers"]') : [];
            // Build cells
            const tr = document.createElement('tr'); tr.className = (type === 'yarn') ? 'yarn-row' : 'woven-row'; tr.setAttribute('data-row-index', newIndex);
            // Column: S/L
            const tdSl = document.createElement('td'); tdSl.textContent = (newIndex + 1); tr.appendChild(tdSl);
            if (type === 'yarn') {
                const tdCount = document.createElement('td'); tdCount.textContent = r.yarn_count ?? ''; tr.appendChild(tdCount);
                const tdComp = document.createElement('td'); tdComp.textContent = r.composition ?? ''; tr.appendChild(tdComp);
                const tdFabric = document.createElement('td'); tdFabric.textContent = r.fabric_type ?? ''; tr.appendChild(tdFabric);
                const tdTotal = document.createElement('td'); tdTotal.className = 'yarn-req-cell'; tdTotal.textContent = (typeof r.total_req !== 'undefined') ? Number(r.total_req).toFixed(3) + ' kg' : ''; tr.appendChild(tdTotal);
                // stock input
                const tdStock = document.createElement('td'); const stockInput = document.createElement('input'); stockInput.type = 'number'; stockInput.step = '0.001'; stockInput.className = 'form-control form-control-sm yarn-stock-input'; stockInput.name = `yarn_stock[${newIndex}]`; stockInput.value = (typeof r.use_from_stock !== 'undefined') ? r.use_from_stock : ''; tdStock.appendChild(stockInput); tr.appendChild(tdStock);
                // need input
                const tdNeed = document.createElement('td'); const needInput = document.createElement('input'); needInput.type = 'number'; needInput.step = '0.001'; needInput.className = 'form-control form-control-sm yarn-need-input'; needInput.name = `yarn_need[${newIndex}]`; needInput.value = (typeof r.need_to_purchase !== 'undefined') ? r.need_to_purchase : ''; tdNeed.appendChild(needInput); tr.appendChild(tdNeed);
                // supplier price columns
                for (let i = 0; i < headerCount; i++) {
                    const td = document.createElement('td'); const input = document.createElement('input'); input.type = 'number'; input.step = '0.01'; input.className = 'form-control form-control-sm yarn-supplier-price-input'; input.name = `yarn_supplier_prices[${newIndex}][${i}][price]`; input.value = '';
                    const hidden = document.createElement('input'); hidden.type = 'hidden'; hidden.name = `yarn_supplier_prices[${newIndex}][${i}][supplier_id]`; hidden.value = (headerSelects[i] && (headerSelects[i].dataset.supplierId || headerSelects[i].value)) ? (headerSelects[i].dataset.supplierId || headerSelects[i].value) : ''; td.appendChild(input); td.appendChild(hidden); tr.appendChild(td);
                }
                // manual price
                const tdManual = document.createElement('td'); const manualInput = document.createElement('input'); manualInput.type = 'number'; manualInput.step = '0.0001'; manualInput.min = '0'; manualInput.className = 'form-control form-control-sm yarn-price-input'; manualInput.name = `yarn_price[${newIndex}]`; manualInput.value = (typeof r.unit_price !== 'undefined') ? r.unit_price : ''; tdManual.appendChild(manualInput); tr.appendChild(tdManual);
                // value cell
                const tdValue = document.createElement('td'); tdValue.className = 'yarn-value-cell num'; tdValue.dataset.value = (typeof r.row_value !== 'undefined') ? r.row_value : 0; tdValue.textContent = (typeof r.row_value !== 'undefined') ? Number(r.row_value).toLocaleString('en-US', {minimumFractionDigits:2, maximumFractionDigits:2}) : '0.00'; tr.appendChild(tdValue);
                // remark
                const tdRemark = document.createElement('td'); const remarkInput = document.createElement('input'); remarkInput.type = 'text'; remarkInput.className = 'form-control form-control-sm yarn-remark-input'; remarkInput.name = `yarn_remarks[${newIndex}]`; remarkInput.value = ''; tdRemark.appendChild(remarkInput); tr.appendChild(tdRemark);
            } else {
                // woven
                const tdStyle = document.createElement('td'); tdStyle.textContent = r.style ?? ''; tr.appendChild(tdStyle);
                const tdComp = document.createElement('td'); tdComp.textContent = r.composition ?? ''; tr.appendChild(tdComp);
                const tdFabric = document.createElement('td'); tdFabric.textContent = r.fabrication ?? ''; tr.appendChild(tdFabric);
                const tdTotal = document.createElement('td'); tdTotal.className = 'woven-req-cell'; tdTotal.textContent = (typeof r.total_req !== 'undefined') ? Number(r.total_req).toFixed(3) + ' yd' : ''; tr.appendChild(tdTotal);
                const tdStock = document.createElement('td'); const stockInput = document.createElement('input'); stockInput.type = 'number'; stockInput.step = '0.001'; stockInput.className = 'form-control form-control-sm woven-stock-input'; stockInput.name = `woven_stock[${newIndex}]`; stockInput.value = (typeof r.use_from_stock !== 'undefined') ? r.use_from_stock : ''; tdStock.appendChild(stockInput); tr.appendChild(tdStock);
                const tdNeed = document.createElement('td'); const needInput = document.createElement('input'); needInput.type = 'number'; needInput.step = '0.001'; needInput.className = 'form-control form-control-sm woven-need-input'; needInput.name = `woven_need[${newIndex}]`; needInput.value = (typeof r.need_to_purchase !== 'undefined') ? r.need_to_purchase : ''; tdNeed.appendChild(needInput); tr.appendChild(tdNeed);
                for (let i = 0; i < headerCount; i++) {
                    const td = document.createElement('td'); const input = document.createElement('input'); input.type = 'number'; input.step = '0.01'; input.className = 'form-control form-control-sm woven-supplier-price-input'; input.name = `woven_supplier_prices[${newIndex}][${i}][price]`; input.value = '';
                    const hidden = document.createElement('input'); hidden.type = 'hidden'; hidden.name = `woven_supplier_prices[${newIndex}][${i}][supplier_id]`; hidden.value = (headerSelects[i] && (headerSelects[i].dataset.supplierId || headerSelects[i].value)) ? (headerSelects[i].dataset.supplierId || headerSelects[i].value) : ''; td.appendChild(input); td.appendChild(hidden); tr.appendChild(td);
                }
                const tdManual = document.createElement('td'); const manualInput = document.createElement('input'); manualInput.type = 'number'; manualInput.step = '0.0001'; manualInput.min = '0'; manualInput.className = 'form-control form-control-sm woven-price-input'; manualInput.name = `woven_price[${newIndex}]`; manualInput.value = (typeof r.unit_price !== 'undefined') ? r.unit_price : ''; tdManual.appendChild(manualInput); tr.appendChild(tdManual);
                const tdValue = document.createElement('td'); tdValue.className = 'woven-value-cell num'; tdValue.dataset.value = (typeof r.row_value !== 'undefined') ? r.row_value : 0; tdValue.textContent = (typeof r.row_value !== 'undefined') ? Number(r.row_value).toLocaleString('en-US', {minimumFractionDigits:2, maximumFractionDigits:2}) : '0.00'; tr.appendChild(tdValue);
                const tdRemark = document.createElement('td'); const remarkInput = document.createElement('input'); remarkInput.type = 'text'; remarkInput.className = 'form-control form-control-sm woven-remark-input'; remarkInput.name = `woven_remarks[${newIndex}]`; remarkInput.value = ''; tdRemark.appendChild(remarkInput); tr.appendChild(tdRemark);
            }
            tbody.appendChild(tr);
            // After appending, update row formulas
            if (type === 'yarn') updateYarnRow(tr); else updateWovenRow(tr);
            return tr;
        }
        ensureHeaderColumns('yarn-table', yarnHeaders); ensureHeaderColumns('woven-table', wovenHeaders);

        // Set header selections for yarn/woven
        function setHeaderSelects(tableId, headers, prefix) {
            const table = document.getElementById(tableId); if (!table) return;
            const headerRow = table.querySelector('thead tr'); if (!headerRow) return;
            const selects = headerRow.querySelectorAll('select');
            headers.forEach(function(supplierId, idx) {
                const sel = selects[idx]; if (sel) {
                    // Normalise supplier id if object
                    if (supplierId && typeof supplierId === 'object') {
                        supplierId = supplierId.supplier_id ?? supplierId.id ?? supplierId;
                    }
                    sel.value = supplierId || '';
                    sel.dataset.supplierId = supplierId || '';
                    // Ensure each header select has a change listener to propagate supplier id into row hidden inputs
                    if (!sel.dataset.bound) {
                        sel.dataset.bound = 'true';
                        sel.addEventListener('change', function(e) {
                            const val = this.value || '';
                            this.dataset.supplierId = val;
                            const tableIdInner = (this.name && this.name.indexOf('yarn_supplier_headers') !== -1) ? 'yarn-table' : 'woven-table';
                            const prefixInner  = (tableIdInner === 'yarn-table') ? 'yarn_supplier_prices' : 'woven_supplier_prices';
                            const headerIndex = idx;
                            const tableInner = document.getElementById(tableIdInner);
                            if (tableInner) {
                                tableInner.querySelectorAll('tbody tr').forEach(function(row) {
                                    const rowIndexAttr = row.getAttribute('data-row-index') || 0;
                                    const idInput = row.querySelector(`[name^="${prefixInner}"][name*="[${rowIndexAttr}]"][name*="[${headerIndex}]"][name$="[supplier_id]"]`);
                                    if (idInput) idInput.value = val;
                                });
                            }
                        });
                    }
                    // Trigger possible change event listeners
                    try { sel.dispatchEvent(new Event('change', { bubbles: true })); } catch(e) {}
                }
            });
            // Update any existing row hidden supplier_id inputs to align with header selections
            table.querySelectorAll('tbody tr').forEach(function(row) {
                const rowIndexAttr = row.getAttribute('data-row-index') || 0;
                headers.forEach(function(supplierId, idx) {
                    if (supplierId && typeof supplierId === 'object') {
                        supplierId = supplierId.supplier_id ?? supplierId.id ?? supplierId;
                    }
                    const idInput = row.querySelector(`[name^="${tableId === 'yarn-table' ? 'yarn_supplier_prices' : 'woven_supplier_prices'}"][name*="[${rowIndexAttr}]"][name*="[${idx}]"][name$="[supplier_id]"]`);
                    if (idInput) { idInput.value = supplierId || idInput.value || '';} 
                });
            });
        }
        setHeaderSelects('yarn-table', yarnHeaders, 'yarn');
        setHeaderSelects('woven-table', wovenHeaders, 'woven');

        // Build a map of supplier_id -> column index for yarn & woven tables
        function buildSupplierIndexMap(tableId) {
            const map = {};
            const table = document.getElementById(tableId); if (!table) return map;
            // Collect header selects that represent suppliers
            const headerSelects = Array.from(table.querySelectorAll('thead tr select'));
            headerSelects.forEach(function(sel, idx) {
                const val = sel.value || sel.dataset.supplierId || '';
                if (val) map[val.toString()] = idx; // map by ID string
            });
            return map;
        }
        const yarnSupplierIndexMap = buildSupplierIndexMap('yarn-table');
        const wovenSupplierIndexMap = buildSupplierIndexMap('woven-table');

        // Fill rows: try matching by identifying columns (key fields) else by index
        function populateRows(type, rows) {
            const tableId = (type === 'yarn') ? 'yarn-table' : 'woven-table';
            const rowSelector = (type === 'yarn') ? 'tr.yarn-row' : 'tr.woven-row';
            const trs = Array.from(document.querySelectorAll(`#${tableId} tbody ${rowSelector}`));
            const headerCount = (function(){ const tableEl = document.getElementById(tableId); if(!tableEl) return 0; return tableEl.querySelectorAll('thead tr select').length; })();
            rows.forEach(function(r, idx) {
                // match by fields
                let tr = null;
                if (type === 'yarn') {
                    trs.some((row) => {
                        const cc = normalize(row.querySelectorAll('td')[1]?.textContent);
                        const comp = normalize(row.querySelectorAll('td')[2]?.textContent);
                        const ft = normalize(row.querySelectorAll('td')[3]?.textContent);
                        if (cc === normalize(r.yarn_count ?? '') && comp === normalize(r.composition ?? '') && ft === normalize(r.fabric_type ?? '')) { tr = row; return true; }
                        return false;
                    });
                } else {
                    trs.some((row) => {
                        const style = normalize(row.querySelectorAll('td')[1]?.textContent);
                        const comp = normalize(row.querySelectorAll('td')[2]?.textContent);
                        const fab = normalize(row.querySelectorAll('td')[3]?.textContent);
                        if (style === normalize(r.style ?? '') && comp === normalize(r.composition ?? '') && fab === normalize(r.fabrication ?? '')) { tr = row; return true; }
                        return false;
                    });
                }
                if (!tr) {
                    // fallback to index mapping
                    tr = trs[idx];
                }
                if (!tr) { 
                    // If no matching existing row, append new row from snapshot
                    tr = appendRowFromSnapshot(type, r);
                    if (!tr) { unmatchedCount++; return; }
                }
                const rowIndex = parseInt(tr.getAttribute('data-row-index') || '0');
                // Update manual price input if present
                const manualInput = tr.querySelector(`.${type}-price-input`);
                if (manualInput && typeof r.unit_price !== 'undefined') {
                    manualInput.value = r.unit_price;
                }
                // Set supplier prices (columns)
                    if (r.supplier_prices && Array.isArray(r.supplier_prices)) {
                        r.supplier_prices.forEach(function(sp, sidx) {
                            const supId = (sp.supplier_id ?? sp.mill_id ?? '')?.toString();
                            const supplierMap = (type === 'yarn') ? yarnSupplierIndexMap : wovenSupplierIndexMap;
                            let colIndex = supplierMap[supId];
                            if (typeof colIndex === 'undefined') {
                                // fallback: use order index if headers present; otherwise, 0
                                colIndex = (typeof sidx !== 'undefined' && sidx < headerCount) ? sidx : 0;
                            }
                            const priceInput = tr.querySelector(`[name^="${type}_supplier_prices"][name*="[${rowIndex}]"][name*="[${colIndex}]"][name$="[price]"]`);
                            const idInput = tr.querySelector(`[name^="${type}_supplier_prices"][name*="[${rowIndex}]"][name*="[${colIndex}]"][name$="[supplier_id]"]`);
                            if (priceInput) priceInput.value = sp.price ?? '';
                            if (idInput) idInput.value = sp.supplier_id ?? sp.mill_id ?? '';
                        });
                    }
                // Recalculate row values after setting price and supplier values
                if (type === 'yarn') {
                    updateYarnRow(tr);
                } else {
                    updateWovenRow(tr);
                }
                // set row value shown
                const valueCell = tr.querySelector(`.${type}-value-cell`);
                if (valueCell && typeof r.row_value !== 'undefined') {
                    valueCell.textContent = parseFloat(r.row_value).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                    valueCell.dataset.value = r.row_value;
                }
            });
        }
        populateRows('yarn', snapshot.rows?.yarn || []);
        populateRows('woven', snapshot.rows?.woven || []);
        // Apply cost rows and currency/dollar rate for knitting/dyeing and accessories if present
        try {
            if (snapshot.totals) {
                if (Array.isArray(snapshot.totals.knit_cost_rows) || Array.isArray(snapshot.totals.dye_cost_rows)) {
                    const knitRows = Array.from(document.querySelectorAll('#knit-dye-table tr[data-row-index]'));
                    (snapshot.totals.knit_cost_rows || []).forEach(function(val, idx) {
                        const tr = knitRows[idx];
                        if (!tr) return;
                        const knitInput = tr.querySelector('.knit-cost-input');
                        if (knitInput && typeof val !== 'undefined') knitInput.value = val;
                    });
                    (snapshot.totals.dye_cost_rows || []).forEach(function(val, idx) {
                        const tr = knitRows[idx];
                        if (!tr) return;
                        const dyeInput = tr.querySelector('.dye-cost-input');
                        if (dyeInput && typeof val !== 'undefined') dyeInput.value = val;
                    });
                }
                if (typeof snapshot.totals.dollar_rate !== 'undefined') {
                    const dr = document.getElementById('dollar-rate'); if (dr) dr.value = snapshot.totals.dollar_rate || '';
                }
                if (typeof snapshot.totals.accessories_currency !== 'undefined') {
                    const accCurrency = document.getElementById('accessories-currency'); if (accCurrency) accCurrency.value = snapshot.totals.accessories_currency || 'USD';
                }
                if (Array.isArray(snapshot.totals.trim_cost_rows) || Array.isArray(snapshot.totals.emb_cost_rows)) {
                    const accRows = Array.from(document.querySelectorAll('#accessories-table tr[data-order-qty]'));
                    (snapshot.totals.trim_cost_rows || []).forEach(function(val, idx) {
                        const tr = accRows[idx]; if (!tr) return; const trimInput = tr.querySelector('.trim-cost-input'); if (trimInput && typeof val !== 'undefined') trimInput.value = val;
                    });
                    (snapshot.totals.emb_cost_rows || []).forEach(function(val, idx) {
                        const tr = accRows[idx]; if (!tr) return; const embInput = tr.querySelector('.emb-cost-input'); if (embInput && typeof val !== 'undefined') embInput.value = val;
                    });
                }
                // Apply manual overrides if present
                if (snapshot.totals.overrides) {
                    const overrides = snapshot.totals.overrides || {};
                    const kOverrideEl = document.getElementById('cost-knit-input'); if (kOverrideEl && typeof overrides.knit_cost_override !== 'undefined') { kOverrideEl.value = overrides.knit_cost_override; kOverrideEl.dataset.manual = 'true'; }
                    const dOverrideEl = document.getElementById('cost-dye-input'); if (dOverrideEl && typeof overrides.dye_cost_override !== 'undefined') { dOverrideEl.value = overrides.dye_cost_override; dOverrideEl.dataset.manual = 'true'; }
                    const aOverrideEl = document.getElementById('cost-acc-input'); if (aOverrideEl && typeof overrides.acc_cost_override !== 'undefined') { aOverrideEl.value = overrides.acc_cost_override; aOverrideEl.dataset.manual = 'true'; }
                    const eOverrideEl = document.getElementById('cost-emb-input'); if (eOverrideEl && typeof overrides.emb_cost_override !== 'undefined') { eOverrideEl.value = overrides.emb_cost_override; eOverrideEl.dataset.manual = 'true'; }
                }
            }
        } catch (e) { console.warn('[pivot] applySnapshot cost rows error', e); }
        if (typeof unmatchedCount !== 'undefined' && unmatchedCount > 0) {
            // Provide a user-friendly toast instead of alert
            if (typeof toastr !== 'undefined') {
                toastr.info('Snapshot contained ' + unmatchedCount + ' row(s) that were added to the current pivot.');
            } else {
                console.info('[pivot] ' + unmatchedCount + ' row(s) were automatically added');
            }
        }
        // Recompute knit & dye and accessories values from the snapshot inputs too
        if (typeof updateKnitDyeCosts === 'function') updateKnitDyeCosts();
        if (typeof updateAccessoriesCosts === 'function') updateAccessoriesCosts();
        updateYarnTotals(); updateWovenTotals(); updateCostBreakdown();
        attachEvents();
    }

    // Finalize button behaviour: submit current pivot form to finalize route
    const finalizeBtn = document.getElementById('finalize-btn');
    if (finalizeBtn) {
        finalizeBtn.addEventListener('click', function () {
            const form = document.getElementById('pivot-update-form');
            if (!form) return;
            // Clone the form to change action without disturbing current form state
            const clone = form.cloneNode(true);
            clone.style.display = 'none';
            clone.action = '{{ route('requisitions.knit-woven.pivot.updateFinal') }}';
            clone.method = 'POST';
            // Add CSRF token if not present
            if (!clone.querySelector('input[name="_token"]')) {
                const input = document.createElement('input'); input.type = 'hidden'; input.name = '_token'; input.value = '{{ csrf_token() }}'; clone.appendChild(input);
            }
            document.body.appendChild(clone);
            clone.submit();
        });
    }
    // Load finalized pivot snapshot
    const loadSnapshotBtn = document.getElementById('load-snapshot-btn');
    const loadSnapshotSelect = document.getElementById('load-snapshot-select');
    const budgetActionButtons = document.getElementById('budget-action-buttons');
    const loadedPivotIdField = document.getElementById('loaded-pivot-id');
    
    if (loadSnapshotBtn && loadSnapshotSelect) {
        loadSnapshotBtn.addEventListener('click', function() {
            let pivotId = loadSnapshotSelect.value;
            
            // If no pivot selected, try to load the most recent one
            if (!pivotId) {
                const options = loadSnapshotSelect.querySelectorAll('option[value]:not([value=""])');
                if (options.length > 0) {
                    pivotId = options[0].value; // Get the first (most recent) option
                    loadSnapshotSelect.value = pivotId;
                } else {
                    alert('No finalized pivots available to load');
                    return;
                }
            }
            
            // Fetch JSON snapshot
            fetch('{{ url('/apps/requisitions/knit-woven/pivot/finalized') }}/' + pivotId + '/json')
                .then(r => r.json())
                .then(function(snapshot) {
                    applySnapshot(snapshot);
                    // Store source pivot id
                    const sp = document.getElementById('source-pivot-id'); if (sp) sp.value = snapshot.id || '';
                    if (loadedPivotIdField) loadedPivotIdField.value = pivotId;
                    
                    // Instead of just showing buttons, reload page with load_snapshot parameter
                    // This ensures the data is properly loaded from server side
                    const currentUrl = new URL(window.location);
                    currentUrl.searchParams.set('load_snapshot', pivotId);
                    
                    // Show loading message before redirect
                    const alertDiv = document.createElement('div');
                    alertDiv.className = 'alert alert-info alert-dismissible fade show';
                    alertDiv.innerHTML = `
                        <strong><i class="ti ti-loading ti-spin me-2"></i>Loading Budget Data...</strong> 
                        Redirecting to load the finalized budget data properly.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    `;
                    const insertTarget = document.querySelector('.card-body') || document.querySelector('.container') || document.querySelector('.row') || document.body;
                    if (insertTarget) {
                        insertTarget.insertBefore(alertDiv, insertTarget.firstChild);
                    }
                    
                    // Redirect to load the data properly
                    setTimeout(() => {
                        window.location.href = currentUrl.toString();
                    }, 1000);
                    
                }).catch(function(err){ 
                    console.error(err); 
                    alert('Failed to load snapshot');
                });
        });
    }
    // Budget Edit button handler
    const budgetEditBtn = document.getElementById('budget-edit-btn');
    if (budgetEditBtn) {
        budgetEditBtn.addEventListener('click', function() {
            // Enable editing mode for all input fields
            const inputs = document.querySelectorAll('#pivot-update-form input[type="number"], #pivot-update-form input[type="text"], #pivot-update-form select');
            inputs.forEach(input => {
                input.disabled = false;
                input.classList.add('editable-field');
                
                // Add focus event to highlight active field
                input.addEventListener('focus', function() {
                    this.style.backgroundColor = '#e7f3ff';
                });
                
                input.addEventListener('blur', function() {
                    this.style.backgroundColor = '#fff3cd';
                });
            });
            
            // Highlight the main pivot update form
            const pivotForm = document.getElementById('pivot-update-form');
            if (pivotForm) {
                pivotForm.classList.add('edit-mode-highlight');
            }
            
            // Change button text and color
            budgetEditBtn.textContent = 'Editing Mode Active';
            budgetEditBtn.className = 'btn btn-success btn-sm';
            budgetEditBtn.disabled = true;
            
            // Show success message
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-warning alert-dismissible fade show';
            alertDiv.innerHTML = `
                <strong><i class="ti ti-edit me-2"></i>Edit Mode Activated!</strong> 
                You can now modify the budget data. Yellow highlighted fields are editable. 
                Click <strong>"Finalize Budget"</strong> to save your changes.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            // Find a safe place to insert the alert
            const insertTarget = document.querySelector('.card-body') || document.querySelector('.container') || document.querySelector('.row') || document.body;
            if (insertTarget) {
                insertTarget.insertBefore(alertDiv, insertTarget.firstChild);
            }
            
            // Auto-hide alert after 8 seconds
            setTimeout(() => {
                if (alertDiv.parentNode) {
                    alertDiv.remove();
                }
            }, 8000);
            
            // Scroll to top of form
            const scrollTarget = document.querySelector('.card-body') || document.querySelector('.container') || document.body;
            if (scrollTarget) {
                scrollTarget.scrollIntoView({ behavior: 'smooth' });
            }
        });
    }
    
    // Budget Print button handler
    const budgetPrintBtn = document.getElementById('budget-print-btn');
    if (budgetPrintBtn) {
        budgetPrintBtn.addEventListener('click', function() {
            const pivotId = loadedPivotIdField ? loadedPivotIdField.value : '';
            if (!pivotId) {
                alert('No pivot ID found. Please load a finalized pivot first.');
                return;
            }
            
            // Show loading state
            const originalText = budgetPrintBtn.textContent;
            budgetPrintBtn.textContent = 'Opening Print...';
            budgetPrintBtn.disabled = true;
            
            // Open print page in new tab
            const printUrl = '{{ url('/apps/requisitions/knit-woven/pivot/finalized') }}/' + pivotId + '/print';
            window.open(printUrl, '_blank');
            
            // Reset button state
            setTimeout(() => {
                budgetPrintBtn.textContent = originalText;
                budgetPrintBtn.disabled = false;
            }, 1500);
            
            // Show feedback message
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-info alert-dismissible fade show';
            alertDiv.innerHTML = `
                <strong><i class="ti ti-printer me-2"></i>Print Page Opened!</strong> 
                The budget print view has been opened in a new tab.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            // Find a safe place to insert the alert
            const insertTarget = document.querySelector('.card-body') || document.querySelector('.container') || document.querySelector('.row') || document.body;
            if (insertTarget) {
                insertTarget.insertBefore(alertDiv, insertTarget.firstChild);
            }
            
            // Auto-hide alert after 3 seconds
            setTimeout(() => {
                if (alertDiv.parentNode) {
                    alertDiv.remove();
                }
            }, 3000);
        });
    }

        // Auto-load a snapshot if requested by the 'load_snapshot' query parameter
        const initialLoadId = '{{ request("load_snapshot") }}';
        if (initialLoadId) {
            fetch('{{ url('/apps/requisitions/knit-woven/pivot/finalized') }}/' + initialLoadId + '/json')
                .then(r => r.json())
                .then(function(snapshot) {
                    applySnapshot(snapshot);
                    if (loadedPivotIdField) loadedPivotIdField.value = initialLoadId;
                    if (budgetActionButtons) {
                        budgetActionButtons.style.display = 'flex';
                    }
                }).catch(function(err){ console.error(err); alert('Failed to load snapshot'); });
        }
}); // End of DOMContentLoaded
</script>
@endsection
