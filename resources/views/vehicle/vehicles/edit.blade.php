@extends('layouts.vertical', ['title' => 'Edit Vehicle'])

@section('title', 'Edit Vehicle')

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="ti ti-edit me-2"></i>Edit Vehicle - {{ $vehicle->vehicle_number }}
                    </h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('vehicles.show', $vehicle) }}" class="btn btn-outline-info btn-sm">
                            <i class="ti ti-eye me-1"></i>View Details
                        </a>
                        <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="ti ti-arrow-left me-1"></i>Back to Vehicles
                        </a>
                    </div>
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

                <form action="{{ route('vehicles.update', $vehicle) }}" method="POST" id="vehicleEditForm">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <!-- Vehicle Number -->
                        <div class="col-md-6 mb-3">
                            <label for="vehicle_number" class="form-label">Vehicle Number <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('vehicle_number') is-invalid @enderror" 
                                   id="vehicle_number" name="vehicle_number" 
                                   value="{{ old('vehicle_number', $vehicle->vehicle_number) }}" required>
                            @error('vehicle_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Vehicle Type -->
                        <div class="col-md-6 mb-3">
                            <label for="type" class="form-label">Vehicle Type <span class="text-danger">*</span></label>
                            <select class="form-select @error('type') is-invalid @enderror" 
                                    id="type" name="type" required>
                                <option value="">Select Vehicle Type</option>
                                <option value="car" {{ old('type', $vehicle->type) == 'car' ? 'selected' : '' }}>Car</option>
                                <option value="van" {{ old('type', $vehicle->type) == 'van' ? 'selected' : '' }}>Van</option>
                                <option value="truck" {{ old('type', $vehicle->type) == 'truck' ? 'selected' : '' }}>Truck</option>
                                <option value="motorcycle" {{ old('type', $vehicle->type) == 'motorcycle' ? 'selected' : '' }}>Motorcycle</option>
                                <option value="bus" {{ old('type', $vehicle->type) == 'bus' ? 'selected' : '' }}>Bus</option>
                                <option value="pickup" {{ old('type', $vehicle->type) == 'pickup' ? 'selected' : '' }}>Pickup</option>
                                <option value="suv" {{ old('type', $vehicle->type) == 'suv' ? 'selected' : '' }}>SUV</option>
                                <option value="microbus" {{ old('type', $vehicle->type) == 'microbus' ? 'selected' : '' }}>Microbus</option>
                            </select>
                            @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Make -->
                        <div class="col-md-6 mb-3">
                            <label for="make" class="form-label">Make <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('make') is-invalid @enderror" 
                                   id="make" name="make" 
                                   value="{{ old('make', $vehicle->make) }}" required>
                            @error('make')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Model -->
                        <div class="col-md-6 mb-3">
                            <label for="model" class="form-label">Model <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('model') is-invalid @enderror" 
                                   id="model" name="model" 
                                   value="{{ old('model', $vehicle->model) }}" required>
                            @error('model')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Year -->
                        <div class="col-md-6 mb-3">
                            <label for="year" class="form-label">Year <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('year') is-invalid @enderror" 
                                   id="year" name="year" 
                                   value="{{ old('year', $vehicle->year) }}" 
                                   min="1990" max="{{ date('Y') + 1 }}" required>
                            @error('year')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Color -->
                        <div class="col-md-6 mb-3">
                            <label for="color" class="form-label">Color</label>
                            <input type="text" class="form-control @error('color') is-invalid @enderror" 
                                   id="color" name="color" 
                                   value="{{ old('color', $vehicle->color) }}">
                            @error('color')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Current Meter Reading -->
                        <div class="col-md-6 mb-3">
                            <label for="current_meter_reading" class="form-label">Current Meter Reading (KM) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('current_meter_reading') is-invalid @enderror" 
                                   id="current_meter_reading" name="current_meter_reading" 
                                   value="{{ old('current_meter_reading', $vehicle->current_meter_reading) }}" 
                                   step="0.1" min="0" required>
                            @error('current_meter_reading')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Fuel Type -->
                        <div class="col-md-6 mb-3">
                            <label for="fuel_type" class="form-label">Fuel Type <span class="text-danger">*</span></label>
                            <select class="form-select @error('fuel_type') is-invalid @enderror" 
                                    id="fuel_type" name="fuel_type" required>
                                <option value="">Select Fuel Type</option>
                                <option value="petrol" {{ old('fuel_type', $vehicle->fuel_type) == 'petrol' ? 'selected' : '' }}>Petrol</option>
                                <option value="diesel" {{ old('fuel_type', $vehicle->fuel_type) == 'diesel' ? 'selected' : '' }}>Diesel</option>
                                <option value="cng" {{ old('fuel_type', $vehicle->fuel_type) == 'cng' ? 'selected' : '' }}>CNG</option>
                                <option value="electric" {{ old('fuel_type', $vehicle->fuel_type) == 'electric' ? 'selected' : '' }}>Electric</option>
                                <option value="hybrid" {{ old('fuel_type', $vehicle->fuel_type) == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                            </select>
                            @error('fuel_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Seating Capacity -->
                        <div class="col-md-6 mb-3">
                            <label for="seating_capacity" class="form-label">Seating Capacity</label>
                            <input type="number" class="form-control @error('seating_capacity') is-invalid @enderror" 
                                   id="seating_capacity" name="seating_capacity" 
                                   value="{{ old('seating_capacity', $vehicle->seating_capacity) }}" 
                                   min="1" max="50">
                            @error('seating_capacity')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Insurance Expiry -->
                        <div class="col-md-6 mb-3">
                            <label for="insurance_expiry" class="form-label">Insurance Expiry</label>
                            <input type="date" class="form-control @error('insurance_expiry') is-invalid @enderror" 
                                   id="insurance_expiry" name="insurance_expiry" 
                                   value="{{ old('insurance_expiry', $vehicle->insurance_expiry?->format('Y-m-d')) }}">
                            @error('insurance_expiry')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Registration Expiry -->
                        <div class="col-md-6 mb-3">
                            <label for="registration_expiry" class="form-label">Registration Expiry</label>
                            <input type="date" class="form-control @error('registration_expiry') is-invalid @enderror" 
                                   id="registration_expiry" name="registration_expiry" 
                                   value="{{ old('registration_expiry', $vehicle->registration_expiry?->format('Y-m-d')) }}">
                            @error('registration_expiry')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" 
                                    id="status" name="status" required>
                                <option value="active" {{ old('status', $vehicle->status) == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $vehicle->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="maintenance" {{ old('status', $vehicle->status) == 'maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                                <option value="out_of_service" {{ old('status', $vehicle->status) == 'out_of_service' ? 'selected' : '' }}>Out of Service</option>
                            </select>
                            @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Ownership Type -->
                        <div class="col-md-6 mb-3">
                            <label for="ownership_type" class="form-label">Ownership Type <span class="text-danger">*</span></label>
                            <select class="form-select @error('ownership_type') is-invalid @enderror" 
                                    id="ownership_type" name="ownership_type" required>
                                <option value="owned" {{ old('ownership_type', $vehicle->ownership_type) == 'owned' ? 'selected' : '' }}>Company Owned</option>
                                <option value="leased" {{ old('ownership_type', $vehicle->ownership_type) == 'leased' ? 'selected' : '' }}>Leased</option>
                                <option value="rented" {{ old('ownership_type', $vehicle->ownership_type) == 'rented' ? 'selected' : '' }}>Rented</option>
                            </select>
                            @error('ownership_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Notes -->
                        <div class="col-12 mb-4">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" name="notes" rows="3" 
                                      placeholder="Any additional notes about the vehicle">{{ old('notes', $vehicle->notes) }}</textarea>
                            @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Vehicle Update Information -->
                    <div class="alert alert-warning">
                        <h6><i class="ti ti-info-circle me-2"></i>Update Information:</h6>
                        <ul class="mb-0">
                            <li>Vehicle number must be unique</li>
                            <li>Current meter reading should not be less than previous readings</li>
                            <li>Status changes may affect trip assignments</li>
                            <li>Keep insurance and registration dates updated</li>
                        </ul>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('vehicles.show', $vehicle) }}" class="btn btn-outline-secondary">
                            <i class="ti ti-x me-1"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="ti ti-check me-1"></i>Update Vehicle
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
    const vehicleNumberInput = document.getElementById('vehicle_number');
    const originalKmReading = {{ $vehicle->current_meter_reading }};
    const currentKmInput = document.getElementById('current_meter_reading');
    
    // Auto-uppercase vehicle number
    vehicleNumberInput.addEventListener('input', function() {
        this.value = this.value.toUpperCase();
    });
    
    // Validate meter reading
    currentKmInput.addEventListener('input', function() {
        const newReading = parseFloat(this.value);
        
        if (newReading < originalKmReading) {
            this.setCustomValidity('Current KM reading cannot be less than the previous reading (' + originalKmReading + ')');
        } else {
            this.setCustomValidity('');
        }
    });
    
    // Form validation
    document.getElementById('vehicleEditForm').addEventListener('submit', function(e) {
        const currentKm = parseFloat(currentKmInput.value);
        
        if (currentKm < originalKmReading) {
            e.preventDefault();
            alert('Current KM reading cannot be less than the previous reading');
            currentKmInput.focus();
            return;
        }
        
        // Show loading state
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="ti ti-loader-2 spin me-1"></i>Updating...';
        submitBtn.disabled = true;
    });
});

// Add loading animation CSS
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