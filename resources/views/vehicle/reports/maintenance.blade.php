@extends('layouts.vertical', ['title' => 'Maintenance Report'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Vehicle Management', 'title' => 'Maintenance Report'])

    <div class="row">
        <div class="col-12">
            <!-- Filter Card -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Filter Options</h4>
                </div>
                <div class="card-body">
                    <form id="filterForm" method="GET" action="{{ route('vehicle.reports.maintenance') }}">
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
                                <label for="vehicle_id" class="form-label">Vehicle</label>
                                <select class="form-select" id="vehicle_id" name="vehicle_id">
                                    <option value="">All Vehicles</option>
                                    @foreach($vehicles as $vehicle)
                                        <option value="{{ $vehicle->id }}" 
                                                {{ request('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                            {{ $vehicle->registration_no }} - {{ $vehicle->model }}</option>
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="maintenance_type" class="form-label">Maintenance Type</label>
                                <select class="form-select" id="maintenance_type" name="maintenance_type">
                                    <option value="">All Types</option>
                                    <option value="routine" {{ request('maintenance_type') == 'routine' ? 'selected' : '' }}>Routine</option>
                                    <option value="repair" {{ request('maintenance_type') == 'repair' ? 'selected' : '' }}>Repair</option>
                                    <option value="emergency" {{ request('maintenance_type') == 'emergency' ? 'selected' : '' }}>Emergency</option>
                                    <option value="inspection" {{ request('maintenance_type') == 'inspection' ? 'selected' : '' }}>Inspection</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">Filter</button>
                                <a href="{{ route('vehicle.reports.export', ['type' => 'maintenance', 'format' => 'excel'] + request()->all()) }}" 
                                   class="btn btn-success">Export Excel</a>
                                <a href="{{ route('vehicle.reports.export', ['type' => 'maintenance', 'format' => 'pdf'] + request()->all()) }}" 
                                   class="btn btn-danger">Export PDF</a>
                                <a href="{{ route('vehicle.reports.maintenance') }}" class="btn btn-secondary">Clear</a>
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
                                    <h4>{{ number_format($summary['total_maintenance_logs'] ?? 0) }}</h4>
                                    <p class="mb-0">Total Maintenance</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="ti ti-tools fs-1"></i>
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
                                    <h4>৳{{ number_format($summary['total_maintenance_cost']) }}</h4>
                                    <p class="mb-0">Total Cost</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="ti ti-currency-taka fs-1"></i>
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
                                    <h4>{{ number_format($summary['pending_maintenance']) }}</h4>
                                    <p class="mb-0">Pending</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="ti ti-clock fs-1"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>৳{{ number_format($summary['avg_cost_per_maintenance'], 0) }}</h4>
                                    <p class="mb-0">Avg. Cost</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="ti ti-calculator fs-1"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Vehicle-wise Maintenance Summary -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Vehicle-wise Maintenance Summary</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="vehicleMaintenanceTable">
                            <thead>
                                <tr>
                                    <th>Vehicle</th>
                                    <th>Total Services</th>
                                    <th>Total Cost</th>
                                    <th>Routine</th>
                                    <th>Repairs</th>
                                    <th>Emergency</th>
                                    <th>Last Service</th>
                                    <th>Next Due</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($vehicle_maintenance_summary as $vehicle_maintenance)
                                    <tr>
                                        <td>
                                            <div>
                                                <strong>{{ $vehicle_maintenance->vehicle->registration_no ?? $vehicle_maintenance->registration_no ?? 'N/A' }}</strong><br>
                                                <small class="text-muted">{{ $vehicle_maintenance->model }}</small>
                                            </div>
                                        </td>
                                        <td>{{ $vehicle_maintenance->total_services }}</td>
                                        <td>৳{{ number_format($vehicle_maintenance->total_cost, 2) }}</td>
                                        <td>{{ $vehicle_maintenance->routine_count }}</td>
                                        <td>{{ $vehicle_maintenance->repair_count }}</td>
                                        <td>{{ $vehicle_maintenance->emergency_count }}</td>
                                        <td>{{ $vehicle_maintenance->last_service_date ? date('Y-m-d', strtotime($vehicle_maintenance->last_service_date)) : 'Never' }}</td>
                                        <td>{{ $vehicle_maintenance->next_service_due ? date('Y-m-d', strtotime($vehicle_maintenance->next_service_due)) : 'N/A' }}</td>
                                        <td>
                                            @if($vehicle_maintenance->maintenance_status == 'due')
                                                <span class="badge bg-danger">Due</span>
                                            @elseif($vehicle_maintenance->maintenance_status == 'upcoming')
                                                <span class="badge bg-warning">Upcoming</span>
                                            @else
                                                <span class="badge bg-success">Current</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">No maintenance data found for the selected criteria.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Detailed Maintenance Logs -->
            <div class="card mt-4">
                <div class="card-header">
                    <h4 class="card-title">Maintenance Log Details</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="maintenanceLogsTable">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Vehicle</th>
                                    <th>Type</th>
                                    <th>Description</th>
                                    <th>Service Provider</th>
                                    <th>Cost</th>
                                    <th>Odometer</th>
                                    <th>Next Due (KM)</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($maintenance_logs as $log)
                                    <tr>
                                        <td>{{ $log->maintenance_date->format('Y-m-d') }}</td>
                                        <td>{{ $log->vehicle->registration_no ?? 'N/A' }}</td>
                                        <td>
                                            <span class="badge 
                                                @if($log->maintenance_type == 'routine') bg-primary 
                                                @elseif($log->maintenance_type == 'repair') bg-warning 
                                                @elseif($log->maintenance_type == 'emergency') bg-danger 
                                                @else bg-info 
                                                @endif">
                                                {{ ucfirst($log->maintenance_type) }}
                                            </span>
                                        </td>
                                        <td>{{ $log->description }}</td>
                                        <td>{{ $log->service_provider ?? 'N/A' }}</td>
                                        <td>৳{{ number_format($log->cost, 2) }}</td>
                                        <td>{{ number_format($log->odometer_reading) }} KM</td>
                                        <td>{{ $log->next_service_km ? number_format($log->next_service_km) . ' KM' : 'N/A' }}</td>
                                        <td>
                                            <span class="badge 
                                                @if($log->status == 'completed') bg-success 
                                                @elseif($log->status == 'pending') bg-warning 
                                                @elseif($log->status == 'in_progress') bg-info 
                                                @else bg-secondary 
                                                @endif">
                                                {{ ucfirst($log->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('vehicle.maintenance.show', $log) }}" 
                                               class="btn btn-sm btn-outline-primary">View</a>
                                            @if($log->status != 'completed')
                                                <button type="button" class="btn btn-sm btn-outline-success" 
                                                        onclick="updateStatus({{ $log->id }}, 'completed')">
                                                    Complete
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center">No maintenance logs found for the selected criteria.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if($maintenance_logs->hasPages())
                        <div class="mt-3">
                            {{ $maintenance_logs->appends(request()->all())->links() }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Maintenance Cost Trend Chart -->
            <div class="card mt-4">
                <div class="card-header">
                    <h4 class="card-title">Maintenance Cost Trend</h4>
                </div>
                <div class="card-body">
                    <canvas id="maintenanceCostChart" height="100"></canvas>
                </div>
            </div>

            <!-- Upcoming Maintenance -->
            <div class="card mt-4">
                <div class="card-header">
                    <h4 class="card-title">Upcoming Maintenance</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="upcomingMaintenanceTable">
                            <thead>
                                <tr>
                                    <th>Vehicle</th>
                                    <th>Service Type</th>
                                    <th>Current KM</th>
                                    <th>Service Due KM</th>
                                    <th>Remaining KM</th>
                                    <th>Estimated Date</th>
                                    <th>Priority</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($upcoming_maintenance as $upcoming)
                                    <tr>
                                        <td>{{ $upcoming->vehicle->registration_no ?? 'N/A' }}</td>
                                        <td>{{ $upcoming->service_type }}</td>
                                        <td>{{ number_format($upcoming->current_km) }} KM</td>
                                        <td>{{ number_format($upcoming->service_due_km) }} KM</td>
                                        <td>{{ number_format($upcoming->remaining_km) }} KM</td>
                                        <td>{{ $upcoming->estimated_date ? $upcoming->estimated_date->format('Y-m-d') : 'N/A' }}</td>
                                        <td>
                                            @if($upcoming->remaining_km <= 100)
                                                <span class="badge bg-danger">Urgent</span>
                                            @elseif($upcoming->remaining_km <= 500)
                                                <span class="badge bg-warning">Soon</span>
                                            @else
                                                <span class="badge bg-info">Normal</span>
                                            @endif
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-outline-primary" 
                                                    onclick="scheduleService({{ $upcoming->vehicle_id }}, '{{ $upcoming->service_type }}')">
                                                Schedule
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">No upcoming maintenance found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(document).ready(function() {
    $('#vehicleMaintenanceTable').DataTable({
        "pageLength": 25,
        "responsive": true,
        "ordering": true,
        "searching": true,
        "dom": 'Bfrtip',
        "buttons": [
            'copy', 'excel', 'pdf', 'print'
        ]
    });

    $('#maintenanceLogsTable').DataTable({
        "pageLength": 25,
        "responsive": true,
        "ordering": true,
        "searching": true,
        "dom": 'Bfrtip',
        "buttons": [
            'copy', 'excel', 'pdf', 'print'
        ]
    });

    $('#upcomingMaintenanceTable').DataTable({
        "pageLength": 25,
        "responsive": true,
        "ordering": true,
        "searching": true
    });

    // Maintenance Cost Chart
    const ctx = document.getElementById('maintenanceCostChart').getContext('2d');
    const chartData = @json($chart_data);
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: chartData.labels,
            datasets: [{
                label: 'Routine Maintenance (৳)',
                data: chartData.routine_cost,
                backgroundColor: 'rgba(54, 162, 235, 0.8)',
                borderColor: 'rgb(54, 162, 235)',
                borderWidth: 1
            }, {
                label: 'Repair Cost (৳)',
                data: chartData.repair_cost,
                backgroundColor: 'rgba(255, 206, 86, 0.8)',
                borderColor: 'rgb(255, 206, 86)',
                borderWidth: 1
            }, {
                label: 'Emergency Cost (৳)',
                data: chartData.emergency_cost,
                backgroundColor: 'rgba(255, 99, 132, 0.8)',
                borderColor: 'rgb(255, 99, 132)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                x: {
                    stacked: true,
                    title: {
                        display: true,
                        text: 'Month'
                    }
                },
                y: {
                    stacked: true,
                    title: {
                        display: true,
                        text: 'Cost (৳)'
                    }
                }
            }
        }
    });
});

function updateStatus(logId, status) {
    if(confirm('Update maintenance status to ' + status + '?')) {
        fetch(`/vehicle/maintenance/${logId}/status`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ status: status })
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                location.reload();
            } else {
                alert('Failed to update status');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred');
        });
    }
}

function scheduleService(vehicleId, serviceType) {
    // Redirect to maintenance creation page with pre-filled data
    window.location.href = `{{ route('vehicle.maintenance.create') }}?vehicle_id=${vehicleId}&service_type=${encodeURIComponent(serviceType)}`;
}
</script>
@endpush