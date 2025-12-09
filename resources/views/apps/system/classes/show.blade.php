@extends('layouts.vertical', ['title' => 'Class Details'])

@section('content')
@include('layouts.partials/page-title', ['subtitle' => 'System', 'title' => 'Class Details'])

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="card-title">Class Information</h4>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('system.classes.edit', $class) }}" class="btn btn-primary me-2">
                            <i class="ti ti-edit me-1"></i>Edit Class
                        </a>
                        <a href="{{ route('system.classes.index') }}" class="btn btn-secondary">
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
                                <th style="width: 150px;">Name</th>
                                <td>{{ $class->name }}</td>
                            </tr>
                            <tr>
                                <th>Description</th>
                                <td>{{ $class->description ?: 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    <span class="badge bg-{{ $class->is_active ? 'success' : 'danger' }}">
                                        {{ $class->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Created At</th>
                                <td>{{ $class->created_at->format('d M Y, h:i A') }}</td>
                            </tr>
                            <tr>
                                <th>Updated At</th>
                                <td>{{ $class->updated_at->format('d M Y, h:i A') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
