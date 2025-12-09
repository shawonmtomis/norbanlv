@extends('layouts.vertical', ['title' => 'Edit Department'])

@section('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endsection

@section('content')
@include('layouts.partials/page-title', ['subtitle' => 'System', 'title' => 'Edit Department'])

<div class="card">
    <div class="card-body">
        <form action="{{ route('system.depts.update', $dept) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label class="form-label">Buyer *</label>
                <select name="buyer_id" id="buyer_id" class="form-select @error('buyer_id') is-invalid @enderror" required>
                    <option value="">Select Buyer</option>
                    @foreach($buyers as $buyer)
                        <option value="{{ $buyer->id }}" {{ old('buyer_id', $dept->buyer_id) == $buyer->id ? 'selected' : '' }}>
                            {{ $buyer->name }}
                        </option>
                    @endforeach
                </select>
                @error('buyer_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Brand *</label>
                <select name="brand_id" id="brand_id" class="form-select @error('brand_id') is-invalid @enderror" required>
                    <option value="">Select Brand</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" {{ old('brand_id', $dept->brand_id) == $brand->id ? 'selected' : '' }}>
                            {{ $brand->name }}
                        </option>
                    @endforeach
                </select>
                @error('brand_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Name *</label>
                <input type="text" name="name" value="{{ old('name', $dept->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Merchandiser</label>
                <input type="text" name="merchandiser" value="{{ old('merchandiser', $dept->merchandiser) }}" class="form-control @error('merchandiser') is-invalid @enderror">
                @error('merchandiser')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3">{{ old('description', $dept->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $dept->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Active</label>
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('system.depts.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    if (typeof $.fn.select2 !== 'undefined') {
        $('#buyer_id').select2({
            placeholder: 'Select Buyer',
            allowClear: true
        });
        
        $('#brand_id').select2({
            placeholder: 'Select Brand',
            allowClear: true
        });
    }

    // Cascading: Load brands when buyer changes
    $('#buyer_id').on('change', function() {
        var buyerId = $(this).val();
        var brandSelect = $('#brand_id');
        var currentBrandId = '{{ old('brand_id', $dept->brand_id) }}';

        brandSelect.html('<option value="">Select Brand</option>');
        brandSelect.prop('disabled', true);

        if (buyerId) {
            $.ajax({
                url: '/apps/system/api/brands/' + buyerId,
                type: 'GET',
                success: function(data) {
                    $.each(data, function(key, brand) {
                        var selected = (brand.id == currentBrandId) ? 'selected' : '';
                        brandSelect.append('<option value="' + brand.id + '" ' + selected + '>' + brand.name + '</option>');
                    });
                    brandSelect.prop('disabled', false);
                }
            });
        }
    });
});
</script>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4">Edit Department</h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('system.depts.update', $dept) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="buyer_id">Buyer <span class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <select class="form-select @error('buyer_id') is-invalid @enderror" id="buyer_id" name="buyer_id" required>
                            <option value="">Select Buyer</option>
                            @foreach($buyers as $buyer)
                                <option value="{{ $buyer->id }}" {{ old('buyer_id', $dept->buyer_id) == $buyer->id ? 'selected' : '' }}>
                                    {{ $buyer->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('buyer_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="brand_id">Brand <span class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <select class="form-select @error('brand_id') is-invalid @enderror" id="brand_id" name="brand_id" required>
                            <option value="">Select Brand</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" {{ old('brand_id', $dept->brand_id) == $brand->id ? 'selected' : '' }}>
                                    {{ $brand->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('brand_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="name">Name <span class="text-danger">*</span></label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $dept->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="merchandiser">Merchandiser</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control @error('merchandiser') is-invalid @enderror" id="merchandiser" name="merchandiser" value="{{ old('merchandiser', $dept->merchandiser) }}">
                        @error('merchandiser')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="description">Description</label>
                    <div class="col-sm-10">
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', $dept->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="is_active">Status</label>
                    <div class="col-sm-10">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $dept->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Active</label>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-10 offset-sm-2">
                        <button type="submit" class="btn btn-primary me-2">Update</button>
                        <a href="{{ route('system.depts.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
$(document).ready(function() {
    if (typeof $.fn.select2 !== 'undefined') {
        $('#buyer_id').select2({
            placeholder: 'Select Buyer',
            allowClear: true
        });
        
        $('#brand_id').select2({
            placeholder: 'Select Brand',
            allowClear: true
        });
    }

    // Cascading: Load brands when buyer changes
    $('#buyer_id').on('change', function() {
        var buyerId = $(this).val();
        var brandSelect = $('#brand_id');
        var currentBrandId = '{{ old('brand_id', $dept->brand_id) }}';

        brandSelect.html('<option value="">Select Brand</option>');
        brandSelect.prop('disabled', true);

        if (buyerId) {
            $.ajax({
                url: '/apps/system/api/brands/' + buyerId,
                type: 'GET',
                success: function(data) {
                    $.each(data, function(key, brand) {
                        var selected = (brand.id == currentBrandId) ? 'selected' : '';
                        brandSelect.append('<option value="' + brand.id + '" ' + selected + '>' + brand.name + '</option>');
                    });
                    brandSelect.prop('disabled', false);
                }
            });
        }
    });
});
</script>
@endsection
