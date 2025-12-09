@extends('layouts.vertical', ['title' => 'View Price Status'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Price And Purchase', 'title' => 'Price Status Details'])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="card-title">Price Status Details</h4>
                        <div>
                            <a href="{{ route('priceandpurchase.price-statuses.edit', $priceStatus) }}" class="btn btn-warning">
                                <i class="ti ti-pencil me-1"></i> Edit
                            </a>
                            <a href="{{ route('priceandpurchase.price-statuses.index') }}" class="btn btn-secondary">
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
                                <td>{{ $priceStatus->id }}</td>
                            </tr>
                            <tr>
                                <th>Name</th>
                                <td>{{ $priceStatus->name }}</td>
                            </tr>
                            <tr>
                                <th>Description</th>
                                <td>{{ $priceStatus->description ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    @if($priceStatus->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Created At</th>
                                <td>{{ $priceStatus->created_at->format('d M Y, h:i A') }}</td>
                            </tr>
                            <tr>
                                <th>Updated At</th>
                                <td>{{ $priceStatus->updated_at->format('d M Y, h:i A') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
