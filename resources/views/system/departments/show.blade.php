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
                        <a href="{{ route('system.departments.edit', $department) }}" class="btn btn-primary me-2">
                            <i class="ti ti-edit me-1"></i>Edit Department
                        </a>
                        <a href="{{ route('system.departments.index') }}" class="btn btn-secondary">
                            <i class="ti ti-arrow-left me-1"></i>Back to List
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-sm table-bordered">
                            <tr>
                                <th width="30%">Factory</th>
                                <td>{{ $department->location->factory->name }}</td>
                            </tr>
                            <tr>
                                <th>Location</th>
                                <td>{{ $department->location->name }}</td>
                            </tr>
                            <tr>
                                <th>Department Name</th>
                                <td>{{ $department->name }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    <span class="badge bg-{{ $department->is_active ? 'success' : 'danger' }}">
                                        {{ $department->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Description</th>
                                <td>{{ $department->description ?? 'No description available' }}</td>
                            </tr>
                            <tr>
                                <th>Created Date</th>
                                <td>{{ $department->created_at->format('d M Y, h:i A') }}</td>
                            </tr>
                            <tr>
                                <th>Last Updated</th>
                                <td>{{ $department->updated_at->format('d M Y, h:i A') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <div class="border rounded p-3">
                            <h6 class="text-muted mb-3">Department Statistics</h6>
                            <div class="row">
                                <div class="col-6">
                                    <div class="text-center">
                                        <h4 class="text-primary mb-1">{{ $department->designations->count() }}</h4>
                                        <p class="text-muted mb-0">Designations</p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="text-center">
                                        <h4 class="text-success mb-1">{{ $department->designations->where('is_active', 1)->count() }}</h4>
                                        <p class="text-muted mb-0">Active</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @if($department->designations->isNotEmpty())
                <div class="row mt-4">
                    <div class="col-12">
                        <h5>Designations in this Department</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Level</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($department->designations as $designation)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $designation->name }}</td>
                                        <td>{{ $designation->level ?? '-' }}</td>
                                        <td>
                                            <span class="badge bg-{{ $designation->is_active ? 'success' : 'danger' }}">
                                                {{ $designation->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('system.designations.show', $designation) }}" class="btn btn-info btn-sm" title="View">
                                                <i class="ti ti-eye"></i>
                                            </a>
                                            <a href="{{ route('system.designations.edit', $designation) }}" class="btn btn-primary btn-sm" title="Edit">
                                                <i class="ti ti-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
