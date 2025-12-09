@extends('layouts.vertical', ['title' => 'Location Details'])

@section('content')
@include('layouts.partials/page-title', ['subtitle' => 'System', 'title' => 'Location Details'])

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="card-title">Location Information</h4>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('system.locations.edit', $location) }}" class="btn btn-primary me-2">
                            <i class="ti ti-edit me-1"></i>Edit Location
                        </a>
                        @if(isset($location->factory))
                            <a href="{{ route('system.factories.show', $location->factory) }}" class="btn btn-secondary">
                                <i class="ti ti-arrow-left me-1"></i>Back to Factory
                            </a>
                        @else
                            <a href="{{ route('system.locations.index') }}" class="btn btn-secondary">
                                <i class="ti ti-arrow-left me-1"></i>Back to List
                            </a>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-sm table-bordered">
                            <tr>
                                <th width="30%">Factory</th>
                                <td>{{ $location->factory->name }}</td>
                            </tr>
                            <tr>
                                <th>Location Name</th>
                                <td>{{ $location->name }}</td>
                            </tr>
                            <tr>
                                <th>Location Code</th>
                                <td>{{ $location->code }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    <span class="badge bg-{{ $location->is_active ? 'success' : 'danger' }}">
                                        {{ $location->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Address</th>
                                <td>{{ $location->address }}</td>
                            </tr>
                            <tr>
                                <th>Phone</th>
                                <td>{{ $location->phone }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $location->email }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                @if($location->departments->isNotEmpty())
                <div class="row mt-4">
                    <div class="col-12">
                        <h5>Departments in this Location</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Code</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($location->departments as $department)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $department->name }}</td>
                                        <td>{{ $department->code }}</td>
                                        <td>
                                            <span class="badge bg-{{ $department->is_active ? 'success' : 'danger' }}">
                                                {{ $department->is_active ? 'Active' : 'Inactive' }}
                                            </span>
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
