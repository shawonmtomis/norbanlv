@extends('layouts.vertical', ['title' => 'Daily Work Dashboard'])

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3">Daily Work Dashboard</h1>
            <div class="btn-group" role="group">
                @can('create', App\Models\DailyWork\DailyWork::class)
                    <a href="{{ route('daily-work.daily-works.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i> Add Daily Work
                    </a>
                @endcan
                @can('create', App\Models\DailyWork\Task::class)
                    <a href="{{ route('daily-work.tasks.create') }}" class="btn btn-secondary">
                        <i class="bi bi-list-task"></i> Create Task
                    </a>
                @endcan
                @if(auth()->user()->role !== 'User')
                    <a href="{{ route('daily-work.reports.index') }}" class="btn btn-info">
                        <i class="bi bi-graph-up"></i> Reports
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Today's Work</h5>
                <p class="card-text h4">{{ $todayWork ?? 0 }}</p>
                <small>entries submitted</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Pending Approvals</h5>
                <p class="card-text h4">{{ $pendingApprovals ?? 0 }}</p>
                <small>awaiting review</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Active Tasks</h5>
                <p class="card-text h4">{{ $activeTasks ?? 0 }}</p>
                <small>in progress</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">This Week Hours</h5>
                <p class="card-text h4">{{ $weekHours ?? 0 }}</p>
                <small>hours worked</small>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Recent Work Entries</h6>
                        @if(isset($recentWork) && $recentWork->count() > 0)
                            <div class="list-group">
                                @foreach($recentWork as $work)
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong>{{ $work->work_date }}</strong><br>
                                            <small class="text-muted">{{ $work->hours_worked }}h - {{ Str::limit($work->work_description, 50) }}</small>
                                        </div>
                                        <div>
                                            <span class="badge bg-{{ $work->status === 'approved' ? 'success' : ($work->status === 'rejected' ? 'danger' : 'warning') }}">
                                                {{ ucfirst($work->status) }}
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted">No recent work entries found.</p>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <h6>My Tasks</h6>
                        @if(isset($myTasks) && $myTasks->count() > 0)
                            <div class="list-group">
                                @foreach($myTasks as $task)
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong>{{ $task->name }}</strong><br>
                                            <small class="text-muted">{{ $task->order->style_number_name ?? 'Order #' . $task->order_id }}</small>
                                        </div>
                                        <div>
                                            <span class="badge bg-{{ $task->status === 'completed' ? 'success' : ($task->status === 'in_progress' ? 'warning' : 'secondary') }}">
                                                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted">No tasks assigned to you.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Navigation Links -->
<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-calendar-check h1 text-primary"></i>
                <h5>Daily Work Entries</h5>
                <p class="text-muted">View and manage daily work submissions</p>
                <a href="{{ route('daily-work.daily-works.index') }}" class="btn btn-outline-primary">View All</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-list-task h1 text-success"></i>
                <h5>Tasks Management</h5>
                <p class="text-muted">Manage and track project tasks</p>
                <a href="{{ route('daily-work.tasks.index') }}" class="btn btn-outline-success">View Tasks</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-graph-up h1 text-warning"></i>
                <h5>Performance Reviews</h5>
                <p class="text-muted">Track performance and reviews</p>
                <a href="{{ route('daily-work.performance-reviews.index') }}" class="btn btn-outline-warning">View Reviews</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
@endpush