@extends('layouts.vertical', ['title' => 'Edit Supplier'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'System Management', 'title' => 'Edit Supplier'])

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="ti ti-pencil me-2"></i>Edit Supplier: {{ $supplier->name }}
                    </h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('system.suppliers.update', $supplier) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <!-- Basic Information -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-uppercase text-muted mb-3">
                                    <i class="ti ti-info-circle me-1"></i>Basic Information
                                </h5>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="name" class="form-label">Supplier Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $supplier->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="supplier_type" class="form-label">Supplier Type <span class="text-danger">*</span></label>
                                <select class="form-select @error('supplier_type') is-invalid @enderror" id="supplier_type" name="supplier_type" required>
                                    <option value="">Select Type</option>
                                    <option value="Knit" {{ old('supplier_type', $supplier->supplier_type) == 'Knit' ? 'selected' : '' }}>Knit</option>
                                    <option value="Woven" {{ old('supplier_type', $supplier->supplier_type) == 'Woven' ? 'selected' : '' }}>Woven</option>
                                    <option value="Accessories" {{ old('supplier_type', $supplier->supplier_type) == 'Accessories' ? 'selected' : '' }}>Accessories</option>
                                </select>
                                @error('supplier_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                    <option value="active" {{ old('status', $supplier->status) == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status', $supplier->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    <option value="pending" {{ old('status', $supplier->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="blacklisted" {{ old('status', $supplier->status) == 'blacklisted' ? 'selected' : '' }}>Blacklisted</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="category" class="form-label">Category</label>
                                <input type="text" class="form-control @error('category') is-invalid @enderror" id="category" name="category" value="{{ old('category', $supplier->category) }}" placeholder="e.g., Yarn Supplier, Fabric Mill">
                                @error('category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="supplier_code" class="form-label">Supplier Code</label>
                                <input type="text" class="form-control @error('supplier_code') is-invalid @enderror" id="supplier_code" name="supplier_code" value="{{ old('supplier_code', $supplier->supplier_code) }}" readonly>
                                <div class="form-text">Supplier code cannot be changed after creation.</div>
                                @error('supplier_code')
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
                                <input type="text" class="form-control @error('contact_person') is-invalid @enderror" id="contact_person" name="contact_person" value="{{ old('contact_person', $supplier->contact_person) }}">
                                @error('contact_person')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="phone" class="form-label">Phone</label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $supplier->phone) }}">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="mobile" class="form-label">Mobile</label>
                                <input type="text" class="form-control @error('mobile') is-invalid @enderror" id="mobile" name="mobile" value="{{ old('mobile', $supplier->mobile) }}">
                                @error('mobile')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $supplier->email) }}">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="website" class="form-label">Website</label>
                                <input type="url" class="form-control @error('website') is-invalid @enderror" id="website" name="website" value="{{ old('website', $supplier->website) }}" placeholder="https://example.com">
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
                                <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="2">{{ old('address', $supplier->address) }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="city" class="form-label">City</label>
                                <input type="text" class="form-control @error('city') is-invalid @enderror" id="city" name="city" value="{{ old('city', $supplier->city) }}">
                                @error('city')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="state" class="form-label">State/Division</label>
                                <input type="text" class="form-control @error('state') is-invalid @enderror" id="state" name="state" value="{{ old('state', $supplier->state) }}">
                                @error('state')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="country" class="form-label">Country</label>
                                <input type="text" class="form-control @error('country') is-invalid @enderror" id="country" name="country" value="{{ old('country', $supplier->country) }}">
                                @error('country')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="postal_code" class="form-label">Postal Code</label>
                                <input type="text" class="form-control @error('postal_code') is-invalid @enderror" id="postal_code" name="postal_code" value="{{ old('postal_code', $supplier->postal_code) }}">
                                @error('postal_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Business Information -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-uppercase text-muted mb-3">
                                    <i class="ti ti-building me-1"></i>Business Information
                                </h5>
                            </div>

                            <div class="col-md-4">
                                <label for="tax_number" class="form-label">Tax Number</label>
                                <input type="text" class="form-control @error('tax_number') is-invalid @enderror" id="tax_number" name="tax_number" value="{{ old('tax_number', $supplier->tax_number) }}">
                                @error('tax_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="vat_number" class="form-label">VAT Number</label>
                                <input type="text" class="form-control @error('vat_number') is-invalid @enderror" id="vat_number" name="vat_number" value="{{ old('vat_number', $supplier->vat_number) }}">
                                @error('vat_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="trade_license" class="form-label">Trade License</label>
                                <input type="text" class="form-control @error('trade_license') is-invalid @enderror" id="trade_license" name="trade_license" value="{{ old('trade_license', $supplier->trade_license) }}">
                                @error('trade_license')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label for="bank_details" class="form-label">Bank Details</label>
                                <textarea class="form-control @error('bank_details') is-invalid @enderror" id="bank_details" name="bank_details" rows="3" placeholder="Bank name, account details, etc.">{{ old('bank_details', $supplier->bank_details) }}</textarea>
                                @error('bank_details')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Performance -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-uppercase text-muted mb-3">
                                    <i class="ti ti-chart-line me-1"></i>Performance Metrics
                                </h5>
                            </div>

                            <div class="col-md-3">
                                <label for="rating" class="form-label">Rating (0-5)</label>
                                <input type="number" class="form-control @error('rating') is-invalid @enderror" id="rating" name="rating" value="{{ old('rating', $supplier->rating) }}" min="0" max="5" step="0.1">
                                @error('rating')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="total_orders" class="form-label">Total Orders</label>
                                <input type="number" class="form-control @error('total_orders') is-invalid @enderror" id="total_orders" name="total_orders" value="{{ old('total_orders', $supplier->total_orders) }}" min="0">
                                @error('total_orders')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="total_value" class="form-label">Total Value ($)</label>
                                <input type="number" class="form-control @error('total_value') is-invalid @enderror" id="total_value" name="total_value" value="{{ old('total_value', $supplier->total_value) }}" min="0" step="0.01">
                                @error('total_value')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="average_lead_time" class="form-label">Avg Lead Time (Days)</label>
                                <input type="number" class="form-control @error('average_lead_time') is-invalid @enderror" id="average_lead_time" name="average_lead_time" value="{{ old('average_lead_time', $supplier->average_lead_time) }}" min="0" step="0.1">
                                @error('average_lead_time')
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
                                <label for="logo" class="form-label">Company Logo</label>
                                @if($supplier->logo)
                                    <div class="mb-2">
                                        <img src="{{ Storage::url($supplier->logo) }}" alt="Current Logo" class="img-thumbnail" style="max-height: 100px;">
                                        <div class="form-text">Current logo</div>
                                    </div>
                                @endif
                                <input type="file" class="form-control @error('logo') is-invalid @enderror" id="logo" name="logo" accept="image/*">
                                <div class="form-text">Leave empty to keep current logo. Accepted formats: JPG, PNG, GIF, SVG. Max size: 2MB</div>
                                @error('logo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="documents" class="form-label">Additional Documents</label>
                                @if($supplier->documents && count($supplier->documents) > 0)
                                    <div class="mb-2">
                                        <small class="text-muted">Current documents:</small>
                                        @foreach($supplier->documents as $document)
                                            <div class="small">• {{ $document['name'] ?? 'Document' }}</div>
                                        @endforeach
                                    </div>
                                @endif
                                <input type="file" class="form-control @error('documents.*') is-invalid @enderror" id="documents" name="documents[]" multiple accept=".pdf,.doc,.docx,.xls,.xlsx">
                                <div class="form-text">Upload additional documents. These will be added to existing ones. Accepted formats: PDF, DOC, DOCX, XLS, XLSX. Max size per file: 10MB</div>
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
                                <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="4" placeholder="Public notes about this supplier">{{ old('notes', $supplier->notes) }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="internal_notes" class="form-label">Internal Notes</label>
                                <textarea class="form-control @error('internal_notes') is-invalid @enderror" id="internal_notes" name="internal_notes" rows="4" placeholder="Internal notes (not visible to supplier)">{{ old('internal_notes', $supplier->internal_notes) }}</textarea>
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
                                        <i class="ti ti-check me-1"></i>Update Supplier
                                    </button>
                                    <a href="{{ route('system.suppliers.show', $supplier) }}" class="btn btn-secondary">
                                        <i class="ti ti-x me-1"></i>Cancel
                                    </a>
                                    <a href="{{ route('system.suppliers.index') }}" class="btn btn-outline-secondary">
                                        <i class="ti ti-list me-1"></i>Back to List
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
    // File upload preview
    const logoInput = document.getElementById('logo');
    logoInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            console.log('New logo selected:', file.name);
        }
    });

    // Rating validation
    const ratingInput = document.getElementById('rating');
    ratingInput.addEventListener('input', function() {
        const value = parseFloat(this.value);
        if (value < 0 || value > 5) {
            this.setCustomValidity('Rating must be between 0 and 5');
        } else {
            this.setCustomValidity('');
        }
    });
});
</script>
@endpush