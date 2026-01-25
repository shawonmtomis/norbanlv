@extends('layouts.vertical', ['title' => 'Permissions'])

@section('css')
<link href="{{ asset('plugins/datatables/dataTables.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')

@include('layouts.partials/page-title', ['subtitle' => 'Access Control', 'title' => 'Permissions'])

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <div class="d-flex align-items-center gap-3">
                            <h4 class="card-title">Permission List</h4>
                            <div>
                                <a href="{{ route('permissions.create') }}" class="btn btn-sm btn-primary">
                                    <i class="ti ti-plus me-1"></i>Add New Permission
                                </a>
                            </div>
                        </div>
                    </div>
                    <div>
                        <input type="search" data-input="filter" data-target=".permission-item" placeholder="Search permission ..." class="form-control form-control-sm">
                    </div>
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <table id="permissions-table" class="table table-striped table-bordered dt-responsive nowrap">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Roles</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($permissions as $permission)
                        <tr class="permission-item">
                            <td>{{ $permission->id }}</td>
                            <td><strong>{{ $permission->name }}</strong></td>
                            <td>{{ $permission->description ?? '-' }}</td>
                            <td>
                                <span class="badge bg-info">{{ $permission->roles_count }} roles</span>
                            </td>
                            <td>{{ $permission->created_at->format('d M Y') }}</td>
                            <td>
                                <div>
                                    <a href="{{ route('permissions.show', $permission) }}" class="btn btn-sm btn-info" title="View">
                                        <i class="ti ti-eye"></i>
                                    </a>
                                    <a href="{{ route('permissions.edit', $permission) }}" class="btn btn-sm btn-primary" title="Edit">
                                        <i class="ti ti-edit"></i>
                                    </a>
                                    <form action="{{ route('permissions.destroy', $permission) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this permission?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                            <i class="ti ti-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
<script src="{{ asset('plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('plugins/datatables/dataTables.bootstrap5.min.js') }}"></script>

<script>
$(document).ready(function() {
    $('#permissions-table').DataTable({
        responsive: true,
        order: [[0, 'asc']],
    });
});
</script>
@endsection
