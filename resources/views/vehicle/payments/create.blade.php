@extends('layouts.vertical', ['title' => 'Record Payment'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Vehicle Management', 'title' => 'Record Payment'])

    <div class="row">
        <div class="col-12 col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Record Payment for Invoice #{{ $invoice->id }}</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="#">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Customer</label>
                            <input type="text" class="form-control" value="{{ $invoice->customer->name ?? '' }}" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Invoice Amount</label>
                            <input type="text" class="form-control" value="{{ number_format($invoice->total_amount, 2) }}" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Payment Amount</label>
                            <input type="number" class="form-control" name="amount" step="0.01" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Payment Date</label>
                            <input type="date" class="form-control" name="payment_date" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Payment Method</label>
                            <input type="text" class="form-control" name="method" placeholder="e.g. Cash, Bank" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Record Payment</button>
                        <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
