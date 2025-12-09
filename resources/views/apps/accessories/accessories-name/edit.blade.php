@php
    define('TITLE', 'Edit Accessories Name');
    define('PAGE_TITLE', 'Edit Accessories Name');
@endphp

@extends('layouts.vertical', ['title' => TITLE])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Accessories', 'title' => PAGE_TITLE])

    <div class="row justify-content-center">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title">{{ PAGE_TITLE }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('accessories.accessories-name.update', $accessoriesName) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="accessories_item_id" class="form-label">Accessories Item <span class="text-danger">*</span></label>
                            <select class="form-select @error('accessories_item_id') is-invalid @enderror" id="accessories_item_id" name="accessories_item_id" required>
                                <option value="">Select Accessories Item</option>
                                @foreach($accessoriesItems as $item)
                                    <option value="{{ $item->id }}" {{ old('accessories_item_id', $accessoriesName->accessories_item_id) == $item->id ? 'selected' : '' }}>{{ $item->name }}</option>
                                @endforeach
                            </select>
                            @error('accessories_item_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $accessoriesName->name) }}" 
                                   placeholder="Enter accessories name"
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="3" 
                                      placeholder="Enter description (optional)">{{ old('description', $accessoriesName->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox" 
                                       class="form-check-input" 
                                       id="is_active" 
                                       name="is_active" 
                                       value="1" 
                                       {{ old('is_active', $accessoriesName->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    Active Status
                                </label>
                            </div>
                        </div>

                        <div class="text-end">
                            <a href="{{ route('accessories.accessories-name.index') }}" class="btn btn-secondary me-2">
                                <i class="ri-arrow-left-line me-1"></i>Back
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line me-1"></i>Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection