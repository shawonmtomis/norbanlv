@extends('layouts.vertical', ['title' => 'Daily Work Entries'])

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3">Daily Work Entries</h1>
            <div class="btn-group" role="group">
                @can('create', App\Models\DailyWork\DailyWork::class)
                    <a href="{{ route('daily-work.daily-works.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i> Add Daily Work
                    </a>
                @endcan
                @if(auth()->user()->role !== 'User')
                    <a href="{{ route('daily-work.reports.daily-work') }}" class="btn btn-info">
                        <i class="bi bi-download"></i> Export Report
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('daily-work.daily-works.index') }}">
            <div class="row">
                <div class="col-md-3">
                    <label for="from_date" class="form-label">From Date</label>
                    <input type="date" class="form-control" id="from_date" name="from_date" value="{{ request('from_date') }}">
                </div>
                <div class="col-md-3">
                    <label for="to_date" class="form-label">To Date</label>
                    <input type="date" class="form-control" id="to_date" name="to_date" value="{{ request('to_date') }}">
                </div>
                @if(auth()->user()->role !== 'User')
                    <div class="col-md-2">
                        <label for="user_id" class="form-label">User</label>
                        <select class="form-select" id="user_id" name="user_id">
                            <option value="">All Users</option>
                            <!-- Users will be populated via AJAX or passed from controller -->
                        </select>
                    </div>
                @endif
                <div class="col-md-2">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">All Statuses</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-outline-primary me-2">Filter</button>
                    <a href="{{ route('daily-work.daily-works.index') }}" class="btn btn-outline-secondary">Clear</a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Summary -->
@if($summary)
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-light">
            <div class="card-body">
                <h6>Total Entries</h6>
                <h4 class="text-primary">{{ $summary['total_entries'] }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-light">
            <div class="card-body">
                <h6>Total Hours</h6>
                <h4 class="text-success">{{ $summary['total_hours'] }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-light">
            <div class="card-body">
                <h6>Approved</h6>
                <h4 class="text-info">{{ $summary['approved_entries'] }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-light">
            <div class="card-body">
                <h6>Approval Rate</h6>
                <h4 class="text-warning">{{ $summary['approval_rate'] }}%</h4>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Bulk Actions (for Supervisors/Admins) -->
@if(auth()->user()->role !== 'User')
<div class="card mb-4" id="bulkActionsCard" style="display: none;">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
            <span id="selectedCount">0 items selected</span>
            <div class="btn-group">
                <button type="button" class="btn btn-success" onclick="bulkApprove()">Approve Selected</button>
                <button type="button" class="btn btn-danger" onclick="bulkReject()">Reject Selected</button>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Daily Works Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped" id="dailyWorksTable">
                <thead>
                    <tr>
                        @if(auth()->user()->role !== 'User')
                            <th>
                                <input type="checkbox" id="selectAll" onchange="toggleSelectAll()">
                            </th>
                        @endif
                        <th>Date</th>
                        <th>User</th>
                        <th>Order</th>
                        <th>Task</th>
                        <th>Hours</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Approved By</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dailyWorks as $work)
                        <tr>
                            @if(auth()->user()->role !== 'User')
                                <td>
                                    <input type="checkbox" class="row-checkbox" value="{{ $work->id }}" onchange="updateBulkActions()">
                                </td>
                            @endif
                            <td>{{ $work->work_date }}</td>
                            <td>{{ $work->user->name }}</td>
                            <td>
                                @if($work->order)
                                    {{ $work->order->style_number_name ?? 'Order #' . $work->order->id }}
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>
                                @if($work->task)
                                    {{ $work->task->name }}
                                @else
                                    <span class="text-muted">No Task</span>
                                @endif
                            </td>
                            <td>{{ $work->hours_worked }}h</td>
                            <td>{{ Str::limit($work->work_description, 50) }}</td>
                            <td>
                                <span class="badge bg-{{ $work->status === 'approved' ? 'success' : ($work->status === 'rejected' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($work->status) }}
                                </span>
                            </td>
                            <td>
                                @if($work->approvedBy && $work->approved_at)
                                    <small>{{ $work->approvedBy->full_name ?? $work->approvedBy->name ?? 'Unknown' }}<br>{{ $work->approved_at->format('M d, Y') }}</small>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    @can('view', $work)
                                        <a href="{{ route('daily-work.daily-works.show', $work) }}" class="btn btn-outline-info btn-sm" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    @endcan
                                    
                                    @can('update', $work)
                                        <a href="{{ route('daily-work.daily-works.edit', $work) }}" class="btn btn-outline-warning btn-sm" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    @endcan
                                    
                                    @can('approve', $work)
                                        @if($work->status === 'pending')
                                            <button type="button" class="btn btn-outline-success btn-sm" onclick="approveWork({{ $work->id }})" title="Approve">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-danger btn-sm" onclick="rejectWork({{ $work->id }})" title="Reject">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                        @endif
                                    @endcan
                                    
                                    @can('delete', $work)
                                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="deleteWork({{ $work->id }})" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role !== 'User' ? '10' : '9' }}" class="text-center text-muted py-4">
                                No daily work entries found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            {{ $dailyWorks->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Initialize DataTable
$(document).ready(function() {
    $('#dailyWorksTable').DataTable({
        "pageLength": 25,
        "order": [[1, "desc"]], // Sort by date descending
        "columnDefs": [
            { "orderable": false, "targets": [0, -1] } // Disable sorting for checkbox and actions columns
        ]
    });
});

// Bulk actions functions
function toggleSelectAll() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.row-checkbox');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAll.checked;
    });
    
    updateBulkActions();
}

function updateBulkActions() {
    const checkedBoxes = document.querySelectorAll('.row-checkbox:checked');
    const bulkActionsCard = document.getElementById('bulkActionsCard');
    const selectedCount = document.getElementById('selectedCount');
    
    if (checkedBoxes.length > 0) {
        bulkActionsCard.style.display = 'block';
        selectedCount.textContent = checkedBoxes.length + ' items selected';
    } else {
        bulkActionsCard.style.display = 'none';
    }
}

// Individual actions
function approveWork(workId) {
    if (confirm('Are you sure you want to approve this work entry?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/daily-work/daily-works/${workId}/approve`;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        form.appendChild(csrfToken);
        document.body.appendChild(form);
        form.submit();
    }
}

function rejectWork(workId) {
    const reason = prompt('Please provide a reason for rejection:');
    if (reason !== null && reason.trim() !== '') {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/daily-work/daily-works/${workId}/reject`;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        const reasonInput = document.createElement('input');
        reasonInput.type = 'hidden';
        reasonInput.name = 'reason';
        reasonInput.value = reason;
        
        form.appendChild(csrfToken);
        form.appendChild(reasonInput);
        document.body.appendChild(form);
        form.submit();
    }
}

function deleteWork(workId) {
    if (confirm('Are you sure you want to delete this work entry? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/daily-work/daily-works/${workId}`;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        
        form.appendChild(csrfToken);
        form.appendChild(methodInput);
        document.body.appendChild(form);
        form.submit();
    }
}

// Bulk actions
function bulkApprove() {
    const checkedBoxes = document.querySelectorAll('.row-checkbox:checked');
    const ids = Array.from(checkedBoxes).map(cb => cb.value);
    
    if (ids.length > 0 && confirm(`Are you sure you want to approve ${ids.length} selected work entries?`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/daily-work/daily-works/bulk-approve';
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        const idsInput = document.createElement('input');
        idsInput.type = 'hidden';
        idsInput.name = 'ids';
        idsInput.value = JSON.stringify(ids);
        
        form.appendChild(csrfToken);
        form.appendChild(idsInput);
        document.body.appendChild(form);
        form.submit();
    }
}

function bulkReject() {
    const checkedBoxes = document.querySelectorAll('.row-checkbox:checked');
    const ids = Array.from(checkedBoxes).map(cb => cb.value);
    const reason = prompt('Please provide a reason for rejecting these entries:');
    
    if (ids.length > 0 && reason !== null && reason.trim() !== '') {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/daily-work/daily-works/bulk-reject';
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        const idsInput = document.createElement('input');
        idsInput.type = 'hidden';
        idsInput.name = 'ids';
        idsInput.value = JSON.stringify(ids);
        
        const reasonInput = document.createElement('input');
        reasonInput.type = 'hidden';
        reasonInput.name = 'reason';
        reasonInput.value = reason;
        
        form.appendChild(csrfToken);
        form.appendChild(idsInput);
        form.appendChild(reasonInput);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endpush