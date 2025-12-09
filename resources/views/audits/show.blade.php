@extends('layouts.vertical', ['title' => 'Audit Session Details'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Asset Management', 'title' => 'Audit Session Details'])

    <div class="row">
        <!-- Main Content -->
        <div class="col-xl-8">
            <!-- Audit Session Overview -->
            <div class="card">
                <div class="card-header bg-gradient-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0 text-white">
                            <i class="ti ti-clipboard-check me-2"></i>{{ $session->name }}
                        </h4>
                        @php
                            $statusColors = [
                                'pending' => 'warning',
                                'in_progress' => 'info',
                                'completed' => 'success',
                                'cancelled' => 'danger'
                            ];
                            $statusColor = $statusColors[$session->status] ?? 'secondary';
                        @endphp
                        <span class="badge bg-{{ $statusColor }} fs-6">
                            {{ str_replace('_', ' ', ucwords($session->status)) }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">
                                    <i class="ti ti-calendar me-1"></i>Scheduled Date
                                </label>
                                <div class="fw-medium">
                                    @if($session->scheduled_for)
                                        {{ $session->scheduled_for->format('F d, Y') }}
                                        <small class="text-muted">({{ $session->scheduled_for->diffForHumans() }})</small>
                                    @else
                                        <span class="text-muted">Not scheduled</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">
                                    <i class="ti ti-user me-1"></i>Created By
                                </label>
                                <div class="fw-medium">
                                    {{ optional($session->creator)->name ?? 'System' }}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">
                                    <i class="ti ti-clock me-1"></i>Created On
                                </label>
                                <div class="fw-medium">
                                    {{ $session->created_at->format('F d, Y g:i A') }}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">
                                    <i class="ti ti-refresh me-1"></i>Last Updated
                                </label>
                                <div class="fw-medium">
                                    {{ $session->updated_at->format('F d, Y g:i A') }}
                                </div>
                            </div>
                        </div>
                        @if($session->started_at)
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label text-muted">
                                        <i class="ti ti-play-circle me-1"></i>Started At
                                    </label>
                                    <div class="fw-medium text-success">
                                        {{ $session->started_at->format('F d, Y g:i A') }}
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if($session->ended_at)
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label text-muted">
                                        <i class="ti ti-check-circle me-1"></i>Completed At
                                    </label>
                                    <div class="fw-medium text-primary">
                                        {{ $session->ended_at->format('F d, Y g:i A') }}
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if($session->scope)
                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="form-label text-muted">
                                        <i class="ti ti-target me-1"></i>Audit Scope
                                    </label>
                                    <div class="fw-medium">
                                        @if(is_array($session->scope))
                                            @if(isset($session->scope['type']))
                                                <span class="badge bg-outline-info">{{ ucfirst(str_replace('_', ' ', $session->scope['type'])) }}</span>
                                                @if(isset($session->scope['value']))
                                                    <span class="ms-2">{{ $session->scope['value'] }}</span>
                                                @endif
                                            @else
                                                <span class="badge bg-outline-secondary">Custom Scope</span>
                                            @endif
                                        @else
                                            <span class="badge bg-outline-secondary">All Assets</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if($session->description)
                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="form-label text-muted">
                                        <i class="ti ti-file-description me-1"></i>Description
                                    </label>
                                    <div class="fw-medium">
                                        {{ $session->description }}
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if($session->notes)
                            <div class="col-12">
                                <div class="mb-0">
                                    <label class="form-label text-muted">
                                        <i class="ti ti-notes me-1"></i>Internal Notes
                                    </label>
                                    <div class="fw-medium">
                                        {{ $session->notes }}
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Audit Progress Statistics -->
            @if($session->items && $session->items->count() > 0)
                @php
                    $total = $session->items->count();
                    $checked = $session->items->whereNotNull('checked_at')->count();
                    $pending = $session->items->whereNull('checked_at')->count();
                    $missing = $session->items->where('is_missing', true)->count();
                    $goodCondition = $session->items->whereIn('condition', ['new', 'good'])->count();
                    $fairCondition = $session->items->where('condition', 'fair')->count();
                    $poorCondition = $session->items->where('condition', 'poor')->count();
                @endphp

                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="ti ti-chart-pie me-2"></i>Audit Progress
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body text-center">
                                        <h5 class="card-title mb-0">{{ $total }}</h5>
                                        <small>Total Assets</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body text-center">
                                        <h5 class="card-title mb-0">{{ $checked }}</h5>
                                        <small>Checked ({{ $total > 0 ? round(($checked/$total)*100) : 0 }}%)</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-warning text-white">
                                    <div class="card-body text-center">
                                        <h5 class="card-title mb-0">{{ $pending }}</h5>
                                        <small>Pending Check</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-danger text-white">
                                    <div class="card-body text-center">
                                        <h5 class="card-title mb-0">{{ $missing }}</h5>
                                        <small>Missing Assets</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Progress Bar -->
                        <div class="row mb-3">
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted">Audit Progress</span>
                                    <span class="fw-medium">{{ $total > 0 ? round(($checked/$total)*100) : 0 }}% Complete</span>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-success" 
                                         style="width: {{ $total > 0 ? ($checked/$total)*100 : 0 }}%"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Condition Summary -->
                        @if($checked > 0)
                        <div class="row">
                            <div class="col-md-12">
                                <h6 class="mb-3">Asset Condition Summary</h6>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-success rounded-circle me-2" style="width: 12px; height: 12px;"></div>
                                            <span>Good Condition: <strong>{{ $goodCondition }}</strong></span>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-warning rounded-circle me-2" style="width: 12px; height: 12px;"></div>
                                            <span>Fair Condition: <strong>{{ $fairCondition }}</strong></span>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-danger rounded-circle me-2" style="width: 12px; height: 12px;"></div>
                                            <span>Poor Condition: <strong>{{ $poorCondition }}</strong></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Audit Items -->
            @if($session->items && $session->items->count() > 0)
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="ti ti-list me-2"></i>Audited Items
                            <span class="badge bg-primary ms-2">{{ $session->items->count() }}</span>
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th><i class="ti ti-package me-1"></i>Asset</th>
                                        <th><i class="ti ti-flag me-1"></i>Condition</th>
                                        <th><i class="ti ti-user me-1"></i>Audited By</th>
                                        <th><i class="ti ti-calendar me-1"></i>Date</th>
                                        <th><i class="ti ti-notes me-1"></i>Notes</th>
                                        @if($session->status === 'in_progress')
                                            <th><i class="ti ti-settings me-1"></i>Actions</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($session->items as $item)
                                        <tr>
                                            <td>
                                                @if($item->asset)
                                                    <div class="fw-medium">{{ $item->asset->name }}</div>
                                                    <small class="text-muted">{{ $item->asset->asset_tag }}</small>
                                                @else
                                                    <span class="text-muted">Asset not found</span>
                                                @endif
                                            </td>
                                            <td>
                                                @php
                                                    $conditionColors = [
                                                        'new' => 'success',
                                                        'good' => 'primary', 
                                                        'fair' => 'warning',
                                                        'poor' => 'danger',
                                                        'missing' => 'dark'
                                                    ];
                                                    $conditionColor = $conditionColors[$item->condition] ?? 'secondary';
                                                @endphp
                                                <span class="badge bg-{{ $conditionColor }}">
                                                    {{ ucfirst($item->condition) }}
                                                    @if($item->is_missing)
                                                        (Missing)
                                                    @endif
                                                </span>
                                            </td>
                                            <td>
                                                <i class="ti ti-user me-1 text-muted"></i>
                                                {{ optional($item->checkedBy)->name ?? 'Not assigned' }}
                                            </td>
                                            <td>
                                                @if($item->checked_at)
                                                    {{ $item->checked_at->format('M d, Y') }}
                                                    <br><small class="text-muted">{{ $item->checked_at->format('g:i A') }}</small>
                                                @else
                                                    <span class="text-muted">Not audited</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($item->note)
                                                    <span data-bs-toggle="tooltip" title="{{ $item->note }}">
                                                        {{ Str::limit($item->note, 30) }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">No notes</span>
                                                @endif
                                            </td>
                                            @if($session->status === 'in_progress')
                                                <td>
                                                    @if(!$item->checked_at)
                                                        <button type="button" 
                                                                class="btn btn-outline-primary btn-sm me-1" 
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#auditModal{{ $item->id }}">
                                                            <i class="ti ti-check me-1"></i>Check
                                                        </button>
                                                    @else
                                                        <button type="button" 
                                                                class="btn btn-outline-secondary btn-sm me-1" 
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#auditModal{{ $item->id }}">
                                                            <i class="ti ti-edit me-1"></i>Edit
                                                        </button>
                                                    @endif
                                                </td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- Audit Item Modals -->
                @if($session->status === 'in_progress')
                    @foreach($session->items as $item)
                        <div class="modal fade" id="auditModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">
                                            <i class="ti ti-check-circle me-2"></i>Audit Asset: {{ $item->asset->name ?? 'Unknown' }}
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('audit-items.update', $item) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="row g-3">
                                                <div class="col-12">
                                                    <div class="card bg-light">
                                                        <div class="card-body p-3">
                                                            <h6 class="card-title mb-2">Asset Information</h6>
                                                            <div class="row">
                                                                <div class="col-6">
                                                                    <strong>Name:</strong> {{ $item->asset->name ?? 'Unknown' }}<br>
                                                                    <strong>Tag:</strong> {{ $item->asset->asset_tag ?? 'Unknown' }}
                                                                </div>
                                                                <div class="col-6">
                                                                    <strong>Type:</strong> {{ $item->asset->type->name ?? 'Unknown' }}<br>
                                                                    <strong>Location:</strong> {{ $item->asset->location_text ?? 'Unknown' }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <div class="col-md-6">
                                                    <label for="condition{{ $item->id }}" class="form-label">
                                                        <i class="ti ti-flag me-1"></i>Condition <span class="text-danger">*</span>
                                                    </label>
                                                    <select name="condition" id="condition{{ $item->id }}" class="form-select" required>
                                                        <option value="new" {{ $item->condition === 'new' ? 'selected' : '' }}>New</option>
                                                        <option value="good" {{ $item->condition === 'good' ? 'selected' : '' }}>Good</option>
                                                        <option value="fair" {{ $item->condition === 'fair' ? 'selected' : '' }}>Fair</option>
                                                        <option value="poor" {{ $item->condition === 'poor' ? 'selected' : '' }}>Poor</option>
                                                        <option value="missing" {{ $item->condition === 'missing' ? 'selected' : '' }}>Missing</option>
                                                    </select>
                                                </div>
                                                
                                                <div class="col-md-6">
                                                    <label for="found_location{{ $item->id }}" class="form-label">
                                                        <i class="ti ti-map-pin me-1"></i>Found Location
                                                    </label>
                                                    <input type="text" 
                                                           name="found_location_text" 
                                                           id="found_location{{ $item->id }}" 
                                                           class="form-control" 
                                                           value="{{ old('found_location_text', $item->found_location_text) }}"
                                                           placeholder="Where was this asset found?">
                                                </div>
                                                
                                                <div class="col-12">
                                                    <div class="form-check">
                                                        <input class="form-check-input" 
                                                               type="checkbox" 
                                                               name="is_missing" 
                                                               id="missing{{ $item->id }}" 
                                                               value="1"
                                                               {{ $item->is_missing ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="missing{{ $item->id }}">
                                                            <i class="ti ti-alert-triangle me-1 text-danger"></i>Asset is missing
                                                        </label>
                                                    </div>
                                                </div>
                                                
                                                <div class="col-12">
                                                    <label for="note{{ $item->id }}" class="form-label">
                                                        <i class="ti ti-notes me-1"></i>Notes
                                                    </label>
                                                    <textarea name="note" 
                                                              id="note{{ $item->id }}" 
                                                              class="form-control" 
                                                              rows="3" 
                                                              placeholder="Add any notes or observations about this asset...">{{ old('note', $item->note) }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="ti ti-device-floppy me-1"></i>Save Audit
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            @else
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="ti ti-clipboard-off display-4 text-muted mb-3"></i>
                        <h5 class="text-muted">No audit items found</h5>
                        <p class="text-muted mb-0">This audit session doesn't have any items yet.</p>
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-xl-4">
            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="ti ti-settings me-2"></i>Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('audits.edit', $session) }}" class="btn btn-primary btn-sm">
                            <i class="ti ti-edit me-1"></i> Edit Audit Session
                        </a>
                        @if($session->status !== 'completed')
                            @if($session->status === 'scheduled' || !$session->status)
                                <form action="{{ route('audits.start', $session) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-info btn-sm w-100" 
                                            onclick="return confirm('This will change the status to In Progress and begin the audit. Continue?')">
                                        <i class="ti ti-play me-1"></i> Start Auditing
                                    </button>
                                </form>
                            @elseif($session->status === 'in_progress')
                                <div class="alert alert-info mb-2">
                                    <i class="ti ti-info-circle me-1"></i>
                                    <strong>Audit in Progress</strong><br>
                                    <small>Click "Check" buttons in the table to audit each asset.</small>
                                @php
                                    $totalItems = $session->items->count();
                                    $checkedItems = $session->items->whereNotNull('checked_at')->count();
                                    $pendingItems = $totalItems - $checkedItems;
                                    $canComplete = $pendingItems === 0 && $totalItems > 0;
                                @endphp
                                
                                @if($canComplete)
                                    <div class="alert alert-success alert-sm mb-3">
                                        <i class="ti ti-check-circle me-1"></i>
                                        All assets have been checked! Ready to complete audit.
                                    </div>
                                @else
                                    <div class="alert alert-warning alert-sm mb-3">
                                        <i class="ti ti-alert-circle me-1"></i>
                                        @if($totalItems === 0)
                                            No assets to audit yet.
                                        @else
                                            {{ $pendingItems }} asset(s) pending check.
                                        @endif
                                    </div>
                                @endif
                                
                                <form action="{{ route('audits.complete', $session) }}" method="POST">
                                    @csrf
                                    <button type="submit" 
                                            class="btn {{ $canComplete ? 'btn-success' : 'btn-secondary' }} btn-sm w-100 mb-2" 
                                            {{ !$canComplete ? 'disabled' : '' }}
                                            @if($canComplete)
                                                onclick="return confirm('Complete this audit session?\n\nThis will:\n✓ Mark audit as completed\n✓ Lock all audit items\n✓ Generate final report\n\nThis action cannot be undone.')"
                                            @endif>
                                        <i class="ti ti-check-circle me-1"></i> Complete Audit
                                    </button>
                                </form>
                                
                                <!-- View Report Button -->
                                <a href="{{ route('audits.report', $session) }}" class="btn btn-outline-info btn-sm w-100 mb-2">
                                    <i class="ti ti-file-report me-1"></i> View Report
                                </a>
                            @endif
                        @else
                            <span class="btn btn-secondary btn-sm disabled w-100">
                                <i class="ti ti-check me-1"></i> Audit Completed
                            </span>
                        @endif
                        <a href="{{ route('audits.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="ti ti-arrow-left me-1"></i> Back to Audits
                        </a>
                    </div>
                </div>
                
                <!-- Separate Delete Section -->
                @if($session->status !== 'completed')
                    <div class="card-footer text-center">
                        <form action="{{ route('audits.destroy', $session) }}" method="POST" 
                              onsubmit="return confirm('Are you sure you want to delete this audit session? This action cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="ti ti-trash me-1"></i> Delete Audit
                            </button>
                        </form>
                    </div>
                @endif
            </div>

            <!-- Audit Statistics -->
            @if($session->items && $session->items->count() > 0)
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="ti ti-chart-bar me-2"></i>Audit Statistics
                        </h5>
                    </div>
                    <div class="card-body">
                        @php
                            $total = $session->items->count();
                            $checked = $session->items->whereNotNull('checked_at')->count();
                            $pending = $session->items->whereNull('checked_at')->count();
                            $missing = $session->items->where('is_missing', true)->count();
                            $goodCondition = $session->items->whereIn('condition', ['new', 'good'])->count();
                            $fairCondition = $session->items->where('condition', 'fair')->count();
                            $poorCondition = $session->items->where('condition', 'poor')->count();
                        @endphp
                        
                        <div class="row text-center">
                            <div class="col-6 mb-3">
                                <div class="border rounded p-3">
                                    <h4 class="text-primary mb-1">{{ $total }}</h4>
                                    <p class="text-muted mb-0 small">Total Items</p>
                                </div>
                            </div>
                            <div class="col-6 mb-3">
                                <div class="border rounded p-3">
                                    <h4 class="text-success mb-1">{{ $checked }}</h4>
                                    <p class="text-muted mb-0 small">Checked</p>
                                </div>
                            </div>
                            <div class="col-6 mb-3">
                                <div class="border rounded p-3">
                                    <h4 class="text-warning mb-1">{{ $pending }}</h4>
                                    <p class="text-muted mb-0 small">Pending</p>
                                </div>
                            </div>
                            <div class="col-6 mb-3">
                                <div class="border rounded p-3">
                                    <h4 class="text-danger mb-1">{{ $missing }}</h4>
                                    <p class="text-muted mb-0 small">Missing</p>
                                </div>
                            </div>
                        </div>

                        @if($total > 0)
                            <div class="progress mt-3" style="height: 8px;">
                                <div class="progress-bar bg-success" style="width: {{ ($checked / $total) * 100 }}%"></div>
                                <div class="progress-bar bg-warning" style="width: {{ ($pending / $total) * 100 }}%"></div>
                                <div class="progress-bar bg-danger" style="width: {{ ($missing / $total) * 100 }}%"></div>
                            </div>
                            <small class="text-muted">
                                Progress: {{ round(($checked / $total) * 100, 1) }}% completed
                            </small>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Audit Timeline -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="ti ti-timeline me-2"></i>Audit Timeline
                    </h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Audit Created</h6>
                                <p class="text-muted mb-0 small">
                                    {{ $session->created_at->format('F d, Y g:i A') }}
                                </p>
                                <p class="text-muted mb-0 small">
                                    by {{ optional($session->creator)->name ?? 'System' }}
                                </p>
                            </div>
                        </div>

                        @if($session->scheduled_for)
                            <div class="timeline-item">
                                <div class="timeline-marker bg-info"></div>
                                <div class="timeline-content">
                                    <h6 class="mb-1">Scheduled</h6>
                                    <p class="text-muted mb-0 small">
                                        {{ $session->scheduled_for->format('F d, Y') }}
                                    </p>
                                </div>
                            </div>
                        @endif

                        @if($session->status === 'in_progress')
                            <div class="timeline-item">
                                <div class="timeline-marker bg-warning"></div>
                                <div class="timeline-content">
                                    <h6 class="mb-1">In Progress</h6>
                                    <p class="text-muted mb-0 small">
                                        Audit session is currently active
                                    </p>
                                </div>
                            </div>
                        @elseif($session->status === 'completed')
                            <div class="timeline-item">
                                <div class="timeline-marker bg-success"></div>
                                <div class="timeline-content">
                                    <h6 class="mb-1">Completed</h6>
                                    <p class="text-muted mb-0 small">
                                        Audit session completed
                                    </p>
                                </div>
                            </div>
                        @elseif($session->status === 'cancelled')
                            <div class="timeline-item">
                                <div class="timeline-marker bg-danger"></div>
                                <div class="timeline-content">
                                    <h6 class="mb-1">Cancelled</h6>
                                    <p class="text-muted mb-0 small">
                                        Audit session was cancelled
                                    </p>
                                </div>
                            </div>
                        @endif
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
        padding-left: 1.5rem;
    }
    
    .timeline:before {
        content: '';
        position: absolute;
        left: 10px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #dee2e6;
    }
    
    .timeline-item {
        position: relative;
        margin-bottom: 1.5rem;
    }
    
    .timeline-item:last-child {
        margin-bottom: 0;
    }
    
    .timeline-marker {
        position: absolute;
        left: -6px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        border: 2px solid #fff;
        z-index: 1;
    }
    
    .timeline-content {
        margin-left: 1rem;
    }
</style>
@endpush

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