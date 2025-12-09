@extends('layouts.vertical', ['title' => 'Add Export LC'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Import Export Statement', 'title' => 'Add Export LC - ' . $file->file_no])

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Add Export LC</h4>
                </div>
                <div class="card-body">
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    
                    <form action="{{ route('import-export.files.export-lcs.store', $file) }}" method="POST">
                        @csrf
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="export_lc_no" class="form-label">Export LC No <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('export_lc_no') is-invalid @enderror" id="export_lc_no" name="export_lc_no" value="{{ old('export_lc_no') }}" required>
                                @error('export_lc_no')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="export_lc_date" class="form-label">Export LC Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('export_lc_date') is-invalid @enderror" id="export_lc_date" name="export_lc_date" value="{{ old('export_lc_date') }}" required>
                                @error('export_lc_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="order_qty" class="form-label">Order Qty</label>
                                <input type="number" class="form-control @error('order_qty') is-invalid @enderror" id="order_qty" name="order_qty" value="{{ old('order_qty') }}" min="1">
                                @error('order_qty')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="order_value" class="form-label">Order Value</label>
                                <input type="number" step="0.01" class="form-control @error('order_value') is-invalid @enderror" id="order_value" name="order_value" value="{{ old('order_value') }}" min="0">
                                @error('order_value')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="per_pcs_yarn" class="form-label">Per Pcs Yarn (Kgs)</label>
                                <input type="number" step="0.001" class="form-control @error('per_pcs_yarn') is-invalid @enderror" id="per_pcs_yarn" name="per_pcs_yarn" value="{{ old('per_pcs_yarn') }}" min="0">
                                <small class="text-muted">Leave empty if calculating manually</small>
                                @error('per_pcs_yarn')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="yarn_required" class="form-label">Yarn Required (Kgs)</label>
                                <input type="number" step="0.001" class="form-control @error('yarn_required') is-invalid @enderror" id="yarn_required" name="yarn_required" value="{{ old('yarn_required') }}" min="0">
                                <small class="text-muted">Auto-calculated if per_pcs_yarn is provided</small>
                                @error('yarn_required')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Create Export LC</button>
                            <a href="{{ route('import-export.files.show', $file) }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

