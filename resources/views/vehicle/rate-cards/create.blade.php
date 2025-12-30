@extends('layouts.vertical' , ['title' => 'Create Rate Card'])

@section('title', 'Create Rate Card')

@section('content')
<div class="container-fluid px-3">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('vehicle.dashboard') }}">Vehicle Management</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('vehicle.rate-cards.index') }}">Rate Cards</a></li>
                        <li class="breadcrumb-item active">Create</li>
                    </ol>
                </div>
                <h4 class="page-title">Create Rate Card</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">New Rate Card</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('vehicle.rate-cards.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <!-- Rate Card Name -->
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Rate Card Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name') }}" 
                                       placeholder="e.g., Standard City Rate" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Vehicle Type -->
                            <div class="col-md-6 mb-3">
                                <label for="vehicle_type" class="form-label">Vehicle Type <span class="text-danger">*</span></label>
                                <select class="form-control @error('vehicle_type') is-invalid @enderror" 
                                        id="vehicle_type" name="vehicle_type" required>
                                    <option value="">Select Vehicle Type</option>
                                    <option value="car" {{ old('vehicle_type') == 'car' ? 'selected' : '' }}>Car</option>
                                    <option value="van" {{ old('vehicle_type') == 'van' ? 'selected' : '' }}>Van</option>
                                    <option value="truck" {{ old('vehicle_type') == 'truck' ? 'selected' : '' }}>Truck</option>
                                    <option value="bus" {{ old('vehicle_type') == 'bus' ? 'selected' : '' }}>Bus</option>
                                    <option value="motorcycle" {{ old('vehicle_type') == 'motorcycle' ? 'selected' : '' }}>Motorcycle</option>
                                </select>
                                @error('vehicle_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Customer Type -->
                            <div class="col-md-6 mb-3">
                                <label for="customer_type" class="form-label">Customer Type</label>
                                <select class="form-control @error('customer_type') is-invalid @enderror" 
                                        id="customer_type" name="customer_type">
                                    <option value="">All Customers</option>
                                    <option value="individual" {{ old('customer_type') == 'individual' ? 'selected' : '' }}>Individual</option>
                                    <option value="corporate" {{ old('customer_type') == 'corporate' ? 'selected' : '' }}>Corporate</option>
                                    <option value="government" {{ old('customer_type') == 'government' ? 'selected' : '' }}>Government</option>
                                </select>
                                @error('customer_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Rate Type -->
                            <div class="col-md-6 mb-3">
                                <label for="rate_type" class="form-label">Rate Type <span class="text-danger">*</span></label>
                                <select class="form-control @error('rate_type') is-invalid @enderror" 
                                        id="rate_type" name="rate_type" required onchange="toggleRateFields()">
                                    <option value="">Select Rate Type</option>
                                    <option value="per_km" {{ old('rate_type') == 'per_km' ? 'selected' : '' }}>Per KM</option>
                                    <option value="per_hour" {{ old('rate_type') == 'per_hour' ? 'selected' : '' }}>Per Hour</option>
                                    <option value="flat_rate" {{ old('rate_type') == 'flat_rate' ? 'selected' : '' }}>Flat Rate</option>
                                    <option value="package" {{ old('rate_type') == 'package' ? 'selected' : '' }}>Package</option>
                                </select>
                                @error('rate_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Base Rate -->
                            <div class="col-md-6 mb-3">
                                <label for="base_rate" class="form-label">Base Rate (BDT) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('base_rate') is-invalid @enderror" 
                                       id="base_rate" name="base_rate" value="{{ old('base_rate') }}" 
                                       min="0" step="0.01" required onchange="calculateExample()">
                                @error('base_rate')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Minimum Charge -->
                            <div class="col-md-6 mb-3">
                                <label for="minimum_charge" class="form-label">Minimum Charge (BDT)</label>
                                <input type="number" class="form-control @error('minimum_charge') is-invalid @enderror" 
                                       id="minimum_charge" name="minimum_charge" value="{{ old('minimum_charge') }}" 
                                       min="0" step="0.01" onchange="calculateExample()">
                                @error('minimum_charge')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Per KM Rate (shown when rate_type is per_km) -->
                            <div class="col-md-6 mb-3" id="per_km_field" style="display: none;">
                                <label for="per_km_rate" class="form-label">Per KM Rate (BDT)</label>
                                <input type="number" class="form-control @error('per_km_rate') is-invalid @enderror" 
                                       id="per_km_rate" name="per_km_rate" value="{{ old('per_km_rate') }}" 
                                       min="0" step="0.01" onchange="calculateExample()">
                                @error('per_km_rate')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Per Hour Rate -->
                            <div class="col-md-6 mb-3" id="per_hour_field" style="display: none;">
                                <label for="per_hour_rate" class="form-label">Per Hour Rate (BDT)</label>
                                <input type="number" class="form-control @error('per_hour_rate') is-invalid @enderror" 
                                       id="per_hour_rate" name="per_hour_rate" value="{{ old('per_hour_rate') }}" 
                                       min="0" step="0.01" onchange="calculateExample()">
                                @error('per_hour_rate')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- OT Rate -->
                            <div class="col-md-6 mb-3">
                                <label for="ot_rate" class="form-label">Overtime Rate (BDT/Hour)</label>
                                <input type="number" class="form-control @error('ot_rate') is-invalid @enderror" 
                                       id="ot_rate" name="ot_rate" value="{{ old('ot_rate') }}" 
                                       min="0" step="0.01">
                                @error('ot_rate')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Wait Time Rate -->
                            <div class="col-md-6 mb-3">
                                <label for="wait_time_rate" class="form-label">Wait Time Rate (BDT/Hour)</label>
                                <input type="number" class="form-control @error('wait_time_rate') is-invalid @enderror" 
                                       id="wait_time_rate" name="wait_time_rate" value="{{ old('wait_time_rate') }}" 
                                       min="0" step="0.01">
                                @error('wait_time_rate')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Night Charge -->
                            <div class="col-md-6 mb-3">
                                <label for="night_charge" class="form-label">Night Charge (BDT)</label>
                                <input type="number" class="form-control @error('night_charge') is-invalid @enderror" 
                                       id="night_charge" name="night_charge" value="{{ old('night_charge') }}" 
                                       min="0" step="0.01">
                                <small class="form-text text-muted">Additional charge for night trips (10 PM - 6 AM)</small>
                                @error('night_charge')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Holiday Multiplier -->
                            <div class="col-md-6 mb-3">
                                <label for="holiday_multiplier" class="form-label">Holiday Multiplier</label>
                                <input type="number" class="form-control @error('holiday_multiplier') is-invalid @enderror" 
                                       id="holiday_multiplier" name="holiday_multiplier" value="{{ old('holiday_multiplier', '1.5') }}" 
                                       min="1" max="5" step="0.1">
                                <small class="form-text text-muted">Rate multiplier for holidays (e.g., 1.5 = 150% of normal rate)</small>
                                @error('holiday_multiplier')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Effective Date -->
                            <div class="col-md-6 mb-3">
                                <label for="effective_from" class="form-label">Effective From <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('effective_from') is-invalid @enderror" 
                                       id="effective_from" name="effective_from" value="{{ old('effective_from', date('Y-m-d')) }}" 
                                       required>
                                @error('effective_from')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Effective To -->
                            <div class="col-md-6 mb-3">
                                <label for="effective_to" class="form-label">Effective To</label>
                                <input type="date" class="form-control @error('effective_to') is-invalid @enderror" 
                                       id="effective_to" name="effective_to" value="{{ old('effective_to') }}">
                                <small class="form-text text-muted">Leave empty for no end date</small>
                                @error('effective_to')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Status -->
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-control @error('status') is-invalid @enderror" 
                                        id="status" name="status" required>
                                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Notes -->
                            <div class="col-12 mb-3">
                                <label for="notes" class="form-label">Notes</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" 
                                          id="notes" name="notes" rows="3" 
                                          placeholder="Additional notes about this rate card...">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('vehicle.rate-cards.index') }}" class="btn btn-secondary">
                                <i class="mdi mdi-arrow-left"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="mdi mdi-content-save"></i> Save Rate Card
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Preview Card -->
        <div class="col-lg-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6 class="card-title text-white">Rate Calculator Preview</h6>
                    <div id="rate_preview">
                        <div class="form-group mb-2">
                            <label for="preview_km" class="text-white">Distance (KM):</label>
                            <input type="number" class="form-control form-control-sm" id="preview_km" 
                                   value="10" min="1" onchange="calculateExample()">
                        </div>
                        <div class="form-group mb-2">
                            <label for="preview_hours" class="text-white">Duration (Hours):</label>
                            <input type="number" class="form-control form-control-sm" id="preview_hours" 
                                   value="2" min="0.5" step="0.5" onchange="calculateExample()">
                        </div>
                        <div id="calculation_result" class="mt-3">
                            <p class="mb-0"><strong>Example Calculation:</strong></p>
                            <p class="mb-0">Base: <span id="calc_base">--</span> BDT</p>
                            <p class="mb-0">Distance: <span id="calc_distance">--</span> BDT</p>
                            <p class="mb-0">Time: <span id="calc_time">--</span> BDT</p>
                            <hr class="bg-white">
                            <p class="mb-0"><strong>Total: <span id="calc_total">--</span> BDT</strong></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Help Card -->
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="card-title mb-0">Rate Type Guide</h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li><strong>Per KM:</strong> Charge based on distance traveled</li>
                        <li><strong>Per Hour:</strong> Charge based on time duration</li>
                        <li><strong>Flat Rate:</strong> Fixed charge regardless of distance/time</li>
                        <li><strong>Package:</strong> Pre-defined packages with set rates</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
function toggleRateFields() {
    const rateType = $('#rate_type').val();
    
    // Hide all rate fields first
    $('#per_km_field').hide();
    $('#per_hour_field').hide();
    
    // Show relevant fields based on rate type
    if (rateType === 'per_km') {
        $('#per_km_field').show();
    } else if (rateType === 'per_hour') {
        $('#per_hour_field').show();
    }
    
    calculateExample();
}

function calculateExample() {
    const rateType = $('#rate_type').val();
    const baseRate = parseFloat($('#base_rate').val()) || 0;
    const minimumCharge = parseFloat($('#minimum_charge').val()) || 0;
    const perKmRate = parseFloat($('#per_km_rate').val()) || 0;
    const perHourRate = parseFloat($('#per_hour_rate').val()) || 0;
    
    const km = parseFloat($('#preview_km').val()) || 0;
    const hours = parseFloat($('#preview_hours').val()) || 0;
    
    let baseAmount = baseRate;
    let distanceAmount = 0;
    let timeAmount = 0;
    let total = 0;
    
    switch (rateType) {
        case 'per_km':
            distanceAmount = km * perKmRate;
            total = baseAmount + distanceAmount;
            break;
            
        case 'per_hour':
            timeAmount = hours * perHourRate;
            total = baseAmount + timeAmount;
            break;
            
        case 'flat_rate':
            total = baseAmount;
            break;
            
        case 'package':
            total = baseAmount;
            break;
            
        default:
            total = baseAmount;
    }
    
    // Apply minimum charge
    if (minimumCharge > 0 && total < minimumCharge) {
        total = minimumCharge;
    }
    
    // Update preview
    $('#calc_base').text(baseAmount.toFixed(2));
    $('#calc_distance').text(distanceAmount.toFixed(2));
    $('#calc_time').text(timeAmount.toFixed(2));
    $('#calc_total').text(total.toFixed(2));
}

$(document).ready(function() {
    // Initialize rate fields visibility
    toggleRateFields();
    
    // Calculate example on page load
    calculateExample();
    
    // Bind events
    $('#rate_type').on('change', toggleRateFields);
    $('#base_rate, #per_km_rate, #per_hour_rate, #minimum_charge').on('input', calculateExample);
    $('#preview_km, #preview_hours').on('input', calculateExample);
    
    // Validate effective dates
    $('#effective_from, #effective_to').on('change', function() {
        const fromDate = new Date($('#effective_from').val());
        const toDate = new Date($('#effective_to').val());
        
        if ($('#effective_to').val() && toDate <= fromDate) {
            alert('Effective To date must be after Effective From date');
            $('#effective_to').val('');
        }
    });
});
</script>
@endsection