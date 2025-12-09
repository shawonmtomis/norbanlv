@extends('layouts.vertical', ['title' => 'Short Order Statuses'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Price And Purchase', 'title' => 'Short Order Statuses'])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="card-title">Short Order Statuses List</h4>
                        <a href="{{ route('priceandpurchase.short-order-statuses.create') }}" class="btn btn-primary">
                            <i class="ti ti-plus me-1"></i> Add Short Order Status
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <table id="shortOrderStatusesTable" class="table table-striped dt-responsive nowrap w-100">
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
                            @foreach($shortOrderStatuses as $shortOrderStatus)
                                <tr>
                                    <td>{{ $shortOrderStatus->id }}</td>
                                    <td>{{ $shortOrderStatus->name }}</td>
                                    <td>{{ Str::limit($shortOrderStatus->description, 50) }}</td>
                                    <td>
                                        @if($shortOrderStatus->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('priceandpurchase.short-order-statuses.show', $shortOrderStatus) }}" class="btn btn-sm btn-info" title="View">
                                            <i class="ti ti-eye"></i>
                                        </a>
                                        <a href="{{ route('priceandpurchase.short-order-statuses.edit', $shortOrderStatus) }}" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="ti ti-pencil"></i>
                                        </a>
                                        <form action="{{ route('priceandpurchase.short-order-statuses.destroy', $shortOrderStatus) }}" method="POST" style="display: inline-block;">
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
            $('#shortOrderStatusesTable').DataTable({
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
