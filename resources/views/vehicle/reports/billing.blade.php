@extends('layouts.vertical', ['title' => 'Billing Report'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Vehicle Management', 'title' => 'Billing Report'])

    <div class="row">
        <div class="col-12">
            <!-- Filter Card -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Filter Options</h4>
                </div>
                <div class="card-body">
                    <form id="filterForm" method="GET" action="{{ route('vehicle.reports.billing') }}">
                        <div class="row">
                            <div class="col-md-3">
                                <label for="date_from" class="form-label">From Date</label>
                                <input type="date" class="form-control" id="date_from" name="date_from" 
                                       value="{{ request('date_from', now()->startOfMonth()->format('Y-m-d')) }}">
                            </div>
                            <div class="col-md-3">
                                <label for="date_to" class="form-label">To Date</label>
                                <input type="date" class="form-control" id="date_to" name="date_to" 
                                       value="{{ request('date_to', now()->format('Y-m-d')) }}">
                            </div>
                            <div class="col-md-3">
                                <label for="customer_id" class="form-label">Customer</label>
                                <select class="form-select" id="customer_id" name="customer_id">
                                    <option value="">All Customers</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}" 
                                                {{ request('customer_id') == $customer->id ? 'selected' : '' }}>
                                            {{ $customer->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="payment_status" class="form-label">Payment Status</label>
                                <select class="form-select" id="payment_status" name="payment_status">
                                    <option value="">All Status</option>
                                    <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Paid</option>
                                    <option value="pending" {{ request('payment_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="overdue" {{ request('payment_status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">Filter</button>
                                <a href="{{ route('vehicle.reports.export', ['type' => 'billing', 'format' => 'excel'] + request()->all()) }}" 
                                   class="btn btn-success">Export Excel</a>
                                <a href="{{ route('vehicle.reports.export', ['type' => 'billing', 'format' => 'pdf'] + request()->all()) }}" 
                                   class="btn btn-danger">Export PDF</a>
                                <a href="{{ route('vehicle.reports.billing') }}" class="btn btn-secondary">Clear</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>৳{{ number_format($summary['total_revenue'] ?? 0) }}</h4>
                                    <p class="mb-0">Total Revenue</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="ti ti-currency-taka fs-1"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>৳{{ number_format($summary['paid_amount'] ?? 0) }}</h4>
                                    <p class="mb-0">Paid Amount</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="ti ti-check fs-1"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>৳{{ number_format($summary['pending_amount'] ?? 0) }}</h4>
                                    <p class="mb-0">Pending Amount</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="ti ti-clock fs-1"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>৳{{ number_format($summary['overdue_amount'] ?? 0) }}</h4>
                                    <p class="mb-0">Overdue Amount</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="ti ti-alert-triangle fs-1"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Customer-wise Billing -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Customer-wise Billing Summary</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="customerBillingTable">
                            <thead>
                                <tr>
                                    <th>Customer</th>
                                    <th>Contact</th>
                                    <th>Total Trips</th>
                                    <th>Total Amount</th>
                                    <th>Paid Amount</th>
                                    <th>Outstanding</th>
                                    <th>Last Payment</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($customerSummary as $billing)
                                    <tr>
                                        <td>{{ $billing->customer->name ?? 'N/A' }}</td>
                                        <td>{{ $billing->customer->phone ?? 'N/A' }}</td>
                                        <td>{{ $billing->trip_count }}</td>
                                        <td>৳{{ number_format($billing->total_amount ?? 0, 2) }}</td>
                                        <td>৳{{ number_format($billing->paid_amount ?? 0, 2) }}</td>
                                        <td>৳{{ number_format(($billing->total_amount ?? 0) - ($billing->paid_amount ?? 0), 2) }}</td>
                                        <td>N/A</td>
                                        <td>
                                            @if(($billing->total_amount ?? 0) - ($billing->paid_amount ?? 0) <= 0)
                                                <span class="badge bg-success">Paid</span>
                                            @else
                                                <span class="badge bg-warning">Pending</span>
                                            @endif
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-outline-primary" 
                                                    onclick="viewCustomerDetails({{ $billing->customer_id }})">
                                                View Details
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">No billing data found for the selected criteria.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Detailed Invoices -->
            <div class="card mt-4">
                <div class="card-header">
                    <h4 class="card-title">Trip Billing Details</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="invoicesTable">
                            <thead>
                                <tr>
                                    <th>Trip #</th>
                                    <th>Date</th>
                                    <th>Customer</th>
                                    <th>Vehicle</th>
                                    <th>KM</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($trips as $trip)
                                    <tr>
                                        <td>{{ $trip->trip_no ?? 'N/A' }}</td>
                                        <td>{{ $trip->trip_date ? $trip->trip_date->format('Y-m-d') : 'N/A' }}</td>
                                        <td>{{ $trip->customer->name ?? 'N/A' }}</td>
                                        <td>{{ $trip->vehicle->registration_no ?? 'N/A' }}</td>
                                        <td>{{ number_format($trip->total_km ?? 0, 1) }}</td>
                                        <td>৳{{ number_format($trip->total_amount ?? 0, 2) }}</td>
                                        <td>
                                            @if($trip->status == 'completed')
                                                <span class="badge bg-success">Completed</span>
                                            @elseif($trip->status == 'cancelled')
                                                <span class="badge bg-danger">Cancelled</span>
                                            @else
                                                <span class="badge bg-warning">{{ ucfirst($trip->status ?? 'Pending') }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('vehicle.trips.show', $trip) }}" 
                                               class="btn btn-sm btn-outline-primary">View</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">No trips found for the selected criteria.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if($trips->hasPages())
                        <div class="mt-3">
                            {{ $trips->appends(request()->all())->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#customerBillingTable').DataTable({
        "pageLength": 25,
        "responsive": true,
        "ordering": true,
        "searching": true,
        "dom": 'Bfrtip',
        "buttons": [
            'copy', 'excel', 'pdf', 'print'
        ]
    });

    $('#invoicesTable').DataTable({
        "pageLength": 25,
        "responsive": true,
        "ordering": true,
        "searching": true,
        "dom": 'Bfrtip',
        "buttons": [
            'copy', 'excel', 'pdf', 'print'
        ]
    });
});

function viewCustomerDetails(customerId) {
    // Redirect to customer detailed billing page
    window.location.href = `{{ route('vehicle.customers.show', ['customer' => '__CUSTOMER__']) }}`.replace('__CUSTOMER__', customerId);
}

function recordPayment(invoiceId) {
    // Open payment modal or redirect to payment page
    if(confirm('Record payment for this invoice?')) {
        window.location.href = `{{ route('vehicle.payments.create') }}?invoice_id=${invoiceId}`;
    }
}
</script>
@endpush