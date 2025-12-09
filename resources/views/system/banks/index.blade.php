@extends('layouts.vertical', ['title' => 'Banks Management'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'System Management', 'title' => 'Banks'])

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
                                    <p class="mb-0">Total Banks</p>
                                </div>
                                <div class="avatar-md">
                                    <span class="avatar-title bg-primary bg-gradient rounded-circle">
                                        <i class="ti ti-building-bank h3 mb-0"></i>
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
                                    <p class="mb-0">Active Banks</p>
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
                                    <h3 class="mb-1 text-white">{{ $statistics['commercial'] }}</h3>
                                    <p class="mb-0">Commercial</p>
                                </div>
                                <div class="avatar-md">
                                    <span class="avatar-title bg-info bg-gradient rounded-circle">
                                        <i class="ti ti-building h3 mb-0"></i>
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
                                    <h3 class="mb-1 text-white">{{ $statistics['islamic'] }}</h3>
                                    <p class="mb-0">Islamic</p>
                                </div>
                                <div class="avatar-md">
                                    <span class="avatar-title bg-warning bg-gradient rounded-circle">
                                        <i class="ti ti-moon-stars h3 mb-0"></i>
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
                                    <h3 class="mb-1 text-white">{{ $statistics['government'] }}</h3>
                                    <p class="mb-0">Government</p>
                                </div>
                                <div class="avatar-md">
                                    <span class="avatar-title bg-secondary bg-gradient rounded-circle">
                                        <i class="ti ti-shield-check h3 mb-0"></i>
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
                                    <h3 class="mb-1 text-white">{{ number_format($statistics['total_balance'], 0) }}</h3>
                                    <p class="mb-0">Total Balance</p>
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
                                <i class="ti ti-building-bank me-2"></i>Bank Management
                            </h4>
                        </div>
                        <div class="col-auto">
                            <div class="d-flex gap-2">
                                <a href="{{ route('system.banks.export') }}" class="btn btn-outline-success btn-sm">
                                    <i class="ti ti-download me-1"></i>Export
                                </a>
                                <a href="{{ route('system.banks.create') }}" class="btn btn-primary btn-sm">
                                    <i class="ti ti-plus me-1"></i>Add Bank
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
                                                    <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Name, code, SWIFT...">
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="form-label">Type</label>
                                                    <select name="bank_type" class="form-select">
                                                        <option value="">All Types</option>
                                                        <option value="Commercial" {{ request('bank_type') == 'Commercial' ? 'selected' : '' }}>Commercial</option>
                                                        <option value="Islamic" {{ request('bank_type') == 'Islamic' ? 'selected' : '' }}>Islamic</option>
                                                        <option value="Government" {{ request('bank_type') == 'Government' ? 'selected' : '' }}>Government</option>
                                                        <option value="Private" {{ request('bank_type') == 'Private' ? 'selected' : '' }}>Private</option>
                                                        <option value="Foreign" {{ request('bank_type') == 'Foreign' ? 'selected' : '' }}>Foreign</option>
                                                        <option value="Development" {{ request('bank_type') == 'Development' ? 'selected' : '' }}>Development</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="form-label">Status</label>
                                                    <select name="status" class="form-select">
                                                        <option value="">All Status</option>
                                                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                                        <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                                                        <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="form-label">Country</label>
                                                    <input type="text" name="country" class="form-control" value="{{ request('country') }}" placeholder="Country">
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label">Actions</label>
                                                    <div class="d-flex gap-2">
                                                        <button type="submit" class="btn btn-primary">
                                                            <i class="ti ti-search me-1"></i>Filter
                                                        </button>
                                                        <a href="{{ route('system.banks.index') }}" class="btn btn-secondary">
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

                    <!-- Banks Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle" id="banksTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>
                                        <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'bank_code', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc']) }}" class="text-white text-decoration-none">
                                            Code <i class="ti ti-chevron-up-down ms-1"></i>
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'name', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc']) }}" class="text-white text-decoration-none">
                                            Bank <i class="ti ti-chevron-up-down ms-1"></i>
                                        </a>
                                    </th>
                                    <th>Type</th>
                                    <th>Branch</th>
                                    <th>Contact</th>
                                    <th>Location</th>
                                    <th>SWIFT</th>
                                    <th>Accounts</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($banks as $bank)
                                    <tr>
                                        <td>
                                            <span class="fw-bold text-primary">{{ $bank->bank_code }}</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($bank->logo)
                                                    <div class="me-2">
                                                        <img src="{{ Storage::url($bank->logo) }}" alt="Logo" class="bank-logo rounded" style="width: 40px; height: 40px; object-fit: contain; border: 1px solid #e9ecef;">
                                                    </div>
                                                @else
                                                    <div class="avatar avatar-sm bg-primary text-white me-2">
                                                        {{ substr($bank->name, 0, 1) }}
                                                    </div>
                                                @endif
                                                <div>
                                                    <div class="fw-semibold">{{ $bank->name }}</div>
                                                    @if($bank->routing_number)
                                                        <small class="text-muted">Routing: {{ $bank->routing_number }}</small>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $bank->bank_type_badge }}">
                                                {{ $bank->bank_type }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($bank->branch_name)
                                                <div class="fw-medium">{{ $bank->branch_name }}</div>
                                                @if($bank->branch_code)
                                                    <small class="text-muted">{{ $bank->branch_code }}</small>
                                                @endif
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div>
                                                @if($bank->contact_person)
                                                    <div class="fw-medium">{{ $bank->contact_person }}</div>
                                                @endif
                                                @if($bank->phone)
                                                    <small class="text-muted">{{ $bank->phone }}</small>
                                                @endif
                                                @if($bank->email)
                                                    <br><small class="text-muted">{{ $bank->email }}</small>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            @if($bank->city)
                                                <i class="ti ti-map-pin me-1 text-muted"></i>{{ $bank->city }}
                                                @if($bank->country && $bank->country !== 'Bangladesh')
                                                    <br><small class="text-muted">{{ $bank->country }}</small>
                                                @endif
                                            @else
                                                <span class="text-muted">Not specified</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($bank->swift_code)
                                                <span class="badge bg-info">{{ $bank->swift_code }}</span>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="text-center">
                                                <div class="fw-bold">{{ $bank->total_accounts }}</div>
                                                <small class="text-muted">${{ $bank->formatted_total_balance }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $bank->status_badge }}">
                                                {{ ucfirst($bank->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('system.banks.show', $bank) }}" class="btn btn-sm btn-info" title="View">
                                                <i class="ti ti-eye"></i>
                                            </a>
                                            <a href="{{ route('system.banks.edit', $bank) }}" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="ti ti-pencil"></i>
                                            </a>
                                            <form action="{{ route('system.banks.destroy', $bank) }}" method="POST" style="display: inline-block;">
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
                                        <td colspan="10" class="text-center py-4">
                                            <div class="d-flex flex-column align-items-center">
                                                <i class="ti ti-building-bank h1 text-muted mb-2"></i>
                                                <h5>No banks found</h5>
                                                <p class="text-muted">Try adjusting your filters or add a new bank.</p>
                                                <a href="{{ route('system.banks.create') }}" class="btn btn-primary">
                                                    <i class="ti ti-plus me-1"></i>Add First Bank
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($banks->hasPages())
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div class="text-muted">
                                Showing {{ $banks->firstItem() }} to {{ $banks->lastItem() }} of {{ $banks->total() }} results
                            </div>
                            {{ $banks->links() }}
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
    if (filterForm) {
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
        if (searchInput) {
            let searchTimeout;
            
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    filterForm.submit();
                }, 500);
            });
        }
    }
});
</script>
@endpush

@section('style')
<style>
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

