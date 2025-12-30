@extends('layouts.vertical' , ['title' => 'Add Daily KM Runs'])

@section('title', 'Daily KM Runs')

@section('css')
<!-- DataTables CSS -->
<link href="{{ asset('plugins/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet" type="text/css">
<link href="{{ asset('plugins/datatables/buttons.bootstrap4.min.css') }}" rel="stylesheet" type="text/css">
@endsection

@section('content')
<div class="container-fluid px-3">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('vehicle.dashboard') }}">Vehicle Management</a></li>
                        <li class="breadcrumb-item active">Daily KM Runs</li>
                    </ol>
                </div>
                <h4 class="page-title">Daily KM Runs</h4>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-3">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="text-white">{{ number_format($stats['total_km'] ?? 0, 1) }}</h5>
                            <p class="mb-0">Total KM Today</p>
                        </div>
                        <div class="align-self-center">
                            <i class="mdi mdi-speedometer font-24"></i>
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
                            <h5 class="text-white">{{ $stats['active_vehicles'] ?? 0 }}</h5>
                            <p class="mb-0">Active Vehicles</p>
                        </div>
                        <div class="align-self-center">
                            <i class="mdi mdi-car font-24"></i>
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
                            <h5 class="text-white">{{ number_format($stats['avg_efficiency'] ?? 0, 2) }}</h5>
                            <p class="mb-0">Avg Efficiency (KM/L)</p>
                        </div>
                        <div class="align-self-center">
                            <i class="mdi mdi-gauge font-24"></i>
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
                            <h5 class="text-white">{{ $stats['total_trips'] ?? 0 }}</h5>
                            <p class="mb-0">Total Trips</p>
                        </div>
                        <div class="align-self-center">
                            <i class="mdi mdi-map-marker-multiple font-24"></i>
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
                    <h5 class="card-title mb-0">Daily KM Run Records</h5>
                    <div>
                        <button type="button" class="btn btn-success btn-sm" onclick="generateTodayRecords()">
                            <i class="mdi mdi-auto-fix"></i> Generate Today's Records
                        </button>
                        <a href="{{ route('vehicle.daily-runs.create') }}" class="btn btn-primary btn-sm">
                            <i class="mdi mdi-plus"></i> Add Manual Entry
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filter Form -->
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label for="filter_date">Date:</label>
                            <input type="date" class="form-control form-control-sm" id="filter_date" 
                                   value="{{ request('date', date('Y-m-d')) }}">
                        </div>
                        <div class="col-md-3">
                            <label for="filter_vehicle">Vehicle:</label>
                            <select class="form-control form-control-sm" id="filter_vehicle">
                                <option value="">All Vehicles</option>
                                @foreach($vehicles ?? [] as $vehicle)
                                    <option value="{{ $vehicle->id }}">{{ $vehicle->plate_number }} - {{ $vehicle->model }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="filter_status">Status:</label>
                            <select class="form-control form-control-sm" id="filter_status">
                                <option value="">All Status</option>
                                <option value="active">Active</option>
                                <option value="completed">Completed</option>
                                <option value="maintenance">Maintenance</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>&nbsp;</label>
                            <button type="button" class="btn btn-info btn-sm form-control" onclick="applyFilters()">
                                <i class="mdi mdi-filter"></i> Apply Filters
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="daily-runs-table" class="table table-striped table-bordered dt-responsive nowrap" 
                               style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Vehicle</th>
                                    <th>Driver</th>
                                    <th>Start KM</th>
                                    <th>End KM</th>
                                    <th>Total KM</th>
                                    <th>Working Hours</th>
                                    <th>Efficiency</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($dailyRuns ?? [] as $run)
                                <tr>
                                    <td>{{ $run->run_date->format('M d, Y') }}</td>
                                    <td>
                                        <strong>{{ $run->vehicle->plate_number }}</strong><br>
                                        <small class="text-muted">{{ $run->vehicle->model }}</small>
                                    </td>
                                    <td>
                                        @if($run->driver)
                                            {{ $run->driver->name }}<br>
                                            <small class="text-muted">{{ $run->driver->license_number }}</small>
                                        @else
                                            <span class="text-muted">No driver assigned</span>
                                        @endif
                                    </td>
                                    <td>{{ number_format($run->start_km, 1) }}</td>
                                    <td>{{ $run->end_km ? number_format($run->end_km, 1) : '--' }}</td>
                                    <td>
                                        @if($run->end_km)
                                            <strong class="text-primary">{{ number_format($run->end_km - $run->start_km, 1) }} KM</strong>
                                        @else
                                            <span class="text-muted">--</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($run->working_hours)
                                            {{ number_format($run->working_hours, 1) }}h
                                        @else
                                            --
                                        @endif
                                    </td>
                                    <td>
                                        @if($run->fuel_efficiency)
                                            <span class="badge badge-{{ $run->fuel_efficiency > 8 ? 'success' : ($run->fuel_efficiency > 5 ? 'warning' : 'danger') }}">
                                                {{ number_format($run->fuel_efficiency, 2) }} KM/L
                                            </span>
                                        @else
                                            <span class="text-muted">--</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($run->status === 'completed')
                                            <span class="badge badge-success">Completed</span>
                                        @elseif($run->status === 'active')
                                            <span class="badge badge-primary">Active</span>
                                        @elseif($run->status === 'maintenance')
                                            <span class="badge badge-warning">Maintenance</span>
                                        @else
                                            <span class="badge badge-secondary">{{ ucfirst($run->status) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('vehicle.daily-runs.show', $run->id) }}" 
                                               class="btn btn-outline-info" title="View Details">
                                                <i class="mdi mdi-eye"></i>
                                            </a>
                                            @if($run->status !== 'completed')
                                                <a href="{{ route('vehicle.daily-runs.edit', $run->id) }}" 
                                                   class="btn btn-outline-primary" title="Edit">
                                                    <i class="mdi mdi-pencil"></i>
                                                </a>
                                                <button type="button" class="btn btn-outline-success" 
                                                        onclick="completeRun({{ $run->id }})" title="Mark Complete">
                                                    <i class="mdi mdi-check"></i>
                                                </button>
                                            @endif
                                            <button type="button" class="btn btn-outline-danger" 
                                                    onclick="deleteRun({{ $run->id }})" title="Delete">
                                                <i class="mdi mdi-delete"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="10" class="text-center text-muted">No daily runs found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Efficiency Chart -->
    <div class="row mt-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Weekly Efficiency Trend</h5>
                </div>
                <div class="card-body">
                    <canvas id="efficiencyChart" height="100"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Top Performing Vehicles</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Vehicle</th>
                                    <th>Efficiency</th>
                                    <th>Trips</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topVehicles ?? [] as $vehicle)
                                <tr>
                                    <td>{{ $vehicle->plate_number }}</td>
                                    <td>
                                        <span class="badge badge-success">{{ number_format($vehicle->avg_efficiency, 2) }} KM/L</span>
                                    </td>
                                    <td>{{ $vehicle->trip_count }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">No data available</td>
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
@endsection

@section('script')
<!-- DataTables JS -->
<script src="{{ asset('plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('plugins/datatables/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('plugins/datatables/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('plugins/datatables/buttons.bootstrap4.min.js') }}"></script>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
$(document).ready(function() {
    // Initialize DataTable
    $('#daily-runs-table').DataTable({
        "pageLength": 25,
        "responsive": true,
        "order": [[ 0, "desc" ]],
        "columnDefs": [
            { "orderable": false, "targets": [-1] }
        ]
    });

    // Initialize Efficiency Chart
    initEfficiencyChart();
});

function applyFilters() {
    const date = $('#filter_date').val();
    const vehicle = $('#filter_vehicle').val();
    const status = $('#filter_status').val();
    
    let url = new URL(window.location.href);
    
    if (date) url.searchParams.set('date', date);
    else url.searchParams.delete('date');
    
    if (vehicle) url.searchParams.set('vehicle_id', vehicle);
    else url.searchParams.delete('vehicle_id');
    
    if (status) url.searchParams.set('status', status);
    else url.searchParams.delete('status');
    
    window.location.href = url.toString();
}

function generateTodayRecords() {
    if (confirm('This will generate daily run records for all active vehicles for today. Continue?')) {
        $.post('{{ route('vehicle.daily-runs.generate-today') }}', {
            _token: '{{ csrf_token() }}'
        })
        .done(function(response) {
            if (response.success) {
                alert(`Generated ${response.count} records successfully`);
                window.location.reload();
            } else {
                alert('Error: ' + response.message);
            }
        })
        .fail(function() {
            alert('Error generating records');
        });
    }
}

function completeRun(runId) {
    if (confirm('Mark this run as completed?')) {
        $.post(`/vehicle/daily-runs/${runId}/complete`, {
            _token: '{{ csrf_token() }}'
        })
        .done(function(response) {
            if (response.success) {
                window.location.reload();
            } else {
                alert('Error: ' + response.message);
            }
        })
        .fail(function() {
            alert('Error completing run');
        });
    }
}

function deleteRun(runId) {
    if (confirm('Are you sure you want to delete this run record?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/vehicle/daily-runs/${runId}`;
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

function initEfficiencyChart() {
    const ctx = document.getElementById('efficiencyChart').getContext('2d');
    
    // Sample data - replace with actual data from controller
    const data = {
        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
        datasets: [{
            label: 'Average Efficiency (KM/L)',
            data: [8.2, 7.9, 8.5, 8.1, 7.8, 8.3, 8.0],
            borderColor: 'rgb(75, 192, 192)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            tension: 0.1
        }]
    };

    new Chart(ctx, {
        type: 'line',
        data: data,
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Weekly Fuel Efficiency Trend'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'KM per Liter'
                    }
                }
            }
        }
    });
}
</script>
@endsection