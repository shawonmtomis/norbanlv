@extends('layouts.vertical' , ['title' => 'Fuel Management'])

@section('title', 'Fuel Management')

@section('content')
<div class="container-fluid px-3">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('vehicle.dashboard') }}">Vehicle Management</a></li>
                        <li class="breadcrumb-item active">Fuel Management</li>
                    </ol>
                </div>
                <h4 class="page-title">Fuel Management</h4>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row">
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title mb-0">{{ $stats['total_logs'] ?? 0 }}</h5>
                            <small class="text-muted">Total Fuel Logs</small>
                        </div>
                        <div class="text-primary">
                            <i class="mdi mdi-gas-station h3"></i>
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
                            <h5 class="card-title mb-0">{{ number_format($stats['total_liters'] ?? 0, 2) }}L</h5>
                            <small class="text-muted">Total Fuel</small>
                        </div>
                        <div class="text-info">
                            <i class="mdi mdi-fuel h3"></i>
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
                            <h5 class="card-title mb-0">৳{{ number_format($stats['total_cost'] ?? 0, 2) }}</h5>
                            <small class="text-muted">Total Cost</small>
                        </div>
                        <div class="text-success">
                            <i class="mdi mdi-cash h3"></i>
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
                            <h5 class="card-title mb-0">৳{{ number_format($stats['monthly_cost'] ?? 0, 2) }}</h5>
                            <small class="text-muted">This Month</small>
                        </div>
                        <div class="text-warning">
                            <i class="mdi mdi-calendar-month h3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Fuel Logs</h5>
                    <div>
                        <a href="{{ route('vehicle.fuel.create') }}" class="btn btn-primary btn-sm">
                            <i class="mdi mdi-plus"></i> Add Fuel Log
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table id="fuelTable" class="table table-striped table-hover nowrap w-100">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Vehicle</th>
                                    <th>Fuel Type</th>
                                    <th>Quantity</th>
                                    <th>Rate/L</th>
                                    <th>Total Cost</th>
                                    <th>Vendor</th>
                                    <th>Odometer</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($fuelLogs ?? [] as $log)
                                <tr>
                                    <td>{{ $log->fuel_date->format('M d, Y') }}</td>
                                    <td>
                                        <strong>{{ $log->vehicle->vehicle_number ?? 'N/A' }}</strong><br>
                                        <small class="text-muted">{{ $log->vehicle->make }} {{ $log->vehicle->model }}</small>
                                    </td>
                                    <td>
                                        <span class="badge badge-outline-primary">{{ ucfirst($log->fuel_type) }}</span>
                                    </td>
                                    <td>{{ number_format($log->quantity, 2) }}L</td>
                                    <td>৳{{ number_format($log->rate_per_liter, 2) }}</td>
                                    <td><strong>৳{{ number_format($log->total_amount, 2) }}</strong></td>
                                    <td>{{ $log->vendor_name ?? 'N/A' }}</td>
                                    <td>
                                        @if($log->odometer_reading)
                                            {{ number_format($log->odometer_reading) }} km
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('vehicle.fuel.show', $log->id) }}" 
                                               class="btn btn-outline-info" title="View">
                                                <i class="mdi mdi-eye"></i>
                                            </a>
                                            <a href="{{ route('vehicle.fuel.edit', $log->id) }}" 
                                               class="btn btn-outline-primary" title="Edit">
                                                <i class="mdi mdi-pencil"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-danger" 
                                                    onclick="deleteFuelLog({{ $log->id }})" title="Delete">
                                                <i class="mdi mdi-delete"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">
                                        <i class="mdi mdi-gas-station d-block mb-2" style="font-size: 48px; opacity: 0.5;"></i>
                                        No fuel logs found. <a href="{{ route('vehicle.fuel.create') }}">Add your first fuel log</a>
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

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteFuelLogModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this fuel log? This action cannot be undone.</p>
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
let fuelLogToDelete = null;

$(document).ready(function() {
    $('#fuelTable').DataTable({
        responsive: true,
        order: [[0, 'desc']],
        pageLength: 25
    });
});

function deleteFuelLog(logId) {
    fuelLogToDelete = logId;
    $('#deleteFuelLogModal').modal('show');
}

function confirmDelete() {
    if (fuelLogToDelete) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/vehicle/fuel/${fuelLogToDelete}`;
        form.style.display = 'none';
        
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '{{ csrf_token() }}';
        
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