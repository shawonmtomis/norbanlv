@extends('layouts.vertical', ['title' => 'Start New Trip'])

@section('css')
@endsection

@section('content')
@include('layouts.partials.page-title', ['subtitle' => 'Vehicle Management', 'title' => 'Start New Trip'])

<div class="row justify-content-center">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="ti ti-car me-2"></i>Trip Details
                    </h4>
                    <a href="{{ route('vehicle-management.trips.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="ti ti-arrow-left me-1"></i>Back to Trips
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Please fix the following errors:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <form action="{{ route('vehicle-management.trips.store') }}" method="POST" id="tripForm">
                    @csrf
                    
                    <div class="row">
                        <!-- Vehicle Selection -->
                        <div class="col-md-6 mb-3">
                            <label for="vehicle_id" class="form-label">Vehicle <span class="text-danger">*</span></label>
                            <select class="form-select @error('vehicle_id') is-invalid @enderror" 
                                    id="vehicle_id" name="vehicle_id" required>
                                <option value="">Select Vehicle</option>
                                @foreach($vehicles as $vehicle)
                                <option value="{{ $vehicle->id }}" 
                                        data-current-km="{{ $vehicle->current_meter_reading }}"
                                        {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                    {{ $vehicle->registration_no }} 
                                    ({{ $vehicle->brand }} {{ $vehicle->model }})
                                    - Current: {{ number_format($vehicle->current_meter_reading) }} km
                                </option>
                                @endforeach
                            </select>
                            @error('vehicle_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div id="vehicleInfo" class="mt-2" style="display: none;">
                                <div class="alert alert-info">
                                    <strong>Current Meter Reading:</strong> <span id="currentKm">0</span> km
                                </div>
                            </div>
                        </div>

                        <!-- Driver Selection -->
                        <div class="col-md-6 mb-3">
                            <label for="driver_id" class="form-label">Driver</label>
                            <select class="form-select @error('driver_id') is-invalid @enderror" 
                                    id="driver_id" name="driver_id">
                                <option value="">Select Driver (Optional)</option>
                                @foreach($drivers as $driver)
                                <option value="{{ $driver->id }}" {{ old('driver_id') == $driver->id ? 'selected' : '' }}>
                                    {{ $driver->name }} - {{ $driver->license_type }} License
                                </option>
                                @endforeach
                            </select>
                            @error('driver_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Customer Selection -->
                        <div class="col-md-6 mb-3">
                            <label for="customer_id" class="form-label">Customer/Project</label>
                            <select class="form-select @error('customer_id') is-invalid @enderror" 
                                    id="customer_id" name="customer_id">
                                <option value="">Select Customer (Optional)</option>
                                @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }} ({{ ucfirst($customer->type) }})
                                </option>
                                @endforeach
                            </select>
                            @error('customer_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Trip Date -->
                        <div class="col-md-6 mb-3">
                            <label for="trip_date" class="form-label">Trip Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('trip_date') is-invalid @enderror" 
                                   id="trip_date" name="trip_date" 
                                   value="{{ old('trip_date', date('Y-m-d')) }}" 
                                   max="{{ date('Y-m-d') }}" required>
                            @error('trip_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Start Time -->
                        <div class="col-md-6 mb-3">
                            <label for="start_time" class="form-label">Start Time <span class="text-danger">*</span></label>
                            <input type="time" class="form-control @error('start_time') is-invalid @enderror" 
                                   id="start_time" name="start_time" 
                                   value="{{ old('start_time', date('H:i')) }}" required>
                            @error('start_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Start KM -->
                        <div class="col-md-6 mb-3">
                            <label for="start_km" class="form-label">Start KM Reading <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('start_km') is-invalid @enderror" 
                                   id="start_km" name="start_km" 
                                   value="{{ old('start_km') }}" 
                                   step="0.1" min="0" required>
                            @error('start_km')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Enter the current odometer reading</small>
                        </div>

                        <!-- Purpose -->
                        <div class="col-md-6 mb-3">
                            <label for="purpose" class="form-label">Purpose</label>
                            <input type="text" class="form-control @error('purpose') is-invalid @enderror" 
                                   id="purpose" name="purpose" 
                                   value="{{ old('purpose') }}" 
                                   placeholder="e.g., Official Meeting, Delivery">
                            @error('purpose')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Destination -->
                        <div class="col-12 mb-3">
                            <label for="destination" class="form-label">Destination</label>
                            <textarea class="form-control @error('destination') is-invalid @enderror" 
                                      id="destination" name="destination" rows="2" 
                                      placeholder="Enter destination address or route">{{ old('destination') }}</textarea>
                            @error('destination')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Remarks -->
                        <div class="col-12 mb-4">
                            <label for="remarks" class="form-label">Remarks</label>
                            <textarea class="form-control @error('remarks') is-invalid @enderror" 
                                      id="remarks" name="remarks" rows="2" 
                                      placeholder="Any additional notes">{{ old('remarks') }}</textarea>
                            @error('remarks')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Trip Information Panel -->
                    <div class="alert alert-info">
                        <h6><i class="ti ti-info-circle me-2"></i>Important Information:</h6>
                        <ul class="mb-0">
                            <li>Make sure to enter the correct meter reading</li>
                            <li>Start time will be used for OT calculation (10 hours threshold)</li>
                            <li>Weekend trips may have different billing rates</li>
                            <li>You can end the trip later from the trip management page</li>
                        </ul>
                    </div>

                    <!-- Submit Button -->
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('vehicle-management.trips.index') }}" class="btn btn-outline-secondary">
                            <i class="ti ti-x me-1"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="ti ti-check me-1"></i>Start Trip
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const vehicleSelect = document.getElementById('vehicle_id');
    const startKmInput = document.getElementById('start_km');
    const vehicleInfo = document.getElementById('vehicleInfo');
    const currentKmSpan = document.getElementById('currentKm');

    // Handle vehicle selection
    vehicleSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        
        if (selectedOption.value) {
            const currentKm = selectedOption.getAttribute('data-current-km');
            currentKmSpan.textContent = parseFloat(currentKm).toLocaleString();
            startKmInput.value = currentKm;
            startKmInput.min = currentKm;
            vehicleInfo.style.display = 'block';
        } else {
            vehicleInfo.style.display = 'none';
            startKmInput.value = '';
            startKmInput.min = '0';
        }
    });

    // Validate start KM
    startKmInput.addEventListener('input', function() {
        const vehicleSelect = document.getElementById('vehicle_id');
        const selectedOption = vehicleSelect.options[vehicleSelect.selectedIndex];
        
        if (selectedOption.value) {
            const currentKm = parseFloat(selectedOption.getAttribute('data-current-km'));
            const inputKm = parseFloat(this.value);
            
            if (inputKm < currentKm) {
                this.setCustomValidity('Start KM cannot be less than current meter reading (' + currentKm + ')');
            } else {
                this.setCustomValidity('');
            }
        }
    });

    // Initialize if vehicle is already selected (from old input)
    if (vehicleSelect.value) {
        vehicleSelect.dispatchEvent(new Event('change'));
    }

    // Form validation
    document.getElementById('tripForm').addEventListener('submit', function(e) {
        const vehicleId = vehicleSelect.value;
        const startKm = startKmInput.value;
        
        if (!vehicleId) {
            e.preventDefault();
            alert('Please select a vehicle');
            return;
        }
        
        if (!startKm) {
            e.preventDefault();
            alert('Please enter start KM reading');
            return;
        }
    });
});
</script>
@endsection