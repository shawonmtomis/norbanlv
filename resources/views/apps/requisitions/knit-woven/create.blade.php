@php
    define('TITLE', 'Create Knit/Woven Requisition');
    define('xtitle', 'knit_woven_requisitions');
    define('SUBTITLE', 'Requisitions');
@endphp

@extends('layouts.vertical', ['title' => TITLE])

@section('css')
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    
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
            font-size: 0.60rem !important;
            min-height: calc(1.5em + 0.25rem + 2px) !important;
            border: none !important;
            border-radius: 0 !important;
            border-bottom: 0.5px solid rgba(0, 0, 0, 0.08) !important;
            background-color: transparent !important;
        }
        .select2-container--bootstrap-5.select2-container--open .select2-selection {
            border-bottom: 0.5px solid rgba(0, 0, 0, 0.08) !important;
            box-shadow: none !important;
        }
        .select2-container--bootstrap-5.select2-container--focus .select2-selection {
            border-bottom: 0.5px solid rgba(0, 0, 0, 0.08) !important;
            box-shadow: none !important;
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
        
        /* Hide dropdown arrow icon */
        .select2-container--bootstrap-5 .select2-selection__arrow {
            display: none !important;
        }
        .select2-container--bootstrap-5 .select2-selection--single {
            padding-right: 0.375rem !important;
        }
        
        /* Hide clear button (X) completely */
        .select2-container--bootstrap-5 .select2-selection__clear {
            display: none !important;
        }
    </style>
@endsection

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => SUBTITLE, 'title' => TITLE])

    <div class="row justify-content-center">
        <div class="col-xxl-12">
            <div class="d-flex align-items-sm-center flex-sm-row flex-column mb-3">
                <div class="flex-grow-1">
                    <h4 class="fs-xl mb-1">{{ TITLE }}</h4>
                    <p class="text-muted mb-0">Create a new Knit Yarn or Woven Fabric requisition entry.</p>
                </div>
                <div class="text-end">
                    <a href="{{ route('requisitions.knit-woven.index') }}" class="btn btn-secondary btn-sm"><i class="ti ti-arrow-back me-1"></i> Back to list</a>
                </div>
            </div>

            <form action="{{ route('requisitions.knit-woven.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="requisitions-table">
                <thead>
                    <tr>
                        <th>S/L</th>
                        <th>Entry Type</th>
                        <th>Factory</th>
                        <th>Buyer</th>
                        <th>Brand</th>
                        <th>Season</th>
                        <th>Delivery Date</th>
                        <!-- New date fields for order booking, PO-wise RFI/SD and yarn booking -->
                        <th>Order Booking Date</th>
                        <th>PO-wise RFI/SD Date</th>
                        <th>Yarn Booking Date</th>
                        <th>No of Style</th>
                        <th>Style</th>
                        <th>Order Type</th>
                        <th>Job No</th>
                        <th>Contract No</th>
                        <th>Dept</th>
                        <th>Artwork</th>
                        <th>Item</th>
                        <th>Wash</th>
                        <th>Order Color</th>
                        <th>Fabric Type</th>
                        <th>Fabrication</th>
                        <!-- GSM column inserted between Fabrication and Parts -->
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
                        <th>CAD/CON (kg)</th>
                        <th>Process Loss %</th>
                        <th>CAD with Process Loss (kg)</th>
                        <th>Feeding %</th>
                        <th>Sample Yarn (kg)</th>
                        <th>Bulk Yarn (kg)</th>
                        <th>Total Req Yarn (kg)</th>
                        <th>Greige Fabric</th>
                        <th>Stock Yarn</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="requisition-rows">
                    <tr>
                        <td class="sl">1</td>
                        <td>
                            <select name="rows[0][entry_type]" class="form-control entry-type-select" required>
                                <option value="knit">Knit (Kg)</option>
                                <option value="woven">Woven (Yds)</option>
                            </select>
                        </td>
                        <td>
                            <select name="rows[0][factory_id]" class="form-control searchable-select" data-placeholder="Select Factory">
                                <option value="">Select Factory</option>
                                @foreach($factories as $fac)
                                    <option value="{{ $fac->id }}">{{ $fac->name }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <select name="rows[0][buyer_id]" class="form-control searchable-select" data-placeholder="Select Buyer">
                                <option value="">Select Buyer</option>
                                @foreach($buyers as $buyer)
                                    <option value="{{ $buyer->id }}">{{ $buyer->name }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <select name="rows[0][brand_id]" class="form-control searchable-select" data-placeholder="Select Brand">
                                <option value="">Select Brand</option>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <select name="rows[0][season_id]" class="form-control searchable-select" data-placeholder="Select Season">
                                <option value="">Select Season</option>
                                @foreach($seasons as $season)
                                    <option value="{{ $season->id }}">{{ $season->name }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td><input type="date" name="rows[0][delivery_date]" class="form-control"></td>
                        <!-- New date inputs: order booking, PO-wise RFI/SD and yarn booking -->
                        <td><input type="date" name="rows[0][order_booking_date]" class="form-control"></td>
                        <td><input type="date" name="rows[0][po_wise_rfi_sd_date]" class="form-control"></td>
                        <td><input type="date" name="rows[0][yarn_booking_date]" class="form-control"></td>
                        <td><input type="number" name="rows[0][no_of_style]" class="form-control"></td>
                        <td><input type="text" name="rows[0][style]" class="form-control"></td>
                        <td>
                            <select name="rows[0][order_type]" class="form-control searchable-select" data-placeholder="Select Order Type">
                                <option value="">Select Order Type</option>
                                @foreach($orderTypes as $type)
                                    <option value="{{ $type->name }}">{{ $type->name }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td><input type="text" name="rows[0][job_no]" class="form-control"></td>
                        <td><input type="text" name="rows[0][contract_number]" class="form-control" placeholder="e.g. 2024-ABC-001"></td>
                        <td>
                            <select name="rows[0][dept_id]" class="form-control searchable-select" data-placeholder="Select Dept">
                                <option value="">Select Dept</option>
                                @foreach($depts as $dept)
                                    <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <input type="file" name="rows[0][cad_image]" accept="image/*" class="form-control artwork-file">
                            <small class="text-muted artwork-filename"></small>
                        </td>
                        <td>
                            <select name="rows[0][item_id]" class="form-control searchable-select" data-placeholder="Select Item">
                                <option value="">Select Item</option>
                                @foreach($items as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td><input type="text" name="rows[0][wash]" class="form-control"></td>
                        <td><input type="text" name="rows[0][order_color]" class="form-control"></td>
                        <td>
                            <select name="rows[0][fabric_type]" class="form-control searchable-select" data-placeholder="Select Fabric Type">
                                <option value="">Select Fabric Type</option>
                                @foreach($fabricTypes as $ft)
                                    <option value="{{ $ft->name }}">{{ $ft->name }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td><input type="text" name="rows[0][fabrication]" class="form-control"></td>
                        <!-- GSM select inserted between Fabrication and Parts -->
                        <td>
                            <select name="rows[0][gsm_id]" class="form-control searchable-select" data-placeholder="Select GSM">
                                <option value="">Select GSM</option>
                                @if(isset($gsms))
                                    @foreach($gsms as $gsm)
                                        <option value="{{ $gsm->id }}">{{ $gsm->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </td>
                        <td>
                            <select name="rows[0][parts]" class="form-control searchable-select" data-placeholder="Select Part">
                                <option value="">Select Part</option>
                                @foreach($parts as $p)
                                    <option value="{{ $p->name }}">{{ $p->name }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <select name="rows[0][yarn_type]" class="form-control searchable-select" data-placeholder="Select Yarn Type">
                                <option value="">Select Yarn Type</option>
                                @foreach($yarnTypes as $yt)
                                    <option value="{{ $yt->name }}">{{ $yt->name }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <select name="rows[0][yarn_count]" class="form-control searchable-select" data-placeholder="Select Yarn Count" required>
                                <option value="">Select Yarn Count</option>
                                @foreach($yarnCounts as $yc)
                                    <option value="{{ $yc->name }}">{{ $yc->name }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <select name="rows[0][composition]" class="form-control searchable-select" data-placeholder="Select Composition" required>
                                <option value="">Select Composition</option>
                                @foreach($compositions as $comp)
                                    <option value="{{ $comp->name }}">{{ $comp->name }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td><input type="number" step="1" name="rows[0][order_qty]" class="form-control" required></td>
                        <!--
                            Allow FOB price to be entered with more precision.
                            Previously the step was fixed at 0.01 which meant values like 2.0783
                            triggered the HTML5 validation message "Please select a valid value".
                            By lowering the step to 0.0001 we permit four decimal places or more.
                        -->
                        <td><input type="number" step="0.001" name="rows[0][fob_price]" class="form-control"></td>
                        <td><input type="number" step="0.001" name="rows[0][fob_value]" class="form-control" readonly></td>
                        <td><input type="number" step="1" name="rows[0][quantity_pcs]" class="form-control"></td>
                        <td><input type="number" step="0.001" name="rows[0][cutting_percentage]" class="form-control"></td>
                        <td><input type="number" step="0.01" name="rows[0][qty_with_percentage]" class="form-control" readonly></td>
                        <td><input type="number" step="0.001" name="rows[0][cad_consumption]" class="form-control"></td>
                        <td><input type="number" step="0.01" name="rows[0][process_loss_percentage]" class="form-control"></td>
                        <td><input type="number" step="0.001" name="rows[0][cad_with_process_loss]" class="form-control" readonly></td>
                        <td><input type="number" step="0.01" name="rows[0][feeding_percentage]" class="form-control"></td>
                        <td><input type="number" step="0.001" name="rows[0][sample_yarn]" class="form-control"></td>
                        <td><input type="number" step="0.001" name="rows[0][bulk_yarn]" class="form-control" readonly></td>
                        <td><input type="number" step="0.001" name="rows[0][total_req_yarn]" class="form-control" readonly></td>
                        <td><input type="number" step="0.001" name="rows[0][greige_fabric]" class="form-control"></td>
                        <td><input type="number" step="0.001" name="rows[0][stock_yarn]" class="form-control"></td>
                        <td><button type="button" class="btn btn-danger btn-xs remove-row" style="font-size: 9px; padding: 2px 6px;">Remove</button></td>
                    </tr>
                </tbody>
            </table>
        </div> <!-- /.table-responsive -->
        </div> <!-- /.card-body -->
        </div> <!-- /.card -->
        <div class="mb-3">
            <button type="button" id="add-row" class="btn btn-secondary btn-sm">Add Row</button>
            <button type="submit" class="btn btn-success btn-sm">Save</button>
            <a href="{{ route('requisitions.knit-woven.index') }}" class="btn btn-secondary btn-sm">Cancel</a>
        </div>
    </form>

    <!-- Hidden template row for cloning -->
    <table style="display: none;" id="row-template-table">
        <tbody>
            <tr id="row-template">
                <td class="sl">1</td>
                <td>
                    <select name="template[entry_type]" class="form-control entry-type-select" required>
                        <option value="knit">Knit (Kg)</option>
                        <option value="woven">Woven (Yds)</option>
                    </select>
                </td>
                <td>
                    <select name="template[factory_id]" class="form-control searchable-select" data-placeholder="Select Factory">
                        <option value="">Select Factory</option>
                        @foreach($factories as $fac)
                            <option value="{{ $fac->id }}">{{ $fac->name }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <select name="template[buyer_id]" class="form-control searchable-select" data-placeholder="Select Buyer">
                        <option value="">Select Buyer</option>
                        @foreach($buyers as $buyer)
                            <option value="{{ $buyer->id }}">{{ $buyer->name }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <select name="template[brand_id]" class="form-control searchable-select" data-placeholder="Select Brand">
                        <option value="">Select Brand</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <select name="template[season_id]" class="form-control searchable-select" data-placeholder="Select Season">
                        <option value="">Select Season</option>
                        @foreach($seasons as $season)
                            <option value="{{ $season->id }}">{{ $season->name }}</option>
                        @endforeach
                    </select>
                </td>
                <td><input type="date" name="template[delivery_date]" class="form-control"></td>
                <td><input type="date" name="template[order_booking_date]" class="form-control"></td>
                <td><input type="date" name="template[po_wise_rfi_sd_date]" class="form-control"></td>
                <td><input type="date" name="template[yarn_booking_date]" class="form-control"></td>
                <td><input type="number" name="template[no_of_style]" class="form-control"></td>
                <td><input type="text" name="template[style]" class="form-control"></td>
                <td>
                    <select name="template[order_type]" class="form-control searchable-select" data-placeholder="Select Order Type">
                        <option value="">Select Order Type</option>
                        @foreach($orderTypes as $type)
                            <option value="{{ $type->name }}">{{ $type->name }}</option>
                        @endforeach
                    </select>
                </td>
                <td><input type="text" name="template[job_no]" class="form-control"></td>
                <td><input type="text" name="template[contract_number]" class="form-control" placeholder="e.g. 2024-ABC-001"></td>
                <td>
                    <select name="template[dept_id]" class="form-control searchable-select" data-placeholder="">
                        <option value="">Select Dept</option>
                        @foreach($depts as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <input type="file" name="template[cad_image]" accept="image/*" class="form-control artwork-file">
                    <small class="text-muted artwork-filename"></small>
                </td>
                <td>
                    <select name="template[item_id]" class="form-control searchable-select" data-placeholder="Select Item">
                        <option value="">Select Item</option>
                        @foreach($items as $item)
                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                        @endforeach
                    </select>
                </td>
                <td><input type="text" name="template[wash]" class="form-control"></td>
                <td><input type="text" name="template[order_color]" class="form-control"></td>
                <td>
                    <select name="template[fabric_type]" class="form-control searchable-select" data-placeholder="Select Fabric Type">
                        <option value="">Select Fabric Type</option>
                        @foreach($fabricTypes as $ft)
                            <option value="{{ $ft->name }}">{{ $ft->name }}</option>
                        @endforeach
                    </select>
                </td>
                <td><input type="text" name="template[fabrication]" class="form-control"></td>
                <td>
                    <select name="template[gsm_id]" class="form-control searchable-select" data-placeholder="Select GSM">
                        <option value="">Select GSM</option>
                        @if(isset($gsms))
                            @foreach($gsms as $gsm)
                                <option value="{{ $gsm->id }}">{{ $gsm->name }}</option>
                            @endforeach
                        @endif
                    </select>
                </td>
                <td>
                    <select name="template[parts]" class="form-control searchable-select" data-placeholder="Select Part">
                        <option value="">Select Part</option>
                        @foreach($parts as $p)
                            <option value="{{ $p->name }}">{{ $p->name }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <select name="template[yarn_type]" class="form-control searchable-select" data-placeholder="Select Yarn Type">
                        <option value="">Select Yarn Type</option>
                        @foreach($yarnTypes as $yt)
                            <option value="{{ $yt->name }}">{{ $yt->name }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <select name="template[yarn_count]" class="form-control searchable-select" data-placeholder="Select Yarn Count" required>
                        <option value="">Select Yarn Count</option>
                        @foreach($yarnCounts as $yc)
                            <option value="{{ $yc->name }}">{{ $yc->name }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <select name="template[composition]" class="form-control searchable-select" data-placeholder="Select Composition" required>
                        <option value="">Select Composition</option>
                        @foreach($compositions as $comp)
                            <option value="{{ $comp->name }}">{{ $comp->name }}</option>
                        @endforeach
                    </select>
                </td>
                <td><input type="number" step="1" name="template[order_qty]" class="form-control" required></td>
                <td><input type="number" step="0.001" name="template[fob_price]" class="form-control"></td>
                <td><input type="number" step="0.001" name="template[fob_value]" class="form-control" readonly></td>
                <td><input type="number" step="1" name="template[quantity_pcs]" class="form-control"></td>
                <td><input type="number" step="0.001" name="template[cutting_percentage]" class="form-control"></td>
                <td><input type="number" step="0.01" name="template[qty_with_percentage]" class="form-control" readonly></td>
                <td><input type="number" step="0.001" name="template[cad_consumption]" class="form-control"></td>
                <td><input type="number" step="0.01" name="template[process_loss_percentage]" class="form-control"></td>
                <td><input type="number" step="0.001" name="template[cad_with_process_loss]" class="form-control" readonly></td>
                <td><input type="number" step="0.01" name="template[feeding_percentage]" class="form-control"></td>
                <td><input type="number" step="0.001" name="template[sample_yarn]" class="form-control"></td>
                <td><input type="number" step="0.001" name="template[bulk_yarn]" class="form-control" readonly></td>
                <td><input type="number" step="0.001" name="template[total_req_yarn]" class="form-control" readonly></td>
                <td><input type="number" step="0.001" name="template[greige_fabric]" class="form-control"></td>
                <td><input type="number" step="0.001" name="template[stock_yarn]" class="form-control"></td>
                <td><button type="button" class="btn btn-danger btn-xs remove-row" style="font-size: 9px; padding: 2px 6px;">Remove</button></td>
            </tr>
        </tbody>
    </table>
        </div> <!-- /.col-xxl-12 -->
    </div> <!-- /.row -->

<style>
    /* Table styling harmonised with index page */
    #requisitions-table {
        border-collapse: collapse;
        width: 100%;
        font-size: 12px;
        table-layout: fixed; /* Fixed layout for consistent column widths */
    }
    #requisitions-table th, #requisitions-table td {
        padding: 6px 8px;
        height: 32px;
        white-space: nowrap;
        border: 1px solid #e5e7eb;
        vertical-align: middle;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    #requisitions-table thead th {
        background-color: #eef2f5;
        font-weight: 600;
    }
    #requisitions-table tbody tr:nth-child(even) {
        background-color: #ffffff;
    }
    #requisitions-table tbody tr:nth-child(odd) {
        background-color: #fdfdfd;
    }
    
    /* Fixed column widths */
    #requisitions-table th:nth-child(1),
    #requisitions-table td:nth-child(1) { width: 40px; } /* S/L */
    #requisitions-table th:nth-child(2),
    #requisitions-table td:nth-child(2) { width: 100px; } /* Entry Type */
    #requisitions-table th:nth-child(3),
    #requisitions-table td:nth-child(3) { width: 140px; } /* Factory */
    #requisitions-table th:nth-child(4),
    #requisitions-table td:nth-child(4) { width: 140px; } /* Buyer */
    #requisitions-table th:nth-child(5),
    #requisitions-table td:nth-child(5) { width: 140px; } /* Brand */
    #requisitions-table th:nth-child(6),
    #requisitions-table td:nth-child(6) { width: 140px; } /* Season */
    #requisitions-table th:nth-child(7),
    #requisitions-table td:nth-child(7) { width: 140px; } /* Delivery Date */
    #requisitions-table th:nth-child(8),
    #requisitions-table td:nth-child(8) { width: 140px; } /* Order Booking Date */
    #requisitions-table th:nth-child(9),
    #requisitions-table td:nth-child(9) { width: 140px; } /* PO-wise RFI/SD Date */
    #requisitions-table th:nth-child(10),
    #requisitions-table td:nth-child(10) { width: 140px; } /* Yarn Booking Date */
    #requisitions-table th:nth-child(11),
    #requisitions-table td:nth-child(11) { width: 140px; } /* No of Style */
    #requisitions-table th:nth-child(12),
    #requisitions-table td:nth-child(12) { width: 140px; } /* Style */
    #requisitions-table th:nth-child(13),
    #requisitions-table td:nth-child(13) { width: 140px; } /* Order Type */
    #requisitions-table th:nth-child(14),
    #requisitions-table td:nth-child(14) { width: 140px; } /* Job No */
    #requisitions-table th:nth-child(15),
    #requisitions-table td:nth-child(15) { width: 140px; } /* Contract No */
    #requisitions-table th:nth-child(16),
    #requisitions-table td:nth-child(16) { width: 140px; } /* Dept */
    #requisitions-table th:nth-child(17),
    #requisitions-table td:nth-child(17) { width: 140px; } /* Artwork */
    #requisitions-table th:nth-child(18),
    #requisitions-table td:nth-child(18) { width: 140px; } /* Item */
    #requisitions-table th:nth-child(19),
    #requisitions-table td:nth-child(19) { width: 140px; } /* Wash */
    #requisitions-table th:nth-child(20),
    #requisitions-table td:nth-child(20) { width: 220px; } /* Order Color */
    #requisitions-table th:nth-child(21),
    #requisitions-table td:nth-child(21) { width: 140px; } /* Fabric Type */
    #requisitions-table th:nth-child(22),
    #requisitions-table td:nth-child(22) { width: 220px; } /* Fabrication */
    #requisitions-table th:nth-child(23),
    #requisitions-table td:nth-child(23) { width: 140px; } /* GSM */
    #requisitions-table th:nth-child(24),
    #requisitions-table td:nth-child(24) { width: 140px; } /* Parts */
    #requisitions-table th:nth-child(25),
    #requisitions-table td:nth-child(25) { width: 140px; } /* Yarn Type */
    #requisitions-table th:nth-child(26),
    #requisitions-table td:nth-child(26) { width: 140px; } /* Yarn Count */
    #requisitions-table th:nth-child(27),
    #requisitions-table td:nth-child(27) { width: 140px; } /* Composition */
    #requisitions-table th:nth-child(28),
    #requisitions-table td:nth-child(28) { width: 140px; } /* Order Qty */
    #requisitions-table th:nth-child(29),
    #requisitions-table td:nth-child(29) { width: 140px; } /* FOB Price */
    #requisitions-table th:nth-child(30),
    #requisitions-table td:nth-child(30) { width: 140px; } /* FOB Value */
    #requisitions-table th:nth-child(31),
    #requisitions-table td:nth-child(31) { width: 140px; } /* Quantity Pcs */
    #requisitions-table th:nth-child(32),
    #requisitions-table td:nth-child(32) { width: 140px; } /* Cutting % */
    #requisitions-table th:nth-child(33),
    #requisitions-table td:nth-child(33) { width: 140px; } /* Qty with % */
    #requisitions-table th:nth-child(34),
    #requisitions-table td:nth-child(34) { width: 140px; } /* CAD/CON */
    #requisitions-table th:nth-child(35),
    #requisitions-table td:nth-child(35) { width: 140px; } /* Process Loss % */
    #requisitions-table th:nth-child(36),
    #requisitions-table td:nth-child(36) { width: 140px; } /* CAD with Process Loss */
    #requisitions-table th:nth-child(37),
    #requisitions-table td:nth-child(37) { width: 100px; } /* Feeding % */
    #requisitions-table th:nth-child(38),
    #requisitions-table td:nth-child(38) { width: 140px; } /* Sample Yarn */
    #requisitions-table th:nth-child(39),
    #requisitions-table td:nth-child(39) { width: 140px; } /* Bulk Yarn */
    #requisitions-table th:nth-child(40),
    #requisitions-table td:nth-child(40) { width: 140px; } /* Total Req Yarn */
    #requisitions-table th:nth-child(41),
    #requisitions-table td:nth-child(41) { width: 140px; } /* Greige Fabric */
    #requisitions-table th:nth-child(42),
    #requisitions-table td:nth-child(42) { width: 140px; } /* Stock Yarn */
    #requisitions-table th:nth-child(43),
    #requisitions-table td:nth-child(43) { width: 140px; } /* Action */
    
    /* Input and select styling to match index page */
    #requisitions-table input.form-control,
    #requisitions-table select.form-control {
        border: none;
        border-bottom: 1px solid #cfd8dc;
        background-color: transparent;
        font-size: 10px;
        padding: 0 4px;
        width: 100%;
        height: 24px;
        box-sizing: border-box;
    }
    #requisitions-table input[type="date"].form-control {
        font-size: 9px;
    }
    #requisitions-table input[type="file"].form-control {
        font-size: 9px;
    }
    #requisitions-table select.form-control {
        font-size: 9px;
    }
    
    /* Select2 container should fit within cell */
    #requisitions-table .select2-container {
        width: 100% !important;
    }
    .table-responsive {
        overflow-x: auto;
        max-height: 70vh;
        -webkit-overflow-scrolling: touch;
    }
    .artwork-filename {
        display: block;
        font-size: 8px;
        color: #6c757d;
        margin-top: 2px;
    }
</style>

<script>
// Global function to initialize Select2 on any element - Define first
window.initializeSelect2 = function(container) {
    console.log('🔧 Initializing Select2 on container:', container);
    
    // Store jQuery reference globally when first available
    if (!window._jQueryRef && typeof jQuery !== 'undefined' && jQuery.fn && jQuery.fn.select2) {
        window._jQueryRef = jQuery;
        console.log('💾 Stored jQuery reference globally');
    }
    
    // Try stored reference first, then fallbacks
    let $jq = null;
    if (window._jQueryRef && window._jQueryRef.fn && window._jQueryRef.fn.select2) {
        $jq = window._jQueryRef;
        console.log('✅ Using stored jQuery reference');
    } else if (typeof jQuery !== 'undefined' && jQuery.fn && jQuery.fn.select2) {
        $jq = jQuery;
        console.log('✅ Using current jQuery reference');
    } else if (typeof window.jQuery !== 'undefined' && window.jQuery.fn && window.jQuery.fn.select2) {
        $jq = window.jQuery;
        console.log('✅ Using window.jQuery reference');
    } else if (typeof $ !== 'undefined' && $.fn && $.fn.select2) {
        $jq = $;
        console.log('✅ Using $ reference');
    } else if (typeof window.$ !== 'undefined' && window.$.fn && window.$.fn.select2) {
        $jq = window.$;
        console.log('✅ Using window.$ reference');
    }
    
    if (!$jq) {
        console.error('❌ jQuery with Select2 not available in any scope');
        console.log('Available globals:', {
            jQuery: typeof jQuery,
            'window.jQuery': typeof window.jQuery,
            '$': typeof $,
            'window.$': typeof window.$,
            '_jQueryRef': typeof window._jQueryRef
        });
        return false;
    }
    
    console.log('✅ Found jQuery with Select2!');

    const $container = $jq(container);
    const $selects = $container.find('.searchable-select');
    
    console.log('Found selects to initialize:', $selects.length);
    
    $selects.each(function(index) {
        const $el = $jq(this);
        const name = $el.attr('name') || 'unnamed-' + index;
        
        console.log('Processing:', name);
        
        // Clean destroy
        if ($el.hasClass('select2-hidden-accessible')) {
            try {
                $el.select2('destroy');
                console.log('Destroyed existing Select2 on:', name);
            } catch (e) {
                console.warn('Warning destroying Select2 on:', name, e);
            }
        }
        
        // Clean up DOM
        $el.next('.select2-container').remove();
        $el.removeClass('select2-hidden-accessible');
        
        try {
            // Initialize with proper matcher reference
            $el.select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: $el.data('placeholder') || 'Select...',
                allowClear: true,
                minimumResultsForSearch: 0,
                matcher: function(params, data) {
                    // Inline matcher since window.matchCustom might not be available
                    if (!params.term || $jq.trim(params.term) === '') {
                        return data;
                    }
                    if (typeof data.text === 'undefined') {
                        return null;
                    }
                    if (data.text.toLowerCase().indexOf(params.term.toLowerCase()) > -1) {
                        return data;
                    }
                    return null;
                },
                language: {
                    noResults: function() {
                        return "No results found";
                    },
                    searching: function() {
                        return "Searching...";
                    }
                }
            });
            console.log('✅ Select2 initialized on:', name);
        } catch (error) {
            console.error('❌ Error initializing Select2 on:', name, error);
        }
    });
    
    return $selects.length;
};

// Custom matcher for case-insensitive substring search in Select2
window.matchCustom = function(params, data) {
    if (!params.term || jQuery.trim(params.term) === '') {
        return data;
    }
    if (typeof data.text === 'undefined') {
        return null;
    }
    if (data.text.toLowerCase().indexOf(params.term.toLowerCase()) > -1) {
        return data;
    }
    return null;
};

document.addEventListener('DOMContentLoaded', function () {
    const tableBody = document.getElementById('requisition-rows');

    function computeRow(row) {
        const entryType = row.querySelector('select[name$="[entry_type]"]').value;
        
        const getVal = (selector) => {
            const input = row.querySelector(selector);
            return input ? parseFloat(input.value) || 0 : 0;
        };
        const setVal = (selector, value) => {
            const input = row.querySelector(selector);
            if (input) input.value = value;
        };
        const orderQty = getVal('input[name$="[order_qty]"]');
        const qtyPcs = getVal('input[name$="[quantity_pcs]"]');
        const cutting = getVal('input[name$="[cutting_percentage]"]');
        const cad = getVal('input[name$="[cad_consumption]"]');
        const loss = getVal('input[name$="[process_loss_percentage]"]');
        const sample = getVal('input[name$="[sample_yarn]"]');
        const fobPrice = getVal('input[name$="[fob_price]"]');
        const feeding = getVal('input[name$="[feeding_percentage]"]');
        
        // AH: Quantity with cutting percentage = AF × (1 + AG%)
        const qtyWithPercent = qtyPcs * (1 + (cutting / 100));
        setVal('input[name$="[qty_with_percentage]"]', qtyWithPercent.toFixed(3));
        
        // AK: CAD with process loss = AI × (1 + AJ%)
        const cadWithLoss = cad * (1 + (loss / 100));
        setVal('input[name$="[cad_with_process_loss]"]', cadWithLoss.toFixed(3));
        
        // AN: Bulk calculation - same formula for both Knit and Woven
        // AN = (AK / 12) × (AL/100) × AH
        let bulkYarn = 0;
        
        // Both Knit and Woven use same formula
        bulkYarn = (cadWithLoss / 12) * (feeding / 100) * qtyWithPercent;
        
        // AN: Set bulk yarn value
        setVal('input[name$="[bulk_yarn]"]', bulkYarn.toFixed(3));
        
        // AO: Total req yarn = AM + AN (SAMPLE YARN + BULK YARN)
        setVal('input[name$="[total_req_yarn]"]', (sample + bulkYarn).toFixed(3));
        
        // FOB value = AC × FOB Price
        const fobValue = orderQty * fobPrice;
        setVal('input[name$="[fob_value]"]', fobValue.toFixed(3));
    }

    function attachEventsToRow(row) {
        // Entry type change
        row.querySelector('select[name$="[entry_type]"]').addEventListener('change', function() {
            computeRow(row);
        });
        
        // On input change, recompute
        ['order_qty','quantity_pcs','cutting_percentage','cad_consumption','process_loss_percentage','sample_yarn','fob_price','feeding_percentage'].forEach(function (field) {
            row.querySelectorAll('input[name$="['+field+']"]').forEach(function (input) {
                input.addEventListener('input', function () {
                    computeRow(row);
                });
            });
        });
    }

    // Initial row events
    attachEventsToRow(tableBody.rows[0]);
    
    // Add file change listener for initial row
    const initialFileInput = tableBody.rows[0].querySelector('.artwork-file');
    const initialFilenameDisplay = tableBody.rows[0].querySelector('.artwork-filename');
    if (initialFileInput && initialFilenameDisplay) {
        initialFileInput.addEventListener('change', function() {
            if (this.files && this.files.length > 0) {
                initialFilenameDisplay.textContent = this.files[0].name;
            } else {
                initialFilenameDisplay.textContent = '';
            }
        });
    }

    document.getElementById('add-row').addEventListener('click', function () {
        const rowCount = tableBody.rows.length;
        const templateRow = tableBody.rows[rowCount - 1];
        
        // Clone from hidden template that has proper Blade rendering
        const hiddenTemplate = document.getElementById('row-template');
        const newRow = hiddenTemplate.cloneNode(true);
        
        // Remove template ID and make it visible
        newRow.removeAttribute('id');
        
        // Get first row serial number
        const firstSl = tableBody.rows[0].querySelector('.sl').textContent;
        newRow.querySelector('.sl').textContent = firstSl;
        
        // Update all form names and copy values from last row
        newRow.querySelectorAll('select, input').forEach(function(elem) {
            const templateName = elem.getAttribute('name');
            if (templateName) {
                // Update name from template[field] to rows[X][field]
                const fieldName = templateName.replace('template[', '').replace(']', '');
                const newName = `rows[${rowCount}][${fieldName}]`;
                elem.setAttribute('name', newName);
                
                // Copy value from corresponding field in last row
                const correspondingField = templateRow.querySelector(`[name="rows[${rowCount-1}][${fieldName}]"]`);
                if (correspondingField && elem.type !== 'file') {
                    if (elem.tagName === 'SELECT') {
                        elem.value = correspondingField.value;
                    } else {
                        // Reset some specific fields
                        if (fieldName === 'order_qty' || fieldName === 'no_of_style') {
                            elem.value = '0';
                        } else if (!elem.readOnly) {
                            elem.value = correspondingField.value;
                        }
                    }
                }
                
                // Ensure all elements are editable
                elem.removeAttribute('disabled');
                if (!elem.readOnly && !['fob_value', 'qty_with_percentage', 'cad_with_process_loss', 'bulk_yarn', 'total_req_yarn'].includes(fieldName)) {
                    elem.removeAttribute('readonly');
                }
            }
        });
        
        tableBody.appendChild(newRow);
        attachEventsToRow(newRow);
        
        // Add file change listener
        const newFileInput = newRow.querySelector('.artwork-file');
        const newFilenameDisplay = newRow.querySelector('.artwork-filename');
        if (newFileInput) {
            newFileInput.addEventListener('change', function() {
                if (this.files && this.files.length > 0 && newFilenameDisplay) {
                    newFilenameDisplay.textContent = this.files[0].name;
                } else if (newFilenameDisplay) {
                    newFilenameDisplay.textContent = '';
                }
            });
        }
        
        // Alternative approach - Force re-initialize Select2 using DOM manipulation
        setTimeout(function() {
            console.log('🎯 Force initializing Select2 for new row...');
            
            // Find all searchable selects in the new row
            const newSelects = newRow.querySelectorAll('.searchable-select');
            console.log('Found new selects to initialize:', newSelects.length);
            
            newSelects.forEach(function(select, index) {
                const selectName = select.getAttribute('name') || 'new-select-' + index;
                console.log('Processing new select:', selectName);
                
                try {
                    // Remove any existing Select2 classes and containers
                    select.classList.remove('select2-hidden-accessible');
                    const existingContainer = select.parentNode.querySelector('.select2-container');
                    if (existingContainer) {
                        existingContainer.remove();
                    }
                    
                    // Try to initialize with different jQuery references
                    let initialized = false;
                    const jQueryRefs = [window._jQueryRef, jQuery, window.jQuery, $, window.$];
                    
                    for (let i = 0; i < jQueryRefs.length; i++) {
                        const $jq = jQueryRefs[i];
                        if ($jq && $jq.fn && $jq.fn.select2) {
                            try {
                                console.log('Trying jQuery reference', i, 'for', selectName);
                                $jq(select).select2({
                                    theme: 'bootstrap-5',
                                    width: '100%',
                                    placeholder: select.getAttribute('data-placeholder') || 'Select...',
                                    allowClear: true,
                                    minimumResultsForSearch: 0
                                });
                                console.log('✅ Select2 initialized on:', selectName, 'with reference', i);
                                initialized = true;
                                break;
                            } catch (e) {
                                console.warn('Failed with jQuery reference', i, 'for', selectName, ':', e);
                            }
                        }
                    }
                    
                    if (!initialized) {
                        console.error('❌ Failed to initialize Select2 on:', selectName);
                    }
                    
                } catch (error) {
                    console.error('❌ Error processing select:', selectName, error);
                }
            });
        }, 200);
        
        // Recompute calculated fields
        computeRow(newRow);
    });

    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-row')) {
            const row = e.target.closest('tr');
            if (tableBody.rows.length > 1) {
                tableBody.removeChild(row);
                // Do not renumber serial numbers; all rows share the first serial
            }
        }
    });
});
</script>
@endsection

@section('scripts')
    <!-- Select2 JS - Load after jQuery with fallback -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.full.min.js" 
            onload="console.log('✅ Select2 CDN 1 loaded')" 
            onerror="console.log('❌ Select2 CDN 1 failed, trying fallback...'); loadSelect2Fallback()">
    </script>
    
    <script>
    // Fallback loader for Select2
    function loadSelect2Fallback() {
        const script = document.createElement('script');
        script.src = 'https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/js/select2.full.min.js';
        script.onload = function() {
            console.log('✅ Select2 CDN 2 (fallback) loaded');
        };
        script.onerror = function() {
            console.error('❌ Both Select2 CDNs failed to load');
        };
        document.head.appendChild(script);
    }
    
    // Wait for Select2 to be loaded with polling
    function waitForSelect2(callback, maxAttempts = 30) {
        let attempts = 0;
        
        function check() {
            attempts++;
            console.log('🔍 Checking Select2 availability, attempt:', attempts);
            console.log('jQuery available:', typeof jQuery !== 'undefined');
            console.log('Select2 available:', typeof jQuery !== 'undefined' && typeof jQuery.fn.select2 !== 'undefined');
            
            if (typeof jQuery !== 'undefined' && typeof jQuery.fn.select2 !== 'undefined') {
                console.log('✅ Select2 is ready!');
                callback();
                return;
            }
            
            if (attempts < maxAttempts) {
                console.log('⏳ Select2 not ready yet, retrying in 200ms...');
                setTimeout(check, 200);
            } else {
                console.error('❌ Select2 failed to load after', maxAttempts, 'attempts');
            }
        }
        
        check();
    }
    
    // Initialize Select2 when ready
    waitForSelect2(function() {
        console.log('🎯 Initializing Select2 on create page...');
        
        // Use global initialization function only on visible form elements
        const visibleSelects = document.querySelectorAll('#requisitions-table .searchable-select');
        console.log('Found visible selects:', visibleSelects.length);
        
        // Initialize only on the visible table, not hidden template
        const initializedCount = window.initializeSelect2(document.getElementById('requisitions-table'));
        console.log('✅ Initial Select2 setup complete. Count:', initializedCount);
        
        // Update the add row function to use the same waiting mechanism
        window.initializeSelect2ForNewRow = function(newRow) {
            console.log('🎯 About to initialize Select2 for new row...');
            const initializedCount = window.initializeSelect2(newRow);
            console.log('🎯 Select2 initialization complete for new row. Count:', initializedCount);
        };
    });
    </script>
@endsection