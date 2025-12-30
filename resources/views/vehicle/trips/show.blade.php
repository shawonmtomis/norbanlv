@extends('layouts.vertical', ['title' => 'Trip Details'])

@section('css')
@endsection

@section('content')
@include('layouts.partials.page-title', ['subtitle' => 'Vehicle Management', 'title' => 'Trip Details'])
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="ti ti-route me-2"></i>Trip Details - {{ $trip->trip_number }}
                    </h4>
                    <div class="d-flex gap-2">
                        @if($trip->status === 'assigned')
                        <form action="{{ route('vehicle.trips.start', $trip) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success btn-sm">
                                <i class="ti ti-player-play me-1"></i>Start Trip
                            </button>
                        </form>
                        @elseif($trip->status === 'in_progress')
                        <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#completeModal">
                            <i class="ti ti-flag me-1"></i>Complete Trip
                        </button>
                        @endif
                        
                        @if($trip->status !== 'completed')
                        <a href="{{ route('vehicle.trips.edit', $trip) }}" class="btn btn-outline-primary btn-sm">
                            <i class="ti ti-edit me-1"></i>Edit
                        </a>
                        @endif
                        
                        <a href="{{ route('vehicle.trips.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="ti ti-arrow-left me-1"></i>Back to Trips
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Trip Status Badge -->
                    <div class="col-12 mb-3">
                        @php
                            $statusColors = [
                                'assigned' => 'info',
                                'in_progress' => 'warning',
                                'completed' => 'success',
                                'cancelled' => 'danger'
                            ];
                        @endphp
                        <span class="badge bg-{{ $statusColors[$trip->status] ?? 'secondary' }} fs-6">
                            {{ ucwords(str_replace('_', ' ', $trip->status)) }}
                        </span>
                        @if($trip->status === 'completed' && $trip->invoice_id)
                        <span class="badge bg-secondary ms-2">Invoiced</span>
                        @endif
                    </div>

                    <!-- Trip Information -->
                    <div class="col-lg-8">
                        <div class="card border">
                            <div class="card-header">
                                <h6 class="card-title mb-0">Trip Information</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <strong>Trip Number:</strong><br>
                                        {{ $trip->trip_number }}
                                    </div>
                                    <div class="col-sm-6">
                                        <strong>Trip Date:</strong><br>
                                        {{ $trip->trip_date->format('M d, Y') }}
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <strong>Start Location:</strong><br>
                                        {{ $trip->start_location }}
                                    </div>
                                    <div class="col-sm-6">
                                        <strong>End Location:</strong><br>
                                        {{ $trip->end_location }}
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <strong>Start Time:</strong><br>
                                        {{ $trip->start_time ? $trip->start_time->format('h:i A') : 'Not Started' }}
                                    </div>
                                    <div class="col-sm-6">
                                        <strong>End Time:</strong><br>
                                        {{ $trip->end_time ? $trip->end_time->format('h:i A') : 'In Progress' }}
                                    </div>
                                </div>
                                @if($trip->purpose)
                                <hr>
                                <div class="row">
                                    <div class="col-12">
                                        <strong>Purpose:</strong><br>
                                        {{ $trip->purpose }}
                                    </div>
                                </div>
                                @endif
                                @if($trip->remarks)
                                <hr>
                                <div class="row">
                                    <div class="col-12">
                                        <strong>Remarks:</strong><br>
                                        {{ $trip->remarks }}
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- KM & Duration Information -->
                        <div class="card border mt-3">
                            <div class="card-header">
                                <h6 class="card-title mb-0">Distance & Duration</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <strong>Start KM:</strong><br>
                                        {{ $trip->start_km ? number_format($trip->start_km, 1) : 'N/A' }}
                                    </div>
                                    <div class="col-sm-6">
                                        <strong>End KM:</strong><br>
                                        {{ $trip->end_km ? number_format($trip->end_km, 1) : 'Pending' }}
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <strong>Total Distance:</strong><br>
                                        @if($trip->start_km && $trip->end_km)
                                            {{ number_format($trip->end_km - $trip->start_km, 1) }} KM
                                        @else
                                            Pending
                                        @endif
                                    </div>
                                    <div class="col-sm-6">
                                        <strong>Duration:</strong><br>
                                        {{ $trip->duration_hours ? number_format($trip->duration_hours, 2) . ' hours' : 'In Progress' }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Billing Information -->
                        @if($trip->total_amount)
                        <div class="card border mt-3">
                            <div class="card-header">
                                <h6 class="card-title mb-0">Billing Information</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <strong>KM Charges:</strong><br>
                                        ৳{{ number_format($trip->km_charge, 2) }}
                                    </div>
                                    <div class="col-sm-6">
                                        <strong>Time Charges:</strong><br>
                                        ৳{{ number_format($trip->time_charge, 2) }}
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <strong>OT Charges:</strong><br>
                                        ৳{{ number_format($trip->ot_charge, 2) }}
                                    </div>
                                    <div class="col-sm-6">
                                        <strong>Other Charges:</strong><br>
                                        ৳{{ number_format($trip->other_charge, 2) }}
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <strong>Rate Card Used:</strong><br>
                                        {{ $trip->rateCard ? $trip->rateCard->name : 'Default' }}
                                    </div>
                                    <div class="col-sm-6">
                                        <strong>Total Amount:</strong><br>
                                        <span class="fs-5 text-success">৳{{ number_format($trip->total_amount, 2) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Vehicle & Driver Info -->
                    <div class="col-lg-4">
                        <!-- Vehicle Information -->
                        <div class="card border">
                            <div class="card-header">
                                <h6 class="card-title mb-0">Vehicle Details</h6>
                            </div>
                            <div class="card-body">
                                <div class="text-center mb-3">
                                    <i class="ti ti-car fs-1 text-primary"></i>
                                </div>
                                <div class="text-center">
                                    <h6>{{ $trip->vehicle->vehicle_number }}</h6>
                                    <p class="text-muted mb-2">{{ $trip->vehicle->make }} {{ $trip->vehicle->model }}</p>
                                    <span class="badge bg-info">{{ ucfirst($trip->vehicle->type) }}</span>
                                    <span class="badge bg-secondary">{{ ucfirst($trip->vehicle->fuel_type) }}</span>
                                </div>
                                <hr>
                                <div class="small">
                                    <strong>Year:</strong> {{ $trip->vehicle->year }}<br>
                                    <strong>Color:</strong> {{ $trip->vehicle->color ?? 'N/A' }}<br>
                                    <strong>Capacity:</strong> {{ $trip->vehicle->seating_capacity ?? 'N/A' }} seats
                                </div>
                            </div>
                        </div>

                        <!-- Driver Information -->
                        <div class="card border mt-3">
                            <div class="card-header">
                                <h6 class="card-title mb-0">Driver Details</h6>
                            </div>
                            <div class="card-body">
                                <div class="text-center mb-3">
                                    <i class="ti ti-user-circle fs-1 text-success"></i>
                                </div>
                                <div class="text-center">
                                    <h6>{{ $trip->driver->name }}</h6>
                                    <p class="text-muted mb-2">{{ $trip->driver->phone }}</p>
                                    <span class="badge bg-success">{{ ucfirst($trip->driver->status) }}</span>
                                </div>
                                <hr>
                                <div class="small">
                                    <strong>License:</strong> {{ $trip->driver->license_number }}<br>
                                    <strong>Expiry:</strong> {{ $trip->driver->license_expiry->format('M d, Y') }}<br>
                                    @if($trip->driver->email)
                                    <strong>Email:</strong> {{ $trip->driver->email }}
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Customer Information -->
                        @if($trip->customer)
                        <div class="card border mt-3">
                            <div class="card-header">
                                <h6 class="card-title mb-0">Customer Details</h6>
                            </div>
                            <div class="card-body">
                                <div class="text-center mb-3">
                                    <i class="ti ti-building fs-1 text-info"></i>
                                </div>
                                <div class="text-center">
                                    <h6>{{ $trip->customer->name }}</h6>
                                    <p class="text-muted mb-2">{{ $trip->customer->customer_code }}</p>
                                    <span class="badge bg-info">{{ ucfirst($trip->customer->type) }}</span>
                                </div>
                                <hr>
                                <div class="small">
                                    @if($trip->customer->contact_person)
                                    <strong>Contact:</strong> {{ $trip->customer->contact_person }}<br>
                                    @endif
                                    @if($trip->customer->phone)
                                    <strong>Phone:</strong> {{ $trip->customer->phone }}<br>
                                    @endif
                                    @if($trip->customer->email)
                                    <strong>Email:</strong> {{ $trip->customer->email }}
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Complete Trip Modal -->
@if($trip->status === 'in_progress')
<div class="modal fade" id="completeModal" tabindex="-1" aria-labelledby="completeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('vehicle.trips.complete', $trip) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-header">
                    <h5 class="modal-title" id="completeModalLabel">Complete Trip</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <strong>Trip:</strong> {{ $trip->trip_number }}<br>
                        <strong>Started:</strong> {{ $trip->start_time->format('M d, Y h:i A') }}<br>
                        <strong>Start KM:</strong> {{ number_format($trip->start_km, 1) }}
                    </div>
                    
                    <div class="mb-3">
                        <label for="end_km" class="form-label">End KM Reading <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="end_km" name="end_km" 
                               step="0.1" min="{{ $trip->start_km }}" required>
                        <small class="text-muted">Must be greater than start KM ({{ number_format($trip->start_km, 1) }})</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="end_time" class="form-label">End Time</label>
                        <input type="datetime-local" class="form-control" id="end_time" name="end_time" 
                               value="{{ now()->format('Y-m-d\TH:i') }}">
                        <small class="text-muted">Leave blank to use current time</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="completion_remarks" class="form-label">Completion Remarks</label>
                        <textarea class="form-control" id="completion_remarks" name="remarks" rows="3"
                                  placeholder="Any notes about the trip completion"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Complete Trip</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Validate end KM input
    const endKmInput = document.getElementById('end_km');
    if (endKmInput) {
        const startKm = {{ $trip->start_km }};
        
        endKmInput.addEventListener('input', function() {
            const endKm = parseFloat(this.value);
            
            if (endKm <= startKm) {
                this.setCustomValidity('End KM must be greater than start KM (' + startKm + ')');
            } else {
                this.setCustomValidity('');
            }
        });
    }
    
    // Auto-calculate distance when end KM is entered
    if (endKmInput) {
        endKmInput.addEventListener('input', function() {
            const startKm = {{ $trip->start_km }};
            const endKm = parseFloat(this.value);
            
            if (endKm > startKm) {
                const distance = endKm - startKm;
                console.log('Distance will be: ' + distance.toFixed(1) + ' KM');
            }
        });
    }
});
</script>
@endpush