@extends('layouts.vertical', ['title' => 'Designation Details'])

@section('content')
@include('layouts.partials/page-title', ['subtitle' => 'System', 'title' => 'Designation Details'])

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="card-title">Designation Information</h4>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('system.designations.edit', $designation) }}" class="btn btn-primary me-2">
                            <i class="ti ti-edit me-1"></i>Edit Designation
                        </a>
                        <a href="{{ route('system.designations.index') }}" class="btn btn-secondary">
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
                                <td>{{ $designation->department->location->factory->name }}</td>
                            </tr>
                            <tr>
                                <th>Location</th>
                                <td>{{ $designation->department->location->name }}</td>
                            </tr>
                            <tr>
                                <th>Department</th>
                                <td>{{ $designation->department->name }}</td>
                            </tr>
                            <tr>
                                <th>Designation Name</th>
                                <td>{{ $designation->name }}</td>
                            </tr>
                            @if($designation->level)
                            <tr>
                                <th>Level</th>
                                <td>{{ $designation->level }}</td>
                            </tr>
                            @endif
                            <tr>
                                <th>Status</th>
                                <td>
                                    <span class="badge bg-{{ $designation->is_active ? 'success' : 'danger' }}">
                                        {{ $designation->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                @if($designation->employees_count > 0)
                <div class="row mt-4">
                    <div class="col-12">
                        <h5>Employees with this Designation</h5>
                        <div class="text-muted">
                            Total: {{ $designation->employees_count }} employee(s)
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
