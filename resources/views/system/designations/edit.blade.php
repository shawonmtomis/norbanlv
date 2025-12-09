@extends('layouts.vertical', ['title' => 'Edit Designation'])

@section('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" type="text/css" />
@endsection

@section('content')

@include('layouts.partials/page-title', ['subtitle' => 'System', 'title' => 'Edit Designation'])

<div class="card">
    <div class="card-body">
        <form action="{{ route('system.designations.update', $designation) }}" method="post">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Factory *</label>
                        <select name="factory_id" class="form-control @error('factory_id') is-invalid @enderror" required id="factory-select">
                            <option value="">Select Factory</option>
                            @foreach($factories as $factory)
                                <option value="{{ $factory->id }}" {{ old('factory_id', $designation->department->location->factory_id) == $factory->id ? 'selected' : '' }}>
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
                        <label class="form-label">Location *</label>
                        <select name="location_id" class="form-control @error('location_id') is-invalid @enderror" required id="location-select">
                            <option value="">Select Location</option>
                            @foreach($locations as $location)
                                <option value="{{ $location->id }}" {{ old('location_id', $designation->department->location_id) == $location->id ? 'selected' : '' }}>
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
                        <label class="form-label">Department *</label>
                        <select name="department_id" class="form-control @error('department_id') is-invalid @enderror" required id="department-select">
                            <option value="">Select Department</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}" {{ old('department_id', $designation->department_id) == $department->id ? 'selected' : '' }}>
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
                        <label class="form-label">Name *</label>
                        <input type="text" name="name" value="{{ old('name', $designation->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Level</label>
                        <input type="text" name="level" value="{{ old('level', $designation->level) }}" class="form-control @error('level') is-invalid @enderror">
                        @error('level')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" class="form-check-input @error('is_active') is-invalid @enderror" name="is_active" id="is_active" value="1" {{ old('is_active', $designation->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Active</label>
                            @error('is_active')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Update Designation</button>
                <a href="{{ route('system.designations.index') }}" class="btn btn-secondary">Cancel</a>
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
    console.log('Designations edit - Select2 available:', hasSelect2);
    if (hasSelect2) {
        $('#factory-select').select2();
        $('#location-select').select2();
        $('#department-select').select2();
    } else {
        console.warn('Select2 not available - using native selects');
    }

    $('#factory-select').on('change', function() {
        var factoryId = $(this).val();
        if(factoryId) {
            loadLocations(factoryId);
            $('#department-select').empty();
            $('#department-select').append('<option value="">Select Department</option>');
        } else {
            $('#location-select').empty();
            $('#location-select').append('<option value="">Select Location</option>');
            $('#department-select').empty();
            $('#department-select').append('<option value="">Select Department</option>');
        }
    });

    $('#location-select').on('change', function() {
        var locationId = $(this).val();
        if(locationId) {
            loadDepartments(locationId);
        } else {
            $('#department-select').empty();
            $('#department-select').append('<option value="">Select Department</option>');
        }
    });

    function loadLocations(factoryId, selectedLocationId = null) {
        $.get("{{ url('apps/system/api/locations') }}/" + factoryId, function(data) {
            $('#location-select').empty();
            $('#location-select').append('<option value="">Select Location</option>');
            $.each(data, function(key, value) {
                var selected = selectedLocationId == value.id ? 'selected' : '';
                $('#location-select').append('<option value="' + value.id + '" ' + selected + '>' + value.name + '</option>');
            });
            if (hasSelect2) { $('#location-select').trigger('change'); }
        });
    }

    function loadDepartments(locationId, selectedDepartmentId = null) {
        $.get("{{ url('apps/system/api/departments') }}/" + locationId, function(data) {
            $('#department-select').empty();
            $('#department-select').append('<option value="">Select Department</option>');
            $.each(data, function(key, value) {
                var selected = selectedDepartmentId == value.id ? 'selected' : '';
                $('#department-select').append('<option value="' + value.id + '" ' + selected + '>' + value.name + '</option>');
            });
            if (hasSelect2) { $('#department-select').trigger('change'); }
        });
    }
});
</script>
@endsection
