@extends('layouts.vertical', ['title' => 'Edit User'])

@section('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" type="text/css" />
@endsection

@section('content')

@include('layouts.partials/page-title', ['subtitle' => 'Users', 'title' => 'Edit User'])

<div class="card">
    <div class="card-body">
        <form action="{{ route('users.update', $user) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Employee ID *</label>
                        <input type="text" name="emp_id" value="{{ old('emp_id', $user->emp_id) }}" 
                               class="form-control @error('emp_id') is-invalid @enderror" required>
                        @error('emp_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Full Name *</label>
                        <input type="text" name="full_name" value="{{ old('full_name', $user->full_name) }}" 
                               class="form-control @error('full_name') is-invalid @enderror" required>
                        @error('full_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Username *</label>
                        <input type="text" name="username" value="{{ old('username', $user->username) }}" 
                               class="form-control @error('username') is-invalid @enderror" required>
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" 
                               class="form-control @error('email') is-invalid @enderror" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" 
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
                        <small class="text-muted d-block mb-2">Upload to replace current. JPG/PNG up to 2MB.</small>
                        <div>
                            <img src="{{ $user->photo_url }}" alt="Current Photo" class="rounded-circle" style="width:60px;height:60px;object-fit:cover;">
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Password <small class="text-muted">(Leave blank to keep current)</small></label>
                        <input type="password" name="password" 
                               class="form-control @error('password') is-invalid @enderror">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control @error('address') is-invalid @enderror" 
                                  rows="2">{{ old('address', $user->address) }}</textarea>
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
                                <option value="{{ $factory->id }}" {{ old('factory_id', $user->factory_id) == $factory->id ? 'selected' : '' }}>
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
                        <select name="location_id" class="form-control @error('location_id') is-invalid @enderror" id="location-select">
                            <option value="">Select Location</option>
                            @foreach($locations as $location)
                                <option value="{{ $location->id }}" {{ old('location_id', $user->location_id) == $location->id ? 'selected' : '' }}>
                                    {{ $location->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('location_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Department</label>
                        <select name="department_id" class="form-control @error('department_id') is-invalid @enderror" id="department-select">
                            <option value="">Select Department</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}" {{ old('department_id', $user->department_id) == $department->id ? 'selected' : '' }}>
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('department_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Designation</label>
                        <select name="designation_id" class="form-control @error('designation_id') is-invalid @enderror" id="designation-select">
                            <option value="">Select Designation</option>
                            @foreach($designations as $designation)
                                <option value="{{ $designation->id }}" {{ old('designation_id', $user->designation_id) == $designation->id ? 'selected' : '' }}>
                                    {{ $designation->name }}
                                </option>
                            @endforeach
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
                                                   id="role_{{ $role->id }}"
                                                   {{ $user->roles->contains('id', $role->id) ? 'checked' : '' }}>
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
                                   name="is_active" id="is_active" value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Active</label>
                            @error('is_active')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Update User</button>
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
    var hasSelect2 = (typeof $.fn.select2 !== 'undefined');
    console.log('User edit - Select2 available:', hasSelect2);
    
    if (hasSelect2) {
        $('#factory-select').select2();
        $('#location-select').select2();
        $('#department-select').select2();
        $('#designation-select').select2();
    }

    $('#factory-select').on('change', function() {
        var factoryId = $(this).val();
        if(factoryId) {
            loadLocations(factoryId);
            $('#department-select').empty().append('<option value="">Select Department</option>');
            $('#designation-select').empty().append('<option value="">Select Designation</option>');
        } else {
            $('#location-select').empty().append('<option value="">Select Location</option>');
            $('#department-select').empty().append('<option value="">Select Department</option>');
            $('#designation-select').empty().append('<option value="">Select Designation</option>');
        }
    });

    $('#location-select').on('change', function() {
        var locationId = $(this).val();
        if(locationId) {
            loadDepartments(locationId);
            $('#designation-select').empty().append('<option value="">Select Designation</option>');
        } else {
            $('#department-select').empty().append('<option value="">Select Department</option>');
            $('#designation-select').empty().append('<option value="">Select Designation</option>');
        }
    });

    $('#department-select').on('change', function() {
        var departmentId = $(this).val();
        if(departmentId) {
            loadDesignations(departmentId);
        } else {
            $('#designation-select').empty().append('<option value="">Select Designation</option>');
        }
    });

    function loadLocations(factoryId, selectedLocationId = null) {
        $.get("{{ url('apps/system/api/locations') }}/" + factoryId, function(data) {
            $('#location-select').empty().append('<option value="">Select Location</option>');
            $.each(data, function(key, value) {
                var selected = selectedLocationId == value.id ? 'selected' : '';
                $('#location-select').append('<option value="' + value.id + '" ' + selected + '>' + value.name + '</option>');
            });
            if (hasSelect2) { $('#location-select').trigger('change'); }
        });
    }

    function loadDepartments(locationId, selectedDepartmentId = null) {
        $.get("{{ url('apps/system/api/departments') }}/" + locationId, function(data) {
            $('#department-select').empty().append('<option value="">Select Department</option>');
            $.each(data, function(key, value) {
                var selected = selectedDepartmentId == value.id ? 'selected' : '';
                $('#department-select').append('<option value="' + value.id + '" ' + selected + '>' + value.name + '</option>');
            });
            if (hasSelect2) { $('#department-select').trigger('change'); }
        });
    }

    function loadDesignations(departmentId, selectedDesignationId = null) {
        $.get("{{ url('apps/system/api/designations') }}/" + departmentId, function(data) {
            $('#designation-select').empty().append('<option value="">Select Designation</option>');
            $.each(data, function(key, value) {
                var selected = selectedDesignationId == value.id ? 'selected' : '';
                $('#designation-select').append('<option value="' + value.id + '" ' + selected + '>' + value.name + '</option>');
            });
            if (hasSelect2) { $('#designation-select').trigger('change'); }
        });
    }
});
</script>
@endsection
