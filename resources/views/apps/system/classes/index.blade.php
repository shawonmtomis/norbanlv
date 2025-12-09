@extends('layouts.vertical', ['title' => 'Classes'])

@section('css')
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
@endsection

@section('content')
@include('layouts.partials/page-title', ['subtitle' => 'System', 'title' => 'Classes'])

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="card-title">Class List</h4>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('system.classes.create') }}" class="btn btn-primary">
                            <i class="ti ti-plus me-1"></i>Add Class
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table id="classes-table" class="table table-striped dt-responsive nowrap w-100">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($classes as $class)
                        <tr>
                            <td>{{ $class->id }}</td>
                            <td>{{ $class->name }}</td>
                            <td>{{ $class->description ?? 'N/A' }}</td>
                            <td>
                                <span class="badge bg-{{ $class->is_active ? 'success' : 'danger' }}">
                                    {{ $class->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('system.classes.show', $class) }}" class="btn btn-sm btn-info" title="View">
                                    <i class="ti ti-eye"></i>
                                </a>
                                <a href="{{ route('system.classes.edit', $class) }}" class="btn btn-sm btn-primary" title="Edit">
                                    <i class="ti ti-edit"></i>
                                </a>
                                <form action="{{ route('system.classes.destroy', $class) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure?')">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </form>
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
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function() {
        $('#classes-table').DataTable({
            "pageLength": 10,
            "ordering": true,
            "searching": true
        });
    });
</script>
@endsection
