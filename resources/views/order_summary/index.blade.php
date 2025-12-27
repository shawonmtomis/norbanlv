@extends('layouts.vertical', ['title' => 'Order Summary'])

@section('content')

    <style>
        /* Grid container styling */
        #osGridContainer {
            overflow: visible;
        }
        #orderSummaryGrid { 
            width: 100%;
            height: 100%;
            overflow: visible;
        }
        /* Frappe DataTable scrollable area */
        #orderSummaryGrid .datatable {
            height: 100%;
            overflow: visible !important;
        }
        #orderSummaryGrid .dt-scrollable {
            height: calc(100vh - 450px) !important;
            overflow: scroll !important;
            overflow-x: scroll !important;
            overflow-y: scroll !important;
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

    {{-- Toolbar --}}
    <div class="d-flex align-items-center justify-content-between mb-2">
        <div class="d-flex gap-2">
            <a href="{{ route('order-summary.create') }}" class="btn btn-success btn-sm">
                <i class="mdi mdi-plus"></i> Create Entry
            </a>

            <button id="btnReload" class="btn btn-outline-secondary btn-sm">
                <i class="mdi mdi-refresh"></i> Reload
            </button>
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

    {{-- Column View + Group Header --}}
    <div class="d-flex align-items-center justify-content-between mb-2">
        <button class="btn btn-outline-primary btn-sm" id="btnColumnView">
            <i class="mdi mdi-view-column"></i> Column View
        </button>
        <small class="text-muted">Tip: If Need To See More Column Select Column View Button</small>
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
