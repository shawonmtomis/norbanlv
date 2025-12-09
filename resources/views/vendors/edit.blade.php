@extends('layouts.vertical', ['title' => 'Edit Vendor'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Asset Management', 'title' => 'Edit Vendor'])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="card-title">Edit Vendor Details</h4>
                        <a href="{{ route('vendors.index') }}" class="btn btn-secondary btn-sm">
                            <i class="ti ti-arrow-left me-1"></i> Back to Vendors
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('vendors.update', $vendor) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Vendor Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $vendor->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="contact" class="form-label">Contact Person</label>
                                <input type="text" class="form-control @error('contact') is-invalid @enderror" id="contact" name="contact" value="{{ old('contact', $vendor->contact) }}">
                                @error('contact')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $vendor->phone) }}" placeholder="+880 1XXX-XXXXXX">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $vendor->email) }}" placeholder="vendor@example.com">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-12">
                                <label for="address" class="form-label">Business Address</label>
                                <input type="text" class="form-control @error('address') is-invalid @enderror" id="address" name="address" value="{{ old('address', $vendor->address) }}" placeholder="Enter complete address">
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-12">
                                <label for="notes" class="form-label">Additional Notes</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="4" placeholder="Any additional information about the vendor...">{{ old('notes', $vendor->notes) }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-12">
                                <label for="status" class="form-label">Status *</label>
                                
                                <!-- Use Radio buttons instead of select dropdown -->
                                <div class="mt-2">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input @error('status') is-invalid @enderror" 
                                               type="radio" 
                                               name="status" 
                                               id="status_active" 
                                               value="active" 
                                               {{ old('status', $vendor->status ?? 'active') == 'active' ? 'checked' : '' }}
                                               required>
                                        <label class="form-check-label" for="status_active">
                                            <span class="badge bg-success">Active</span>
                                        </label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input @error('status') is-invalid @enderror" 
                                               type="radio" 
                                               name="status" 
                                               id="status_inactive" 
                                               value="inactive" 
                                               {{ old('status', $vendor->status ?? 'active') == 'inactive' ? 'checked' : '' }}
                                               required>
                                        <label class="form-check-label" for="status_inactive">
                                            <span class="badge bg-secondary">Inactive</span>
                                        </label>
                                    </div>
                                </div>
                                
                                @error('status')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('vendors.index') }}" class="btn btn-secondary btn-sm">Cancel</a>
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="ti ti-device-floppy me-1"></i> Update Vendor
                            </button>
                        </div>
                    </form>
                    
                    <!-- Separate Delete Form -->
                    <div class="d-flex justify-content-end mt-2">
                        <form action="{{ route('vendors.destroy', $vendor) }}" method="POST" 
                              onsubmit="return confirm('Are you sure you want to delete this vendor? This action cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="ti ti-trash me-1"></i> Delete Vendor
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusField = document.getElementById('status');
    console.log('Vendor status field loaded:', statusField);
    
    if (statusField) {
        // Force visibility
        statusField.style.display = 'block';
        statusField.style.visibility = 'visible';
        statusField.style.opacity = '1';
        
        statusField.addEventListener('change', function() {
            console.log('Status changed to:', this.value);
        });
    }
});
</script>
@endpush

@push('styles')
<style>
/* Force status field visibility - Override any conflicting styles */
#status, 
#status option,
.col-md-12:has(#status),
select[name="status"] {
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
    position: static !important;
    height: auto !important;
    max-height: none !important;
    overflow: visible !important;
}

/* Ensure parent containers are visible */
.col-md-12:has(select[name="status"]) {
    display: block !important;
    visibility: visible !important;
}
</style>
@endpush