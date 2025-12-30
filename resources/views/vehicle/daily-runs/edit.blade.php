@extends('layouts.vertical')

@section('title', 'Add Daily KM Run')

@section('content')
<div class="container-fluid px-3">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('vehicle.dashboard') }}">Vehicle Management</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('vehicle.daily-runs.index') }}">Daily KM Runs</a></li>
                        <li class="breadcrumb-item active">Create</li>
                    </ol>
                </div>
                <h4 class="page-title">Add Daily KM Run</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">New Daily Run Entry</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('vehicle.daily-runs.store') }}" method="POST">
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
                                                data-current-km="{{ $vehicle->current_km }}"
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

                            <!-- Driver Selection -->
                            <div class="col-md-6 mb-3">
                                <label for="driver_id" class="form-label">Driver</label>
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

                            <!-- Run Date -->
                            <div class="col-md-6 mb-3">
                                <label for="run_date" class="form-label">Run Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('run_date') is-invalid @enderror" 
                                       id="run_date" name="run_date" value="{{ old('run_date', date('Y-m-d')) }}" 
                                       max="{{ date('Y-m-d') }}" required>
                                @error('run_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Status -->
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-control @error('status') is-invalid @enderror" 
                                        id="status" name="status" required>
                                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Start KM -->
                            <div class="col-md-6 mb-3">
                                <label for="start_km" class="form-label">Start KM Reading <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('start_km') is-invalid @enderror" 
                                       id="start_km" name="start_km" value="{{ old('start_km') }}" 
                                       min="0" step="0.1" required onchange="calculateDistance()">
                                <small class="form-text text-muted">
                                    <span id="vehicle_current_km">Current vehicle KM: Select a vehicle first</span>
                                </small>
                                @error('start_km')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- End KM -->
                            <div class="col-md-6 mb-3">
                                <label for="end_km" class="form-label">End KM Reading</label>
                                <input type="number" class="form-control @error('end_km') is-invalid @enderror" 
                                       id="end_km" name="end_km" value="{{ old('end_km') }}" 
                                       min="0" step="0.1" onchange="calculateDistance()">
                                <small class="form-text text-muted">Leave empty if run is not completed</small>
                                @error('end_km')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Start Time -->
                            <div class="col-md-6 mb-3">
                                <label for="start_time" class="form-label">Start Time</label>
                                <input type="time" class="form-control @error('start_time') is-invalid @enderror" 
                                       id="start_time" name="start_time" value="{{ old('start_time', '08:00') }}" 
                                       onchange="calculateWorkingHours()">
                                @error('start_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- End Time -->
                            <div class="col-md-6 mb-3">
                                <label for="end_time" class="form-label">End Time</label>
                                <input type="time" class="form-control @error('end_time') is-invalid @enderror" 
                                       id="end_time" name="end_time" value="{{ old('end_time') }}" 
                                       onchange="calculateWorkingHours()">
                                @error('end_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Working Hours (Calculated) -->
                            <div class="col-md-6 mb-3">
                                <label for="working_hours" class="form-label">Working Hours</label>
                                <input type="number" class="form-control" id="working_hours" name="working_hours" 
                                       value="{{ old('working_hours') }}" step="0.1" readonly>
                                <small class="form-text text-muted">Auto-calculated from start and end time</small>
                            </div>

                            <!-- Fuel Consumed -->
                            <div class="col-md-6 mb-3">
                                <label for="fuel_consumed" class="form-label">Fuel Consumed (Liters)</label>
                                <input type="number" class="form-control @error('fuel_consumed') is-invalid @enderror" 
                                       id="fuel_consumed" name="fuel_consumed" value="{{ old('fuel_consumed') }}" 
                                       min="0" step="0.1" onchange="calculateEfficiency()">
                                @error('fuel_consumed')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Fuel Efficiency (Calculated) -->
                            <div class="col-md-6 mb-3">
                                <label for="fuel_efficiency" class="form-label">Fuel Efficiency (KM/L)</label>
                                <input type="number" class="form-control" id="fuel_efficiency" name="fuel_efficiency" 
                                       value="{{ old('fuel_efficiency') }}" step="0.01" readonly>
                                <small class="form-text text-muted">Auto-calculated: Distance ÷ Fuel Consumed</small>
                            </div>

                            <!-- Average Speed (Calculated) -->
                            <div class="col-md-6 mb-3">
                                <label for="average_speed" class="form-label">Average Speed (KM/H)</label>
                                <input type="number" class="form-control" id="average_speed" name="average_speed" 
                                       value="{{ old('average_speed') }}" step="0.1" readonly>
                                <small class="form-text text-muted">Auto-calculated: Distance ÷ Working Hours</small>
                            </div>

                            <!-- Notes -->
                            <div class="col-12 mb-3">
                                <label for="notes" class="form-label">Notes</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" 
                                          id="notes" name="notes" rows="3" 
                                          placeholder="Any additional notes about today's run...">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('vehicle.daily-runs.index') }}" class="btn btn-secondary">
                                <i class="mdi mdi-arrow-left"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="mdi mdi-content-save"></i> Save Daily Run
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Summary Card -->
        <div class="col-lg-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h6 class="card-title text-white">Run Summary</h6>
                    <div id="run_summary">
                        <p class="mb-1">Distance: <span id="summary_distance">--</span> KM</p>
                        <p class="mb-1">Working Hours: <span id="summary_hours">--</span></p>
                        <p class="mb-1">Average Speed: <span id="summary_speed">--</span> KM/H</p>
                        <p class="mb-0">Fuel Efficiency: <span id="summary_efficiency">--</span> KM/L</p>
                    </div>
                </div>
            </div>

            <!-- Vehicle Info Card -->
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

            <!-- Recent Runs -->
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="card-title mb-0">Recent Runs (Last 5)</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>KM</th>
                                    <th>Efficiency</th>
                                </tr>
                            </thead>
                            <tbody id="recent_runs">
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
function loadVehicleInfo() {
    const vehicleSelect = $('#vehicle_id');
    const selectedOption = vehicleSelect.find('option:selected');
    
    if (selectedOption.val()) {
        const currentKm = selectedOption.data('current-km') || 0;
        const model = selectedOption.data('model');
        const plateNumber = selectedOption.data('plate');
        
        // Update vehicle info
        $('#vehicle_current_km').text(`Current vehicle KM: ${currentKm.toLocaleString()}`);
        $('#start_km').val(currentKm).attr('min', currentKm);
        $('#end_km').attr('min', currentKm);
        
        // Update vehicle details card
        $('#vehicle_details').html(`
            <p><strong>Plate:</strong> ${plateNumber}</p>
            <p><strong>Model:</strong> ${model}</p>
            <p><strong>Current KM:</strong> ${currentKm.toLocaleString()}</p>
        `);
        
        // Load recent runs for this vehicle
        loadRecentRuns(selectedOption.val());
    } else {
        $('#vehicle_current_km').text('Current vehicle KM: Select a vehicle first');
        $('#vehicle_details').html('<p class="text-muted">Select a vehicle to see details</p>');
        $('#recent_runs').html('<tr><td colspan="3" class="text-muted text-center">Select a vehicle</td></tr>');
        clearSummary();
    }
}

function loadRecentRuns(vehicleId) {
    $.get(`/vehicle/api/daily-runs/${vehicleId}/recent`)
        .done(function(data) {
            let html = '';
            if (data.length > 0) {
                data.forEach(run => {
                    const distance = run.end_km ? (run.end_km - run.start_km).toFixed(1) : '--';
                    const efficiency = run.fuel_efficiency ? run.fuel_efficiency.toFixed(2) : '--';
                    html += `
                        <tr>
                            <td>${run.run_date}</td>
                            <td>${distance}km</td>
                            <td>${efficiency}</td>
                        </tr>
                    `;
                });
            } else {
                html = '<tr><td colspan="3" class="text-muted text-center">No recent runs</td></tr>';
            }
            $('#recent_runs').html(html);
        })
        .fail(function() {
            $('#recent_runs').html('<tr><td colspan="3" class="text-danger text-center">Error loading runs</td></tr>');
        });
}

function calculateDistance() {
    const startKm = parseFloat($('#start_km').val()) || 0;
    const endKm = parseFloat($('#end_km').val()) || 0;
    
    if (startKm > 0 && endKm > 0 && endKm >= startKm) {
        const distance = endKm - startKm;
        $('#summary_distance').text(distance.toFixed(1));
        
        // Recalculate dependent values
        calculateEfficiency();
        calculateAverageSpeed();
    } else {
        $('#summary_distance').text('--');
    }
}

function calculateWorkingHours() {
    const startTime = $('#start_time').val();
    const endTime = $('#end_time').val();
    
    if (startTime && endTime) {
        const start = new Date('2000-01-01 ' + startTime);
        const end = new Date('2000-01-01 ' + endTime);
        
        if (end >= start) {
            const diffMs = end - start;
            const hours = diffMs / (1000 * 60 * 60);
            
            $('#working_hours').val(hours.toFixed(1));
            $('#summary_hours').text(hours.toFixed(1) + 'h');
            
            // Recalculate average speed
            calculateAverageSpeed();
        } else {
            $('#working_hours').val('');
            $('#summary_hours').text('--');
        }
    } else {
        $('#working_hours').val('');
        $('#summary_hours').text('--');
    }
}

function calculateEfficiency() {
    const startKm = parseFloat($('#start_km').val()) || 0;
    const endKm = parseFloat($('#end_km').val()) || 0;
    const fuelConsumed = parseFloat($('#fuel_consumed').val()) || 0;
    
    if (startKm > 0 && endKm > 0 && endKm >= startKm && fuelConsumed > 0) {
        const distance = endKm - startKm;
        const efficiency = distance / fuelConsumed;
        
        $('#fuel_efficiency').val(efficiency.toFixed(2));
        $('#summary_efficiency').text(efficiency.toFixed(2) + ' KM/L');
    } else {
        $('#fuel_efficiency').val('');
        $('#summary_efficiency').text('--');
    }
}

function calculateAverageSpeed() {
    const startKm = parseFloat($('#start_km').val()) || 0;
    const endKm = parseFloat($('#end_km').val()) || 0;
    const workingHours = parseFloat($('#working_hours').val()) || 0;
    
    if (startKm > 0 && endKm > 0 && endKm >= startKm && workingHours > 0) {
        const distance = endKm - startKm;
        const speed = distance / workingHours;
        
        $('#average_speed').val(speed.toFixed(1));
        $('#summary_speed').text(speed.toFixed(1));
    } else {
        $('#average_speed').val('');
        $('#summary_speed').text('--');
    }
}

function clearSummary() {
    $('#summary_distance').text('--');
    $('#summary_hours').text('--');
    $('#summary_speed').text('--');
    $('#summary_efficiency').text('--');
}

// Real-time calculations
$(document).ready(function() {
    // Set max date to today
    $('#run_date').attr('max', new Date().toISOString().split('T')[0]);
    
    // Bind events
    $('#start_km, #end_km').on('input', calculateDistance);
    $('#start_time, #end_time').on('change', calculateWorkingHours);
    $('#fuel_consumed').on('input', calculateEfficiency);
    
    // Auto-calculate on page load if values exist
    calculateDistance();
    calculateWorkingHours();
    calculateEfficiency();
});

// Validation
$('#end_km').on('input', function() {
    const startKm = parseFloat($('#start_km').val()) || 0;
    const endKm = parseFloat($(this).val()) || 0;
    
    if (endKm > 0 && endKm < startKm) {
        $(this).addClass('is-invalid');
        $(this).siblings('.invalid-feedback').remove();
        $(this).after('<div class="invalid-feedback">End KM cannot be less than start KM</div>');
    } else {
        $(this).removeClass('is-invalid');
        $(this).siblings('.invalid-feedback').remove();
    }
});
</script>
@endsection