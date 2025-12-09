@extends('layouts.vertical', ['title' => 'Asset Requests'])

@section('content')
    @php
        $isAdmin = auth()->user()->email === 'admin@example.com' || 
                   auth()->user()->name === 'Administrator' ||
                   str_contains(auth()->user()->email, 'admin');
    @endphp
    
    @if($isAdmin)
        @include('layouts.partials.page-title', ['subtitle' => 'Asset Management', 'title' => 'All Asset Requests'])
    @else
        @include('layouts.partials.page-title', ['subtitle' => 'Asset Management', 'title' => 'My Asset Requests'])
    @endif

    <div class="row">
        <div class="col-12">
            <!-- Quick Actions Card -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h5 class="mb-2">
                                <i class="ti ti-user me-2"></i>Welcome back!
                            </h5>
                            <p class="text-muted mb-0">Need new equipment or assets? Submit a request and track its progress here.</p>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <a href="{{ route('requests.create') }}" class="btn btn-primary btn-sm">
                                <i class="ti ti-plus me-2"></i>New Request
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center w-100">
                    @if($isAdmin)
                        <h4 class="card-title mb-0">
                            <i class="ti ti-list me-2"></i>All Requests
                        </h4>
                    @else
                        <h4 class="card-title mb-0">
                            <i class="ti ti-list me-2"></i>My Requests
                        </h4>
                    @endif
                        <div class="btn-group">
                            <button type="button" class="btn btn-outline-primary btn-sm active" onclick="filterRequests('my')">
                                <i class="ti ti-user me-1"></i>My Requests
                            </button>
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="filterRequests('all')">
                                <i class="ti ti-users me-1"></i>All Requests
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('ok'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="ti ti-check-circle me-2"></i>{{ session('ok') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- User-Focused Statistics -->
                    <div class="row mb-4">
                        <div class="col-xl-3 col-md-6">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <i class="ti ti-file-text display-6"></i>
                                        </div>
                                        <div class="flex-grow-1 ms-3 text-end">
                                            <h4 class="mb-0">{{ $requests->where('requester_id', auth()->id())->count() }}</h4>
                                            <p class="mb-0 opacity-90">My Total Requests</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <i class="ti ti-clock display-6"></i>
                                        </div>
                                        <div class="flex-grow-1 ms-3 text-end">
                                            @php
                                                $pendingCount = $requests->where('requester_id', auth()->id())->whereIn('status', ['submitted', 'manager_approved', 'fulfillment_in_progress'])->count();
                                            @endphp
                                            <h4 class="mb-0">{{ $pendingCount }}</h4>
                                            <p class="mb-0 opacity-90">Pending Requests</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <i class="ti ti-circle-check display-6"></i>
                                        </div>
                                        <div class="flex-grow-1 ms-3 text-end">
                                            @php
                                                $approvedCount = $requests->where('requester_id', auth()->id())->whereIn('status', ['manager_approved', 'assetmgr_approved'])->count();
                                            @endphp
                                            <h4 class="mb-0">{{ $approvedCount }}</h4>
                                            <p class="mb-0 opacity-90">Approved Requests</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <i class="ti ti-check display-6"></i>
                                        </div>
                                        <div class="flex-grow-1 ms-3 text-end">
                                            @php
                                                $fulfilledCount = $requests->where('requester_id', auth()->id())->where('status', 'fulfilled')->count();
                                            @endphp
                                            <h4 class="mb-0">{{ $fulfilledCount }}</h4>
                                            <p class="mb-0 opacity-90">Completed Requests</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Admin/Manager Additional Statistics (Only for Admin View) -->
                    @if($isAdmin)
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="text-muted mb-3"><i class="ti ti-chart-bar me-2"></i>System Overview</h6>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <div class="card border-start border-warning border-4 bg-light-warning">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <div class="avatar-sm rounded-circle bg-warning">
                                                    <span class="avatar-title bg-warning rounded-circle">
                                                        <i class="ti ti-clock text-white"></i>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="mb-0">All Pending Requests</h6>
                                                <p class="text-muted mb-0">{{ $requests->whereIn('status', ['submitted', 'manager_approved', 'fulfillment_in_progress'])->count() }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <div class="card border-start border-success border-4 bg-light-success">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <div class="avatar-sm rounded-circle bg-success">
                                                    <span class="avatar-title bg-success rounded-circle">
                                                        <i class="ti ti-check text-white"></i>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="mb-0">All Approved Requests</h6>
                                                <p class="text-muted mb-0">{{ $requests->whereIn('status', ['manager_approved', 'assetmgr_approved'])->count() }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-md-6">
                                <div class="card border-start border-danger border-4 bg-light-danger">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <div class="avatar-sm rounded-circle bg-danger">
                                                    <span class="avatar-title bg-danger rounded-circle">
                                                        <i class="ti ti-exclamation-circle text-white"></i>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="mb-0">High Priority Requests</h6>
                                                <p class="text-muted mb-0">{{ $requests->where('priority', 'high')->count() }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Requests Table -->
                    @if($requests->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th>
                                            <i class="ti ti-file-text me-1"></i>Request Details
                                        </th>
                                        <th class="d-none d-md-table-cell">
                                            <i class="ti ti-calendar me-1"></i>When Needed
                                        </th>
                                        <th>
                                            <i class="ti ti-flag-check me-1"></i>Status
                                        </th>
                                        <th class="d-none d-lg-table-cell">
                                            <i class="ti ti-package me-1"></i>What Requested
                                        </th>
                                        @if($isAdmin)
                                            <th class="d-none d-lg-table-cell">
                                                <i class="ti ti-user me-1"></i>Requester
                                            </th>
                                        @endif
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($requests as $r)
                                        <tr>
                                            <!-- Request Details Column -->
                                            <td>
                                                <div class="d-flex flex-column">
                                                    <div class="fw-bold text-primary mb-1">{{ $r->request_no }}</div>
                                                    <div class="d-flex align-items-center mb-1">
                                                        @php
                                                            $priorityColors = [
                                                                'low' => 'success',
                                                                'normal' => 'info', 
                                                                'high' => 'danger'
                                                            ];
                                                            $priorityColor = $priorityColors[$r->priority] ?? 'secondary';
                                                        @endphp
                                                        <span class="badge bg-{{ $priorityColor }} me-2">
                                                            {{ ucfirst($r->priority) }} Priority
                                                        </span>
                                                        @if($r->requester_id === auth()->id())
                                                            <span class="badge bg-primary">My Request</span>
                                                        @endif
                                                    </div>
                                                    <small class="text-muted">
                                                        @if($r->requestedFor && $r->requestedFor->id !== $r->requester_id)
                                                            For: {{ $r->requestedFor->name }}
                                                        @else
                                                            Self Request
                                                        @endif
                                                        • Created {{ $r->created_at->diffForHumans() }}
                                                    </small>
                                                </div>
                                            </td>

                                            <!-- When Needed Column -->
                                            <td class="d-none d-md-table-cell">
                                                @if($r->needed_by)
                                                    <div class="fw-medium">{{ $r->needed_by->format('M d, Y') }}</div>
                                                    <small class="text-muted">{{ $r->needed_by->diffForHumans() }}</small>
                                                @else
                                                    <span class="text-muted">Not specified</span>
                                                @endif
                                            </td>

                                            <!-- Status Column -->
                                            <td>
                                                @php
                                                    $statusConfig = [
                                                        'draft' => ['color' => 'secondary', 'icon' => 'edit', 'text' => 'Draft'],
                                                        'submitted' => ['color' => 'info', 'icon' => 'send', 'text' => 'Under Review'],
                                                        'manager_approved' => ['color' => 'primary', 'icon' => 'check', 'text' => 'Manager Approved'],
                                                        'manager_rejected' => ['color' => 'danger', 'icon' => 'x', 'text' => 'Manager Rejected'],
                                                        'assetmgr_approved' => ['color' => 'success', 'icon' => 'check-circle', 'text' => 'Approved'],
                                                        'assetmgr_rejected' => ['color' => 'danger', 'icon' => 'x-circle', 'text' => 'Rejected'],
                                                        'fulfillment_in_progress' => ['color' => 'warning', 'icon' => 'clock', 'text' => 'Processing'],
                                                        'fulfilled' => ['color' => 'success', 'icon' => 'check', 'text' => 'Completed'],
                                                        'cancelled' => ['color' => 'dark', 'icon' => 'ban', 'text' => 'Cancelled']
                                                    ];
                                                    $config = $statusConfig[$r->status] ?? $statusConfig['draft'];
                                                @endphp
                                                <span class="badge bg-{{ $config['color'] }}">
                                                    <i class="ti ti-{{ $config['icon'] }} me-1"></i>{{ $config['text'] }}
                                                </span>
                                            </td>

                                            <!-- What Requested Column -->
                                            <td class="d-none d-lg-table-cell">
                                                <div class="d-flex align-items-center">
                                                    <i class="ti ti-package me-2 text-muted"></i>
                                                    <div>
                                                        <div class="fw-medium">{{ $r->items_count }} {{ Str::plural('Item', $r->items_count) }}</div>
                                                        <small class="text-muted">Total Qty: {{ $r->qty_total }}</small>
                                                    </div>
                                                </div>
                                            </td>

                                            <!-- Requester Column (Admin View Only) -->
                                            @if($isAdmin)
                                                <td class="d-none d-lg-table-cell">
                                                    <div class="d-flex align-items-center">
                                                        <i class="ti ti-user me-2 text-muted"></i>
                                                        <div>
                                                            <div class="fw-medium">{{ $r->requester->name }}</div>
                                                            <small class="text-muted">{{ $r->requester->email }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                            @endif

                                            <!-- Actions Column -->
                                            <td class="text-center">
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('requests.show', $r) }}" 
                                                       class="btn btn-sm btn-primary" 
                                                       title="View Details"
                                                       data-bs-toggle="tooltip">
                                                        <i class="ti ti-eye"></i>
                                                        <span class="d-none d-sm-inline ms-1">View</span>
                                                    </a>
                                                    @if(in_array($r->status, ['draft', 'submitted']) && $r->requester_id === auth()->id())
                                                        <a href="{{ route('requests.edit', $r) }}" 
                                                           class="btn btn-sm btn-outline-warning" 
                                                           title="Edit Request"
                                                           data-bs-toggle="tooltip">
                                                            <i class="ti ti-edit"></i>
                                                        </a>
                                                    @endif
                                                    @if($r->status === 'draft' && $r->requester_id === auth()->id())
                                                        <form action="{{ route('requests.destroy', $r) }}" method="POST" class="d-inline" 
                                                              onsubmit="return confirm('Are you sure you want to delete this request?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" 
                                                                    class="btn btn-sm btn-outline-danger" 
                                                                    title="Delete Request"
                                                                    data-bs-toggle="tooltip">
                                                                <i class="ti ti-trash"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <!-- Empty State -->
                        <div class="text-center py-5">
                            <div class="avatar-lg mx-auto mb-4">
                                <span class="avatar-title rounded-circle bg-light text-muted">
                                    <i class="ti ti-file-text display-4"></i>
                                </span>
                            </div>
                            <h5 class="mb-3">No Asset Requests Yet</h5>
                            <p class="text-muted mb-4">You haven't submitted any asset requests yet. Click the button below to create your first request.</p>
                            <a href="{{ route('requests.create') }}" class="btn btn-primary btn-sm">
                                <i class="ti ti-plus me-2"></i>Create Your First Request
                            </a>
                        </div>
                    @endif

                    <!-- Pagination -->
                    @if($requests->count() > 0)
                        <div class="d-flex justify-content-center mt-4">
                            {{ $requests->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
<script>
function filterRequests(type) {
    // Remove active class from all buttons
    document.querySelectorAll('.btn-group button').forEach(btn => {
        btn.classList.remove('active');
    });
    
    // Add active class to clicked button
    event.target.classList.add('active');
    
    // For now, just show/hide rows based on user
    const rows = document.querySelectorAll('tbody tr');
    const currentUserId = {{ auth()->id() ?? 'null' }};
    
    if (type === 'my') {
        rows.forEach(row => {
            if (row.classList.contains('table-warning')) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    } else {
        rows.forEach(row => {
            row.style.display = '';
        });
    }
}

// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@endsection