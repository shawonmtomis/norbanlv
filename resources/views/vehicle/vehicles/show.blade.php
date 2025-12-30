@extends('layouts.vertical', ['title' => 'Vehicle Details'])

@section('title', 'Vehicle Details')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="ti ti-car me-2"></i>{{ $vehicle->vehicle_number }}
                    </h4>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-outline-{{ $vehicle->status === 'active' ? 'warning' : 'success' }}" 
                                onclick="toggleStatus('{{ $vehicle->id }}')">
                            <i class="ti ti-power me-1"></i>{{ $vehicle->status === 'active' ? 'Deactivate' : 'Activate' }}
                        </button>
                        <a href="{{ route('vehicles.edit', $vehicle) }}" class="btn btn-outline-primary btn-sm">
                            <i class="ti ti-edit me-1"></i>Edit
                        </a>
                        <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="ti ti-arrow-left me-1"></i>Back to Vehicles
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Vehicle Status & Info -->
                    <div class="col-12 mb-3">
                        @php
                            $statusColors = [
                                'active' => 'success',
                                'maintenance' => 'warning', 
                                'inactive' => 'secondary',
                                'out_of_service' => 'danger'
                            ];
                        @endphp
                        <div class="d-flex align-items-center gap-3">
                            <span class="badge bg-{{ $statusColors[$vehicle->status] ?? 'secondary' }} fs-6">
                                {{ ucwords(str_replace('_', ' ', $vehicle->status)) }}
                            </span>
                            <span class="badge bg-info">{{ ucfirst($vehicle->ownership_type) }}</span>
                            @if($vehicle->currentDriver)
                            <span class="badge bg-primary">Assigned to {{ $vehicle->currentDriver->name }}</span>
                            @else
                            <span class="badge bg-secondary">No Driver Assigned</span>
                            @endif
                        </div>
                    </div>

                    <!-- Basic Vehicle Information -->
                    <div class="col-lg-8">
                        <div class="card border">
                            <div class="card-header">
                                <h6 class="card-title mb-0">Vehicle Information</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-6 mb-3">
                                        <strong>Vehicle Number:</strong><br>
                                        <span class="fs-5">{{ $vehicle->vehicle_number }}</span>
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <strong>Type:</strong><br>
                                        {{ ucfirst($vehicle->type) }}
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <strong>Make & Model:</strong><br>
                                        {{ $vehicle->make }} {{ $vehicle->model }}
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <strong>Year:</strong><br>
                                        {{ $vehicle->year }}
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <strong>Color:</strong><br>
                                        {{ $vehicle->color ?? 'Not specified' }}
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <strong>Fuel Type:</strong><br>
                                        {{ ucfirst($vehicle->fuel_type) }}
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <strong>Seating Capacity:</strong><br>
                                        {{ $vehicle->seating_capacity ?? 'Not specified' }} seats
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <strong>Current KM:</strong><br>
                                        <span class="text-primary fw-bold">{{ number_format($vehicle->current_meter_reading) }} km</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Technical Details -->
                        <div class="card border mt-3">
                            <div class="card-header">
                                <h6 class="card-title mb-0">Technical Details</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-6 mb-3">
                                        <strong>Engine Number:</strong><br>
                                        {{ $vehicle->engine_number ?? 'Not specified' }}
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <strong>Chassis Number:</strong><br>
                                        {{ $vehicle->chassis_number ?? 'Not specified' }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Purchase & Registration -->
                        <div class="card border mt-3">
                            <div class="card-header">
                                <h6 class="card-title mb-0">Purchase & Registration</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-6 mb-3">
                                        <strong>Purchase Date:</strong><br>
                                        {{ $vehicle->purchase_date ? $vehicle->purchase_date->format('M d, Y') : 'Not specified' }}
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <strong>Purchase Price:</strong><br>
                                        {{ $vehicle->purchase_price ? '৳' . number_format($vehicle->purchase_price, 2) : 'Not specified' }}
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <strong>Insurance Expiry:</strong><br>
                                        @if($vehicle->insurance_expiry)
                                            {{ $vehicle->insurance_expiry->format('M d, Y') }}
                                            @if($vehicle->insurance_expiry < now())
                                                <span class="badge bg-danger ms-2">Expired</span>
                                            @elseif($vehicle->insurance_expiry < now()->addDays(30))
                                                <span class="badge bg-warning ms-2">Expiring Soon</span>
                                            @endif
                                        @else
                                            Not specified
                                        @endif
                                    </div>
                                    <div class="col-sm-6 mb-3">
                                        <strong>Registration Expiry:</strong><br>
                                        @if($vehicle->registration_expiry)
                                            {{ $vehicle->registration_expiry->format('M d, Y') }}
                                            @if($vehicle->registration_expiry < now())
                                                <span class="badge bg-danger ms-2">Expired</span>
                                            @elseif($vehicle->registration_expiry < now()->addDays(30))
                                                <span class="badge bg-warning ms-2">Expiring Soon</span>
                                            @endif
                                        @else
                                            Not specified
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($vehicle->notes)
                        <!-- Notes -->
                        <div class="card border mt-3">
                            <div class="card-header">
                                <h6 class="card-title mb-0">Notes</h6>
                            </div>
                            <div class="card-body">
                                <p>{{ $vehicle->notes }}</p>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Statistics & Quick Actions -->
                    <div class="col-lg-4">
                        <!-- Quick Stats -->
                        <div class="card border">
                            <div class="card-header">
                                <h6 class="card-title mb-0">Vehicle Statistics</h6>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-6">
                                        <div class="border-end">
                                            <h4 class="text-primary">{{ $totalTrips }}</h4>
                                            <small class="text-muted">Total Trips</small>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <h4 class="text-success">{{ $completedTrips }}</h4>
                                        <small class="text-muted">Completed</small>
                                    </div>
                                </div>
                                <hr>
                                <div class="row text-center">
                                    <div class="col-6">
                                        <div class="border-end">
                                            <h4 class="text-info">{{ number_format($totalKm, 0) }}</h4>
                                            <small class="text-muted">Total KM</small>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <h4 class="text-warning">{{ number_format($totalRevenue, 0) }}</h4>
                                        <small class="text-muted">Revenue (৳)</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Current Driver Info -->
                        @if($vehicle->currentDriver)
                        <div class="card border mt-3">
                            <div class="card-header">
                                <h6 class="card-title mb-0">Current Driver</h6>
                            </div>
                            <div class="card-body text-center">
                                <i class="ti ti-user-circle fs-1 text-success mb-2"></i>
                                <h6>{{ $vehicle->currentDriver->name }}</h6>
                                <p class="text-muted mb-2">{{ $vehicle->currentDriver->phone }}</p>
                                <span class="badge bg-success">{{ ucfirst($vehicle->currentDriver->status) }}</span>
                                <div class="mt-3">
                                    <a href="{{ route('vehicle.drivers.show', $vehicle->currentDriver) }}" class="btn btn-outline-primary btn-sm">
                                        View Driver Details
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Quick Actions -->
                        <div class="card border mt-3">
                            <div class="card-header">
                                <h6 class="card-title mb-0">Quick Actions</h6>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <a href="{{ route('vehicle.trips.create', ['vehicle_id' => $vehicle->id]) }}" class="btn btn-primary">
                                        <i class="ti ti-route me-2"></i>Create Trip
                                    </a>
                                    <a href="{{ route('vehicle.maintenance.create', ['vehicle_id' => $vehicle->id]) }}" class="btn btn-warning">
                                        <i class="ti ti-tools me-2"></i>Schedule Maintenance
                                    </a>
                                    <a href="#" class="btn btn-info" onclick="viewMaintenanceHistory('{{ $vehicle->id }}')">
                                        <i class="ti ti-history me-2"></i>Maintenance History
                                    </a>
                                    <a href="#" class="btn btn-success" onclick="viewTripHistory('{{ $vehicle->id }}')">
                                        <i class="ti ti-list me-2"></i>Trip History
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Maintenance Alerts -->
                        @if($maintenanceAlerts->count() > 0)
                        <div class="card border mt-3">
                            <div class="card-header bg-warning text-dark">
                                <h6 class="card-title mb-0">
                                    <i class="ti ti-alert-triangle me-2"></i>Maintenance Alerts
                                </h6>
                            </div>
                            <div class="card-body">
                                @foreach($maintenanceAlerts as $alert)
                                <div class="alert alert-warning alert-sm mb-2">
                                    <strong>{{ $alert->type }}:</strong> {{ $alert->message }}
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Trips -->
@if($recentTrips->count() > 0)
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Recent Trips</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Trip #</th>
                                <th>Date</th>
                                <th>Route</th>
                                <th>Driver</th>
                                <th>KM</th>
                                <th>Status</th>
                                <th>Amount</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentTrips as $trip)
                            <tr>
                                <td>{{ $trip->trip_number }}</td>
                                <td>{{ $trip->trip_date->format('M d') }}</td>
                                <td>{{ $trip->start_location }} → {{ $trip->end_location }}</td>
                                <td>{{ $trip->driver->name }}</td>
                                <td>
                                    @if($trip->start_km && $trip->end_km)
                                        {{ number_format($trip->end_km - $trip->start_km, 1) }} KM
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $trip->status === 'completed' ? 'success' : 'warning' }}">
                                        {{ ucfirst($trip->status) }}
                                    </span>
                                </td>
                                <td>
                                    @if($trip->total_amount)
                                        ৳{{ number_format($trip->total_amount, 0) }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('vehicle.trips.show', $trip) }}" class="btn btn-outline-primary btn-sm">
                                        <i class="ti ti-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="text-center mt-3">
                    <a href="{{ route('vehicle.trips.index', ['vehicle_id' => $vehicle->id]) }}" class="btn btn-outline-primary">
                        View All Trips
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
function toggleStatus(vehicleId) {
    if (confirm('Are you sure you want to change the vehicle status?')) {
        fetch(`/vehicles/${vehicleId}/status`, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error updating status');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error updating status');
        });
    }
}

function viewMaintenanceHistory(vehicleId) {
    // This would open a modal or navigate to maintenance history page
    window.location.href = `/vehicle/maintenance?vehicle_id=${vehicleId}`;
}

function viewTripHistory(vehicleId) {
    // This would open a modal or navigate to trip history page
    window.location.href = `/vehicle/trips?vehicle_id=${vehicleId}`;
}
</script>
@endpush