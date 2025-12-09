@extends('layouts.vertical', ['title' => 'Edit Factory'])

@section('content')

@include('layouts.partials/page-title', ['subtitle' => 'System', 'title' => 'Edit Factory'])

<div class="card">
    <div class="card-body">
        <form action="{{ route('system.factories.update', $factory->id) }}" method="post">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Name *</label>
                <input type="text" name="name" value="{{ old('name', $factory->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Code *</label>
                <input type="text" name="code" value="{{ old('code', $factory->code) }}" class="form-control @error('code') is-invalid @enderror" required>
                @error('code')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror">{{ old('description', $factory->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <div class="form-check">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" class="form-check-input @error('is_active') is-invalid @enderror" name="is_active" id="is_active" value="1" {{ old('is_active', $factory->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Active</label>
                    @error('is_active')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-sm">Update Factory</button>
        </form>
    </div>
</div>

@endsection
