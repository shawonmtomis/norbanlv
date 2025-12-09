@extends('layouts.vertical', ['title' => 'Edit Item'])

@section('content')
@include('layouts.partials/page-title', ['subtitle' => 'Style', 'title' => 'Edit Item'])

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="card-title">Edit Item</h4>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('style.items.index') }}" class="btn btn-secondary">
                            <i class="ti ti-arrow-left me-1"></i>Back to List
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('style.items.update', $item) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="image" class="form-label">Image</label>
                        @if(isset($item) && !empty($item->image))
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name ?? '' }}" style="width: 150px; height: 150px; object-fit: cover;" class="img-thumbnail">
                            </div>
                        @endif
                        <input type="file" class="form-control @error('image') is-invalid @enderror" 
                               id="image" name="image" accept="image/*">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Supported formats: JPEG, PNG, JPG, GIF (Max: 2MB). Leave empty to keep current image.</small>
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                           <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name', $item->name ?? '') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="3">{{ old('description', $item->description ?? '') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_active" 
                                name="is_active" value="1" {{ old('is_active', isset($item) && $item->is_active ? 'checked' : '') }}>
                            <label class="form-check-label" for="is_active">Active</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="ti ti-check me-1"></i>Update Item
                    </button>
                    <a href="{{ route('style.items.index') }}" class="btn btn-secondary">
                        <i class="ti ti-x me-1"></i>Cancel
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
