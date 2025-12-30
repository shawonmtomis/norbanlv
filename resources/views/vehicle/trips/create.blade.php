@extends('layouts.vertical', ['title' => 'Create New Trip'])

@section('css')
@endsection

@section('content')
@include('layouts.partials.page-title', ['subtitle' => 'Vehicle Management', 'title' => 'Create New Trip'])
<div class="row justify-content-center">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center w-100">
                    <h4 class="card-title mb-0">
                        <i class="ti ti-car me-2"></i>Start New Trip
                    </h4>
                    <a href="{{ route('vehicle.trips.index') }}" class="btn btn-secondary btn-sm">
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

                <form action="{{ route('vehicle.trips.store') }}" method="POST" id="tripForm">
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
                                    {{ $vehicle->vehicle_number }} 
                                    ({{ $vehicle->make }} {{ $vehicle->model }})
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
                            <label for="driver_id" class="form-label">Driver <span class="text-danger">*</span></label>
                            <select class="form-select @error('driver_id') is-invalid @enderror" 
                                    id="driver_id" name="driver_id" required>
                                <option value="">Select Driver</option>
                                @foreach($drivers as $driver)
                                <option value="{{ $driver->id }}" {{ old('driver_id') == $driver->id ? 'selected' : '' }}>
                                    {{ $driver->name }} - {{ $driver->phone }}
                                    <small>(License: {{ $driver->license_number }})</small>
                                </option>
                                @endforeach
                            </select>
                            @error('driver_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Customer Selection -->
                        <div class="col-md-6 mb-3">
                            <label for="customer_id" class="form-label">Customer/Project <span class="text-danger">*</span></label>
                            <select class="form-select @error('customer_id') is-invalid @enderror" 
                                    id="customer_id" name="customer_id" required>
                                <option value="">Select Customer</option>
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

                        <!-- Start Location -->
                        <div class="col-md-6 mb-3">
                            <label for="start_location" class="form-label">Start Location <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('start_location') is-invalid @enderror" 
                                   id="start_location" name="start_location" 
                                   value="{{ old('start_location') }}" 
                                   placeholder="e.g., Company Office, Dhaka" required>
                            @error('start_location')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- End Location -->
                        <div class="col-md-6 mb-3">
                            <label for="end_location" class="form-label">Destination <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('end_location') is-invalid @enderror" 
                                   id="end_location" name="end_location" 
                                   value="{{ old('end_location') }}" 
                                   placeholder="e.g., Client Office, Chittagong" required>
                            @error('end_location')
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
                                   placeholder="e.g., Official Meeting, Delivery, Client Visit">
                            @error('purpose')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Rate Card Selection -->
                        <div class="col-md-12 mb-3">
                            <label for="rate_card_id" class="form-label">Rate Card</label>
                            <select class="form-select @error('rate_card_id') is-invalid @enderror" 
                                    id="rate_card_id" name="rate_card_id">
                                <option value="">Auto-select based on customer</option>
                                <!-- Rate cards will be loaded via JavaScript based on customer selection -->
                            </select>
                            @error('rate_card_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Leave blank to use default rate for selected customer</small>
                        </div>

                        <!-- Remarks -->
                        <div class="col-12 mb-4">
                            <label for="remarks" class="form-label">Remarks</label>
                            <textarea class="form-control @error('remarks') is-invalid @enderror" 
                                      id="remarks" name="remarks" rows="3" 
                                      placeholder="Any additional notes or special instructions">{{ old('remarks') }}</textarea>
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
                            <li>Start time will be used for OT calculation (>8 hours = 1.5x rate)</li>
                            <li>Weekend trips may have different billing rates</li>
                            <li>You can complete the trip later from the trip management page</li>
                            <li>All fields marked with <span class="text-danger">*</span> are required</li>
                        </ul>
                    </div>

                    <!-- Submit Button -->
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('vehicle.trips.index') }}" class="btn btn-outline-secondary">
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const vehicleSelect = document.getElementById('vehicle_id');
    const startKmInput = document.getElementById('start_km');
    const vehicleInfo = document.getElementById('vehicleInfo');
    const currentKmSpan = document.getElementById('currentKm');
    const customerSelect = document.getElementById('customer_id');
    const rateCardSelect = document.getElementById('rate_card_id');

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

    // Handle customer selection - load rate cards
    customerSelect.addEventListener('change', function() {
        const customerId = this.value;
        
        // Clear existing rate cards
        rateCardSelect.innerHTML = '<option value="">Loading...</option>';
        
        if (customerId) {
            fetch(`/vehicle/api/customers/${customerId}/rate-cards`)
                .then(response => response.json())
                .then(data => {
                    rateCardSelect.innerHTML = '<option value="">Auto-select (Recommended)</option>';
                    
                    data.forEach(rateCard => {
                        const option = document.createElement('option');
                        option.value = rateCard.id;
                        option.textContent = `${rateCard.name} (৳${rateCard.per_km_rate}/km, ৳${rateCard.per_hour_rate}/hr)`;
                        option.setAttribute('data-type', rateCard.type);
                        rateCardSelect.appendChild(option);
                    });
                })
                .catch(error => {
                    console.error('Error loading rate cards:', error);
                    rateCardSelect.innerHTML = '<option value="">Auto-select (Recommended)</option>';
                });
        } else {
            rateCardSelect.innerHTML = '<option value="">Auto-select based on customer</option>';
        }
    });

    // Validate start KM
    startKmInput.addEventListener('input', function() {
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

    // Initialize customer rate cards if customer is already selected
    if (customerSelect.value) {
        customerSelect.dispatchEvent(new Event('change'));
    }

    // Form validation
    document.getElementById('tripForm').addEventListener('submit', function(e) {
        const vehicleId = vehicleSelect.value;
        const driverId = document.getElementById('driver_id').value;
        const customerId = customerSelect.value;
        const startKm = startKmInput.value;
        const startLocation = document.getElementById('start_location').value;
        const endLocation = document.getElementById('end_location').value;
        
        if (!vehicleId) {
            e.preventDefault();
            alert('Please select a vehicle');
            vehicleSelect.focus();
            return;
        }
        
        if (!driverId) {
            e.preventDefault();
            alert('Please select a driver');
            document.getElementById('driver_id').focus();
            return;
        }
        
        if (!customerId) {
            e.preventDefault();
            alert('Please select a customer');
            customerSelect.focus();
            return;
        }
        
        if (!startKm) {
            e.preventDefault();
            alert('Please enter start KM reading');
            startKmInput.focus();
            return;
        }
        
        if (!startLocation.trim()) {
            e.preventDefault();
            alert('Please enter start location');
            document.getElementById('start_location').focus();
            return;
        }
        
        if (!endLocation.trim()) {
            e.preventDefault();
            alert('Please enter destination');
            document.getElementById('end_location').focus();
            return;
        }

        // Show loading state
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="ti ti-loader-2 spin me-1"></i>Creating Trip...';
        submitBtn.disabled = true;
        
        // Re-enable if form submission fails
        setTimeout(() => {
            if (!submitBtn.disabled) return;
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }, 5000);
    });
});

// Add some CSS for loading animation
const style = document.createElement('style');
style.textContent = `
    .spin {
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
`;
document.head.appendChild(style);
</script>
@endpush