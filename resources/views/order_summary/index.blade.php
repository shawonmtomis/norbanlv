@extends('layouts.vertical', ['title' => 'Order Summary'])

@section('css')
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    
    <style>
        /* Native multi-select styling */
        select[multiple] {
            padding: 8px !important;
            border: 1px solid #ced4da !important;
            border-radius: 0.375rem !important;
            background-color: #fff !important;
            font-size: 0.875rem !important;
        }
        
        select[multiple] option {
            padding: 4px 8px;
            font-size: 0.875rem;
        }
        
        select[multiple] option:checked {
            background-color: #0d6efd !important;
            color: white !important;
        }
        
        /* Fixed height for multi-select with scrollable */
        .select2-container--bootstrap-5 .select2-selection--multiple {
            min-height: 80px !important;
            max-height: 80px !important;
            overflow-y: auto !important;
            overflow-x: hidden !important;
        }
        .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__rendered {
            display: flex !important;
            flex-wrap: wrap !important;
            padding: 0.125rem 0.375rem !important;
        }
        
        /* Hide dropdown arrow icon */
        .select2-container--bootstrap-5 .select2-selection__arrow {
            display: none !important;
        }
        
        /* KPI Cards custom colors */
        .bg-purple-lighten {
            background-color: rgba(105, 78, 193, 0.15) !important;
        }
        .text-purple {
            color: #694ec1 !important;
        }
    </style>
@endsection

@section('content')

    <style>
        /* Grid container styling */
        #osGridContainer {
            overflow: hidden;
            width: 100%;
        }
        #orderSummaryGrid { 
            width: 100%;
            height: 100%;
            overflow: hidden;
        }
        /* Frappe DataTable scrollable area */
        #orderSummaryGrid .datatable {
            height: 100%;
            overflow: hidden !important;
            width: 100% !important;
        }
        #orderSummaryGrid .dt-scrollable {
            height: calc(100vh - 450px) !important;
            overflow: auto !important;
            overflow-x: auto !important;
            overflow-y: auto !important;
            width: 100% !important;
        }
        /* Ensure scrollbars are always visible */
        #orderSummaryGrid .dt-scrollable::-webkit-scrollbar {
            width: 12px !important;
            height: 12px !important;
            display: block !important;
        }
        #orderSummaryGrid .dt-scrollable::-webkit-scrollbar-track {
            background: #f1f1f1 !important;
        }
        #orderSummaryGrid .dt-scrollable::-webkit-scrollbar-thumb {
            background: #888 !important;
            border-radius: 6px !important;
        }
        #orderSummaryGrid .dt-scrollable::-webkit-scrollbar-thumb:hover {
            background: #555 !important;
        }
        /* Force scrollbar visibility */
        #orderSummaryGrid .dt-scrollable::-webkit-scrollbar-corner {
            background: #f1f1f1 !important;
        }
        /* Sticky header for Frappe DataTable */
        #orderSummaryGrid .dt-row-header {
            position: sticky !important;
            top: 0 !important;
            z-index: 10 !important;
            background: #f8f9fa !important;
        }
        /* Wrap text in header cells - Excel style */
        #orderSummaryGrid .dt-row-header .dt-cell {
            height: auto !important;
            min-height: 50px !important;
        }
        #orderSummaryGrid .dt-row-header .dt-cell .dt-cell__content {
            white-space: normal !important;
            word-wrap: break-word !important;
            line-height: 1.3 !important;
            padding: 6px 4px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            text-align: center !important;
            height: 100% !important;
        }
        /* Fix zoom out issue - ensure body rows match header width */
        #orderSummaryGrid .dt-row {
            min-width: max-content !important;
        }
        #orderSummaryGrid .dt-body {
            min-width: max-content !important;
        }
    </style>

    @include('layouts.partials.page-title', [
        'subtitle' => 'Order Summary',
        'title' => 'Garments Order Summary & Tracking'
    ])

    {{-- Summary Cards (Top KPI) --}}
    <div class="row g-3 mb-3" id="orderSummaryKpi">
        {{-- JS will render KPI cards here --}}
    </div>

    {{-- Filter Panel --}}
    <div class="card mb-3">
        <div class="card-body">
            <form id="orderSummaryFilterForm" class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label class="form-label">Buyer</label>
                    <select class="form-select" id="filterBuyer" multiple></select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Brand</label>
                    <select class="form-select" id="filterBrand" multiple></select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Style</label>
                    <select class="form-select" id="filterStyle" multiple></select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Item</label>
                    <select class="form-select" id="filterItem" multiple></select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Job No</label>
                    <select class="form-select" id="filterJobNo" multiple></select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Contract No</label>
                    <select class="form-select" id="filterContractNo" multiple></select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Entry From</label>
                    <input type="date" class="form-control" id="filterEntryFrom">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Entry To</label>
                    <input type="date" class="form-control" id="filterEntryTo">
                </div>

                <div class="col-md-2">
                    <label class="form-label">PO-wise RFI/SD From</label>
                    <input type="date" class="form-control" id="filterRfiFrom">
                </div>
                <div class="col-md-2">
                    <label class="form-label">PO-wise RFI/SD To</label>
                    <input type="date" class="form-control" id="filterRfiTo">
                </div>

                <div class="col-md-4 text-end">
                    <button type="button" class="btn btn-success" id="btnFilter">
                        <i class="mdi mdi-filter-variant"></i> Filter
                    </button>
                    <button type="button" class="btn btn-outline-primary" id="btnClear">
                        <i class="mdi mdi-close"></i> Clear
                    </button>
                </div>
            </form>
        </div>
    </div>

{{-- Toolbar (Create Entry + Reload + Column View in one row) --}}
<div class="d-flex align-items-center justify-content-between mb-2">
    <div class="d-flex gap-2 align-items-center">
        <a href="{{ route('order-summary.create') }}" class="btn btn-success btn-sm">
            <i class="mdi mdi-plus"></i> Create Entry
        </a>

        <button id="btnSaveChanges" class="btn btn-primary btn-sm" style="display:none;">
            <i class="mdi mdi-content-save"></i> Save Changes <span id="changeCount" class="badge bg-light text-dark ms-1">0</span>
        </button>

        <button id="btnCopySelected" class="btn btn-info btn-sm" style="display:none;">
            <i class="mdi mdi-content-copy"></i> Copy Selected <span id="copyCount" class="badge bg-light text-dark ms-1">0</span>
        </button>

        <button id="btnDeleteSelected" class="btn btn-danger btn-sm" style="display:none;">
            <i class="mdi mdi-delete"></i> Delete Selected <span id="deleteCount" class="badge bg-light text-dark ms-1">0</span>
        </button>

        <button id="btnReload" class="btn btn-outline-secondary btn-sm">
            <i class="mdi mdi-refresh"></i> Reload
        </button>

        <button class="btn btn-outline-primary btn-sm" id="btnColumnView">
            <i class="mdi mdi-view-column"></i> Column View
        </button>

        <small class="text-muted ms-2">Tip: Double-click cell to edit. Click Save Changes when done.</small>
    </div>

    <div class="d-flex align-items-center gap-2">
        <small class="text-muted">Per Page</small>
        <select id="perPage" class="form-select form-select-sm" style="width: 90px;">
            <option value="20" selected>20</option>
            <option value="25">25</option>
            <option value="50">50</option>
            <option value="100">100</option>
        </select>
    </div>
</div>
    {{-- Grid with DataTable's own header --}}
    <div class="card">
        <div class="card-body p-0">
            <div id="osGridContainer" style="position: relative; height: calc(100vh - 380px); border: 1px solid #e5e7eb; border-radius: 8px; background: #fff;">
                {{-- DataTable container - let it manage its own header --}}
                <div id="orderSummaryGrid"></div>
            </div>
        </div>
    </div>

    <script>
        window.__ORDER_SUMMARY_CONFIG__ = @json($config);
        window.__ORDER_SUMMARY_COLUMN_PERM__ = @json($columnPerm);
        window.__ORDER_SUMMARY_DROPDOWN_URL__ = "{{ route('order-summary.dropdown-data') }}";
    </script>

    <!-- Column View Modal -->
    <div class="modal fade" id="osColumnModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Column View</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row" id="osColumnChecklist"></div>
          </div>
          <div class="modal-footer">
            <div class="me-auto">
              <button class="btn btn-outline-success btn-sm" id="osColumnSelectAll" type="button">Select All</button>
              <button class="btn btn-outline-danger btn-sm" id="osColumnClearAll" type="button">Clear All</button>
            </div>
            <button class="btn btn-outline-secondary" id="osColumnReset" type="button">Reset Default</button>
            <button class="btn btn-primary" id="osColumnApply" type="button" data-bs-dismiss="modal">Apply</button>
          </div>
        </div>
      </div>
    </div>

    @vite(['resources/js/pages/order-summary.js'])
@endsection

@push('js')
<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
<script>
    // Simple native multi-select initialization (no Select2 dependency)
    function initNativeFilters() {
        console.log('Initializing native multi-select filters');
        
        const filterIds = ['filterBuyer', 'filterBrand', 'filterStyle', 'filterItem', 'filterJobNo', 'filterContractNo'];
        
        filterIds.forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                // Add some basic styling and functionality
                el.style.height = 'auto';
                el.style.minHeight = '38px';
                el.size = Math.min(el.options.length, 5); // Show max 5 options at once
                
                console.log(`✅ Native filter initialized for ${id} with ${el.options.length} options`);
            }
        });
        
        console.log('Native filters ready!');
        window.__FILTERS_READY__ = true;
    }

    // Initialize immediately
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initNativeFilters);
    } else {
        initNativeFilters();
    }

    // Custom matcher for Select2 search
    function matchCustom(params, data) {
        if ($.trim(params.term) === '') {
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

    // Expose globally
    window.debugFilters = window.debugFilters;
    
    // Auto-initialize when options are loaded
    $(document).ready(function() {
        console.log('Document ready - using native filters');
        
        // Wait for meta data to load, then initialize native filters
        const waitForMeta = () => {
            if (window.__OS_FILTER_META_LOADED__) {
                console.log('Meta loaded, initializing native filters');
                setTimeout(() => {
                    if (typeof initNativeFilters === 'function') {
                        initNativeFilters();
                    }
                }, 100);
            } else {
                setTimeout(waitForMeta, 200);
            }
        };
        
        setTimeout(waitForMeta, 100);
        
        // Manual debug function
        window.debugFilters = function() {
            console.log('=== Filter Debug ===');
            console.log('Meta loaded:', window.__OS_FILTER_META_LOADED__);
            console.log('Filters ready:', window.__FILTERS_READY__);
            
            ['filterBuyer', 'filterBrand', 'filterStyle', 'filterItem', 'filterJobNo', 'filterContractNo'].forEach(id => {
                const el = document.getElementById(id);
                console.log(`${id}:`, el ? `${el.options.length} options` : 'not found');
            });
        };
    });
</script>
@endpush
