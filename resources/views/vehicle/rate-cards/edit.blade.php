@extends('layouts.vertical', ['title' => 'Edit Rate Card'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Vehicle Management', 'title' => 'Edit Rate Card'])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h4 class="card-title">Edit Rate Card: {{ $rateCard->name }}</h4>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('vehicle.rate-cards.show', $rateCard) }}" class="btn btn-secondary">
                                <i class="ti ti-eye"></i> View Details
                            </a>
                            <a href="{{ route('vehicle.rate-cards.index') }}" class="btn btn-outline-secondary">
                                <i class="ti ti-arrow-left"></i> Back to List
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <form action="{{ route('vehicle.rate-cards.update', $rateCard) }}" method="POST" id="rateCardForm">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <!-- Basic Information -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title">Basic Information</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Rate Card Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                                   id="name" name="name" value="{{ old('name', $rateCard->name) }}" required>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="type" class="form-label">Rate Type <span class="text-danger">*</span></label>
                                            <select class="form-select @error('type') is-invalid @enderror" 
                                                    id="type" name="type" required onchange="toggleRateFields()">
                                                <option value="">Select Rate Type</option>
                                                <option value="per_km" {{ old('type', $rateCard->type) == 'per_km' ? 'selected' : '' }}>Per KM</option>
                                                <option value="hourly" {{ old('type', $rateCard->type) == 'hourly' ? 'selected' : '' }}>Hourly</option>
                                                <option value="fixed" {{ old('type', $rateCard->type) == 'fixed' ? 'selected' : '' }}>Fixed Rate</option>
                                            </select>
                                            @error('type')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="description" class="form-label">Description</label>
                                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                                      id="description" name="description" rows="3" 
                                                      placeholder="Optional description...">{{ old('description', $rateCard->description) }}</textarea>
                                            @error('description')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input" id="is_active" name="is_active" 
                                                       value="1" {{ old('is_active', $rateCard->is_active) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_active">
                                                    Active Rate Card
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Rate Configuration -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title">Rate Configuration</h5>
                                    </div>
                                    <div class="card-body">
                                        <!-- Per KM Fields -->
                                        <div id="per_km_fields" style="display: none;">
                                            <div class="mb-3">
                                                <label for="rate_per_km" class="form-label">Rate per KM (৳) <span class="text-danger">*</span></label>
                                                <input type="number" class="form-control @error('rate_per_km') is-invalid @enderror" 
                                                       id="rate_per_km" name="rate_per_km" step="0.01" min="0" 
                                                       value="{{ old('rate_per_km', $rateCard->rate_per_km) }}">
                                                @error('rate_per_km')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="mb-3">
                                                <label for="minimum_fare" class="form-label">Minimum Fare (৳)</label>
                                                <input type="number" class="form-control @error('minimum_fare') is-invalid @enderror" 
                                                       id="minimum_fare" name="minimum_fare" step="0.01" min="0" 
                                                       value="{{ old('minimum_fare', $rateCard->minimum_fare) }}">
                                                @error('minimum_fare')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="mb-3">
                                                <label for="waiting_rate" class="form-label">Waiting Rate per Hour (৳)</label>
                                                <input type="number" class="form-control @error('waiting_rate') is-invalid @enderror" 
                                                       id="waiting_rate" name="waiting_rate" step="0.01" min="0" 
                                                       value="{{ old('waiting_rate', $rateCard->waiting_rate) }}">
                                                @error('waiting_rate')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Hourly Fields -->
                                        <div id="hourly_fields" style="display: none;">
                                            <div class="mb-3">
                                                <label for="rate_per_hour" class="form-label">Rate per Hour (৳) <span class="text-danger">*</span></label>
                                                <input type="number" class="form-control @error('rate_per_hour') is-invalid @enderror" 
                                                       id="rate_per_hour" name="rate_per_hour" step="0.01" min="0" 
                                                       value="{{ old('rate_per_hour', $rateCard->rate_per_hour) }}">
                                                @error('rate_per_hour')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="mb-3">
                                                <label for="minimum_hours" class="form-label">Minimum Hours</label>
                                                <input type="number" class="form-control @error('minimum_hours') is-invalid @enderror" 
                                                       id="minimum_hours" name="minimum_hours" step="0.5" min="0" 
                                                       value="{{ old('minimum_hours', $rateCard->minimum_hours) }}">
                                                @error('minimum_hours')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="mb-3">
                                                <label for="extra_km_rate" class="form-label">Extra KM Rate (৳)</label>
                                                <input type="number" class="form-control @error('extra_km_rate') is-invalid @enderror" 
                                                       id="extra_km_rate" name="extra_km_rate" step="0.01" min="0" 
                                                       value="{{ old('extra_km_rate', $rateCard->extra_km_rate) }}">
                                                <small class="form-text text-muted">Rate per extra kilometer beyond base package</small>
                                                @error('extra_km_rate')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Fixed Rate Fields -->
                                        <div id="fixed_fields" style="display: none;">
                                            <div class="mb-3">
                                                <label for="fixed_rate" class="form-label">Fixed Rate (৳) <span class="text-danger">*</span></label>
                                                <input type="number" class="form-control @error('fixed_rate') is-invalid @enderror" 
                                                       id="fixed_rate" name="fixed_rate" step="0.01" min="0" 
                                                       value="{{ old('fixed_rate', $rateCard->fixed_rate) }}">
                                                @error('fixed_rate')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Preview Section -->
                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title">Rate Preview</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label class="form-label">Test Distance (KM):</label>
                                                <input type="number" class="form-control" id="test_distance" value="10" onchange="calculatePreview()">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Test Duration (Hours):</label>
                                                <input type="number" class="form-control" id="test_duration" value="2" step="0.5" onchange="calculatePreview()">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Calculated Fare:</label>
                                                <div id="preview_fare" class="h4 text-primary">৳0.00</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="text-end">
                                    <button type="button" class="btn btn-secondary" onclick="window.history.back()">
                                        <i class="ti ti-x"></i> Cancel
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="ti ti-device-floppy"></i> Update Rate Card
                                    </button>
                                </div>
                            </div>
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
    toggleRateFields();
    calculatePreview();
});

function toggleRateFields() {
    const type = document.getElementById('type').value;
    const perKmFields = document.getElementById('per_km_fields');
    const hourlyFields = document.getElementById('hourly_fields');
    const fixedFields = document.getElementById('fixed_fields');

    // Hide all fields first
    perKmFields.style.display = 'none';
    hourlyFields.style.display = 'none';
    fixedFields.style.display = 'none';

    // Show relevant fields based on type
    if (type === 'per_km') {
        perKmFields.style.display = 'block';
    } else if (type === 'hourly') {
        hourlyFields.style.display = 'block';
    } else if (type === 'fixed') {
        fixedFields.style.display = 'block';
    }

    calculatePreview();
}

function calculatePreview() {
    const type = document.getElementById('type').value;
    const distance = parseFloat(document.getElementById('test_distance').value) || 0;
    const duration = parseFloat(document.getElementById('test_duration').value) || 0;
    let fare = 0;

    if (type === 'per_km') {
        const ratePerKm = parseFloat(document.getElementById('rate_per_km').value) || 0;
        const minimumFare = parseFloat(document.getElementById('minimum_fare').value) || 0;
        const waitingRate = parseFloat(document.getElementById('waiting_rate').value) || 0;
        
        fare = distance * ratePerKm;
        if (duration > 0) {
            fare += duration * waitingRate;
        }
        if (fare < minimumFare) {
            fare = minimumFare;
        }
    } else if (type === 'hourly') {
        const ratePerHour = parseFloat(document.getElementById('rate_per_hour').value) || 0;
        const minimumHours = parseFloat(document.getElementById('minimum_hours').value) || 0;
        const extraKmRate = parseFloat(document.getElementById('extra_km_rate').value) || 0;
        
        const hours = Math.max(duration, minimumHours);
        fare = hours * ratePerHour;
        
        // Add extra KM charges if applicable
        if (distance > 0 && extraKmRate > 0) {
            fare += distance * extraKmRate;
        }
    } else if (type === 'fixed') {
        fare = parseFloat(document.getElementById('fixed_rate').value) || 0;
    }

    document.getElementById('preview_fare').textContent = '৳' + fare.toFixed(2);
}

// Add event listeners to rate inputs
document.querySelectorAll('#rateCardForm input[type="number"]').forEach(input => {
    input.addEventListener('input', calculatePreview);
});

// Form validation
document.getElementById('rateCardForm').addEventListener('submit', function(e) {
    const type = document.getElementById('type').value;
    let isValid = true;
    let errorMessage = '';

    if (!type) {
        isValid = false;
        errorMessage = 'Please select a rate type.';
    } else if (type === 'per_km') {
        const ratePerKm = parseFloat(document.getElementById('rate_per_km').value) || 0;
        if (ratePerKm <= 0) {
            isValid = false;
            errorMessage = 'Rate per KM must be greater than 0.';
        }
    } else if (type === 'hourly') {
        const ratePerHour = parseFloat(document.getElementById('rate_per_hour').value) || 0;
        if (ratePerHour <= 0) {
            isValid = false;
            errorMessage = 'Rate per hour must be greater than 0.';
        }
    } else if (type === 'fixed') {
        const fixedRate = parseFloat(document.getElementById('fixed_rate').value) || 0;
        if (fixedRate <= 0) {
            isValid = false;
            errorMessage = 'Fixed rate must be greater than 0.';
        }
    }

    if (!isValid) {
        e.preventDefault();
        alert(errorMessage);
    }
});
</script>
@endpush