@extends('layouts.vertical', ['title' => 'Edit Export LC'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Import Export Statement', 'title' => 'Edit Export LC - ' . $file->file_no])

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Edit Export LC</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('import-export.files.export-lcs.update', [$file, $exportLc]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="export_lc_no" class="form-label">Export LC No <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('export_lc_no') is-invalid @enderror" id="export_lc_no" name="export_lc_no" value="{{ old('export_lc_no', $exportLc->export_lc_no) }}" required>
                                @error('export_lc_no')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="export_lc_date" class="form-label">Export LC Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('export_lc_date') is-invalid @enderror" id="export_lc_date" name="export_lc_date" value="{{ old('export_lc_date', $exportLc->export_lc_date->format('Y-m-d')) }}" required>
                                @error('export_lc_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="order_qty" class="form-label">Order Qty <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('order_qty') is-invalid @enderror" id="order_qty" name="order_qty" value="{{ old('order_qty', $exportLc->order_qty) }}" min="1" required>
                                @error('order_qty')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="order_value" class="form-label">Order Value <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control @error('order_value') is-invalid @enderror" id="order_value" name="order_value" value="{{ old('order_value', $exportLc->order_value) }}" min="0" required>
                                @error('order_value')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="per_pcs_yarn" class="form-label">Per Pcs Yarn (Kgs)</label>
                                <input type="number" step="0.001" class="form-control @error('per_pcs_yarn') is-invalid @enderror" id="per_pcs_yarn" name="per_pcs_yarn" value="{{ old('per_pcs_yarn', $exportLc->per_pcs_yarn) }}" min="0">
                                <small class="text-muted">Leave empty if calculating manually</small>
                                @error('per_pcs_yarn')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="yarn_required" class="form-label">Yarn Required (Kgs)</label>
                                <input type="number" step="0.001" class="form-control @error('yarn_required') is-invalid @enderror" id="yarn_required" name="yarn_required" value="{{ old('yarn_required', $exportLc->yarn_required) }}" min="0">
                                <small class="text-muted">Auto-calculated if per_pcs_yarn is provided</small>
                                @error('yarn_required')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Update Export LC</button>
                            <a href="{{ route('import-export.files.show', $file) }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

