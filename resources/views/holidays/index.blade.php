@extends('layouts.vertical', ['title' => 'Holiday Setup'])
@section('content')
<div class="container">
    <h2>Holiday List</h2>
    <a href="{{ route('holidays.create') }}" class="btn btn-primary mb-2">Add Holiday</a>
    <table class="table table-bordered">
        <thead><tr><th>Date</th><th>Name</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        @foreach($holidays as $holiday)
            <tr>
                <td>{{ $holiday->date->format('Y-m-d') }}</td>
                <td>{{ $holiday->name }}</td>
                <td>{{ $holiday->is_active ? 'Active' : 'Inactive' }}</td>
                <td>
                    <a href="{{ route('holidays.edit', $holiday) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form method="POST" action="{{ route('holidays.destroy', $holiday) }}" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
