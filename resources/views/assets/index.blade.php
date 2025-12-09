@extends('layouts.vertical', ['title' => 'Assets'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Asset Management', 'title' => 'Assets'])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="card-title mb-0">
                            <i class="ti ti-package me-2"></i>Asset Management
                        </h4>
                        <a href="{{ route('assets.create') }}" class="btn btn-primary btn-sm">
                            <i class="ti ti-plus me-1"></i> Create Asset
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

                    <!-- Enhanced Filters -->
                    <div class="border rounded-3 p-4 mb-4 bg-light">
                        <form method="GET" action="{{ route('assets.index') }}" class="row g-3 align-items-end">
                            <div class="col-md-2">
                                <label for="status_id" class="form-label fw-semibold">
                                    <i class="ti ti-flag me-1"></i>Status
                                </label>
                                <select name="status_id" id="status_id" class="form-select">
                                    <option value="">All Statuses</option>
                                    @foreach($statuses as $status)
                                        <option value="{{ $status->id }}" {{ request('status_id') == $status->id ? 'selected' : '' }}>{{ $status->label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="department_id" class="form-label fw-semibold">
                                    <i class="ti ti-building me-1"></i>Department
                                </label>
                                <select name="department_id" id="department_id" class="form-select">
                                    <option value="">All Departments</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="factory_id" class="form-label fw-semibold">
                                    <i class="ti ti-building-factory me-1"></i>Factory
                                </label>
                                <select name="factory_id" id="factory_id" class="form-select">
                                    <option value="">All Factories</option>
                                    @foreach($factories as $fac)
                                        <option value="{{ $fac->id }}" {{ request('factory_id') == $fac->id ? 'selected' : '' }}>{{ $fac->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="asset_type_id" class="form-label fw-semibold">
                                    <i class="ti ti-category me-1"></i>Type
                                </label>
                                <select name="asset_type_id" id="asset_type_id" class="form-select">
                                    <option value="">All Types</option>
                                    @foreach($types as $type)
                                        <option value="{{ $type->id }}" {{ request('asset_type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="vendor_id" class="form-label fw-semibold">
                                    <i class="ti ti-truck me-1"></i>Vendor
                                </label>
                                <select name="vendor_id" id="vendor_id" class="form-select">
                                    <option value="">All Vendors</option>
                                    @foreach($vendors as $vendor)
                                        <option value="{{ $vendor->id }}" {{ request('vendor_id') == $vendor->id ? 'selected' : '' }}>{{ $vendor->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="warranty" class="form-label fw-semibold">
                                    <i class="ti ti-shield-check me-1"></i>Warranty Expiring
                                </label>
                                <select name="warranty" id="warranty" class="form-select">
                                    <option value="">Any Time</option>
                                    <option value="30" {{ request('warranty') == 30 ? 'selected' : '' }}>Within 30 days</option>
                                    <option value="60" {{ request('warranty') == 60 ? 'selected' : '' }}>Within 60 days</option>
                                    <option value="90" {{ request('warranty') == 90 ? 'selected' : '' }}>Within 90 days</option>
                                </select>
                            </div>
                            <div class="col-md-auto">
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="ti ti-search me-1"></i> Search
                                </button>
                                <a href="{{ route('assets.index') }}" class="btn btn-outline-secondary btn-sm">
                                    <i class="ti ti-refresh me-1"></i> Reset
                                </a>
                            </div>
                        </form>
                    </div>

                    <!-- Asset Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-xl-3 col-md-6">
                            <div class="card border-start border-primary border-4 bg-light-primary">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <div class="avatar-sm rounded-circle bg-primary">
                                                <span class="avatar-title bg-primary rounded-circle">
                                                    <i class="ti ti-package text-white"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-0">Total Assets</h6>
                                            <p class="text-muted mb-0">{{ $assets->total() }}</p>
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
                                                    <i class="ti ti-check-circle text-white"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-0">Active Assets</h6>
                                            <p class="text-muted mb-0">{{ $assets->where('status.label', 'In Stock')->count() + $assets->where('status.label', 'Assigned')->count() }}</p>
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
                                                    <i class="ti ti-shield-exclamation text-white"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-0">Warranty Expiring</h6>
                                            <p class="text-muted mb-0">{{ $assets->whereNotNull('warranty_end')->where('warranty_end', '<=', now()->addDays(90))->count() }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card border-start border-info border-4 bg-light-info">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <div class="avatar-sm rounded-circle bg-info">
                                                <span class="avatar-title bg-info rounded-circle">
                                                    <i class="ti ti-currency-dollar text-white"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-0">Total Value</h6>
                                            <p class="text-muted mb-0">৳{{ number_format($assets->sum('purchase_cost'), 2) }}</p>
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
                                    <th><i class="ti ti-photo me-1"></i>Image</th>
                                    <th><i class="ti ti-tag me-1"></i>Asset Tag</th>
                                    <th><i class="ti ti-package me-1"></i>Name & Model</th>
                                    <th><i class="ti ti-category me-1"></i>Type</th>
                                    <th><i class="ti ti-flag me-1"></i>Status</th>
                                    <th><i class="ti ti-building me-1"></i>Department</th>
                                    <th><i class="ti ti-map-pin me-1"></i>Location</th>
                                    <th><i class="ti ti-calendar me-1"></i>Purchase Date</th>
                                    <th><i class="ti ti-shield-check me-1"></i>Warranty</th>
                                    <th><i class="ti ti-settings me-1"></i>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($assets as $asset)
                                    <tr>
                                        <td>
                                            @php
                                                $imagePath = null;
                                                if (!empty($asset->photo_path)) {
                                                    // New path structure: assets/6/photo.PNG  
                                                    $imagePath = 'storage/' . $asset->photo_path;
                                                    
                                                    // Check if file exists, if not try different extensions
                                                    if (!file_exists(public_path($imagePath))) {
                                                        $pathInfo = pathinfo($imagePath);
                                                        $directory = $pathInfo['dirname'];
                                                        $filename = $pathInfo['filename'];
                                                        
                                                        // Try common image extensions
                                                        $extensions = ['jpg', 'jpeg', 'png', 'gif', 'JPG', 'JPEG', 'PNG', 'GIF'];
                                                        foreach ($extensions as $ext) {
                                                            $testPath = $directory . '/' . $filename . '.' . $ext;
                                                            if (file_exists(public_path($testPath))) {
                                                                $imagePath = $testPath;
                                                                break;
                                                            }
                                                        }
                                                        
                                                        // If still not found, set to null
                                                        if (!file_exists(public_path($imagePath))) {
                                                            $imagePath = null;
                                                        }
                                                    }
                                                }
                                            @endphp
                                            
                                            @if($imagePath)
                                                <img src="{{ asset($imagePath) }}" 
                                                     alt="{{ $asset->name }}" 
                                                     class="rounded-circle cursor-pointer" 
                                                     style="width: 40px; height: 40px; object-fit: cover;"
                                                     data-bs-toggle="tooltip" 
                                                     title="Click to enlarge"
                                                     onclick="showImageModal('{{ asset($imagePath) }}', '{{ $asset->name }}')">
                                            @else
                                                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white" 
                                                     style="width: 40px; height: 40px; font-size: 14px; font-weight: bold;"
                                                     data-bs-toggle="tooltip"
                                                     title="Debug: Photo Path: {{ $asset->photo_path ?? 'NULL' }} | Expected: storage/{{ $asset->photo_path ?? 'N/A' }}">
                                                    {{ strtoupper(substr($asset->name, 0, 2)) }}
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-primary">
                                                <a href="{{ route('assets.show', $asset) }}" class="text-decoration-none">
                                                    {{ $asset->asset_tag }}
                                                </a>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="fw-medium">{{ $asset->name }}</div>
                                            @if($asset->model)
                                                <small class="text-muted">Model: {{ $asset->model }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-info">
                                                <i class="ti ti-category me-1"></i>{{ $asset->type?->name ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td>
                                            @php
                                                $statusColors = [
                                                    'In Stock' => 'success',
                                                    'Assigned' => 'primary',
                                                    'In Maintenance' => 'warning',
                                                    'Retired' => 'secondary',
                                                    'Lost' => 'danger',
                                                    'Disposed' => 'dark'
                                                ];
                                                $statusColor = $statusColors[$asset->status?->label] ?? 'secondary';
                                            @endphp
                                            <span class="badge bg-{{ $statusColor }}">
                                                {{ $asset->status?->label ?? 'Unknown' }}
                                            </span>
                                        </td>
                                        <td>
                                            <i class="ti ti-building me-1 text-muted"></i>
                                            {{ $asset->department?->name ?? 'Unassigned' }}
                                        </td>
                                        <td>
                                            <i class="ti ti-map-pin me-1 text-muted"></i>
                                            {{ $asset->location_text ?: 'Not specified' }}
                                        </td>
                                        <td>
                                            @if($asset->purchase_date)
                                                <div class="fw-medium">{{ $asset->purchase_date->format('M d, Y') }}</div>
                                                <small class="text-muted">{{ $asset->purchase_date->diffForHumans() }}</small>
                                            @else
                                                <span class="text-muted">Not recorded</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($asset->warranty_end)
                                                @php 
                                                    $days = now()->diffInDays($asset->warranty_end, false); 
                                                    $warningClass = $days <= 30 ? 'danger' : ($days <= 60 ? 'warning' : 'success');
                                                @endphp
                                                <span class="badge bg-{{ $warningClass }}">
                                                    <i class="ti ti-shield-check me-1"></i>
                                                    {{ $asset->warranty_end->format('M d, Y') }}
                                                </span>
                                                @if($days <= 90)
                                                    <div><small class="text-muted">{{ abs($days) }} days {{ $days < 0 ? 'expired' : 'remaining' }}</small></div>
                                                @endif
                                            @else
                                                <span class="text-muted">No warranty</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('assets.show', $asset) }}" 
                                                   class="btn btn-sm btn-outline-info" 
                                                   data-bs-toggle="tooltip" 
                                                   title="View Details">
                                                    <i class="ti ti-eye"></i>
                                                </a>
                                                <a href="{{ route('assets.edit', $asset) }}" 
                                                   class="btn btn-sm btn-outline-primary" 
                                                   data-bs-toggle="tooltip" 
                                                   title="Edit Asset">
                                                    <i class="ti ti-edit"></i>
                                                </a>
                                                <form action="{{ route('assets.destroy', $asset) }}" method="POST" 
                                                      style="display: inline-block;" 
                                                      onsubmit="return confirm('Are you sure you want to delete this asset? This action cannot be undone.')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn btn-sm btn-outline-danger" 
                                                            data-bs-toggle="tooltip" 
                                                            title="Delete Asset">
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
                    @if($assets->hasPages())
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div class="text-muted">
                                Showing {{ $assets->firstItem() }} to {{ $assets->lastItem() }} of {{ $assets->total() }} results
                            </div>
                            {{ $assets->withQueryString()->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Image Modal -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalLabel">
                        <i class="ti ti-photo me-2"></i><span id="modalImageTitle">Asset Image</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalImage" src="" alt="" class="img-fluid rounded-3">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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

function showImageModal(imageSrc, assetName) {
    document.getElementById('modalImage').src = imageSrc;
    document.getElementById('modalImage').alt = assetName;
    document.getElementById('modalImageTitle').textContent = assetName + ' - Asset Image';
    
    var imageModal = new bootstrap.Modal(document.getElementById('imageModal'));
    imageModal.show();
}
</script>
@endpush

@push('styles')
<style>
.cursor-pointer {
    cursor: pointer;
}
.cursor-pointer:hover {
    transform: scale(1.1);
    transition: transform 0.2s ease-in-out;
}
</style>
@endpush