@extends('layouts.vertical', ['title' => 'Asset Details'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Asset Management', 'title' => 'Asset Details'])

    <div class="row">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="card-title mb-0">
                            <i class="ti ti-package me-2"></i>{{ $asset->name }}
                        </h4>
                        <div class="btn-group">
                            <a href="{{ route('assets.edit', $asset) }}" class="btn btn-primary btn-sm">
                                <i class="ti ti-edit me-1"></i> Edit Asset
                            </a>
                            <a href="{{ route('assets.index') }}" class="btn btn-outline-secondary btn-sm">
                                <i class="ti ti-arrow-left me-1"></i> Back to Assets
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Basic Information -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="text-primary mb-3">
                                <i class="ti ti-info-circle me-2"></i>Basic Information
                            </h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-semibold text-muted">Asset Tag:</td>
                                    <td><span class="badge bg-primary fs-6">{{ $asset->asset_tag }}</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold text-muted">Name:</td>
                                    <td>{{ $asset->name }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold text-muted">Model:</td>
                                    <td>{{ $asset->model ?: 'Not specified' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold text-muted">Serial Number:</td>
                                    <td>{{ $asset->serial ?: 'Not specified' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold text-muted">Type:</td>
                                    <td>
                                        @if($asset->type)
                                            <span class="badge bg-info">{{ $asset->type->name }}</span>
                                        @else
                                            <span class="text-muted">Not specified</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold text-muted">Status:</td>
                                    <td>
                                        @if($asset->status)
                                            @php
                                                $statusColors = [
                                                    'In Stock' => 'success',
                                                    'Assigned' => 'primary',
                                                    'In Maintenance' => 'warning',
                                                    'Retired' => 'secondary',
                                                    'Lost' => 'danger',
                                                    'Disposed' => 'dark'
                                                ];
                                                $statusColor = $statusColors[$asset->status->label] ?? 'secondary';
                                            @endphp
                                            <span class="badge bg-{{ $statusColor }}">{{ $asset->status->label }}</span>
                                        @else
                                            <span class="text-muted">Unknown</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-primary mb-3">
                                <i class="ti ti-map-pin me-2"></i>Location & Ownership
                            </h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-semibold text-muted">Department:</td>
                                    <td>{{ $asset->department?->name ?: 'Unassigned' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold text-muted">Factory:</td>
                                    <td>{{ $asset->factory?->name ?: 'Not specified' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold text-muted">Location:</td>
                                    <td>{{ $asset->location_text ?: 'Not specified' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold text-muted">Current Holder:</td>
                                    <td>
                                        @if($asset->current_holder_type && $asset->current_holder_id)
                                            <span class="badge bg-info">{{ $asset->current_holder_type }}</span>
                                        @else
                                            <span class="text-muted">Not assigned</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold text-muted">Vendor:</td>
                                    <td>
                                        @if($asset->vendor)
                                            <i class="ti ti-truck me-1"></i>{{ $asset->vendor->name }}
                                        @else
                                            <span class="text-muted">Not specified</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Financial Information -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="text-primary mb-3">
                                <i class="ti ti-currency-dollar me-2"></i>Financial Information
                            </h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-semibold text-muted">Purchase Date:</td>
                                    <td>
                                        @if($asset->purchase_date)
                                            {{ $asset->purchase_date->format('F d, Y') }}
                                            <small class="text-muted d-block">{{ $asset->purchase_date->diffForHumans() }}</small>
                                        @else
                                            <span class="text-muted">Not recorded</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold text-muted">Purchase Cost:</td>
                                    <td>
                                        @if($asset->purchase_cost > 0)
                                            <span class="fw-bold text-success">৳{{ number_format($asset->purchase_cost, 2) }}</span>
                                        @else
                                            <span class="text-muted">Not recorded</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold text-muted">Depreciation Method:</td>
                                    <td>{{ $asset->depreciation_method ?: 'Not specified' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold text-muted">Useful Life:</td>
                                    <td>
                                        @if($asset->useful_life_months)
                                            {{ $asset->useful_life_months }} months
                                        @else
                                            <span class="text-muted">Not specified</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-primary mb-3">
                                <i class="ti ti-shield-check me-2"></i>Warranty Information
                            </h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-semibold text-muted">Warranty Period:</td>
                                    <td>
                                        @if($asset->warranty_months)
                                            {{ $asset->warranty_months }} months
                                        @else
                                            <span class="text-muted">No warranty</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold text-muted">Warranty End:</td>
                                    <td>
                                        @if($asset->warranty_end)
                                            @php 
                                                $days = now()->diffInDays($asset->warranty_end, false); 
                                                $warningClass = $days <= 30 ? 'danger' : ($days <= 60 ? 'warning' : 'success');
                                            @endphp
                                            <span class="badge bg-{{ $warningClass }}">
                                                {{ $asset->warranty_end->format('F d, Y') }}
                                            </span>
                                            @if($days <= 90)
                                                <div class="mt-1">
                                                    <small class="text-muted">{{ abs($days) }} days {{ $days < 0 ? 'expired' : 'remaining' }}</small>
                                                </div>
                                            @endif
                                        @else
                                            <span class="text-muted">No warranty end date</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <!-- Asset Files (Photo & Invoice) -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="ti ti-files me-2"></i>Asset Files
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Photo Section -->
                        <div class="col-6 text-center border-end">
                            <h6 class="text-primary mb-3">
                                <i class="ti ti-photo me-1"></i>Photo
                            </h6>
                            @php
                                $imagePath = null;
                                if (!empty($asset->photo_path)) {
                                    // New path structure: assets/6/photo.PNG  
                                    $imagePath = 'storage/' . $asset->photo_path;
                                    if (!file_exists(public_path($imagePath))) {
                                        $pathInfo = pathinfo($imagePath);
                                        $directory = $pathInfo['dirname'];
                                        $filename = $pathInfo['filename'];
                                        $extensions = ['jpg', 'jpeg', 'png', 'gif', 'JPG', 'JPEG', 'PNG', 'GIF'];
                                        foreach ($extensions as $ext) {
                                            $testPath = $directory . '/' . $filename . '.' . $ext;
                                            if (file_exists(public_path($testPath))) {
                                                $imagePath = $testPath;
                                                break;
                                            }
                                        }
                                        if (!file_exists(public_path($imagePath))) {
                                            $imagePath = null;
                                        }
                                    }
                                }
                            @endphp
                            
                            @if($imagePath)
                                <img src="{{ asset($imagePath) }}" 
                                     alt="{{ $asset->name }}" 
                                     class="img-fluid rounded-3 shadow-sm mb-2 cursor-pointer"
                                     style="width: 100px; height: 100px; object-fit: contain;"
                                     data-bs-toggle="modal" 
                                     data-bs-target="#imageModal">
                                <p class="text-muted small mb-1">{{ basename($asset->photo_path) }}</p>
                                <small class="text-primary">Click to enlarge</small>
                            @else
                                <div class="py-3">
                                    <i class="ti ti-photo text-muted" style="font-size: 2.5rem;"></i>
                                    <p class="text-muted mt-2 mb-0 small">No image</p>
                                </div>
                            @endif
                        </div>

                        <!-- Invoice Section -->
                        <div class="col-6 text-center">
                            <h6 class="text-danger mb-3">
                                <i class="ti ti-file-invoice me-1"></i>Invoice
                            </h6>
                            @if(!empty($asset->invoice_path))
                                @php
                                    $invoicePath = 'storage/' . $asset->invoice_path;
                                @endphp
                                @if(file_exists(public_path($invoicePath)))
                                    <div class="py-2">
                                        <i class="ti ti-file-type-pdf text-danger" style="font-size: 2.5rem;"></i>
                                        <p class="text-muted mt-2 mb-2 small">{{ basename($asset->invoice_path) }}</p>
                                        <div class="d-flex flex-column gap-1">
                                            <a href="{{ asset($invoicePath) }}" download class="btn btn-outline-secondary btn-sm">
                                                <i class="ti ti-download me-1"></i> Download
                                            </a>
                                        </div>
                                    </div>
                                @else
                                    <div class="py-3">
                                        <i class="ti ti-file-invoice text-muted" style="font-size: 2.5rem;"></i>
                                        <p class="text-muted mt-2 mb-0 small">File not found</p>
                                        <small class="text-muted">{{ basename($asset->invoice_path) }}</small>
                                    </div>
                                @endif
                            @else
                                <div class="py-3">
                                    <i class="ti ti-file-invoice text-muted" style="font-size: 2.5rem;"></i>
                                    <p class="text-muted mt-2 mb-0 small">No invoice</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="ti ti-chart-bar me-2"></i>Quick Statistics
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="border-end">
                                <h4 class="text-primary mb-1">{{ $asset->assignments->count() }}</h4>
                                <p class="text-muted mb-0">Assignments</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <h4 class="text-warning mb-1">{{ $asset->maintenanceTickets->count() }}</h4>
                            <p class="text-muted mb-0">Maintenance</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="ti ti-history me-2"></i>Recent Activity
                    </h5>
                </div>
                <div class="card-body">
                    @if($asset->assignments->count() > 0 || $asset->maintenanceTickets->count() > 0)
                        <div class="timeline">
                            @foreach($asset->assignments->take(3) as $assignment)
                                <div class="timeline-item">
                                    <div class="timeline-marker bg-primary"></div>
                                    <div class="timeline-content">
                                        <h6 class="mb-1">Asset Assigned</h6>
                                        <p class="text-muted mb-0">
                                            Assigned on {{ $assignment->assigned_at->format('M d, Y') }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                            @foreach($asset->maintenanceTickets->take(3) as $ticket)
                                <div class="timeline-item">
                                    <div class="timeline-marker bg-warning"></div>
                                    <div class="timeline-content">
                                        <h6 class="mb-1">Maintenance {{ ucfirst($ticket->status) }}</h6>
                                        <p class="text-muted mb-0">
                                            {{ $ticket->type }} on {{ $ticket->opened_at->format('M d, Y') }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center text-muted py-3">
                            <i class="ti ti-clock-hour-4 display-6"></i>
                            <p class="mt-2">No activity recorded yet</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Image Modal -->
    @if($imagePath)
        <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="imageModalLabel">
                            <i class="ti ti-photo me-2"></i>{{ $asset->name }} - Asset Image
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                             alt="{{ $asset->name }}" 
                             class="img-fluid rounded-3">
                    </div>
                    <div class="modal-footer">
                        <p class="text-muted mb-0 me-auto">{{ basename($asset->photo_path) }}</p>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('styles')
<style>
.cursor-pointer {
    cursor: pointer;
}
.cursor-pointer:hover {
    transform: scale(1.02);
    transition: transform 0.2s ease-in-out;
}
</style>
@endpush