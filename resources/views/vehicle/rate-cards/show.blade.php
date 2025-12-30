@extends('layouts.vertical', ['title' => 'Rate Card Details'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Vehicle Management', 'title' => 'Rate Card Details'])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h4 class="card-title">{{ $rateCard->name }}</h4>
                        </div>
                        <div class="col-auto">
                            <div class="btn-group">
                                <a href="{{ route('vehicle.rate-cards.edit', $rateCard) }}" class="btn btn-primary">
                                    <i class="ti ti-edit"></i> Edit
                                </a>
                                <a href="{{ route('vehicle.rate-cards.duplicate', $rateCard) }}" class="btn btn-success">
                                    <i class="ti ti-copy"></i> Duplicate
                                </a>
                                <button type="button" class="btn btn-{{ $rateCard->is_active ? 'warning' : 'success' }}" 
                                        onclick="toggleStatus({{ $rateCard->id }})">
                                    <i class="ti ti-{{ $rateCard->is_active ? 'pause' : 'play' }}"></i> 
                                    {{ $rateCard->is_active ? 'Deactivate' : 'Activate' }}
                                </button>
                                <a href="{{ route('vehicle.rate-cards.index') }}" class="btn btn-secondary">
                                    <i class="ti ti-arrow-left"></i> Back to List
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <!-- Basic Information -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Basic Information</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>Name:</strong></td>
                                            <td>{{ $rateCard->name }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Type:</strong></td>
                                            <td>
                                                <span class="badge bg-primary">{{ ucfirst($rateCard->type) }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Status:</strong></td>
                                            <td>
                                                <span class="badge bg-{{ $rateCard->is_active ? 'success' : 'secondary' }}">
                                                    {{ $rateCard->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Created:</strong></td>
                                            <td>{{ $rateCard->created_at->format('M d, Y g:i A') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Last Updated:</strong></td>
                                            <td>{{ $rateCard->updated_at->format('M d, Y g:i A') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Rate Structure -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Rate Structure</h5>
                                </div>
                                <div class="card-body">
                                    @if($rateCard->type === 'per_km')
                                        <div class="mb-3">
                                            <label class="form-label">Rate per KM:</label>
                                            <div class="h4 text-primary">৳{{ number_format($rateCard->rate_per_km, 2) }}</div>
                                        </div>
                                        
                                        @if($rateCard->minimum_fare > 0)
                                        <div class="mb-3">
                                            <label class="form-label">Minimum Fare:</label>
                                            <div class="h5 text-success">৳{{ number_format($rateCard->minimum_fare, 2) }}</div>
                                        </div>
                                        @endif
                                        
                                        @if($rateCard->waiting_rate > 0)
                                        <div class="mb-3">
                                            <label class="form-label">Waiting Rate (per hour):</label>
                                            <div class="h5 text-info">৳{{ number_format($rateCard->waiting_rate, 2) }}</div>
                                        </div>
                                        @endif

                                    @elseif($rateCard->type === 'hourly')
                                        <div class="mb-3">
                                            <label class="form-label">Rate per Hour:</label>
                                            <div class="h4 text-primary">৳{{ number_format($rateCard->rate_per_hour, 2) }}</div>
                                        </div>
                                        
                                        @if($rateCard->minimum_hours > 0)
                                        <div class="mb-3">
                                            <label class="form-label">Minimum Hours:</label>
                                            <div class="h5 text-success">{{ $rateCard->minimum_hours }} hours</div>
                                        </div>
                                        @endif

                                    @elseif($rateCard->type === 'fixed')
                                        <div class="mb-3">
                                            <label class="form-label">Fixed Rate:</label>
                                            <div class="h4 text-primary">৳{{ number_format($rateCard->fixed_rate, 2) }}</div>
                                        </div>
                                    @endif

                                    @if($rateCard->extra_km_rate > 0)
                                    <div class="mb-3">
                                        <label class="form-label">Extra KM Rate:</label>
                                        <div class="h5 text-warning">৳{{ number_format($rateCard->extra_km_rate, 2) }}</div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    @if($rateCard->description)
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Description</h5>
                                </div>
                                <div class="card-body">
                                    <p>{{ $rateCard->description }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Usage Statistics -->
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Usage Statistics</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center">
                                        <div class="col-md-3">
                                            <div class="border rounded p-3">
                                                <h4 class="text-primary">{{ $statistics['total_trips'] }}</h4>
                                                <p class="mb-0 text-muted">Total Trips</p>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="border rounded p-3">
                                                <h4 class="text-success">৳{{ number_format($statistics['total_revenue'], 0) }}</h4>
                                                <p class="mb-0 text-muted">Total Revenue</p>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="border rounded p-3">
                                                <h4 class="text-info">৳{{ number_format($statistics['avg_trip_value'], 0) }}</h4>
                                                <p class="mb-0 text-muted">Avg Trip Value</p>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="border rounded p-3">
                                                <h4 class="text-warning">{{ $statistics['active_customers'] }}</h4>
                                                <p class="mb-0 text-muted">Active Customers</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Trips -->
                    @if($recentTrips->count() > 0)
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Recent Trips (Last 10)</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Customer</th>
                                                    <th>Vehicle</th>
                                                    <th>Distance</th>
                                                    <th>Duration</th>
                                                    <th>Fare</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($recentTrips as $trip)
                                                <tr>
                                                    <td>{{ $trip->trip_date->format('M d, Y') }}</td>
                                                    <td>{{ $trip->customer->name ?? 'N/A' }}</td>
                                                    <td>{{ $trip->vehicle->plate_number }}</td>
                                                    <td>{{ number_format($trip->distance_km, 1) }} KM</td>
                                                    <td>
                                                        @if($trip->start_time && $trip->end_time)
                                                            {{ $trip->start_time->diffInHours($trip->end_time) }}h {{ $trip->start_time->diffInMinutes($trip->end_time) % 60 }}m
                                                        @else
                                                            N/A
                                                        @endif
                                                    </td>
                                                    <td>৳{{ number_format($trip->total_fare, 2) }}</td>
                                                    <td>
                                                        <span class="badge bg-{{ $trip->status == 'completed' ? 'success' : ($trip->status == 'in_progress' ? 'warning' : 'secondary') }}">
                                                            {{ ucfirst($trip->status) }}
                                                        </span>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function toggleStatus(rateCardId) {
    if (confirm('Are you sure you want to change the status of this rate card?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/vehicle/rate-cards/${rateCardId}/toggle-status`;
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