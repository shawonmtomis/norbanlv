@extends('layouts.vertical', ['title' => 'Vendors'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Asset Management', 'title' => 'Vendors'])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="card-title mb-0">
                            <i class="ti ti-truck me-2"></i>Vendor Management
                        </h4>
                        <a href="{{ route('vendors.create') }}" class="btn btn-primary btn-sm">
                            <i class="ti ti-plus me-1"></i> Create Vendor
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
                            <div class="card border-start border-primary border-4 bg-light-primary">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <div class="avatar-sm rounded-circle bg-primary">
                                                <span class="avatar-title bg-primary rounded-circle">
                                                    <i class="ti ti-truck text-white"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-0">Total Vendors</h6>
                                            <p class="text-muted mb-0">{{ $vendors->total() }}</p>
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
                                            <h6 class="mb-0">Active Vendors</h6>
                                            <p class="text-muted mb-0">{{ $vendors->where('status', 'active')->count() }}</p>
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
                                                    <i class="ti ti-map-pin text-white"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-0">Local Vendors</h6>
                                            <p class="text-muted mb-0">{{ $vendors->where('country', 'Bangladesh')->count() }}</p>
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
                                                    <i class="ti ti-package text-white"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-0">IT Suppliers</h6>
                                            <p class="text-muted mb-0">{{ $vendors->where('category', 'IT Equipment')->count() }}</p>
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
                                    <th><i class="ti ti-building me-1"></i>Company Name</th>
                                    <th><i class="ti ti-user me-1"></i>Contact Person</th>
                                    <th><i class="ti ti-phone me-1"></i>Phone</th>
                                    <th><i class="ti ti-mail me-1"></i>Email</th>
                                    <th><i class="ti ti-map-pin me-1"></i>Location</th>
                                    <th><i class="ti ti-flag me-1"></i>Status</th>
                                    <th><i class="ti ti-settings me-1"></i>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($vendors as $vendor)
                                    <tr>
                                        <td>
                                            <div class="fw-medium">{{ $vendor->name }}</div>
                                            @if($vendor->category)
                                                <small class="text-muted">{{ $vendor->category }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <i class="ti ti-user me-1 text-muted"></i>
                                            {{ $vendor->contact ?: 'Not specified' }}
                                        </td>
                                        <td>
                                            @if($vendor->phone)
                                                <a href="tel:{{ $vendor->phone }}" class="text-decoration-none">
                                                    <i class="ti ti-phone me-1"></i>{{ $vendor->phone }}
                                                </a>
                                            @else
                                                <span class="text-muted">Not available</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($vendor->email)
                                                <a href="mailto:{{ $vendor->email }}" class="text-decoration-none">
                                                    <i class="ti ti-mail me-1"></i>{{ $vendor->email }}
                                                </a>
                                            @else
                                                <span class="text-muted">Not available</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($vendor->address)
                                                <i class="ti ti-map-pin me-1 text-muted"></i>
                                                {{ Str::limit($vendor->address, 30) }}
                                            @else
                                                <span class="text-muted">Not specified</span>
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $statusColor = $vendor->status === 'active' ? 'success' : 'secondary';
                                            @endphp
                                            <span class="badge bg-{{ $statusColor }}">
                                                {{ ucfirst($vendor->status ?? 'active') }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('vendors.show', $vendor) }}" 
                                                   class="btn btn-sm btn-outline-info" 
                                                   data-bs-toggle="tooltip" 
                                                   title="View Details">
                                                    <i class="ti ti-eye"></i>
                                                </a>
                                                <a href="{{ route('vendors.edit', $vendor) }}" 
                                                   class="btn btn-sm btn-outline-primary" 
                                                   data-bs-toggle="tooltip" 
                                                   title="Edit Vendor">
                                                    <i class="ti ti-edit"></i>
                                                </a>
                                                <form action="{{ route('vendors.destroy', $vendor) }}" method="POST" 
                                                      style="display: inline-block;" 
                                                      onsubmit="return confirm('Are you sure you want to delete this vendor? This action cannot be undone.')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn btn-sm btn-outline-danger" 
                                                            data-bs-toggle="tooltip" 
                                                            title="Delete Vendor">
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
                    @if($vendors->hasPages())
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div class="text-muted">
                                Showing {{ $vendors->firstItem() }} to {{ $vendors->lastItem() }} of {{ $vendors->total() }} results
                            </div>
                            {{ $vendors->links() }}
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