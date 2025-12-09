@extends('layouts.vertical', ['title' => 'Supplier Details'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'System Management', 'title' => 'Supplier Details'])

    <div class="row">
        <div class="col-lg-8">
            <!-- Basic Information Card -->
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">
                            <i class="ti ti-building-store me-2"></i>{{ $supplier->name }}
                        </h4>
                        <div class="d-flex gap-2">
                            <span class="badge bg-{{ $supplier->supplier_type_badge }} fs-6">
                                {{ $supplier->supplier_type }}
                            </span>
                            <span class="badge bg-{{ $supplier->status_badge }} fs-6">
                                {{ ucfirst($supplier->status) }}
                            </span>
                        </div>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="row">
                        <!-- Logo and Basic Info -->
                        <div class="col-md-12 mb-4">
                            <div class="d-flex align-items-start">
                                @if($supplier->logo)
                                    <div class="me-3">
                                        <img src="{{ Storage::url($supplier->logo) }}" alt="Logo" class="rounded" style="width: 100px; height: 100px; object-fit: cover;">
                                    </div>
                                @endif
                                <div class="flex-grow-1">
                                    <h3 class="mb-1">{{ $supplier->name }}</h3>
                                    <p class="text-muted mb-2">
                                        <strong>Code:</strong> {{ $supplier->supplier_code }}
                                    </p>
                                    @if($supplier->category)
                                        <p class="text-muted mb-2">
                                            <strong>Category:</strong> {{ $supplier->category }}
                                        </p>
                                    @endif
                                    @if($supplier->website)
                                        <p class="mb-2">
                                            <strong>Website:</strong> 
                                            <a href="{{ $supplier->website }}" target="_blank" class="text-decoration-none">
                                                {{ $supplier->website }} <i class="ti ti-external-link"></i>
                                            </a>
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-uppercase text-muted mb-3">
                                <i class="ti ti-phone me-1"></i>Contact Information
                            </h5>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="table-responsive">
                                <table class="table table-borderless table-sm">
                                    @if($supplier->contact_person)
                                        <tr>
                                            <td class="fw-medium" style="width: 40%;">Contact Person:</td>
                                            <td>{{ $supplier->contact_person }}</td>
                                        </tr>
                                    @endif
                                    @if($supplier->phone)
                                        <tr>
                                            <td class="fw-medium">Phone:</td>
                                            <td><a href="tel:{{ $supplier->phone }}">{{ $supplier->phone }}</a></td>
                                        </tr>
                                    @endif
                                    @if($supplier->mobile)
                                        <tr>
                                            <td class="fw-medium">Mobile:</td>
                                            <td><a href="tel:{{ $supplier->mobile }}">{{ $supplier->mobile }}</a></td>
                                        </tr>
                                    @endif
                                </table>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="table-responsive">
                                <table class="table table-borderless table-sm">
                                    @if($supplier->email)
                                        <tr>
                                            <td class="fw-medium" style="width: 30%;">Email:</td>
                                            <td><a href="mailto:{{ $supplier->email }}">{{ $supplier->email }}</a></td>
                                        </tr>
                                    @endif
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Address Information -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-uppercase text-muted mb-3">
                                <i class="ti ti-map-pin me-1"></i>Address Information
                            </h5>
                        </div>
                        
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table class="table table-borderless table-sm">
                                    @if($supplier->address)
                                        <tr>
                                            <td class="fw-medium" style="width: 20%;">Address:</td>
                                            <td>{{ $supplier->address }}</td>
                                        </tr>
                                    @endif
                                    @if($supplier->city || $supplier->state || $supplier->country)
                                        <tr>
                                            <td class="fw-medium">Location:</td>
                                            <td>
                                                {{ $supplier->city }}
                                                @if($supplier->state && $supplier->city), {{ $supplier->state }}@endif
                                                @if($supplier->country && ($supplier->city || $supplier->state)), {{ $supplier->country }}@endif
                                            </td>
                                        </tr>
                                    @endif
                                    @if($supplier->postal_code)
                                        <tr>
                                            <td class="fw-medium">Postal Code:</td>
                                            <td>{{ $supplier->postal_code }}</td>
                                        </tr>
                                    @endif
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Business Information -->
                    @if($supplier->tax_number || $supplier->vat_number || $supplier->trade_license)
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-uppercase text-muted mb-3">
                                    <i class="ti ti-building me-1"></i>Business Information
                                </h5>
                            </div>
                            
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-borderless table-sm">
                                        @if($supplier->tax_number)
                                            <tr>
                                                <td class="fw-medium" style="width: 20%;">Tax Number:</td>
                                                <td>{{ $supplier->tax_number }}</td>
                                            </tr>
                                        @endif
                                        @if($supplier->vat_number)
                                            <tr>
                                                <td class="fw-medium">VAT Number:</td>
                                                <td>{{ $supplier->vat_number }}</td>
                                            </tr>
                                        @endif
                                        @if($supplier->trade_license)
                                            <tr>
                                                <td class="fw-medium">Trade License:</td>
                                                <td>{{ $supplier->trade_license }}</td>
                                            </tr>
                                        @endif
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Bank Details -->
                    @if($supplier->bank_details)
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-uppercase text-muted mb-3">
                                    <i class="ti ti-credit-card me-1"></i>Bank Details
                                </h5>
                                <div class="bg-light p-3 rounded">
                                    <pre class="mb-0">{{ $supplier->bank_details }}</pre>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Notes -->
                    @if($supplier->notes)
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-uppercase text-muted mb-3">
                                    <i class="ti ti-notes me-1"></i>Notes
                                </h5>
                                <div class="bg-light p-3 rounded">
                                    {{ $supplier->notes }}
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Documents -->
                    @if($supplier->documents && count($supplier->documents) > 0)
                        <div class="row">
                            <div class="col-12">
                                <h5 class="text-uppercase text-muted mb-3">
                                    <i class="ti ti-file me-1"></i>Documents
                                </h5>
                                <div class="row">
                                    @foreach($supplier->documents as $document)
                                        <div class="col-md-4 mb-3">
                                            <div class="card">
                                                <div class="card-body text-center">
                                                    <i class="ti ti-file h2 text-muted"></i>
                                                    <h6 class="card-title">{{ $document['name'] }}</h6>
                                                    <p class="card-text">
                                                        <small class="text-muted">
                                                            {{ number_format($document['size'] / 1024, 2) }} KB
                                                        </small>
                                                    </p>
                                                    <a href="{{ Storage::url($document['path']) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                        <i class="ti ti-download me-1"></i>Download
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Statistics Card -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="ti ti-chart-bar me-2"></i>Performance Statistics
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Rating -->
                    <div class="mb-4 text-center">
                        <div class="rating-display mb-2">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $supplier->rating)
                                    <i class="ti ti-star-filled text-warning h4"></i>
                                @else
                                    <i class="ti ti-star text-muted h4"></i>
                                @endif
                            @endfor
                        </div>
                        <h4 class="mb-1">{{ $supplier->formatted_rating }}</h4>
                        <p class="text-muted">Overall Rating</p>
                    </div>

                    <!-- Performance Metrics -->
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="text-center">
                                <h4 class="text-primary mb-1">{{ $supplier->total_orders }}</h4>
                                <p class="text-muted mb-0 small">Total Orders</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <h4 class="text-success mb-1">${{ $supplier->formatted_total_value }}</h4>
                                <p class="text-muted mb-0 small">Total Value</p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="text-center">
                                <h4 class="text-info mb-1">{{ number_format($supplier->average_lead_time, 1) }}</h4>
                                <p class="text-muted mb-0 small">Avg. Lead Time (Days)</p>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="mt-4">
                        <div class="d-grid gap-2">
                            <a href="{{ route('system.suppliers.edit', $supplier) }}" class="btn btn-primary">
                                <i class="ti ti-pencil me-1"></i>Edit Supplier
                            </a>
                            <button type="button" class="btn btn-outline-warning" onclick="updateRating()">
                                <i class="ti ti-star me-1"></i>Update Rating
                            </button>
                            @if($supplier->status !== 'blacklisted')
                                <button type="button" class="btn btn-outline-danger" onclick="blacklistSupplier()">
                                    <i class="ti ti-ban me-1"></i>Blacklist
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Timeline Card -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="ti ti-clock me-2"></i>Timeline
                    </h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Supplier Created</h6>
                                <p class="text-muted mb-0 small">
                                    {{ $supplier->created_at->format('M d, Y at g:i A') }}
                                </p>
                            </div>
                        </div>
                        
                        @if($supplier->updated_at != $supplier->created_at)
                            <div class="timeline-item">
                                <div class="timeline-marker bg-success"></div>
                                <div class="timeline-content">
                                    <h6 class="mb-1">Last Updated</h6>
                                    <p class="text-muted mb-0 small">
                                        {{ $supplier->updated_at->format('M d, Y at g:i A') }}
                                    </p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between">
                <a href="{{ route('system.suppliers.index') }}" class="btn btn-secondary">
                    <i class="ti ti-arrow-left me-1"></i>Back to Suppliers
                </a>
                
                <div class="d-flex gap-2">
                    <a href="{{ route('system.suppliers.edit', $supplier) }}" class="btn btn-warning">
                        <i class="ti ti-pencil me-1"></i>Edit
                    </a>
                    <form action="{{ route('system.suppliers.destroy', $supplier) }}" method="POST" style="display: inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this supplier?')">
                            <i class="ti ti-trash me-1"></i>Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function updateRating() {
    const rating = prompt('Enter new rating (0-5):', '{{ $supplier->rating }}');
    
    if (rating !== null && rating >= 0 && rating <= 5) {
        fetch(`{{ route('system.suppliers.update-rating', $supplier) }}`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ rating: parseFloat(rating) })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error updating rating');
            }
        });
    }
}

function blacklistSupplier() {
    if (confirm('Are you sure you want to blacklist this supplier?')) {
        // Implementation for blacklisting supplier
        // This would be a patch request to update status
        alert('Blacklist functionality would be implemented here');
    }
}
</script>
@endpush

@section('style')
<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 10px;
    top: 0;
    height: 100%;
    width: 2px;
    background: #e9ecef;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -25px;
    top: 2px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 2px solid #fff;
}

.rating-display {
    font-size: 1.2rem;
}
</style>
@endsection