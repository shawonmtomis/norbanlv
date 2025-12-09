@extends('layouts.vertical', ['title' => 'Suppliers Management'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'System Management', 'title' => 'Suppliers'])

    <div class="row">
        <!-- Statistics Cards -->
        <div class="col-12 mb-4">
            <div class="row g-3">
                <div class="col-xl-2 col-md-4 col-sm-6">
                    <div class="card bg-primary text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h3 class="mb-1 text-white">{{ $statistics['total'] }}</h3>
                                    <p class="mb-0">Total Suppliers</p>
                                </div>
                                <div class="avatar-md">
                                    <span class="avatar-title bg-primary bg-gradient rounded-circle">
                                        <i class="ti ti-building-store h3 mb-0"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-2 col-md-4 col-sm-6">
                    <div class="card bg-success text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h3 class="mb-1 text-white">{{ $statistics['active'] }}</h3>
                                    <p class="mb-0">Active Suppliers</p>
                                </div>
                                <div class="avatar-md">
                                    <span class="avatar-title bg-success bg-gradient rounded-circle">
                                        <i class="ti ti-check-circle h3 mb-0"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-2 col-md-4 col-sm-6">
                    <div class="card bg-info text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h3 class="mb-1 text-white">{{ $statistics['knit'] }}</h3>
                                    <p class="mb-0">Knit Suppliers</p>
                                </div>
                                <div class="avatar-md">
                                    <span class="avatar-title bg-info bg-gradient rounded-circle">
                                        <i class="ti ti-shirt h3 mb-0"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-2 col-md-4 col-sm-6">
                    <div class="card bg-warning text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h3 class="mb-1 text-white">{{ $statistics['woven'] }}</h3>
                                    <p class="mb-0">Woven Suppliers</p>
                                </div>
                                <div class="avatar-md">
                                    <span class="avatar-title bg-warning bg-gradient rounded-circle">
                                        <i class="ti ti-texture h3 mb-0"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-2 col-md-4 col-sm-6">
                    <div class="card bg-secondary text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h3 class="mb-1 text-white">{{ $statistics['accessories'] }}</h3>
                                    <p class="mb-0">Accessories</p>
                                </div>
                                <div class="avatar-md">
                                    <span class="avatar-title bg-secondary bg-gradient rounded-circle">
                                        <i class="ti ti-components h3 mb-0"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-2 col-md-4 col-sm-6">
                    <div class="card bg-dark text-white h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h3 class="mb-1 text-white">${{ number_format($statistics['total_value'], 0) }}</h3>
                                    <p class="mb-0">Total Value</p>
                                </div>
                                <div class="avatar-md">
                                    <span class="avatar-title bg-dark bg-gradient rounded-circle">
                                        <i class="ti ti-currency-dollar h3 mb-0"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters and Table -->
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h4 class="card-title mb-0">
                                <i class="ti ti-building-store me-2"></i>Supplier Management
                            </h4>
                        </div>
                        <div class="col-auto">
                            <div class="d-flex gap-2">
                                <a href="{{ route('system.suppliers.statistics') }}" class="btn btn-outline-info btn-sm">
                                    <i class="ti ti-chart-bar me-1"></i>Statistics Report
                                </a>
                                <a href="{{ route('system.suppliers.export') }}" class="btn btn-outline-success btn-sm">
                                    <i class="ti ti-download me-1"></i>Export
                                </a>
                                <a href="{{ route('system.suppliers.create') }}" class="btn btn-primary btn-sm">
                                    <i class="ti ti-plus me-1"></i>Add Supplier
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="ti ti-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="ti ti-alert-circle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Advanced Filters -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card bg-light">
                                <div class="card-header py-2">
                                    <h6 class="mb-0">
                                        <i class="ti ti-filter me-1"></i>Advanced Filters
                                        <button class="btn btn-sm btn-outline-primary ms-2" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse">
                                            <i class="ti ti-chevron-down"></i>
                                        </button>
                                    </h6>
                                </div>
                                <div class="collapse" id="filterCollapse">
                                    <div class="card-body">
                                        <form method="GET" id="filterForm">
                                            <div class="row g-3">
                                                <div class="col-md-3">
                                                    <label class="form-label">Search</label>
                                                    <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Name, code, email...">
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="form-label">Type</label>
                                                    <select name="supplier_type" class="form-select">
                                                        <option value="">All Types</option>
                                                        <option value="Knit" {{ request('supplier_type') == 'Knit' ? 'selected' : '' }}>Knit</option>
                                                        <option value="Woven" {{ request('supplier_type') == 'Woven' ? 'selected' : '' }}>Woven</option>
                                                        <option value="Accessories" {{ request('supplier_type') == 'Accessories' ? 'selected' : '' }}>Accessories</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="form-label">Status *</label>
                                                    <select name="status" class="form-select" style="display: block !important; visibility: visible !important;">
                                                        <option value="">All Status</option>
                                                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                                        <option value="blacklisted" {{ request('status') == 'blacklisted' ? 'selected' : '' }}>Blacklisted</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="form-label">Min Rating</label>
                                                    <select name="min_rating" class="form-select">
                                                        <option value="">Any Rating</option>
                                                        <option value="1" {{ request('min_rating') == '1' ? 'selected' : '' }}>1+ Stars</option>
                                                        <option value="2" {{ request('min_rating') == '2' ? 'selected' : '' }}>2+ Stars</option>
                                                        <option value="3" {{ request('min_rating') == '3' ? 'selected' : '' }}>3+ Stars</option>
                                                        <option value="4" {{ request('min_rating') == '4' ? 'selected' : '' }}>4+ Stars</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label">Actions</label>
                                                    <div class="d-flex gap-2">
                                                        <button type="submit" class="btn btn-primary">
                                                            <i class="ti ti-search me-1"></i>Filter
                                                        </button>
                                                        <a href="{{ route('system.suppliers.index') }}" class="btn btn-secondary">
                                                            <i class="ti ti-x me-1"></i>Clear
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Suppliers Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle" id="suppliersTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>
                                        <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'supplier_code', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc']) }}" class="text-white text-decoration-none">
                                            Code <i class="ti ti-chevron-up-down ms-1"></i>
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'name', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc']) }}" class="text-white text-decoration-none">
                                            Supplier <i class="ti ti-chevron-up-down ms-1"></i>
                                        </a>
                                    </th>
                                    <th>Type</th>
                                    <th>Contact</th>
                                    <th>Location</th>
                                    <th>
                                        <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'rating', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc']) }}" class="text-white text-decoration-none">
                                            Rating <i class="ti ti-chevron-up-down ms-1"></i>
                                        </a>
                                    </th>
                                    <th>Orders</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($suppliers as $supplier)
                                    <tr>
                                        <td>
                                            <span class="fw-bold text-primary">{{ $supplier->supplier_code }}</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($supplier->logo)
                                                    <div class="me-2">
                                                        <img src="{{ Storage::url($supplier->logo) }}" alt="Logo" class="supplier-logo rounded" style="width: 40px; height: 40px; object-fit: contain; border: 1px solid #e9ecef;">
                                                    </div>
                                                @else
                                                    <div class="avatar avatar-sm bg-primary text-white me-2">
                                                        {{ substr($supplier->name, 0, 1) }}
                                                    </div>
                                                @endif
                                                <div>
                                                    <div class="fw-semibold">{{ $supplier->name }}</div>
                                                    @if($supplier->category)
                                                        <small class="text-muted">{{ $supplier->category }}</small>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $supplier->supplier_type_badge }}">
                                                {{ $supplier->supplier_type }}
                                            </span>
                                        </td>
                                        <td>
                                            <div>
                                                @if($supplier->contact_person)
                                                    <div class="fw-medium">{{ $supplier->contact_person }}</div>
                                                @endif
                                                @if($supplier->phone)
                                                    <small class="text-muted">{{ $supplier->phone }}</small>
                                                @endif
                                                @if($supplier->email)
                                                    <br><small class="text-muted">{{ $supplier->email }}</small>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            @if($supplier->city)
                                                <i class="ti ti-map-pin me-1 text-muted"></i>{{ $supplier->city }}
                                                @if($supplier->country && $supplier->country !== 'Bangladesh')
                                                    <br><small class="text-muted">{{ $supplier->country }}</small>
                                                @endif
                                            @else
                                                <span class="text-muted">Not specified</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="rating-display">
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= $supplier->rating)
                                                        <i class="ti ti-star-filled text-warning"></i>
                                                    @else
                                                        <i class="ti ti-star text-muted"></i>
                                                    @endif
                                                @endfor
                                                <div class="small text-muted">{{ $supplier->formatted_rating }}</div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="text-center">
                                                <div class="fw-bold">{{ $supplier->total_orders }}</div>
                                                <small class="text-muted">${{ $supplier->formatted_total_value }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $supplier->status_badge }}">
                                                {{ ucfirst($supplier->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('system.suppliers.show', $supplier) }}" class="btn btn-sm btn-info" title="View">
                                                <i class="ti ti-eye"></i>
                                            </a>
                                            <a href="{{ route('system.suppliers.edit', $supplier) }}" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="ti ti-pencil"></i>
                                            </a>
                                            <form action="{{ route('system.suppliers.destroy', $supplier) }}" method="POST" style="display: inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure?')">
                                                    <i class="ti ti-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-4">
                                            <div class="d-flex flex-column align-items-center">
                                                <i class="ti ti-building-store h1 text-muted mb-2"></i>
                                                <h5>No suppliers found</h5>
                                                <p class="text-muted">Try adjusting your filters or add a new supplier.</p>
                                                <a href="{{ route('system.suppliers.create') }}" class="btn btn-primary">
                                                    <i class="ti ti-plus me-1"></i>Add First Supplier
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($suppliers->hasPages())
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div class="text-muted">
                                Showing {{ $suppliers->firstItem() }} to {{ $suppliers->lastItem() }} of {{ $suppliers->total() }} results
                            </div>
                            {{ $suppliers->links() }}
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
    // Auto-submit filter form on change
    const filterForm = document.getElementById('filterForm');
    const filterInputs = filterForm.querySelectorAll('select, input');
    
    filterInputs.forEach(input => {
        if (input.type !== 'text') { // Auto-submit for selects, not text inputs
            input.addEventListener('change', function() {
                filterForm.submit();
            });
        }
    });

    // Search with debounce
    const searchInput = filterForm.querySelector('input[name="search"]');
    let searchTimeout;
    
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            filterForm.submit();
        }, 500);
    });
});
</script>
@endpush

@section('style')
<style>
.rating-display {
    font-size: 0.9rem;
}

.avatar {
    width: 32px;
    height: 32px;
}

.avatar.avatar-sm {
    width: 28px;
    height: 28px;
    font-size: 12px;
}

.table th {
    font-weight: 600;
    font-size: 0.875rem;
}

.badge {
    font-size: 0.75rem;
}
</style>
@endsection