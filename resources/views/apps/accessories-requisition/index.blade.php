@extends('layouts.vertical', ['title' => 'Accessories Requisitions'])

@section('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<style>
            /* -------------------------------------- */
            /* Select2 (Bootstrap 5) Global Small Size */
            /* -------------------------------------- */

            .select2-container--bootstrap-5 .select2-selection,
            .select2-container--bootstrap-5 .select2-dropdown,
            .select2-container--bootstrap-5 .select2-results__option,
            .select2-container--bootstrap-5 .select2-search__field {
                font-size: 0.60rem !important;
            }

            /* Dropdown Search Always Visible */
            .select2-container--bootstrap-5 .select2-dropdown .select2-search,
            .select2-container--bootstrap-5 .select2-search--dropdown .select2-search__field {
                display: block !important;
                width: 100% !important;
            }

            /* Single Select Size */
            .select2-container--bootstrap-5 .select2-selection {
                min-height: calc(1.5em + 0.25rem + 2px) !important;
            }

            .select2-container--bootstrap-5 .select2-selection__rendered {
                line-height: calc(1.5em + 0.25rem) !important;
                padding: 0.125rem 0.375rem !important;
            }

            /* Multiple Select Horizontal Scroll */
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
            .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice {
                font-size: 0.60rem !important;
                padding: 0.1rem 0.3rem !important;
            }

            .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice__remove {
                font-size: 0.60rem !important;
            }

            /* Hide Dropdown Arrow */
            .select2-container--bootstrap-5 .select2-selection__arrow {
                display: none !important;
            }

            /* Single Select Right Padding Fix */
            .select2-container--bootstrap-5 .select2-selection--single {
                padding-right: 0.375rem !important;
            }
            


            /* ------------------------------------------------------- */
            /* HEIGHT INCREASE FOR SPECIFIC FILTER SELECT2 INPUTS      */
            /* ------------------------------------------------------- */

            #factory_filter + .select2-container--bootstrap-5 .select2-selection,
            #buyer_filter + .select2-container--bootstrap-5 .select2-selection,
            #brand_filter + .select2-container--bootstrap-5 .select2-selection,
            #style_filter + .select2-container--bootstrap-5 .select2-selection,
            #accessories_item_filter + .select2-container--bootstrap-5 .select2-selection,
            #supplier_filter + .select2-container--bootstrap-5 .select2-selection {
                min-height: calc(2.8em + 0.55rem + 2px) !important; /* bigger height */
                padding-top: 0.32rem !important;
                padding-bottom: 0.32rem !important;
            }

            #factory_filter + .select2-container--bootstrap-5 .select2-selection__rendered,
            #buyer_filter + .select2-container--bootstrap-5 .select2-selection__rendered,
            #brand_filter + .select2-container--bootstrap-5 .select2-selection__rendered,
            #style_filter + .select2-container--bootstrap-5 .select2-selection__rendered,
            #accessories_item_filter + .select2-container--bootstrap-5 .select2-selection__rendered,
            #supplier_filter + .select2-container--bootstrap-5 .select2-selection__rendered {
                line-height: 0.80rem !important; /* perfect alignment */
            }


            /* -------------------------------------- */
            /* Utility Classes + Table Sticky Header  */
            /* -------------------------------------- */

            .bg-purple { background-color: #6f42c1 !important; }
            .avatar-sm { height: 3rem; width: 3rem; }
            .avatar-title { display: flex; align-items: center; justify-content: center; height: 100%; width: 100%; }
            .display-6 { font-size: 1.25rem; }

            .table-responsive {
                overflow-x: auto;
                overflow-y: auto;
                max-height: 70vh;
                -webkit-overflow-scrolling: touch;
            }

            .sticky-header thead {
                position: sticky;
                top: 0;
                z-index: 100;
            }

                .sticky-header th,
                .sticky-header td { 
            font-size: 0.70rem !important;
            }

            /* Table styling for a clean, spreadsheet‑like display */
            #accessories-index-table {
                border-collapse: collapse;
                width: auto;
                min-width: 2000px;
                font-size: 12px;
                table-layout: fixed;
            }
            #accessories-index-table th,
            #accessories-index-table td {
                border: 1px solid #e5e7eb;
                padding: 4px 6px;
                vertical-align: middle;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            #accessories-index-table input,
            #accessories-index-table select {
                width: 100%;
                max-width: 100%;
                min-width: 40px;
            }

            /* ===== Fixed column widths (Accessories Index) ===== */
            #accessories-index-table th:nth-child(1),
            #accessories-index-table td:nth-child(1){ width: 40px; }   /* Checkbox */

            #accessories-index-table th:nth-child(2),
            #accessories-index-table td:nth-child(2){ width: 40px; }   /* S/L */

            #accessories-index-table th:nth-child(3),
            #accessories-index-table td:nth-child(3){ width: 140px; }  /* Factory */
            #accessories-index-table th:nth-child(4),
            #accessories-index-table td:nth-child(4){ width: 140px; }  /* Buyer */
            #accessories-index-table th:nth-child(5),
            #accessories-index-table td:nth-child(5){ width: 140px; }  /* Brand */
            #accessories-index-table th:nth-child(6),
            #accessories-index-table td:nth-child(6){ width: 140px; }  /* Season */

            #accessories-index-table th:nth-child(7),
            #accessories-index-table td:nth-child(7){ width: 120px; }  /* Style */
            #accessories-index-table th:nth-child(8),
            #accessories-index-table td:nth-child(8){ width: 120px; }  /* JOB List */
            #accessories-index-table th:nth-child(9),
            #accessories-index-table td:nth-child(9){ width: 160px; }  /* Fabrication */

            #accessories-index-table th:nth-child(10),
            #accessories-index-table td:nth-child(10){ width: 140px; }  /* Ord Rcvd date */
            #accessories-index-table th:nth-child(11),
            #accessories-index-table td:nth-child(11){ width: 140px; } /* Delivery Date */

            #accessories-index-table th:nth-child(12),
            #accessories-index-table td:nth-child(12){ width: 150px; } /* Images */

            #accessories-index-table th:nth-child(13),
            #accessories-index-table td:nth-child(13){ width: 120px; } /* Ticket Qty */
            #accessories-index-table th:nth-child(14),
            #accessories-index-table td:nth-child(14){ width: 120px; } /* Pac */

            #accessories-index-table th:nth-child(15),
            #accessories-index-table td:nth-child(15){ width: 140px; } /* Order Quantity */
            #accessories-index-table th:nth-child(16),
            #accessories-index-table td:nth-child(16){ width: 140px; } /* Extra Purchase % */
            #accessories-index-table th:nth-child(17),
            #accessories-index-table td:nth-child(17){ width: 160px; } /* Order Qty With (%) */

            #accessories-index-table th:nth-child(18),
            #accessories-index-table td:nth-child(18){ width: 160px; } /* Garment FOB Price */
            #accessories-index-table th:nth-child(19),
            #accessories-index-table td:nth-child(19){ width: 170px; } /* Total Garment Value $ */

            #accessories-index-table th:nth-child(20),
            #accessories-index-table td:nth-child(20){ width: 160px; } /* Accessories Item */
            #accessories-index-table th:nth-child(21),
            #accessories-index-table td:nth-child(21){ width: 160px; } /* Acc. Name */
            #accessories-index-table th:nth-child(22),
            #accessories-index-table td:nth-child(22){ width: 160px; } /* Supplier */

            #accessories-index-table th:nth-child(23),
            #accessories-index-table td:nth-child(23){ width: 170px; } /* Buyer Nominated or Not */

            #accessories-index-table th:nth-child(24),
            #accessories-index-table td:nth-child(24){ width: 170px; } /* Cost Per Pcs Garment */
            #accessories-index-table th:nth-child(25),
            #accessories-index-table td:nth-child(25){ width: 170px; } /* Cost Per DZN Garments */

            #accessories-index-table th:nth-child(26),
            #accessories-index-table td:nth-child(26){ width: 140px; } /* Acc Value */
            #accessories-index-table th:nth-child(27),
            #accessories-index-table td:nth-child(27){ width: 180px; } /* Accessories Cost (%) From Order Value */

            #accessories-index-table th:nth-child(28),
            #accessories-index-table td:nth-child(28){ width: 170px; } /* Rate for Accessories item $ */
            #accessories-index-table th:nth-child(29),
            #accessories-index-table td:nth-child(29){ width: 120px; } /* Unit */

            #accessories-index-table th:nth-child(30),
            #accessories-index-table td:nth-child(30){ width: 200px; } /* Remarks */

            #accessories-index-table th:nth-child(31),
            #accessories-index-table td:nth-child(31){ width: 140px; }  /* Entry Date */
</style>
@endsection
@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Accessories', 'title' => 'Accessories Requisitions'])
    {{-- Summary Cards --}}
    <div class="row mb-3 g-3">
        <div class="col-xl-2 col-md-4 col-7">
            <div class="card" style="background:#22c55e;color:#fff;">
                <div class="card-body d-flex align-items-center justify-content-between p-3">
                    <div>
                        <div class="fw-bold">TTL No of Style</div>
                        <div class="fs-5" id="total-styles">{{ $totalStyles ?? 0 }}</div>
                    </div>
                    <div class="avatar-sm"><span class="avatar-title bg-white bg-opacity-10 rounded"><i class="ti ti-shirt display-6"></i></span></div>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-7">
            <div class="card" style="background:#14b8a6;color:#fff;">
                <div class="card-body d-flex align-items-center justify-content-between p-3">
                    <div>
                        <div class="fw-bold">TTL Order Qty</div>
                        <div class="fs-5" id="total-order-qty">{{ number_format($totalOrderQty ?? 0) }} Pcs</div>
                    </div>
                    <div class="avatar-sm"><span class="avatar-title bg-white bg-opacity-10 rounded"><i class="ti ti-package display-6"></i></span></div>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-7">
            <div class="card" style="background:#fbbf24;color:#fff;">
                <div class="card-body d-flex align-items-center justify-content-between p-3">
                    <div>
                        <div class="fw-bold">TTL Order Qty With %</div>
                        <div class="fs-5" id="total-order-qty-with-percentage">{{ number_format($totalOrderQtyWithPercentage ?? 0) }} Pcs</div>
                    </div>
                    <div class="avatar-sm"><span class="avatar-title bg-white bg-opacity-10 rounded"><i class="ti ti-currency-dollar display-6"></i></span></div>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-7">
            <div class="card" style="background:#06b6d4;color:#fff;">
                <div class="card-body d-flex align-items-center justify-content-between p-3">
                    <div>
                        <div class="fw-bold">TTL Garment FOB Price</div>
                        <div class="fs-5" id="total-garment-fob-price">${{ number_format($totalGarmentFOBPrice ?? 0, 2) }}</div>
                    </div>
                    <div class="avatar-sm"><span class="avatar-title bg-white bg-opacity-10 rounded"><i class="ti ti-needle-thread display-6"></i></span></div>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-7">
            <div class="card" style="background:#a78bfa;color:#fff;">
                <div class="card-body d-flex align-items-center justify-content-between p-3">
                    <div>
                        <div class="fw-bold">TTL Total G Value $</div>
                        <div class="fs-5" id="total-garment-value">${{ number_format($totalGarmentValue ?? 0, 2) }}</div>
                    </div>
                    <div class="avatar-sm"><span class="avatar-title bg-white bg-opacity-10 rounded"><i class="ti ti-archive display-6"></i></span></div>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-7">
            <div class="card" style="background:#334155;color:#fff;">
                <div class="card-body d-flex align-items-center justify-content-between p-3">
                    <div>
                        <div class="fw-bold">TTL Cost Per Pcs</div>
                        <div class="fs-5" id="total-cost-per-pcs">${{ number_format($totalCostPerPcs ?? 0, 2) }}</div>
                    </div>
                    <div class="avatar-sm"><span class="avatar-title bg-white bg-opacity-10 rounded"><i class="ti ti-sum display-6"></i></span></div>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-7">
            <div class="card" style="background: #a786a7;color:#fff;">
                <div class="card-body d-flex align-items-center justify-content-between p-3">
                    <div>
                        <div class="fw-bold">TTL Acc Value</div>
                        <div class="fs-5" id="total-acc-value">${{ number_format($totalAccValue ?? 0, 2) }}</div>
                    </div>
                    <div class="avatar-sm"><span class="avatar-title bg-white bg-opacity-10 rounded"><i class="ti ti-calculator display-6"></i></span></div>
                </div>
            </div>
        </div>
    </div>
    {{-- Filter UI --}}
    <div class="card p-3 mb-3">
        <form id="filterForm" method="GET" action="{{ route('accessoriesrequisition.requisitions.index') }}">
            <div class="row g-3 mb-2">
                <div class="col-lg-2 col-md-4 col-6">
                    <label class="form-label">Factory</label>
                    <select name="factory_id[]" id="factory_filter" class="form-select" multiple>
                        @foreach($factories as $factory)
                            <option value="{{ $factory->id }}" {{ in_array($factory->id, (array)request('factory_id', [])) ? 'selected' : '' }}>{{ $factory->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <label class="form-label">Buyer</label>
                    <select name="buyer_id[]" id="buyer_filter" class="form-select" multiple>
                        @foreach($buyers as $b)
                            <option value="{{ $b->id }}" {{ in_array($b->id, (array)request('buyer_id', [])) ? 'selected' : '' }}>{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <label class="form-label">Brand</label>
                    <select name="brand_id[]" id="brand_filter" class="form-select" multiple>
                        @foreach($brands as $b)
                            <option value="{{ $b->id }}" {{ in_array($b->id, (array)request('brand_id', [])) ? 'selected' : '' }}>{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <label for="style" class="form-label">Style</label>
                    <select name="style[]" id="style_filter" class="form-select" multiple>
                        @foreach($stylesList as $st)
                            <option value="{{ $st }}" {{ in_array($st, (array)request('style', [])) ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <label class="form-label">Accessories Item</label>
                    <select name="accessories_item[]" id="accessories_item_filter" class="form-select" multiple>
                        @foreach($accessoriesItems as $item)
                            <option value="{{ $item->id }}" {{ in_array($item->id, (array)request('accessories_item', [])) ? 'selected' : '' }}>{{ $item->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <label class="form-label">Supplier</label>
                    <select name="supplier_id[]" id="supplier_filter" class="form-select" multiple>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" {{ in_array($supplier->id, (array)request('supplier_id', [])) ? 'selected' : '' }}>{{ $supplier->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="row g-2 align-items-end">
                {{-- Entry Date --}}
                <div class="col-md-3">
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
                {{-- Order Received Date --}}
                <div class="col-md-3">
                    <div class="border rounded p-2">
                        <div class="row g-1">
                            <div class="col-6">
                                <label class="form-label small mb-1">Ord Rcvd From</label>
                                <input type="date" name="ord_rcvd_date_from" value="{{ request('ord_rcvd_date_from') }}" class="form-control form-control-sm">
                            </div>
                            <div class="col-6">
                                <label class="form-label small mb-1">Ord Rcvd To</label>
                                <input type="date" name="ord_rcvd_date_to" value="{{ request('ord_rcvd_date_to') }}" class="form-control form-control-sm">
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Delivery Date --}}
                <div class="col-md-3">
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
                {{-- Buttons --}}
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-success btn-sm flex-fill" id="filterButton">
                        <i class="ti ti-filter me-1"></i> Filter
                    </button>
                    <a href="{{ route('accessoriesrequisition.requisitions.index') }}"
                    class="btn btn-outline-secondary btn-sm flex-fill" id="clearFiltersBtn">
                        <i class="ti ti-filter-off me-1"></i> Clear
                    </a>
                </div>
                {{-- Column View Button and Per Page --}}
                <div class="d-flex justify-content-between align-items-center mt-3 mb-3">
                    <div style="position: relative; display: inline-block;">
                        <button type="button" id="column-view-btn" class="btn btn-sm btn-outline-secondary">
                            <i class="ti ti-columns me-1"></i> Column View
                        </button>
                        <div id="column-view-panel" class="border rounded bg-white shadow-sm p-2 position-fixed d-none" 
                    style="min-width: 200px; max-height: 250px; overflow-y: auto; z-index: 1050;">
                            <div class="column-view-actions mb-2">
                                <button class="btn btn-sm btn-primary" id="selectAllColumns">Select All</button>
                                <button class="btn btn-sm btn-outline-secondary" id="clearAllColumns">Clear All</button>
                            </div>
                            <hr class="dropdown-divider">
                            <div id="columnCheckboxes">
                                {{-- dynamic checkboxes --}}
                            </div>
                        </div>
                    </div>
                    {{-- Right: Per Page --}}
                    <div>
                        <form id="perPageForm" method="GET" action="{{ route('accessoriesrequisition.requisitions.index') }}" style="display:inline;">
                            <div class="d-flex align-items-center gap-2">
                                <label class="form-label mb-0 fw-bold">Per Page</label>
                                <select name="per_page" id="per_page" class="form-select form-select-sm"
                                        style="width:60px;"
                                        onchange="document.getElementById('perPageForm').submit();">
                                    <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10</option>
                                    <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
                                    <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
                                    <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
                                    <option value="200" {{ $perPage == 200 ? 'selected' : '' }}>200</option>
                                    <option value="500" {{ $perPage == 500 ? 'selected' : '' }}>500</option>
                                </select>
                            </div>
                        </form>
                    </div>

                </div>

                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                <!-- SweetAlert2 JS -->
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                <!-- Select2 JS - Load after jQuery -->
                <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.full.min.js"></script>
                <!-- Bootstrap 5 JS -->
                <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
                <script>
                // Robust Select2 initialization for all filter selects (matches Knit-Woven)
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
                    // Auto-submit removed for filters - user must click Filter button
                })();
                </script>
    <!-- Column view toggle script: allows users to show/hide table columns via a custom panel. -->
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const columnBtn = document.getElementById('column-view-btn');
        const panel = document.getElementById('column-view-panel');
        const columnCheckboxesDiv = document.getElementById('columnCheckboxes');
        const table = document.getElementById('accessories-index-table');
        const headerRow = table.querySelector('thead tr:first-child'); // First header row
        const filterRow = table.querySelector('thead tr:nth-child(2)'); // Second header row (filter inputs)

        // Default visible column titles based on the current table headers
        // These are the columns that will be visible by default when the page loads.
        const defaultVisibleColumnsTitles = [
            'S/L', 'Style', 'Images', 'Order Quantity', 'Order Qty With (%)', 'Garment FOB Price',
            'Total Garment Value $', 'Accessories Item', 'Acc. Name', 'Supplier',
            'Buyer Nominated or Not', 'Cost Per Pcs Garment', 'Cost Per DZN Garments',
            'Acc Value', 'Accessories Cost (%) From Order Value', 'Rate for Accessories item $',
            'Unit', 'Remarks', 'Actions'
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

            // Start from index 0 to include the checkbox column if needed
            for (let i = 0; i < columns.length; i++) {
                const th = columns[i];
                const text = th.innerText.trim();

                // Skip empty headers and the checkbox column
                if (text === '' || i === 0) {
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
            selectAllBtn.addEventListener('click', function (e) {
                e.preventDefault(); // Prevent any form submission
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
            clearAllBtn.addEventListener('click', function (e) {
                e.preventDefault(); // Prevent any form submission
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
                e.preventDefault(); // Prevent any form submission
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

    <!-- Bulk edit functionality script -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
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
                    });
                    initSelect2(row);

                    // Show cancel and save buttons, hide bulk edit button
                    const cancelBtn = document.getElementById('cancel-edit');
                    const editBtn = document.getElementById('edit-selected');
                    const saveBtn = document.getElementById('save-changes');
                    if (cancelBtn) cancelBtn.classList.remove('d-none');
                    if (editBtn) editBtn.classList.add('d-none');
                    if (saveBtn) saveBtn.classList.remove('d-none');
                }
            });
        });

        // View button - open show page
        document.querySelectorAll('.view-btn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const id = this.dataset.id;
                window.location.href = `/apps/accessories-requisition/requisitions/${id}`;
            });
        });

        const editBtn = document.getElementById('edit-selected');
        const cancelBtn = document.getElementById('cancel-edit');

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
                        });
                        // Initialise select2 for newly displayed selects
                        initSelect2(row);
                    }
                });
                if (selectedRows.length > 0) {
                    // Show cancel and save buttons, hide edit button
                    if (cancelBtn) cancelBtn.classList.remove('d-none');
                    if (editBtn) editBtn.classList.add('d-none');
                    const saveBtn = document.getElementById('save-changes');
                    if (saveBtn) saveBtn.classList.remove('d-none');
                    // Keep delete button visible during edit mode
                    // const deleteBtn = document.getElementById('delete-selected');
                    // if (deleteBtn) deleteBtn.classList.add('d-none');
                }
            });
        }

        // Delete selected functionality
        const deleteBtn = document.getElementById('delete-selected');
        if (deleteBtn) {
            deleteBtn.addEventListener('click', function() {
                const selectedRows = document.querySelectorAll('.row-select:checked');
                if (selectedRows.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'No Selection',
                        text: 'Please select at least one row to delete.'
                    });
                    return;
                }

                Swal.fire({
                    title: 'Are you sure?',
                    text: `You are about to delete ${selectedRows.length} selected record(s). This action cannot be undone!`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete them!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const ids = Array.from(selectedRows).map(cb => cb.value);
                        const deleteForm = document.createElement('form');
                        deleteForm.method = 'POST';
                        deleteForm.action = '{{ route("accessoriesrequisition.requisitions.bulk") }}';

                        // Add CSRF token
                        const csrfToken = document.createElement('input');
                        csrfToken.type = 'hidden';
                        csrfToken.name = '_token';
                        csrfToken.value = '{{ csrf_token() }}';
                        deleteForm.appendChild(csrfToken);

                        // Add method
                        const methodField = document.createElement('input');
                        methodField.type = 'hidden';
                        methodField.name = '_method';
                        methodField.value = 'DELETE';
                        deleteForm.appendChild(methodField);

                        // Add selected IDs
                        ids.forEach(id => {
                            const idInput = document.createElement('input');
                            idInput.type = 'hidden';
                            idInput.name = 'selected[]';
                            idInput.value = id;
                            deleteForm.appendChild(idInput);
                        });

                        document.body.appendChild(deleteForm);
                        deleteForm.submit();
                    }
                });
            });
        }
        // Cancel edit: reload the page to discard unsaved changes
        if (cancelBtn) {
            cancelBtn.addEventListener('click', function() {
                window.location.reload();
            });
            }
                });

                // Initialize Select2 for dynamically created elements
                function initSelect2(container) {
                    if (typeof $ !== 'undefined' && $.fn.select2) {
                        $(container).find('select[form="bulkForm"]').each(function() {
                            const $select = $(this);
                            if (!$select.data('select2')) {
                                $select.select2({
                                    theme: 'bootstrap-5',
                                    width: '100%',
                                    placeholder: 'Select...',
                                    allowClear: true,
                                    dropdownParent: $select.closest('.modal') || $('body')
                                });
                            }
                        });
                    }
                }
                </script>
                        <div class="ms-auto">{{ $requisitions->links('pagination::bootstrap-5') }}</div>
                    </div>
                    
                    <form id="bulkForm" method="POST" action="{{ route('accessoriesrequisition.requisitions.bulk') }}">
                        @csrf
                    </form>
                    
                    <!-- Bulk Edit Controls -->
                    
                    
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="accessories-index-table" style="border-collapse: collapse; min-width: 2000px; font-size: 12px; table-layout: fixed;">
                            <thead class="table-secondary">
                                <tr>
                                    <th><input type="checkbox" id="select-all"></th>
                                    <th>S/L</th>
                                    <th>Factory</th>
                                    <th>Buyer</th>
                                    <th>Brand</th>
                                    <th>Season</th>
                                    <th>Style</th>
                                    <th>JOB List</th>
                                    <th>Fabrication</th>
                                    <th>Ord Rcvd date</th>
                                    <th>Delivery Date</th>
                                    <th>Images</th>
                                    <th>Ticket Qty</th>
                                    <th>Pac</th>
                                    <th>Order Quantity</th>
                                    <th>Extra Purchase %</th>
                                    <th>Order Qty With (%)</th>
                                    <th>Garment FOB Price</th>
                                    <th>Total Garment Value $</th>
                                    <th>Accessories Item</th>
                                    <th>Acc. Name</th>
                                    <th>Supplier</th>
                                    <th>Buyer Nominated or Not</th>
                                    <th>Cost Per Pcs Garment</th>
                                    <th>Cost Per DZN Garments</th>
                                    <th>Acc Value</th>
                                    <th>Acc Cost (%) From Order Value</th>
                                    <th>Rate for Accessories item $</th>
                                    <th>Unit</th>
                                    <th>Remarks</th>
                                    <th>Entry Date</th>
                                </tr>
                                <tr>
                                    <!-- Filter inputs: the first two columns (checkbox and S/L) have no filters -->
                                    <th></th>
                                    <th><input type="text" class="form-control form-control-sm filter-input" data-column="1" placeholder="S/L"></th>
                                    <th><input type="text" class="form-control form-control-sm filter-input" data-column="2" placeholder="Factory"></th>
                                    <th><input type="text" class="form-control form-control-sm filter-input" data-column="3" placeholder="Buyer"></th>
                                    <th><input type="text" class="form-control form-control-sm filter-input" data-column="4" placeholder="Brand"></th>
                                    <th><input type="text" class="form-control form-control-sm filter-input" data-column="5" placeholder="Season"></th>
                                    <th><input type="text" class="form-control form-control-sm filter-input" data-column="6" placeholder="Style"></th>
                                    <th><input type="text" class="form-control form-control-sm filter-input" data-column="7" placeholder="JOB List"></th>
                                    <th><input type="text" class="form-control form-control-sm filter-input" data-column="8" placeholder="Fabrication"></th>
                                    <th><input type="text" class="form-control form-control-sm filter-input" data-column="9" placeholder="Ord Rcvd date"></th>
                                    <th><input type="text" class="form-control form-control-sm filter-input" data-column="10" placeholder="Delivery Date"></th>
                                    <th></th>
                                    <th><input type="text" class="form-control form-control-sm filter-input" data-column="12" placeholder="Ticket Qty"></th>
                                    <th><input type="text" class="form-control form-control-sm filter-input" data-column="13" placeholder="Pac"></th>
                                    <th><input type="text" class="form-control form-control-sm filter-input" data-column="14" placeholder="Order Quantity"></th>
                                    <th><input type="text" class="form-control form-control-sm filter-input" data-column="15" placeholder="Extra Purchase %"></th>
                                    <th><input type="text" class="form-control form-control-sm filter-input" data-column="16" placeholder="Order Qty With (%)"></th>
                                    <th><input type="text" class="form-control form-control-sm filter-input" data-column="17" placeholder="Garment FOB Price"></th>
                                    <th><input type="text" class="form-control form-control-sm filter-input" data-column="18" placeholder="Total Garment Value $"></th>
                                    <th><input type="text" class="form-control form-control-sm filter-input" data-column="19" placeholder="Accessories Item"></th>
                                    <th><input type="text" class="form-control form-control-sm filter-input" data-column="20" placeholder="Acc. Name"></th>
                                    <th><input type="text" class="form-control form-control-sm filter-input" data-column="21" placeholder="Supplier"></th>
                                    <th><input type="text" class="form-control form-control-sm filter-input" data-column="22" placeholder="Buyer Nominated or Not"></th>
                                    <th><input type="text" class="form-control form-control-sm filter-input" data-column="23" placeholder="Cost Per Pcs Garment"></th>
                                    <th><input type="text" class="form-control form-control-sm filter-input" data-column="24" placeholder="Cost Per DZN Garments"></th>
                                    <th><input type="text" class="form-control form-control-sm filter-input" data-column="25" placeholder="Acc Value"></th>
                                    <th><input type="text" class="form-control form-control-sm filter-input" data-column="26" placeholder="Accessories Cost (%) From Order Value"></th>
                                    <th><input type="text" class="form-control form-control-sm filter-input" data-column="27" placeholder="Rate for Accessories item $"></th>
                                    <th><input type="text" class="form-control form-control-sm filter-input" data-column="28" placeholder="Unit"></th>
                                    <th><input type="text" class="form-control form-control-sm filter-input" data-column="29" placeholder="Remarks"></th>
                                    <th><input type="text" class="form-control form-control-sm filter-input" data-column="30" placeholder="Entry Date"></th>
                                </tr>
                            <tbody>
                            @foreach($requisitions as $requisition)
                                <tr>
                                    <td><input type="checkbox" class="row-select" name="selected[]" value="{{ $requisition->id }}"></td>
                                    <td>{{ $requisition->id }}</td>
                                    <td>
                                        <span class="display-value">{{ $requisition->factory->name ?? 'N/A' }}</span>
                                        <select name="rows[{{ $requisition->id }}][factory_id]" form="bulkForm" class="form-select form-select-sm d-none" disabled>
                                            <option value="">Select Factory</option>
                                            @foreach($factories as $factory)
                                                <option value="{{ $factory->id }}" {{ $requisition->factory_id == $factory->id ? 'selected' : '' }}>{{ $factory->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <span class="display-value">{{ $requisition->buyer->name ?? 'N/A' }}</span>
                                        <select name="rows[{{ $requisition->id }}][buyer_id]" form="bulkForm" class="form-select form-select-sm d-none" disabled>
                                            <option value="">Select Buyer</option>
                                            @foreach($buyers as $buyer)
                                                <option value="{{ $buyer->id }}" {{ $requisition->buyer_id == $buyer->id ? 'selected' : '' }}>{{ $buyer->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <span class="display-value">{{ $requisition->brand->name ?? 'N/A' }}</span>
                                        <select name="rows[{{ $requisition->id }}][brand_id]" form="bulkForm" class="form-select form-select-sm d-none" disabled>
                                            <option value="">Select Brand</option>
                                            @foreach($brands as $brand)
                                                <option value="{{ $brand->id }}" {{ $requisition->brand_id == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <span class="display-value">{{ $requisition->season->name ?? 'N/A' }}</span>
                                        <select name="rows[{{ $requisition->id }}][season_id]" form="bulkForm" class="form-select form-select-sm d-none" disabled>
                                            <option value="">Select Season</option>
                                            @foreach($seasons as $season)
                                                <option value="{{ $season->id }}" {{ $requisition->season_id == $season->id ? 'selected' : '' }}>{{ $season->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <span class="display-value">{{ $requisition->style }}</span>
                                        <input type="text" name="rows[{{ $requisition->id }}][style]" value="{{ $requisition->style }}" class="form-control form-control-sm d-none" form="bulkForm" disabled>
                                    </td>
                                    <td>
                                        <span class="display-value">{{ $requisition->job_no ?? 'N/A' }}</span>
                                        <input type="text" name="rows[{{ $requisition->id }}][job_no]" value="{{ $requisition->job_no }}" class="form-control form-control-sm d-none" form="bulkForm" disabled>
                                    </td>
                                    <td>
                                        <span class="display-value">{{ $requisition->fabrication ?? 'N/A' }}</span>
                                        <input type="text" name="rows[{{ $requisition->id }}][fabrication]" value="{{ $requisition->fabrication }}" class="form-control form-control-sm d-none" form="bulkForm" disabled>
                                    </td>
                                    <td>
                                        <span class="display-value">{{ $requisition->order_booking_date ? \Carbon\Carbon::parse($requisition->order_booking_date)->format('Y-m-d') : 'N/A' }}</span>
                                        <input type="date" name="rows[{{ $requisition->id }}][order_booking_date]" value="{{ $requisition->order_booking_date }}" class="form-control form-control-sm d-none" form="bulkForm" disabled>
                                    </td>
                                    <td>
                                        <span class="display-value">{{ $requisition->delivery_date ? \Carbon\Carbon::parse($requisition->delivery_date)->format('Y-m-d') : 'N/A' }}</span>
                                        <input type="date" name="rows[{{ $requisition->id }}][delivery_date]" value="{{ $requisition->delivery_date }}" class="form-control form-control-sm d-none" form="bulkForm" disabled>
                                    </td>
                                    <td>
                                        @if($requisition->image)
                                            <img src="{{ asset('storage/' . $requisition->image) }}" alt="Image" style="width: 40px; height: 40px; object-fit: cover;">
                                        @else
                                            No Image
                                        @endif
                                    </td>
                                    <td>
                                        <span class="display-value">{{ number_format($requisition->ticket_qty ?? 0, 2) }}</span>
                                        <input type="number" step="0.01" name="rows[{{ $requisition->id }}][ticket_qty]" value="{{ $requisition->ticket_qty }}" class="form-control form-control-sm d-none" form="bulkForm" disabled max="999999999">
                                    </td>
                                    <td>
                                        <span class="display-value">{{ number_format($requisition->pac ?? 0, 2) }}</span>
                                        <input type="number" step="0.01" name="rows[{{ $requisition->id }}][pac]" value="{{ $requisition->pac }}" class="form-control form-control-sm d-none" form="bulkForm" disabled max="999999999">
                                    </td>
                                    <td>
                                        <span class="display-value">{{ number_format($requisition->order_qty ?? 0) }}</span>
                                        <input type="number" step="1" name="rows[{{ $requisition->id }}][order_qty]" value="{{ $requisition->order_qty }}" class="form-control form-control-sm d-none" form="bulkForm" disabled max="999999999">
                                    </td>
                                    <td>
                                        <span class="display-value">{{ number_format($requisition->extra_purchase_percentage ?? 0, 2) }}%</span>
                                        <input type="number" step="0.01" name="rows[{{ $requisition->id }}][extra_purchase_percentage]" value="{{ $requisition->extra_purchase_percentage }}" class="form-control form-control-sm d-none" form="bulkForm" disabled max="999">
                                    </td>
                                    <td>{{ number_format($requisition->order_qty_with_percentage ?? 0) }}</td>
                                    <td>
                                        <span class="display-value">${{ number_format($requisition->garment_fob_price ?? 0, 2) }}</span>
                                        <input type="number" step="0.01" name="rows[{{ $requisition->id }}][garment_fob_price]" value="{{ $requisition->garment_fob_price }}" class="form-control form-control-sm d-none" form="bulkForm" disabled max="999999">
                                    </td>
                                    <td>${{ number_format($requisition->total_garment_value ?? 0, 2) }}</td>
                                    <td>
                                        <span class="display-value">{{ $requisition->accessoriesItem->name ?? 'N/A' }}</span>
                                        <select name="rows[{{ $requisition->id }}][accessories_item]" form="bulkForm" class="form-select form-select-sm d-none" disabled>
                                            <option value="">Select Accessories Item</option>
                                            @foreach($accessoriesItems as $item)
                                                <option value="{{ $item->id }}" {{ $requisition->accessories_item == $item->id ? 'selected' : '' }}>{{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <span class="display-value">{{ $requisition->accessoriesName->name ?? 'N/A' }}</span>
                                        <select name="rows[{{ $requisition->id }}][accessories_name_id]" form="bulkForm" class="form-select form-select-sm d-none" disabled>
                                            <option value="">Select Acc. Name</option>
                                            @foreach($accessoriesNames as $name)
                                                <option value="{{ $name->id }}" {{ $requisition->accessories_name_id == $name->id ? 'selected' : '' }}>{{ $name->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <span class="display-value">{{ $requisition->supplier->name ?? 'N/A' }}</span>
                                        <select name="rows[{{ $requisition->id }}][supplier_id]" form="bulkForm" class="form-select form-select-sm d-none" disabled>
                                            <option value="">Select Supplier</option>
                                            @foreach($suppliers as $supplier)
                                                <option value="{{ $supplier->id }}" {{ $requisition->supplier_id == $supplier->id ? 'selected' : '' }}>{{ $supplier->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <span class="display-value">{{ $requisition->buyer_nominated ?? 'N/A' }}</span>
                                        <select name="rows[{{ $requisition->id }}][buyer_nominated]" form="bulkForm" class="form-select form-select-sm d-none" disabled>
                                            <option value="">Select</option>
                                            <option value="Yes" {{ $requisition->buyer_nominated == 'Yes' ? 'selected' : '' }}>Yes</option>
                                            <option value="No" {{ $requisition->buyer_nominated == 'No' ? 'selected' : '' }}>No</option>
                                        </select>
                                    </td>
                                    <td>
                                        <span class="display-value">${{ number_format($requisition->cost_per_pcs ?? 0, 4) }}</span>
                                        <input type="number" step="0.0001" name="rows[{{ $requisition->id }}][cost_per_pcs]" value="{{ $requisition->cost_per_pcs }}" class="form-control form-control-sm d-none" form="bulkForm" disabled max="999999">
                                    </td>
                                    <td>
                                        <span class="display-value">${{ number_format($requisition->cost_per_dzn ?? 0, 4) }}</span>
                                        <input type="number" step="0.0001" name="rows[{{ $requisition->id }}][cost_per_dzn]" value="{{ $requisition->cost_per_dzn }}" class="form-control form-control-sm d-none" form="bulkForm" disabled max="999999">
                                    </td>
                                    <td>${{ number_format($requisition->acc_value ?? 0, 2) }}</td>
                                    <td>{{ number_format($requisition->accessories_cost_percentage ?? 0, 2) }}%</td>
                                    <td>
                                        <span class="display-value">${{ number_format($requisition->accessories_rate ?? 0, 4) }}</span>
                                        <input type="number" step="0.0001" name="rows[{{ $requisition->id }}][accessories_rate]" value="{{ $requisition->accessories_rate }}" class="form-control form-control-sm d-none" form="bulkForm" disabled max="999999">
                                    </td>
                                    <td>
                                        <span class="display-value">{{ $requisition->unit->name ?? 'N/A' }}</span>
                                        <select name="rows[{{ $requisition->id }}][unit_id]" form="bulkForm" class="form-select form-select-sm d-none" disabled>
                                            <option value="">Select Unit</option>
                                            @foreach($units as $unit)
                                                <option value="{{ $unit->id }}" {{ $requisition->unit_id == $unit->id ? 'selected' : '' }}>{{ $unit->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <span class="display-value">{{ $requisition->remarks ?? 'N/A' }}</span>
                                        <input type="text" name="rows[{{ $requisition->id }}][remarks]" value="{{ $requisition->remarks }}" class="form-control form-control-sm d-none" form="bulkForm" disabled>
                                    </td>
                                    <td>{{ $requisition->created_at ? $requisition->created_at->format('Y-m-d') : 'N/A' }}</td>

                                </tr>
                            @endforeach
                            </tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div>
                    <button type="button" id="edit-selected" class="btn btn-sm btn-warning me-2">
                        <i class="ti ti-edit me-1"></i> Edit
                    </button>
                    <button type="button" id="delete-selected" class="btn btn-sm btn-danger me-2">
                        <i class="ti ti-trash me-1"></i> Delete
                    </button>
                    <button type="button" id="cancel-edit" class="btn btn-sm btn-secondary d-none">
                        <i class="ti ti-x me-1"></i> Cancel Edit
                    </button>
                    <button type="submit" form="bulkForm" class="btn btn-sm btn-success d-none" id="save-changes">
                        <i class="ti ti-device-floppy me-1"></i> Save Changes
                    </button>
                </div>
            </div>
            </div>
        </div>
    </div>
    
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
function initSelect2Filters() {
    if (window.jQuery && $.fn.select2) {
        $('#filterForm select').each(function() {
            const $select = $(this);
            if ($select.data('select2')) $select.select2('destroy');
            $select.select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: $select.attr('placeholder') || $select.prev('label').text() || 'Select...',
                allowClear: true,
                minimumResultsForSearch: 0,
                dropdownParent: $('#filterForm')
            });
        });
    } else {
        setTimeout(initSelect2Filters, 100);
    }
}

$(document).ready(function() {
    initSelect2Filters();
    // Re-init Select2 after AJAX or dynamic content
    $(document).on('ajaxComplete', function() {
        initSelect2Filters();
    });

    // Table column filtering
    $('.filter-input').on('keyup', function() {
        var colIdx = $(this).data('column');
        var value = $(this).val().toLowerCase();
        $('#accessories-index-table tbody tr').each(function() {
            var cell = $(this).find('td').eq(colIdx);
            if (cell.text().toLowerCase().indexOf(value) > -1 || value === '') {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });

    // Validate data before saving bulk edits
    $('#save-changes').on('click', function(e) {
        e.preventDefault();

        let hasErrors = false;
        let errorMessages = [];

        // Validate numeric fields
        $('input[form="bulkForm"][type="number"]').each(function() {
            const value = $(this).val();
            const fieldName = $(this).attr('name');

            if (value && (isNaN(value) || Math.abs(parseFloat(value)) > 999999999)) {
                hasErrors = true;
                errorMessages.push(`${fieldName}: Invalid number or too large`);
                $(this).addClass('is-invalid');
            } else {
                $(this).removeClass('is-invalid');
            }
        });

        if (hasErrors) {
            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                text: 'Please fix the following errors: ' + errorMessages.join(', '),
            });
            return false;
        }

        // Collect form data
        const formData = new FormData(document.getElementById('bulkForm'));

        // Submit via AJAX
        $.ajax({
            url: '{{ route("accessoriesrequisition.requisitions.bulk") }}',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message,
                    }).then(() => {
                        window.location.reload(); // Reload page after success
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message,
                    });
                }
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred while updating.',
                });
            }
        });
    });
});
</script>

@endsection
        </div>
    </div>
@endsection
        