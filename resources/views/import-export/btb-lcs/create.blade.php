@extends('layouts.vertical', ['title' => 'Add BTB LC'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Import Export Statement', 'title' => 'Add BTB LC - ' . $file->file_no])

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Add BTB LC</h4>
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
                    
                    <form action="{{ route('import-export.files.btb-lcs.store', $file) }}" method="POST">
                        @csrf
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="btb_lc_no" class="form-label">BTB LC No <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('btb_lc_no') is-invalid @enderror" id="btb_lc_no" name="btb_lc_no" value="{{ old('btb_lc_no') }}" required>
                                @error('btb_lc_no')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="btb_lc_date" class="form-label">BTB LC Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('btb_lc_date') is-invalid @enderror" id="btb_lc_date" name="btb_lc_date" value="{{ old('btb_lc_date') }}" required>
                                @error('btb_lc_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="export_lc_id" class="form-label">Export LC</label>
                                <select class="form-select @error('export_lc_id') is-invalid @enderror" id="export_lc_id" name="export_lc_id">
                                    <option value="">Select Export LC (Optional)</option>
                                    @foreach($file->exportLcs as $exportLc)
                                        <option value="{{ $exportLc->id }}" {{ old('export_lc_id') == $exportLc->id ? 'selected' : '' }}>{{ $exportLc->export_lc_no }} - {{ $exportLc->export_lc_date->format('d M Y') }}</option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Link this BTB LC to a specific Export LC</small>
                                @error('export_lc_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="supplier_id" class="form-label">Supplier</label>
                                <select class="form-select @error('supplier_id') is-invalid @enderror" id="supplier_id" name="supplier_id">
                                    <option value="">Select Supplier</option>
                                    @foreach(\App\Models\System\Supplier::orderBy('name')->get() as $supplier)
                                        <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>{{ $supplier->name }}</option>
                                    @endforeach
                                </select>
                                @error('supplier_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="accessories_item" class="form-label">Accessories Item</label>
                                <input type="text" class="form-control @error('accessories_item') is-invalid @enderror" id="accessories_item" name="accessories_item" value="{{ old('accessories_item') }}">
                                @error('accessories_item')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="btb_lc_qty_kgs" class="form-label">BTB LC Qty (Kgs)</label>
                                <input type="number" step="0.001" class="form-control @error('btb_lc_qty_kgs') is-invalid @enderror" id="btb_lc_qty_kgs" name="btb_lc_qty_kgs" value="{{ old('btb_lc_qty_kgs') }}" min="0">
                                @error('btb_lc_qty_kgs')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="btb_lc_value" class="form-label">BTB LC Value <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control @error('btb_lc_value') is-invalid @enderror" id="btb_lc_value" name="btb_lc_value" value="{{ old('btb_lc_value') }}" min="0" required>
                                @error('btb_lc_value')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="rmg_qty" class="form-label">RMG Qty (Kgs)</label>
                                <input type="number" step="0.001" class="form-control @error('rmg_qty') is-invalid @enderror" id="rmg_qty" name="rmg_qty" value="{{ old('rmg_qty') }}" min="0">
                                @error('rmg_qty')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="ud_amd_no" class="form-label">UD AMD No</label>
                                <input type="text" class="form-control @error('ud_amd_no') is-invalid @enderror" id="ud_amd_no" name="ud_amd_no" value="{{ old('ud_amd_no') }}">
                                @error('ud_amd_no')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="yarn_qty_in_ud" class="form-label">Yarn Qty in UD (Kgs)</label>
                                <input type="number" step="0.001" class="form-control @error('yarn_qty_in_ud') is-invalid @enderror" id="yarn_qty_in_ud" name="yarn_qty_in_ud" value="{{ old('yarn_qty_in_ud') }}" min="0">
                                @error('yarn_qty_in_ud')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="rmg_qty_in_ud" class="form-label">RMG Qty in UD (Kgs)</label>
                                <input type="number" step="0.001" class="form-control @error('rmg_qty_in_ud') is-invalid @enderror" id="rmg_qty_in_ud" name="rmg_qty_in_ud" value="{{ old('rmg_qty_in_ud') }}" min="0">
                                @error('rmg_qty_in_ud')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="remarks" class="form-label">Remarks</label>
                            <textarea class="form-control @error('remarks') is-invalid @enderror" id="remarks" name="remarks" rows="3" placeholder="Enter any remarks...">{{ old('remarks') }}</textarea>
                            @error('remarks')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Create BTB LC</button>
                            <a href="{{ route('import-export.files.show', $file) }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

