@extends('layouts.vertical', ['title' => 'Edit Accessories Requisition'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Accessories', 'title' => 'Edit Accessories Requisition'])
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="ti ti-pencil"></i> Edit Accessories Requisition
                    </h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('accessoriesrequisition.requisitions.update', $requisition) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="factory_id" class="form-label">Factory</label>
                                <input type="number" class="form-control" name="factory_id" id="factory_id" value="{{ old('factory_id', $requisition->factory_id) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label for="buyer_id" class="form-label">Buyer</label>
                                <input type="number" class="form-control" name="buyer_id" id="buyer_id" value="{{ old('buyer_id', $requisition->buyer_id) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label for="brand_id" class="form-label">Brand</label>
                                <input type="number" class="form-control" name="brand_id" id="brand_id" value="{{ old('brand_id', $requisition->brand_id) }}" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="season_id" class="form-label">Season</label>
                                <input type="number" class="form-control" name="season_id" id="season_id" value="{{ old('season_id', $requisition->season_id) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label for="style" class="form-label">Style</label>
                                <input type="text" class="form-control" name="style" id="style" value="{{ old('style', $requisition->style) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label for="job_no" class="form-label">Job No</label>
                                <input type="text" class="form-control" name="job_no" id="job_no" value="{{ old('job_no', $requisition->job_no) }}" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="order_qty" class="form-label">Order Qty</label>
                                <input type="number" step="0.01" class="form-control" name="order_qty" id="order_qty" value="{{ old('order_qty', $requisition->order_qty) }}">
                            </div>
                            <div class="col-md-4">
                                <label for="delivery_date" class="form-label">Delivery Date</label>
                                <input type="date" class="form-control" name="delivery_date" id="delivery_date" value="{{ old('delivery_date', $requisition->delivery_date) }}">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('accessoriesrequisition.requisitions.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
