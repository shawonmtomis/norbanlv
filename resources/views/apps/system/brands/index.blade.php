@extends('layouts.vertical', ['title' => 'Brands'])

@section('css')
<link href="{{ asset('plugins/datatables/datatables.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')
@include('layouts.partials/page-title', ['subtitle' => 'System', 'title' => 'Brands'])

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="card-title">Brand Management</h4>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('system.brands.create') }}" class="btn btn-primary">
                            <i class="ti ti-plus me-1"></i>Add Brand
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
                    <table id="brands-datatable" class="table table-bordered table-striped dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Buyer</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($brands as $brand)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $brand->buyer->name }}</td>
                                <td>{{ $brand->name }}</td>
                                <td>{{ Str::limit($brand->description, 50) }}</td>
                                <td>
                                    <span class="badge bg-{{ $brand->is_active ? 'success' : 'danger' }}">
                                        {{ $brand->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('system.brands.show', $brand) }}" class="btn btn-info btn-sm" title="View">
                                        <i class="ti ti-eye"></i>
                                    </a>
                                    <a href="{{ route('system.brands.edit', $brand) }}" class="btn btn-primary btn-sm" title="Edit">
                                        <i class="ti ti-edit"></i>
                                    </a>
                                    <form action="{{ route('system.brands.destroy', $brand) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this brand?')">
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
                                <td colspan="6" class="text-center">No brands found</td>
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
    $('#brands-datatable').DataTable({
        "pageLength": 10,
        "ordering": true,
        "searching": true
    });
});
</script>
@endsection
