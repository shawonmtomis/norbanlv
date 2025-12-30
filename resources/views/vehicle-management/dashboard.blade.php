@extends('layouts.vertical', ['title' => 'Vehicle Management Dashboard'])

@section('css')
@endsection

@section('content')
@include('layouts.partials.page-title', ['subtitle' => 'Management', 'title' => 'Vehicle Management Dashboard'])

<div class="row">
    <!-- Key Metrics Cards -->
    <div class="col-xl-3 col-lg-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar-md bg-primary bg-opacity-10 rounded me-3">
                        <i class="ti ti-car text-primary fs-24"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h4 class="mb-1">{{ $totalVehicles }}</h4>
                        <p class="text-muted mb-0">Total Vehicles</p>
                        <small class="text-success">
                            <i class="ti ti-circle-check me-1"></i>{{ $activeVehicles }} Active
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar-md bg-warning bg-opacity-10 rounded me-3">
                        <i class="ti ti-road text-warning fs-24"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h4 class="mb-1">{{ number_format($todayKm, 1) }}</h4>
                        <p class="text-muted mb-0">Today's KM</p>
                        <small class="text-info">
                            <i class="ti ti-calendar me-1"></i>{{ $todayTrips }} Trips
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar-md bg-danger bg-opacity-10 rounded me-3">
                        <i class="ti ti-clock text-danger fs-24"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h4 class="mb-1">{{ round($todayOtMinutes / 60, 1) }}</h4>
                        <p class="text-muted mb-0">OT Hours Today</p>
                        <small class="text-warning">
                            <i class="ti ti-trending-up me-1"></i>{{ $ongoingTrips }} Ongoing
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-lg-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar-md bg-success bg-opacity-10 rounded me-3">
                        <i class="ti ti-gas-station text-success fs-24"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h4 class="mb-1">৳{{ number_format($monthlyFuelCost) }}</h4>
                        <p class="text-muted mb-0">Monthly Fuel</p>
                        <small class="text-muted">
                            <i class="ti ti-wrench me-1"></i>৳{{ number_format($monthlyMaintenanceCost) }} Maintenance
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Vehicle Status Chart -->
    <div class="col-xl-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="ti ti-chart-pie me-2"></i>Vehicle Status
                </h5>
            </div>
            <div class="card-body">
                <div id="vehicleStatusChart"></div>
                <div class="row mt-3">
                    @foreach($vehicleStatus as $status => $count)
                    <div class="col-6 mb-2">
                        <div class="d-flex align-items-center">
                            <span class="badge bg-{{ $status === 'active' ? 'success' : ($status === 'maintenance' ? 'warning' : 'secondary') }} me-2">&nbsp;</span>
                            <span class="text-muted">{{ ucfirst($status) }}: {{ $count }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Trips -->
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="ti ti-list me-2"></i>Recent Trips
                </h5>
                <a href="{{ route('vehicle-management.trips.index') }}" class="btn btn-sm btn-primary">
                    <i class="ti ti-eye me-1"></i>View All
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Trip No</th>
                                <th>Vehicle</th>
                                <th>Driver</th>
                                <th>Date</th>
                                <th>KM</th>
                                <th>Status</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentTrips as $trip)
                            <tr>
                                <td>
                                    <a href="{{ route('vehicle-management.trips.show', $trip) }}" class="text-primary fw-medium">
                                        {{ $trip->trip_no }}
                                    </a>
                                </td>
                                <td>{{ $trip->vehicle->registration_no }}</td>
                                <td>{{ $trip->driver->name ?? 'N/A' }}</td>
                                <td>{{ $trip->trip_date->format('M d, Y') }}</td>
                                <td>{{ number_format($trip->total_km ?? 0, 1) }} km</td>
                                <td>
                                    <span class="badge bg-{{ $trip->status === 'completed' ? 'success' : ($trip->status === 'ongoing' ? 'warning' : 'secondary') }}">
                                        {{ ucfirst($trip->status) }}
                                    </span>
                                </td>
                                <td>৳{{ number_format($trip->total_amount ?? 0, 2) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">No recent trips</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Alerts Section -->
@if(count($maintenanceAlerts['dueMaintenance']) > 0 || count($maintenanceAlerts['expiringInsurance']) > 0)
<div class="row">
    <div class="col-12">
        <div class="card border-warning">
            <div class="card-header bg-warning bg-opacity-10">
                <h5 class="card-title text-warning mb-0">
                    <i class="ti ti-alert-triangle me-2"></i>Maintenance & Insurance Alerts
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @if(count($maintenanceAlerts['dueMaintenance']) > 0)
                    <div class="col-md-6">
                        <h6 class="text-warning">Maintenance Due</h6>
                        @foreach($maintenanceAlerts['dueMaintenance'] as $vehicle)
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <strong>{{ $vehicle->registration_no }}</strong> requires maintenance
                            <small class="d-block">Current: {{ number_format($vehicle->current_meter_reading) }} km</small>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        @endforeach
                    </div>
                    @endif

                    @if(count($maintenanceAlerts['expiringInsurance']) > 0)
                    <div class="col-md-6">
                        <h6 class="text-danger">Insurance Expiring</h6>
                        @foreach($maintenanceAlerts['expiringInsurance'] as $vehicle)
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>{{ $vehicle->registration_no }}</strong> insurance expiring
                            <small class="d-block">{{ $vehicle->insurance_expiry->format('M d, Y') }}</small>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Quick Actions -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="ti ti-zap me-2"></i>Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-3 col-md-6 mb-3">
                        <a href="{{ route('vehicle-management.trips.create') }}" class="btn btn-primary w-100">
                            <i class="ti ti-plus me-2"></i>Start New Trip
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <a href="{{ route('vehicle-management.vehicles.index') }}" class="btn btn-outline-primary w-100">
                            <i class="ti ti-car me-2"></i>Manage Vehicles
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <a href="#" class="btn btn-outline-success w-100">
                            <i class="ti ti-gas-station me-2"></i>Add Fuel Entry
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <a href="#" class="btn btn-outline-warning w-100">
                            <i class="ti ti-file-text me-2"></i>Generate Report
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
// Vehicle Status Chart
document.addEventListener('DOMContentLoaded', function() {
    const vehicleStatusData = @json(array_values($vehicleStatus));
    const vehicleStatusLabels = @json(array_keys($vehicleStatus));
    
    if (vehicleStatusData.length > 0) {
        const options = {
            series: vehicleStatusData,
            labels: vehicleStatusLabels.map(label => label.charAt(0).toUpperCase() + label.slice(1)),
            chart: {
                type: 'donut',
                height: 200,
            },
            colors: ['#28a745', '#ffc107', '#6c757d', '#dc3545'],
            legend: {
                show: false
            },
            responsive: [{
                breakpoint: 480,
                options: {
                    chart: {
                        width: 200
                    },
                    legend: {
                        position: 'bottom'
                    }
                }
            }]
        };

        const chart = new ApexCharts(document.querySelector("#vehicleStatusChart"), options);
        chart.render();
    }

    // Auto-refresh dashboard data every 30 seconds
    setInterval(function() {
        // You can add AJAX calls here to refresh specific data
    }, 30000);
});
</script>
@endsection