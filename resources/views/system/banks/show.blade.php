@extends('layouts.vertical', ['title' => 'Bank Details'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'System Management', 'title' => 'Bank Details'])

    <div class="row">
        <div class="col-lg-8">
            <!-- Basic Information Card -->
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">
                            <i class="ti ti-building-bank me-2"></i>{{ $bank->name }}
                        </h4>
                        <div class="d-flex gap-2">
                            <span class="badge bg-{{ $bank->bank_type_badge }} fs-6">
                                {{ $bank->bank_type }}
                            </span>
                            <span class="badge bg-{{ $bank->status_badge }} fs-6">
                                {{ ucfirst($bank->status) }}
                            </span>
                        </div>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="row">
                        <!-- Logo and Basic Info -->
                        <div class="col-md-12 mb-4">
                            <div class="d-flex align-items-start">
                                @if($bank->logo)
                                    <div class="me-3">
                                        <img src="{{ Storage::url($bank->logo) }}" alt="Logo" class="rounded" style="width: 100px; height: 100px; object-fit: cover;">
                                    </div>
                                @endif
                                <div class="flex-grow-1">
                                    <h3 class="mb-1">{{ $bank->name }}</h3>
                                    <p class="text-muted mb-2">
                                        <strong>Code:</strong> {{ $bank->bank_code }}
                                    </p>
                                    @if($bank->swift_code)
                                        <p class="text-muted mb-2">
                                            <strong>SWIFT Code:</strong> {{ $bank->swift_code }}
                                        </p>
                                    @endif
                                    @if($bank->branch_name)
                                        <p class="text-muted mb-2">
                                            <strong>Branch:</strong> {{ $bank->branch_name }}
                                            @if($bank->branch_code)
                                                ({{ $bank->branch_code }})
                                            @endif
                                        </p>
                                    @endif
                                    @if($bank->website)
                                        <p class="mb-2">
                                            <strong>Website:</strong> 
                                            <a href="{{ $bank->website }}" target="_blank" class="text-decoration-none">
                                                {{ $bank->website }} <i class="ti ti-external-link"></i>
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
                                    @if($bank->contact_person)
                                        <tr>
                                            <td class="fw-medium" style="width: 40%;">Contact Person:</td>
                                            <td>{{ $bank->contact_person }}</td>
                                        </tr>
                                    @endif
                                    @if($bank->phone)
                                        <tr>
                                            <td class="fw-medium">Phone:</td>
                                            <td><a href="tel:{{ $bank->phone }}">{{ $bank->phone }}</a></td>
                                        </tr>
                                    @endif
                                    @if($bank->mobile)
                                        <tr>
                                            <td class="fw-medium">Mobile:</td>
                                            <td><a href="tel:{{ $bank->mobile }}">{{ $bank->mobile }}</a></td>
                                        </tr>
                                    @endif
                                </table>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="table-responsive">
                                <table class="table table-borderless table-sm">
                                    @if($bank->email)
                                        <tr>
                                            <td class="fw-medium" style="width: 30%;">Email:</td>
                                            <td><a href="mailto:{{ $bank->email }}">{{ $bank->email }}</a></td>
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
                                    @if($bank->address)
                                        <tr>
                                            <td class="fw-medium" style="width: 20%;">Address:</td>
                                            <td>{{ $bank->address }}</td>
                                        </tr>
                                    @endif
                                    @if($bank->city || $bank->state || $bank->country)
                                        <tr>
                                            <td class="fw-medium">Location:</td>
                                            <td>
                                                {{ $bank->city }}
                                                @if($bank->state && $bank->city), {{ $bank->state }}@endif
                                                @if($bank->country && ($bank->city || $bank->state)), {{ $bank->country }}@endif
                                            </td>
                                        </tr>
                                    @endif
                                    @if($bank->postal_code)
                                        <tr>
                                            <td class="fw-medium">Postal Code:</td>
                                            <td>{{ $bank->postal_code }}</td>
                                        </tr>
                                    @endif
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Banking Information -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-uppercase text-muted mb-3">
                                <i class="ti ti-credit-card me-1"></i>Banking Information
                            </h5>
                        </div>
                        
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table class="table table-borderless table-sm">
                                    @if($bank->routing_number)
                                        <tr>
                                            <td class="fw-medium" style="width: 20%;">Routing Number:</td>
                                            <td>{{ $bank->routing_number }}</td>
                                        </tr>
                                    @endif
                                    @if($bank->account_types && count($bank->account_types) > 0)
                                        <tr>
                                            <td class="fw-medium">Account Types:</td>
                                            <td>
                                                @foreach($bank->account_types as $type)
                                                    <span class="badge bg-info me-1">{{ ucfirst(str_replace('_', ' ', $type)) }}</span>
                                                @endforeach
                                            </td>
                                        </tr>
                                    @endif
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Bank Details -->
                    @if($bank->bank_details)
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-uppercase text-muted mb-3">
                                    <i class="ti ti-info-circle me-1"></i>Additional Bank Details
                                </h5>
                                <div class="bg-light p-3 rounded">
                                    <pre class="mb-0">{{ $bank->bank_details }}</pre>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Notes -->
                    @if($bank->notes)
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-uppercase text-muted mb-3">
                                    <i class="ti ti-notes me-1"></i>Notes
                                </h5>
                                <div class="bg-light p-3 rounded">
                                    {{ $bank->notes }}
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Documents -->
                    @if($bank->documents && count($bank->documents) > 0)
                        <div class="row">
                            <div class="col-12">
                                <h5 class="text-uppercase text-muted mb-3">
                                    <i class="ti ti-file me-1"></i>Documents
                                </h5>
                                <div class="row">
                                    @foreach($bank->documents as $document)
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
                        <i class="ti ti-chart-bar me-2"></i>Bank Statistics
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Performance Metrics -->
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="text-center">
                                <h4 class="text-primary mb-1">{{ $bank->total_accounts }}</h4>
                                <p class="text-muted mb-0 small">Total Accounts</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <h4 class="text-success mb-1">${{ $bank->formatted_total_balance }}</h4>
                                <p class="text-muted mb-0 small">Total Balance</p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="text-center">
                                <h4 class="text-info mb-1">${{ $bank->formatted_average_transaction }}</h4>
                                <p class="text-muted mb-0 small">Avg. Transaction Value</p>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="mt-4">
                        <div class="d-grid gap-2">
                            <a href="{{ route('system.banks.edit', $bank) }}" class="btn btn-primary">
                                <i class="ti ti-pencil me-1"></i>Edit Bank
                            </a>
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
                                <h6 class="mb-1">Bank Created</h6>
                                <p class="text-muted mb-0 small">
                                    {{ $bank->created_at->format('M d, Y at g:i A') }}
                                </p>
                            </div>
                        </div>
                        
                        @if($bank->updated_at != $bank->created_at)
                            <div class="timeline-item">
                                <div class="timeline-marker bg-success"></div>
                                <div class="timeline-content">
                                    <h6 class="mb-1">Last Updated</h6>
                                    <p class="text-muted mb-0 small">
                                        {{ $bank->updated_at->format('M d, Y at g:i A') }}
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
                <a href="{{ route('system.banks.index') }}" class="btn btn-secondary">
                    <i class="ti ti-arrow-left me-1"></i>Back to Banks
                </a>
                
                <div class="d-flex gap-2">
                    <a href="{{ route('system.banks.edit', $bank) }}" class="btn btn-warning">
                        <i class="ti ti-pencil me-1"></i>Edit
                    </a>
                    <form action="{{ route('system.banks.destroy', $bank) }}" method="POST" style="display: inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this bank?')">
                            <i class="ti ti-trash me-1"></i>Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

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
</style>
@endsection

