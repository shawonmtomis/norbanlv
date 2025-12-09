@extends('layouts.vertical', ['title' => 'Create Designation'])

@section('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" type="text/css" />
@endsection

@section('content')

@include('layouts.partials/page-title', ['subtitle' => 'System', 'title' => 'Create Designation'])

<div class="card">
    <div class="card-body">
        <form action="{{ route('system.designations.store') }}" method="post">
            @csrf
            <div class="mb-3">
                <label class="form-label">Factory</label>
                <select name="factory_id" class="form-control" required id="factory-select">
                    <option value="">Select Factory</option>
                    @foreach($factories as $factory)
                        <option value="{{ $factory->id }}">{{ $factory->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Location</label>
                <select name="location_id" class="form-control" required id="location-select" disabled>
                    <option value="">Select Location</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Department</label>
                <select name="department_id" class="form-control" required id="department-select" disabled>
                    <option value="">Select Department</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Level</label>
                <input type="text" name="level" class="form-control">
            </div>
            <div class="mb-3">
                <div class="form-check">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" class="form-check-input @error('is_active') is-invalid @enderror" name="is_active" id="is_active" value="1" {{ old('is_active', '1') == '1' ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Active</label>
                    @error('is_active')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Create Designation</button>
            <a href="{{ route('system.designations.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    var hasSelect2 = (typeof $.fn.select2 !== 'undefined');
    console.log('Designations create - Select2 available:', hasSelect2);
    if (hasSelect2) {
        $('#factory-select').select2();
        $('#location-select').select2();
        $('#department-select').select2();
    } else {
        console.warn('Select2 not available - using native selects');
    }

    // Load locations and departments if values are already selected (on validation error)
    @if(old('factory_id'))
        loadLocations({{ old('factory_id') }}, {{ old('location_id') ?? 'null' }});
    @endif

    @if(old('location_id'))
        setTimeout(function() {
            loadDepartments({{ old('location_id') }}, {{ old('department_id') ?? 'null' }});
        }, 500);
    @endif

    $('#factory-select').on('change', function() {
        var factoryId = $(this).val();
        if(factoryId) {
            loadLocations(factoryId);
            $('#department-select').prop('disabled', true);
            $('#department-select').empty();
            $('#department-select').append('<option value="">Select Department</option>');
        } else {
            $('#location-select').prop('disabled', true);
            $('#location-select').empty();
            $('#location-select').append('<option value="">Select Location</option>');
            $('#department-select').prop('disabled', true);
            $('#department-select').empty();
            $('#department-select').append('<option value="">Select Department</option>');
        }
    });

    $('#location-select').on('change', function() {
        var locationId = $(this).val();
        if(locationId) {
            loadDepartments(locationId);
        } else {
            $('#department-select').prop('disabled', true);
            $('#department-select').empty();
            $('#department-select').append('<option value="">Select Department</option>');
        }
    });

    function loadLocations(factoryId, selectedLocationId = null) {
        $('#location-select').prop('disabled', false);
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
        $('#department-select').prop('disabled', false);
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
