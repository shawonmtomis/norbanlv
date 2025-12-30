@extends('layouts.vertical' , ['title' => 'Edit Fuel Entry'])

@section('title', 'Edit Fuel Log')

@section('content')
<div class="container-fluid px-3">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('vehicle.dashboard') }}">Vehicle Management</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('vehicle.fuel.index') }}">Fuel Logs</a></li>
                        <li class="breadcrumb-item active">Create</li>
                    </ol>
                </div>
                <h4 class="page-title">Add Fuel Log</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">New Fuel Entry</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('vehicle.fuel.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            <!-- Vehicle Selection -->
                            <div class="col-md-6 mb-3">
                                <label for="vehicle_id" class="form-label">Vehicle <span class="text-danger">*</span></label>
                                <select class="form-control @error('vehicle_id') is-invalid @enderror" 
                                        id="vehicle_id" name="vehicle_id" required onchange="loadVehicleInfo()">
                                    <option value="">-- Select Vehicle --</option>
                                    @foreach($vehicles as $vehicle)
                                        <option value="{{ $vehicle->id }}" {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}
                                                data-km="{{ $vehicle->current_km }}" 
                                                data-model="{{ $vehicle->model }}"
                                                data-plate="{{ $vehicle->plate_number }}">
                                            {{ $vehicle->plate_number }} - {{ $vehicle->model }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('vehicle_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Date -->
                            <div class="col-md-6 mb-3">
                                <label for="fuel_date" class="form-label">Fuel Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('fuel_date') is-invalid @enderror" 
                                       id="fuel_date" name="fuel_date" value="{{ old('fuel_date', date('Y-m-d')) }}" 
                                       max="{{ date('Y-m-d') }}" required>
                                @error('fuel_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Current KM Reading -->
                            <div class="col-md-6 mb-3">
                                <label for="current_km" class="form-label">Current KM Reading <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('current_km') is-invalid @enderror" 
                                       id="current_km" name="current_km" value="{{ old('current_km') }}" 
                                       min="0" step="0.1" required onchange="calculateFuelEfficiency()">
                                <small class="form-text text-muted">
                                    <span id="vehicle_km_info">Last recorded KM: Select a vehicle first</span>
                                </small>
                                @error('current_km')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Fuel Quantity -->
                            <div class="col-md-6 mb-3">
                                <label for="fuel_quantity" class="form-label">Fuel Quantity (Liters) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('fuel_quantity') is-invalid @enderror" 
                                       id="fuel_quantity" name="fuel_quantity" value="{{ old('fuel_quantity') }}" 
                                       min="0.1" step="0.1" required onchange="calculateTotal()">
                                @error('fuel_quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Fuel Type -->
                            <div class="col-md-6 mb-3">
                                <label for="fuel_type" class="form-label">Fuel Type <span class="text-danger">*</span></label>
                                <select class="form-control @error('fuel_type') is-invalid @enderror" 
                                        id="fuel_type" name="fuel_type" required>
                                    <option value="">Select Fuel Type</option>
                                    <option value="octane" {{ old('fuel_type') == 'octane' ? 'selected' : '' }}>Octane</option>
                                    <option value="petrol" {{ old('fuel_type') == 'petrol' ? 'selected' : '' }}>Petrol</option>
                                    <option value="diesel" {{ old('fuel_type') == 'diesel' ? 'selected' : '' }}>Diesel</option>
                                    <option value="cng" {{ old('fuel_type') == 'cng' ? 'selected' : '' }}>CNG</option>
                                </select>
                                @error('fuel_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Price Per Liter -->
                            <div class="col-md-6 mb-3">
                                <label for="price_per_liter" class="form-label">Price per Liter <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('price_per_liter') is-invalid @enderror" 
                                       id="price_per_liter" name="price_per_liter" value="{{ old('price_per_liter') }}" 
                                       min="0.01" step="0.01" required onchange="calculateTotal()">
                                @error('price_per_liter')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Total Cost (Calculated) -->
                            <div class="col-md-6 mb-3">
                                <label for="total_cost" class="form-label">Total Cost (BDT)</label>
                                <input type="number" class="form-control" id="total_cost" name="total_cost" 
                                       value="{{ old('total_cost') }}" step="0.01" readonly>
                            </div>

                            <!-- Station Name -->
                            <div class="col-md-6 mb-3">
                                <label for="station_name" class="form-label">Station Name</label>
                                <input type="text" class="form-control @error('station_name') is-invalid @enderror" 
                                       id="station_name" name="station_name" value="{{ old('station_name') }}" 
                                       placeholder="Padma Oil Station">
                                @error('station_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Station Location -->
                            <div class="col-md-6 mb-3">
                                <label for="station_location" class="form-label">Station Location</label>
                                <input type="text" class="form-control @error('station_location') is-invalid @enderror" 
                                       id="station_location" name="station_location" value="{{ old('station_location') }}" 
                                       placeholder="Dhanmondi, Dhaka">
                                @error('station_location')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Filled by Driver -->
                            <div class="col-md-6 mb-3">
                                <label for="driver_id" class="form-label">Filled by Driver</label>
                                <select class="form-control @error('driver_id') is-invalid @enderror" 
                                        id="driver_id" name="driver_id">
                                    <option value="">-- Select Driver (Optional) --</option>
                                    @foreach($drivers as $driver)
                                        <option value="{{ $driver->id }}" {{ old('driver_id') == $driver->id ? 'selected' : '' }}>
                                            {{ $driver->name }} ({{ $driver->license_number }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('driver_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Receipt Photo -->
                            <div class="col-md-6 mb-3">
                                <label for="receipt_photo" class="form-label">Receipt Photo</label>
                                <input type="file" class="form-control-file @error('receipt_photo') is-invalid @enderror" 
                                       id="receipt_photo" name="receipt_photo" accept="image/*">
                                <small class="form-text text-muted">Upload fuel receipt image (JPG, PNG)</small>
                                @error('receipt_photo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Notes -->
                            <div class="col-12 mb-3">
                                <label for="notes" class="form-label">Notes</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" 
                                          id="notes" name="notes" rows="3" 
                                          placeholder="Any additional notes about fuel filling...">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('vehicle.fuel.index') }}" class="btn btn-secondary">
                                <i class="mdi mdi-arrow-left"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="mdi mdi-content-save"></i> Save Fuel Log
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Quick Summary Card -->
        <div class="col-lg-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6 class="card-title text-white">Fuel Efficiency Info</h6>
                    <div id="efficiency_info">
                        <p class="mb-1">Distance traveled: <span id="distance_traveled">--</span> KM</p>
                        <p class="mb-1">Fuel efficiency: <span id="fuel_efficiency">--</span> KM/L</p>
                        <p class="mb-0">Total cost: <span id="summary_cost">--</span> BDT</p>
                    </div>
                </div>
            </div>

            <!-- Vehicle Details Card -->
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="card-title mb-0">Selected Vehicle Info</h6>
                </div>
                <div class="card-body">
                    <div id="vehicle_details">
                        <p class="text-muted">Select a vehicle to see details</p>
                    </div>
                </div>
            </div>

            <!-- Recent Fuel Logs -->
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="card-title mb-0">Recent Fuel Logs</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Quantity</th>
                                    <th>Cost</th>
                                </tr>
                            </thead>
                            <tbody id="recent_logs">
                                <tr>
                                    <td colspan="3" class="text-muted text-center">Select a vehicle</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
let lastKm = 0;

function loadVehicleInfo() {
    const vehicleSelect = $('#vehicle_id');
    const selectedOption = vehicleSelect.find('option:selected');
    
    if (selectedOption.val()) {
        const vehicleKm = selectedOption.data('km') || 0;
        const vehicleModel = selectedOption.data('model');
        const plateName = selectedOption.data('plate');
        
        lastKm = vehicleKm;
        
        // Update vehicle info display
        $('#vehicle_km_info').text(`Last recorded KM: ${vehicleKm.toLocaleString()}`);
        $('#current_km').attr('min', vehicleKm);
        
        // Update vehicle details card
        $('#vehicle_details').html(`
            <p><strong>Plate:</strong> ${plateName}</p>
            <p><strong>Model:</strong> ${vehicleModel}</p>
            <p><strong>Last KM:</strong> ${vehicleKm.toLocaleString()}</p>
        `);
        
        // Load recent fuel logs for this vehicle
        loadRecentFuelLogs(selectedOption.val());
        
        // Auto-calculate if current KM is filled
        calculateFuelEfficiency();
    } else {
        $('#vehicle_km_info').text('Last recorded KM: Select a vehicle first');
        $('#vehicle_details').html('<p class="text-muted">Select a vehicle to see details</p>');
        $('#recent_logs').html('<tr><td colspan="3" class="text-muted text-center">Select a vehicle</td></tr>');
        clearEfficiencyInfo();
    }
}

function loadRecentFuelLogs(vehicleId) {
    $.get(`/vehicle/api/fuel-logs/${vehicleId}/recent`)
        .done(function(data) {
            let html = '';
            if (data.length > 0) {
                data.forEach(log => {
                    html += `
                        <tr>
                            <td>${log.fuel_date}</td>
                            <td>${log.fuel_quantity}L</td>
                            <td>${log.total_cost} BDT</td>
                        </tr>
                    `;
                });
            } else {
                html = '<tr><td colspan="3" class="text-muted text-center">No recent logs</td></tr>';
            }
            $('#recent_logs').html(html);
        })
        .fail(function() {
            $('#recent_logs').html('<tr><td colspan="3" class="text-danger text-center">Error loading logs</td></tr>');
        });
}

function calculateTotal() {
    const quantity = parseFloat($('#fuel_quantity').val()) || 0;
    const pricePerLiter = parseFloat($('#price_per_liter').val()) || 0;
    const total = quantity * pricePerLiter;
    
    $('#total_cost').val(total.toFixed(2));
    $('#summary_cost').text(total.toFixed(2));
    
    // Also calculate efficiency if possible
    calculateFuelEfficiency();
}

function calculateFuelEfficiency() {
    const currentKm = parseFloat($('#current_km').val()) || 0;
    const fuelQuantity = parseFloat($('#fuel_quantity').val()) || 0;
    
    if (currentKm > 0 && lastKm > 0 && fuelQuantity > 0) {
        const distanceTraveled = currentKm - lastKm;
        
        if (distanceTraveled > 0) {
            const efficiency = distanceTraveled / fuelQuantity;
            
            $('#distance_traveled').text(distanceTraveled.toFixed(1));
            $('#fuel_efficiency').text(efficiency.toFixed(2));
        } else {
            $('#distance_traveled').text('--');
            $('#fuel_efficiency').text('Invalid KM reading');
        }
    } else {
        clearEfficiencyInfo();
    }
}

function clearEfficiencyInfo() {
    $('#distance_traveled').text('--');
    $('#fuel_efficiency').text('--');
    $('#summary_cost').text('--');
}

// Auto-populate current date and calculate on page load
$(document).ready(function() {
    // Set maximum date to today
    $('#fuel_date').attr('max', new Date().toISOString().split('T')[0]);
    
    // Calculate total when page loads if values exist
    calculateTotal();
});

// Real-time calculation
$('#fuel_quantity, #price_per_liter').on('input', calculateTotal);
$('#current_km').on('input', calculateFuelEfficiency);
</script>
@endsection