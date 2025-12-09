@extends('layouts.vertical', ['title' => 'Create User'])

@section('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" type="text/css" />
@endsection

@section('content')

@include('layouts.partials/page-title', ['subtitle' => 'Users', 'title' => 'Create User'])

<div class="card">
    <div class="card-body">
    <form action="{{ route('users.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Employee ID *</label>
                        <input type="text" name="emp_id" value="{{ old('emp_id') }}" 
                               class="form-control @error('emp_id') is-invalid @enderror" required>
                        @error('emp_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Full Name *</label>
                        <input type="text" name="full_name" value="{{ old('full_name') }}" 
                               class="form-control @error('full_name') is-invalid @enderror" required>
                        @error('full_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Username *</label>
                        <input type="text" name="username" value="{{ old('username') }}" 
                               class="form-control @error('username') is-invalid @enderror" required>
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" value="{{ old('email') }}" 
                               class="form-control @error('email') is-invalid @enderror" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" 
                               class="form-control @error('phone') is-invalid @enderror">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Photo</label>
                        <input type="file" name="photo" accept="image/*" class="form-control @error('photo') is-invalid @enderror">
                        @error('photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Optional. JPG, PNG up to 2MB.</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Password *</label>
                        <input type="password" name="password" 
                               class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Confirm Password *</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control @error('address') is-invalid @enderror" 
                                  rows="2">{{ old('address') }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-12">
                    <h5 class="mb-3 mt-2">Organization Details</h5>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Factory</label>
                        <select name="factory_id" class="form-control @error('factory_id') is-invalid @enderror" id="factory-select">
                            <option value="">Select Factory</option>
                            @foreach($factories as $factory)
                                <option value="{{ $factory->id }}" {{ old('factory_id') == $factory->id ? 'selected' : '' }}>
                                    {{ $factory->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('factory_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Location</label>
                        <select name="location_id" class="form-control @error('location_id') is-invalid @enderror" id="location-select" disabled>
                            <option value="">Select Location</option>
                        </select>
                        @error('location_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Department</label>
                        <select name="department_id" class="form-control @error('department_id') is-invalid @enderror" id="department-select" disabled>
                            <option value="">Select Department</option>
                        </select>
                        @error('department_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Designation</label>
                        <select name="designation_id" class="form-control @error('designation_id') is-invalid @enderror" id="designation-select" disabled>
                            <option value="">Select Designation</option>
                        </select>
                        @error('designation_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-12">
                    <h5 class="mb-3 mt-2">Roles & Permissions</h5>
                </div>

                <div class="col-md-12">
                    <div class="mb-3">
                        <label class="form-label">Assign Roles</label>
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    @foreach($roles as $role)
                                    <div class="col-md-3">
                                        <div class="form-check mb-2">
                                            <input type="checkbox" class="form-check-input" 
                                                   name="roles[]" value="{{ $role->id }}" 
                                                   id="role_{{ $role->id }}">
                                            <label class="form-check-label" for="role_{{ $role->id }}">
                                                {{ $role->name }}
                                            </label>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" class="form-check-input @error('is_active') is-invalid @enderror" 
                                   name="is_active" id="is_active" value="1" {{ old('is_active', '1') == '1' ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Active</label>
                            @error('is_active')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Create User</button>
                <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    console.log('User create form initialized');
    
    var hasSelect2 = (typeof $.fn.select2 !== 'undefined');
    console.log('Select2 available:', hasSelect2);
    
    if (hasSelect2) {
        $('#factory-select').select2({ placeholder: 'Select Factory', allowClear: true });
        $('#location-select').select2({ placeholder: 'Select Location', allowClear: true });
        $('#department-select').select2({ placeholder: 'Select Department', allowClear: true });
        $('#designation-select').select2({ placeholder: 'Select Designation', allowClear: true });
    }

    // Load cascading data if values are already selected (on validation error)
    var oldFactoryId = '{{ old("factory_id") }}';
    var oldLocationId = '{{ old("location_id") }}';
    var oldDepartmentId = '{{ old("department_id") }}';
    
    if(oldFactoryId) {
        loadLocations(oldFactoryId, oldLocationId);
    }
    
    if(oldLocationId) {
        setTimeout(function() {
            loadDepartments(oldLocationId, oldDepartmentId);
        }, 500);
    }
    
    if(oldDepartmentId) {
        setTimeout(function() {
            loadDesignations(oldDepartmentId, '{{ old("designation_id") }}');
        }, 1000);
    }

    // Factory change event
    $('#factory-select').on('change', function() {
        var factoryId = $(this).val();
        if(factoryId) {
            loadLocations(factoryId);
            $('#department-select').prop('disabled', true).empty().append('<option value="">Select Department</option>');
            $('#designation-select').prop('disabled', true).empty().append('<option value="">Select Designation</option>');
        } else {
            $('#location-select').prop('disabled', true).empty().append('<option value="">Select Location</option>');
            $('#department-select').prop('disabled', true).empty().append('<option value="">Select Department</option>');
            $('#designation-select').prop('disabled', true).empty().append('<option value="">Select Designation</option>');
        }
    });

    // Location change event
    $('#location-select').on('change', function() {
        var locationId = $(this).val();
        if(locationId) {
            loadDepartments(locationId);
            $('#designation-select').prop('disabled', true).empty().append('<option value="">Select Designation</option>');
        } else {
            $('#department-select').prop('disabled', true).empty().append('<option value="">Select Department</option>');
            $('#designation-select').prop('disabled', true).empty().append('<option value="">Select Designation</option>');
        }
    });

    // Department change event
    $('#department-select').on('change', function() {
        var departmentId = $(this).val();
        if(departmentId) {
            loadDesignations(departmentId);
        } else {
            $('#designation-select').prop('disabled', true).empty().append('<option value="">Select Designation</option>');
        }
    });

    // Load locations
    function loadLocations(factoryId, selectedLocationId = null) {
        $('#location-select').prop('disabled', true).empty().append('<option value="">Loading...</option>');
        
        $.ajax({
            url: "{{ url('apps/system/api/locations') }}/" + factoryId,
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                $('#location-select').empty().append('<option value="">Select Location</option>');
                if(data && data.length > 0) {
                    $.each(data, function(key, value) {
                        var selected = (selectedLocationId && selectedLocationId == value.id) ? 'selected' : '';
                        $('#location-select').append('<option value="' + value.id + '" ' + selected + '>' + value.name + '</option>');
                    });
                    $('#location-select').prop('disabled', false);
                } else {
                    $('#location-select').append('<option value="">No locations found</option>');
                }
                if (hasSelect2) { $('#location-select').trigger('change'); }
            },
            error: function(xhr, status, error) {
                console.error('Error loading locations:', error);
                $('#location-select').empty().append('<option value="">Error loading locations</option>');
            }
        });
    }

    // Load departments
    function loadDepartments(locationId, selectedDepartmentId = null) {
        $('#department-select').prop('disabled', true).empty().append('<option value="">Loading...</option>');
        
        $.ajax({
            url: "{{ url('apps/system/api/departments') }}/" + locationId,
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                $('#department-select').empty().append('<option value="">Select Department</option>');
                if(data && data.length > 0) {
                    $.each(data, function(key, value) {
                        var selected = (selectedDepartmentId && selectedDepartmentId == value.id) ? 'selected' : '';
                        $('#department-select').append('<option value="' + value.id + '" ' + selected + '>' + value.name + '</option>');
                    });
                    $('#department-select').prop('disabled', false);
                } else {
                    $('#department-select').append('<option value="">No departments found</option>');
                }
                if (hasSelect2) { $('#department-select').trigger('change'); }
            },
            error: function(xhr, status, error) {
                console.error('Error loading departments:', error);
                $('#department-select').empty().append('<option value="">Error loading departments</option>');
            }
        });
    }

    // Load designations
    function loadDesignations(departmentId, selectedDesignationId = null) {
        $('#designation-select').prop('disabled', true).empty().append('<option value="">Loading...</option>');
        
        $.ajax({
            url: "{{ url('apps/system/api/designations') }}/" + departmentId,
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                $('#designation-select').empty().append('<option value="">Select Designation</option>');
                if(data && data.length > 0) {
                    $.each(data, function(key, value) {
                        var selected = (selectedDesignationId && selectedDesignationId == value.id) ? 'selected' : '';
                        $('#designation-select').append('<option value="' + value.id + '" ' + selected + '>' + value.name + '</option>');
                    });
                    $('#designation-select').prop('disabled', false);
                } else {
                    $('#designation-select').append('<option value="">No designations found</option>');
                }
                if (hasSelect2) { $('#designation-select').trigger('change'); }
            },
            error: function(xhr, status, error) {
                console.error('Error loading designations:', error);
                $('#designation-select').empty().append('<option value="">Error loading designations</option>');
            }
        });
    }
});
</script>
@endsection
