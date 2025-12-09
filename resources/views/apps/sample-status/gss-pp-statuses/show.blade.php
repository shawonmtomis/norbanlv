@extends('layouts.vertical', ['title' => 'View GSS/PP Status'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Sample Status', 'title' => 'GSS/PP Status Details'])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="card-title">GSS/PP Status Details</h4>
                        <div>
                            <a href="{{ route('samplestatus.gss-pp-statuses.edit', $gssPpStatus) }}" class="btn btn-warning">
                                <i class="ti ti-pencil me-1"></i> Edit
                            </a>
                            <a href="{{ route('samplestatus.gss-pp-statuses.index') }}" class="btn btn-secondary">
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
                                <td>{{ $gssPpStatus->id }}</td>
                            </tr>
                            <tr>
                                <th>Name</th>
                                <td>{{ $gssPpStatus->name }}</td>
                            </tr>
                            <tr>
                                <th>Description</th>
                                <td>{{ $gssPpStatus->description ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    @if($gssPpStatus->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Created At</th>
                                <td>{{ $gssPpStatus->created_at->format('d M Y, h:i A') }}</td>
                            </tr>
                            <tr>
                                <th>Updated At</th>
                                <td>{{ $gssPpStatus->updated_at->format('d M Y, h:i A') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
