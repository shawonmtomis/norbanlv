@extends('layouts.vertical', ['title' => 'Add New Bank'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'System Management', 'title' => 'Add New Bank'])

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="ti ti-building-bank me-2"></i>Create New Bank
                    </h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('system.banks.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <!-- Basic Information -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-uppercase text-muted mb-3">
                                    <i class="ti ti-info-circle me-1"></i>Basic Information
                                </h5>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="name" class="form-label">Bank Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="bank_type" class="form-label">Bank Type <span class="text-danger">*</span></label>
                                <select class="form-select @error('bank_type') is-invalid @enderror" id="bank_type" name="bank_type" required>
                                    <option value="">Select Type</option>
                                    <option value="Commercial" {{ old('bank_type') == 'Commercial' ? 'selected' : '' }}>Commercial</option>
                                    <option value="Islamic" {{ old('bank_type') == 'Islamic' ? 'selected' : '' }}>Islamic</option>
                                    <option value="Government" {{ old('bank_type') == 'Government' ? 'selected' : '' }}>Government</option>
                                    <option value="Private" {{ old('bank_type') == 'Private' ? 'selected' : '' }}>Private</option>
                                    <option value="Foreign" {{ old('bank_type') == 'Foreign' ? 'selected' : '' }}>Foreign</option>
                                    <option value="Development" {{ old('bank_type') == 'Development' ? 'selected' : '' }}>Development</option>
                                </select>
                                @error('bank_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                    <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    <option value="suspended" {{ old('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                                    <option value="closed" {{ old('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="bank_code" class="form-label">Bank Code <small class="text-muted">(Auto-generated if empty)</small></label>
                                <input type="text" class="form-control @error('bank_code') is-invalid @enderror" id="bank_code" name="bank_code" value="{{ old('bank_code') }}" placeholder="Leave empty for auto-generation">
                                @error('bank_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="swift_code" class="form-label">SWIFT Code</label>
                                <input type="text" class="form-control @error('swift_code') is-invalid @enderror" id="swift_code" name="swift_code" value="{{ old('swift_code') }}" placeholder="e.g., ABCDUS33" maxlength="11">
                                @error('swift_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="branch_name" class="form-label">Branch Name</label>
                                <input type="text" class="form-control @error('branch_name') is-invalid @enderror" id="branch_name" name="branch_name" value="{{ old('branch_name') }}">
                                @error('branch_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="branch_code" class="form-label">Branch Code</label>
                                <input type="text" class="form-control @error('branch_code') is-invalid @enderror" id="branch_code" name="branch_code" value="{{ old('branch_code') }}">
                                @error('branch_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Contact Information -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-uppercase text-muted mb-3">
                                    <i class="ti ti-phone me-1"></i>Contact Information
                                </h5>
                            </div>

                            <div class="col-md-4">
                                <label for="contact_person" class="form-label">Contact Person</label>
                                <input type="text" class="form-control @error('contact_person') is-invalid @enderror" id="contact_person" name="contact_person" value="{{ old('contact_person') }}">
                                @error('contact_person')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="phone" class="form-label">Phone</label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="mobile" class="form-label">Mobile</label>
                                <input type="text" class="form-control @error('mobile') is-invalid @enderror" id="mobile" name="mobile" value="{{ old('mobile') }}">
                                @error('mobile')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="website" class="form-label">Website</label>
                                <input type="url" class="form-control @error('website') is-invalid @enderror" id="website" name="website" value="{{ old('website') }}" placeholder="https://example.com">
                                @error('website')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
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
                                <label for="address" class="form-label">Address</label>
                                <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="2">{{ old('address') }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="city" class="form-label">City</label>
                                <input type="text" class="form-control @error('city') is-invalid @enderror" id="city" name="city" value="{{ old('city') }}">
                                @error('city')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="state" class="form-label">State/Division</label>
                                <input type="text" class="form-control @error('state') is-invalid @enderror" id="state" name="state" value="{{ old('state') }}">
                                @error('state')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="country" class="form-label">Country</label>
                                <input type="text" class="form-control @error('country') is-invalid @enderror" id="country" name="country" value="{{ old('country', 'Bangladesh') }}">
                                @error('country')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="postal_code" class="form-label">Postal Code</label>
                                <input type="text" class="form-control @error('postal_code') is-invalid @enderror" id="postal_code" name="postal_code" value="{{ old('postal_code') }}">
                                @error('postal_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Banking Information -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-uppercase text-muted mb-3">
                                    <i class="ti ti-credit-card me-1"></i>Banking Information
                                </h5>
                            </div>

                            <div class="col-md-6">
                                <label for="routing_number" class="form-label">Routing Number</label>
                                <input type="text" class="form-control @error('routing_number') is-invalid @enderror" id="routing_number" name="routing_number" value="{{ old('routing_number') }}">
                                @error('routing_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="account_types" class="form-label">Account Types</label>
                                <div class="form-control @error('account_types') is-invalid @enderror" style="min-height: 100px;">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="account_types[]" value="savings" id="acc_savings" {{ in_array('savings', old('account_types', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="acc_savings">Savings</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="account_types[]" value="current" id="acc_current" {{ in_array('current', old('account_types', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="acc_current">Current</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="account_types[]" value="fixed_deposit" id="acc_fixed" {{ in_array('fixed_deposit', old('account_types', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="acc_fixed">Fixed Deposit</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="account_types[]" value="recurring_deposit" id="acc_recurring" {{ in_array('recurring_deposit', old('account_types', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="acc_recurring">Recurring Deposit</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="account_types[]" value="foreign_currency" id="acc_foreign" {{ in_array('foreign_currency', old('account_types', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="acc_foreign">Foreign Currency</label>
                                    </div>
                                </div>
                                @error('account_types')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label for="bank_details" class="form-label">Additional Bank Details</label>
                                <textarea class="form-control @error('bank_details') is-invalid @enderror" id="bank_details" name="bank_details" rows="3" placeholder="Additional banking information, services offered, etc.">{{ old('bank_details') }}</textarea>
                                @error('bank_details')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Files -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-uppercase text-muted mb-3">
                                    <i class="ti ti-file me-1"></i>Files & Documents
                                </h5>
                            </div>

                            <div class="col-md-6">
                                <label for="logo" class="form-label">Bank Logo</label>
                                <input type="file" class="form-control @error('logo') is-invalid @enderror" id="logo" name="logo" accept="image/*">
                                <div class="form-text">Accepted formats: JPG, PNG, GIF, SVG. Max size: 2MB</div>
                                @error('logo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="documents" class="form-label">Documents</label>
                                <input type="file" class="form-control @error('documents.*') is-invalid @enderror" id="documents" name="documents[]" multiple accept=".pdf,.doc,.docx,.xls,.xlsx">
                                <div class="form-text">Accepted formats: PDF, DOC, DOCX, XLS, XLSX. Max size per file: 10MB</div>
                                @error('documents.*')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-uppercase text-muted mb-3">
                                    <i class="ti ti-notes me-1"></i>Additional Information
                                </h5>
                            </div>

                            <div class="col-md-6">
                                <label for="notes" class="form-label">Public Notes</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="4" placeholder="Public notes about this bank">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="internal_notes" class="form-label">Internal Notes</label>
                                <textarea class="form-control @error('internal_notes') is-invalid @enderror" id="internal_notes" name="internal_notes" rows="4" placeholder="Internal notes (not visible publicly)">{{ old('internal_notes') }}</textarea>
                                @error('internal_notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="ti ti-check me-1"></i>Create Bank
                                    </button>
                                    <a href="{{ route('system.banks.index') }}" class="btn btn-secondary">
                                        <i class="ti ti-x me-1"></i>Cancel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-generate bank code based on type
    const typeSelect = document.getElementById('bank_type');
    const codeInput = document.getElementById('bank_code');
    
    typeSelect.addEventListener('change', function() {
        if (this.value && !codeInput.value) {
            const year = new Date().getFullYear();
            let prefix = '';
            
            switch(this.value) {
                case 'Commercial': prefix = 'COM'; break;
                case 'Islamic': prefix = 'ISL'; break;
                case 'Government': prefix = 'GOV'; break;
                case 'Private': prefix = 'PRV'; break;
                case 'Foreign': prefix = 'FRN'; break;
                case 'Development': prefix = 'DEV'; break;
            }
            
            codeInput.placeholder = `e.g., ${prefix}${year}0001`;
        }
    });

    // File upload preview
    const logoInput = document.getElementById('logo');
    logoInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            console.log('Logo selected:', file.name);
        }
    });
});
</script>
@endpush

