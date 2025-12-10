@extends('layouts.vertical', ['title' => 'Add Yarn Receipt'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Import Export Statement', 'title' => 'Add Yarn Receipt - ' . $file->file_no])

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Add Yarn Receipt</h4>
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
                    
                    <form action="{{ route('import-export.files.yarn-receipts.store', $file) }}" method="POST">
                        @csrf
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="btb_lc_id" class="form-label">BTB LC (Optional)</label>
                                <select class="form-select @error('btb_lc_id') is-invalid @enderror" id="btb_lc_id" name="btb_lc_id">
                                    <option value="">Select BTB LC (Optional)</option>
                                    @foreach($btbLcs as $btbLc)
                                        <option value="{{ $btbLc->id }}" {{ old('btb_lc_id') == $btbLc->id ? 'selected' : '' }}>{{ $btbLc->btb_lc_no }}</option>
                                    @endforeach
                                </select>
                                @error('btb_lc_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="received_date" class="form-label">Received Date</label>
                                <input type="date" class="form-control @error('received_date') is-invalid @enderror" id="received_date" name="received_date" value="{{ old('received_date', date('Y-m-d')) }}">
                                @error('received_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="bill_entry_no" class="form-label">Bill Entry No</label>
                                <input type="text" class="form-control @error('bill_entry_no') is-invalid @enderror" id="bill_entry_no" name="bill_entry_no" value="{{ old('bill_entry_no') }}">
                                @error('bill_entry_no')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="btmea_no" class="form-label">BTMEA No</label>
                                <input type="text" class="form-control @error('btmea_no') is-invalid @enderror" id="btmea_no" name="btmea_no" value="{{ old('btmea_no') }}">
                                @error('btmea_no')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="yarn_received_qty" class="form-label">Yarn Received Qty (Kgs) <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control @error('yarn_received_qty') is-invalid @enderror" id="yarn_received_qty" name="yarn_received_qty" value="{{ old('yarn_received_qty') }}" min="0" required>
                                @error('yarn_received_qty')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                
                                <!-- BTB LC Balance Display -->
                                <div id="btb-balance-info" class="mt-2" style="display: none;">
                                    <small class="text-primary fw-bold">
                                        Pending Balance: <span id="balance-qty">0</span> Kgs
                                    </small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="entry_date" class="form-label">Entry Date</label>
                                <input type="date" class="form-control @error('entry_date') is-invalid @enderror" id="entry_date" name="entry_date" value="{{ old('entry_date') }}">
                                @error('entry_date')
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
                            <button type="submit" class="btn btn-primary">Add Yarn Receipt</button>
                            <a href="{{ route('import-export.files.show', $file) }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script-bottom')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Script loaded');
    
    const dropdown = document.getElementById('btb_lc_id');
    const balanceDiv = document.getElementById('btb-balance-info');
    const balanceSpan = document.getElementById('balance-qty');
    const yarnQtyInput = document.getElementById('yarn_received_qty');
    
    console.log('Elements found:', {
        dropdown: !!dropdown,
        balanceDiv: !!balanceDiv,
        balanceSpan: !!balanceSpan,
        yarnQtyInput: !!yarnQtyInput
    });
    
    if (dropdown) {
        // Debug dropdown options
        console.log('Dropdown options:');
        for (let i = 0; i < dropdown.options.length; i++) {
            const option = dropdown.options[i];
            console.log(`  ${i}: value="${option.value}" text="${option.text}"`);
        }
        
        dropdown.addEventListener('change', function() {
            const selectedValue = this.value;
            const selectedText = this.options[this.selectedIndex].text;
            
            console.log('BTB LC Selected:', {
                value: selectedValue,
                text: selectedText
            });
            
            if (selectedValue) {
                // Show loading
                console.log('Showing balance div...');
                balanceDiv.style.display = 'block';
                balanceSpan.textContent = 'Loading...';
                
                // API call
                const apiUrl = '/apps/import-export/api/btb-lc-balance?btb_lc_id=' + selectedValue;
                console.log('Calling API:', apiUrl);
                
                fetch(apiUrl)
                    .then(response => {
                        console.log('Response status:', response.status);
                        console.log('Response headers:', response.headers);
                        return response.json();
                    })
                    .then(data => {
                        console.log('API Response:', data);
                        if (data.success) {
                            const balance = parseFloat(data.balance_qty);
                            balanceSpan.textContent = balance.toFixed(2);
                            console.log('Balance set to:', balance.toFixed(2));
                            
                            // Set max validation
                            yarnQtyInput.setAttribute('max', balance);
                            
                            // Color coding
                            if (balance <= 0) {
                                balanceSpan.parentElement.className = 'text-warning fw-bold';
                            } else {
                                balanceSpan.parentElement.className = 'text-primary fw-bold';
                            }
                        } else {
                            console.error('API Error:', data.message);
                            balanceSpan.textContent = 'Error: ' + data.message;
                            balanceSpan.parentElement.className = 'text-danger fw-bold';
                        }
                    })
                    .catch(error => {
                        console.error('Fetch Error:', error);
                        balanceSpan.textContent = 'Failed to load';
                        balanceSpan.parentElement.className = 'text-danger fw-bold';
                    });
            } else {
                console.log('No BTB LC selected, hiding balance');
                balanceDiv.style.display = 'none';
                yarnQtyInput.removeAttribute('max');
            }
        });
        
        // Quantity validation
        yarnQtyInput.addEventListener('input', function() {
            const enteredQty = parseFloat(this.value);
            const maxQty = parseFloat(this.getAttribute('max'));
            
            if (maxQty && enteredQty > maxQty) {
                this.classList.add('is-invalid');
                
                // Remove existing feedback
                const existingFeedback = this.parentElement.querySelector('.qty-validation-feedback');
                if (existingFeedback) {
                    existingFeedback.remove();
                }
                
                // Add validation message
                const feedback = document.createElement('div');
                feedback.className = 'invalid-feedback qty-validation-feedback';
                feedback.textContent = `Quantity cannot exceed pending balance (${maxQty.toFixed(2)} Kgs)`;
                this.parentElement.appendChild(feedback);
            } else {
                this.classList.remove('is-invalid');
                const feedback = this.parentElement.querySelector('.qty-validation-feedback');
                if (feedback) {
                    feedback.remove();
                }
            }
        });
        
        // Auto-trigger if pre-selected
        if (dropdown.value) {
            console.log('Pre-selected value found:', dropdown.value);
            dropdown.dispatchEvent(new Event('change'));
        }
    } else {
        console.error('BTB LC dropdown not found!');
    }
});
</script>
@endsection

