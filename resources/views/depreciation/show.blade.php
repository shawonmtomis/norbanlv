@extends('layouts.vertical', ['title' => 'Depreciation Register Details'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Asset Management', 'title' => 'Depreciation Register Details'])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="card-title mb-0">
                            <i class="ti ti-calculator me-2"></i>Depreciation Register #{{ $register->id }}
                        </h4>
                        <div class="btn-group">
                            <a href="{{ route('depreciation.edit', $register->id) }}" class="btn btn-primary btn-sm">
                                <i class="ti ti-edit me-1"></i> Edit
                            </a>
                            <a href="{{ route('depreciation.index') }}" class="btn btn-secondary btn-sm">
                                <i class="ti ti-arrow-left me-1"></i> Back
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Asset Information -->
                        <div class="col-md-6">
                            <div class="card border-start border-primary border-4">
                                <div class="card-body">
                                    <h5 class="card-title text-primary">
                                        <i class="ti ti-package me-2"></i>Asset Information
                                    </h5>
                                    <div class="table-responsive">
                                        <table class="table table-borderless">
                                            <tr>
                                                <td class="fw-bold">Asset Tag:</td>
                                                <td>{{ $register->asset->asset_tag }}</td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">Asset Name:</td>
                                                <td>{{ $register->asset->name }}</td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">Department:</td>
                                                <td>{{ optional($register->asset->department)->name ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">Purchase Date:</td>
                                                <td>{{ optional($register->asset->purchase_date)->format('M d, Y') ?? 'N/A' }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Depreciation Details -->
                        <div class="col-md-6">
                            <div class="card border-start border-info border-4">
                                <div class="card-body">
                                    <h5 class="card-title text-info">
                                        <i class="ti ti-settings me-2"></i>Depreciation Details
                                    </h5>
                                    <div class="table-responsive">
                                        <table class="table table-borderless">
                                            <tr>
                                                <td class="fw-bold">Method:</td>
                                                <td>
                                                    <span class="badge bg-info">
                                                        {{ $register->method === 'straight_line' ? 'Straight Line' : 'Declining Balance' }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">Start Date:</td>
                                                <td>{{ $register->start_date->format('M d, Y') }}</td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">Useful Life:</td>
                                                <td>{{ $register->useful_life_months }} months</td>
                                            </tr>
                                            <tr>
                                                <td class="fw-bold">End Date:</td>
                                                <td>{{ $register->start_date->copy()->addMonths($register->useful_life_months)->format('M d, Y') }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Financial Summary -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card border-start border-success border-4">
                                <div class="card-body">
                                    <h5 class="card-title text-success">
                                        <i class="ti ti-currency-dollar me-2"></i>Financial Summary
                                    </h5>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="text-center">
                                                <div class="fw-bold text-primary">Original Cost</div>
                                                <div class="h4 mb-0">৳{{ number_format($register->cost, 2) }}</div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="text-center">
                                                <div class="fw-bold text-warning">Residual Value</div>
                                                <div class="h4 mb-0">৳{{ number_format($register->residual_value, 2) }}</div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="text-center">
                                                <div class="fw-bold text-info">Depreciable Amount</div>
                                                <div class="h4 mb-0">৳{{ number_format($register->cost - $register->residual_value, 2) }}</div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="text-center">
                                                <div class="fw-bold text-success">Monthly Depreciation</div>
                                                <div class="h4 mb-0">৳{{ number_format(($register->cost - $register->residual_value) / $register->useful_life_months, 2) }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Depreciation Progress -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="ti ti-chart-line me-2"></i>Depreciation Progress
                                    </h5>
                                </div>
                                <div class="card-body">
                                    @php
                                        $monthsPassed = $register->start_date->diffInMonths(now());
                                        $progressPercent = min(($monthsPassed / $register->useful_life_months) * 100, 100);
                                        $monthlyDepreciation = ($register->cost - $register->residual_value) / $register->useful_life_months;
                                        $accumulatedDepreciation = min($monthsPassed * $monthlyDepreciation, $register->cost - $register->residual_value);
                                        $currentBookValue = $register->cost - $accumulatedDepreciation;
                                    @endphp
                                    
                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <div class="text-center">
                                                <div class="text-muted">Progress</div>
                                                <div class="h5 text-primary">{{ round($progressPercent, 1) }}%</div>
                                                <div class="progress" style="height: 8px;">
                                                    <div class="progress-bar bg-primary" style="width: {{ $progressPercent }}%"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="text-center">
                                                <div class="text-muted">Accumulated Depreciation</div>
                                                <div class="h5 text-warning">৳{{ number_format($accumulatedDepreciation, 2) }}</div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="text-center">
                                                <div class="text-muted">Current Book Value</div>
                                                <div class="h5 text-success">৳{{ number_format($currentBookValue, 2) }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Depreciation Schedule -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="ti ti-calendar me-2"></i>Depreciation Schedule
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                                        <table class="table table-striped align-middle">
                                            <thead class="table-dark sticky-top">
                                                <tr>
                                                    <th>Period</th>
                                                    <th>Date</th>
                                                    <th>Depreciation</th>
                                                    <th>Accumulated</th>
                                                    <th>Book Value</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($schedule as $period)
                                                    <tr class="{{ $period['date']->isPast() ? 'table-light' : '' }}">
                                                        <td>Month {{ $period['month'] }}</td>
                                                        <td>{{ $period['date']->format('M Y') }}</td>
                                                        <td>৳{{ number_format($period['depreciation'], 2) }}</td>
                                                        <td>৳{{ number_format($period['accumulated_depreciation'], 2) }}</td>
                                                        <td>৳{{ number_format($period['book_value'], 2) }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body text-center">
                                    <a href="{{ route('depreciation.edit', $register->id) }}" class="btn btn-primary btn-sm me-2">
                                        <i class="ti ti-edit me-1"></i> Edit Register
                                    </a>
                                    <form action="{{ route('depreciation.destroy', $register->id) }}" method="POST" 
                                          style="display: inline-block;" class="me-2"
                                          onsubmit="return confirm('Are you sure you want to delete this depreciation register? This action cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="ti ti-trash me-1"></i> Delete Register
                                        </button>
                                    </form>
                                    <a href="{{ route('depreciation.index') }}" class="btn btn-secondary btn-sm">
                                        <i class="ti ti-list me-1"></i> All Registers
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
// No custom scripts needed - using standard form submission for delete
</script>
@endpush