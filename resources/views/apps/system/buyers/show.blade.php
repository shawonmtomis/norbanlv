@extends('layouts.vertical', ['title' => 'Buyer Details'])

@section('content')
@include('layouts.partials/page-title', ['subtitle' => 'System', 'title' => 'Buyer Details'])

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="card-title">Buyer Information</h4>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('system.buyers.edit', $buyer) }}" class="btn btn-primary me-2">
                            <i class="ti ti-edit me-1"></i>Edit Buyer
                        </a>
                        <a href="{{ route('system.buyers.index') }}" class="btn btn-secondary">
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
                                <td>{{ $buyer->name }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $buyer->email ?: 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Phone</th>
                                <td>{{ $buyer->phone ?: 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Address</th>
                                <td>{{ $buyer->address ?: 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    <span class="badge bg-{{ $buyer->is_active ? 'success' : 'danger' }}">
                                        {{ $buyer->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Created At</th>
                                <td>{{ $buyer->created_at->format('d M Y, h:i A') }}</td>
                            </tr>
                            <tr>
                                <th>Updated At</th>
                                <td>{{ $buyer->updated_at->format('d M Y, h:i A') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
