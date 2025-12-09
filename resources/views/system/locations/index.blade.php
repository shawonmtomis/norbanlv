@extends('layouts.vertical', ['title' => 'Locations'])

@section('css')
<link href="{{ asset('plugins/datatables/datatables.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')
@include('layouts.partials/page-title', ['subtitle' => 'System', 'title' => 'Locations'])

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="card-title">
                            @if(isset($factory))
                                Locations for {{ $factory->name }}
                            @else
                                All Locations
                            @endif
                        </h4>
                    </div>
                    <div class="col-auto">
                        @if(isset($factory))
                            <a href="{{ route('system.factories.show', $factory) }}" class="btn btn-secondary me-2">
                                <i class="ti ti-arrow-left me-1"></i>Back to Factory
                            </a>
                        @endif
                        <a href="{{ route('system.locations.create', ['factory_id' => $factory->id ?? null]) }}" class="btn btn-primary">
                            <i class="ti ti-plus me-1"></i>Add Location
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="locations-datatable" class="table table-bordered table-striped dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                @if(!isset($factory))
                                <th>Factory</th>
                                @endif
                                <th>Name</th>
                                <th>Code</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($locations as $location)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                @if(!isset($factory))
                                <td>{{ $location->factory->name }}</td>
                                @endif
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
                                <td colspan="{{ isset($factory) ? 5 : 6 }}" class="text-center">No locations found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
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
