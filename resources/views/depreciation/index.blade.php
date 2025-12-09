@extends('layouts.vertical', ['title' => 'Depreciation Registers'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Asset Management', 'title' => 'Depreciation Registers'])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="card-title mb-0">
                            <i class="ti ti-calculator me-2"></i>Depreciation Registers
                        </h4>
                        <a href="{{ route('depreciation.create') }}" class="btn btn-primary btn-sm">
                            <i class="ti ti-plus me-1"></i> Add Register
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
                                                    <i class="ti ti-calculator text-white"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-0">Total Registers</h6>
                                            <p class="text-muted mb-0">{{ $registers->total() }}</p>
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
                                                    <i class="ti ti-trending-down text-white"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-0">Straight Line</h6>
                                            <p class="text-muted mb-0">{{ $registers->where('method', 'straight_line')->count() }}</p>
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
                                                    <i class="ti ti-chart-line text-white"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-0">Declining Balance</h6>
                                            <p class="text-muted mb-0">{{ $registers->where('method', 'declining_balance')->count() }}</p>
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
                                                    <i class="ti ti-currency-dollar text-white"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-0">Total Cost</h6>
                                            <p class="text-muted mb-0">৳{{ number_format($registers->sum('cost'), 2) }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Enhanced Table -->
                    @if($registers->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th><i class="ti ti-package me-1"></i>Asset Details</th>
                                        <th><i class="ti ti-settings me-1"></i>Method</th>
                                        <th><i class="ti ti-currency-taka me-1"></i>Financial Info</th>
                                        <th><i class="ti ti-calendar me-1"></i>Timeline</th>
                                        <th><i class="ti ti-chart-bar me-1"></i>Progress</th>
                                        <th class="text-center"><i class="ti ti-settings me-1"></i>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($registers as $reg)
                                        <tr>
                                            <!-- Asset Details -->
                                            <td>
                                                <div class="d-flex flex-column">
                                                    <div class="fw-bold text-primary">{{ $reg->asset->asset_tag }}</div>
                                                    <div class="text-muted">{{ $reg->asset->name }}</div>
                                                    <small class="text-muted">
                                                        <i class="ti ti-building me-1"></i>{{ optional($reg->asset->department)->name ?? 'N/A' }}
                                                    </small>
                                                </div>
                                            </td>

                                            <!-- Method -->
                                            <td>
                                                @php
                                                    $methodColors = [
                                                        'straight_line' => 'info',
                                                        'declining_balance' => 'warning',
                                                        'sum_of_years' => 'primary'
                                                    ];
                                                    $methodColor = $methodColors[$reg->method] ?? 'secondary';
                                                @endphp
                                                <span class="badge bg-{{ $methodColor }}">
                                                    {{ $reg->method === 'straight_line' ? 'Straight Line' : 'Declining Balance' }}
                                                </span>
                                            </td>

                                            <!-- Financial Info -->
                                            <td>
                                                <div class="d-flex flex-column">
                                                    <div><strong>Cost:</strong> ৳{{ number_format($reg->cost, 2) }}</div>
                                                    <div><strong>Residual:</strong> ৳{{ number_format($reg->residual_value, 2) }}</div>
                                                    <div><strong>Depreciable:</strong> ৳{{ number_format($reg->cost - $reg->residual_value, 2) }}</div>
                                                </div>
                                            </td>

                                            <!-- Timeline -->
                                            <td>
                                                <div class="d-flex flex-column">
                                                    <div><strong>Start:</strong> {{ $reg->start_date->format('M d, Y') }}</div>
                                                    <div><strong>Life:</strong> {{ $reg->useful_life_months }} months</div>
                                                    <small class="text-muted">
                                                        @php
                                                            $endDate = $reg->start_date->addMonths($reg->useful_life_months);
                                                        @endphp
                                                        End: {{ $endDate->format('M d, Y') }}
                                                    </small>
                                                </div>
                                            </td>

                                            <!-- Progress -->
                                            <td>
                                                @php
                                                    $monthsPassed = $reg->start_date->diffInMonths(now());
                                                    $progressPercent = min(($monthsPassed / $reg->useful_life_months) * 100, 100);
                                                    $monthlyDepreciation = ($reg->cost - $reg->residual_value) / $reg->useful_life_months;
                                                    $accumulatedDepreciation = min($monthsPassed * $monthlyDepreciation, $reg->cost - $reg->residual_value);
                                                @endphp
                                                <div class="d-flex flex-column">
                                                    <div class="progress mb-1" style="height: 8px;">
                                                        <div class="progress-bar bg-primary" style="width: {{ $progressPercent }}%"></div>
                                                    </div>
                                                    <small class="text-muted">{{ round($progressPercent, 1) }}% completed</small>
                                                    <small class="text-success">Accumulated: ৳{{ number_format($accumulatedDepreciation, 2) }}</small>
                                                </div>
                                            </td>

                                            <!-- Actions -->
                                            <td class="text-center">
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('depreciation.show', $reg->id) }}" 
                                                       class="btn btn-sm btn-outline-info" 
                                                       data-bs-toggle="tooltip" 
                                                       title="View Details">
                                                        <i class="ti ti-eye"></i>
                                                    </a>
                                                    <a href="{{ route('depreciation.edit', $reg->id) }}" 
                                                       class="btn btn-sm btn-outline-primary" 
                                                       data-bs-toggle="tooltip" 
                                                       title="Edit Register">
                                                        <i class="ti ti-edit"></i>
                                                    </a>
                                                    <form action="{{ route('depreciation.destroy', $reg->id) }}" method="POST" 
                                                          style="display: inline-block;" 
                                                          onsubmit="return confirm('Are you sure you want to delete this depreciation register? This action cannot be undone.')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                                data-bs-toggle="tooltip" 
                                                                title="Delete Register">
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
                        @if($registers->hasPages())
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <div class="text-muted">
                                    Showing {{ $registers->firstItem() }} to {{ $registers->lastItem() }} of {{ $registers->total() }} results
                                </div>
                                {{ $registers->links() }}
                            </div>
                        @endif
                    @else
                        <!-- Empty State -->
                        <div class="text-center py-5">
                            <div class="avatar-lg mx-auto mb-4">
                                <span class="avatar-title rounded-circle bg-light text-muted">
                                    <i class="ti ti-calculator display-4"></i>
                                </span>
                            </div>
                            <h5 class="mb-3">No Depreciation Registers</h5>
                            <p class="text-muted mb-4">No depreciation registers have been created yet. Start by adding a new register.</p>
                            <a href="{{ route('depreciation.create') }}" class="btn btn-primary btn-sm">
                                <i class="ti ti-plus me-2"></i>Add First Register
                            </a>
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