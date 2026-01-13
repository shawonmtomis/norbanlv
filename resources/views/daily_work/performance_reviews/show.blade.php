@extends('layouts.vertical', ['title' => 'Show Performance Review'])

@section('content')
<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-0">Performance Review Details</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('daily-work.dashboard') }}">Daily Work</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('daily-work.performance-reviews.index') }}">Performance Reviews</a></li>
                            <li class="breadcrumb-item active">Details</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Review for {{ $performanceReview->user->full_name ?? 'N/A' }}</h4>
                        <div>
                            @can('update', $performanceReview)
                                <a href="{{ route('daily-work.performance-reviews.edit', $performanceReview) }}" 
                                   class="btn btn-primary btn-sm">
                                    <i class="ri-edit-line"></i> Edit
                                </a>
                            @endcan
                        </div>
                    </div>
                    <div class="card-body">
                        
                        <!-- Review Details -->
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="40%">Review Period:</th>
                                        <td>{{ $performanceReview->review_month ?? 'N/A' }}/{{ $performanceReview->review_year ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Employee:</th>
                                        <td>{{ $performanceReview->user->full_name ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Total Hours Logged:</th>
                                        <td><span class="badge bg-primary-subtle text-primary">{{ number_format($performanceReview->total_hours_logged ?? 0, 1) }}h</span></td>
                                    </tr>
                                    <tr>
                                        <th>Tasks Completed:</th>
                                        <td><span class="badge bg-success-subtle text-success">{{ $performanceReview->total_tasks_completed ?? 0 }} tasks</span></td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="40%">Work Days:</th>
                                        <td>{{ $performanceReview->total_work_days ?? 0 }} days</td>
                                    </tr>
                                    <tr>
                                        <th>Average Daily Hours:</th>
                                        <td>{{ number_format($performanceReview->avg_daily_hours ?? 0, 1) }}h</td>
                                    </tr>
                                    <tr>
                                        <th>Supervisor Score:</th>
                                        <td>
                                            @if($performanceReview->supervisor_score)
                                                <span class="badge bg-warning-subtle text-warning fs-6">
                                                    {{ number_format($performanceReview->supervisor_score, 1) }}/100
                                                </span>
                                            @else
                                                <span class="text-muted">Not scored</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Status:</th>
                                        <td>
                                            @php
                                                $statusColors = [
                                                    'draft' => 'secondary',
                                                    'submitted' => 'warning', 
                                                    'locked' => 'success'
                                                ];
                                                $color = $statusColors[$performanceReview->status] ?? 'secondary';
                                            @endphp
                                            <span class="badge bg-{{ $color }}-subtle text-{{ $color }}">
                                                {{ ucfirst($performanceReview->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <!-- Supervisor Comments -->
                        @if($performanceReview->supervisor_comments)
                            <div class="mt-4">
                                <h5>Supervisor Comments</h5>
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <p class="mb-0">{{ $performanceReview->supervisor_comments }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Review History -->
                        <div class="mt-4">
                            <h5>Review Timeline</h5>
                            <div class="timeline">
                                <div class="timeline-item">
                                    <div class="timeline-marker bg-primary"></div>
                                    <div class="timeline-content">
                                        <h6 class="mb-1">Review Created</h6>
                                        <p class="text-muted mb-1">{{ $performanceReview->created_at->format('M d, Y \a\t H:i') }}</p>
                                        <small class="text-muted">by {{ $performanceReview->creator->full_name ?? 'System' }}</small>
                                    </div>
                                </div>
                                
                                @if($performanceReview->submitted_at)
                                    <div class="timeline-item">
                                        <div class="timeline-marker bg-warning"></div>
                                        <div class="timeline-content">
                                            <h6 class="mb-1">Review Submitted</h6>
                                            <p class="text-muted mb-1">{{ $performanceReview->submitted_at->format('M d, Y \a\t H:i') }}</p>
                                            <small class="text-muted">Status changed to submitted</small>
                                        </div>
                                    </div>
                                @endif
                                
                                @if($performanceReview->reviewedBy)
                                    <div class="timeline-item">
                                        <div class="timeline-marker bg-success"></div>
                                        <div class="timeline-content">
                                            <h6 class="mb-1">Review Completed</h6>
                                            <p class="text-muted mb-1">{{ $performanceReview->updated_at->format('M d, Y \a\t H:i') }}</p>
                                            <small class="text-muted">by {{ $performanceReview->reviewedBy->full_name }}</small>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-end mt-4">
                            <a href="{{ route('daily-work.performance-reviews.index') }}" class="btn btn-secondary">
                                <i class="ri-arrow-left-line"></i> Back to List
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('styles')
<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -35px;
    top: 5px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 2px solid white;
    box-shadow: 0 0 0 2px #e9ecef;
}

.timeline::before {
    content: '';
    position: absolute;
    left: -29px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e9ecef;
}

.timeline-item:last-child::after {
    content: '';
    position: absolute;
    left: -29px;
    top: 20px;
    bottom: -20px;
    width: 2px;
    background: white;
}
</style>
@endpush