@extends('layouts.vertical', ['title' => 'Edit File'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Import Export Statement', 'title' => 'Edit File: ' . $file->file_no])

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="ti ti-pencil me-2"></i>Edit File
                    </h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('import-export.files.update', $file) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <!-- Basic Information -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-uppercase text-muted mb-3">Basic Information</h5>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="file_no" class="form-label">File No <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('file_no') is-invalid @enderror" id="file_no" name="file_no" value="{{ old('file_no', $file->file_no) }}" required>
                                @error('file_no')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="factory_id" class="form-label">Factory</label>
                                <select class="form-select @error('factory_id') is-invalid @enderror" id="factory_id" name="factory_id">
                                    <option value="">Select Factory</option>
                                    @foreach($factories as $factory)
                                        <option value="{{ $factory->id }}" {{ old('factory_id', $file->factory_id) == $factory->id ? 'selected' : '' }}>{{ $factory->name }}</option>
                                    @endforeach
                                </select>
                                @error('factory_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="buyer_id" class="form-label">Buyer</label>
                                <select class="form-select @error('buyer_id') is-invalid @enderror" id="buyer_id" name="buyer_id">
                                    <option value="">Select Buyer</option>
                                    @foreach($buyers as $buyer)
                                        <option value="{{ $buyer->id }}" {{ old('buyer_id', $file->buyer_id) == $buyer->id ? 'selected' : '' }}>{{ $buyer->name }}</option>
                                    @endforeach
                                </select>
                                @error('buyer_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="item_id" class="form-label">Item</label>
                                <select class="form-select @error('item_id') is-invalid @enderror" id="item_id" name="item_id">
                                    <option value="">Select Item</option>
                                    @foreach($items as $item)
                                        <option value="{{ $item->id }}" {{ old('item_id', $file->item_id) == $item->id ? 'selected' : '' }}>{{ $item->name }}</option>
                                    @endforeach
                                </select>
                                @error('item_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="bank_id" class="form-label">Bank</label>
                                <select class="form-select @error('bank_id') is-invalid @enderror" id="bank_id" name="bank_id">
                                    <option value="">Select Bank</option>
                                    @foreach($banks as $bank)
                                        <option value="{{ $bank->id }}" {{ old('bank_id', $file->bank_id) == $bank->id ? 'selected' : '' }}>{{ $bank->name }}</option>
                                    @endforeach
                                </select>
                                @error('bank_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="job_no" class="form-label">Job No</label>
                                <input type="text" class="form-control @error('job_no') is-invalid @enderror" id="job_no" name="job_no" value="{{ old('job_no', $file->job_no) }}">
                                @error('job_no')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- UD Information -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-uppercase text-muted mb-3">UD Information</h5>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="ud_no" class="form-label">UD No</label>
                                <input type="text" class="form-control @error('ud_no') is-invalid @enderror" id="ud_no" name="ud_no" value="{{ old('ud_no', $file->ud_no) }}">
                                @error('ud_no')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="ud_date" class="form-label">UD Date</label>
                                <input type="date" class="form-control @error('ud_date') is-invalid @enderror" id="ud_date" name="ud_date" value="{{ old('ud_date', $file->ud_date ? $file->ud_date->format('Y-m-d') : '') }}">
                                @error('ud_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Shipment Dates -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-uppercase text-muted mb-3">Shipment Dates</h5>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="shipment_start_date" class="form-label">Shipment Start Date</label>
                                <input type="date" class="form-control @error('shipment_start_date') is-invalid @enderror" id="shipment_start_date" name="shipment_start_date" value="{{ old('shipment_start_date', $file->shipment_start_date ? $file->shipment_start_date->format('Y-m-d') : '') }}">
                                @error('shipment_start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="shipment_end_date" class="form-label">Shipment End Date</label>
                                <input type="date" class="form-control @error('shipment_end_date') is-invalid @enderror" id="shipment_end_date" name="shipment_end_date" value="{{ old('shipment_end_date', $file->shipment_end_date ? $file->shipment_end_date->format('Y-m-d') : '') }}">
                                @error('shipment_end_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <label for="notes" class="form-label">Notes</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3">{{ old('notes', $file->notes) }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="internal_notes" class="form-label">Internal Notes</label>
                                <textarea class="form-control @error('internal_notes') is-invalid @enderror" id="internal_notes" name="internal_notes" rows="3">{{ old('internal_notes', $file->internal_notes) }}</textarea>
                                @error('internal_notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="ti ti-check me-1"></i>Update File
                                    </button>
                                    <a href="{{ route('import-export.files.show', $file) }}" class="btn btn-secondary">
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

