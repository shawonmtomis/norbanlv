@extends('layouts.vertical', ['title' => 'Add Holiday'])
@section('content')
<div class="container">
    <h2>Add Holiday</h2>
    <form method="POST" action="{{ route('holidays.store') }}">
        @csrf
        <div class="mb-3">
            <label>Date</label>
            <input type="date" name="date" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Save</button>
        <a href="{{ route('holidays.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
