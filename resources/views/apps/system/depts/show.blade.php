@extends('layouts.vertical', ['title' => 'Department Details'])

@section('content')
@include('layouts.partials/page-title', ['subtitle' => 'System', 'title' => 'Department Details'])

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="card-title">Department Information</h4>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('system.depts.edit', $dept) }}" class="btn btn-primary me-2">
                            <i class="ti ti-edit me-1"></i>Edit Department
                        </a>
                        <a href="{{ route('system.depts.index') }}" class="btn btn-secondary">
                            <i class="ti ti-arrow-left me-1"></i>Back to List
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <th style="width: 150px;">Buyer</th>
                                <td>{{ $dept->buyer->name }}</td>
                            </tr>
                            <tr>
                                <th>Brand</th>
                                <td>{{ $dept->brand->name }}</td>
                            </tr>
                            <tr>
                                <th>Name</th>
                                <td>{{ $dept->name }}</td>
                            </tr>
                            <tr>
                                <th>Merchandiser</th>
                                <td>{{ $dept->merchandiser ?: 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Description</th>
                                <td>{{ $dept->description ?: 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    <span class="badge bg-{{ $dept->is_active ? 'success' : 'danger' }}">
                                        {{ $dept->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Created At</th>
                                <td>{{ $dept->created_at->format('d M Y, h:i A') }}</td>
                            </tr>
                            <tr>
                                <th>Updated At</th>
                                <td>{{ $dept->updated_at->format('d M Y, h:i A') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="py-3 mb-0">Department Details</h4>
        <div>
            <a href="{{ route('system.depts.edit', $dept) }}" class="btn btn-primary me-2">
                <i class="bx bx-edit"></i> Edit
            </a>
            <a href="{{ route('system.depts.index') }}" class="btn btn-outline-secondary">
                <i class="bx bx-arrow-back"></i> Back
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Basic Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-4 fw-semibold">ID:</div>
                        <div class="col-8">{{ $dept->id }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-4 fw-semibold">Buyer:</div>
                        <div class="col-8">{{ $dept->buyer->name }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-4 fw-semibold">Brand:</div>
                        <div class="col-8">{{ $dept->brand->name }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-4 fw-semibold">Name:</div>
                        <div class="col-8">{{ $dept->name }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-4 fw-semibold">Merchandiser:</div>
                        <div class="col-8">{{ $dept->merchandiser ?: 'N/A' }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-4 fw-semibold">Description:</div>
                        <div class="col-8">{{ $dept->description ?: 'N/A' }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-4 fw-semibold">Status:</div>
                        <div class="col-8">
                            <span class="badge bg-{{ $dept->is_active ? 'success' : 'danger' }}">
                                {{ $dept->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-4 fw-semibold">Created At:</div>
                        <div class="col-8">{{ $dept->created_at->format('d M Y, h:i A') }}</div>
                    </div>
                    <div class="row">
                        <div class="col-4 fw-semibold">Updated At:</div>
                        <div class="col-8">{{ $dept->updated_at->format('d M Y, h:i A') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
