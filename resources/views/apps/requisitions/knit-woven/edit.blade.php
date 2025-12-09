@extends('layouts.vertical', ['title' => 'Edit Requisition'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Requisitions', 'title' => 'Edit Requisition'])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Edit Requisition #{{ $requisition->id }}</h4>
                        <span class="badge bg-{{ $entryType === 'knit' ? 'primary' : 'success' }}">
                            {{ ucfirst($entryType) }} ({{ $entryType === 'knit' ? 'Kg' : 'Yds' }})
                        </span>
                    </div>
                </div>

                <div class="card-body">
                    <form action="{{ route('requisitions.knit-woven.update', $requisition->id) }}" method="POST" enctype="multipart/form-data" id="edit-form">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="entry_type" value="{{ $entryType }}">

                        <div class="row">
                            <!-- Basic Information Section -->
                            <div class="col-md-12 mb-3">
                                <h5 class="border-bottom pb-2">Basic Information</h5>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Factory</label>
                                <select name="factory_id" class="form-control searchable-select">
                                    <option value="">Select Factory</option>
                                    @foreach($factories as $factory)
                                        <option value="{{ $factory->id }}" {{ $requisition->factory_id == $factory->id ? 'selected' : '' }}>
                                            {{ $factory->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Buyer</label>
                                <select name="buyer_id" class="form-control searchable-select">
                                    <option value="">Select Buyer</option>
                                    @foreach($buyers as $buyer)
                                        <option value="{{ $buyer->id }}" {{ $requisition->buyer_id == $buyer->id ? 'selected' : '' }}>
                                            {{ $buyer->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Brand</label>
                                <select name="brand_id" class="form-control searchable-select">
                                    <option value="">Select Brand</option>
                                    @foreach($brands as $brand)
                                        <option value="{{ $brand->id }}" {{ $requisition->brand_id == $brand->id ? 'selected' : '' }}>
                                            {{ $brand->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Season</label>
                                <select name="season_id" class="form-control searchable-select">
                                    <option value="">Select Season</option>
                                    @foreach($seasons as $season)
                                        <option value="{{ $season->id }}" {{ $requisition->season_id == $season->id ? 'selected' : '' }}>
                                            {{ $season->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Dates -->
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Delivery Date</label>
                                <input type="date" name="delivery_date" class="form-control" value="{{ $requisition->delivery_date ? $requisition->delivery_date->format('Y-m-d') : '' }}">
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Order Booking Date</label>
                                <input type="date" name="order_booking_date" class="form-control" value="{{ $requisition->order_booking_date ? $requisition->order_booking_date->format('Y-m-d') : '' }}">
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">PO RFI/SD Date</label>
                                <input type="date" name="po_wise_rfi_sd_date" class="form-control" value="{{ $requisition->po_wise_rfi_sd_date ? $requisition->po_wise_rfi_sd_date->format('Y-m-d') : '' }}">
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Yarn Booking Date</label>
                                <input type="date" name="yarn_booking_date" class="form-control" value="{{ $requisition->yarn_booking_date ? $requisition->yarn_booking_date->format('Y-m-d') : '' }}">
                            </div>

                            <!-- Order Details Section -->
                            <div class="col-md-12 mb-3 mt-3">
                                <h5 class="border-bottom pb-2">Order Details</h5>
                            </div>

                            <div class="col-md-2 mb-3">
                                <label class="form-label">No of Style</label>
                                <input type="number" name="no_of_style" class="form-control" value="{{ $requisition->no_of_style }}">
                            </div>

                            <div class="col-md-2 mb-3">
                                <label class="form-label">Style</label>
                                <input type="text" name="style" class="form-control" value="{{ $requisition->style }}">
                            </div>

                            <div class="col-md-2 mb-3">
                                <label class="form-label">Order Type</label>
                                <input type="text" name="order_type" class="form-control" value="{{ $requisition->order_type }}">
                            </div>

                            <div class="col-md-2 mb-3">
                                <label class="form-label">Job No</label>
                                <input type="text" name="job_no" class="form-control" value="{{ $requisition->job_no }}">
                            </div>

                            <div class="col-md-2 mb-3">
                                <label class="form-label">Contract No</label>
                                <input type="text" name="contract_number" class="form-control" value="{{ $requisition->contract_number }}">
                            </div>

                            <div class="col-md-2 mb-3">
                                <label class="form-label">CAD Image</label>
                                <input type="file" name="cad_image" class="form-control" accept="image/*">
                                @if($requisition->cad_image)
                                    <small class="text-muted">Current: <a href="{{ Storage::url($requisition->cad_image) }}" target="_blank">View</a></small>
                                @endif
                            </div>

                            <!-- Item Details -->
                            <div class="col-md-12 mb-3 mt-3">
                                <h5 class="border-bottom pb-2">Item & Fabric Details</h5>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Dept</label>
                                <select name="dept_id" class="form-control searchable-select">
                                    <option value="">Select Dept</option>
                                    @foreach($depts as $dept)
                                        <option value="{{ $dept->id }}" {{ $requisition->dept_id == $dept->id ? 'selected' : '' }}>
                                            {{ $dept->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Item</label>
                                <select name="item_id" class="form-control searchable-select">
                                    <option value="">Select Item</option>
                                    @foreach($items as $item)
                                        <option value="{{ $item->id }}" {{ $requisition->item_id == $item->id ? 'selected' : '' }}>
                                            {{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Wash</label>
                                <input type="text" name="wash" class="form-control" value="{{ $requisition->wash }}">
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Order Color</label>
                                <input type="text" name="order_color" class="form-control" value="{{ $requisition->order_color }}">
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Fabric Type</label>
                                <input type="text" name="fabric_type" class="form-control" value="{{ $requisition->fabric_type }}">
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Fabrication</label>
                                <input type="text" name="fabrication" class="form-control" value="{{ $requisition->fabrication }}">
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">GSM</label>
                                <select name="gsm_id" class="form-control searchable-select">
                                    <option value="">Select GSM</option>
                                    @foreach($gsms as $gsm)
                                        <option value="{{ $gsm->id }}" {{ $requisition->gsm_id == $gsm->id ? 'selected' : '' }}>
                                            {{ $gsm->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Parts</label>
                                <select name="parts" class="form-control searchable-select">
                                    <option value="">Select Part</option>
                                    @foreach($parts as $part)
                                        <option value="{{ $part->name }}" {{ $requisition->parts == $part->name ? 'selected' : '' }}>
                                            {{ $part->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Yarn/Fabric Spec -->
                            <div class="col-md-4 mb-3">
                                <label class="form-label">{{ $entryType === 'knit' ? 'Yarn' : 'Fabric' }} Type</label>
                                <select name="yarn_type" class="form-control searchable-select">
                                    <option value="">Select Type</option>
                                    @foreach($yarnTypes as $type)
                                        <option value="{{ $type->name }}" {{ $requisition->yarn_type == $type->name ? 'selected' : '' }}>
                                            {{ $type->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">{{ $entryType === 'knit' ? 'Yarn' : 'Fabric' }} Count</label>
                                <select name="yarn_count" class="form-control searchable-select">
                                    <option value="">Select Count</option>
                                    @foreach($yarnCounts as $count)
                                        <option value="{{ $count->name }}" {{ $requisition->yarn_count == $count->name ? 'selected' : '' }}>
                                            {{ $count->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Composition</label>
                                <select name="composition" class="form-control searchable-select">
                                    <option value="">Select Composition</option>
                                    @foreach($compositions as $comp)
                                        <option value="{{ $comp->name }}" {{ $requisition->composition == $comp->name ? 'selected' : '' }}>
                                            {{ $comp->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Quantities & Pricing -->
                            <div class="col-md-12 mb-3 mt-3">
                                <h5 class="border-bottom pb-2">Quantities & Pricing</h5>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Order Qty</label>
                                <input type="number" step="1" name="order_qty" class="form-control calc-trigger" value="{{ $requisition->order_qty }}" required>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">FOB Price</label>
                                <input type="number" step="0.001" name="fob_price" class="form-control calc-trigger" value="{{ $requisition->fob_price }}">
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">FOB Value</label>
                                <input type="number" step="0.001" name="fob_value" class="form-control" value="{{ $requisition->fob_value }}" readonly>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Quantity (Pcs)</label>
                                <input type="number" step="1" name="quantity_pcs" class="form-control calc-trigger" value="{{ $requisition->quantity_pcs }}">
                            </div>

                            <!-- Calculations -->
                            <div class="col-md-12 mb-3 mt-3">
                                <h5 class="border-bottom pb-2">Calculations ({{ $entryType === 'knit' ? 'Kg' : 'Yds' }})</h5>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Cutting %</label>
                                <input type="number" step="0.001" name="cutting_percentage" class="form-control calc-trigger" value="{{ $requisition->cutting_percentage }}">
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Qty with %</label>
                                <input type="number" step="0.01" name="qty_with_percentage" class="form-control" value="{{ $requisition->qty_with_percentage }}" readonly>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">CAD/CON ({{ $entryType === 'knit' ? 'Kg' : 'Yds' }})</label>
                                <input type="number" step="0.001" name="cad_consumption" class="form-control calc-trigger" value="{{ $requisition->cad_consumption }}">
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Process Loss %</label>
                                <input type="number" step="0.01" name="process_loss_percentage" class="form-control calc-trigger" value="{{ $requisition->process_loss_percentage }}">
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">CAD + Process Loss</label>
                                <input type="number" step="0.001" name="cad_with_process_loss" class="form-control" value="{{ $requisition->cad_with_process_loss }}" readonly>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Feeding %</label>
                                <input type="number" step="0.01" name="feeding_percentage" class="form-control calc-trigger" value="{{ $requisition->feeding_percentage }}">
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Sample ({{ $entryType === 'knit' ? 'Kg' : 'Yds' }})</label>
                                <input type="number" step="0.001" name="sample_yarn" class="form-control calc-trigger" value="{{ $requisition->sample_yarn }}">
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Bulk ({{ $entryType === 'knit' ? 'Kg' : 'Yds' }})</label>
                                <input type="number" step="0.001" name="bulk_yarn" class="form-control" value="{{ $requisition->bulk_yarn }}" readonly>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Total Req ({{ $entryType === 'knit' ? 'Kg' : 'Yds' }})</label>
                                <input type="number" step="0.001" name="total_req_yarn" class="form-control" value="{{ $requisition->total_req_yarn }}" readonly>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Greige Fabric</label>
                                <input type="number" step="0.001" name="greige_fabric" class="form-control" value="{{ $requisition->greige_fabric }}">
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="form-label">Stock ({{ $entryType === 'knit' ? 'Kg' : 'Yds' }})</label>
                                <input type="number" step="0.001" name="stock_yarn" class="form-control" value="{{ $requisition->stock_yarn }}">
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-device-floppy"></i> Update Requisition
                            </button>
                            <a href="{{ route('requisitions.knit-woven.index') }}" class="btn btn-secondary">
                                <i class="ti ti-arrow-left"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('style')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const entryType = '{{ $entryType }}';

        // Initialize Select2
        $('.searchable-select').select2({
            theme: 'bootstrap-5',
            width: '100%',
            allowClear: true
        });

        // Calculation function
        function computeValues() {
            const getVal = (name) => {
                const input = document.querySelector(`input[name="${name}"]`);
                return input ? parseFloat(input.value) || 0 : 0;
            };
            const setVal = (name, value, decimals = 3) => {
                const input = document.querySelector(`input[name="${name}"]`);
                if (input) input.value = value.toFixed(decimals);
            };
            
            const orderQty = getVal('order_qty');
            const fobPrice = getVal('fob_price');
            const qtyPcs = getVal('quantity_pcs');
            const cutting = getVal('cutting_percentage');
            const cad = getVal('cad_consumption');
            const loss = getVal('process_loss_percentage');
            const feeding = getVal('feeding_percentage');
            const sample = getVal('sample_yarn');
            
            // FOB Value
            setVal('fob_value', orderQty * fobPrice, 3);
            
            // Qty with Cutting %
            const qtyWithPercent = qtyPcs * (1 + (cutting / 100));
            setVal('qty_with_percentage', qtyWithPercent, 3);
            
            // CAD with Process Loss
            const cadWithLoss = cad * (1 + (loss / 100));
            setVal('cad_with_process_loss', cadWithLoss, 3);
            
            // Bulk Calculation
            let bulkValue = 0;
            const feedingMultiplier = 1 + (feeding / 100);
            
            if (entryType === 'knit') {
                bulkValue = (cadWithLoss / 12) * feedingMultiplier * qtyWithPercent;
            } else {
                bulkValue = cadWithLoss * feedingMultiplier * qtyWithPercent;
            }
            
            setVal('bulk_yarn', bulkValue, 3);
            setVal('total_req_yarn', bulkValue + sample, 3);
        }

        // Attach event listeners
        document.querySelectorAll('.calc-trigger').forEach(function(input) {
            input.addEventListener('input', computeValues);
        });

        // Initial calculation
        computeValues();
    });
    </script>
@endsection
