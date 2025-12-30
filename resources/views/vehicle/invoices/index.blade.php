@extends('layouts.vertical', ['title' => 'Invoice Management'])

@section('title', 'Invoices')

@section('content')
<div class="container-fluid px-3">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('vehicle.dashboard') }}">Vehicle Management</a></li>
                        <li class="breadcrumb-item active">Invoices</li>
                    </ol>
                </div>
                <h4 class="page-title">Invoices</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Invoice List</h5>
                    <div>
                        <a href="{{ route('vehicle.invoices.create') }}" class="btn btn-primary btn-sm">
                            <i class="mdi mdi-plus"></i> Create Invoice
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table id="invoicesTable" class="table table-striped table-hover nowrap w-100">
                            <thead>
                                <tr>
                                    <th>Invoice No</th>
                                    <th>Date</th>
                                    <th>Customer</th>
                                    <th>Period</th>
                                    <th>Total KM</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($invoices ?? [] as $invoice)
                                <tr>
                                    <td><strong>{{ $invoice->invoice_no }}</strong></td>
                                    <td>{{ $invoice->invoice_date->format('M d, Y') }}</td>
                                    <td>{{ $invoice->customer->name ?? 'N/A' }}</td>
                                    <td>
                                        {{ $invoice->period_from->format('M d') }} - 
                                        {{ $invoice->period_to->format('M d, Y') }}
                                    </td>
                                    <td>{{ number_format($invoice->total_km, 2) }} km</td>
                                    <td>৳{{ number_format($invoice->total_amount, 2) }}</td>
                                    <td>
                                        @switch($invoice->status)
                                            @case('draft')
                                                <span class="badge badge-secondary">Draft</span>
                                                @break
                                            @case('sent')
                                                <span class="badge badge-info">Sent</span>
                                                @break
                                            @case('paid')
                                                <span class="badge badge-success">Paid</span>
                                                @break
                                            @case('overdue')
                                                <span class="badge badge-danger">Overdue</span>
                                                @break
                                            @case('cancelled')
                                                <span class="badge badge-dark">Cancelled</span>
                                                @break
                                        @endswitch
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('vehicle.invoices.show', $invoice->id) }}" 
                                               class="btn btn-outline-info" title="View">
                                                <i class="mdi mdi-eye"></i>
                                            </a>
                                            @if($invoice->status !== 'paid')
                                            <a href="{{ route('vehicle.invoices.edit', $invoice->id) }}" 
                                               class="btn btn-outline-primary" title="Edit">
                                                <i class="mdi mdi-pencil"></i>
                                            </a>
                                            @endif
                                            <a href="{{ route('vehicle.invoices.download', $invoice->id) }}" 
                                               class="btn btn-outline-success" title="Download PDF">
                                                <i class="mdi mdi-download"></i>
                                            </a>
                                            @if($invoice->status !== 'paid' && $invoice->status !== 'cancelled')
                                            <button type="button" class="btn btn-outline-danger" 
                                                    onclick="deleteInvoice({{ $invoice->id }})" title="Delete">
                                                <i class="mdi mdi-delete"></i>
                                            </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        <i class="mdi mdi-invoice-list-outline d-block mb-2" style="font-size: 48px; opacity: 0.5;"></i>
                                        No invoices found. <a href="{{ route('vehicle.invoices.create') }}">Create your first invoice</a>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Stats Cards -->
<div class="row mt-3">
    <div class="col-lg-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title mb-0">{{ $stats['total'] ?? 0 }}</h5>
                        <small class="text-muted">Total Invoices</small>
                    </div>
                    <div class="text-primary">
                        <i class="mdi mdi-invoice-list-outline h3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title mb-0">{{ $stats['pending'] ?? 0 }}</h5>
                        <small class="text-muted">Pending Payment</small>
                    </div>
                    <div class="text-warning">
                        <i class="mdi mdi-clock-outline h3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title mb-0">{{ $stats['overdue'] ?? 0 }}</h5>
                        <small class="text-muted">Overdue</small>
                    </div>
                    <div class="text-danger">
                        <i class="mdi mdi-alert-circle-outline h3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title mb-0">৳{{ number_format($stats['total_amount'] ?? 0, 2) }}</h5>
                        <small class="text-muted">Total Amount</small>
                    </div>
                    <div class="text-success">
                        <i class="mdi mdi-cash h3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteInvoiceModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this invoice? This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" onclick="confirmDelete()">Delete</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
let invoiceToDelete = null;

$(document).ready(function() {
    $('#invoicesTable').DataTable({
        responsive: true,
        order: [[1, 'desc']],
        pageLength: 25
    });
});

function deleteInvoice(invoiceId) {
    invoiceToDelete = invoiceId;
    $('#deleteInvoiceModal').modal('show');
}

function confirmDelete() {
    if (invoiceToDelete) {
        // Create and submit delete form
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/vehicle/invoices/${invoiceToDelete}`;
        form.style.display = 'none';
        
        // CSRF token
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '{{ csrf_token() }}';
        
        // Method spoofing for DELETE
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        
        form.appendChild(csrfInput);
        form.appendChild(methodInput);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endsection