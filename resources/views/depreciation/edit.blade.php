@extends('layouts.vertical', ['title' => 'Edit Depreciation Register'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Asset Management', 'title' => 'Edit Depreciation Register'])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="card-title mb-0">
                            <i class="ti ti-edit me-2"></i>Edit Depreciation Register
                        </h4>
                        <div class="btn-group">
                            <a href="{{ route('depreciation.show', $register->id) }}" class="btn btn-info btn-sm">
                                <i class="ti ti-eye me-1"></i> View
                            </a>
                            <a href="{{ route('depreciation.index') }}" class="btn btn-secondary btn-sm">
                                <i class="ti ti-arrow-left me-1"></i> Back
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('ok'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="ti ti-check-circle me-2"></i>{{ session('ok') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('depreciation.update', $register->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="asset_id" class="form-label">Asset <span class="text-danger fw-bold">*</span></label>
                                <select class="form-select @error('asset_id') is-invalid @enderror" id="asset_id" name="asset_id" required>
                                    <option value="">Select Asset</option>
                                    @foreach($assets as $asset)
                                        <option value="{{ $asset->id }}" 
                                                {{ (old('asset_id', $register->asset_id) == $asset->id) ? 'selected' : '' }}>
                                            {{ $asset->asset_tag }} - {{ $asset->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('asset_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="method" class="form-label">Depreciation Method <span class="text-danger fw-bold">*</span></label>
                                <select class="form-select @error('method') is-invalid @enderror" id="method" name="method" required>
                                    <option value="">Select Method</option>
                                    @foreach(['straight_line','declining_balance'] as $method)
                                        <option value="{{ $method }}" 
                                                {{ old('method', $register->method) == $method ? 'selected' : '' }}>
                                            {{ $method === 'straight_line' ? 'Straight Line Method' : 'Declining Balance Method' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('method')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="cost" class="form-label">Asset Cost (৳) <span class="text-danger fw-bold">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">৳</span>
                                    <input type="number" step="0.01" min="0" 
                                           class="form-control @error('cost') is-invalid @enderror" 
                                           id="cost" name="cost" 
                                           value="{{ old('cost', $register->cost) }}" required>
                                    @error('cost')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="useful_life_months" class="form-label">Useful Life (Months) <span class="text-danger fw-bold">*</span></label>
                                <input type="number" min="1" 
                                       class="form-control @error('useful_life_months') is-invalid @enderror" 
                                       id="useful_life_months" name="useful_life_months" 
                                       value="{{ old('useful_life_months', $register->useful_life_months) }}" required>
                                @error('useful_life_months')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="residual_value" class="form-label">Residual Value (৳) <span class="text-danger fw-bold">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">৳</span>
                                    <input type="number" step="0.01" min="0" 
                                           class="form-control @error('residual_value') is-invalid @enderror" 
                                           id="residual_value" name="residual_value" 
                                           value="{{ old('residual_value', $register->residual_value) }}" required>
                                    @error('residual_value')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="start_date" class="form-label">Start Date <span class="text-danger fw-bold">*</span></label>
                                <input type="date" 
                                       class="form-control @error('start_date') is-invalid @enderror" 
                                       id="start_date" name="start_date" 
                                       value="{{ old('start_date', $register->start_date->format('Y-m-d')) }}" required>
                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Current Information Card -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="card bg-light">
                                    <div class="card-header">
                                        <h6 class="card-title mb-0">
                                            <i class="ti ti-info-circle me-2"></i>Current Register Information
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <small class="text-muted">Current Asset:</small>
                                                <div class="fw-bold">{{ $register->asset->asset_tag }} - {{ $register->asset->name }}</div>
                                            </div>
                                            <div class="col-md-3">
                                                <small class="text-muted">Current Method:</small>
                                                <div class="fw-bold">
                                                    <span class="badge bg-info">
                                                        {{ $register->method === 'straight_line' ? 'Straight Line' : 'Declining Balance' }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <small class="text-muted">Current Cost:</small>
                                                <div class="fw-bold">৳{{ number_format($register->cost, 2) }}</div>
                                            </div>
                                            <div class="col-md-3">
                                                <small class="text-muted">Current Life:</small>
                                                <div class="fw-bold">{{ $register->useful_life_months }} months</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="ti ti-device-floppy me-1"></i> Update Register
                                    </button>
                                    <a href="{{ route('depreciation.show', $register->id) }}" class="btn btn-info btn-sm">
                                        <i class="ti ti-eye me-1"></i> View
                                    </a>
                                    <a href="{{ route('depreciation.index') }}" class="btn btn-secondary btn-sm">
                                        <i class="ti ti-x me-1"></i> Cancel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                    
                    <!-- Separate Delete Form -->
                    <div class="row mt-2">
                        <div class="col-12">
                            <div class="d-flex justify-content-end">
                                <form action="{{ route('depreciation.destroy', $register->id) }}" method="POST" 
                                      onsubmit="return confirm('Are you sure you want to delete this depreciation register? This action cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="ti ti-trash me-1"></i> Delete Register
                                    </button>
                                </form>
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
document.addEventListener('DOMContentLoaded', function() {
    // Form validation and calculations
    var costInput = document.getElementById('cost');
    var residualInput = document.getElementById('residual_value');
    
    function validateResidual() {
        var cost = parseFloat(costInput.value) || 0;
        var residual = parseFloat(residualInput.value) || 0;
        
        if (residual >= cost && cost > 0) {
            residualInput.classList.add('is-invalid');
            var existingFeedback = residualInput.nextElementSibling;
            if (existingFeedback && existingFeedback.classList.contains('invalid-feedback')) {
                existingFeedback.remove();
            }
            var feedback = document.createElement('div');
            feedback.className = 'invalid-feedback';
            feedback.textContent = 'Residual value cannot be greater than or equal to cost';
            residualInput.parentNode.insertBefore(feedback, residualInput.nextSibling);
        } else {
            residualInput.classList.remove('is-invalid');
            var existingFeedback = residualInput.nextElementSibling;
            if (existingFeedback && existingFeedback.classList.contains('invalid-feedback')) {
                existingFeedback.remove();
            }
        }
    }
    
    if (costInput) costInput.addEventListener('input', validateResidual);
    if (residualInput) residualInput.addEventListener('input', validateResidual);
});
</script>
@endpush