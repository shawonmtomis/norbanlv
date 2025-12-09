@extends('layouts.vertical', ['title' => 'View Shipout Condition'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Shipments', 'title' => 'Shipout Condition Details'])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="card-title">Shipout Condition Details</h4>
                        <div>
                            <a href="{{ route('shipments.shipout-conditions.edit', $shipoutCondition) }}" class="btn btn-warning">
                                <i class="ti ti-pencil me-1"></i> Edit
                            </a>
                            <a href="{{ route('shipments.shipout-conditions.index') }}" class="btn btn-secondary">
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
                                <td>{{ $shipoutCondition->id }}</td>
                            </tr>
                            <tr>
                                <th>Name</th>
                                <td>{{ $shipoutCondition->name }}</td>
                            </tr>
                            <tr>
                                <th>Description</th>
                                <td>{{ $shipoutCondition->description ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    @if($shipoutCondition->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Created At</th>
                                <td>{{ $shipoutCondition->created_at->format('d M Y, h:i A') }}</td>
                            </tr>
                            <tr>
                                <th>Updated At</th>
                                <td>{{ $shipoutCondition->updated_at->format('d M Y, h:i A') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
