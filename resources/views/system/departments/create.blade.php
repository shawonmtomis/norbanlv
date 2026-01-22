@extends('layouts.vertical', ['title' => 'Department Details'])

@section('content')

@include('system.departments.form')


@include('layouts.partials/page-title', ['subtitle' => 'System', 'title' => 'Create Department'])

<div class="card">
    <div class="card-body">
        <form action="{{ route('system.departments.store') }}" method="post">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Factory *</label>
                        <select name="factory_id" class="form-control @error('factory_id') is-invalid @enderror" required id="factory-select">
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
                        <label class="form-label">Location *</label>
                        <select name="location_id" class="form-control @error('location_id') is-invalid @enderror" required id="location-select" disabled>
                            <option value="">Select Location</option>
                        </select>
                        @error('location_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-12">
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
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Create Department</button>
                <a href="{{ route('system.departments.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    console.log('Department create form initialized');
    console.log('jQuery version:', $.fn.jquery);
    console.log('Select2 available:', typeof $.fn.select2 !== 'undefined');

    // Initialize Select2 if available; otherwise, use native selects
    var hasSelect2 = (typeof $.fn.select2 !== 'undefined');
    console.log('Select2 available:', hasSelect2);
    if (hasSelect2) {
        $('#factory-select').select2({ placeholder: 'Select Factory', allowClear: true });
        $('#location-select').select2({ placeholder: 'Select Location', allowClear: true });
    } else {
        console.warn('Select2 not available - using native select elements');
    }

    // Load locations if factory is already selected (on validation error)
    var oldFactoryId = '{{ old("factory_id") }}';
    var oldLocationId = '{{ old("location_id") }}';

    if(oldFactoryId) {
        console.log('Loading locations for factory:', oldFactoryId);
        loadLocations(oldFactoryId, oldLocationId);
    }

    // Factory change event
    $('#factory-select').on('change', function() {
        var factoryId = $(this).val();
        console.log('Factory selected:', factoryId);

        if(factoryId) {
            loadLocations(factoryId);
        } else {
            $('#location-select').prop('disabled', true);
            $('#location-select').empty();
            $('#location-select').append('<option value="">Select Location</option>');
            $('#location-select').trigger('change');
        }
    });

    // Load locations function
    function loadLocations(factoryId, selectedLocationId = null) {
        console.log('loadLocations called with factoryId:', factoryId, 'selectedLocationId:', selectedLocationId);

    $('#location-select').prop('disabled', true);
        $('#location-select').empty();
        $('#location-select').append('<option value="">Loading...</option>');

        $.ajax({
            url: "{{ url('apps/system/api/locations') }}/" + factoryId,
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                console.log('Locations loaded:', data);
                $('#location-select').empty();
                $('#location-select').append('<option value="">Select Location</option>');

                if(data && data.length > 0) {
                    $.each(data, function(key, value) {
                        var selected = (selectedLocationId && selectedLocationId == value.id) ? 'selected' : '';
                        $('#location-select').append('<option value="' + value.id + '" ' + selected + '>' + value.name + '</option>');
                    });
                    $('#location-select').prop('disabled', false);
                    console.log('Locations dropdown enabled with', data.length, 'options');
                } else {
                    $('#location-select').append('<option value="">No locations found</option>');
                    console.warn('No locations found for factory:', factoryId);
                }
                if (hasSelect2) { $('#location-select').trigger('change'); }
            },
            error: function(xhr, status, error) {
                console.error('Error loading locations:', error);
                console.error('Response:', xhr.responseText);
                console.error('Status:', status);
                console.error('XHR:', xhr);
                $('#location-select').empty();
                $('#location-select').append('<option value="">Error loading locations</option>');
                alert('Error loading locations. Please check console for details.');
            }
        });
    }
});
</script>
@endsection
