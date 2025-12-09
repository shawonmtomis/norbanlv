@extends('layouts.vertical', ['title' => isset($department) ? 'Edit Department' : 'Create Department'])

@section('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" type="text/css" />
@endsection

@section('content')
@include('layouts.partials/page-title', [
    'subtitle' => 'System',
    'title' => isset($department) ? 'Edit Department' : 'Create Department'
])

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col">
                        <h4 class="card-title">{{ isset($department) ? 'Edit Department Details' : 'Create New Department' }}</h4>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('system.departments.index') }}" class="btn btn-secondary">
                            <i class="ti ti-arrow-left me-1"></i>Back to List
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ isset($department) ? route('system.departments.update', $department) : route('system.departments.store') }}" 
                      method="POST" 
                      class="needs-validation" 
                      novalidate>
                    @csrf
                    @if(isset($department))
                        @method('PUT')
                    @endif

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="factory_id" class="form-label">Factory <span class="text-danger">*</span></label>
                            <select class="form-select @error('factory_id') is-invalid @enderror" 
                                    id="factory_id" 
                                    name="factory_id" 
                                    required>
                                <option value="">Select Factory</option>
                                @foreach($factories as $factory)
                                    <option value="{{ $factory->id }}" 
                                            {{ old('factory_id', $department->location->factory_id ?? '') == $factory->id ? 'selected' : '' }}>
                                        {{ $factory->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('factory_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="location_id" class="form-label">Location <span class="text-danger">*</span></label>
                            <select class="form-select @error('location_id') is-invalid @enderror" 
                                    id="location_id" 
                                    name="location_id" 
                                    required>
                                <option value="">Select Location</option>
                                @if(isset($locations))
                                    @foreach($locations as $location)
                                        <option value="{{ $location->id }}" 
                                                {{ old('location_id', $department->location_id ?? '') == $location->id ? 'selected' : '' }}>
                                            {{ $location->name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                            @error('location_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Department Name <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $department->name ?? '') }}" 
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="code" class="form-label">Department Code <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('code') is-invalid @enderror" 
                                   id="code" 
                                   name="code" 
                                   value="{{ old('code', $department->code ?? '') }}" 
                                   required>
                            @error('code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="3">{{ old('description', $department->description ?? '') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="form-check form-switch">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" 
                                       class="form-check-input" 
                                       id="is_active" 
                                       name="is_active" 
                                       value="1"
                                       {{ old('is_active', $department->is_active ?? true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">Active Status</label>
                            </div>
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="ti ti-device-floppy me-1"></i>
                            {{ isset($department) ? 'Update Department' : 'Create Department' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        var hasSelect2 = (typeof $.fn.select2 !== 'undefined');
        console.log('Departments form - Select2 available:', hasSelect2);
        if (hasSelect2) {
            $('#factory_id').select2();
            $('#location_id').select2();
        } else {
            console.warn('Select2 not available - using native selects in Department form');
        }

        // Handle factory change to update locations
        $('#factory_id').on('change', function() {
            var factoryId = $(this).val();
            if (factoryId) {
                $.ajax({
                    url: "{{ url('apps/system/api/locations') }}/" + factoryId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        var locationSelect = $('#location_id');
                        locationSelect.empty();
                        locationSelect.append('<option value="">Select Location</option>');
                        $.each(data, function(key, value) {
                            locationSelect.append('<option value="' + value.id + '">' + value.name + '</option>');
                        });
                        if (hasSelect2) { locationSelect.trigger('change'); }
                    }
                });
            } else {
                $('#location_id').empty().append('<option value="">Select Location</option>');
            }
        });

        // Form validation
        (function() {
            'use strict';
            window.addEventListener('load', function() {
                var forms = document.getElementsByClassName('needs-validation');
                var validation = Array.prototype.filter.call(forms, function(form) {
                    form.addEventListener('submit', function(event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })();
    });
</script>
@endsection