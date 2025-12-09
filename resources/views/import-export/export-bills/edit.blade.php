@extends('layouts.vertical', ['title' => 'Edit Export Bill'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Import Export Statement', 'title' => 'Edit Export Bill - ' . $file->file_no])

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Edit Export Bill / Invoice</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('import-export.files.export-bills.update', [$file, $exportBill]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="invoice_no" class="form-label">Invoice No <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('invoice_no') is-invalid @enderror" id="invoice_no" name="invoice_no" value="{{ old('invoice_no', $exportBill->invoice_no) }}" required>
                                @error('invoice_no')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="invoice_date" class="form-label">Invoice Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('invoice_date') is-invalid @enderror" id="invoice_date" name="invoice_date" value="{{ old('invoice_date', $exportBill->invoice_date->format('Y-m-d')) }}" required>
                                @error('invoice_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="exp_no" class="form-label">Exp No</label>
                                <input type="text" class="form-control @error('exp_no') is-invalid @enderror" id="exp_no" name="exp_no" value="{{ old('exp_no', $exportBill->exp_no) }}">
                                @error('exp_no')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="exp_date" class="form-label">Exp Date</label>
                                <input type="date" class="form-control @error('exp_date') is-invalid @enderror" id="exp_date" name="exp_date" value="{{ old('exp_date', $exportBill->exp_date ? $exportBill->exp_date->format('Y-m-d') : '') }}">
                                @error('exp_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="export_qty" class="form-label">Export Qty (Pcs) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('export_qty') is-invalid @enderror" id="export_qty" name="export_qty" value="{{ old('export_qty', $exportBill->export_qty) }}" min="1" required>
                                @error('export_qty')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="net_weight" class="form-label">Net Weight (Kgs)</label>
                                <input type="number" step="0.001" class="form-control @error('net_weight') is-invalid @enderror" id="net_weight" name="net_weight" value="{{ old('net_weight', $exportBill->net_weight) }}" min="0">
                                @error('net_weight')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="invoice_value" class="form-label">Invoice Value <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control @error('invoice_value') is-invalid @enderror" id="invoice_value" name="invoice_value" value="{{ old('invoice_value', $exportBill->invoice_value) }}" min="0" required>
                                @error('invoice_value')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="realized_amount" class="form-label">Realized Amount</label>
                                <input type="number" step="0.01" class="form-control @error('realized_amount') is-invalid @enderror" id="realized_amount" name="realized_amount" value="{{ old('realized_amount', $exportBill->realized_amount) }}" min="0">
                                @error('realized_amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="realization_date" class="form-label">Realization Date</label>
                                <input type="date" class="form-control @error('realization_date') is-invalid @enderror" id="realization_date" name="realization_date" value="{{ old('realization_date', $exportBill->realization_date ? $exportBill->realization_date->format('Y-m-d') : '') }}">
                                @error('realization_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="bl_awb" class="form-label">BL/AWB</label>
                                <input type="text" class="form-control @error('bl_awb') is-invalid @enderror" id="bl_awb" name="bl_awb" value="{{ old('bl_awb', $exportBill->bl_awb) }}">
                                @error('bl_awb')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="bl_awb_date" class="form-label">BL/AWB Date</label>
                                <input type="date" class="form-control @error('bl_awb_date') is-invalid @enderror" id="bl_awb_date" name="bl_awb_date" value="{{ old('bl_awb_date', $exportBill->bl_awb_date ? $exportBill->bl_awb_date->format('Y-m-d') : '') }}">
                                @error('bl_awb_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="shipping_bill" class="form-label">Shipping Bill</label>
                                <input type="text" class="form-control @error('shipping_bill') is-invalid @enderror" id="shipping_bill" name="shipping_bill" value="{{ old('shipping_bill', $exportBill->shipping_bill) }}">
                                @error('shipping_bill')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="shipping_bill_date" class="form-label">Shipping Bill Date</label>
                                <input type="date" class="form-control @error('shipping_bill_date') is-invalid @enderror" id="shipping_bill_date" name="shipping_bill_date" value="{{ old('shipping_bill_date', $exportBill->shipping_bill_date ? $exportBill->shipping_bill_date->format('Y-m-d') : '') }}">
                                @error('shipping_bill_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="bank_bill" class="form-label">Bank Bill</label>
                                <input type="text" class="form-control @error('bank_bill') is-invalid @enderror" id="bank_bill" name="bank_bill" value="{{ old('bank_bill', $exportBill->bank_bill) }}">
                                @error('bank_bill')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="bank_bill_date" class="form-label">Bank Bill Date</label>
                                <input type="date" class="form-control @error('bank_bill_date') is-invalid @enderror" id="bank_bill_date" name="bank_bill_date" value="{{ old('bank_bill_date', $exportBill->bank_bill_date ? $exportBill->bank_bill_date->format('Y-m-d') : '') }}">
                                @error('bank_bill_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="master_lc_no" class="form-label">Master LC No</label>
                                <input type="text" class="form-control @error('master_lc_no') is-invalid @enderror" id="master_lc_no" name="master_lc_no" value="{{ old('master_lc_no', $exportBill->master_lc_no) }}">
                                @error('master_lc_no')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="master_lc_date" class="form-label">Master LC Date</label>
                                <input type="date" class="form-control @error('master_lc_date') is-invalid @enderror" id="master_lc_date" name="master_lc_date" value="{{ old('master_lc_date', $exportBill->master_lc_date ? $exportBill->master_lc_date->format('Y-m-d') : '') }}">
                                @error('master_lc_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="remarks" class="form-label">Remarks</label>
                            <textarea class="form-control @error('remarks') is-invalid @enderror" id="remarks" name="remarks" rows="3" placeholder="Enter any remarks...">{{ old('remarks', $exportBill->remarks) }}</textarea>
                            @error('remarks')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Update Export Bill</button>
                            <a href="{{ route('import-export.files.show', $file) }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

