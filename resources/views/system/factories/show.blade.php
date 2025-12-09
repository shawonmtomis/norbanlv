@extends('layouts.vertical', ['title' => 'Factory Details'])

@section('css')
<link href="{{ asset('plugins/datatables/datatables.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')
@include('layouts.partials/page-title', ['subtitle' => 'System', 'title' => 'Factory Details'])

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center w-100">
                    <div class="col">
                        <h4 class="card-title">Factory Information</h4>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('system.factories.edit', $factory) }}" class="btn btn-primary btn-sm">
                            <i class="ti ti-edit me-1"></i>Edit Factory
                        </a>
                        <a href="{{ route('system.factories.index') }}" class="btn btn-secondary btn-sm">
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
                                <td>{{ $factory->name }}</td>
                            </tr>
                            <tr>
                                <th>Code</th>
                                <td>{{ $factory->code }}</td>
                            </tr>
                            <tr>
                                <th>Description</th>
                                <td>{{ $factory->description }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    <span class="badge bg-{{ $factory->is_active ? 'success' : 'danger' }}">
                                        {{ $factory->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Created At</th>
                                <td>{{ $factory->created_at->format('d M Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Last Updated</th>
                                <td>{{ $factory->updated_at->format('d M Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Locations List -->
                <div class="mt-4">
                    <h5>Locations ({{ $factory->locations->count() }})</h5>
                    <div class="table-responsive">
                        <table class="table table-sm table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Code</th>
                                    <th>Address</th>
                                    <th>Departments</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($factory->locations as $location)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $location->name }}</td>
                                    <td>{{ $location->code }}</td>
                                    <td>{{ Str::limit($location->address, 50) }}</td>
                                    <td>{{ $location->departments_count ?? $location->departments->count() }}</td>
                                    <td>
                                        <span class="badge bg-{{ $location->is_active ? 'success' : 'danger' }}">
                                            {{ $location->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('system.locations.show', $location) }}" class="btn btn-sm btn-info" title="View">
                                            <i class="ti ti-eye"></i>
                                        </a>
                                        <a href="{{ route('system.locations.edit', $location) }}" class="btn btn-sm btn-primary" title="Edit">
                                            <i class="ti ti-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">No locations found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('system.locations.create') }}" class="btn btn-success btn-sm">
                            <i class="ti ti-plus me-1"></i>Add Location
                        </a>
                    </div>
                        <table class="table table-sm table-bordered">
                            <tr>
                                <th width="30%">Factory Name</th>
                                <td>{{ $factory->name }}</td>
                            </tr>
                            <tr>
                                <th>Factory Code</th>
                                <td>{{ $factory->code }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    <span class="badge bg-{{ $factory->is_active ? 'success' : 'danger' }}">
                                        {{ $factory->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Address</th>
                                <td>{{ $factory->address }}</td>
                            </tr>
                            <tr>
                                <th>Phone</th>
                                <td>{{ $factory->phone }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $factory->email }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Locations Section -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5>Factory Locations</h5>
                            <a href="{{ route('system.locations.create', ['factory_id' => $factory->id]) }}" class="btn btn-primary btn-sm">
                                <i class="ti ti-plus me-1"></i>Add Location
                            </a>
                        </div>
                        <div class="table-responsive">
                            <table id="locations-datatable" class="table table-bordered table-striped dt-responsive nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Code</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($factory->locations as $location)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $location->name }}</td>
                                        <td>{{ $location->code }}</td>
                                        <td>
                                            <span class="badge bg-{{ $location->is_active ? 'success' : 'danger' }}">
                                                {{ $location->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('system.locations.show', $location) }}" class="btn btn-info btn-sm" title="View">
                                                <i class="ti ti-eye"></i>
                                            </a>
                                            <a href="{{ route('system.locations.edit', $location) }}" class="btn btn-primary btn-sm" title="Edit">
                                                <i class="ti ti-edit"></i>
                                            </a>
                                            <form action="{{ route('system.locations.destroy', $location) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this location?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                                    <i class="ti ti-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center">No locations found</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('plugins/datatables/datatables.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $('#locations-datatable').DataTable({
            pageLength: 10,
            order: [[0, 'asc']],
            responsive: true,
            language: {
                paginate: {
                    previous: "<i class='ti ti-chevron-left'>",
                    next: "<i class='ti ti-chevron-right'>"
                }
            },
            drawCallback: function() {
                $('.dataTables_paginate > .pagination').addClass('pagination-rounded');
            }
        });
    });
</script>
@endsection
