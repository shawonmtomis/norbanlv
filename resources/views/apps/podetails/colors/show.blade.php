@extends('layouts.vertical', ['title' => 'View Color'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'PO Details', 'title' => 'Color Details'])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="card-title">Color Details</h4>
                        <div>
                            <a href="{{ route('podetails.colors.edit', $color) }}" class="btn btn-warning">
                                <i class="ti ti-pencil me-1"></i> Edit
                            </a>
                            <a href="{{ route('podetails.colors.index') }}" class="btn btn-secondary">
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
                                <td>{{ $color->id }}</td>
                            </tr>
                            <tr>
                                <th>Name</th>
                                <td>{{ $color->name }}</td>
                            </tr>
                            <tr>
                                <th>Description</th>
                                <td>{{ $color->description ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    @if($color->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Created At</th>
                                <td>{{ $color->created_at->format('d M Y, h:i A') }}</td>
                            </tr>
                            <tr>
                                <th>Updated At</th>
                                <td>{{ $color->updated_at->format('d M Y, h:i A') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
