@extends('layouts.vertical', ['title' => 'Edit Driver'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Vehicle Management', 'title' => 'Edit Driver'])

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Update Driver Information</h5>
                </div>
                <form action="{{ route('vehicle.drivers.update', $driver) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="card-body">
                        <!-- Current Photo Display -->
                        <div class="row mb-3">
                            <div class="col-12">
                                <label class="form-label">Driver Photo</label>
                                <div class="d-flex align-items-center gap-3">
                                    <div id="photoPreview" class="{{ $driver->photo ? '' : 'bg-secondary' }} rounded-circle d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                        @if($driver->photo)
                                            <img src="{{ asset('storage/' . $driver->photo) }}" 
                                                 class="rounded-circle" width="80" height="80" style="object-fit: cover;">
                                        @else
                                            <i class="ti ti-user text-white fs-2"></i>
                                        @endif
                                    </div>
                                    <div class="flex-grow-1">
                                        <input type="file" 
                                               class="form-control @error('photo') is-invalid @enderror" 
                                               id="photo" name="photo" accept="image/*" onchange="previewPhoto(this)">
                                        <div class="form-text">Upload a new photo to replace current one. Max size: 2MB</div>
                                        @error('photo')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        @if($driver->photo)
                                            <div class="form-check mt-2">
                                                <input class="form-check-input" type="checkbox" id="remove_photo" name="remove_photo" value="1">
                                                <label class="form-check-label" for="remove_photo">
                                                    Remove current photo
                                                </label>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Personal Information -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name', $driver->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="driver_id" class="form-label">Driver ID</label>
                                <input type="text" 
                                       class="form-control @error('driver_id') is-invalid @enderror" 
                                       id="driver_id" name="driver_id" value="{{ old('driver_id', $driver->driver_id) }}">
                                @error('driver_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                                <input type="tel" 
                                       class="form-control @error('phone') is-invalid @enderror" 
                                       id="phone" name="phone" value="{{ old('phone', $driver->phone) }}" required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email', $driver->email) }}">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-12">
                                <label for="address" class="form-label">Address</label>
                                <textarea class="form-control @error('address') is-invalid @enderror" 
                                          id="address" name="address" rows="3">{{ old('address', $driver->address) }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- License Information -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="license_number" class="form-label">License Number <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('license_number') is-invalid @enderror" 
                                       id="license_number" name="license_number" value="{{ old('license_number', $driver->license_no) }}" required>
                                @error('license_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="license_type" class="form-label">License Type</label>
                                <select class="form-control @error('license_type') is-invalid @enderror" 
                                        id="license_type" name="license_type">
                                    <option value="">Select License Type</option>
                                    <option value="LMV" {{ old('license_type', $driver->license_type) == 'LMV' ? 'selected' : '' }}>LMV (Light Motor Vehicle)</option>
                                    <option value="HMV" {{ old('license_type', $driver->license_type) == 'HMV' ? 'selected' : '' }}>HMV (Heavy Motor Vehicle)</option>
                                    <option value="PSV" {{ old('license_type', $driver->license_type) == 'PSV' ? 'selected' : '' }}>PSV (Public Service Vehicle)</option>
                                    <option value="MCWOG" {{ old('license_type', $driver->license_type) == 'MCWOG' ? 'selected' : '' }}>MCWOG (Motorcycle Without Gear)</option>
                                    <option value="MCWG" {{ old('license_type', $driver->license_type) == 'MCWG' ? 'selected' : '' }}>MCWG (Motorcycle With Gear)</option>
                                </select>
                                @error('license_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="license_expiry" class="form-label">License Expiry Date</label>
                                <input type="date" 
                                       class="form-control @error('license_expiry') is-invalid @enderror" 
                                       id="license_expiry" name="license_expiry" 
                                       value="{{ old('license_expiry', $driver->license_expiry ? $driver->license_expiry->format('Y-m-d') : '') }}">
                                @error('license_expiry')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="years_of_experience" class="form-label">Years of Experience</label>
                                <input type="number" 
                                       class="form-control @error('years_of_experience') is-invalid @enderror" 
                                       id="years_of_experience" name="years_of_experience" 
                                       value="{{ old('years_of_experience', $driver->years_of_experience) }}" 
                                       min="0" max="50">
                                @error('years_of_experience')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Employment Information -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="date_hired" class="form-label">Date Hired</label>
                                <input type="date" 
                                       class="form-control @error('date_hired') is-invalid @enderror" 
                                       id="date_hired" name="date_hired" 
                                       value="{{ old('date_hired', $driver->joining_date ? $driver->joining_date->format('Y-m-d') : '') }}">
                                @error('date_hired')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-control @error('status') is-invalid @enderror" 
                                        id="status" name="status">
                                    <option value="active" {{ old('status', $driver->status) == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status', $driver->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    <option value="suspended" {{ old('status', $driver->status) == 'suspended' ? 'selected' : '' }}>Suspended</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="row mb-3">
                            <div class="col-12">
                                <label for="notes" class="form-label">Notes</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" 
                                          id="notes" name="notes" rows="4" 
                                          placeholder="Any additional notes about the driver...">{{ old('notes', $driver->notes) }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Change History -->
                        @if($driver->updated_at)
                            <div class="bg-light p-3 rounded">
                                <small class="text-muted">
                                    <i class="ti ti-clock"></i> 
                                    Last updated: {{ $driver->updated_at->format('M d, Y \a\t g:i A') }}
                                </small>
                            </div>
                        @endif
                    </div>

                    <div class="card-footer">
                        <div class="d-flex justify-content-between">
                            <div>
                                <a href="{{ route('vehicle.drivers.show', $driver) }}" class="btn btn-outline-secondary">
                                    <i class="ti ti-eye"></i> View Driver
                                </a>
                                <a href="{{ route('vehicle.drivers.index') }}" class="btn btn-secondary ms-2">
                                    <i class="ti ti-arrow-left"></i> Back to List
                                </a>
                            </div>
                            <div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="ti ti-device-floppy"></i> Update Driver
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function previewPhoto(input) {
    const preview = document.getElementById('photoPreview');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" class="rounded-circle" width="80" height="80" style="object-fit: cover;">`;
            preview.classList.remove('bg-secondary');
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}

// Form validation and interactions
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const removePhotoCheckbox = document.getElementById('remove_photo');
    const photoInput = document.getElementById('photo');
    const preview = document.getElementById('photoPreview');
    
    // Handle remove photo checkbox
    if (removePhotoCheckbox) {
        removePhotoCheckbox.addEventListener('change', function() {
            if (this.checked) {
                preview.innerHTML = `<i class="ti ti-user text-white fs-2"></i>`;
                preview.classList.add('bg-secondary');
                photoInput.value = '';
            } else {
                // Restore original photo if exists
                @if($driver->photo)
                    preview.innerHTML = `<img src="{{ asset('storage/' . $driver->photo) }}" class="rounded-circle" width="80" height="80" style="object-fit: cover;">`;
                    preview.classList.remove('bg-secondary');
                @endif
            }
        });
    }
    
    // Photo input change handler
    photoInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            if (removePhotoCheckbox) {
                removePhotoCheckbox.checked = false;
            }
        }
    });
    
    // Form validation
    form.addEventListener('submit', function(e) {
        const name = document.getElementById('name').value.trim();
        const phone = document.getElementById('phone').value.trim();
        const licenseNumber = document.getElementById('license_number').value.trim();
        
        if (!name) {
            e.preventDefault();
            alert('Please enter the driver\'s name.');
            document.getElementById('name').focus();
            return false;
        }
        
        if (!phone) {
            e.preventDefault();
            alert('Please enter the driver\'s phone number.');
            document.getElementById('phone').focus();
            return false;
        }
        
        if (!licenseNumber) {
            e.preventDefault();
            alert('Please enter the driver\'s license number.');
            document.getElementById('license_number').focus();
            return false;
        }
    });
    
    // Auto-format phone number
    const phoneInput = document.getElementById('phone');
    phoneInput.addEventListener('input', function() {
        let value = this.value.replace(/\D/g, '');
        if (value.length > 10) {
            value = value.substring(0, 10);
        }
        this.value = value;
    });
    
    // License expiry date validation
    const licenseExpiryInput = document.getElementById('license_expiry');
    licenseExpiryInput.addEventListener('change', function() {
        const selectedDate = new Date(this.value);
        const today = new Date();
        
        if (selectedDate < today) {
            if (confirm('The selected license expiry date is in the past. Are you sure you want to continue?')) {
                // Continue with expired date
            } else {
                this.value = '';
            }
        }
    });
});
</script>
@endpush