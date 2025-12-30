@extends('layouts.vertical', ['title' => 'Rate Cards'])

@section('title', 'Rate Cards')

@section('content')
<div class="container-fluid px-3">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('vehicle.dashboard') }}">Vehicle Management</a></li>
                        <li class="breadcrumb-item active">Rate Cards</li>
                    </ol>
                </div>
                <h4 class="page-title">Rate Cards</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Rate Card List</h5>
                    <div>
                        <a href="{{ route('vehicle.rate-cards.create') }}" class="btn btn-primary btn-sm">
                            <i class="ti ti-plus"></i> Add Rate Card
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table id="rateCardsTable" class="table table-striped table-hover nowrap w-100">
                            <thead>
                                <tr>
                                    <th>Rate Card Name</th>
                                    <th>Customer</th>
                                    <th>Vehicle Type</th>
                                    <th>KM Rate</th>
                                    <th>OT Rate</th>
                                    <th>Weekend Rate</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rateCards ?? [] as $rateCard)
                                <tr>
                                    <td><strong>{{ $rateCard->name }}</strong></td>
                                    <td>{{ $rateCard->customer->name ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge bg-primary">{{ ucfirst($rateCard->vehicle_type) }}</span>
                                    </td>
                                    <td>৳{{ number_format($rateCard->km_rate, 2) }}/km</td>
                                    <td>৳{{ number_format($rateCard->ot_rate, 2) }}/hr</td>
                                    <td>
                                        @if($rateCard->weekend_rate > 0)
                                            ৳{{ number_format($rateCard->weekend_rate, 2) }}/hr
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($rateCard->status === 'active')
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('vehicle.rate-cards.show', $rateCard->id) }}" 
                                               class="btn btn-outline-info btn-sm" title="View">
                                                <i class="ti ti-eye"></i>
                                            </a>
                                            <a href="{{ route('vehicle.rate-cards.edit', $rateCard->id) }}" 
                                               class="btn btn-outline-primary btn-sm" title="Edit">
                                                <i class="ti ti-edit"></i>
                                            </a>
                                            <a href="{{ route('vehicle.rate-cards.duplicate', $rateCard->id) }}" 
                                               class="btn btn-outline-secondary btn-sm" title="Duplicate">
                                                <i class="ti ti-copy"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-warning btn-sm" 
                                                    onclick="toggleStatus({{ $rateCard->id }})" 
                                                    title="{{ $rateCard->status === 'active' ? 'Deactivate' : 'Activate' }}">
                                                <i class="ti ti-{{ $rateCard->status === 'active' ? 'pause' : 'play' }}"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-danger btn-sm" 
                                                    onclick="deleteRateCard({{ $rateCard->id }})" title="Delete">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        <i class="ti ti-credit-card" style="font-size: 48px; opacity: 0.5;"></i>
                                        <div class="mt-2">No rate cards found. <a href="{{ route('vehicle.rate-cards.create') }}">Create your first rate card</a></div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Stats Cards -->
<div class="row mt-3">
    <div class="col-lg-4 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title mb-0">{{ $stats['total'] ?? 0 }}</h5>
                        <small class="text-muted">Total Rate Cards</small>
                    </div>
                    <div class="text-primary">
                        <i class="ti ti-credit-card fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title mb-0">{{ $stats['active'] ?? 0 }}</h5>
                        <small class="text-muted">Active Cards</small>
                    </div>
                    <div class="text-success">
                        <i class="ti ti-check fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title mb-0">৳{{ number_format($stats['avg_km_rate'] ?? 0, 2) }}</h5>
                        <small class="text-muted">Average KM Rate</small>
                    </div>
                    <div class="text-info">
                        <i class="ti ti-speedometer fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteRateCardModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this rate card? This action cannot be undone.</p>
                <p class="text-warning"><small><i class="ti ti-alert-triangle"></i> This will affect any existing trips using this rate card.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" onclick="confirmDelete()">Delete</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
let rateCardToDelete = null;

$(document).ready(function() {
    $('#rateCardsTable').DataTable({
        responsive: true,
        order: [[0, 'asc']],
        pageLength: 25
    });
});

function deleteRateCard(rateCardId) {
    rateCardToDelete = rateCardId;
    const modal = new bootstrap.Modal(document.getElementById('deleteRateCardModal'));
    modal.show();
}

function confirmDelete() {
    if (rateCardToDelete) {
        // Create and submit delete form
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/vehicle/rate-cards/${rateCardToDelete}`;
        form.style.display = 'none';
        
        // CSRF token
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '{{ csrf_token() }}';
        
        // Method spoofing for DELETE
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        
        form.appendChild(csrfInput);
        form.appendChild(methodInput);
        document.body.appendChild(form);
        form.submit();
    }
}

function toggleStatus(rateCardId) {
    // Create and submit status toggle form
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = `/vehicle/rate-cards/${rateCardId}/toggle-status`;
    form.style.display = 'none';
    
    // CSRF token
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_token';
    csrfInput.value = '{{ csrf_token() }}';
    
    // Method spoofing for PATCH
    const methodInput = document.createElement('input');
    methodInput.type = 'hidden';
    methodInput.name = '_method';
    methodInput.value = 'PATCH';
    
    form.appendChild(csrfInput);
    form.appendChild(methodInput);
    document.body.appendChild(form);
    form.submit();
}
</script>
@endsection