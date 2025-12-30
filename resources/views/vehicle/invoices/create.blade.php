@extends('layouts.vertical' , ['title' => 'Create Invoice'])

@section('title', 'Create Invoice')

@section('content')
<div class="container-fluid px-3">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('vehicle.dashboard') }}">Vehicle Management</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('vehicle.invoices.index') }}">Invoices</a></li>
                        <li class="breadcrumb-item active">Create</li>
                    </ol>
                </div>
                <h4 class="page-title">Create Invoice</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">New Invoice</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('vehicle.invoices.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <!-- Invoice Basic Info -->
                            <div class="col-md-4 mb-3">
                                <label for="invoice_no" class="form-label">Invoice Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('invoice_no') is-invalid @enderror" 
                                       id="invoice_no" name="invoice_no" value="{{ old('invoice_no', 'INV-' . date('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT)) }}" 
                                       required readonly>
                                @error('invoice_no')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="invoice_date" class="form-label">Invoice Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('invoice_date') is-invalid @enderror" 
                                       id="invoice_date" name="invoice_date" value="{{ old('invoice_date', date('Y-m-d')) }}" 
                                       required>
                                @error('invoice_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="due_date" class="form-label">Due Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('due_date') is-invalid @enderror" 
                                       id="due_date" name="due_date" value="{{ old('due_date', date('Y-m-d', strtotime('+30 days'))) }}" 
                                       required>
                                @error('due_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Customer Selection -->
                            <div class="col-md-6 mb-3">
                                <label for="customer_id" class="form-label">Customer <span class="text-danger">*</span></label>
                                <select class="form-control @error('customer_id') is-invalid @enderror" 
                                        id="customer_id" name="customer_id" required onchange="loadCustomerInfo()">
                                    <option value="">-- Select Customer --</option>
                                    @foreach($customers ?? [] as $customer)
                                        <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}
                                                data-name="{{ $customer->name }}"
                                                data-address="{{ $customer->address }}"
                                                data-phone="{{ $customer->phone }}"
                                                data-email="{{ $customer->email }}">
                                            {{ $customer->name }} - {{ $customer->phone }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('customer_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Invoice Type -->
                            <div class="col-md-6 mb-3">
                                <label for="invoice_type" class="form-label">Invoice Type <span class="text-danger">*</span></label>
                                <select class="form-control @error('invoice_type') is-invalid @enderror" 
                                        id="invoice_type" name="invoice_type" required onchange="loadInvoiceData()">
                                    <option value="">-- Select Type --</option>
                                    <option value="trip_based" {{ old('invoice_type') == 'trip_based' ? 'selected' : '' }}>Trip Based</option>
                                    <option value="monthly" {{ old('invoice_type') == 'monthly' ? 'selected' : '' }}>Monthly Package</option>
                                    <option value="custom" {{ old('invoice_type') == 'custom' ? 'selected' : '' }}>Custom</option>
                                </select>
                                @error('invoice_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Date Range for Trip Based -->
                            <div class="col-md-6 mb-3" id="date_from_field" style="display: none;">
                                <label for="date_from" class="form-label">From Date</label>
                                <input type="date" class="form-control @error('date_from') is-invalid @enderror" 
                                       id="date_from" name="date_from" value="{{ old('date_from', date('Y-m-01')) }}"
                                       onchange="loadTrips()">
                                @error('date_from')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3" id="date_to_field" style="display: none;">
                                <label for="date_to" class="form-label">To Date</label>
                                <input type="date" class="form-control @error('date_to') is-invalid @enderror" 
                                       id="date_to" name="date_to" value="{{ old('date_to', date('Y-m-d')) }}"
                                       onchange="loadTrips()">
                                @error('date_to')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Trip Selection (for trip-based invoices) -->
                        <div id="trip_selection" style="display: none;">
                            <div class="row">
                                <div class="col-12">
                                    <h6>Select Trips to Include</h6>
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th width="50">
                                                        <input type="checkbox" id="select_all_trips" onchange="toggleAllTrips()">
                                                    </th>
                                                    <th>Date</th>
                                                    <th>Vehicle</th>
                                                    <th>Route</th>
                                                    <th>KM</th>
                                                    <th>Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody id="trips_list">
                                                <!-- Trips will be loaded via AJAX -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Invoice Items (for custom invoices) -->
                        <div id="custom_items" style="display: none;">
                            <div class="row">
                                <div class="col-12">
                                    <h6>Invoice Items</h6>
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="invoice_items_table">
                                            <thead>
                                                <tr>
                                                    <th width="300">Description</th>
                                                    <th width="100">Quantity</th>
                                                    <th width="120">Rate</th>
                                                    <th width="120">Amount</th>
                                                    <th width="80">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr id="item_row_1">
                                                    <td><input type="text" class="form-control" name="items[0][description]" placeholder="Item description"></td>
                                                    <td><input type="number" class="form-control" name="items[0][quantity]" value="1" min="1" onchange="calculateRowAmount(1)"></td>
                                                    <td><input type="number" class="form-control" name="items[0][rate]" step="0.01" min="0" onchange="calculateRowAmount(1)"></td>
                                                    <td><input type="number" class="form-control" name="items[0][amount]" readonly></td>
                                                    <td><button type="button" class="btn btn-sm btn-outline-danger" onclick="removeRow(1)">Remove</button></td>
                                                </tr>
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td colspan="5">
                                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="addRow()">
                                                            <i class="mdi mdi-plus"></i> Add Item
                                                        </button>
                                                    </td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Financial Summary -->
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="notes" class="form-label">Notes</label>
                                    <textarea class="form-control @error('notes') is-invalid @enderror" 
                                              id="notes" name="notes" rows="4" 
                                              placeholder="Additional notes or terms...">{{ old('notes') }}</textarea>
                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6>Invoice Summary</h6>
                                        <table class="table table-sm mb-0">
                                            <tr>
                                                <td>Subtotal:</td>
                                                <td class="text-right">
                                                    <span id="subtotal_display">0.00</span> BDT
                                                    <input type="hidden" name="subtotal" id="subtotal_input" value="0">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <label for="discount">Discount:</label>
                                                </td>
                                                <td class="text-right">
                                                    <div class="input-group input-group-sm">
                                                        <input type="number" class="form-control text-right" id="discount" name="discount" 
                                                               value="{{ old('discount', 0) }}" min="0" step="0.01" onchange="calculateTotal()">
                                                        <div class="input-group-append">
                                                            <span class="input-group-text">BDT</span>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <label for="tax_amount">Tax/VAT:</label>
                                                </td>
                                                <td class="text-right">
                                                    <div class="input-group input-group-sm">
                                                        <input type="number" class="form-control text-right" id="tax_amount" name="tax_amount" 
                                                               value="{{ old('tax_amount', 0) }}" min="0" step="0.01" onchange="calculateTotal()">
                                                        <div class="input-group-append">
                                                            <span class="input-group-text">BDT</span>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr class="table-dark">
                                                <td><strong>Total Amount:</strong></td>
                                                <td class="text-right">
                                                    <strong><span id="total_display">0.00</span> BDT</strong>
                                                    <input type="hidden" name="total_amount" id="total_input" value="0">
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-3">
                            <a href="{{ route('vehicle.invoices.index') }}" class="btn btn-secondary">
                                <i class="mdi mdi-arrow-left"></i> Cancel
                            </a>
                            <div>
                                <button type="submit" name="action" value="save" class="btn btn-primary">
                                    <i class="mdi mdi-content-save"></i> Save Invoice
                                </button>
                                <button type="submit" name="action" value="save_and_send" class="btn btn-success">
                                    <i class="mdi mdi-send"></i> Save & Send
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
let itemCounter = 1;

function loadInvoiceData() {
    const type = $('#invoice_type').val();
    
    // Hide all sections first
    $('#trip_selection').hide();
    $('#custom_items').hide();
    $('#date_from_field').hide();
    $('#date_to_field').hide();
    
    if (type === 'trip_based') {
        $('#trip_selection').show();
        $('#date_from_field').show();
        $('#date_to_field').show();
        loadTrips();
    } else if (type === 'custom') {
        $('#custom_items').show();
    }
    
    calculateTotal();
}

function loadTrips() {
    const customerId = $('#customer_id').val();
    const dateFrom = $('#date_from').val();
    const dateTo = $('#date_to').val();
    
    if (!customerId || !dateFrom || !dateTo) {
        return;
    }
    
    $.get('/vehicle/api/trips', {
        customer_id: customerId,
        date_from: dateFrom,
        date_to: dateTo,
        status: 'completed',
        uninvoiced: true
    })
    .done(function(trips) {
        let html = '';
        if (trips.length > 0) {
            trips.forEach(trip => {
                html += `
                    <tr>
                        <td><input type="checkbox" name="selected_trips[]" value="${trip.id}" onchange="calculateTotal()"></td>
                        <td>${trip.trip_date}</td>
                        <td>${trip.vehicle.plate_number}</td>
                        <td>${trip.start_location} → ${trip.end_location}</td>
                        <td>${trip.total_km} km</td>
                        <td>${trip.total_amount} BDT</td>
                    </tr>
                `;
            });
        } else {
            html = '<tr><td colspan="6" class="text-center text-muted">No trips found for the selected period</td></tr>';
        }
        $('#trips_list').html(html);
    })
    .fail(function() {
        $('#trips_list').html('<tr><td colspan="6" class="text-center text-danger">Error loading trips</td></tr>');
    });
}

function toggleAllTrips() {
    const checked = $('#select_all_trips').is(':checked');
    $('input[name="selected_trips[]"]').prop('checked', checked);
    calculateTotal();
}

function addRow() {
    itemCounter++;
    const row = `
        <tr id="item_row_${itemCounter}">
            <td><input type="text" class="form-control" name="items[${itemCounter-1}][description]" placeholder="Item description"></td>
            <td><input type="number" class="form-control" name="items[${itemCounter-1}][quantity]" value="1" min="1" onchange="calculateRowAmount(${itemCounter})"></td>
            <td><input type="number" class="form-control" name="items[${itemCounter-1}][rate]" step="0.01" min="0" onchange="calculateRowAmount(${itemCounter})"></td>
            <td><input type="number" class="form-control" name="items[${itemCounter-1}][amount]" readonly></td>
            <td><button type="button" class="btn btn-sm btn-outline-danger" onclick="removeRow(${itemCounter})">Remove</button></td>
        </tr>
    `;
    $('#invoice_items_table tbody').append(row);
}

function removeRow(rowId) {
    $(`#item_row_${rowId}`).remove();
    calculateTotal();
}

function calculateRowAmount(rowId) {
    const row = $(`#item_row_${rowId}`);
    const quantity = parseFloat(row.find('input[name*="[quantity]"]').val()) || 0;
    const rate = parseFloat(row.find('input[name*="[rate]"]').val()) || 0;
    const amount = quantity * rate;
    
    row.find('input[name*="[amount]"]').val(amount.toFixed(2));
    calculateTotal();
}

function calculateTotal() {
    let subtotal = 0;
    
    const invoiceType = $('#invoice_type').val();
    
    if (invoiceType === 'trip_based') {
        // Calculate from selected trips
        $('input[name="selected_trips[]"]:checked').each(function() {
            const row = $(this).closest('tr');
            const amount = parseFloat(row.find('td:last').text().replace(' BDT', '')) || 0;
            subtotal += amount;
        });
    } else if (invoiceType === 'custom') {
        // Calculate from custom items
        $('input[name*="[amount]"]').each(function() {
            subtotal += parseFloat($(this).val()) || 0;
        });
    }
    
    const discount = parseFloat($('#discount').val()) || 0;
    const tax = parseFloat($('#tax_amount').val()) || 0;
    const total = subtotal - discount + tax;
    
    $('#subtotal_display').text(subtotal.toFixed(2));
    $('#subtotal_input').val(subtotal.toFixed(2));
    $('#total_display').text(total.toFixed(2));
    $('#total_input').val(total.toFixed(2));
}

function loadCustomerInfo() {
    const selectedOption = $('#customer_id option:selected');
    if (selectedOption.val()) {
        // Clear trips when customer changes
        $('#trips_list').empty();
        
        // Load trips if in trip-based mode
        if ($('#invoice_type').val() === 'trip_based') {
            loadTrips();
        }
    }
}

$(document).ready(function() {
    // Initialize
    loadInvoiceData();
    
    // Bind events
    $('#invoice_type').on('change', loadInvoiceData);
    $('#customer_id').on('change', loadCustomerInfo);
    $('#date_from, #date_to').on('change', loadTrips);
    $('#discount, #tax_amount').on('input', calculateTotal);
    
    // Validate dates
    $('#due_date').on('change', function() {
        const invoiceDate = new Date($('#invoice_date').val());
        const dueDate = new Date($(this).val());
        
        if (dueDate <= invoiceDate) {
            alert('Due date must be after invoice date');
            $(this).val('');
        }
    });
});
</script>
@endsection