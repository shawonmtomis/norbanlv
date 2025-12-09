@extends('layouts.vertical', ['title' => 'Add Accessories Requisition'])

@section('css')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />endsection

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Accessories', 'title' => 'Add Accessories Requisition'])
    <form action="{{ route('accessoriesrequisition.requisitions.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="accessories-create-table">
                        <thead>
                            <tr>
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
                                <th>Accessories Cost (%) From Order Value</th>
                                <th>Rate for Accessories item $</th>
                                <th>Unit</th>
                                <th>Remarks</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="accessories-rows">
                            <tr>
                                <td class="sl">1</td>
                                <td><select name="rows[0][factory_id]" class="form-control searchable-select">@foreach($factories as $factory)<option value="{{ $factory->id }}">{{ $factory->name }}</option>@endforeach</select></td>
                                <td><select name="rows[0][buyer_id]" class="form-control searchable-select">@foreach($buyers as $buyer)<option value="{{ $buyer->id }}">{{ $buyer->name }}</option>@endforeach</select></td>
                                <td><select name="rows[0][brand_id]" class="form-control searchable-select">@foreach($brands as $brand)<option value="{{ $brand->id }}">{{ $brand->name }}</option>@endforeach</select></td>
                                <td><select name="rows[0][season_id]" class="form-control searchable-select">@foreach($seasons as $season)<option value="{{ $season->id }}">{{ $season->name }}</option>@endforeach</select></td>
                                <td><input type="text" name="rows[0][style]" class="form-control"></td>
                                <td><input type="text" name="rows[0][job_no]" class="form-control"></td>
                                <td><input type="text" name="rows[0][fabrication]" class="form-control"></td>
                                <td><input type="date" name="rows[0][order_booking_date]" class="form-control"></td>
                                <td><input type="date" name="rows[0][delivery_date]" class="form-control"></td>
                                <td><input type="file" name="rows[0][image]" class="form-control" accept="image/*"></td>
                                <td><input type="number" step="0.01" name="rows[0][ticket_qty]" class="form-control"></td>
                                <td><input type="number" step="0.01" name="rows[0][pac]" class="form-control"></td>
                                <td><input type="number" step="0.01" name="rows[0][order_qty]" class="form-control order-qty"></td>
                                <td><input type="number" step="0.01" name="rows[0][extra_purchase_percentage]" class="form-control extra-purchase"></td>
                                <td><input type="number" step="0.01" name="rows[0][order_qty_with_percentage]" class="form-control qty-with-percent" readonly></td>
                                <td><input type="number" step="0.01" name="rows[0][garment_fob_price]" class="form-control fob-price"></td>
                                <td><input type="number" step="0.01" name="rows[0][total_garment_value]" class="form-control total-garment-value" readonly></td>
                                <td><select name="rows[0][accessories_item]" class="form-control searchable-select">@foreach($accessoriesItems as $item)<option value="{{ $item->id }}">{{ $item->name }}</option>@endforeach</select></td>
                                <td><select name="rows[0][accessories_name_id]" class="form-control searchable-select">@foreach($accessoriesNames as $name)<option value="{{ $name->id }}">{{ $name->name }}</option>@endforeach</select></td>
                                <td><select name="rows[0][supplier_id]" class="form-control searchable-select">@foreach($suppliers as $supplier)<option value="{{ $supplier->id }}">{{ $supplier->name }}</option>@endforeach</select></td>
                                <td><select name="rows[0][buyer_nominated]" class="form-control"><option value="">Select</option><option value="Nominated">Nominated</option><option value="Non Nominated">Non Nominated</option></select></td>
                                <td><input type="number" step="0.0001" name="rows[0][cost_per_pcs]" class="form-control"></td>
                                <td><input type="number" step="0.0001" name="rows[0][cost_per_dzn]" class="form-control"></td>
                                <td><input type="number" step="0.0001" name="rows[0][acc_value]" class="form-control acc-value" readonly></td>
                                <td><input type="number" step="0.0001" name="rows[0][accessories_cost_percentage]" class="form-control"></td>
                                <td><input type="number" step="0.0001" name="rows[0][accessories_rate]" class="form-control accessories-rate"></td>
                                <td><select name="rows[0][unit_id]" class="form-control searchable-select">@foreach($units as $unit)<option value="{{ $unit->id }}">{{ $unit->name }}</option>@endforeach</select></td>
                                <td><textarea name="rows[0][remarks]" class="form-control"></textarea></td>
                                <td><button type="button" class="btn btn-danger btn-xs remove-row" style="font-size: 9px; padding: 2px 6px;">Remove</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="mb-3">
                    <button type="button" id="add-row" class="btn btn-secondary btn-sm">Add Row</button>
                    <button type="submit" class="btn btn-success btn-sm">Save</button>
                    <a href="{{ route('accessoriesrequisition.requisitions.index') }}" class="btn btn-secondary btn-sm">Cancel</a>
                </div>
            </div>
        </div>
    </form>
    <!-- Hidden template row for cloning: must be outside the form and visible to JS -->
    <table style="display: none;" id="accessories-row-template-table">
        <tbody>
            <tr id="accessories-row-template">
                <td class="sl">1</td>
                <td><select name="template[factory_id]" class="form-control searchable-select">@foreach($factories as $factory)<option value="{{ $factory->id }}">{{ $factory->name }}</option>@endforeach</select></td>
                <td><select name="template[buyer_id]" class="form-control searchable-select">@foreach($buyers as $buyer)<option value="{{ $buyer->id }}">{{ $buyer->name }}</option>@endforeach</select></td>
                <td><select name="template[brand_id]" class="form-control searchable-select">@foreach($brands as $brand)<option value="{{ $brand->id }}">{{ $brand->name }}</option>@endforeach</select></td>
                <td><select name="template[season_id]" class="form-control searchable-select">@foreach($seasons as $season)<option value="{{ $season->id }}">{{ $season->name }}</option>@endforeach</select></td>
                <td><input type="text" name="template[style]" class="form-control"></td>
                <td><input type="text" name="template[job_no]" class="form-control"></td>
                <td><input type="text" name="template[fabrication]" class="form-control"></td>
                <td><input type="date" name="template[order_booking_date]" class="form-control"></td>
                <td><input type="date" name="template[delivery_date]" class="form-control"></td>
                <td><input type="file" name="template[image]" class="form-control" accept="image/*"></td>
                <td><input type="number" step="0.01" name="template[ticket_qty]" class="form-control"></td>
                <td><input type="number" step="0.01" name="template[pac]" class="form-control"></td>
                <td><input type="number" step="0.01" name="template[order_qty]" class="form-control order-qty"></td>
                <td><input type="number" step="0.01" name="template[extra_purchase_percentage]" class="form-control extra-purchase"></td>
                <td><input type="number" step="0.01" name="template[order_qty_with_percentage]" class="form-control qty-with-percent" readonly></td>
                <td><input type="number" step="0.01" name="template[garment_fob_price]" class="form-control fob-price"></td>
                <td><input type="number" step="0.01" name="template[total_garment_value]" class="form-control total-garment-value" readonly></td>
                <td><select name="template[accessories_item]" class="form-control searchable-select">@foreach($accessoriesItems as $item)<option value="{{ $item->id }}">{{ $item->name }}</option>@endforeach</select></td>
                <td><select name="template[accessories_name_id]" class="form-control searchable-select">@foreach($accessoriesNames as $name)<option value="{{ $name->id }}">{{ $name->name }}</option>@endforeach</select></td>
                <td><select name="template[supplier_id]" class="form-control searchable-select">@foreach($suppliers as $supplier)<option value="{{ $supplier->id }}">{{ $supplier->name }}</option>@endforeach</select></td>
                <td><select name="template[buyer_nominated]" class="form-control"><option value="">Select</option><option value="Nominated">Nominated</option><option value="Non Nominated">Non Nominated</option></select></td>
                <td><input type="number" step="0.0001" name="template[cost_per_pcs]" class="form-control"></td>
                <td><input type="number" step="0.0001" name="template[cost_per_dzn]" class="form-control"></td>
                <td><input type="number" step="0.0001" name="template[acc_value]" class="form-control acc-value" readonly></td>
                <td><input type="number" step="0.0001" name="template[accessories_cost_percentage]" class="form-control"></td>
                <td><input type="number" step="0.0001" name="template[accessories_rate]" class="form-control accessories-rate"></td>
                <td><select name="template[unit_id]" class="form-control searchable-select">@foreach($units as $unit)<option value="{{ $unit->id }}">{{ $unit->name }}</option>@endforeach</select></td>
                <td><textarea name="template[remarks]" class="form-control"></textarea></td>
                <td><button type="button" class="btn btn-danger btn-xs remove-row" style="font-size: 9px; padding: 2px 6px;">Remove</button></td>
            </tr>
        </tbody>
    </table>
@endsection
<style>
    /* ===== Table styling like index page ===== */
    #accessories-create-table{
        border-collapse: collapse;
        width: 100%;
        font-size: 12px;
        table-layout: fixed; /* consistent column widths */
    }
    #accessories-create-table th,
    #accessories-create-table td{
        padding: 6px 8px;
        height: 32px;
        white-space: nowrap;
        border: 1px solid #e5e7eb;
        vertical-align: middle;
        overflow: hidden;
        text-overflow: ellipsis;
        background: transparent;
    }
    #accessories-create-table thead th{
        background-color: #eef2f5;
        font-weight: 600;
    }
    #accessories-create-table tbody tr:nth-child(even){
        background-color: #ffffff;
    }
    #accessories-create-table tbody tr:nth-child(odd){
        background-color: #fdfdfd;
    }

    /* ===== Fixed column widths (Accessories) ===== */
    #accessories-create-table th:nth-child(1),
    #accessories-create-table td:nth-child(1){ width: 40px; }   /* S/L */

    #accessories-create-table th:nth-child(2),
    #accessories-create-table td:nth-child(2){ width: 140px; }  /* Factory */
    #accessories-create-table th:nth-child(3),
    #accessories-create-table td:nth-child(3){ width: 140px; }  /* Buyer */
    #accessories-create-table th:nth-child(4),
    #accessories-create-table td:nth-child(4){ width: 140px; }  /* Brand */
    #accessories-create-table th:nth-child(5),
    #accessories-create-table td:nth-child(5){ width: 140px; }  /* Season */

    #accessories-create-table th:nth-child(6),
    #accessories-create-table td:nth-child(6){ width: 120px; }  /* Style */
    #accessories-create-table th:nth-child(7),
    #accessories-create-table td:nth-child(7){ width: 120px; }  /* JOB List */
    #accessories-create-table th:nth-child(8),
    #accessories-create-table td:nth-child(8){ width: 160px; }  /* Fabrication */

    #accessories-create-table th:nth-child(9),
    #accessories-create-table td:nth-child(9){ width: 140px; }  /* Ord Rcvd date */
    #accessories-create-table th:nth-child(10),
    #accessories-create-table td:nth-child(10){ width: 140px; } /* Delivery Date */

    #accessories-create-table th:nth-child(11),
    #accessories-create-table td:nth-child(11){ width: 150px; } /* Images */

    #accessories-create-table th:nth-child(12),
    #accessories-create-table td:nth-child(12){ width: 120px; } /* Ticket Qty */
    #accessories-create-table th:nth-child(13),
    #accessories-create-table td:nth-child(13){ width: 120px; } /* Pac */

    #accessories-create-table th:nth-child(14),
    #accessories-create-table td:nth-child(14){ width: 140px; } /* Order Quantity */
    #accessories-create-table th:nth-child(15),
    #accessories-create-table td:nth-child(15){ width: 140px; } /* Extra Purchase % */
    #accessories-create-table th:nth-child(16),
    #accessories-create-table td:nth-child(16){ width: 160px; } /* Order Qty With (%) */

    #accessories-create-table th:nth-child(17),
    #accessories-create-table td:nth-child(17){ width: 160px; } /* Garment FOB Price */
    #accessories-create-table th:nth-child(18),
    #accessories-create-table td:nth-child(18){ width: 170px; } /* Total Garment Value $ */

    #accessories-create-table th:nth-child(19),
    #accessories-create-table td:nth-child(19){ width: 160px; } /* Accessories Item */
    #accessories-create-table th:nth-child(20),
    #accessories-create-table td:nth-child(20){ width: 160px; } /* Acc. Name */
    #accessories-create-table th:nth-child(21),
    #accessories-create-table td:nth-child(21){ width: 160px; } /* Supplier */

    #accessories-create-table th:nth-child(22),
    #accessories-create-table td:nth-child(22){ width: 170px; } /* Buyer Nominated or Not */

    #accessories-create-table th:nth-child(23),
    #accessories-create-table td:nth-child(23){ width: 170px; } /* Cost Per Pcs Garment */
    #accessories-create-table th:nth-child(24),
    #accessories-create-table td:nth-child(24){ width: 170px; } /* Cost Per DZN Garments */

    #accessories-create-table th:nth-child(25),
    #accessories-create-table td:nth-child(25){ width: 140px; } /* Acc Value */
    #accessories-create-table th:nth-child(26),
    #accessories-create-table td:nth-child(26){ width: 180px; } /* Accessories Cost (%) From Order Value */

    #accessories-create-table th:nth-child(27),
    #accessories-create-table td:nth-child(27){ width: 170px; } /* Rate for Accessories item $ */
    #accessories-create-table th:nth-child(28),
    #accessories-create-table td:nth-child(28){ width: 120px; } /* Unit */

    #accessories-create-table th:nth-child(29),
    #accessories-create-table td:nth-child(29){ width: 200px; } /* Remarks */

    #accessories-create-table th:nth-child(30),
    #accessories-create-table td:nth-child(30){ width: 90px; }  /* Actions */


    /* ===== Input/select styling like index page ===== */
    #accessories-create-table input.form-control,
    #accessories-create-table select.form-control,
    #accessories-create-table textarea.form-control{
        border: none !important;
        border-bottom: 1px solid #cfd8dc !important;
        background-color: transparent !important;
        font-size: 11px !important;
        padding: 0 4px !important;
        width: 100% !important;
        height: 24px !important;
        box-sizing: border-box !important;
    }
    #accessories-create-table input[type="date"].form-control{
        font-size: 9px !important;
    }
    #accessories-create-table input[type="file"].form-control{
        font-size: 9px !important;
        height: 24px !important;
        padding-top: 2px !important;
    }
    #accessories-create-table select.form-control{
        font-size: 9px !important;
    }
    #accessories-create-table textarea.form-control{
        height: 24px !important;
        resize: vertical;
    }

    /* ===== Select2 fit within cell ===== */
    #accessories-create-table .select2-container{
        width: 100% !important;
    }
    .select2-container--bootstrap-5 .select2-selection{
        font-size: 10px !important;
        min-height: 24px !important;
        height: 24px !important;
        border: none !important;
        border-bottom: 1px solid #cfd8dc !important;
        border-radius: 0 !important;
        background: transparent !important;
        display: flex !important;
        align-items: center !important;
    }
    .select2-container--bootstrap-5 .select2-selection__rendered{
        font-size: 10px !important;
        line-height: 24px !important;
        padding: 0 4px !important;
    }
    .select2-container--bootstrap-5 .select2-selection__arrow{
        display:none !important;
    }

    .table-responsive{
        overflow-x: auto;
        max-height: 70vh;
        -webkit-overflow-scrolling: touch;
    }
    /* Native select dropdown */
    #accessories-create-table select.form-control {
        font-size: 9px !important;   /* field text */
    }

    /* Select2 dropdown list (options) smaller */
    .select2-container--bootstrap-5 .select2-results__option {
        font-size: 9px !important;   /* dropdown option text ছোট */
        padding: 4px 6px !important; /* compact */
    }

    /* Select2 search box inside dropdown smaller */
    .select2-container--bootstrap-5 .select2-search--dropdown .select2-search__field {
        font-size: 9px !important;
        padding: 4px 6px !important;
    }

    /* Select2 dropdown overall font */
    .select2-container--bootstrap-5 .select2-dropdown {
        font-size: 9px !important;
    }
</style>



@section('scripts')

    <!-- Select2 JS - Load after jQuery with robust fallback and polling -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.full.min.js"
        onload="console.log('✅ Select2 CDN 1 loaded')"
        onerror="console.log('❌ Select2 CDN 1 failed, trying fallback...'); loadSelect2Fallback()">
    </script>
    <script>
    function loadSelect2Fallback() {
        var script = document.createElement('script');
        script.src = 'https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/js/select2.full.min.js';
        script.onload = function() {
            console.log('✅ Select2 CDN 2 (fallback) loaded');
        };
        script.onerror = function() {
            console.error('❌ Both Select2 CDNs failed to load');
        };
        document.head.appendChild(script);
    }

    function waitForSelect2(callback, maxAttempts = 80, delay = 250) {
        var attempts = 0;
        function check() {
            attempts++;
            if (window.jQuery && window.jQuery.fn && window.jQuery.fn.select2) {
                console.log('✅ Select2 is available after', attempts, 'attempts');
                callback();
                return;
            }
            if (attempts === 40) {
                // Try fallback loader again if not loaded after 40 attempts
                console.warn('⚠️ Retrying Select2 fallback loader...');
                loadSelect2Fallback();
            }
            if (attempts < maxAttempts) {
                setTimeout(check, delay);
            } else {
                console.error('❌ Select2 failed to load after', maxAttempts, 'attempts');
            }
        }
        check();
    }

    window.initializeSelect2 = function(container) {
        var selects = (container.querySelectorAll ? container.querySelectorAll('.searchable-select') : $(container).find('.searchable-select'));
        for (var i = 0; i < selects.length; i++) {
            var select = selects[i];
            if (window.jQuery && window.jQuery.fn && window.jQuery.fn.select2 && !select.classList.contains('select2-hidden-accessible')) {
                window.jQuery(select).select2({
                    theme: 'bootstrap-5',
                    width: '100%',
                    placeholder: select.getAttribute('data-placeholder') || 'Select...',
                    allowClear: false,
                    minimumResultsForSearch: 0
                });
            }
        }
    };

    waitForSelect2(function() {
        window.initializeSelect2(document.getElementById('accessories-create-table'));
    });

    $(function() {
        // Add row
            $('#add-row').on('click', function() {
                var rowCount = $('#accessories-rows tr').length;
                var $lastRow = $('#accessories-rows tr:last');
                var $templateRow = $('#accessories-row-template');
                var $newRow = $templateRow.clone();
                $newRow.removeAttr('id');
                $newRow.find('.sl').text(rowCount + 1);
                // Update all form names and copy values from last row
                $newRow.find('select, input, textarea').each(function() {
                    var templateName = $(this).attr('name');
                    if (templateName) {
                        var fieldName = templateName.replace('template[', '').replace(']', '');
                        var newName = 'rows[' + rowCount + '][' + fieldName + ']';
                        $(this).attr('name', newName);
                        // Copy value from corresponding field in last row
                        var $corresponding = $lastRow.find('[name="rows[' + (rowCount - 1) + '][' + fieldName + ']"]');
                        if ($corresponding.length && this.type !== 'file') {
                            if (this.tagName === 'SELECT') {
                                $(this).val($corresponding.val());
                            } else {
                                $(this).val($corresponding.val());
                            }
                        } else {
                            $(this).val('');
                        }
                        // Ensure editable
                        $(this).removeAttr('disabled');
                        if (!this.readOnly && !['acc_value', 'order_qty_with_percentage', 'total_garment_value'].includes(fieldName)) {
                            $(this).removeAttr('readonly');
                        }
                    }
                });
                $('#accessories-rows').append($newRow);
                // Add file change listener for new row
                $newRow.find('input[type="file"]').on('change', function() {
                    // Optionally show filename somewhere
                });
                // Remove all orphaned Select2 containers in the table before appending
                // Remove all orphaned Select2 containers from the table before initializing
                $('#accessories-create-table .select2-container').remove();
                // Destroy Select2 only on initialized elements
                $('#accessories-create-table .searchable-select').each(function() {
                    if ($(this).hasClass('select2-hidden-accessible')) {
                        try { $(this).select2('destroy'); } catch(e) {}
                        $(this).removeClass('select2-hidden-accessible');
                    }
                });
                $('#accessories-rows').append($newRow);
                // Debug log
                console.log('🟢 Appended new row, initializing Select2 for all rows...');
                setTimeout(function() {
                    waitForSelect2(function() {
                        console.log('🟢 Initializing Select2 for all .searchable-select in table...');
                        window.initializeSelect2(document.getElementById('accessories-create-table'));
                        // Force reflow and event trigger for Select2
                        $('#accessories-create-table .searchable-select').each(function() {
                            $(this).trigger('change.select2');
                        });
                    });
                }, 400);
                calculateRow($newRow);
            });
            
        // ...existing code for calculation and remove row...

        // Calculation logic for each row
        function calculateRow($row) {
            var ticketQty = parseFloat($row.find('[name$="[ticket_qty]"]').val()) || 0;
            var pac = parseFloat($row.find('[name$="[pac]"]').val()) || 0;
            var orderQty = ticketQty * pac;
            $row.find('.order-qty').val(orderQty ? orderQty.toFixed(2) : '');

            var extraPercent = parseFloat($row.find('.extra-purchase').val()) || 0;
            var qtyWithPercent = orderQty + (orderQty * extraPercent / 100);
            $row.find('.qty-with-percent').val(qtyWithPercent ? qtyWithPercent.toFixed(2) : '');

            var fobPrice = parseFloat($row.find('.fob-price').val()) || 0;
            var totalGarmentValue = orderQty * fobPrice;
            $row.find('.total-garment-value').val(qtyWithPercent && fobPrice ? totalGarmentValue.toFixed(2) : '');

            var costPerPcs = parseFloat($row.find('[name$="[cost_per_pcs]"]').val()) || 0;
            var costPerDzn = costPerPcs * 12;
            $row.find('[name$="[cost_per_dzn]"]').val(costPerDzn ? costPerDzn.toFixed(2) : '');

            var accValue = qtyWithPercent * costPerPcs;
            $row.find('.acc-value').val(qtyWithPercent && costPerPcs ? accValue.toFixed(2) : '');

            var accessoriesCostPercent = (totalGarmentValue > 0) ? ((accValue / totalGarmentValue) * 100) : 0;
            $row.find('[name$="[accessories_cost_percentage]"]').val(accessoriesCostPercent ? accessoriesCostPercent.toFixed(2) : '');
        }

        $(document).on('input', '.order-qty, .extra-purchase, .fob-price, .accessories-rate', function() {
            var $row = $(this).closest('tr');
            calculateRow($row);
        });

        $(document).on('change', '.order-qty, .extra-purchase, .fob-price, .accessories-rate, [name$="[ticket_qty]"], [name$="[pac]"], [name$="[cost_per_pcs]"], [name$="[cost_per_dzn]"], [name$="[accessories_cost_percentage]"]', function() {
            var $row = $(this).closest('tr');
            calculateRow($row);
        });

        $('#accessories-rows tr').each(function() {
            calculateRow($(this));
        });
    });
    </script>
@endsection
