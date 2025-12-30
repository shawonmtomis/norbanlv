@extends('layouts.vertical' , ['title' => 'Add Fuel Entry'])

@section('title', 'Add Fuel Log')

@section('content')
<div class="container-fluid px-3">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('vehicle.dashboard') }}">Vehicle Management</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('vehicle.fuel.index') }}">Fuel Management</a></li>
                        <li class="breadcrumb-item active">Add Fuel Log</li>
                    </ol>
                </div>
                <h4 class="page-title">Add Fuel Log</h4>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Fuel Log Information</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('vehicle.fuel.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="vehicle_id" class="form-label">Vehicle <span class="text-danger">*</span></label>
                                    <select class="form-control @error('vehicle_id') is-invalid @enderror" 
                                            id="vehicle_id" name="vehicle_id" required>
                                        <option value="">Select Vehicle</option>
                                        @foreach($vehicles as $vehicle)
                                            <option value="{{ $vehicle->id }}" {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                                {{ $vehicle->vehicle_number }} - {{ $vehicle->make }} {{ $vehicle->model }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('vehicle_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="fuel_date" class="form-label">Fuel Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('fuel_date') is-invalid @enderror" 
                                           id="fuel_date" name="fuel_date" value="{{ old('fuel_date', date('Y-m-d')) }}" required>
                                    @error('fuel_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="fuel_type" class="form-label">Fuel Type <span class="text-danger">*</span></label>
                                    <select class="form-control @error('fuel_type') is-invalid @enderror" 
                                            id="fuel_type" name="fuel_type" required>
                                        <option value="">Select Fuel Type</option>
                                        <option value="petrol" {{ old('fuel_type') == 'petrol' ? 'selected' : '' }}>Petrol</option>
                                        <option value="diesel" {{ old('fuel_type') == 'diesel' ? 'selected' : '' }}>Diesel</option>
                                        <option value="cng" {{ old('fuel_type') == 'cng' ? 'selected' : '' }}>CNG</option>
                                        <option value="lpg" {{ old('fuel_type') == 'lpg' ? 'selected' : '' }}>LPG</option>
                                        <option value="electric" {{ old('fuel_type') == 'electric' ? 'selected' : '' }}>Electric</option>
                                    </select>
                                    @error('fuel_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="quantity" class="form-label">Quantity (Liters) <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('quantity') is-invalid @enderror" 
                                           id="quantity" name="quantity" value="{{ old('quantity') }}" 
                                           step="0.01" min="0.01" required>
                                    @error('quantity')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="rate_per_liter" class="form-label">Rate per Liter (৳) <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('rate_per_liter') is-invalid @enderror" 
                                           id="rate_per_liter" name="rate_per_liter" value="{{ old('rate_per_liter') }}" 
                                           step="0.01" min="0.01" required>
                                    @error('rate_per_liter')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="total_amount" class="form-label">Total Amount (৳)</label>
                                    <input type="number" class="form-control" id="total_amount" name="total_amount" 
                                           readonly style="background-color: #f8f9fa;">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="odometer_reading" class="form-label">Odometer Reading (KM)</label>
                                    <input type="number" class="form-control @error('odometer_reading') is-invalid @enderror" 
                                           id="odometer_reading" name="odometer_reading" value="{{ old('odometer_reading') }}" 
                                           min="0">
                                    @error('odometer_reading')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="vendor_name" class="form-label">Vendor/Station Name</label>
                            <input type="text" class="form-control @error('vendor_name') is-invalid @enderror" 
                                   id="vendor_name" name="vendor_name" value="{{ old('vendor_name') }}" 
                                   placeholder="e.g., Padma Oil Station">
                            @error('vendor_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" name="notes" rows="3" 
                                      placeholder="Any additional notes...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group d-flex justify-content-end gap-2">
                            <a href="{{ route('vehicle.fuel.index') }}" class="btn btn-secondary">
                                <i class="mdi mdi-arrow-left"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="mdi mdi-check"></i> Save Fuel Log
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
$(document).ready(function() {
    // Calculate total amount when quantity or rate changes
    function calculateTotal() {
        const quantity = parseFloat($('#quantity').val()) || 0;
        const rate = parseFloat($('#rate_per_liter').val()) || 0;
        const total = quantity * rate;
        $('#total_amount').val(total.toFixed(2));
    }
    
    $('#quantity, #rate_per_liter').on('input', calculateTotal);
    
    // Initialize calculation
    calculateTotal();
});
</script>
@endsection