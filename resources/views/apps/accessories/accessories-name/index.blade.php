@php
    define('TITLE', 'Accessories Name');
    define('PAGE_TITLE', 'Accessories Name List');
@endphp

@extends('layouts.vertical', ['title' => TITLE])

@section('css')
    <link href="{{ asset('assets/vendor/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/vendor/datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Accessories', 'title' => PAGE_TITLE])

    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="header-title">{{ PAGE_TITLE }}</h4>
                    <a href="{{ route('accessories.accessories-name.create') }}" class="btn btn-sm btn-primary">
                        <i class="ri-add-line me-1"></i>Add New
                    </a>
                </div>
                <div class="card-body">
                    <form method="GET" action="" class="mb-3">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Search Accessories Name..." value="{{ request('search') }}">
                            <button class="btn btn-outline-secondary" type="submit">Search</button>
                        </div>
                    </form>
                    <div class="table-responsive">
                        <table id="accessories-name-table" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Accessories Item</th>
                                    <th>Accessories Name</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($accessoriesNames as $index => $accessoriesName)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $accessoriesName->accessoriesItem->name ?? 'N/A' }}</td>
                                        <td>{{ $accessoriesName->name }}</td>
                                        
                                        <td>{{ $accessoriesName->description ?? 'N/A' }}</td>
                                        <td>
                                            @if($accessoriesName->is_active)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td>{{ $accessoriesName->created_at->format('M d, Y') }}</td>
                                        <td>
                                            <a href="{{ route('accessories.accessories-name.show', $accessoriesName) }}" class="btn btn-sm btn-info" title="View">
                                                <i class="ti ti-eye"></i>
                                            </a>
                                            <a href="{{ route('accessories.accessories-name.edit', $accessoriesName) }}" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="ti ti-pencil"></i>
                                            </a>
                                            <form action="{{ route('accessories.accessories-name.destroy', $accessoriesName) }}" method="POST" style="display: inline-block;">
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
                    <div class="mt-3">
                        {{ $accessoriesNames->withQueryString()->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/vendor/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/datatables.net-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/datatables.net-responsive-bs5/js/responsive.bootstrap5.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('#accessories-name-table').DataTable({
                responsive: true,
                order: [[4, 'desc']],
                columnDefs: [
                    { orderable: false, targets: [5] }
                ]
            });
        });
    </script>
@endsection