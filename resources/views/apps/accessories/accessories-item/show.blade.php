@extends('layouts.vertical', ['title' => 'View Accessories Item'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Accessories', 'title' => 'Accessories Item Details'])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="card-title">Accessories Item Details</h4>
                        <div>
                            <a href="{{ route('accessories.accessories-item.edit', $accessoriesItem) }}" class="btn btn-warning">
                                <i class="ti ti-pencil me-1"></i> Edit
                            </a>
                            <a href="{{ route('accessories.accessories-item.index') }}" class="btn btn-secondary">
                                <i class="ti ti-arrow-left me-1"></i> Back
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th width="200">ID</th>
                                <td>{{ $accessoriesItem->id }}</td>
                            </tr>
                            <tr>
                                <th>Name</th>
                                <td>{{ $accessoriesItem->name }}</td>
                            </tr>
                            <tr>
                                <th>Description</th>
                                <td>{{ $accessoriesItem->description ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    @if($accessoriesItem->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Created At</th>
                                <td>{{ $accessoriesItem->created_at->format('d M Y, h:i A') }}</td>
                            </tr>
                            <tr>
                                <th>Updated At</th>
                                <td>{{ $accessoriesItem->updated_at->format('d M Y, h:i A') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection