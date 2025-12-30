@extends('layouts.vertical', ['title' => 'Trips Management'])

@section('css')
@endsection

@section('content')
@include('layouts.partials.page-title', ['subtitle' => 'Vehicle Management', 'title' => 'All Trips'])
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center w-100">
                    <h5 class="card-title mb-0">All Trips</h5>
                    <a href="{{ route('vehicle.trips.create') }}" class="btn btn-primary btn-sm">
                        <i class="ti ti-plus"></i> Create Trip
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Filters -->
                <div class="row mb-3">
                    <div class="col-md-3">
                        <select class="form-select" id="statusFilter">
                            <option value="">All Status</option>
                            <option value="assigned">Assigned</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" id="vehicleFilter">
                            <option value="">All Vehicles</option>
                            @foreach($vehicles as $vehicle)
                            <option value="{{ $vehicle->id }}">{{ $vehicle->vehicle_number }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="date" class="form-control" id="dateFilter" placeholder="Trip Date">
                    </div>
                    <div class="col-md-3">
                        <button type="button" class="btn btn-secondary btn-sm" id="clearFilters">Clear Filters</button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Trip #</th>
                                <th>Date</th>
                                <th>Vehicle</th>
                                <th>Driver</th>
                                <th>Route</th>
                                <th>Customer</th>
                                <th>KM</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($trips as $trip)
                            <tr>
                                <td>
                                    <strong>{{ $trip->trip_number }}</strong>
                                </td>
                                <td>
                                    {{ $trip->trip_date->format('M d, Y') }}
                                    <small class="text-muted d-block">{{ $trip->start_time ? $trip->start_time->format('H:i') : 'N/A' }}</small>
                                </td>
                                <td>
                                    <div>
                                        <strong>{{ $trip->vehicle->vehicle_number }}</strong>
                                        <small class="text-muted d-block">{{ $trip->vehicle->make }} {{ $trip->vehicle->model }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <strong>{{ $trip->driver->name }}</strong>
                                        <small class="text-muted d-block">{{ $trip->driver->phone }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <strong>{{ $trip->start_location }}</strong>
                                        <i class="ti ti-arrow-right mx-1"></i>
                                        <strong>{{ $trip->end_location }}</strong>
                                    </div>
                                </td>
                                <td>
                                    {{ $trip->customer->name }}
                                    <small class="text-muted d-block">({{ ucfirst($trip->customer->type) }})</small>
                                </td>
                                <td>
                                    @if($trip->start_km && $trip->end_km)
                                        {{ $trip->end_km - $trip->start_km }} KM
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    @if($trip->total_amount)
                                        <strong>৳{{ number_format($trip->total_amount, 2) }}</strong>
                                    @else
                                        <span class="text-muted">Pending</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $statusColors = [
                                            'assigned' => 'info',
                                            'in_progress' => 'warning',
                                            'completed' => 'success',
                                            'cancelled' => 'danger'
                                        ];
                                    @endphp
                                    <span class="badge bg-{{ $statusColors[$trip->status] ?? 'secondary' }}">
                                        {{ ucwords(str_replace('_', ' ', $trip->status)) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('vehicle.trips.show', $trip) }}" class="btn btn-sm btn-outline-primary" title="View Details">
                                            <i class="ti ti-eye"></i>
                                        </a>
                                        @if($trip->status !== 'completed')
                                        <a href="{{ route('vehicle.trips.edit', $trip) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                                            <i class="ti ti-edit"></i>
                                        </a>
                                        @endif
                                        @if($trip->status === 'assigned')
                                        <form action="{{ route('vehicle.trips.start', $trip) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-outline-success" title="Start Trip">
                                                <i class="ti ti-player-play"></i>
                                            </button>
                                        </form>
                                        @elseif($trip->status === 'in_progress')
                                        <a href="{{ route('vehicle.trips.complete', $trip) }}" class="btn btn-sm btn-outline-warning" title="Complete Trip">
                                            <i class="ti ti-flag"></i>
                                        </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted">
                                    No trips found. <a href="{{ route('vehicle.trips.create') }}">Create the first trip</a>.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($trips->hasPages())
                <div class="d-flex justify-content-center mt-3">
                    {{ $trips->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Quick Stats Cards -->
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">{{ $totalTrips }}</h4>
                        <p class="card-text">Total Trips</p>
                    </div>
                    <div class="align-self-center">
                        <i class="ti ti-route fs-2"></i>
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
                        <h4 class="card-title">{{ $activeTrips }}</h4>
                        <p class="card-text">Active Trips</p>
                    </div>
                    <div class="align-self-center">
                        <i class="ti ti-clock fs-2"></i>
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
                        <h4 class="card-title">{{ $completedTrips }}</h4>
                        <p class="card-text">Completed Today</p>
                    </div>
                    <div class="align-self-center">
                        <i class="ti ti-check fs-2"></i>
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
                        <h4 class="card-title">৳{{ number_format($totalRevenue, 2) }}</h4>
                        <p class="card-text">Total Revenue</p>
                    </div>
                    <div class="align-self-center">
                        <i class="ti ti-currency-taka fs-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filter functionality
    const statusFilter = document.getElementById('statusFilter');
    const vehicleFilter = document.getElementById('vehicleFilter');
    const dateFilter = document.getElementById('dateFilter');
    const clearFilters = document.getElementById('clearFilters');
    
    function applyFilters() {
        const rows = document.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            if (row.children.length === 1) return; // Skip "no data" row
            
            let show = true;
            
            // Status filter
            if (statusFilter.value) {
                const statusBadge = row.querySelector('.badge');
                const status = statusBadge.textContent.toLowerCase().replace(' ', '_');
                if (status !== statusFilter.value) show = false;
            }
            
            // Vehicle filter
            if (vehicleFilter.value) {
                const vehicleCell = row.children[2];
                const vehicleText = vehicleCell.textContent;
                if (!vehicleText.includes(vehicleFilter.options[vehicleFilter.selectedIndex].text)) {
                    show = false;
                }
            }
            
            // Date filter
            if (dateFilter.value) {
                const dateCell = row.children[1];
                const tripDate = new Date(dateCell.textContent.trim());
                const filterDate = new Date(dateFilter.value);
                if (tripDate.toDateString() !== filterDate.toDateString()) {
                    show = false;
                }
            }
            
            row.style.display = show ? '' : 'none';
        });
    }
    
    statusFilter.addEventListener('change', applyFilters);
    vehicleFilter.addEventListener('change', applyFilters);
    dateFilter.addEventListener('change', applyFilters);
    
    clearFilters.addEventListener('click', function() {
        statusFilter.value = '';
        vehicleFilter.value = '';
        dateFilter.value = '';
        applyFilters();
    });
});
</script>
@endpush