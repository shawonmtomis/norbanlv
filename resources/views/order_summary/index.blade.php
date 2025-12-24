@extends('layouts.vertical', ['title' => 'Order Summary'])

@section('content')

    <style>
        /* 150+ columns: keep horizontal scroll */
        #orderSummaryGrid { overflow-x: auto; }
        #orderSummaryGrid .dt-cell, 
        #orderSummaryGrid .dt-header .dt-cell { white-space: nowrap; }
    </style>

    @include('layouts.partials.page-title', [
        'subtitle' => 'Merchandising',
        'title' => 'Garments Order Marketing Summary & Tracking'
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
                <option value="25">25</option>
                <option value="50" selected>50</option>
                <option value="100">100</option>
            </select>
        </div>
    </div>

    {{-- Column View + Group Header --}}
    <div class="d-flex align-items-center justify-content-between mb-2">
        <button class="btn btn-outline-primary btn-sm" id="btnColumnView">
            <i class="mdi mdi-view-column"></i> Column View
        </button>
        <small class="text-muted">Tip: Column View থেকে দেখাতে চান এমন কলাম select করুন</small>
    </div>

    <div id="osGroupHeader" style="overflow:hidden; border:1px solid #e5e7eb; border-bottom:none; border-radius:8px 8px 0 0; background:#eef2ff;">
        <div id="osGroupHeaderInner" style="display:flex; width:max-content;"></div>
    </div>

    {{-- Grid --}}
    <div class="card">
        <div class="card-body p-0">
            <div id="orderSummaryGrid" style="height: calc(100vh - 360px);"></div>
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
            <button class="btn btn-outline-secondary" id="osColumnReset" type="button">Reset Default</button>
            <button class="btn btn-primary" id="osColumnApply" type="button" data-bs-dismiss="modal">Apply</button>
          </div>
        </div>
      </div>
    </div>

    @vite(['resources/js/pages/order-summary.js'])
@endsection
