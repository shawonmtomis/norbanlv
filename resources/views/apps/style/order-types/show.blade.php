@extends('layouts.vertical', ['title' => 'Order Type Details'])

@section('content')
@include('layouts.partials/page-title', ['subtitle' => 'Style', 'title' => 'Order Type Details'])

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="card-title">Order Type Information</h4>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('style.order-types.edit', $orderType) }}" class="btn btn-primary me-2">
                            <i class="ti ti-edit me-1"></i>Edit Order Type
                        </a>
                        <a href="{{ route('style.order-types.index') }}" class="btn btn-secondary">
                            <i class="ti ti-arrow-left me-1"></i>Back to List
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <th style="width: 150px;">Name</th>
                                <td>{{ $orderType->name }}</td>
                            </tr>
                            <tr>
                                <th>Description</th>
                                <td>{{ $orderType->description ?: 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    <span class="badge bg-{{ $orderType->is_active ? 'success' : 'danger' }}">
                                        {{ $orderType->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Created At</th>
                                <td>{{ $orderType->created_at->format('d M Y, h:i A') }}</td>
                            </tr>
                            <tr>
                                <th>Updated At</th>
                                <td>{{ $orderType->updated_at->format('d M Y, h:i A') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
