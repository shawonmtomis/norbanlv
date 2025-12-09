@php
    define('TITLE', 'View Accessories Name');
    define('PAGE_TITLE', 'View Accessories Name');
@endphp

@extends('layouts.vertical', ['title' => TITLE])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Accessories', 'title' => PAGE_TITLE])

    <div class="row justify-content-center">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="header-title">{{ PAGE_TITLE }}</h4>
                    <div>
                        <a href="{{ route('accessories.accessories-name.edit', $accessoriesName) }}" class="btn btn-sm btn-primary me-2">
                            <i class="ri-pencil-line me-1"></i>Edit
                        </a>
                        <a href="{{ route('accessories.accessories-name.index') }}" class="btn btn-sm btn-secondary">
                            <i class="ri-arrow-left-line me-1"></i>Back to List
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="table-responsive">
                                <table class="table table-bordered mb-0">
                                    <tbody>
                                        <tr>
                                            <th scope="row" style="width: 200px;">Name</th>
                                            <td>{{ $accessoriesName->name }}</td>
                                        </tr>
                                        <tr>
                                            <th scope="row">Description</th>
                                            <td>{{ $accessoriesName->description ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th scope="row">Status</th>
                                            <td>
                                                @if($accessoriesName->is_active)
                                                    <span class="badge bg-success">Active</span>
                                                @else
                                                    <span class="badge bg-danger">Inactive</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th scope="row">Created Date</th>
                                            <td>{{ $accessoriesName->created_at->format('F d, Y \a\t h:i A') }}</td>
                                        </tr>
                                        <tr>
                                            <th scope="row">Last Updated</th>
                                            <td>{{ $accessoriesName->updated_at->format('F d, Y \a\t h:i A') }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection