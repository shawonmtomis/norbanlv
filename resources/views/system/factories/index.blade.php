@extends('layouts.vertical', ['title' => 'Factories'])

@section('css')
<link href="{{ asset('plugins/datatables/datatables.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')
@include('layouts.partials/page-title', ['subtitle' => 'System', 'title' => 'Factories'])

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center w-100">
                    <div class="col">
                        <h4 class="card-title">Factory Management</h4>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('system.factories.create') }}" class="btn btn-primary btn-sm">
                            <i class="ti ti-plus me-1"></i>Add Factory
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="factories-datatable" class="table table-bordered table-striped dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Code</th>
                                <th>Status</th>
                                <th>Locations</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($factories as $factory)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $factory->name }}</td>
                                <td>{{ $factory->code }}</td>
                                <td>
                                    <span class="badge bg-{{ $factory->is_active ? 'success' : 'danger' }}">
                                        {{ $factory->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>{{ $factory->locations_count }}</td>
                                <td>
                                    <a href="{{ route('system.factories.show', $factory) }}" class="btn btn-info btn-sm" title="View">
                                        <i class="ti ti-eye"></i>
                                    </a>
                                    <a href="{{ route('system.factories.edit', $factory) }}" class="btn btn-primary btn-sm" title="Edit">
                                        <i class="ti ti-edit"></i>
                                    </a>
                                    <form action="{{ route('system.factories.destroy', $factory) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this factory?')">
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
                                <td colspan="6" class="text-center">No factories found</td>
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
        $('#factories-datatable').DataTable({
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
