@extends('layouts.vertical', ['title' => 'Maintenance Details'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Asset Management', 'title' => 'Maintenance Ticket Details'])

    <div class="row">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="card-title mb-0">
                            <i class="ti ti-tool me-2"></i>Maintenance Ticket #{{ $maintenance->id }}
                        </h4>
                        <div class="btn-group">
                            <a href="{{ route('maintenance.edit', $maintenance) }}" class="btn btn-primary btn-sm">
                                <i class="ti ti-edit me-1"></i> Edit Ticket
                            </a>
                            <a href="{{ route('maintenance.index') }}" class="btn btn-outline-secondary btn-sm">
                                <i class="ti ti-arrow-left me-1"></i> Back to List
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Asset Information -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="text-primary mb-3">
                                <i class="ti ti-package me-2"></i>Asset Information
                            </h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-semibold text-muted">Asset:</td>
                                    <td>
                                        <div class="fw-medium">{{ $maintenance->asset->name }}</div>
                                        <small class="text-muted">{{ $maintenance->asset->asset_tag }}</small>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold text-muted">Asset Type:</td>
                                    <td>
                                        @if($maintenance->asset->type)
                                            <span class="badge bg-info">{{ $maintenance->asset->type->name }}</span>
                                        @else
                                            <span class="text-muted">Not specified</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold text-muted">Location:</td>
                                    <td>{{ $maintenance->asset->location_text ?: 'Not specified' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-primary mb-3">
                                <i class="ti ti-info-circle me-2"></i>Ticket Information
                            </h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-semibold text-muted">Type:</td>
                                    <td>
                                        <span class="badge bg-secondary">{{ ucfirst($maintenance->type) }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold text-muted">Priority:</td>
                                    <td>
                                        @php
                                            $priorityColors = [
                                                'low' => 'success',
                                                'medium' => 'warning',
                                                'high' => 'danger',
                                                'urgent' => 'danger'
                                            ];
                                            $priorityColor = $priorityColors[$maintenance->priority ?? 'medium'] ?? 'secondary';
                                        @endphp
                                        <span class="badge bg-{{ $priorityColor }}">
                                            {{ ucfirst($maintenance->priority ?? 'Medium') }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold text-muted">Status:</td>
                                    <td>
                                        @php
                                            $statusColors = [
                                                'open' => 'warning',
                                                'closed' => 'success',
                                                'in_progress' => 'info'
                                            ];
                                            $statusColor = $statusColors[$maintenance->status] ?? 'secondary';
                                        @endphp
                                        <span class="badge bg-{{ $statusColor }}">
                                            {{ ucfirst(str_replace('_', ' ', $maintenance->status)) }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Timeline -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="text-primary mb-3">
                                <i class="ti ti-calendar me-2"></i>Timeline
                            </h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-semibold text-muted">Opened:</td>
                                    <td>
                                        <div class="fw-medium">{{ $maintenance->opened_at->format('F d, Y') }}</div>
                                        <small class="text-muted">{{ $maintenance->opened_at->diffForHumans() }}</small>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold text-muted">Closed:</td>
                                    <td>
                                        @if($maintenance->closed_at)
                                            <div class="fw-medium text-success">{{ $maintenance->closed_at->format('F d, Y') }}</div>
                                            <small class="text-muted">{{ $maintenance->closed_at->diffForHumans() }}</small>
                                        @else
                                            <span class="text-warning">
                                                <i class="ti ti-clock me-1"></i>Still open
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @if($maintenance->opened_at && $maintenance->closed_at)
                                    <tr>
                                        <td class="fw-semibold text-muted">Duration:</td>
                                        <td>
                                            {{ $maintenance->opened_at->diffInDays($maintenance->closed_at) }} days
                                        </td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-primary mb-3">
                                <i class="ti ti-currency-dollar me-2"></i>Financial Details
                            </h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-semibold text-muted">Cost:</td>
                                    <td>
                                        @if($maintenance->cost > 0)
                                            <span class="fw-bold text-success">৳{{ number_format($maintenance->cost, 2) }}</span>
                                        @else
                                            <span class="text-muted">Free / Internal</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold text-muted">Vendor:</td>
                                    <td>
                                        @if($maintenance->vendor)
                                            <i class="ti ti-truck me-1"></i>{{ $maintenance->vendor->name }}
                                        @else
                                            <span class="text-muted">Internal maintenance</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Description -->
                    @if($maintenance->description)
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="ti ti-file-text me-2"></i>Description
                            </h5>
                            <div class="bg-light rounded p-3">
                                <p class="mb-0">{{ $maintenance->description }}</p>
                            </div>
                        </div>
                    @endif

                    <!-- Notes -->
                    @if($maintenance->notes)
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="ti ti-notes me-2"></i>Maintenance Notes
                            </h5>
                            <div class="bg-light rounded p-3">
                                <p class="mb-0">{{ $maintenance->notes }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <!-- Quick Actions -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="ti ti-settings me-2"></i>Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @if($maintenance->status === 'open')
                            <form action="{{ route('maintenance.mark-in-progress', $maintenance) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-info btn-sm w-100">
                                    <i class="ti ti-play me-1"></i>Mark In Progress
                                </button>
                            </form>
                            <form action="{{ route('maintenance.close', $maintenance) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success btn-sm w-100" 
                                        onclick="return confirm('Are you sure you want to close this ticket?')">
                                    <i class="ti ti-check me-1"></i>Close Ticket
                                </button>
                            </form>
                        @elseif($maintenance->status === 'in_progress')
                            <form action="{{ route('maintenance.close', $maintenance) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success btn-sm w-100"
                                        onclick="return confirm('Are you sure you want to complete and close this ticket?')">
                                    <i class="ti ti-check me-1"></i>Complete & Close
                                </button>
                            </form>
                        @else
                            <form action="{{ route('maintenance.reopen', $maintenance) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-warning btn-sm w-100"
                                        onclick="return confirm('Are you sure you want to reopen this ticket?')">
                                    <i class="ti ti-refresh me-1"></i>Reopen Ticket
                                </button>
                            </form>
                        @endif
                        
                        <a href="{{ route('assets.show', $maintenance->asset) }}" class="btn btn-outline-primary btn-sm">
                            <i class="ti ti-package me-1"></i>View Asset Details
                        </a>
                        
                        @if($maintenance->vendor)
                            <a href="{{ route('vendors.show', $maintenance->vendor) }}" class="btn btn-outline-secondary btn-sm">
                                <i class="ti ti-truck me-1"></i>View Vendor Details
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Maintenance History -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="ti ti-history me-2"></i>Asset Maintenance History
                    </h5>
                </div>
                <div class="card-body">
                    @php
                        $otherTickets = $maintenance->asset->maintenanceTickets()->where('id', '!=', $maintenance->id)->latest()->take(5)->get();
                    @endphp
                    
                    @if($otherTickets->count() > 0)
                        @foreach($otherTickets as $ticket)
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0">
                                    <div class="avatar-xs">
                                        <span class="avatar-title rounded-circle bg-{{ $ticket->status === 'closed' ? 'success' : 'warning' }} text-white">
                                            <i class="ti ti-{{ $ticket->status === 'closed' ? 'check' : 'clock' }}"></i>
                                        </span>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1">{{ ucfirst($ticket->type) }}</h6>
                                    <p class="text-muted mb-0">{{ $ticket->opened_at->format('M d, Y') }}</p>
                                </div>
                                <div class="flex-shrink-0">
                                    <span class="badge bg-{{ $ticket->status === 'closed' ? 'success' : 'warning' }}">
                                        {{ ucfirst($ticket->status) }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center text-muted py-3">
                            <i class="ti ti-tool display-6"></i>
                            <p class="mt-2">No other maintenance records</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection