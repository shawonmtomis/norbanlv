@extends('layouts.vertical', ['title' => 'Buyer Departments'])

@section('css')
<link href="{{ asset('plugins/datatables/datatables.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')
@include('layouts.partials/page-title', ['subtitle' => 'System', 'title' => 'Buyer Departments'])

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="card-title">Buyer Department Management</h4>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('system.depts.create') }}" class="btn btn-primary">
                            <i class="ti ti-plus me-1"></i>Add Department
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                
                <div class="table-responsive">
                    <table id="depts-datatable" class="table table-bordered table-striped dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Buyer</th>
                                <th>Brand</th>
                                <th>Name</th>
                                <th>Merchandiser</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($depts as $dept)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $dept->buyer->name }}</td>
                                <td>{{ $dept->brand->name }}</td>
                                <td>{{ $dept->name }}</td>
                                <td>{{ $dept->merchandiser ?: 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-{{ $dept->is_active ? 'success' : 'danger' }}">
                                        {{ $dept->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('system.depts.show', $dept) }}" class="btn btn-info btn-sm" title="View">
                                        <i class="ti ti-eye"></i>
                                    </a>
                                    <a href="{{ route('system.depts.edit', $dept) }}" class="btn btn-primary btn-sm" title="Edit">
                                        <i class="ti ti-edit"></i>
                                    </a>
                                    <form action="{{ route('system.depts.destroy', $dept) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this department?')">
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
                                <td colspan="7" class="text-center">No departments found</td>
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
    $('#depts-datatable').DataTable({
        "pageLength": 10,
        "ordering": true,
        "searching": true
    });
});
</script>
@endsection
