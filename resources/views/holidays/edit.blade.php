@extends('layouts.vertical', ['title' => 'Edit Holiday'])
@section('content')
<div class="container">
    <h2>Edit Holiday</h2>
    <form method="POST" action="{{ route('holidays.update', $holiday) }}">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Date</label>
            <input type="date" name="date" class="form-control" value="{{ $holiday->date->format('Y-m-d') }}" required>
        </div>
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ $holiday->name }}" required>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="is_active" class="form-select">
                <option value="1" {{ $holiday->is_active ? 'selected' : '' }}>Active</option>
                <option value="0" {{ !$holiday->is_active ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('holidays.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
