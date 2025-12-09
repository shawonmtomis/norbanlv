@extends('layouts.vertical', ['title' => 'Role Details'])

@section('content')

@include('layouts.partials/page-title', ['subtitle' => 'Access Control', 'title' => 'Role Details'])

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col">
                        <h4 class="card-title">{{ $role->name }}</h4>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('roles.edit', $role) }}" class="btn btn-primary">
                            <i class="ti ti-edit me-1"></i>Edit
                        </a>
                        <a href="{{ route('roles.index') }}" class="btn btn-secondary">
                            <i class="ti ti-arrow-left me-1"></i>Back
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <h5>Role Information</h5>
                    <table class="table table-borderless">
                        <tr>
                            <th width="200">Name:</th>
                            <td>{{ $role->name }}</td>
                        </tr>
                        <tr>
                            <th>Description:</th>
                            <td>{{ $role->description ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Created At:</th>
                            <td>{{ $role->created_at->format('d M Y, h:i A') }}</td>
                        </tr>
                        <tr>
                            <th>Updated At:</th>
                            <td>{{ $role->updated_at->format('d M Y, h:i A') }}</td>
                        </tr>
                    </table>
                </div>

                <div class="mb-4">
                    <h5>Permissions ({{ $role->permissions->count() }})</h5>
                    <div class="row">
                        @forelse($role->permissions as $permission)
                        <div class="col-md-4">
                            <div class="card mb-2">
                                <div class="card-body py-2">
                                    <strong>{{ $permission->name }}</strong>
                                    @if($permission->description)
                                        <br><small class="text-muted">{{ $permission->description }}</small>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12">
                            <p class="text-muted">No permissions assigned to this role.</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <div>
                    <h5>Users with this Role ({{ $role->users->count() }})</h5>
                    @if($role->users->count() > 0)
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Emp ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Department</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($role->users as $user)
                            <tr>
                                <td>{{ $user->emp_id }}</td>
                                <td>{{ $user->full_name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->department?->name ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @else
                    <p class="text-muted">No users have this role.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
