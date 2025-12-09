@extends('layouts.vertical', ['title' => 'Create Depreciation Register'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Asset Management', 'title' => 'Create Depreciation Register'])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="card-title">Add New Depreciation Register</h4>
                        <a href="{{ route('depreciation.index') }}" class="btn btn-secondary btn-sm">
                            <i class="ti ti-arrow-left me-1"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('depreciation.store') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="asset_id" class="form-label">Asset <span class="text-danger">*</span></label>
                                <select class="form-select @error('asset_id') is-invalid @enderror" id="asset_id" name="asset_id" required>
                                    <option value="">Select Asset</option>
                                    @foreach($assets as $asset)
                                        <option value="{{ $asset->id }}" {{ old('asset_id') == $asset->id ? 'selected' : '' }}>
                                            {{ $asset->asset_tag }} - {{ $asset->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('asset_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="method" class="form-label">Depreciation Method <span class="text-danger">*</span></label>
                                <select class="form-select @error('method') is-invalid @enderror" id="method" name="method" required>
                                    <option value="">Select Method</option>
                                    @foreach(['straight_line','declining_balance'] as $method)
                                        <option value="{{ $method }}" {{ old('method') == $method ? 'selected' : '' }}>
                                            {{ $method === 'straight_line' ? 'Straight Line Method' : 'Declining Balance Method' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('method')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="cost" class="form-label">Asset Cost <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">৳</span>
                                    <input type="number" step="0.01" class="form-control @error('cost') is-invalid @enderror" id="cost" name="cost" value="{{ old('cost') }}" required placeholder="0.00">
                                </div>
                                @error('cost')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="useful_life_months" class="form-label">Useful Life <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" class="form-control @error('useful_life_months') is-invalid @enderror" id="useful_life_months" name="useful_life_months" value="{{ old('useful_life_months') }}" required min="1">
                                    <span class="input-group-text">months</span>
                                </div>
                                @error('useful_life_months')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="residual_value" class="form-label">Residual Value <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">৳</span>
                                    <input type="number" step="0.01" class="form-control @error('residual_value') is-invalid @enderror" id="residual_value" name="residual_value" value="{{ old('residual_value', '0') }}" required placeholder="0.00">
                                </div>
                                @error('residual_value')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Value expected to be recovered at the end of useful life.</div>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="start_date" class="form-label">Depreciation Start Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('start_date') is-invalid @enderror" id="start_date" name="start_date" value="{{ old('start_date', now()->format('Y-m-d')) }}" required>
                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('depreciation.index') }}" class="btn btn-secondary btn-sm">Cancel</a>
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="ti ti-device-floppy me-1"></i> Create Register
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection