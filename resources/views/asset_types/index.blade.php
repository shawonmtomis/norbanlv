@extends('layouts.vertical', ['title' => 'Asset Types'])

@section('content')
@include('layouts.partials.page-title', ['subtitle' => 'Asset Management', 'title' => 'Asset Types'])

@if(session('ok'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('ok') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Asset Types</h4>
                <a href="{{ route('asset-types.create') }}" class="btn btn-primary">
                    <i class="ti ti-plus me-1"></i> Add Type
                </a>
            </div>
            <div class="card-body p-0">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Name</th>
                <th>Description</th>
                <th>Useful Life (months)</th>
                <th>Warranty (months)</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($types as $type)
                <tr>
                    <td>{{ $type->name }}</td>
                    <td>{{ $type->description }}</td>
                    <td>{{ $type->useful_life_months }}</td>
                    <td>{{ $type->warranty_months }}</td>
                    <td>{!! $type->active ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-secondary">No</span>' !!}</td>
                    <td>
                        <a href="{{ route('asset-types.edit', $type) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                        <form action="{{ route('asset-types.destroy', $type) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $types->links() }}
</div>
@endsection