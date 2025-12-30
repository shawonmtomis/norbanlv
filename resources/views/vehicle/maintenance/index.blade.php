@extends('layouts.vertical', ['title' => 'Maintenance Records'])

@section('title', 'Vehicle Maintenance')

@section('content')
<div class="container-fluid px-3">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('vehicle.dashboard') }}">Vehicle Management</a></li>
                        <li class="breadcrumb-item active">Maintenance</li>
                    </ol>
                </div>
                <h4 class="page-title">Vehicle Maintenance</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Maintenance Logs</h5>
                    <div>
                        <a href="{{ route('vehicle.maintenance.schedule') }}" class="btn btn-warning btn-sm">
                            <i class="mdi mdi-calendar-clock"></i> Schedule Maintenance
                        </a>
                        <a href="{{ route('vehicle.maintenance.create') }}" class="btn btn-primary btn-sm">
                            <i class="mdi mdi-plus"></i> Add Log Entry
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table id="maintenanceTable" class="table table-striped table-hover nowrap w-100">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Vehicle</th>
                                    <th>Type</th>
                                    <th>Description</th>
                                    <th>Odometer</th>
                                    <th>Cost</th>
                                    <th>Next Due</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($maintenanceLogs ?? [] as $log)
                                <tr class="{{ $log->isOverdue() ? 'table-danger' : '' }}">
                                    <td>{{ $log->maintenance_date->format('M d, Y') }}</td>
                                    <td>
                                        <strong>{{ $log->vehicle->vehicle_number ?? 'N/A' }}</strong><br>
                                        <small class="text-muted">{{ $log->vehicle->make }} {{ $log->vehicle->model }}</small>
                                    </td>
                                    <td>
                                        <span class="badge badge-outline-primary">{{ $log->formatted_maintenance_type }}</span>
                                    </td>
                                    <td>{{ Str::limit($log->description, 50) }}</td>
                                    <td>{{ number_format($log->odometer_reading) }} km</td>
                                    <td>৳{{ number_format($log->cost, 2) }}</td>
                                    <td>
                                        @if($log->next_maintenance_date)
                                            {{ $log->next_maintenance_date->format('M d, Y') }}
                                            @if($log->isOverdue())
                                                <br><small class="text-danger"><i class="mdi mdi-alert-circle"></i> Overdue</small>
                                            @endif
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        @switch($log->status)
                                            @case('completed')
                                                <span class="badge badge-success">Completed</span>
                                                @break
                                            @case('scheduled')
                                                <span class="badge badge-info">Scheduled</span>
                                                @break
                                            @case('in_progress')
                                                <span class="badge badge-warning">In Progress</span>
                                                @break
                                            @case('cancelled')
                                                <span class="badge badge-secondary">Cancelled</span>
                                                @break
                                            @default
                                                <span class="badge badge-light">{{ ucfirst($log->status) }}</span>
                                        @endswitch
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('vehicle.maintenance.show', $log->id) }}" 
                                               class="btn btn-outline-info" title="View">
                                                <i class="mdi mdi-eye"></i>
                                            </a>
                                            @if($log->status !== 'completed')
                                            <a href="{{ route('vehicle.maintenance.edit', $log->id) }}" 
                                               class="btn btn-outline-primary" title="Edit">
                                                <i class="mdi mdi-pencil"></i>
                                            </a>
                                            @endif
                                            <button type="button" class="btn btn-outline-success" 
                                                    onclick="updateStatus({{ $log->id }}, 'completed')" 
                                                    title="Mark as Completed"
                                                    @if($log->status === 'completed') disabled @endif>
                                                <i class="mdi mdi-check"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-danger" 
                                                    onclick="deleteLog({{ $log->id }})" title="Delete">
                                                <i class="mdi mdi-delete"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">
                                        <i class="mdi mdi-car-wrench d-block mb-2" style="font-size: 48px; opacity: 0.5;"></i>
                                        No maintenance logs found. <a href="{{ route('vehicle.maintenance.create') }}">Add your first maintenance entry</a>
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
                        <small class="text-muted">Total Logs</small>
                    </div>
                    <div class="text-primary">
                        <i class="mdi mdi-car-wrench h3"></i>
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
                        <h5 class="card-title mb-0">{{ $stats['this_month'] ?? 0 }}</h5>
                        <small class="text-muted">This Month</small>
                    </div>
                    <div class="text-info">
                        <i class="mdi mdi-calendar-month h3"></i>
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
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteLogModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this maintenance log? This action cannot be undone.</p>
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
let logToDelete = null;

$(document).ready(function() {
    $('#maintenanceTable').DataTable({
        responsive: true,
        order: [[0, 'desc']],
        pageLength: 25
    });
});

function deleteLog(logId) {
    logToDelete = logId;
    $('#deleteLogModal').modal('show');
}

function confirmDelete() {
    if (logToDelete) {
        // Create and submit delete form
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/vehicle/maintenance/${logToDelete}`;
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

function updateStatus(logId, status) {
    // Create and submit status update form
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/vehicle/maintenance/${logId}/status`;
    form.style.display = 'none';
    
    // CSRF token
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_token';
    csrfInput.value = '{{ csrf_token() }}';
    
    // Method spoofing for PATCH
    const methodInput = document.createElement('input');
    methodInput.type = 'hidden';
    methodInput.name = '_method';
    methodInput.value = 'PATCH';
    
    // Status input
    const statusInput = document.createElement('input');
    statusInput.type = 'hidden';
    statusInput.name = 'status';
    statusInput.value = status;
    
    form.appendChild(csrfInput);
    form.appendChild(methodInput);
    form.appendChild(statusInput);
    document.body.appendChild(form);
    form.submit();
}
</script>
@endsection