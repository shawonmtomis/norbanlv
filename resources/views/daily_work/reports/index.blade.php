@extends('layouts.vertical', ['title' => 'Daily Work Reports'])

@section('content')
<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-0">Daily Work Reports</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('daily-work.dashboard') }}">Daily Work</a></li>
                            <li class="breadcrumb-item active">Reports</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title mb-0">Reports Dashboard</h4>
                    </div>
                    <div class="card-body">
                        
                        <!-- Filter Form -->
                        <form method="GET" class="mb-4">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label">Start Date</label>
                                    <input type="date" class="form-control" name="start_date" 
                                           value="{{ request('start_date') }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">End Date</label>
                                    <input type="date" class="form-control" name="end_date" 
                                           value="{{ request('end_date') }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">User</label>
                                    <select class="form-select" name="user_id">
                                        <option value="">All Users</option>
                                        @foreach(\App\Models\User::all() as $user)
                                            <option value="{{ $user->id }}" 
                                                {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                                {{ $user->full_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary me-2">
                                        <i class="ri-filter-3-line"></i> Filter
                                    </button>
                                    <a href="{{ route('daily-work.reports.index') }}" class="btn btn-secondary">
                                        <i class="ri-refresh-line"></i> Reset
                                    </a>
                                </div>
                            </div>
                        </form>

                        <!-- Report Cards -->
                        <div class="row">
                            <div class="col-xl-3 col-md-6">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <div class="avatar-sm mx-auto mb-3">
                                            <span class="avatar-title rounded-circle bg-primary-subtle text-primary fs-4">
                                                <i class="ri-file-list-3-line"></i>
                                            </span>
                                        </div>
                                        <h4 class="mb-1">Daily Work Report</h4>
                                        <p class="text-muted mb-3">Comprehensive daily work entries report</p>
                                        <a href="{{ route('daily-work.reports.daily-work') }}" class="btn btn-primary btn-sm">
                                            View Report
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-3 col-md-6">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <div class="avatar-sm mx-auto mb-3">
                                            <span class="avatar-title rounded-circle bg-success-subtle text-success fs-4">
                                                <i class="ri-task-line"></i>
                                            </span>
                                        </div>
                                        <h4 class="mb-1">Task Report</h4>
                                        <p class="text-muted mb-3">Tasks progress and completion analysis</p>
                                        <a href="{{ route('daily-work.reports.tasks') }}" class="btn btn-success btn-sm">
                                            View Report
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-3 col-md-6">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <div class="avatar-sm mx-auto mb-3">
                                            <span class="avatar-title rounded-circle bg-warning-subtle text-warning fs-4">
                                                <i class="ri-star-line"></i>
                                            </span>
                                        </div>
                                        <h4 class="mb-1">Performance Report</h4>
                                        <p class="text-muted mb-3">Employee performance analysis</p>
                                        <a href="{{ route('daily-work.reports.performance') }}" class="btn btn-warning btn-sm">
                                            View Report
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-3 col-md-6">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <div class="avatar-sm mx-auto mb-3">
                                            <span class="avatar-title rounded-circle bg-info-subtle text-info fs-4">
                                                <i class="ri-download-cloud-line"></i>
                                            </span>
                                        </div>
                                        <h4 class="mb-1">Export Data</h4>
                                        <p class="text-muted mb-3">Download reports in Excel format</p>
                                        <a href="{{ route('daily-work.reports.export.daily-work') }}" class="btn btn-info btn-sm">
                                            Export Excel
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection