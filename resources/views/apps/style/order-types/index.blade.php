@extends('layouts.vertical', ['title' => 'Order Types'])

@section('css')
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
@endsection

@section('content')
@include('layouts.partials/page-title', ['subtitle' => 'Style', 'title' => 'Order Types'])

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="card-title">Order Type List</h4>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('style.order-types.create') }}" class="btn btn-primary">
                            <i class="ti ti-plus me-1"></i>Add Order Type
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table id="order-types-table" class="table table-striped dt-responsive nowrap w-100">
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
                        @foreach($orderTypes as $orderType)
                        <tr>
                            <td>{{ $orderType->id }}</td>
                            <td>{{ $orderType->name }}</td>
                            <td>{{ $orderType->description ?? 'N/A' }}</td>
                            <td>
                                <span class="badge bg-{{ $orderType->is_active ? 'success' : 'danger' }}">
                                    {{ $orderType->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('style.order-types.show', $orderType) }}" class="btn btn-sm btn-info" title="View">
                                    <i class="ti ti-eye"></i>
                                </a>
                                <a href="{{ route('style.order-types.edit', $orderType) }}" class="btn btn-sm btn-primary" title="Edit">
                                    <i class="ti ti-edit"></i>
                                </a>
                                <form action="{{ route('style.order-types.destroy', $orderType) }}" method="POST" class="d-inline">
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
        $('#order-types-table').DataTable({
            "pageLength": 10,
            "ordering": true,
            "searching": true
        });
    });
</script>
@endsection
