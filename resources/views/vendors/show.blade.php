@extends('layouts.vertical', ['title' => 'Vendor Details'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Asset Management', 'title' => 'Vendor Details'])

    <div class="row">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="card-title mb-0">
                            <i class="ti ti-truck me-2"></i>{{ $vendor->name }}
                        </h4>
                        <div class="btn-group">
                            <a href="{{ route('vendors.edit', $vendor) }}" class="btn btn-primary btn-sm">
                                <i class="ti ti-edit me-1"></i> Edit Vendor
                            </a>
                            <form action="{{ route('vendors.destroy', $vendor) }}" method="POST" 
                                  style="display: inline-block;" class="ms-1"
                                  onsubmit="return confirm('Are you sure you want to delete this vendor? This action cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="ti ti-trash me-1"></i> Delete
                                </button>
                            </form>
                            <a href="{{ route('vendors.index') }}" class="btn btn-outline-secondary btn-sm ms-1">
                                <i class="ti ti-arrow-left me-1"></i> Back to Vendors
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Vendor Information -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="text-primary mb-3">
                                <i class="ti ti-info-circle me-2"></i>Basic Information
                            </h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-semibold text-muted">Vendor Name:</td>
                                    <td class="fw-medium">{{ $vendor->name }}</td>
                                </tr>
                                @if($vendor->type)
                                    <tr>
                                        <td class="fw-semibold text-muted">Type:</td>
                                        <td>
                                            <span class="badge bg-info">{{ ucfirst($vendor->type) }}</span>
                                        </td>
                                    </tr>
                                @endif
                                @if($vendor->category)
                                    <tr>
                                        <td class="fw-semibold text-muted">Category:</td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $vendor->category }}</span>
                                        </td>
                                    </tr>
                                @endif
                                @if($vendor->registration_number)
                                    <tr>
                                        <td class="fw-semibold text-muted">Registration:</td>
                                        <td>{{ $vendor->registration_number }}</td>
                                    </tr>
                                @endif
                                @if($vendor->tax_number)
                                    <tr>
                                        <td class="fw-semibold text-muted">Tax Number:</td>
                                        <td>{{ $vendor->tax_number }}</td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-primary mb-3">
                                <i class="ti ti-phone me-2"></i>Contact Information
                            </h5>
                            <table class="table table-borderless">
                                @if($vendor->contact_person)
                                    <tr>
                                        <td class="fw-semibold text-muted">Contact Person:</td>
                                        <td class="fw-medium">{{ $vendor->contact_person }}</td>
                                    </tr>
                                @endif
                                @if($vendor->email)
                                    <tr>
                                        <td class="fw-semibold text-muted">Email:</td>
                                        <td>
                                            <a href="mailto:{{ $vendor->email }}" class="text-primary">
                                                <i class="ti ti-mail me-1"></i>{{ $vendor->email }}
                                            </a>
                                        </td>
                                    </tr>
                                @endif
                                @if($vendor->phone)
                                    <tr>
                                        <td class="fw-semibold text-muted">Phone:</td>
                                        <td>
                                            <a href="tel:{{ $vendor->phone }}" class="text-primary">
                                                <i class="ti ti-phone me-1"></i>{{ $vendor->phone }}
                                            </a>
                                        </td>
                                    </tr>
                                @endif
                                @if($vendor->website)
                                    <tr>
                                        <td class="fw-semibold text-muted">Website:</td>
                                        <td>
                                            <a href="{{ $vendor->website }}" target="_blank" class="text-primary">
                                                <i class="ti ti-external-link me-1"></i>{{ $vendor->website }}
                                            </a>
                                        </td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    <!-- Address Information -->
                    @if($vendor->address || $vendor->city || $vendor->state || $vendor->postal_code || $vendor->country)
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary mb-3">
                                    <i class="ti ti-map-pin me-2"></i>Address Information
                                </h5>
                                <div class="bg-light rounded p-3">
                                    @if($vendor->address)
                                        <p class="mb-1"><strong>Address:</strong> {{ $vendor->address }}</p>
                                    @endif
                                    @if($vendor->city || $vendor->state || $vendor->postal_code)
                                        <p class="mb-1">
                                            <strong>Location:</strong>
                                            @if($vendor->city){{ $vendor->city }}@endif
                                            @if($vendor->city && $vendor->state), @endif
                                            @if($vendor->state){{ $vendor->state }}@endif
                                            @if($vendor->postal_code) - {{ $vendor->postal_code }}@endif
                                        </p>
                                    @endif
                                    @if($vendor->country)
                                        <p class="mb-0"><strong>Country:</strong> {{ $vendor->country }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Description/Notes -->
                    @if($vendor->description || $vendor->notes)
                        <div class="row mb-4">
                            @if($vendor->description)
                                <div class="col-md-6">
                                    <h5 class="text-primary mb-3">
                                        <i class="ti ti-file-text me-2"></i>Description
                                    </h5>
                                    <div class="bg-light rounded p-3">
                                        <p class="mb-0">{{ $vendor->description }}</p>
                                    </div>
                                </div>
                            @endif
                            @if($vendor->notes)
                                <div class="col-md-6">
                                    <h5 class="text-primary mb-3">
                                        <i class="ti ti-notes me-2"></i>Notes
                                    </h5>
                                    <div class="bg-light rounded p-3">
                                        <p class="mb-0">{{ $vendor->notes }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Payment Terms -->
                    @if($vendor->payment_terms || $vendor->currency || $vendor->credit_limit)
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary mb-3">
                                    <i class="ti ti-currency-dollar me-2"></i>Financial Information
                                </h5>
                                <div class="row">
                                    @if($vendor->payment_terms)
                                        <div class="col-md-4">
                                            <div class="text-center p-3 border rounded">
                                                <i class="ti ti-calendar-due display-6 text-muted"></i>
                                                <h6 class="mt-2 mb-0">Payment Terms</h6>
                                                <p class="text-muted mb-0">{{ $vendor->payment_terms }}</p>
                                            </div>
                                        </div>
                                    @endif
                                    @if($vendor->currency)
                                        <div class="col-md-4">
                                            <div class="text-center p-3 border rounded">
                                                <i class="ti ti-currency display-6 text-muted"></i>
                                                <h6 class="mt-2 mb-0">Currency</h6>
                                                <p class="text-muted mb-0">{{ $vendor->currency }}</p>
                                            </div>
                                        </div>
                                    @endif
                                    @if($vendor->credit_limit)
                                        <div class="col-md-4">
                                            <div class="text-center p-3 border rounded">
                                                <i class="ti ti-credit-card display-6 text-muted"></i>
                                                <h6 class="mt-2 mb-0">Credit Limit</h6>
                                                <p class="text-muted mb-0">৳{{ number_format($vendor->credit_limit, 2) }}</p>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <!-- Vendor Status -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="ti ti-settings me-2"></i>Vendor Status
                    </h5>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        @if($vendor->status === 'active')
                            <div class="avatar-lg mx-auto mb-3">
                                <span class="avatar-title rounded-circle bg-success text-white">
                                    <i class="ti ti-check display-6"></i>
                                </span>
                            </div>
                            <h6 class="text-success">Active Vendor</h6>
                            <p class="text-muted mb-0">This vendor is currently active and can receive orders</p>
                        @else
                            <div class="avatar-lg mx-auto mb-3">
                                <span class="avatar-title rounded-circle bg-warning text-white">
                                    <i class="ti ti-pause display-6"></i>
                                </span>
                            </div>
                            <h6 class="text-warning">Inactive Vendor</h6>
                            <p class="text-muted mb-0">This vendor is currently inactive</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Quick Statistics -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="ti ti-chart-bar me-2"></i>Quick Statistics
                    </h5>
                </div>
                <div class="card-body">
                    @php
                        $totalAssets = $vendor->assets()->count();
                        $totalMaintenance = $vendor->maintenanceTickets()->count();
                        $totalValue = $vendor->assets()->sum('purchase_cost');
                    @endphp
                    
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="text-center p-3 border rounded">
                                <h4 class="text-primary mb-1">{{ $totalAssets }}</h4>
                                <p class="text-muted mb-0 small">Total Assets</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center p-3 border rounded">
                                <h4 class="text-info mb-1">{{ $totalMaintenance }}</h4>
                                <p class="text-muted mb-0 small">Maintenance</p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="text-center p-3 border rounded">
                                <h4 class="text-success mb-1">৳{{ number_format($totalValue, 0) }}</h4>
                                <p class="text-muted mb-0 small">Total Asset Value</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Assets -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="ti ti-package me-2"></i>Recent Assets
                    </h5>
                </div>
                <div class="card-body">
                    @php
                        $recentAssets = $vendor->assets()->latest()->take(5)->get();
                    @endphp
                    
                    @if($recentAssets->count() > 0)
                        @foreach($recentAssets as $asset)
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0">
                                    <div class="avatar-xs">
                                        <span class="avatar-title rounded-circle bg-primary text-white">
                                            <i class="ti ti-package"></i>
                                        </span>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1">{{ $asset->name }}</h6>
                                    <p class="text-muted mb-0">{{ $asset->asset_tag }}</p>
                                </div>
                                <div class="flex-shrink-0">
                                    <a href="{{ route('assets.show', $asset) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="ti ti-eye"></i>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                        
                        @if($totalAssets > 5)
                            <div class="text-center mt-3">
                                <small class="text-muted">And {{ $totalAssets - 5 }} more assets...</small>
                            </div>
                        @endif
                    @else
                        <div class="text-center text-muted py-3">
                            <i class="ti ti-package display-6"></i>
                            <p class="mt-2">No assets from this vendor</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection