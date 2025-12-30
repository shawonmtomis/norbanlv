@extends('layouts.vertical', ['title' => 'Trip Report'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Vehicle Management', 'title' => 'Trip Report'])

    <div class="row">
        <div class="col-12">
            <!-- Filter Card -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Filter Options</h4>
                </div>
                <div class="card-body">
                    <form id="filterForm" method="GET" action="{{ route('vehicle.reports.trips') }}">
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
                                <label for="trip_status" class="form-label">Status</label>
                                <select class="form-select" id="trip_status" name="trip_status">
                                    <option value="">All Status</option>
                                    <option value="pending" {{ request('trip_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="in_progress" {{ request('trip_status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="completed" {{ request('trip_status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ request('trip_status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">Filter</button>
                                <a href="{{ route('vehicle.reports.export', ['type' => 'trips', 'format' => 'excel'] + request()->all()) }}" 
                                   class="btn btn-success">Export Excel</a>
                                <a href="{{ route('vehicle.reports.export', ['type' => 'trips', 'format' => 'pdf'] + request()->all()) }}" 
                                   class="btn btn-danger">Export PDF</a>
                                <a href="{{ route('vehicle.reports.trips') }}" class="btn btn-secondary">Clear</a>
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
                                    <h4>{{ number_format($summary['total_trips']) }}</h4>
                                    <p class="mb-0">Total Trips</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="ti ti-route fs-1"></i>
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
                                    <h4>{{ number_format($summary['total_km']) }} KM</h4>
                                    <p class="mb-0">Total Distance</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="ti ti-road fs-1"></i>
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
                                    <h4>৳{{ number_format($summary['total_revenue']) }}</h4>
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
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>{{ number_format($summary['avg_km_per_trip'] ?? 0, 1) }} KM</h4>
                                    <p class="mb-0">Avg. KM/Trip</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="ti ti-calculator fs-1"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Trip Details Table -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Trip Details</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="tripsTable">
                            <thead>
                                <tr>
                                    <th>Trip ID</th>
                                    <th>Date</th>
                                    <th>Vehicle</th>
                                    <th>Driver</th>
                                    <th>Customer</th>
                                    <th>Route</th>
                                    <th>KM</th>
                                    <th>Duration</th>
                                    <th>Revenue</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($trips as $trip)
                                    <tr>
                                        <td>{{ $trip->trip_no ?? 'N/A' }}</td>
                                        <td>{{ $trip->trip_date->format('Y-m-d') }}</td>
                                        <td>{{ $trip->vehicle->registration_no ?? 'N/A' }}</td>
                                        <td>{{ $trip->driver->name ?? 'N/A' }}</td>
                                        <td>{{ $trip->customer->name ?? 'N/A' }}</td>
                                        <td>{{ $trip->purpose ?? 'N/A' }} to {{ $trip->destination ?? 'N/A' }}</td>
                                        <td>{{ number_format($trip->total_km ?? 0, 1) }}</td>
                                        <td>
                                            @if($trip->start_time && $trip->end_time)
                                                {{ $trip->start_time->diffForHumans($trip->end_time, true) }}
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td>৳{{ number_format($trip->total_fare, 2) }}</td>
                                        <td>
                                            <span class="badge 
                                                @if($trip->status == 'completed') bg-success 
                                                @elseif($trip->status == 'in_progress') bg-warning 
                                                @elseif($trip->status == 'cancelled') bg-danger 
                                                @else bg-secondary 
                                                @endif">
                                                {{ ucfirst($trip->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center">No trips found for the selected criteria.</td>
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
    $('#tripsTable').DataTable({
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
</script>
@endpush