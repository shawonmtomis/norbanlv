@extends('layouts.vertical', ['title' => 'Performance Reviews'])

@section('content')
<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="mb-0">Performance Reviews</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('daily-work.dashboard') }}">Daily Work</a></li>
                            <li class="breadcrumb-item active">Performance Reviews</li>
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
                        <h4 class="card-title mb-0">Performance Reviews Management</h4>
                        @can('create', App\Models\DailyWork\PerformanceReview::class)
                            <div>
                                <a href="{{ route('daily-work.performance-reviews.create') }}" class="btn btn-primary">
                                    <i class="ri-add-line"></i> Create Review
                                </a>
                            </div>
                        @endcan
                    </div>
                    <div class="card-body">
                        
                        <!-- Filter Form -->
                        <form method="GET" class="mb-4">
                            <div class="row g-3">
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
                                <div class="col-md-3">
                                    <label class="form-label">Status</label>
                                    <select class="form-select" name="status">
                                        <option value="">All Status</option>
                                        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                        <option value="submitted" {{ request('status') == 'submitted' ? 'selected' : '' }}>Submitted</option>
                                        <option value="locked" {{ request('status') == 'locked' ? 'selected' : '' }}>Locked</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Year</label>
                                    <select class="form-select" name="review_year">
                                        <option value="">All Years</option>
                                        @for($year = date('Y'); $year >= date('Y') - 2; $year--)
                                            <option value="{{ $year }}" 
                                                {{ request('review_year') == $year ? 'selected' : '' }}>
                                                {{ $year }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="col-md-3 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary me-2">
                                        <i class="ri-filter-3-line"></i> Filter
                                    </button>
                                    <a href="{{ route('daily-work.performance-reviews.index') }}" class="btn btn-secondary">
                                        <i class="ri-refresh-line"></i> Reset
                                    </a>
                                </div>
                            </div>
                        </form>

                        <!-- Performance Reviews Table -->
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>User</th>
                                        <th>Review Period</th>
                                        <th>Total Hours</th>
                                        <th>Tasks Completed</th>
                                        <th>Score</th>
                                        <th>Status</th>
                                        <th>Reviewed By</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($performanceReviews ?? [] as $review)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div>
                                                        <h6 class="mb-1">{{ $review->user->full_name ?? 'N/A' }}</h6>
                                                        <span class="text-muted small">{{ $review->user->email ?? '' }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="fw-medium">{{ $review->review_month ?? 'N/A' }}/{{ $review->review_year ?? 'N/A' }}</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-primary-subtle text-primary">
                                                    {{ number_format($review->total_hours_logged ?? 0, 1) }}h
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-success-subtle text-success">
                                                    {{ $review->total_tasks_completed ?? 0 }} tasks
                                                </span>
                                            </td>
                                            <td>
                                                @if($review->supervisor_score)
                                                    <span class="badge bg-warning-subtle text-warning">
                                                        {{ number_format($review->supervisor_score, 1) }}/100
                                                    </span>
                                                @else
                                                    <span class="text-muted">Not scored</span>
                                                @endif
                                            </td>
                                            <td>
                                                @php
                                                    $statusColors = [
                                                        'draft' => 'secondary',
                                                        'submitted' => 'warning', 
                                                        'locked' => 'success'
                                                    ];
                                                    $color = $statusColors[$review->status] ?? 'secondary';
                                                @endphp
                                                <span class="badge bg-{{ $color }}-subtle text-{{ $color }}">
                                                    {{ ucfirst($review->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                {{ $review->reviewedBy->full_name ?? 'Not reviewed' }}
                                            </td>
                                            <td>
                                                <div class="dropdown">
                                                    <button class="btn btn-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                        <i class="ri-more-2-fill"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        @can('view', $review)
                                                            <li><a class="dropdown-item" href="{{ route('daily-work.performance-reviews.show', $review) }}">
                                                                <i class="ri-eye-line me-2"></i>View
                                                            </a></li>
                                                        @endcan
                                                        @can('update', $review)
                                                            <li><a class="dropdown-item" href="{{ route('daily-work.performance-reviews.edit', $review) }}">
                                                                <i class="ri-edit-line me-2"></i>Edit
                                                            </a></li>
                                                        @endcan
                                                        @can('delete', $review)
                                                            <li><hr class="dropdown-divider"></li>
                                                            <li><a class="dropdown-item text-danger" href="#" 
                                                                onclick="confirmDelete('{{ route('daily-work.performance-reviews.destroy', $review) }}')">
                                                                <i class="ri-delete-bin-line me-2"></i>Delete
                                                            </a></li>
                                                        @endcan
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-4">
                                                <div class="empty-state">
                                                    <i class="ri-file-list-line fs-48 text-muted"></i>
                                                    <h5 class="mt-3">No performance reviews found</h5>
                                                    <p class="text-muted">No performance reviews match your current filters.</p>
                                                    @can('create', App\Models\DailyWork\PerformanceReview::class)
                                                        <a href="{{ route('daily-work.performance-reviews.create') }}" class="btn btn-primary">
                                                            Create First Review
                                                        </a>
                                                    @endcan
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if(isset($performanceReviews) && method_exists($performanceReviews, 'links'))
                            <div class="d-flex justify-content-center mt-3">
                                {{ $performanceReviews->links() }}
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script>
function confirmDelete(url) {
    if (confirm('Are you sure you want to delete this performance review?')) {
        let form = document.createElement('form');
        form.method = 'POST';
        form.action = url;
        
        let csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        
        let methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        
        form.appendChild(csrfToken);
        form.appendChild(methodField);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endpush
@endsection