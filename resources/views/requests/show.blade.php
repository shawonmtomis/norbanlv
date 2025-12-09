@extends('layouts.vertical', ['title' => 'Request Details'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Asset Management', 'title' => 'Asset Request Details'])

    <div class="row">
        <div class="col-xl-4 order-xl-2">
            <!-- Approval Status -->
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-gradient-primary text-white">
                    <h6 class="card-title mb-0 text-white">
                        <i class="ti ti-check-circle me-2"></i>Approval Status
                    </h6>
                </div>
                <div class="card-body">
                    @if($request->approvals->count() > 0)
                        @foreach($request->approvals as $approval)
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0">
                                    <div class="avatar-xs">
                                        <span class="avatar-title rounded-circle bg-{{ $approval->decision === 'approved' ? 'success' : 'danger' }} text-white">
                                            <i class="ti ti-{{ $approval->decision === 'approved' ? 'check' : 'x' }}"></i>
                                        </span>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1">{{ $approval->approver->name ?? 'Unknown' }}</h6>
                                    <p class="text-muted mb-0">{{ ucfirst($approval->decision) }} on {{ $approval->decided_at ? $approval->decided_at->format('M d, Y') : $approval->created_at->format('M d, Y') }}</p>
                                    @if($approval->comment)
                                        <small class="text-muted">{{ $approval->comment }}</small>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center text-muted py-3">
                            <i class="ti ti-clock display-6"></i>
                            <p class="mt-2">Waiting for approval</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            @if(auth()->user() && in_array($request->status, ['submitted', 'manager_approved']))
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-gradient-info text-white">
                        <h6 class="card-title mb-0 text-white">
                            <i class="ti ti-settings me-2"></i>Approval Actions
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            @if($request->status === 'submitted')
                                <button class="btn btn-success btn-sm">
                                    <i class="ti ti-check me-1"></i>Approve
                                </button>
                                <button class="btn btn-danger btn-sm">
                                    <i class="ti ti-x me-1"></i>Reject
                                </button>
                            @elseif($request->status === 'manager_approved')
                                <button class="btn btn-success btn-sm">
                                    <i class="ti ti-check me-1"></i>Final Approve
                                </button>
                                <button class="btn btn-danger btn-sm">
                                    <i class="ti ti-x me-1"></i>Reject
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <!-- Request Timeline -->
            <div class="card shadow-sm">
                <div class="card-header bg-gradient-warning text-white">
                    <h6 class="card-title mb-0 text-white">
                        <i class="ti ti-history me-2"></i>Request Timeline
                    </h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Request Created</h6>
                                <p class="text-muted mb-0">{{ $request->created_at->format('M d, Y - h:i A') }}</p>
                            </div>
                        </div>
                        
                        @foreach($request->approvals as $approval)
                            <div class="timeline-item">
                                <div class="timeline-marker bg-{{ $approval->decision === 'approved' ? 'success' : 'danger' }}"></div>
                                <div class="timeline-content">
                                    <h6 class="mb-1">{{ ucfirst($approval->decision) }} by {{ $approval->approver->name ?? 'Unknown' }}</h6>
                                    <p class="text-muted mb-0">{{ $approval->decided_at ? $approval->decided_at->format('M d, Y - h:i A') : $approval->created_at->format('M d, Y - h:i A') }}</p>
                                    @if($approval->comment)
                                        <small class="text-muted">{{ $approval->comment }}</small>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                        
                        @if($request->status === 'fulfilled')
                            <div class="timeline-item">
                                <div class="timeline-marker bg-success"></div>
                                <div class="timeline-content">
                                    <h6 class="mb-1">Request Fulfilled</h6>
                                    <p class="text-muted mb-0">{{ $request->updated_at->format('M d, Y - h:i A') }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-8 order-xl-1">
            <!-- Main Request Card -->
            <div class="card shadow-sm">
                <div class="card-header bg-gradient-primary text-white">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <div>
                            <h4 class="card-title mb-1 text-white">
                                <i class="ti ti-file-text me-2"></i>{{ $request->request_no }}
                            </h4>
                            <p class="mb-0 opacity-75">Asset Request Details</p>
                        </div>
                        <div class="btn-group">
                            @if(in_array($request->status, ['draft', 'submitted']))
                                <a href="{{ route('requests.edit', $request) }}" class="btn btn-light btn-sm">
                                    <i class="ti ti-edit me-1"></i> Edit
                                </a>
                            @endif
                            <a href="{{ route('requests.index') }}" class="btn btn-outline-light btn-sm">
                                <i class="ti ti-arrow-left me-1"></i> Back
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @php
                        $statusColors = [
                            'draft' => 'secondary',
                            'submitted' => 'info',
                            'manager_approved' => 'primary',
                            'manager_rejected' => 'danger',
                            'assetmgr_approved' => 'success',
                            'assetmgr_rejected' => 'danger',
                            'fulfillment_in_progress' => 'warning',
                            'fulfilled' => 'success',
                            'cancelled' => 'dark'
                        ];
                        $priorityColors = [
                            'low' => 'success',
                            'normal' => 'info',
                            'high' => 'danger'
                        ];
                    @endphp
                    <!-- Request Information Cards -->
                    <div class="row g-4 mb-4">
                        <!-- Basic Info Card -->
                        <div class="col-md-6">
                            <div class="card bg-light border-0 h-100">
                                <div class="card-body">
                                    <h6 class="card-title text-primary mb-3">
                                        <i class="ti ti-info-circle me-2"></i>Request Information
                                    </h6>
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <div class="d-flex align-items-center p-2 rounded bg-white">
                                                <div class="avatar-xs bg-primary rounded me-3">
                                                    <i class="ti ti-hash text-white"></i>
                                                </div>
                                                <div>
                                                    <small class="text-muted d-block">Request Number</small>
                                                    <span class="fw-bold">{{ $request->request_no }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="d-flex align-items-center p-2 rounded bg-white">
                                                <div class="avatar-xs bg-{{ $statusColors[$request->status] ?? 'secondary' }} rounded me-3">
                                                    <i class="ti ti-flag-check text-white"></i>
                                                </div>
                                                <div>
                                                    <small class="text-muted d-block">Current Status</small>
                                                    <span class="badge bg-{{ $statusColors[$request->status] ?? 'secondary' }}">
                                                        {{ ucfirst(str_replace('_', ' ', $request->status)) }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="d-flex align-items-center p-2 rounded bg-white">
                                                <div class="avatar-xs bg-{{ $priorityColors[$request->priority] ?? 'info' }} rounded me-3">
                                                    <i class="ti ti-flag text-white"></i>
                                                </div>
                                                <div>
                                                    <small class="text-muted d-block">Priority Level</small>
                                                    <span class="badge bg-{{ $priorityColors[$request->priority] ?? 'info' }}">
                                                        {{ ucfirst($request->priority) }} Priority
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="d-flex align-items-center p-2 rounded bg-white">
                                                <div class="avatar-xs bg-warning rounded me-3">
                                                    <i class="ti ti-calendar text-white"></i>
                                                </div>
                                                <div>
                                                    <small class="text-muted d-block">Needed By</small>
                                                    @if($request->needed_by)
                                                        <span class="fw-medium">{{ $request->needed_by->format('F d, Y') }}</span>
                                                        <br><small class="text-muted">{{ $request->needed_by->diffForHumans() }}</small>
                                                    @else
                                                        <span class="text-muted">Not specified</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- People & Department Card -->
                        <div class="col-md-6">
                            <div class="card bg-light border-0 h-100">
                                <div class="card-body">
                                    <h6 class="card-title text-primary mb-3">
                                        <i class="ti ti-users me-2"></i>People & Department
                                    </h6>
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <div class="d-flex align-items-center p-2 rounded bg-white">
                                                <div class="avatar-xs bg-info rounded me-3">
                                                    <i class="ti ti-user text-white"></i>
                                                </div>
                                                <div>
                                                    <small class="text-muted d-block">Requested By</small>
                                                    <span class="fw-medium">{{ $request->requester->name ?? 'Unknown' }}</span>
                                                    @if($request->requester->email)
                                                        <br><small class="text-muted">{{ $request->requester->email }}</small>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="d-flex align-items-center p-2 rounded bg-white">
                                                <div class="avatar-xs bg-success rounded me-3">
                                                    <i class="ti ti-user-circle text-white"></i>
                                                </div>
                                                <div>
                                                    <small class="text-muted d-block">Requested For</small>
                                                    @if($request->requestedFor)
                                                        <span class="fw-medium">{{ $request->requestedFor->name }}</span>
                                                        <br><small class="text-muted">{{ $request->requestedFor->email }}</small>
                                                    @else
                                                        <span class="fw-medium text-success">Self Request</span>
                                                        <br><small class="text-muted">Requesting for own use</small>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="d-flex align-items-center p-2 rounded bg-white">
                                                <div class="avatar-xs bg-secondary rounded me-3">
                                                    <i class="ti ti-building text-white"></i>
                                                </div>
                                                <div>
                                                    <small class="text-muted d-block">Department</small>
                                                    @if($request->department)
                                                        <span class="badge bg-info">{{ $request->department->name }}</span>
                                                    @else
                                                        <span class="text-muted">Not specified</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="d-flex align-items-center p-2 rounded bg-white">
                                                <div class="avatar-xs bg-dark rounded me-3">
                                                    <i class="ti ti-clock text-white"></i>
                                                </div>
                                                <div>
                                                    <small class="text-muted d-block">Request Created</small>
                                                    <span class="fw-medium">{{ $request->created_at->format('F d, Y') }}</span>
                                                    <br><small class="text-muted">{{ $request->created_at->diffForHumans() }}</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Requested Items -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0 text-primary">
                                <i class="ti ti-list me-2"></i>Requested Items
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Asset Type</th>
                                            <th>What Requested</th>
                                            <th>Quantity</th>
                                            <th>Justification</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($request->items as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    @if($item->assetType)
                                                        <span class="badge bg-secondary">{{ $item->assetType->name }}</span>
                                                    @else
                                                        <span class="text-muted">Not specified</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($item->catalog_sku)
                                                        <div class="fw-medium">{{ $item->catalog_sku }}</div>
                                                    @else
                                                        <span class="text-muted">General item</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="badge bg-primary">{{ $item->quantity }}</span>
                                                </td>
                                                <td>
                                                    @if($item->justification)
                                                        {{ $item->justification }}
                                                    @else
                                                        <span class="text-muted">No justification provided</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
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

@section('style')
<style>
/* Card Header Gradients */
.bg-gradient-primary {
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
}

.bg-gradient-info {
    background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
}

/* Card Enhancements */
.card {
    border: none;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.card:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

/* Avatar Icons */
.avatar-xs {
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.avatar-lg {
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Table Enhancements */
.table-primary th {
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
    color: white;
    border: none;
    font-weight: 600;
}

.table-hover tbody tr:hover {
    background-color: rgba(59, 130, 246, 0.1);
    transform: translateY(-1px);
    transition: all 0.2s ease;
}

/* Badge Improvements */
.badge {
    font-weight: 500;
    letter-spacing: 0.5px;
}

/* Timeline Styles */
.timeline {
    position: relative;
    padding-left: 2rem;
}

.timeline:before {
    content: '';
    position: absolute;
    left: 1rem;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #dee2e6;
}

.timeline-item {
    position: relative;
    margin-bottom: 2rem;
}

.timeline-marker {
    position: absolute;
    left: -2.25rem;
    top: 0;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 2px solid #fff;
}

.timeline-content {
    margin-left: 0.5rem;
}
</style>
@endsection