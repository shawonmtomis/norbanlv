@extends('layouts.vertical', ['title' => 'Permission Details'])

@section('content')

@include('layouts.partials/page-title', ['subtitle' => 'Access Control', 'title' => 'Permission Details'])

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col">
                        <h4 class="card-title">{{ $permission->name }}</h4>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('permissions.edit', $permission) }}" class="btn btn-primary">
                            <i class="ti ti-edit me-1"></i>Edit
                        </a>
                        <a href="{{ route('permissions.index') }}" class="btn btn-secondary">
                            <i class="ti ti-arrow-left me-1"></i>Back
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <h5>Permission Information</h5>
                    <table class="table table-borderless">
                        <tr>
                            <th width="200">Name:</th>
                            <td>{{ $permission->name }}</td>
                        </tr>
                        <tr>
                            <th>Description:</th>
                            <td>{{ $permission->description ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Created At:</th>
                            <td>{{ $permission->created_at->format('d M Y, h:i A') }}</td>
                        </tr>
                        <tr>
                            <th>Updated At:</th>
                            <td>{{ $permission->updated_at->format('d M Y, h:i A') }}</td>
                        </tr>
                    </table>
                </div>

                <div>
                    <h5>Roles with this Permission ({{ $permission->roles->count() }})</h5>
                    @if($permission->roles->count() > 0)
                    <div class="row">
                        @foreach($permission->roles as $role)
                        <div class="col-md-4">
                            <div class="card mb-2">
                                <div class="card-body">
                                    <h6>{{ $role->name }}</h6>
                                    <p class="mb-0 text-muted small">{{ $role->description ?? 'No description' }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p class="text-muted">No roles have this permission.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
