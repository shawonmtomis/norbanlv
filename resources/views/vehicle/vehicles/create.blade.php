@extends('layouts.vertical', ['title' => 'Add New Vehicle'])

@section('css')
@endsection

@section('content')
@include('layouts.partials.page-title', ['subtitle' => 'Vehicle Management', 'title' => 'Add New Vehicle'])
<div class="row justify-content-center">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center w-100">
                    <h4 class="card-title mb-0">
                        <i class="ti ti-car-garage me-2"></i>Add New Vehicle
                    </h4>
                    <a href="{{ route('vehicles.index') }}" class="btn btn-secondary btn-sm">
                        <i class="ti ti-arrow-left me-1"></i>Back to Vehicles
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

                <form action="{{ route('vehicles.store') }}" method="POST" enctype="multipart/form-data" id="vehicleForm">
                    @csrf
                    
                    <div class="row">
                        <!-- Vehicle Number -->
                        <div class="col-md-6 mb-3">
                            <label for="vehicle_number" class="form-label">Vehicle Number <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('vehicle_number') is-invalid @enderror" 
                                   id="vehicle_number" name="vehicle_number" 
                                   value="{{ old('vehicle_number') }}" 
                                   placeholder="e.g., DHK-1234, CHA-5678" required>
                            @error('vehicle_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Enter the vehicle registration number</small>
                        </div>

                        <!-- Vehicle Type -->
                        <div class="col-md-6 mb-3">
                            <label for="type" class="form-label">Vehicle Type <span class="text-danger">*</span></label>
                            <select class="form-select @error('type') is-invalid @enderror" 
                                    id="type" name="type" required>
                                <option value="">Select Vehicle Type</option>
                                <option value="car" {{ old('type') == 'car' ? 'selected' : '' }}>Car</option>
                                <option value="van" {{ old('type') == 'van' ? 'selected' : '' }}>Van</option>
                                <option value="truck" {{ old('type') == 'truck' ? 'selected' : '' }}>Truck</option>
                                <option value="motorcycle" {{ old('type') == 'motorcycle' ? 'selected' : '' }}>Motorcycle</option>
                                <option value="bus" {{ old('type') == 'bus' ? 'selected' : '' }}>Bus</option>
                                <option value="pickup" {{ old('type') == 'pickup' ? 'selected' : '' }}>Pickup</option>
                                <option value="suv" {{ old('type') == 'suv' ? 'selected' : '' }}>SUV</option>
                                <option value="microbus" {{ old('type') == 'microbus' ? 'selected' : '' }}>Microbus</option>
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
                                   value="{{ old('make') }}" 
                                   placeholder="e.g., Toyota, Honda, Mahindra" required>
                            @error('make')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Model -->
                        <div class="col-md-6 mb-3">
                            <label for="model" class="form-label">Model <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('model') is-invalid @enderror" 
                                   id="model" name="model" 
                                   value="{{ old('model') }}" 
                                   placeholder="e.g., Corolla, Civic, Pickup" required>
                            @error('model')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Year -->
                        <div class="col-md-6 mb-3">
                            <label for="year" class="form-label">Year <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('year') is-invalid @enderror" 
                                   id="year" name="year" 
                                   value="{{ old('year', date('Y')) }}" 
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
                                   value="{{ old('color') }}" 
                                   placeholder="e.g., White, Black, Silver">
                            @error('color')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Engine Number -->
                        <div class="col-md-6 mb-3">
                            <label for="engine_number" class="form-label">Engine Number</label>
                            <input type="text" class="form-control @error('engine_number') is-invalid @enderror" 
                                   id="engine_number" name="engine_number" 
                                   value="{{ old('engine_number') }}" 
                                   placeholder="Engine identification number">
                            @error('engine_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Chassis Number -->
                        <div class="col-md-6 mb-3">
                            <label for="chassis_number" class="form-label">Chassis Number</label>
                            <input type="text" class="form-control @error('chassis_number') is-invalid @enderror" 
                                   id="chassis_number" name="chassis_number" 
                                   value="{{ old('chassis_number') }}" 
                                   placeholder="Chassis identification number">
                            @error('chassis_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Fuel Type -->
                        <div class="col-md-6 mb-3">
                            <label for="fuel_type" class="form-label">Fuel Type <span class="text-danger">*</span></label>
                            <select class="form-select @error('fuel_type') is-invalid @enderror" 
                                    id="fuel_type" name="fuel_type" required>
                                <option value="">Select Fuel Type</option>
                                <option value="petrol" {{ old('fuel_type') == 'petrol' ? 'selected' : '' }}>Petrol</option>
                                <option value="diesel" {{ old('fuel_type') == 'diesel' ? 'selected' : '' }}>Diesel</option>
                                <option value="cng" {{ old('fuel_type') == 'cng' ? 'selected' : '' }}>CNG</option>
                                <option value="electric" {{ old('fuel_type') == 'electric' ? 'selected' : '' }}>Electric</option>
                                <option value="hybrid" {{ old('fuel_type') == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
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
                                   value="{{ old('seating_capacity') }}" 
                                   min="1" max="50">
                            @error('seating_capacity')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Current Meter Reading -->
                        <div class="col-md-6 mb-3">
                            <label for="current_meter_reading" class="form-label">Current Meter Reading (KM) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('current_meter_reading') is-invalid @enderror" 
                                   id="current_meter_reading" name="current_meter_reading" 
                                   value="{{ old('current_meter_reading', 0) }}" 
                                   step="0.1" min="0" required>
                            @error('current_meter_reading')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Enter current odometer reading</small>
                        </div>

                        <!-- Purchase Date -->
                        <div class="col-md-6 mb-3">
                            <label for="purchase_date" class="form-label">Purchase Date</label>
                            <input type="date" class="form-control @error('purchase_date') is-invalid @enderror" 
                                   id="purchase_date" name="purchase_date" 
                                   value="{{ old('purchase_date') }}" 
                                   max="{{ date('Y-m-d') }}">
                            @error('purchase_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Purchase Price -->
                        <div class="col-md-6 mb-3">
                            <label for="purchase_price" class="form-label">Purchase Price (৳)</label>
                            <input type="number" class="form-control @error('purchase_price') is-invalid @enderror" 
                                   id="purchase_price" name="purchase_price" 
                                   value="{{ old('purchase_price') }}" 
                                   step="0.01" min="0">
                            @error('purchase_price')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Insurance Expiry -->
                        <div class="col-md-6 mb-3">
                            <label for="insurance_expiry" class="form-label">Insurance Expiry</label>
                            <input type="date" class="form-control @error('insurance_expiry') is-invalid @enderror" 
                                   id="insurance_expiry" name="insurance_expiry" 
                                   value="{{ old('insurance_expiry') }}">
                            @error('insurance_expiry')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Registration Expiry -->
                        <div class="col-md-6 mb-3">
                            <label for="registration_expiry" class="form-label">Registration Expiry</label>
                            <input type="date" class="form-control @error('registration_expiry') is-invalid @enderror" 
                                   id="registration_expiry" name="registration_expiry" 
                                   value="{{ old('registration_expiry') }}">
                            @error('registration_expiry')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" 
                                    id="status" name="status" required>
                                <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                                <option value="out_of_service" {{ old('status') == 'out_of_service' ? 'selected' : '' }}>Out of Service</option>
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
                                <option value="">Select Ownership</option>
                                <option value="owned" {{ old('ownership_type', 'owned') == 'owned' ? 'selected' : '' }}>Company Owned</option>
                                <option value="leased" {{ old('ownership_type') == 'leased' ? 'selected' : '' }}>Leased</option>
                                <option value="rented" {{ old('ownership_type') == 'rented' ? 'selected' : '' }}>Rented</option>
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
                                      placeholder="Any additional notes about the vehicle">{{ old('notes') }}</textarea>
                            @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Vehicle Information Panel -->
                    <div class="alert alert-info">
                        <h6><i class="ti ti-info-circle me-2"></i>Vehicle Registration Information:</h6>
                        <ul class="mb-0">
                            <li>Ensure all vehicle details match official documents</li>
                            <li>Vehicle number should be unique in the system</li>
                            <li>Current meter reading will be used for trip calculations</li>
                            <li>Keep insurance and registration dates updated</li>
                        </ul>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary">
                            <i class="ti ti-x me-1"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="ti ti-check me-1"></i>Add Vehicle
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
    const typeSelect = document.getElementById('type');
    const fuelTypeSelect = document.getElementById('fuel_type');
    
    // Auto-uppercase vehicle number
    vehicleNumberInput.addEventListener('input', function() {
        this.value = this.value.toUpperCase();
    });
    
    // Suggest seating capacity based on vehicle type
    typeSelect.addEventListener('change', function() {
        const seatingInput = document.getElementById('seating_capacity');
        const type = this.value;
        
        const suggestions = {
            'motorcycle': 2,
            'car': 5,
            'pickup': 3,
            'suv': 7,
            'van': 8,
            'microbus': 15,
            'bus': 30,
            'truck': 3
        };
        
        if (suggestions[type] && !seatingInput.value) {
            seatingInput.value = suggestions[type];
        }
    });
    
    // Form validation
    document.getElementById('vehicleForm').addEventListener('submit', function(e) {
        const vehicleNumber = vehicleNumberInput.value.trim();
        const type = typeSelect.value;
        const make = document.getElementById('make').value.trim();
        const model = document.getElementById('model').value.trim();
        const fuelType = fuelTypeSelect.value;
        
        if (!vehicleNumber) {
            e.preventDefault();
            alert('Vehicle number is required');
            vehicleNumberInput.focus();
            return;
        }
        
        if (!type) {
            e.preventDefault();
            alert('Please select vehicle type');
            typeSelect.focus();
            return;
        }
        
        if (!make) {
            e.preventDefault();
            alert('Vehicle make is required');
            document.getElementById('make').focus();
            return;
        }
        
        if (!model) {
            e.preventDefault();
            alert('Vehicle model is required');
            document.getElementById('model').focus();
            return;
        }
        
        if (!fuelType) {
            e.preventDefault();
            alert('Please select fuel type');
            fuelTypeSelect.focus();
            return;
        }
        
        // Show loading state
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="ti ti-loader-2 spin me-1"></i>Adding Vehicle...';
        submitBtn.disabled = true;
    });
    
    // Add date validations
    const insuranceExpiry = document.getElementById('insurance_expiry');
    const registrationExpiry = document.getElementById('registration_expiry');
    
    function validateFutureDate(input) {
        input.addEventListener('change', function() {
            const selectedDate = new Date(this.value);
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            
            if (selectedDate < today) {
                alert('Expiry date should be in the future');
                this.value = '';
            }
        });
    }
    
    validateFutureDate(insuranceExpiry);
    validateFutureDate(registrationExpiry);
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