@extends('layouts.vertical', ['title' => 'Daily KM Runs'])

@section('title', 'Daily KM Runs')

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

    <!-- Quick Stats -->
    <div class="row">
        <div class="col-lg-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title mb-0">{{ $stats['total_entries'] ?? 0 }}</h5>
                            <small class="text-muted">Total Entries</small>
                        </div>
                        <div class="text-primary">
                            <i class="mdi mdi-speedometer h3"></i>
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
                            <h5 class="card-title mb-0">{{ number_format($stats['total_km'] ?? 0, 0) }} km</h5>
                            <small class="text-muted">Total KM</small>
                        </div>
                        <div class="text-success">
                            <i class="mdi mdi-road h3"></i>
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
                            <h5 class="card-title mb-0">{{ number_format($stats['monthly_km'] ?? 0, 0) }} km</h5>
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
                            <h5 class="card-title mb-0">{{ number_format($stats['avg_efficiency'] ?? 0, 2) }} km/L</h5>
                            <small class="text-muted">Avg Efficiency</small>
                        </div>
                        <div class="text-warning">
                            <i class="mdi mdi-gauge h3"></i>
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
                    <h5 class="card-title mb-0">Daily KM Runs</h5>
                    <div>
                        <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#generateModal">
                            <i class="mdi mdi-auto-fix"></i> Auto Generate
                        </button>
                        <a href="{{ route('vehicle.daily-runs.create') }}" class="btn btn-primary btn-sm">
                            <i class="mdi mdi-plus"></i> Add Daily Run
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table id="dailyRunsTable" class="table table-striped table-hover nowrap w-100">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Vehicle</th>
                                    <th>Start KM</th>
                                    <th>End KM</th>
                                    <th>Daily KM</th>
                                    <th>Trips</th>
                                    <th>Fuel Cost</th>
                                    <th>Efficiency</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($dailyRuns ?? [] as $run)
                                <tr>
                                    <td>{{ $run->run_date->format('M d, Y') }}</td>
                                    <td>
                                        <strong>{{ $run->vehicle->vehicle_number ?? 'N/A' }}</strong><br>
                                        <small class="text-muted">{{ $run->vehicle->make }} {{ $run->vehicle->model }}</small>
                                    </td>
                                    <td>{{ number_format($run->start_km, 0) }} km</td>
                                    <td>{{ number_format($run->end_km, 0) }} km</td>
                                    <td><strong>{{ number_format($run->daily_km, 0) }} km</strong></td>
                                    <td>
                                        <span class="badge badge-primary">{{ $run->trip_count ?? 0 }}</span>
                                    </td>
                                    <td>
                                        @if($run->fuel_cost > 0)
                                            ৳{{ number_format($run->fuel_cost, 2) }}
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($run->efficiency)
                                            {{ $run->efficiency }} km/L
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('vehicle.daily-runs.show', $run->id) }}" 
                                               class="btn btn-outline-info" title="View">
                                                <i class="mdi mdi-eye"></i>
                                            </a>
                                            <a href="{{ route('vehicle.daily-runs.edit', $run->id) }}" 
                                               class="btn btn-outline-primary" title="Edit">
                                                <i class="mdi mdi-pencil"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-danger" 
                                                    onclick="deleteDailyRun({{ $run->id }})" title="Delete">
                                                <i class="mdi mdi-delete"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">
                                        <i class="mdi mdi-speedometer d-block mb-2" style="font-size: 48px; opacity: 0.5;"></i>
                                        No daily runs found. <a href="{{ route('vehicle.daily-runs.create') }}">Add your first daily run</a>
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

<!-- Auto Generate Modal -->
<div class="modal fade" id="generateModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ route('vehicle.daily-runs.generate') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Auto Generate Daily Runs</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label for="generate_date" class="form-label">Date</label>
                        <input type="date" class="form-control" id="generate_date" name="date" 
                               value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="generate_vehicle_id" class="form-label">Vehicle (Optional)</label>
                        <select class="form-control" id="generate_vehicle_id" name="vehicle_id">
                            <option value="">All Vehicles</option>
                            @foreach($vehicles ?? [] as $vehicle)
                                <option value="{{ $vehicle->id }}">
                                    {{ $vehicle->vehicle_number }} - {{ $vehicle->make }} {{ $vehicle->model }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <p class="text-muted">This will automatically generate daily KM runs from existing trip data.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Generate</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteDailyRunModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this daily run? This action cannot be undone.</p>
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
let runToDelete = null;

$(document).ready(function() {
    $('#dailyRunsTable').DataTable({
        responsive: true,
        order: [[0, 'desc']],
        pageLength: 25
    });
});

function deleteDailyRun(runId) {
    runToDelete = runId;
    $('#deleteDailyRunModal').modal('show');
}

function confirmDelete() {
    if (runToDelete) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/vehicle/daily-runs/${runToDelete}`;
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