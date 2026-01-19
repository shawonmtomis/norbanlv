<?php $__env->startSection('content'); ?>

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
        #orderSummaryGrid {
            font-family: "Segoe UI", Tahoma, sans-serif;
            font-size: 11.5px;
        }
        #orderSummaryGrid .dt-row-header .dt-cell__content {
            font-family: "Segoe UI", Tahoma, sans-serif;
            font-size: 12px;
            font-weight: 600;
        }
        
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

        /* Filter container */
        #orderSummaryFilterForm {
            font-family: "Segoe UI", SegoeUI, Tahoma, Arial, sans-serif;
            font-size: 11.5px;
        }

        /* Collapse headers styling */
        .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
        }
        .card-header .card-title {
            color: #495057;
            font-weight: 600;
        }
        .card-header button {
            transition: all 0.3s ease;
        }
        .card-header button:hover {
            transform: scale(1.05);
        }
        .card-header .mdi {
            transition: transform 0.3s ease;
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

    <?php echo $__env->make('layouts.partials.page-title', [
        'subtitle' => 'Order Summary',
        'title' => 'Garments Order Summary & Tracking'
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <div class="card mb-2">
    <div class="card-header py-2 px-3 bg-light border-bottom">
        <div class="d-flex align-items-center justify-content-between">
            <h6 class="card-title mb-0 fw-semibold text-dark">
                <i class="mdi mdi-chart-box text-primary"></i> Summary Cards (KPI)
            </h6>

            <button class="btn btn-sm btn-outline-primary" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#summaryCardsCollapse"
                aria-expanded="true"
                aria-controls="summaryCardsCollapse">
                <i class="mdi mdi-chevron-up" id="summaryCardsIcon"></i>
            </button>
        </div>
    </div>

    <div class="collapse show" id="summaryCardsCollapse">
        <div class="card-body py-2 px-2">
            <div class="row g-1 mx-0" id="orderSummaryKpi">
                
            </div>
        </div>
    </div>
</div>

    
    <div class="card mb-3">
        <div class="card-header py-2 px-3 bg-light border-bottom">
            <div class="d-flex align-items-center justify-content-between">
                
                <h6 class="card-title mb-0 d-flex align-items-center gap-2 text-dark fw-semibold">
                    <i class="mdi mdi-filter-variant text-secondary"></i>
                    <span>Filter Panel</span>
                </h6>

                <button class="btn btn-sm btn-outline-secondary px-2 py-1"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#filterPanelCollapse"
                        aria-expanded="true"
                        aria-controls="filterPanelCollapse">
                    <i class="mdi mdi-chevron-up" id="filterPanelIcon"></i>
                </button>

            </div>
        </div>

        <div class="collapse show" id="filterPanelCollapse">
            <div class="card-body">
            <form id="orderSummaryFilterForm" class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label class="form-label">Buyer</label>
                    <select class="form-select select2-single" id="filterBuyer" multiple></select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Brand</label>
                    <select class="form-select select2-single" id="filterBrand" multiple></select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Style</label>
                    <select class="form-select select2-single" id="filterStyle" multiple></select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Item</label>
                    <select class="form-select select2-single" id="filterItem" multiple></select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Job No</label>
                    <select class="form-select select2-single" id="filterJobNo" multiple></select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Contract No</label>
                    <select class="form-select select2-single" id="filterContractNo" multiple></select>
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
                    <button type="button" class="btn btn-sm btn-success" id="btnFilter">
                        <i class="mdi mdi-filter-variant"></i> Filter
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="btnClear">
                        <i class="mdi mdi-close"></i> Clear
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="d-flex align-items-center justify-content-between mb-2">
    <div class="d-flex gap-2 align-items-center">
        <a href="<?php echo e(route('order-summary.create')); ?>" class="btn btn-success btn-sm">
            <i class="mdi mdi-plus"></i> Create Entry
        </a>

        <a href="<?php echo e(route('order-summary.reports.index')); ?>" class="btn btn-warning btn-sm">
            <i class="mdi mdi-chart-line"></i> Reports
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
    
    <div class="card">
        <div class="card-body p-0">
            <div id="osGridContainer" style="position: relative; height: calc(100vh - 380px); border: 1px solid #e5e7eb; border-radius: 8px; background: #fff;">
                
                <div id="orderSummaryGrid"></div>
            </div>
        </div>
    </div>

    <script>
        window.__ORDER_SUMMARY_CONFIG__ = <?php echo json_encode($config, 15, 512) ?>;
        window.__ORDER_SUMMARY_COLUMN_PERM__ = <?php echo json_encode($columnPerm, 15, 512) ?>;
        window.__ORDER_SUMMARY_DROPDOWN_URL__ = "<?php echo e(route('order-summary.dropdown-data')); ?>";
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

<?php $__env->stopSection(); ?>

<?php $__env->startPush('css'); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['public/plugins/select2/select2.min.css', 'public/plugins/select2/select2-bootstrap-5-theme.min.css']); ?>
<?php $__env->stopPush(); ?>
<?php $__env->startPush('js'); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['public/plugins/select2/select2.min.js']); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['public/js/select2-config.js']); ?>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/pages/order-summary.js']); ?>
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

            // Initialize collapse icon toggles
            initCollapseToggles();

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

        // Initialize collapse toggles
        function initCollapseToggles() {
            // Summary Cards Collapse
            $('#summaryCardsCollapse').on('show.bs.collapse', function() {
                $('#summaryCardsIcon').removeClass('mdi-chevron-down').addClass('mdi-chevron-up');
            });
            
            $('#summaryCardsCollapse').on('hide.bs.collapse', function() {
                $('#summaryCardsIcon').removeClass('mdi-chevron-up').addClass('mdi-chevron-down');
            });

            // Filter Panel Collapse
            $('#filterPanelCollapse').on('show.bs.collapse', function() {
                $('#filterPanelIcon').removeClass('mdi-chevron-down').addClass('mdi-chevron-up');
            });
            
            $('#filterPanelCollapse').on('hide.bs.collapse', function() {
                $('#filterPanelIcon').removeClass('mdi-chevron-up').addClass('mdi-chevron-down');
            });
        }
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.vertical', ['title' => 'Order Summary'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\norbanlv\resources\views/order_summary/index.blade.php ENDPATH**/ ?>