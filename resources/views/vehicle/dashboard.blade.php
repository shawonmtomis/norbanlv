@extends('layouts.vertical', ['title' => 'Vehicle Management Dashboard'])

@section('css')
@endsection

@section('content')
@include('layouts.partials.page-title', ['subtitle' => 'Vehicle Management', 'title' => 'Dashboard & Overview'])

<div class="row">
    <!-- Overview Cards -->
    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="avatar-sm bg-primary rounded">
                            <i class="ti ti-car font-size-20 text-white"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="mb-0 font-size-15">Total Vehicles</h6>
                        <h4 class="my-1 text-primary">{{ $totalVehicles }}</h4>
                        <p class="text-muted mb-0">
                            <span class="text-success me-2">{{ $activeVehicles }} Active</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="avatar-sm bg-success rounded">
                            <i class="ti ti-route font-size-20 text-white"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="mb-0 font-size-15">Active Trips</h6>
                        <h4 class="my-1 text-success">{{ $activeTrips }}</h4>
                        <p class="text-muted mb-0">
                            <span class="text-info me-2">{{ $tripsToday }} Today</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="avatar-sm bg-warning rounded">
                            <i class="ti ti-speedometer font-size-20 text-white"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="mb-0 font-size-15">Total KM</h6>
                        <h4 class="my-1 text-warning">{{ number_format($totalKm) }}</h4>
                        <p class="text-muted mb-0">
                            <span class="text-success me-2">{{ number_format($kmThisMonth) }} This Month</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="avatar-sm bg-info rounded">
                            <i class="ti ti-currency-taka font-size-20 text-white"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="mb-0 font-size-15">Total Revenue</h6>
                        <h4 class="my-1 text-info">৳{{ number_format($totalRevenue) }}</h4>
                        <p class="text-muted mb-0">
                            <span class="text-success me-2">৳{{ number_format($revenueThisMonth) }} This Month</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Activities -->
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Recent Activities</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-borderless table-nowrap mb-0">
                        <thead>
                            <tr>
                                <th>Activity</th>
                                <th>Vehicle</th>
                                <th>Driver</th>
                                <th>Status</th>
                                <th>Time</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentActivities as $activity)
                            <tr>
                                <td>{{ $activity->description }}</td>
                                <td>
                                    <span class="fw-medium">{{ $activity->vehicle->vehicle_number }}</span>
                                    <br><small class="text-muted">{{ $activity->vehicle->make }} {{ $activity->vehicle->model }}</small>
                                </td>
                                <td>{{ $activity->driver->name ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-{{ $activity->status === 'completed' ? 'success' : 'warning' }}">
                                        {{ ucfirst($activity->status) }}
                                    </span>
                                </td>
                                <td>{{ $activity->created_at->diffForHumans() }}</td>
                                <td>
                                    <a href="{{ route('vehicle.trips.show', $activity) }}" class="btn btn-sm btn-outline-primary">View</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">No recent activities</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Vehicle Status -->
    <div class="col-xl-4">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Vehicle Status</h4>
            </div>
            <div class="card-body">
                <div class="text-center">
                    <div class="row">
                        <div class="col-6">
                            <div class="mt-4">
                                <p class="text-muted text-uppercase font-size-13 mb-1">Active</p>
                                <h4 class="mb-0">{{ $activeVehicles }}</h4>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mt-4">
                                <p class="text-muted text-uppercase font-size-13 mb-1">Maintenance</p>
                                <h4 class="mb-0">{{ $maintenanceVehicles }}</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <a href="{{ route('vehicles.index') }}" class="btn btn-primary w-100">
                        <i class="ti ti-car me-1"></i> View All Vehicles
                    </a>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Quick Actions</h4>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('vehicle.trips.create') }}" class="btn btn-success">
                        <i class="ti ti-plus me-2"></i> Create Trip
                    </a>
                    <a href="{{ route('vehicles.create') }}" class="btn btn-info">
                        <i class="ti ti-car-garage me-2"></i> Add Vehicle
                    </a>
                    <a href="{{ route('vehicle.maintenance.index') }}" class="btn btn-warning">
                        <i class="ti ti-tools me-2"></i> Maintenance
                    </a>
                    <a href="{{ route('vehicle.invoices.index') }}" class="btn btn-secondary">
                        <i class="ti ti-file-invoice me-2"></i> Invoices
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Maintenance Alerts -->
@if($maintenanceAlerts->count() > 0)
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h4 class="card-title mb-0">
                    <i class="ti ti-alert-triangle me-2"></i> Maintenance Alerts
                </h4>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($maintenanceAlerts as $alert)
                    <div class="col-md-6 col-lg-4 mb-3">
                        <div class="alert alert-{{ $alert->priority === 'critical' ? 'danger' : ($alert->priority === 'high' ? 'warning' : 'info') }}">
                            <h6 class="alert-heading">{{ $alert->vehicle->registration_no ?? $alert->vehicle->plate_number }}</h6>
                            <p class="mb-0">{{ $alert->message }}</p>
                            <small class="text-muted">{{ ucfirst(str_replace('_', ' ', $alert->type)) }}</small>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@section('script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-refresh every 30 seconds
    setInterval(function() {
        // Only refresh if page is visible
        if (!document.hidden) {
            location.reload();
        }
    }, 30000);
});
</script>
@endsection

@section('script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-refresh every 30 seconds
    setInterval(function() {
        // Only refresh if page is visible
        if (!document.hidden) {
            location.reload();
        }
    }, 30000);
});
</script>
@endsection