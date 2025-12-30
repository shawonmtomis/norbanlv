@extends('layouts.vertical', ['title' => $driver->name])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Vehicle Management', 'title' => 'Driver Details'])

    <div class="row">
        <!-- Driver Info Card -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    @if($driver->photo)
                        <img src="{{ asset('storage/' . $driver->photo) }}" 
                             alt="{{ $driver->name }}" 
                             class="rounded-circle mb-3" 
                             width="120" height="120">
                    @else
                        <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" 
                             style="width: 120px; height: 120px;">
                            <i class="ti ti-user text-white fs-1"></i>
                        </div>
                    @endif
                    
                    <h4>{{ $driver->name }}</h4>
                    <p class="text-muted">{{ $driver->driver_id }}</p>
                    
                    @if($driver->status == 'active')
                        <span class="badge bg-success fs-6">Active Driver</span>
                    @elseif($driver->status == 'inactive')
                        <span class="badge bg-secondary fs-6">Inactive</span>
                    @elseif($driver->status == 'suspended')
                        <span class="badge bg-danger fs-6">Suspended</span>
                    @else
                        <span class="badge bg-warning fs-6">{{ ucfirst($driver->status) }}</span>
                    @endif
                    
                    <div class="d-grid gap-2 mt-3">
                        <a href="{{ route('vehicle.drivers.edit', $driver) }}" class="btn btn-primary">
                            <i class="ti ti-edit"></i> Edit Driver
                        </a>
                        <button type="button" class="btn btn-outline-warning" onclick="toggleStatus('{{ $driver->id }}')">
                            <i class="ti ti-{{ $driver->status == 'active' ? 'pause' : 'play' }}"></i>
                            {{ $driver->status == 'active' ? 'Deactivate' : 'Activate' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Driver Details -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Driver Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tbody>
                                    <tr>
                                        <td class="fw-medium text-muted">Driver ID:</td>
                                        <td>{{ $driver->driver_id }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-medium text-muted">Full Name:</td>
                                        <td>{{ $driver->name }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-medium text-muted">Phone:</td>
                                        <td>
                                            <a href="tel:{{ $driver->phone }}">{{ $driver->phone }}</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-medium text-muted">Email:</td>
                                        <td>
                                            @if($driver->email)
                                                <a href="mailto:{{ $driver->email }}">{{ $driver->email }}</a>
                                            @else
                                                <span class="text-muted">Not provided</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-medium text-muted">Address:</td>
                                        <td>{{ $driver->address ?: 'Not provided' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tbody>
                                    <tr>
                                        <td class="fw-medium text-muted">License Number:</td>
                                        <td>{{ $driver->license_no }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-medium text-muted">License Type:</td>
                                        <td>{{ $driver->license_type ?: 'Not specified' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-medium text-muted">License Expiry:</td>
                                        <td>
                                            @if($driver->license_expiry)
                                                {{ $driver->license_expiry->format('M d, Y') }}
                                                @php
                                                    $daysToExpiry = now()->diffInDays($driver->license_expiry, false);
                                                @endphp
                                                @if($daysToExpiry < 0)
                                                    <span class="badge bg-danger ms-2">Expired</span>
                                                @elseif($daysToExpiry <= 30)
                                                    <span class="badge bg-warning ms-2">Expires in {{ $daysToExpiry }} days</span>
                                                @endif
                                            @else
                                                <span class="text-muted">Not provided</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="fw-medium text-muted">Experience:</td>
                                        <td>{{ $driver->years_of_experience ? $driver->years_of_experience . ' years' : 'Not specified' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-medium text-muted">Date Hired:</td>
                                        <td>{{ $driver->joining_date ? $driver->joining_date->format('M d, Y') : 'Not specified' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    @if($driver->notes)
                        <div class="mt-3">
                            <h6>Notes:</h6>
                            <div class="bg-light p-3 rounded">
                                {{ $driver->notes }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Trip Statistics -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h3 class="text-primary">{{ $stats['total_trips'] ?? 0 }}</h3>
                    <p class="mb-0 text-muted">Total Trips</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h3 class="text-success">{{ number_format($stats['total_distance'] ?? 0, 1) }} km</h3>
                    <p class="mb-0 text-muted">Total Distance</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h3 class="text-info">₹{{ number_format($stats['total_earnings'] ?? 0, 2) }}</h3>
                    <p class="mb-0 text-muted">Total Earnings</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body text-center">
                    <h3 class="text-warning">{{ number_format($stats['avg_rating'] ?? 0, 1) }}/5</h3>
                    <p class="mb-0 text-muted">Average Rating</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Trips -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="card-title mb-0">Recent Trips</h5>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('vehicle.trips.index', ['driver_id' => $driver->id]) }}" class="btn btn-outline-primary btn-sm">
                                View All Trips
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Trip ID</th>
                                    <th>Route</th>
                                    <th>Vehicle</th>
                                    <th>Date</th>
                                    <th>Distance</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentTrips as $trip)
                                    <tr>
                                        <td>{{ $trip->trip_number }}</td>
                                        <td>
                                            <div>
                                                <div class="fw-medium">{{ $trip->pickup_location }}</div>
                                                <small class="text-muted">to {{ $trip->drop_location }}</small>
                                            </div>
                                        </td>
                                        <td>{{ $trip->vehicle->vehicle_number ?? 'N/A' }}</td>
                                        <td>{{ $trip->trip_date->format('M d, Y') }}</td>
                                        <td>{{ $trip->distance ? number_format($trip->distance, 1) . ' km' : 'N/A' }}</td>
                                        <td>
                                            @if($trip->status == 'completed')
                                                <span class="badge bg-success">Completed</span>
                                            @elseif($trip->status == 'in_progress')
                                                <span class="badge bg-primary">In Progress</span>
                                            @elseif($trip->status == 'cancelled')
                                                <span class="badge bg-danger">Cancelled</span>
                                            @else
                                                <span class="badge bg-warning">{{ ucfirst($trip->status) }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('vehicle.trips.show', $trip) }}" class="btn btn-outline-info btn-sm">
                                                <i class="ti ti-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-3">
                                            No trips found for this driver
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
@endsection

@push('scripts')
<script>
function toggleStatus(driverId) {
    if (confirm('Are you sure you want to change the status of this driver?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/vehicle/drivers/${driverId}/toggle-status`;
        form.style.display = 'none';
        
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '{{ csrf_token() }}';
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'PATCH';
        
        form.appendChild(csrfInput);
        form.appendChild(methodInput);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endpush