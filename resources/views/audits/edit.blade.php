@extends('layouts.vertical', ['title' => 'Edit Audit Session'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Asset Management', 'title' => 'Edit Audit Session'])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="card-title mb-0">
                            <i class="ti ti-edit me-2"></i>Edit Audit Session
                        </h4>
                        <a href="{{ route('audits.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="ti ti-arrow-left me-1"></i> Back to Audits
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="ti ti-alert-circle me-2"></i>
                            <strong>Please correct the following errors:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('audits.update', $session) }}">
                        @csrf
                        @method('PUT')
                        
                        <!-- Basic Information Card -->
                        <div class="card border border-primary mb-4">
                            <div class="card-header bg-light-primary">
                                <h5 class="card-title mb-0">
                                    <i class="ti ti-info-circle me-2 text-primary"></i>Basic Information
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="name" class="form-label">
                                            <i class="ti ti-clipboard me-1"></i>Audit Name <span class="text-danger fw-bold">*</span>
                                        </label>
                                        <input type="text" 
                                               name="name" 
                                               id="name" 
                                               class="form-control @error('name') is-invalid @enderror" 
                                               value="{{ old('name', $session->name) }}" 
                                               required
                                               placeholder="Enter audit session name">
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="scheduled_for" class="form-label">
                                            <i class="ti ti-calendar me-1"></i>Scheduled Date
                                        </label>
                                        <input type="date" 
                                               name="scheduled_for" 
                                               id="scheduled_for" 
                                               class="form-control @error('scheduled_for') is-invalid @enderror" 
                                               value="{{ old('scheduled_for', optional($session->scheduled_for)->format('Y-m-d')) }}">
                                        @error('scheduled_for')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    </div>
                                </div>
                                
                                <!-- Status Field - Separate Row for Visibility -->
                                <div class="row g-3 mt-2">
                                    <div class="col-md-6">
                                        <div class="alert alert-info">
                                            <label for="status" class="form-label fw-bold mb-2">
                                                <i class="ti ti-flag me-1 text-primary"></i>Audit Status <span class="text-danger fw-bold">*</span>
                                            </label>
                                            <select name="status" 
                                                    id="status" 
                                                    class="form-select form-select-lg @error('status') is-invalid @enderror" 
                                                    required
                                                    style="border: 3px solid #007bff; background-color: #fff;">
                                                @foreach(['pending' => 'Pending', 'scheduled' => 'Scheduled', 'in_progress' => 'In Progress', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $value => $label)
                                                    <option value="{{ $value }}" {{ old('status', $session->status) == $value ? 'selected' : '' }}>
                                                        {{ $label }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div class="form-text mt-2">
                                                <i class="ti ti-info-circle me-1"></i>Current status: 
                                                <span class="badge bg-primary">{{ ucfirst(str_replace('_', ' ', $session->status)) }}</span>
                                            </div>
                                            @error('status')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="scope_type" class="form-label">
                                            <i class="ti ti-target me-1"></i>Audit Scope
                                        </label>
                                        <select name="scope_type" id="scope_type" class="form-select">
                                            <option value="">All Assets</option>
                                            <option value="department" {{ (old('scope_type') == 'department' || (is_array($session->scope) && isset($session->scope['type']) && $session->scope['type'] == 'department')) ? 'selected' : '' }}>By Department</option>
                                            <option value="asset_type" {{ (old('scope_type') == 'asset_type' || (is_array($session->scope) && isset($session->scope['type']) && $session->scope['type'] == 'asset_type')) ? 'selected' : '' }}>By Asset Type</option>
                                            <option value="location" {{ (old('scope_type') == 'location' || (is_array($session->scope) && isset($session->scope['type']) && $session->scope['type'] == 'location')) ? 'selected' : '' }}>By Location</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Details Card -->
                        <div class="card border border-info mb-4">
                            <div class="card-header bg-light-info">
                                <h5 class="card-title mb-0">
                                    <i class="ti ti-file-text me-2 text-info"></i>Additional Details
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label for="description" class="form-label">
                                            <i class="ti ti-file-description me-1"></i>Description
                                        </label>
                                        <textarea name="description" 
                                                  id="description" 
                                                  class="form-control @error('description') is-invalid @enderror" 
                                                  rows="3"
                                                  placeholder="Enter audit description and objectives">{{ old('description', $session->description) }}</textarea>
                                        @error('description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-12">
                                        <label for="notes" class="form-label">
                                            <i class="ti ti-notes me-1"></i>Internal Notes
                                        </label>
                                        <textarea name="notes" 
                                                  id="notes" 
                                                  class="form-control @error('notes') is-invalid @enderror" 
                                                  rows="3"
                                                  placeholder="Enter any internal notes or special instructions">{{ old('notes', $session->notes) }}</textarea>
                                        @error('notes')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="card border border-light">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <button type="submit" class="btn btn-primary btn-sm me-2">
                                            <i class="ti ti-device-floppy me-1"></i> Update Audit Session
                                        </button>
                                        <a href="{{ route('audits.index') }}" class="btn btn-outline-secondary btn-sm">
                                            <i class="ti ti-x me-1"></i> Cancel
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                    
                    <!-- Separate Delete Form -->
                    @if($session->status !== 'completed')
                        <div class="d-flex justify-content-end mt-2">
                            <form action="{{ route('audits.destroy', $session) }}" method="POST" 
                                  onsubmit="return confirm('Are you sure you want to delete this audit session? This action cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    <i class="ti ti-trash me-1"></i> Delete Audit
                                </button>
                            </form>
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
    // Ensure status field is always visible
    const statusField = document.getElementById('status');
    const statusContainer = statusField.closest('.col-md-6');
    
    // Force visibility
    statusField.style.display = 'block';
    statusField.style.visibility = 'visible';
    statusContainer.style.display = 'block';
    statusContainer.style.visibility = 'visible';
    
    // Add focus highlight
    statusField.addEventListener('focus', function() {
        this.style.borderColor = '#007bff';
        this.style.boxShadow = '0 0 0 0.2rem rgba(0, 123, 255, 0.25)';
    });
    
    // Status change handler
    statusField.addEventListener('change', function() {
        const status = this.value;
        const colors = {
            'pending': 'warning',
            'scheduled': 'info',
            'in_progress': 'primary', 
            'completed': 'success',
            'cancelled': 'danger'
        };
        
        // Update current status badge
        const badge = document.querySelector('.badge.bg-primary');
        if (badge) {
            badge.className = `badge bg-${colors[status] || 'secondary'}`;
            badge.textContent = this.options[this.selectedIndex].text;
        }
        
        console.log('Status changed to:', status);
    });
    
    // Debug: Check if status field is hidden by any CSS
    console.log('Status field computed style:', window.getComputedStyle(statusField));
    console.log('Status field visibility:', statusField.offsetWidth > 0 && statusField.offsetHeight > 0);
});
</script>

<style>
/* Force status field visibility - Override any conflicting styles */
#status, 
#status option,
.col-md-6:has(#status),
.alert:has(#status) {
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
    position: static !important;
    height: auto !important;
    width: 100% !important;
    z-index: 999 !important;
}

/* Status field specific styling */
#status {
    border: 3px solid #007bff !important;
    background-color: #ffffff !important;
    color: #000000 !important;
    font-size: 16px !important;
    padding: 10px !important;
    min-height: 50px !important;
}

/* Status label styling */
label[for="status"] {
    color: #007bff !important;
    font-weight: bold !important;
    font-size: 18px !important;
    display: block !important;
}

/* Alert box for status */
.alert:has(#status) {
    background-color: #e3f2fd !important;
    border: 2px solid #2196f3 !important;
    display: block !important;
    visibility: visible !important;
}

/* Override any Bootstrap conflicts */
.form-select {
    display: block !important;
    width: 100% !important;
}

/* Debug border for status container */
.col-md-6:has(#status) {
    border: 2px dashed #ff0000 !important;
    background-color: #fffacd !important;
}
</style>
@endpush