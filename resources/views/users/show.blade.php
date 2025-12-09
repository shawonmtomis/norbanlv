@extends('layouts.vertical', ['title' => 'User Details'])

@section('content')

@include('layouts.partials/page-title', ['subtitle' => 'Users', 'title' => 'User Details'])

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col">
                        <h4 class="card-title">User Information</h4>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('users.edit', $user) }}" class="btn btn-primary">
                            <i class="ti ti-edit me-1"></i>Edit
                        </a>
                        <a href="{{ route('users.index') }}" class="btn btn-secondary">
                            <i class="ti ti-arrow-left me-1"></i>Back to List
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="200">Photo:</th>
                                <td>
                                    <img src="{{ $user->photo_url }}" alt="{{ $user->full_name }}" class="rounded" style="width:150px;height:150px;object-fit:cover;">
                                </td>
                            </tr>
                            <tr>
                                <th width="200">Employee ID:</th>
                                <td>{{ $user->emp_id }}</td>
                            </tr>
                            <tr>
                                <th>Full Name:</th>
                                <td>{{ $user->full_name }}</td>
                            </tr>
                            <tr>
                                <th>Username:</th>
                                <td>{{ $user->username }}</td>
                            </tr>
                            <tr>
                                <th>Email:</th>
                                <td>{{ $user->email }}</td>
                            </tr>
                            <tr>
                                <th>Phone:</th>
                                <td>{{ $user->phone ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Address:</th>
                                <td>{{ $user->address ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Status:</th>
                                <td>
                                    <span class="badge {{ $user->is_active ? 'bg-success' : 'bg-danger' }}">
                                        {{ $user->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="200">Factory:</th>
                                <td>
                                    @if($user->factory)
                                        <a href="{{ route('system.factories.show', $user->factory) }}">
                                            {{ $user->factory->name }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Location:</th>
                                <td>
                                    @if($user->location)
                                        <a href="{{ route('system.locations.show', $user->location) }}">
                                            {{ $user->location->name }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Department:</th>
                                <td>
                                    @if($user->department)
                                        <a href="{{ route('system.departments.show', $user->department) }}">
                                            {{ $user->department->name }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Designation:</th>
                                <td>
                                    @if($user->designation)
                                        <a href="{{ route('system.designations.show', $user->designation) }}">
                                            {{ $user->designation->name }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Created At:</th>
                                <td>{{ $user->created_at->format('d M Y, h:i A') }}</td>
                            </tr>
                            <tr>
                                <th>Updated At:</th>
                                <td>{{ $user->updated_at->format('d M Y, h:i A') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Roles & Permissions</h5>
            </div>
            <div class="card-body">
                <h6>Assigned Roles ({{ $user->roles->count() }})</h6>
                @if($user->roles->count() > 0)
                <div class="row">
                    @foreach($user->roles as $role)
                    <div class="col-md-3">
                        <div class="card mb-2">
                            <div class="card-body py-2">
                                <strong>{{ $role->name }}</strong>
                                @if($role->description)
                                    <br><small class="text-muted">{{ $role->description }}</small>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-muted">No roles assigned to this user.</p>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
