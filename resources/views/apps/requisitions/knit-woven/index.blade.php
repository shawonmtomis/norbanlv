@php
    $TITLE = 'Knit/Woven Requisitions';
    $xtitle = 'knit_woven_requisitions';
    $SUBTITLE = 'Knit/Woven Requisition';
@endphp

@extends('layouts.vertical', ['title' => $TITLE])

@section('css')
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    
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
    @endsection

    @section('content')
        @include('layouts.partials.page-title', ['subtitle' => $SUBTITLE, 'title' => $TITLE])

    {{-- Summary Cards --}}
    <div class="row mb-3">

        <div class="col-md-3">
            <div class="card border-primary">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">Total No of Style</h4>
                            <h4 class="mb-0" id="total-styles">{{ $totalStyles ?? 0 }}</h4>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-primary bg-opacity-10 rounded">
                                <i class="ti ti-shirt display-6 text-primary"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-success">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">Total Order Qty</h4>
                            <h4 class="mb-0" id="total-order-qty">{{ number_format($totalOrderQty ?? 0) }} Pcs</h4>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-success bg-opacity-10 rounded">
                                <i class="ti ti-package display-6 text-success"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-warning">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">Total FOB Value</h4>
                            <h4 class="mb-0" id="total-fob-value">${{ number_format($totalFobValue ?? 0, 2) }}</h4>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-warning bg-opacity-10 rounded">
                                <i class="ti ti-currency-dollar display-6 text-warning"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-info">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">Total Sample Yarn</h4>
                            <h4 class="mb-0" id="total-sample-yarn">{{ number_format($totalSampleYarn ?? 0, 2) }} Kg</h4>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-info bg-opacity-10 rounded">
                                <i class="ti ti-needle-thread display-6 text-info"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-purple">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">Total Bulk Knit Yarn</h4>
                            <h4 class="mb-0" id="total-bulk-yarn">{{ number_format($totalBulkYarn ?? 0, 2) }} Kg</h4>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-purple bg-opacity-10 rounded">
                                <i class="ti ti-archive display-6 text-purple"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-dark">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">Total Req Knit Yarn</h4>
                            <h4 class="mb-0" id="total-req-yarn">{{ number_format($totalReqYarn ?? 0, 2) }} Kg</h4>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-dark bg-opacity-10 rounded">
                                <i class="ti ti-sum display-6 text-dark"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-secondary">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">Total Bulk Woven Fabric</h4>
                            <h4 class="mb-0" id="total-bulk-woven-top">{{ number_format($totalBulkYarnWoven ?? 0, 2) }} Yds</h4>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-secondary bg-opacity-10 rounded">
                                <i class="ti ti-archive display-6 text-secondary"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-info">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">Total Req Woven Fabric</h4>
                            <h4 class="mb-0" id="total-req-yarn-woven-top">{{ number_format($totalReqYarnWoven ?? 0, 2) }} Yds</h4>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-info bg-opacity-10 rounded">
                                <i class="ti ti-sum display-6 text-info"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

            <div class="card p-3 mb-3">
                <form id="filterForm" method="GET" action="{{ route('requisitions.knit-woven.index') }}">
                    {{-- First Line: Buyer, Brand, Style, Item, Job No, Contract No --}}
                    <div class="row g-2 mb-2">
                        <div class="col-md-2">
                            <label class="form-label">Buyer</label>
                            <select name="buyer_id[]" id="buyer_filter" class="form-select" multiple>
                                @foreach($buyers as $b)
                                    <option value="{{ $b->id }}" {{ in_array($b->id, (array)request('buyer_id', [])) ? 'selected' : '' }}>{{ $b->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Brand</label>
                            <select name="brand_id[]" id="brand_filter" class="form-select" multiple>
                                @foreach($brands as $b)
                                    <option value="{{ $b->id }}" {{ in_array($b->id, (array)request('brand_id', [])) ? 'selected' : '' }}>{{ $b->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label for="style" class="form-label">Style</label>
                            <select name="style[]" id="style_filter" class="form-select" multiple>
                                @foreach($stylesList as $st)
                                    <option value="{{ $st }}" {{ in_array($st, (array)request('style', [])) ? 'selected' : '' }}>{{ $st }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Item</label>
                            <select name="item_id[]" id="item_filter" class="form-select" multiple>
                                @foreach($items as $item)
                                    <option value="{{ $item->id }}" {{ in_array($item->id, (array)request('item_id', [])) ? 'selected' : '' }}>{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Job No</label>
                            <select name="job_no[]" id="job_no_filter" class="form-select" multiple>
                                @foreach($jobNumbersList as $jn)
                                    <option value="{{ $jn }}" {{ in_array($jn, (array)request('job_no', [])) ? 'selected' : '' }}>{{ $jn }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Contract No.</label>
                            <select name="contract_number[]" id="contract_filter" class="form-select" multiple>
                                @foreach($contracts as $cn)
                                    <option value="{{ $cn }}" {{ in_array($cn, (array)request('contract_number', [])) ? 'selected' : '' }}>{{ $cn }}</option>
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
                                        <input type="date" name="entry_date_from" value="{{ request('entry_date_from') }}" class="form-control form-control-sm">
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
                                        <input type="date" name="delivery_date_from" value="{{ request('delivery_date_from') }}" class="form-control form-control-sm">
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
                            <a href="{{ route('requisitions.knit-woven.index') }}" class="btn btn-secondary btn-sm flex-fill">
                                <i class="ti ti-x me-1"></i> Clear
                            </a>
                        </div>
                    </div>
                </form>
            </div>

<div class="row justify-content-center">
    <div class="col-xxl-12">

        <div class="d-flex justify-content-between align-items-center mb-3">

            {{-- 🔹 Left Side: Column View + Entry Type --}}
            <div class="d-flex align-items-center">

                <!-- Column View Button -->
                <button type="button" id="column-view-btn" class="btn btn-sm btn-outline-secondary me-2">
                    <i class="ti ti-columns me-1"></i> Column View
                </button>

                <!-- Entry Type Select -->
                <select id="entry_type_select" class="form-select form-select-sm" style="width: 130px;">
                    <option value="all" {{ ($entryType ?? 'all') == 'all' ? 'selected' : '' }}>All</option>
                    <option value="knit" {{ ($entryType ?? 'all') == 'knit' ? 'selected' : '' }}>Knit</option>
                    <option value="woven" {{ ($entryType ?? 'all') == 'woven' ? 'selected' : '' }}>Woven</option>
                </select>
                <div class="ms-2 small d-flex gap-2 align-items-center">
                    <span class="badge bg-primary text-white">Knit: {{ $countKnit ?? 0 }}</span>
                    <span class="badge bg-success text-white">Woven: {{ $countWoven ?? 0 }}</span>
                </div>


                <!-- Column View Panel -->
                <div id="column-view-panel" class="border rounded bg-white shadow-sm p-2 position-fixed d-none"
                    style="min-width: 200px; z-index: 1050;">
                    <div class="column-view-actions mb-2">
                        <button class="btn btn-sm btn-primary" id="selectAllColumns">Select All</button>
                        <button class="btn btn-sm btn-outline-secondary" id="clearAllColumns">Clear All</button>
                    </div>
                    <hr class="dropdown-divider">
                    <div id="columnCheckboxes"></div>
                </div>

            </div>

            {{-- 🔹 Right Side: Per Page --}}
            <div class="d-flex align-items-center">
                <label class="form-label small me-2 mb-0">Per Page</label>
                <select name="per_page" id="per_page" class="form-select form-select-sm" form="filterForm" style="width: 80px;">
                    @foreach($perPageOptions as $option)
                        <option value="{{ $option }}" {{ (isset($perPage) && $perPage == $option) ? 'selected' : '' }}>
                            {{ $option }}
                        </option>
                    @endforeach
                </select>
            </div>

        </div>

    </div>
</div>

            
            <!-- Bulk update form defined separately to avoid nested forms. Each input references this form via the HTML5 'form' attribute. -->
            <form id="bulkForm" action="{{ route('requisitions.knit-woven.bulk-update') }}" method="POST" class="mb-2" enctype="multipart/form-data">
                @csrf
            </form>
            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="requisition-index-table">
                            <thead class="table-secondary">
            <tr>
                <th><input type="checkbox" id="select-all"></th>
                <th>S/L</th>
                <th>Actions</th>
                <th>Entry Type</th>
                <th>Factory</th>
                <th>Buyer</th>
                <th>Brand</th>
                <th>Season</th>
                <th>Delivery Date</th>
                <!-- Newly added date columns -->
                <th>Order Booking Date</th>
                <th>PO-wise RFI/SD Date</th>
                <th>Yarn Booking Date</th>
                <th>No of Style</th>
                <th>Style</th>
                <th>Order Type</th>
                <th>Job No</th>
                <th>Contract No.</th>
                <th>Dept</th>
                <th>Artwork</th>
                <th>Item</th>
                <th>Wash</th>
                <th>Order Color</th>
                <th>Fabric Type</th>
                <th>Fabrication</th>
                <th>GSM</th>
                <th>Parts</th>
                <th>Yarn Type</th>
                <th>Yarn Count</th>
                <th>Composition</th>
                <th>Order Qty</th>
                <th>FOB Price</th>
                <th>FOB Value</th>
                <th>Quantity Pcs</th>
                <th>Cutting %</th>
                <th>Qty with %</th>
                <th>CAD/CON</th>
                <th>Process Loss %</th>
                <th>CAD with Process Loss</th>
                <th>Feeding %</th>
                <th>Sample Yarn</th>
                <th>Bulk Yarn</th>
                <th>Total Req Yarn</th>
                <th>Greige Fabric</th>
                <th>Stock Yarn</th>
                <th>Entry Date</th>
            </tr>
            <tr>
                <!-- Filter inputs: the first two columns (checkbox and S/L) have no filters -->
                <th></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="1" placeholder="S/N"></th>
                <th></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="3" placeholder="Entry Type"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="4" placeholder="Filter Factory"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="4" placeholder="Filter Buyer"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="6" placeholder="Filter Brand"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="7" placeholder="Filter Season"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="8" placeholder="Delivery Date"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="9" placeholder="Order Booking Date"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="10" placeholder="RFI Date"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="11" placeholder="Yarn Booking Date"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="12" placeholder="No of Style"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="13" placeholder="Style"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="14" placeholder="Order Type"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="15" placeholder="Job No"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="16" placeholder="Contract No"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="17" placeholder="Dept"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="18" placeholder="Artwork"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="19" placeholder="Item"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="20" placeholder="Wash"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="21" placeholder="Order Color"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="22" placeholder="Fabric Type"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="23" placeholder="Fabrication"></th>
                <!-- GSM filter column inserted -->
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="24" placeholder="GSM"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="25" placeholder="Parts"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="26" placeholder="Yarn Type"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="27" placeholder="Yarn Count"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="28" placeholder="Composition"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="29" placeholder="Order Qty"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="30" placeholder="FOB Price"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="31" placeholder="FOB Value"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="32" placeholder="Quantity Pcs"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="33" placeholder="Cutting %"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="34" placeholder="Qty w %"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="35" placeholder="CAD/CON"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="36" placeholder="Loss %"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="37" placeholder="CAD w Loss"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="38" placeholder="Feeding %"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="39" placeholder="Sample Yarn"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="40" placeholder="Bulk Yarn"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="41" placeholder="Total Yarn"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="42" placeholder="Greige"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="43" placeholder="Stock"></th>
                <th><input type="text" class="form-control form-control-sm filter-input" data-column="44" placeholder="Entry Date"></th>
            </tr>
        </thead>
        <tbody>
            @forelse($requisitions as $req)
                @php
                    // Each entry gets a unique serial number across the entire merged dataset
                    // The globalSerials map was built in controller: oldest entry = 1, newest = max
                        $serialNumber = $req->sl ?? '';
                @endphp
                <tr>
                    <!-- Selection checkbox -->
                    <td><input type="checkbox" class="row-select" value="{{ $req->id }}" data-entry-type="{{ $req->entry_type }}"></td>
                    <!-- Global serial: each entry has one unique serial -->
                    <td>{{ $req->sl ?? '' }}</td>
                    <!-- Actions column -->
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-info view-btn" data-id="{{ $req->id }}" title="View">
                            <i class="ti ti-eye"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-warning edit-single-btn" data-id="{{ $req->id }}" title="Edit">
                            <i class="ti ti-edit"></i>
                        </button>
                    </td>
                    <!-- Entry Type -->
                    <td>
                        <span class="badge bg-{{ $req->entry_type === 'knit' ? 'primary' : 'success' }}">
                            {{ ucfirst($req->entry_type) }}
                        </span>
                        <input type="hidden" name="rows[{{ $req->id }}][id]" value="{{ $req->id }}" form="bulkForm">
                        <input type="hidden" name="rows[{{ $req->id }}][entry_type]" value="{{ $req->entry_type }}" form="bulkForm">
                    </td>
                    <!-- Factory -->
                    <td>
                        <span class="display-value">{{ optional($req->factory)->name }}</span>
                        <select name="rows[{{ $req->id }}][factory_id]" form="bulkForm" class="form-select form-select-sm d-none" disabled>
                            <option value="">Select Factory</option>
                            @foreach($factories as $f)
                                <option value="{{ $f->id }}" {{ $req->factory_id == $f->id ? 'selected' : '' }}>{{ $f->name }}</option>
                            @endforeach
                        </select>
                    </td>
                    <!-- Buyer -->
                    <td>
                        <span class="display-value">{{ optional($req->buyer)->name }}</span>
                        <select name="rows[{{ $req->id }}][buyer_id]" form="bulkForm" class="form-select form-select-sm d-none" disabled>
                            <option value="">Select Buyer</option>
                            @foreach($buyers as $b)
                                <option value="{{ $b->id }}" {{ $req->buyer_id == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                            @endforeach
                        </select>
                    </td>
                    <!-- Brand -->
                    <td>
                        <span class="display-value">{{ optional($req->brand)->name }}</span>
                        <select name="rows[{{ $req->id }}][brand_id]" form="bulkForm" class="form-select form-select-sm d-none" disabled>
                            <option value="">Select Brand</option>
                            @foreach($brands as $b)
                                <option value="{{ $b->id }}" {{ $req->brand_id == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                            @endforeach
                        </select>
                    </td>
                    <!-- Season -->
                    <td>
                        <span class="display-value">{{ optional($req->season)->name }}</span>
                        <select name="rows[{{ $req->id }}][season_id]" form="bulkForm" class="form-select form-select-sm d-none" disabled>
                            <option value="">Select Season</option>
                            @foreach($seasons as $b)
                                <option value="{{ $b->id }}" {{ $req->season_id == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                            @endforeach
                        </select>
                    </td>
                    <!-- Delivery Date -->
                    <td>
                        <span class="display-value">{{ $req->delivery_date ? \Carbon\Carbon::parse($req->delivery_date)->format('d-M-Y') : '' }}</span>
                        <input type="date" name="rows[{{ $req->id }}][delivery_date]" value="{{ $req->delivery_date ? \Carbon\Carbon::parse($req->delivery_date)->format('Y-m-d') : '' }}" class="form-control form-control-sm d-none" form="bulkForm" disabled>
                    </td>
                <!-- Order Booking Date -->
                <td>
                    <span class="display-value">{{ $req->order_booking_date ? \Carbon\Carbon::parse($req->order_booking_date)->format('d-M-Y') : '' }}</span>
                    <input type="date" name="rows[{{ $req->id }}][order_booking_date]" value="{{ $req->order_booking_date ? \Carbon\Carbon::parse($req->order_booking_date)->format('Y-m-d') : '' }}" class="form-control form-control-sm d-none" form="bulkForm" disabled>
                </td>
                <!-- PO-wise RFI/SD Date -->
                <td>
                    <span class="display-value">{{ $req->po_wise_rfi_sd_date ? \Carbon\Carbon::parse($req->po_wise_rfi_sd_date)->format('d-M-Y') : '' }}</span>
                    <input type="date" name="rows[{{ $req->id }}][po_wise_rfi_sd_date]" value="{{ $req->po_wise_rfi_sd_date ? \Carbon\Carbon::parse($req->po_wise_rfi_sd_date)->format('Y-m-d') : '' }}" class="form-control form-control-sm d-none" form="bulkForm" disabled>
                </td>
                <!-- Yarn Booking Date -->
                <td>
                    <span class="display-value">{{ $req->yarn_booking_date ? \Carbon\Carbon::parse($req->yarn_booking_date)->format('d-M-Y') : '' }}</span>
                    <input type="date" name="rows[{{ $req->id }}][yarn_booking_date]" value="{{ $req->yarn_booking_date ? \Carbon\Carbon::parse($req->yarn_booking_date)->format('Y-m-d') : '' }}" class="form-control form-control-sm d-none" form="bulkForm" disabled>
                </td>
                    <!-- No of Style -->
                    <td>
                        <span class="display-value">{{ $req->no_of_style }}</span>
                        <input type="number" step="1" name="rows[{{ $req->id }}][no_of_style]" value="{{ $req->no_of_style }}" class="form-control form-control-sm d-none" form="bulkForm" disabled>
                    </td>
                    <!-- Style -->
                    <td>
                        <span class="display-value">{{ $req->style }}</span>
                        <input type="text" name="rows[{{ $req->id }}][style]" value="{{ $req->style }}" class="form-control form-control-sm d-none" form="bulkForm" disabled>
                    </td>
                    <!-- Order Type -->
                    <td>
                        <span class="display-value">{{ $req->order_type }}</span>
                        <select name="rows[{{ $req->id }}][order_type]" form="bulkForm" class="form-select form-select-sm d-none" disabled>
                            <option value="">Select Order Type</option>
                            @foreach($orderTypes as $b)
                                <option value="{{ $b->name }}" {{ $req->order_type == $b->name ? 'selected' : '' }}>{{ $b->name }}</option>
                            @endforeach
                        </select>
                    </td>
                    <!-- Job No -->
                    <td>
                        <span class="display-value">{{ $req->job_no }}</span>
                        <input type="text" name="rows[{{ $req->id }}][job_no]" value="{{ $req->job_no }}" class="form-control form-control-sm d-none" form="bulkForm" disabled>
                    </td>
                    <!-- Contract Number -->
                    <td>
                        <span class="display-value">{{ $req->contract_number }}</span>
                        <input type="text" name="rows[{{ $req->id }}][contract_number]" value="{{ $req->contract_number }}" class="form-control form-control-sm d-none" form="bulkForm" disabled>
                    </td>
                    <!-- Dept -->
                    <td>
                        <!-- Display department based solely on the dept relationship; do not fall back to the plain department column -->
                        <span class="display-value">{{ optional($req->dept)->name }}</span>
                        <select name="rows[{{ $req->id }}][dept_id]" form="bulkForm" class="form-select form-select-sm d-none" disabled>
                            <option value="">Select Department</option>
                            @foreach($depts as $d)
                                <option value="{{ $d->id }}" {{ $req->dept_id == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </td>
                    <!-- Artwork (CAD Image) -->
                    <td>
                        <span class="display-value">
                            @if($req->cad_image)
                                <img src="{{ Storage::url($req->cad_image) }}" width="30" height="30" alt="CAD Image">
                            @else
                                -
                            @endif
                        </span>
                        <input type="file" name="rows[{{ $req->id }}][cad_image]" form="bulkForm" class="form-control form-control-sm d-none" disabled accept="image/*">
                    </td>
                    <!-- Item -->
                    <td>
                        <span class="display-value">{{ optional($req->item)->name }}</span>
                        <select name="rows[{{ $req->id }}][item_id]" form="bulkForm" class="form-select form-select-sm d-none" disabled>
                            <option value="">Select Item</option>
                            @foreach($items as $itm)
                                <option value="{{ $itm->id }}" {{ $req->item_id == $itm->id ? 'selected' : '' }}>{{ $itm->name }}</option>
                            @endforeach
                        </select>
                    </td>
                    <!-- Wash -->
                    <td>
                        <span class="display-value">{{ $req->wash }}</span>
                        <input type="text" name="rows[{{ $req->id }}][wash]" value="{{ $req->wash }}" class="form-control form-control-sm d-none" form="bulkForm" disabled>
                    </td>
                    <!-- Order Color -->
                    <td>
                        <span class="display-value">{{ $req->order_color }}</span>
                        <input type="text" name="rows[{{ $req->id }}][order_color]" value="{{ $req->order_color }}" class="form-control form-control-sm d-none" form="bulkForm" disabled>
                    </td>
                    <!-- Fabric Type -->
                    <td>
                        <span class="display-value">{{ $req->fabric_type }}</span>
                        <select name="rows[{{ $req->id }}][fabric_type]" form="bulkForm" class="form-select form-select-sm d-none" disabled>
                            <option value="">Select Fabric Type</option>
                            @foreach($fabricTypes as $ft)
                                <option value="{{ $ft->name }}" {{ $req->fabric_type == $ft->name ? 'selected' : '' }}>{{ $ft->name }}</option>
                            @endforeach
                        </select>
                    </td>
                    <!-- Fabrication -->
                    <td>
                        <span class="display-value">{{ $req->fabrication }}</span>
                        <input type="text" name="rows[{{ $req->id }}][fabrication]" value="{{ $req->fabrication }}" class="form-control form-control-sm d-none" form="bulkForm" disabled>
                    </td>
                    <!-- GSM -->
                    <td>
                        <span class="display-value">{{ optional($req->gsm)->name }}</span>
                        <select name="rows[{{ $req->id }}][gsm_id]" form="bulkForm" class="form-select form-select-sm d-none" disabled>
                            <option value="">Select GSM</option>
                            @foreach($gsms as $gsm)
                                <option value="{{ $gsm->id }}" {{ $req->gsm_id == $gsm->id ? 'selected' : '' }}>{{ $gsm->name }}</option>
                            @endforeach
                        </select>
                    </td>
                    <!-- Parts -->
                    <td>
                        <span class="display-value">{{ $req->parts }}</span>
                        <select name="rows[{{ $req->id }}][parts]" form="bulkForm" class="form-select form-select-sm d-none" disabled>
                            <option value="">Select Part</option>
                            @foreach($parts as $p)
                                <option value="{{ $p->name }}" {{ $req->parts == $p->name ? 'selected' : '' }}>{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </td>
                    <!-- Yarn Type -->
                    <td>
                        <span class="display-value">{{ $req->yarn_type }}</span>
                        <select name="rows[{{ $req->id }}][yarn_type]" form="bulkForm" class="form-select form-select-sm d-none" disabled>
                            <option value="">Select Yarn Type</option>
                            @foreach($yarnTypes as $yt)
                                <option value="{{ $yt->name }}" {{ $req->yarn_type == $yt->name ? 'selected' : '' }}>{{ $yt->name }}</option>
                            @endforeach
                        </select>
                    </td>
                    <!-- Yarn Count -->
                    <td>
                        <span class="display-value">{{ $req->yarn_count }}</span>
                        <select name="rows[{{ $req->id }}][yarn_count]" form="bulkForm" class="form-select form-select-sm d-none" disabled>
                            <option value="">Select Yarn Count</option>
                            @foreach($yarnCounts as $yc)
                                <option value="{{ $yc->name }}" {{ $req->yarn_count == $yc->name ? 'selected' : '' }}>{{ $yc->name }}</option>
                            @endforeach
                        </select>
                    </td>
                    <!-- Composition -->
                    <td>
                        <span class="display-value">{{ $req->composition }}</span>
                        <select name="rows[{{ $req->id }}][composition]" form="bulkForm" class="form-select form-select-sm d-none" disabled>
                            <option value="">Select Composition</option>
                            @foreach($compositions as $comp)
                                <option value="{{ $comp->name }}" {{ $req->composition == $comp->name ? 'selected' : '' }}>{{ $comp->name }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <span class="display-value">{{ number_format($req->order_qty) }} Pcs</span>
                        <input type="number" step="1" name="rows[{{ $req->id }}][order_qty]" value="{{ $req->order_qty }}" class="form-control form-control-sm d-none" form="bulkForm" disabled>
                    </td>
                    <td>
                        <span class="display-value">{{ number_format($req->fob_price, 2) }} $</span>
                        <!--
                            Permit editing FOB price with more than two decimal places when enabling inline edit.
                            The previous step of 0.01 restricted decimals to 2 places and caused the browser
                            to reject inputs such as 2.0783.  Using step="0.0001" allows up to four decimals.
                        -->
                        <input type="number" step="0.001" name="rows[{{ $req->id }}][fob_price]" value="{{ $req->fob_price }}" class="form-control form-control-sm d-none" form="bulkForm" disabled>
                    </td>
                    <td>
                        <span class="display-value">{{ number_format($req->fob_value, 2) }} $</span>
                        <input type="number" step="0.001" name="rows[{{ $req->id }}][fob_value]" value="{{ $req->fob_value }}" class="form-control form-control-sm d-none" form="bulkForm" readonly disabled>
                    </td>
                    <td>
                        <span class="display-value">{{ number_format($req->quantity_pcs) }} Pcs</span>
                        <input type="number" step="1" name="rows[{{ $req->id }}][quantity_pcs]" value="{{ $req->quantity_pcs }}" class="form-control form-control-sm d-none" form="bulkForm" disabled>
                    </td>
                    <td>
                        <span class="display-value">{{ number_format($req->cutting_percentage, 2) }} %</span>
                        <input type="number" step="0.001" name="rows[{{ $req->id }}][cutting_percentage]" value="{{ $req->cutting_percentage }}" class="form-control form-control-sm d-none" form="bulkForm" disabled>
                    </td>
                    <td>
                        <span class="display-value">{{ number_format($req->qty_with_percentage) }}</span>
                        <input type="number" step="0.001" name="rows[{{ $req->id }}][qty_with_percentage]" value="{{ $req->qty_with_percentage }}" class="form-control form-control-sm d-none" form="bulkForm" readonly disabled>
                    </td>
                    <td>
                        <span class="display-value">{{ number_format($req->cad_consumption, 3) }} {{ $req->entry_type === 'woven' ? 'yds' : 'kg' }}</span>
                        <input type="number" step="0.001" name="rows[{{ $req->id }}][cad_consumption]" value="{{ $req->cad_consumption }}" class="form-control form-control-sm d-none" form="bulkForm" disabled>
                    </td>
                    <td>
                        <span class="display-value">{{ number_format($req->process_loss_percentage, 2) }} %</span>
                        <input type="number" step="0.01" name="rows[{{ $req->id }}][process_loss_percentage]" value="{{ $req->process_loss_percentage }}" class="form-control form-control-sm d-none" form="bulkForm" disabled>
                    </td>
                    <td>
                        <span class="display-value">{{ number_format($req->cad_with_process_loss, 3) }} {{ $req->entry_type === 'woven' ? 'yds' : 'kg' }}</span>
                        <input type="number" step="0.001" name="rows[{{ $req->id }}][cad_with_process_loss]" value="{{ $req->cad_with_process_loss }}" class="form-control form-control-sm d-none" form="bulkForm" readonly disabled>
                    </td>
                    <td>
                        <span class="display-value">{{ number_format($req->feeding_percentage, 0) }} %</span>
                        <input type="number" step="0.01" name="rows[{{ $req->id }}][feeding_percentage]" value="{{ $req->feeding_percentage }}" class="form-control form-control-sm d-none" form="bulkForm" disabled>
                    </td>
                    <td>
                        <span class="display-value">{{ number_format($req->sample_yarn, 1) }} {{ $req->entry_type === 'woven' ? 'yds' : 'kg' }}</span>
                        <input type="number" step="0.001" name="rows[{{ $req->id }}][sample_yarn]" value="{{ $req->sample_yarn }}" class="form-control form-control-sm d-none" form="bulkForm" disabled>
                    </td>
                    <td>
                        <span class="display-value">{{ number_format($req->bulk_yarn) }} {{ $req->entry_type === 'woven' ? 'yds' : 'kg' }}</span>
                        <input type="number" step="0.001" name="rows[{{ $req->id }}][bulk_yarn]" value="{{ $req->bulk_yarn }}" class="form-control form-control-sm d-none" form="bulkForm" readonly disabled>
                    </td>
                    <td>
                        <span class="display-value">{{ number_format($req->total_req_yarn) }} {{ $req->entry_type === 'woven' ? 'yds' : 'kg' }}</span>
                        <input type="number" step="0.001" name="rows[{{ $req->id }}][total_req_yarn]" value="{{ $req->total_req_yarn }}" class="form-control form-control-sm d-none" form="bulkForm" readonly disabled>
                    </td>
                    <td>
                        <span class="display-value">{{ number_format($req->greige_fabric, 2) }} {{ $req->entry_type === 'woven' ? 'yds' : 'kg' }}</span>
                        <input type="number" step="0.01" name="rows[{{ $req->id }}][greige_fabric]" value="{{ $req->greige_fabric }}" class="form-control form-control-sm d-none" form="bulkForm" disabled>
                    </td>
                    <td>
                        <span class="display-value">{{ number_format($req->stock_yarn, 2) }} {{ $req->entry_type === 'woven' ? 'yds' : 'kg' }}</span>
                        <input type="number" step="0.001" name="rows[{{ $req->id }}][stock_yarn]" value="{{ $req->stock_yarn }}" class="form-control form-control-sm d-none" form="bulkForm" disabled>
                    </td>
                    <td>{{ $req->created_at ? \Carbon\Carbon::parse($req->created_at)->format('d-M-Y') : '' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="47" class="text-center">No requisitions found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    </div> <!-- /.table-responsive -->
                </div> <!-- /.card-body -->
                
                <!-- Pagination Footer -->
                @php
                    $from  = method_exists($requisitions, 'firstItem') ? ($requisitions->firstItem() ?? 0) : (count($requisitions) ? 1 : 0);
                    $to    = method_exists($requisitions, 'lastItem')  ? ($requisitions->lastItem() ?? count($requisitions)) : count($requisitions);
                    $total = method_exists($requisitions, 'total')     ? $requisitions->total() : count($requisitions);
                @endphp
                <div class="card-footer d-flex justify-content-between align-items-center py-2" style="background: transparent; border-top: 1px solid #e5e7eb;">
                    <div class="text-muted small mb-0" style="white-space: nowrap;">
                        Showing {{ $from }} to {{ $to }} of {{ $total }} entries
                    </div>
                    <div class="ms-auto">
                        {{ $requisitions->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div> <!-- /.card -->

    <!-- Bulk action buttons -->
        <div class="d-flex flex-wrap gap-2 mt-3 mb-3">
            <button type="button" id="edit-selected" class="btn btn-warning btn-sm">
                <i class="ti ti-edit me-1"></i> Edit
            </button>
            <button type="button" id="cancel-edit" class="btn btn-secondary btn-sm d-none">
                <i class="ti ti-x me-1"></i> Cancel
            </button>
            <button type="submit" class="btn btn-success btn-sm" form="bulkForm">
                <i class="ti ti-device-floppy me-1"></i> Save
            </button>
            <button type="button" id="delete-selected" class="btn btn-danger btn-sm">
                <i class="ti ti-trash me-1"></i> Delete
            </button>
            <button type="button" id="copy-selected" class="btn btn-info btn-sm">
                <i class="ti ti-copy me-1"></i> Copy
            </button>
            <button type="button" id="print-btn" class="btn btn-info btn-sm">
                <i class="ti ti-printer me-1"></i> Print
            </button>
        </div>


    <!-- Hidden form for bulk deletion -->
            <form id="bulkDeleteForm" action="{{ route('requisitions.knit-woven.bulk-delete') }}" method="POST" class="d-none">
                @csrf
                @method('DELETE')
            </form>
            {{-- Hidden form for bulk copying selected requisitions --}}
            <form id="bulkCopyForm" action="{{ route('requisitions.knit-woven.bulk-copy') }}" method="POST" class="d-none">
                @csrf
            </form>
    <style>
    /* Table styling for a clean, spreadsheet‑like display */
    #requisition-index-table {
        border-collapse: collapse;
        width: 100%;
        font-size: 12px;
        table-layout: auto;
    }
    /* Header styling */
    #requisition-index-table thead {
        position: sticky; /* Make the header sticky */
        top: 0; /* Stick to the top of the container */
        z-index: 100; /* Ensure it stays above scrolling content */
    }
    #requisition-index-table thead tr:first-child th {
        background-color: #eef2f5;
        font-weight: 600;
        border: 1px solid #e5e7eb;
        padding: 6px 8px;
        white-space: nowrap;
    }
    #requisition-index-table thead tr:nth-child(2) th {
        background-color: #f9f9f9;
        border: 1px solid #e5e7eb;
        border-top: none;
        padding: 4px 6px;
        white-space: nowrap;
    }
    /* Body cell styling */
    #requisition-index-table th, #requisition-index-table td {
        padding: 6px 8px;
        height: 32px;
        white-space: nowrap;
        border: 1px solid #e5e7eb;
        vertical-align: middle;
    }
    /* Zebra striping for body */
    #requisition-index-table tbody tr:nth-child(even) {
        background-color: #ffffff;
    }
    #requisition-index-table tbody tr:nth-child(odd) {
        background-color: #fdfdfd;
    }
    /* Filter inputs styling */
    #requisition-index-table .filter-input {
        border: none;
        border-bottom: 1px solid #cfd8dc;
        background-color: transparent;
        font-size: 10px;
        padding: 0 4px;
        min-width: 60px;
        width: 100%;
    }
    /* Editable input widths */
    #requisition-index-table input.form-control-sm {
        max-width: 90px;
        min-width: 60px;
    }
    /* Narrower widths for selection and ID columns */
    #requisition-index-table th:nth-child(1),
    #requisition-index-table td:nth-child(1) {
        width: 18px;
    }
    #requisition-index-table th:nth-child(2),
    #requisition-index-table td:nth-child(2) {
        width: 30px;
    }

    /* Hide the ID column (3rd column, index 2) but retain its structure for form submissions */
    #requisition-index-table th:nth-child(3),
    #requisition-index-table td:nth-child(3) {
        display: none;
    }

    /* Column View Button Styling */
    #column-view-btn {
        position: relative; /* Ensure z-index works */
        z-index: 1051; /* Make sure it's above other elements */
        cursor: pointer; /* Add pointer cursor for visual feedback */
    }
    #column-view-panel {
        z-index: 1051; /* Ensure it's above other elements */
        max-height: 300px; /* Set a max height for the panel */
        overflow-y: auto; /* Enable vertical scrolling for the panel */
    }
    .column-view-actions {
        display: flex;
        justify-content: space-between;
        gap: 0.5rem;
        margin-bottom: 0.5rem;
    }

    /* Table Responsive container for sticky header */
    .table-responsive {
        overflow-x: auto;
        overflow-y: auto; /* Enable vertical scrolling for the container */
        max-height: 70vh; /* Set a max height to enable vertical scrolling within the container */
        -webkit-overflow-scrolling: touch;
    }

    </style>

    <script>
    // Define matchCustom globally before any other scripts use it
    function matchCustom(params, data) {
        if (!params.term || $.trim(params.term) === '') {
            return data;
        }
        if (typeof data.text === 'undefined') {
            return null;
        }
        if (data.text.toLowerCase().indexOf(params.term.toLowerCase()) > -1) {
            return data;
        }
        return null;
    }

    // Initialize select2 on demand for inline edit rows
    function initSelect2(scope) {
        if (window.jQuery && jQuery.fn && jQuery.fn.select2) {
            jQuery(scope).find('select.form-select, select.form-select-sm').each(function(){
                const $el = jQuery(this);
                
                // Destroy existing instance
                if ($el.data('select2')) { 
                    $el.select2('destroy'); 
                }
                
                const isMultiple = $el.prop('multiple');
                const config = {
                    theme: 'bootstrap-5',
                    width: '100%',
                    placeholder: $el.attr('placeholder') || $el.data('placeholder') || 'Select',
                    allowClear: !$el.prop('required'),
                    minimumResultsForSearch: 0,  // Always show search
                    matcher: matchCustom,
                    dropdownParent: $el.closest('tr').length ? $el.closest('tr') : jQuery(document.body)
                };
                
                // Add limit for multi-select with specific class
                if (isMultiple && $el.hasClass('js-example-basic-multiple-limit')) {
                    config.maximumSelectionLength = 2;
                }
                
                $el.select2(config);
            });
        }
    }
    
    // Utility function to compute derived values for a given row when in edit mode.
    function computeIndexRow(row) {
        // Determine unit based on entry type: knit = kg, woven = yds
        const entryTypeInput = row.querySelector('input[name$="[entry_type]"]');
        const checkbox = row.querySelector('.row-select');
        const entryType = (entryTypeInput?.value || checkbox?.dataset.entryType || '').toLowerCase();
        const unit = entryType === 'woven' ? ' yds' : ' kg';
        const getValue = (field) => {
            const input = row.querySelector(`input[name$="[${field}]"]`);
            return input ? parseFloat(input.value) || 0 : 0;
        };
        // Pull both order quantity and quantity in pieces. Use quantity in pieces for most calculations,
        // but retain order quantity for FOB value computation.
        const orderQty = getValue('order_qty');
        const qtyPcs = getValue('quantity_pcs');
        const fobPrice = getValue('fob_price');
        const cutting = getValue('cutting_percentage');
        const cadCons = getValue('cad_consumption');
        const loss = getValue('process_loss_percentage');
        const feeding = getValue('feeding_percentage');
        const sample = getValue('sample_yarn');
        // Calculations
        const qtyWith = qtyPcs + (qtyPcs * (cutting / 100));
        const cadWithLoss = cadCons + (cadCons * (loss / 100));
        const feedingDecimal = feeding > 0 ? (feeding / 100) : 0;
        // '12' is a hardcoded value here, likely representing dozens or some other specific ratio.
        // You might want to verify this based on your business logic.
        const bulkYarn = (cadWithLoss / 12) * feedingDecimal * qtyWith;
        const totalReq = sample + bulkYarn;
            const fobValue = orderQty * fobPrice;
        // Utility to format numbers with thousand separators and fixed decimals
        const formatNumber = (num, decimals = 0) => {
            return num.toLocaleString(undefined, { minimumFractionDigits: decimals, maximumFractionDigits: decimals });
        };
        const cells = row.cells;
        /*
         * Column indices for computed fields on the knit yarn requisition index table.
         * The table begins with a checkbox (0), S/L (1) and a hidden ID (2). Following
         * these are Factory (3), Buyer (4), Brand (5), Season (6), Delivery Date (7),
         * Order Booking Date (8), RFI Date (9), Yarn Booking Date (10), No of Style (11),
         * Style (12), Order Type (13), Job No (14), Contract No (15), Dept (16),
         * Artwork (17), Item (18), Wash (19), Order Color (20), Fabric Type (21),
         * Fabrication (22), GSM (23), Parts (24), Yarn Type (25), Yarn Count (26),
         * Composition (27), Order Qty (28), FOB Price (29), FOB Value (30), Quantity Pcs (31), Cutting % (32),
         * Qty with % (33), CAD/CON (34), Process Loss % (35), CAD with Process Loss (36),
         * Feeding % (37), Sample Yarn (38), Bulk Yarn (39), Total Req Yarn (40), Greige (41),
         * Stock (42) and Entry Date (43).  When adjusting the table structure,
         * update these indices accordingly.
         */
        // FOB Value
            if (cells[30]) {
            const fobSpan = cells[30].querySelector('.display-value');
            const fobText = isNaN(fobValue) ? '' : formatNumber(fobValue, 2) + '$';
            if (fobSpan) {
                fobSpan.innerText = fobText;
            } else {
                cells[30].innerText = fobText;
            }
            const fobInput = row.querySelector('input[name$="[fob_value]"]');
            if (fobInput) fobInput.value = isNaN(fobValue) ? '' : fobValue.toFixed(3);
        }
        // Qty with percentage
        if (cells[33]) {
            const qtySpan = cells[33].querySelector('.display-value');
            const qtyText = isNaN(qtyWith) ? '' : formatNumber(Math.round(qtyWith));
            if (qtySpan) {
                qtySpan.innerText = qtyText;
            } else {
                cells[33].innerText = qtyText;
            }
            const qtyWithInput = row.querySelector('input[name$="[qty_with_percentage]"]');
            if (qtyWithInput) qtyWithInput.value = isNaN(qtyWith) ? '' : qtyWith.toFixed(3);
        }
        // CAD with process loss
        if (cells[36]) {
            const cadSpan = cells[36].querySelector('.display-value');
            const cadText = isNaN(cadWithLoss) ? '' : formatNumber(cadWithLoss, 3) + unit;
            if (cadSpan) {
                cadSpan.innerText = cadText;
            } else {
                cells[36].innerText = cadText;
            }
            const cadWithInput = row.querySelector('input[name$="[cad_with_process_loss]"]');
            if (cadWithInput) cadWithInput.value = isNaN(cadWithLoss) ? '' : cadWithLoss.toFixed(3);
        }
        // Bulk yarn
        if (cells[39]) {
            const bulkSpan = cells[39].querySelector('.display-value');
            const bulkText = isNaN(bulkYarn) ? '' : formatNumber(bulkYarn, 0) + unit;
            if (bulkSpan) {
                bulkSpan.innerText = bulkText;
            } else {
                cells[39].innerText = bulkText;
            }
            const bulkInput = row.querySelector('input[name$="[bulk_yarn]"]');
            if (bulkInput) bulkInput.value = isNaN(bulkYarn) ? '' : bulkYarn.toFixed(3);
        }
        // Total required yarn
        if (cells[40]) {
            const totalSpan = cells[40].querySelector('.display-value');
            const totalText = isNaN(totalReq) ? '' : formatNumber(totalReq, 0) + unit;
            if (totalSpan) {
                totalSpan.innerText = totalText;
            } else {
                cells[40].innerText = totalText;
            }
            const totalReqInput = row.querySelector('input[name$="[total_req_yarn]"]');
            if (totalReqInput) totalReqInput.value = isNaN(totalReq) ? '' : totalReq.toFixed(3);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const inputs = document.querySelectorAll('.filter-input');
        const table = document.getElementById('requisition-index-table');
        const tbodyRows = table.querySelectorAll('tbody tr');
        // Filter logic removed - no auto filtering on table header inputs

        // Handle select-all checkbox
        const selectAllCb = document.getElementById('select-all');
        if (selectAllCb) {
            selectAllCb.addEventListener('change', function() {
                const checked = this.checked;
                document.querySelectorAll('.row-select').forEach(function(cb) {
                    cb.checked = checked;
                });
            });
        }

        // Edit selected: reveal inputs and attach computation
        const editBtn = document.getElementById('edit-selected');
        const cancelBtn = document.getElementById('cancel-edit');
        
        // Single row edit button
        document.querySelectorAll('.edit-single-btn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const row = this.closest('tr');
                if (row) {
                    // Check the checkbox for this row
                    const checkbox = row.querySelector('.row-select');
                    if (checkbox) checkbox.checked = true;
                    
                    // Trigger bulk edit for this single row
                    row.classList.add('table-warning');
                    row.querySelectorAll('.display-value').forEach(function(span) {
                        span.classList.add('d-none');
                    });
                        row.querySelectorAll('[form="bulkForm"]').forEach(function(elem) {
                        elem.classList.remove('d-none');
                        elem.removeAttribute('disabled');
                        elem.removeAttribute('readonly');
                            if (elem.tagName.toLowerCase() === 'input') {
                            elem.addEventListener('input', function() {
                                computeIndexRow(row);
                            });
                            } else if (elem.tagName.toLowerCase() === 'select') {
                                elem.addEventListener('change', function() {
                                    computeIndexRow(row);
                                });
                        }
                    });
                    initSelect2(row);
                    computeIndexRow(row);
                    
                    // Show cancel and hide bulk edit button
                    if (cancelBtn) cancelBtn.classList.remove('d-none');
                    if (editBtn) editBtn.classList.add('d-none');
                }
            });
        });
        
        // View button - open show page
                document.querySelectorAll('.view-btn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const id = this.dataset.id;
                window.location.href = `/apps/requisitions/knit-woven/${id}`;
            });
        });
        
        if (editBtn) {
            editBtn.addEventListener('click', function() {
                const selectedRows = document.querySelectorAll('.row-select:checked');
                selectedRows.forEach(function(cb) {
                    const row = cb.closest('tr');
                    if (row) {
                        row.classList.add('table-warning');
                        // Hide display spans and show input/select fields
                        row.querySelectorAll('.display-value').forEach(function(span) {
                            span.classList.add('d-none');
                        });
                            row.querySelectorAll('[form="bulkForm"]').forEach(function(elem) {
                            elem.classList.remove('d-none');
                            elem.removeAttribute('disabled');
                            elem.removeAttribute('readonly');
                            // Attach input/change events to recalc values for numeric inputs and selects
                            if (elem.tagName.toLowerCase() === 'input') {
                                elem.addEventListener('input', function() {
                                    computeIndexRow(row);
                                });
                            }
                            if (elem.tagName.toLowerCase() === 'select') {
                                elem.addEventListener('change', function() {
                                    computeIndexRow(row);
                                });
                            }
                        });
                        // Initialise select2 for newly displayed selects
                        initSelect2(row);
                        // Compute initial values in case user immediately saves without editing
                        computeIndexRow(row);
                    }
                });
                if (selectedRows.length > 0) {
                    // Show cancel button and hide edit button
                    if (cancelBtn) cancelBtn.classList.remove('d-none');
                    editBtn.classList.add('d-none');
                }
            });
        }
        // Cancel edit: reload the page to discard unsaved changes
        if (cancelBtn) {
            cancelBtn.addEventListener('click', function() {
                window.location.reload();
            });
        }

        // Delete selected: gather ids and submit hidden form
        const deleteBtn = document.getElementById('delete-selected');
        const deleteForm = document.getElementById('bulkDeleteForm');
        if (deleteBtn && deleteForm) {
            deleteBtn.addEventListener('click', function() {
                const selectedCheckboxes = document.querySelectorAll('.row-select:checked');
                if (selectedCheckboxes.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'No Selection',
                        text: 'Please select at least one requisition to delete.',
                        timer: 2500,
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        width: '380px'
                    });
                    return;
                }
                Swal.fire({
                    title: 'Delete Selected?',
                    text: 'Are you sure you want to delete the selected requisitions?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, Delete',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    width: '420px'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Clear any existing inputs
                        deleteForm.querySelectorAll('input[name="ids[]"], input[name="types[]"]').forEach(function(inp) {
                            inp.remove();
                        });
                        // Append new hidden inputs for each selected id and type
                        selectedCheckboxes.forEach(function(cb) {
                            const hiddenId = document.createElement('input');
                            hiddenId.type = 'hidden';
                            hiddenId.name = 'ids[]';
                            hiddenId.value = cb.value;
                            deleteForm.appendChild(hiddenId);
                            const hiddenType = document.createElement('input');
                            hiddenType.type = 'hidden';
                            hiddenType.name = 'types[]';
                            hiddenType.value = cb.dataset.entryType;
                            deleteForm.appendChild(hiddenType);
                        });
                        deleteForm.submit();
                    }
                });
            });
        }

        // Copy selected: gather ids and submit hidden copy form
        const copyBtn  = document.getElementById('copy-selected');
        const copyForm = document.getElementById('bulkCopyForm');
        if (copyBtn && copyForm) {
            copyBtn.addEventListener('click', function() {
                const selectedCheckboxes = document.querySelectorAll('.row-select:checked');
                if (selectedCheckboxes.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'No Selection',
                        text: 'Please select at least one requisition to copy.',
                        timer: 2500,
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        width: '380px'
                    });
                    return;
                }
                Swal.fire({
                    title: 'Copy Selected?',
                    text: 'Do you want to create duplicate copies of the selected requisitions?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, Copy',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: '#0d6efd',
                    cancelButtonColor: '#6c757d',
                    width: '420px'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Clear existing inputs
                        copyForm.querySelectorAll('input[name="ids[]"], input[name="types[]"]').forEach(function(inp) {
                            inp.remove();
                        });
                        // Append selected ids and types as hidden inputs
                        selectedCheckboxes.forEach(function(cb) {
                            const hiddenId = document.createElement('input');
                            hiddenId.type  = 'hidden';
                            hiddenId.name  = 'ids[]';
                            hiddenId.value = cb.value;
                            copyForm.appendChild(hiddenId);
                            const hiddenType = document.createElement('input');
                            hiddenType.type  = 'hidden';
                            hiddenType.name  = 'types[]';
                            hiddenType.value = cb.dataset.entryType;
                            copyForm.appendChild(hiddenType);
                        });
                        copyForm.submit();
                    }
                });
            });
        }
    });
    </script>

    <!-- Column view toggle script: allows users to show/hide table columns via a custom panel. -->
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const columnBtn = document.getElementById('column-view-btn');
        const panel = document.getElementById('column-view-panel');
        const columnCheckboxesDiv = document.getElementById('columnCheckboxes');
        const table = document.getElementById('requisition-index-table');
        const headerRow = table.querySelector('thead tr:first-child'); // First header row
        const filterRow = table.querySelector('thead tr:nth-child(2)'); // Second header row (filter inputs)

        // Default visible column titles based on the current table headers
        // These are the columns that will be visible by default when the page loads.
        const defaultVisibleColumnsTitles = [
            'S/L', 'Style', 'CAD', 'Item', 'Artwork', 'Order Color', 'Fabric Type', 'Fabrication',
            'GSM', 'Parts', 'Yarn Count', 'Composition', 'Order Qty', 'Cutting %', 'CAD/CON',
            'Process Loss %', 'CAD with Process Loss', 'Feeding %', 'Sample Yarn',
            'Bulk Yarn', 'Total Req Yarn'
        ];

        /**
         * Adds the d-none class to hide a column.
         * Works for the main header, filter header, and body cells.
         * @param {number} idx - The index of the column.
         */
        function hideColumn(idx) {
            if (headerRow.children[idx]) headerRow.children[idx].classList.add('d-none');
            if (filterRow && filterRow.children[idx]) filterRow.children[idx].classList.add('d-none');
            table.querySelectorAll('tbody tr').forEach(row => {
                if (row.children[idx]) row.children[idx].classList.add('d-none');
            });
        }

        /**
         * Removes the d-none class to show a column.
         * Works for the main header, filter header, and body cells.
         * @param {number} idx - The index of the column.
         */
        function showColumn(idx) {
            if (headerRow.children[idx]) headerRow.children[idx].classList.remove('d-none');
            if (filterRow && filterRow.children[idx]) filterRow.children[idx].classList.remove('d-none');
            table.querySelectorAll('tbody tr').forEach(row => {
                if (row.children[idx]) row.children[idx].classList.remove('d-none');
            });
        }

        /**
         * Builds the column selector panel.
         * Creates a checkbox for each column header.
         */
        function buildColumnToggleMenu() {
            columnCheckboxesDiv.innerHTML = ''; // Clear previous checkboxes
            const columns = headerRow.children;

            // Start from index 0 to include the checkbox column if needed, but skip ID (index 2)
            for (let i = 0; i < columns.length; i++) {
                const th = columns[i];
                const text = th.innerText.trim();

                // Skip the hidden ID column (index 2) and empty headers
                if (i === 2 || text === '') {
                    continue;
                }

                const listItem = document.createElement('li');
                const formCheckDiv = document.createElement('div');
                formCheckDiv.classList.add('form-check', 'px-3');

                const checkbox = document.createElement('input');
                checkbox.type = 'checkbox';
                checkbox.classList.add('form-check-input', 'column-toggle-checkbox');
                checkbox.id = `toggle-column-${i}`;
                checkbox.dataset.index = i; // Store column index

                // Set initial checked state based on current visibility
                checkbox.checked = !th.classList.contains('d-none');

                const label = document.createElement('label');
                label.classList.add('form-check-label');
                label.htmlFor = `toggle-column-${i}`;
                label.textContent = text;

                formCheckDiv.appendChild(checkbox);
                formCheckDiv.appendChild(label);
                listItem.appendChild(formCheckDiv);
                columnCheckboxesDiv.appendChild(listItem);

                // Add event listener for each checkbox
                checkbox.addEventListener('change', function () {
                    const index = parseInt(this.dataset.index);
                    if (this.checked) {
                        showColumn(index);
                    } else {
                        hideColumn(index);
                    }
                });
            }
        }

        // Apply initial column visibility based on defaultVisibleColumnsTitles
        function applyInitialColumnVisibility() {
            const allColumnHeaders = Array.from(headerRow.children);
            const visibleColumnTitlesSet = new Set(defaultVisibleColumnsTitles);

            // Iterate through all columns and set visibility
            allColumnHeaders.forEach((th, index) => {
                const columnTitle = th.innerText.trim();
                if (index === 0) { // Always show the checkbox column
                    showColumn(index);
                } else if (index === 2) { // Always hide the ID column
                    hideColumn(index);
                } else if (visibleColumnTitlesSet.has(columnTitle)) {
                    showColumn(index);
                } else {
                    hideColumn(index);
                }
            });
        }

        // Event listener for "Select All" button
        const selectAllBtn = document.getElementById('selectAllColumns');
        if (selectAllBtn) {
            selectAllBtn.addEventListener('click', function () {
                document.querySelectorAll('.column-toggle-checkbox').forEach(cb => {
                    if (!cb.checked) {
                        cb.checked = true;
                        showColumn(parseInt(cb.dataset.index));
                    }
                });
            });
        }

        // Event listener for "Clear All" button
        const clearAllBtn = document.getElementById('clearAllColumns');
        if (clearAllBtn) {
            clearAllBtn.addEventListener('click', function () {
                document.querySelectorAll('.column-toggle-checkbox').forEach(cb => {
                    if (cb.checked) {
                        cb.checked = false;
                        hideColumn(parseInt(cb.dataset.index));
                    }
                });
            });
        }

        // Event listener for the main "Column View" button
        if (columnBtn) {
            columnBtn.addEventListener('click', function (e) {
                e.stopPropagation(); // Prevent document click from immediately closing the panel

                if (panel.classList.contains('d-none')) {
                    // Ensure panel is built and visible for accurate width calculation
                    buildColumnToggleMenu();
                    panel.style.visibility = 'hidden';
                    panel.classList.remove('d-none');
                    panel.style.display = 'block'; // Temporarily display to get offsetWidth

                    const rect = columnBtn.getBoundingClientRect();
                    const panelWidth = panel.offsetWidth;
                    const viewportWidth = window.innerWidth || document.documentElement.clientWidth;

                    let calculatedLeft = rect.left; // Use rect.left directly as panel is fixed position

                    // Adjust position if panel goes off-screen to the right
                    if (calculatedLeft + panelWidth > viewportWidth) {
                        calculatedLeft = viewportWidth - panelWidth - 10; // 10px padding from right edge
                        if (calculatedLeft < 0) calculatedLeft = 0; // Prevent going off-screen to the left
                    }

                    panel.style.top = (rect.bottom + window.scrollY) + 'px'; // Add scrollY for fixed positioning
                    panel.style.left = calculatedLeft + 'px';

                    // Make panel fully visible
                    panel.style.visibility = 'visible';
                    panel.style.display = 'block';
                } else {
                    panel.classList.add('d-none');
                    panel.style.display = 'none'; // Hide completely
                }
            });
        }

        // Close panel when clicking outside of it
        document.addEventListener('click', function (ev) {
            if (panel && columnBtn && !panel.contains(ev.target) && ev.target !== columnBtn) {
                panel.classList.add('d-none');
                panel.style.display = 'none'; // Hide completely
            }
        });

        // Initialize on DOMContentLoaded
        applyInitialColumnVisibility(); // Set initial visibility first
        // buildColumnToggleMenu() is now called when the button is clicked to ensure fresh state
    });
    </script>

        </div> <!-- /.col-xxl-12 -->
    </div> <!-- /.row -->
    
@endsection

@section('scripts')
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Select2 JS - Load after jQuery -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.full.min.js"></script>
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // SweetAlert notifications
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: "{{ session('success') }}",
                showConfirmButton: true,
                timer: 3000,
                timerProgressBar: true,
                width: '400px',
                toast: true,
                position: 'top-end'
            });
        @endif
        
        @if(session('warning'))
            Swal.fire({
                icon: 'warning',
                title: 'Warning!',
                text: "{{ session('warning') }}",
                showConfirmButton: true,
                timer: 3000,
                timerProgressBar: true,
                width: '400px',
                toast: true,
                position: 'top-end'
            });
        @endif
        
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: "{{ session('error') }}",
                showConfirmButton: true,
                timer: 3000,
                timerProgressBar: true,
                width: '400px',
                toast: true,
                position: 'top-end'
            });
        @endif
    </script>
    
    <script>
    // Initialize Select2 immediately - jQuery and Select2 are both loaded at this point
    (function() {
        console.log('🔍 Initializing Select2...');
        console.log('jQuery available:', typeof jQuery !== 'undefined');
        console.log('Select2 available:', typeof jQuery !== 'undefined' && typeof jQuery.fn.select2 !== 'undefined');
        
        if (typeof jQuery === 'undefined' || typeof jQuery.fn.select2 === 'undefined') {
            console.error('❌ Required libraries not loaded!');
            return;
        }
        
        // Global matcher function for case-insensitive search
        function matchCustom(params, data) {
            if (jQuery.trim(params.term) === '') {
                return data;
            }
            if (typeof data.text === 'undefined') {
                return null;
            }
            if (data.text.toLowerCase().indexOf(params.term.toLowerCase()) > -1) {
                return data;
            }
            return null;
        }
        
        // Initialize Select2 ONLY on filter form select elements (not per_page)
        jQuery('#filterForm select').each(function() {
            const $select = jQuery(this);
            
            // Skip if already initialized
            if ($select.data('select2')) {
                console.log('🔄 Destroying existing Select2 for:', $select.attr('id'));
                $select.select2('destroy');
            }
            
            const isMultiple = $select.prop('multiple');
            
            console.log('✅ Initializing Select2 for:', $select.attr('id'), 'Multiple:', isMultiple);
            console.log('Selected options count:', $select.find('option:selected').length);
            
            $select.select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: isMultiple ? 'Select multiple...' : ($select.attr('placeholder') || 'Select...'),
                allowClear: true,
                minimumResultsForSearch: 0,  // Always show search box
                closeOnSelect: !isMultiple,  // Keep open for multi-select, close for single
                matcher: matchCustom,
                language: {
                    noResults: function() {
                        return "No results found";
                    },
                    searching: function() {
                        return "Searching...";
                    }
                }
            });
            
            // Prevent auto-submit on change
            $select.off('change.select2');
            $select.off('select2:select');
            $select.off('select2:unselect');
            
            // Trigger change to ensure selected values are displayed
            $select.trigger('change');
        });
        
        console.log('✅ Select2 initialized on', jQuery('#filterForm select').length, 'filter select elements');
        
        // Prevent any form auto-submit for filter selects and dates
        jQuery('#filterForm select, #filterForm input[type="date"]').off('change');
        
        // Per Page select - normal select without Select2, auto-submit on change
        jQuery('#per_page').on('change', function() {
            jQuery('#filterForm').submit();
        });
        
        // Entry type select - auto-submit on change
        jQuery('#entry_type_select').on('change', function() {
            jQuery('#entry_type_hidden').val(jQuery(this).val());
            jQuery('#filterForm').submit();
        });
        
        // Auto-submit removed for filters - user must click Filter button
        
        // Table column filtering functionality
        function initializeTableFiltering() {
            const table = document.getElementById('requisition-index-table');
            const filterInputs = document.querySelectorAll('.filter-input');
            
            filterInputs.forEach(input => {
                input.addEventListener('keyup', function() {
                    const columnIndex = parseInt(this.getAttribute('data-column'));
                    const filterValue = this.value.toLowerCase();
                    const tableBodyFilter = table.querySelector('tbody');
                    const rows = tableBodyFilter.querySelectorAll('tr');
                    
                    rows.forEach(row => {
                        const cell = row.cells[columnIndex];
                        if (cell) {
                            const cellText = cell.textContent.toLowerCase();
                            const shouldShow = cellText.includes(filterValue);
                            
                            if (shouldShow || filterValue === '') {
                                row.style.display = '';
                            } else {
                                row.style.display = 'none';
                            }
                        }
                    });
                    
                    // Update row count
                    updateRowCount();
                });
            });
        }
        
        // Update visible row count
        function updateRowCount() {
            const tableBodyCount = document.querySelector('#requisition-index-table tbody');
            const allRows = tableBodyCount.querySelectorAll('tr');
            const visibleRows = tableBodyCount.querySelectorAll('tr:not([style*="display: none"])');
            
            // Update pagination info
            const paginationInfo = document.querySelector('.text-muted.small.mb-0');
            if (paginationInfo) {
                const total = allRows.length;
                const visible = visibleRows.length;
                const activeFilters = document.querySelectorAll('.filter-input[value]:not([value=""])').length;
                
                let infoText = `Showing ${visible} of ${total} entries`;
                if (activeFilters > 0) {
                    infoText += ` (${activeFilters} filters active)`;
                }
                infoText += ` <span class="badge bg-info ms-2">Total DB: {{ isset($allRequisitions) ? $allRequisitions->count() : 0 }}</span>`;
                
                paginationInfo.innerHTML = infoText;
            }
            
            // Show/hide "no results" message
            const tableBodyMsg = document.querySelector('#requisition-index-table tbody');
            const visibleRowsCount = tableBodyMsg.querySelectorAll('tr:not([style*="display: none"])').length;
            
            let noResultsRow = tableBodyMsg.querySelector('.no-results-row');
            if (visibleRowsCount === 0) {
                if (!noResultsRow) {
                    noResultsRow = document.createElement('tr');
                    noResultsRow.className = 'no-results-row';
                    noResultsRow.innerHTML = `<td colspan="47" class="text-center text-muted py-3"><i class="ti ti-search-off me-2"></i>No matching records found</td>`;
                    tableBodyMsg.appendChild(noResultsRow);
                }
            } else {
                if (noResultsRow) {
                    noResultsRow.remove();
                }
            }
        }
        
        // Clear all filters
        function clearAllFilters() {
            document.querySelectorAll('.filter-input').forEach(input => {
                input.value = '';
            });
            
            // Show all rows
            document.querySelectorAll('#requisition-index-table tbody tr:not(.no-results-row)').forEach(row => {
                row.style.display = '';
            });
            
            // Remove no results message if exists
            const noResultsRow = document.querySelector('.no-results-row');
            if (noResultsRow) {
                noResultsRow.remove();
            }
            
            updateRowCount();
        }
        
        // Initialize table filtering when page loads
        initializeTableFiltering();
        
        // Print button functionality
        jQuery('#print-btn').on('click', function() {
            const filterData = jQuery('#filterForm').serialize();
            
            // Get visible columns from table
            const visibleColumns = [];
            jQuery('#requisition-index-table thead tr:first th').each(function(index) {
                if (jQuery(this).is(':visible')) {
                    visibleColumns.push(index);
                }
            });
            
            // Create URL with filters and visible columns
            let printUrl = "{{ route('requisitions.knit-woven.print') }}?" + filterData;
            if (visibleColumns.length > 0) {
                printUrl += '&visible_columns=' + encodeURIComponent(JSON.stringify(visibleColumns));
            }
            
            window.open(printUrl, '_blank');
        });
        
        // Add clear filters button functionality
        const clearFiltersBtn = document.createElement('button');
        clearFiltersBtn.innerHTML = '<i class="ti ti-filter-off me-1"></i> Clear Table Filters';
        clearFiltersBtn.className = 'btn btn-outline-secondary btn-sm ms-2';
        clearFiltersBtn.type = 'button';
        clearFiltersBtn.onclick = clearAllFilters;
        
        // Add clear button next to column view button
        const columnViewBtn = document.querySelector('[data-bs-target="#columnModal"]');
        if (columnViewBtn && columnViewBtn.parentNode) {
            columnViewBtn.parentNode.insertBefore(clearFiltersBtn, columnViewBtn.nextSibling);
        }
    })();
    </script>
@endsection

