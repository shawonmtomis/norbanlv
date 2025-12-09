@extends('layouts.vertical', ['title' => 'Wash Info At Garmentings'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Fabrics', 'title' => 'Wash Info At Garmentings'])

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="card-title mb-0">Wash Info At Garmentings List</h4>
                        <a href="{{ route('fabrics.wash-info-at-garmentings.create') }}" class="btn btn-primary">
                            <i class="ti ti-plus me-1"></i> Add Wash Info At Garmenting
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <table id="washInfoAtGarmentingsTable" class="table table-bordered table-hover dt-responsive nowrap w-100">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($washInfoAtGarmentings as $washInfoAtGarmenting)
                                <tr>
                                    <td>{{ $washInfoAtGarmenting->id }}</td>
                                    <td>{{ $washInfoAtGarmenting->name }}</td>
                                    <td>{{ Str::limit($washInfoAtGarmenting->description, 50) }}</td>
                                    <td>
                                        @if($washInfoAtGarmenting->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('fabrics.wash-info-at-garmentings.show', $washInfoAtGarmenting) }}" 
                                           class="btn btn-sm btn-info" title="View">
                                            <i class="ti ti-eye"></i>
                                        </a>
                                        <a href="{{ route('fabrics.wash-info-at-garmentings.edit', $washInfoAtGarmenting) }}" 
                                           class="btn btn-sm btn-warning" title="Edit">
                                            <i class="ti ti-pencil"></i>
                                        </a>
                                        <form action="{{ route('fabrics.wash-info-at-garmentings.destroy', $washInfoAtGarmenting) }}" 
                                              method="POST" style="display: inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete" 
                                                    onclick="return confirm('Are you sure?')">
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
            $('#sustainabilitiesTable').DataTable({
                pageLength: 10,
                ordering: true,
                searching: true
            });
        });
    </script>
@endsection

@section('style')
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@endsection
