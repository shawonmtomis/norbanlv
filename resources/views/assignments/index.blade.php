@extends('layouts.vertical', ['title' => 'Asset Assignments'])

@section('content')
@include('layouts.partials.page-title', ['subtitle' => 'Asset Management', 'title' => 'Asset Assignments'])

@if(session('ok'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('ok') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center w-100">
                <h4 class="card-title mb-0">Asset Assignments</h4>
                <a href="{{ route('assets.assign.create') }}" class="btn btn-primary btn-sm">
                    <i class="ti ti-plus me-1"></i> New Assignment
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Asset Tag</th>
                                <th>Asset Name</th>
                                <th>Assignee</th>
                                <th>Assigned At</th>
                                <th>Expected Return</th>
                                <th>Returned At</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
            @foreach($assignments as $assignment)
                <tr>
                    <td>{{ $assignment->asset->asset_tag }}</td>
                    <td>{{ $assignment->asset->name }}</td>
                    <td>
                        @if($assignment->assignee)
                            @if(get_class($assignment->assignee) === \App\Models\User::class)
                                {{ $assignment->assignee->name }} (User)
                            @else
                                {{ $assignment->assignee->name }} (Dept)
                            @endif
                        @endif
                    </td>
                    <td>{{ $assignment->assigned_at->format('Y-m-d') }}</td>
                    <td>{{ optional($assignment->expected_return_at)->format('Y-m-d') }}</td>
                    <td>{{ optional($assignment->returned_at)->format('Y-m-d') }}</td>
                    <td><span class="badge {{ $assignment->status === 'active' ? 'bg-warning text-dark' : 'bg-success' }}">{{ ucfirst($assignment->status) }}</span></td>
                    <td>
                        @if($assignment->status === 'active')
                            <!-- Return form -->
                            <form action="{{ route('assignments.return', $assignment) }}" method="POST" class="d-inline">
                                @csrf
                                <input type="hidden" name="returned_at" value="{{ now()->format('Y-m-d') }}">
                                <button type="submit" class="btn btn-sm btn-outline-primary" onclick="return confirm('Mark as returned?')">Return</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $assignments->links() }}
</div>
@endsection
