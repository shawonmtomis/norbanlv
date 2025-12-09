@extends('layouts.vertical', ['title' => 'Maintenance Tickets'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Asset Management', 'title' => 'Maintenance Tickets'])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="card-title mb-0">
                            <i class="ti ti-tool me-2"></i>Maintenance Tickets
                        </h4>
                        <a href="{{ route('maintenance.create') }}" class="btn btn-primary btn-sm">
                            <i class="ti ti-plus me-1"></i> Create Ticket
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('ok'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="ti ti-check-circle me-2"></i>{{ session('ok') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-xl-3 col-md-6">
                            <div class="card border-start border-info border-4 bg-light-info">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <div class="avatar-sm rounded-circle bg-info">
                                                <span class="avatar-title bg-info rounded-circle">
                                                    <i class="ti ti-tool text-white"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-0">Total Tickets</h6>
                                            <p class="text-muted mb-0">{{ $tickets->total() }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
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
                                            <h6 class="mb-0">Open Tickets</h6>
                                            <p class="text-muted mb-0">{{ $tickets->whereNull('closed_at')->count() }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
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
                                            <h6 class="mb-0">Completed</h6>
                                            <p class="text-muted mb-0">{{ $tickets->whereNotNull('closed_at')->count() }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card border-start border-primary border-4 bg-light-primary">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <div class="avatar-sm rounded-circle bg-primary">
                                                <span class="avatar-title bg-primary rounded-circle">
                                                    <i class="ti ti-currency-dollar text-white"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-0">Total Cost</h6>
                                            <p class="text-muted mb-0">৳{{ number_format($tickets->sum('cost'), 2) }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Enhanced Table -->
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th><i class="ti ti-package me-1"></i>Asset</th>
                                    <th><i class="ti ti-category me-1"></i>Type</th>
                                    <th><i class="ti ti-truck me-1"></i>Vendor</th>
                                    <th><i class="ti ti-calendar me-1"></i>Opened</th>
                                    <th><i class="ti ti-calendar-check me-1"></i>Closed</th>
                                    <th><i class="ti ti-flag me-1"></i>Status</th>
                                    <th><i class="ti ti-currency-dollar me-1"></i>Cost</th>
                                    <th><i class="ti ti-settings me-1"></i>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tickets as $ticket)
                                    <tr>
                                        <td>
                                            <div class="fw-medium">{{ $ticket->asset->asset_tag }}</div>
                                            <small class="text-muted">{{ $ticket->asset->name }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">
                                                {{ ucfirst($ticket->type) }}
                                            </span>
                                        </td>
                                        <td>
                                            <i class="ti ti-truck me-1 text-muted"></i>
                                            {{ optional($ticket->vendor)->name ?? 'Internal' }}
                                        </td>
                                        <td>
                                            <div class="fw-medium">{{ $ticket->opened_at->format('M d, Y') }}</div>
                                            <small class="text-muted">{{ $ticket->opened_at->diffForHumans() }}</small>
                                        </td>
                                        <td>
                                            @if($ticket->closed_at)
                                                <div class="fw-medium text-success">{{ $ticket->closed_at->format('M d, Y') }}</div>
                                                <small class="text-muted">{{ $ticket->closed_at->diffForHumans() }}</small>
                                            @else
                                                <span class="text-warning">
                                                    <i class="ti ti-clock me-1"></i>Open
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $statusColors = [
                                                    'open' => 'warning',
                                                    'closed' => 'success',
                                                    'in_progress' => 'info'
                                                ];
                                                $statusColor = $statusColors[$ticket->status] ?? 'secondary';
                                            @endphp
                                            <span class="badge bg-{{ $statusColor }}">
                                                {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($ticket->cost > 0)
                                                <div class="fw-medium">৳{{ number_format($ticket->cost, 2) }}</div>
                                            @else
                                                <span class="text-muted">Free</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('maintenance.show', $ticket) }}" 
                                                   class="btn btn-sm btn-outline-info" 
                                                   data-bs-toggle="tooltip" 
                                                   title="View Details">
                                                    <i class="ti ti-eye"></i>
                                                </a>
                                                <a href="{{ route('maintenance.edit', $ticket) }}" 
                                                   class="btn btn-sm btn-outline-primary" 
                                                   data-bs-toggle="tooltip" 
                                                   title="Edit Ticket">
                                                    <i class="ti ti-edit"></i>
                                                </a>
                                                <form action="{{ route('maintenance.destroy', $ticket) }}" method="POST" 
                                                      style="display: inline-block;" 
                                                      onsubmit="return confirm('Are you sure you want to delete this maintenance ticket? This action cannot be undone.')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn btn-sm btn-outline-danger" 
                                                            data-bs-toggle="tooltip" 
                                                            title="Delete Ticket">
                                                        <i class="ti ti-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Enhanced Pagination -->
                    @if($tickets->hasPages())
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div class="text-muted">
                                Showing {{ $tickets->firstItem() }} to {{ $tickets->lastItem() }} of {{ $tickets->total() }} results
                            </div>
                            {{ $tickets->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@endpush