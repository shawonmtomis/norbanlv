@extends('layouts.vertical', ['title' => 'View Requisition'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Requisitions', 'title' => 'View Requisition Details'])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="card-title">
                            Requisition #{{ $requisition->id }} 
                            <span class="badge bg-{{ $entryType === 'knit' ? 'primary' : 'success' }}">
                                {{ ucfirst($entryType) }} ({{ $entryType === 'knit' ? 'Kg' : 'Yds' }})
                            </span>
                        </h4>
                        <div>
                            <a href="{{ route('requisitions.knit-woven.edit', $requisition->id) }}" class="btn btn-warning btn-sm">
                                <i class="ti ti-pencil"></i> Edit
                            </a>
                            <a href="{{ route('requisitions.knit-woven.index') }}" class="btn btn-secondary btn-sm">
                                <i class="ti ti-arrow-left"></i> Back
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <!-- Basic Information -->
                        <div class="col-md-12">
                            <h5 class="mb-3"><i class="ti ti-info-circle me-2"></i>Basic Information</h5>
                            <table class="table table-bordered">
                                <tr>
                                    <th width="200">Factory</th>
                                    <td>{{ $requisition->factory->name ?? 'N/A' }}</td>
                                    <th width="200">Buyer</th>
                                    <td>{{ $requisition->buyer->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Brand</th>
                                    <td>{{ $requisition->brand->name ?? 'N/A' }}</td>
                                    <th>Season</th>
                                    <td>{{ $requisition->season->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Delivery Date</th>
                                    <td>{{ $requisition->delivery_date ? $requisition->delivery_date->format('Y-m-d') : 'N/A' }}</td>
                                    <th>Order Booking Date</th>
                                    <td>{{ $requisition->order_booking_date ? $requisition->order_booking_date->format('Y-m-d') : 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>PO RFI/SD Date</th>
                                    <td>{{ $requisition->po_wise_rfi_sd_date ? $requisition->po_wise_rfi_sd_date->format('Y-m-d') : 'N/A' }}</td>
                                    <th>Yarn Booking Date</th>
                                    <td>{{ $requisition->yarn_booking_date ? $requisition->yarn_booking_date->format('Y-m-d') : 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>

                        <!-- Order Details -->
                        <div class="col-md-12 mt-4">
                            <h5 class="mb-3"><i class="ti ti-file-text me-2"></i>Order Details</h5>
                            <table class="table table-bordered">
                                <tr>
                                    <th width="200">No of Style</th>
                                    <td>{{ $requisition->no_of_style ?? 'N/A' }}</td>
                                    <th width="200">Style</th>
                                    <td>{{ $requisition->style ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Order Type</th>
                                    <td>{{ $requisition->order_type ?? 'N/A' }}</td>
                                    <th>Job No</th>
                                    <td>{{ $requisition->job_no ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Contract Number</th>
                                    <td>{{ $requisition->contract_number ?? 'N/A' }}</td>
                                    <th>CAD Image</th>
                                    <td>
                                        @if($requisition->cad_image)
                                            <a href="{{ Storage::url($requisition->cad_image) }}" target="_blank" class="btn btn-sm btn-info">
                                                <i class="ti ti-eye"></i> View Image
                                            </a>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <!-- Item Details -->
                        <div class="col-md-12 mt-4">
                            <h5 class="mb-3"><i class="ti ti-shirt me-2"></i>Item Details</h5>
                            <table class="table table-bordered">
                                <tr>
                                    <th width="200">Dept</th>
                                    <td>{{ $requisition->dept->name ?? 'N/A' }}</td>
                                    <th width="200">Item</th>
                                    <td>{{ $requisition->item->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Wash</th>
                                    <td>{{ $requisition->wash ?? 'N/A' }}</td>
                                    <th>Order Color</th>
                                    <td>{{ $requisition->order_color ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Fabric Type</th>
                                    <td>{{ $requisition->fabric_type ?? 'N/A' }}</td>
                                    <th>Fabrication</th>
                                    <td>{{ $requisition->fabrication ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>GSM</th>
                                    <td>{{ $requisition->gsm->name ?? 'N/A' }}</td>
                                    <th>Parts</th>
                                    <td>{{ $requisition->parts ?? 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>

                        <!-- Yarn/Fabric Details -->
                        <div class="col-md-12 mt-4">
                            <h5 class="mb-3"><i class="ti ti-ball-yarn me-2"></i>{{ $entryType === 'knit' ? 'Yarn' : 'Fabric' }} Details</h5>
                            <table class="table table-bordered">
                                <tr>
                                    <th width="200">{{ $entryType === 'knit' ? 'Yarn' : 'Fabric' }} Type</th>
                                    <td>{{ $requisition->yarn_type ?? 'N/A' }}</td>
                                    <th width="200">{{ $entryType === 'knit' ? 'Yarn' : 'Fabric' }} Count</th>
                                    <td>{{ $requisition->yarn_count ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Composition</th>
                                    <td colspan="3">{{ $requisition->composition ?? 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>

                        <!-- Pricing & Quantity -->
                        <div class="col-md-12 mt-4">
                            <h5 class="mb-3"><i class="ti ti-currency-dollar me-2"></i>Pricing & Quantity</h5>
                            <table class="table table-bordered">
                                <tr>
                                    <th width="200">Order Qty</th>
                                    <td>{{ number_format($requisition->order_qty) }}</td>
                                    <th width="200">FOB Price</th>
                                    <td>$ {{ number_format($requisition->fob_price, 4) }}</td>
                                </tr>
                                <tr>
                                    <th>FOB Value</th>
                                    <td>$ {{ number_format($requisition->fob_value, 2) }}</td>
                                    <th>Quantity (Pcs)</th>
                                    <td>{{ number_format($requisition->quantity_pcs) }}</td>
                                </tr>
                            </table>
                        </div>

                        <!-- Calculations -->
                        <div class="col-md-12 mt-4">
                            <h5 class="mb-3"><i class="ti ti-calculator me-2"></i>Calculations ({{ $entryType === 'knit' ? 'Kg' : 'Yds' }})</h5>
                            <table class="table table-bordered">
                                <tr>
                                    <th width="200">Cutting %</th>
                                    <td>{{ number_format($requisition->cutting_percentage, 2) }}%</td>
                                    <th width="200">Qty with %</th>
                                    <td>{{ number_format($requisition->qty_with_percentage, 3) }}</td>
                                </tr>
                                <tr>
                                    <th>CAD/CON</th>
                                    <td>{{ number_format($requisition->cad_consumption, 3) }} {{ $entryType === 'knit' ? 'Kg' : 'Yds' }}</td>
                                    <th>Process Loss %</th>
                                    <td>{{ number_format($requisition->process_loss_percentage, 2) }}%</td>
                                </tr>
                                <tr>
                                    <th>CAD + Process Loss</th>
                                    <td>{{ number_format($requisition->cad_with_process_loss, 3) }} {{ $entryType === 'knit' ? 'Kg' : 'Yds' }}</td>
                                    <th>Feeding %</th>
                                    <td>{{ number_format($requisition->feeding_percentage, 2) }}%</td>
                                </tr>
                                <tr>
                                    <th>Sample {{ $entryType === 'knit' ? 'Yarn' : 'Fabric' }}</th>
                                    <td>{{ number_format($requisition->sample_yarn, 3) }} {{ $entryType === 'knit' ? 'Kg' : 'Yds' }}</td>
                                    <th>Bulk {{ $entryType === 'knit' ? 'Yarn' : 'Fabric' }}</th>
                                    <td>{{ number_format($requisition->bulk_yarn, 3) }} {{ $entryType === 'knit' ? 'Kg' : 'Yds' }}</td>
                                </tr>
                                <tr>
                                    <th>Total Required</th>
                                    <td><strong>{{ number_format($requisition->total_req_yarn, 3) }} {{ $entryType === 'knit' ? 'Kg' : 'Yds' }}</strong></td>
                                    <th>Greige Fabric</th>
                                    <td>{{ number_format($requisition->greige_fabric, 3) }}</td>
                                </tr>
                                <tr>
                                    <th>Stock {{ $entryType === 'knit' ? 'Yarn' : 'Fabric' }}</th>
                                    <td colspan="3">{{ number_format($requisition->stock_yarn, 3) }} {{ $entryType === 'knit' ? 'Kg' : 'Yds' }}</td>
                                </tr>
                            </table>
                        </div>

                        <!-- System Info -->
                        <div class="col-md-12 mt-4">
                            <h5 class="mb-3"><i class="ti ti-info-circle me-2"></i>System Information</h5>
                            <table class="table table-bordered">
                                <tr>
                                    <th width="200">Status</th>
                                    <td>
                                        @if($requisition->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <th width="200">Created At</th>
                                    <td>{{ $requisition->created_at->format('Y-m-d H:i:s') }}</td>
                                </tr>
                                <tr>
                                    <th>Updated At</th>
                                    <td colspan="3">{{ $requisition->updated_at->format('Y-m-d H:i:s') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
