@extends('layouts.vertical' , ['title' => 'Create Maintenance Log'])

@section('title', 'Create Maintenance Log')

@section('content')
<div class="container-fluid px-3">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('vehicle.dashboard') }}">Vehicle Management</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('vehicle.maintenance.index') }}">Maintenance</a></li>
                        <li class="breadcrumb-item active">Create</li>
                    </ol>
                </div>
                <h4 class="page-title">Create Maintenance Log</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">New Maintenance Record</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('vehicle.maintenance.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            <!-- Vehicle Selection -->
                            <div class="col-md-6 mb-3">
                                <label for="vehicle_id" class="form-label">Vehicle <span class="text-danger">*</span></label>
                                <select class="form-control @error('vehicle_id') is-invalid @enderror" 
                                        id="vehicle_id" name="vehicle_id" required onchange="loadVehicleInfo()">
                                    <option value="">-- Select Vehicle --</option>
                                    @foreach($vehicles ?? [] as $vehicle)
                                        <option value="{{ $vehicle->id }}" {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}
                                                data-current-km="{{ $vehicle->current_meter_reading }}"
                                                data-last-service="{{ $vehicle->last_service_km }}"
                                                data-model="{{ $vehicle->model }}"
                                                data-plate="{{ $vehicle->registration_no }}">
                                            {{ $vehicle->registration_no }} - {{ $vehicle->model }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('vehicle_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Service Date -->
                            <div class="col-md-6 mb-3">
                                <label for="service_date" class="form-label">Service Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('service_date') is-invalid @enderror" 
                                       id="service_date" name="service_date" value="{{ old('service_date', date('Y-m-d')) }}" 
                                       max="{{ date('Y-m-d') }}" required>
                                @error('service_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Service Type -->
                            <div class="col-md-6 mb-3">
                                <label for="service_type" class="form-label">Service Type <span class="text-danger">*</span></label>
                                <select class="form-control @error('service_type') is-invalid @enderror" 
                                        id="service_type" name="service_type" required onchange="loadServiceSuggestions()">
                                    <option value="">Select Service Type</option>
                                    <option value="routine_maintenance" {{ old('service_type') == 'routine_maintenance' ? 'selected' : '' }}>Routine Maintenance</option>
                                    <option value="oil_change" {{ old('service_type') == 'oil_change' ? 'selected' : '' }}>Oil Change</option>
                                    <option value="brake_service" {{ old('service_type') == 'brake_service' ? 'selected' : '' }}>Brake Service</option>
                                    <option value="tire_service" {{ old('service_type') == 'tire_service' ? 'selected' : '' }}>Tire Service</option>
                                    <option value="engine_service" {{ old('service_type') == 'engine_service' ? 'selected' : '' }}>Engine Service</option>
                                    <option value="transmission_service" {{ old('service_type') == 'transmission_service' ? 'selected' : '' }}>Transmission Service</option>
                                    <option value="electrical_service" {{ old('service_type') == 'electrical_service' ? 'selected' : '' }}>Electrical Service</option>
                                    <option value="ac_service" {{ old('service_type') == 'ac_service' ? 'selected' : '' }}>AC Service</option>
                                    <option value="body_work" {{ old('service_type') == 'body_work' ? 'selected' : '' }}>Body Work</option>
                                    <option value="emergency_repair" {{ old('service_type') == 'emergency_repair' ? 'selected' : '' }}>Emergency Repair</option>
                                    <option value="inspection" {{ old('service_type') == 'inspection' ? 'selected' : '' }}>Inspection</option>
                                    <option value="other" {{ old('service_type') == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('service_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Current KM -->
                            <div class="col-md-6 mb-3">
                                <label for="current_km" class="form-label">Current KM Reading <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('current_km') is-invalid @enderror" 
                                       id="current_km" name="current_km" value="{{ old('current_km') }}" 
                                       min="0" step="0.1" required>
                                <small class="form-text text-muted">
                                    <span id="vehicle_km_info">Vehicle current KM: Select a vehicle first</span>
                                </small>
                                @error('current_km')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Service Description -->
                            <div class="col-12 mb-3">
                                <label for="description" class="form-label">Service Description <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" name="description" rows="3" required
                                          placeholder="Describe the maintenance work performed...">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Service Provider -->
                            <div class="col-md-6 mb-3">
                                <label for="service_provider" class="form-label">Service Provider/Garage <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('service_provider') is-invalid @enderror" 
                                       id="service_provider" name="service_provider" value="{{ old('service_provider') }}" 
                                       placeholder="Garage/Workshop name" required>
                                @error('service_provider')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Service Provider Contact -->
                            <div class="col-md-6 mb-3">
                                <label for="provider_contact" class="form-label">Provider Contact</label>
                                <input type="text" class="form-control @error('provider_contact') is-invalid @enderror" 
                                       id="provider_contact" name="provider_contact" value="{{ old('provider_contact') }}" 
                                       placeholder="Phone number or address">
                                @error('provider_contact')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Cost -->
                            <div class="col-md-6 mb-3">
                                <label for="cost" class="form-label">Service Cost (BDT) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('cost') is-invalid @enderror" 
                                       id="cost" name="cost" value="{{ old('cost') }}" 
                                       min="0" step="0.01" required>
                                @error('cost')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Status -->
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-control @error('status') is-invalid @enderror" 
                                        id="status" name="status" required>
                                    <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="scheduled" {{ old('status') == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Next Service KM -->
                            <div class="col-md-6 mb-3">
                                <label for="next_service_km" class="form-label">Next Service Due At (KM)</label>
                                <input type="number" class="form-control @error('next_service_km') is-invalid @enderror" 
                                       id="next_service_km" name="next_service_km" value="{{ old('next_service_km') }}" 
                                       min="0" step="0.1">
                                <small class="form-text text-muted">Leave empty for auto-calculation (Current KM + 5000)</small>
                                @error('next_service_km')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Next Service Date -->
                            <div class="col-md-6 mb-3">
                                <label for="next_service_date" class="form-label">Next Service Due Date</label>
                                <input type="date" class="form-control @error('next_service_date') is-invalid @enderror" 
                                       id="next_service_date" name="next_service_date" value="{{ old('next_service_date') }}" 
                                       min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                                @error('next_service_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Parts Used -->
                            <div class="col-12 mb-3">
                                <label for="parts_used" class="form-label">Parts Used/Replaced</label>
                                <textarea class="form-control @error('parts_used') is-invalid @enderror" 
                                          id="parts_used" name="parts_used" rows="2" 
                                          placeholder="List parts replaced/used during service...">{{ old('parts_used') }}</textarea>
                                @error('parts_used')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Service Photos -->
                            <div class="col-md-6 mb-3">
                                <label for="service_photos" class="form-label">Service Photos</label>
                                <input type="file" class="form-control-file @error('service_photos') is-invalid @enderror" 
                                       id="service_photos" name="service_photos[]" multiple accept="image/*">
                                <small class="form-text text-muted">Upload photos of the service work (JPG, PNG)</small>
                                @error('service_photos')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Service Documents -->
                            <div class="col-md-6 mb-3">
                                <label for="service_documents" class="form-label">Service Documents</label>
                                <input type="file" class="form-control-file @error('service_documents') is-invalid @enderror" 
                                       id="service_documents" name="service_documents[]" multiple accept=".pdf,.doc,.docx">
                                <small class="form-text text-muted">Upload invoices, receipts, reports (PDF, DOC)</small>
                                @error('service_documents')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Notes -->
                            <div class="col-12 mb-3">
                                <label for="notes" class="form-label">Additional Notes</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" 
                                          id="notes" name="notes" rows="3" 
                                          placeholder="Any additional notes, recommendations, or observations...">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('vehicle.maintenance.index') }}" class="btn btn-secondary">
                                <i class="mdi mdi-arrow-left"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="mdi mdi-content-save"></i> Save Maintenance Log
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Info Cards -->
        <div class="col-lg-4">
            <!-- Vehicle Info Card -->
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">Selected Vehicle Info</h6>
                </div>
                <div class="card-body">
                    <div id="vehicle_details">
                        <p class="text-muted">Select a vehicle to see details</p>
                    </div>
                </div>
            </div>

            <!-- Service Suggestions Card -->
            <div class="card mt-3" id="service_suggestions_card" style="display: none;">
                <div class="card-header">
                    <h6 class="card-title mb-0">Service Suggestions</h6>
                </div>
                <div class="card-body">
                    <div id="service_suggestions">
                        <!-- Suggestions will be loaded based on service type -->
                    </div>
                </div>
            </div>

            <!-- Recent Maintenance -->
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="card-title mb-0">Recent Maintenance</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Cost</th>
                                </tr>
                            </thead>
                            <tbody id="recent_maintenance">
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
        const lastServiceKm = selectedOption.data('last-service') || 0;
        const model = selectedOption.data('model');
        const plateNumber = selectedOption.data('plate');
        
        // Update vehicle info
        $('#vehicle_km_info').text(`Vehicle current KM: ${currentKm.toLocaleString()}`);
        $('#current_km').val(currentKm).attr('min', lastServiceKm);
        
        // Auto-set next service KM
        const nextServiceKm = parseFloat(currentKm) + 5000;
        $('#next_service_km').val(nextServiceKm);
        
        // Update vehicle details card
        $('#vehicle_details').html(`
            <p><strong>Plate:</strong> ${plateNumber}</p>
            <p><strong>Model:</strong> ${model}</p>
            <p><strong>Current KM:</strong> ${currentKm.toLocaleString()}</p>
            <p><strong>Last Service:</strong> ${lastServiceKm ? lastServiceKm.toLocaleString() + ' KM' : 'N/A'}</p>
            <p><strong>KM Since Service:</strong> ${lastServiceKm ? (currentKm - lastServiceKm).toLocaleString() : 'N/A'}</p>
        `);
        
        // Load recent maintenance
        loadRecentMaintenance(selectedOption.val());
    } else {
        $('#vehicle_km_info').text('Vehicle current KM: Select a vehicle first');
        $('#vehicle_details').html('<p class="text-muted">Select a vehicle to see details</p>');
        $('#recent_maintenance').html('<tr><td colspan="3" class="text-muted text-center">Select a vehicle</td></tr>');
    }
}

function loadRecentMaintenance(vehicleId) {
    $.get(`/vehicle/api/maintenance/${vehicleId}/recent`)
        .done(function(data) {
            let html = '';
            if (data.length > 0) {
                data.forEach(maintenance => {
                    html += `
                        <tr>
                            <td>${maintenance.service_date}</td>
                            <td>${maintenance.service_type}</td>
                            <td>৳${maintenance.cost}</td>
                        </tr>
                    `;
                });
            } else {
                html = '<tr><td colspan="3" class="text-muted text-center">No recent maintenance</td></tr>';
            }
            $('#recent_maintenance').html(html);
        })
        .fail(function(xhr, status, error) {
            console.error('API Error:', error, xhr.responseText);
            $('#recent_maintenance').html('<tr><td colspan="3" class="text-danger text-center">Error loading data</td></tr>');
        });
}

function loadServiceSuggestions() {
    const serviceType = $('#service_type').val();
    
    if (!serviceType) {
        $('#service_suggestions_card').hide();
        return;
    }
    
    const suggestions = {
        'routine_maintenance': [
            'Check engine oil and filter',
            'Inspect brake pads and discs',
            'Check tire pressure and tread',
            'Inspect lights and indicators',
            'Check fluid levels'
        ],
        'oil_change': [
            'Replace engine oil',
            'Replace oil filter',
            'Check air filter',
            'Inspect oil cap and drain plug',
            'Check for leaks'
        ],
        'brake_service': [
            'Inspect brake pads',
            'Check brake discs/drums',
            'Test brake fluid level',
            'Check brake lines',
            'Test brake performance'
        ],
        'tire_service': [
            'Check tire pressure',
            'Inspect tire tread depth',
            'Check wheel alignment',
            'Inspect tire for damage',
            'Rotate tires if needed'
        ]
    };
    
    const typeSuggestions = suggestions[serviceType] || ['No specific suggestions available'];
    
    let html = '<ul class="list-unstyled mb-0">';
    typeSuggestions.forEach(suggestion => {
        html += `<li><i class="mdi mdi-check text-success"></i> ${suggestion}</li>`;
    });
    html += '</ul>';
    
    $('#service_suggestions').html(html);
    $('#service_suggestions_card').show();
}

function autoCalculateNextService() {
    const currentKm = parseFloat($('#current_km').val()) || 0;
    const nextServiceKm = currentKm + 5000;
    
    if (!$('#next_service_km').val()) {
        $('#next_service_km').val(nextServiceKm);
    }
}

$(document).ready(function() {
    // Set max date to today
    $('#service_date').attr('max', new Date().toISOString().split('T')[0]);
    
    // Auto-calculate next service when current KM changes
    $('#current_km').on('input', autoCalculateNextService);
    
    // Load service suggestions when service type changes
    $('#service_type').on('change', loadServiceSuggestions);
    
    // Validate KM reading
    $('#current_km').on('input', function() {
        const vehicleSelect = $('#vehicle_id');
        const selectedOption = vehicleSelect.find('option:selected');
        const lastServiceKm = selectedOption.data('last-service') || 0;
        const currentKm = parseFloat($(this).val()) || 0;
        
        if (currentKm < lastServiceKm) {
            $(this).addClass('is-invalid');
            $(this).siblings('.invalid-feedback').remove();
            $(this).after('<div class="invalid-feedback">Current KM cannot be less than last service KM</div>');
        } else {
            $(this).removeClass('is-invalid');
            $(this).siblings('.invalid-feedback').remove();
        }
    });
    
    // Initialize if vehicle is pre-selected
    if ($('#vehicle_id').val()) {
        loadVehicleInfo();
    }
});
</script>
@endsection