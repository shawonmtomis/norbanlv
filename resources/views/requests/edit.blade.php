@extends('layouts.vertical', ['title' => 'Edit Asset Request'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Asset Management', 'title' => 'Edit Asset Request'])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="card-title">Edit Request {{ $request->request_no }}</h4>
                        <div>
                            <a href="{{ route('requests.show', $request) }}" class="btn btn-outline-secondary btn-sm me-2">
                                <i class="ti ti-eye me-1"></i> View Details
                            </a>
                            <a href="{{ route('requests.index') }}" class="btn btn-secondary btn-sm">
                                <i class="ti ti-arrow-left me-1"></i> Back
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('requests.update', $request) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        
                        <!-- Request Details Section -->
                        <div class="row g-3 mb-4">
                            <div class="col-12">
                                <h5 class="text-muted mb-3">Request Details</h5>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="requested_for_id" class="form-label">Requested For</label>
                                <select class="form-select @error('requested_for_id') is-invalid @enderror" id="requested_for_id" name="requested_for_id">
                                    <option value="">Self Request</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ ($request->requested_for_id ?? old('requested_for_id')) == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                                    @endforeach
                                </select>
                                @error('requested_for_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="department_id" class="form-label">Department</label>
                                <select class="form-select @error('department_id') is-invalid @enderror" id="department_id" name="department_id">
                                    <option value="">Select Department</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept->id }}" {{ ($request->department_id ?? old('department_id')) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                    @endforeach
                                </select>
                                @error('department_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="priority" class="form-label">Priority Level</label>
                                <select class="form-select @error('priority') is-invalid @enderror" id="priority" name="priority" required>
                                    <option value="low" {{ ($request->priority ?? old('priority')) == 'low' ? 'selected' : '' }}>Low Priority</option>
                                    <option value="normal" {{ ($request->priority ?? old('priority')) == 'normal' ? 'selected' : '' }}>Normal Priority</option>
                                    <option value="high" {{ ($request->priority ?? old('priority')) == 'high' ? 'selected' : '' }}>High Priority</option>
                                </select>
                                @error('priority')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="needed_by" class="form-label">Needed By (Optional)</label>
                                <input type="date" class="form-control @error('needed_by') is-invalid @enderror" id="needed_by" name="needed_by" value="{{ $request->needed_by ? $request->needed_by->format('Y-m-d') : old('needed_by') }}">
                                @error('needed_by')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Items Section -->
                        <div class="border-top pt-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="text-muted mb-0">Requested Items</h5>
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="addItemRow()">
                                    <i class="ti ti-plus me-1"></i> Add Item
                                </button>
                            </div>
                            
                            <div id="items-container">
                                @foreach($request->items as $index => $item)
                                    @include('requests.partials.item-row', ['index' => $index, 'types' => $types, 'item' => $item])
                                @endforeach
                                @if($request->items->count() == 0)
                                    @include('requests.partials.item-row', ['index' => 0, 'types' => $types, 'item' => null])
                                @endif
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('requests.show', $request) }}" class="btn btn-secondary btn-sm">Cancel</a>
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="ti ti-check me-1"></i> Update Request
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
<script>
let itemIndex = {{ $request->items->count() > 0 ? $request->items->count() : 1 }};

function addItemRow() {
    const container = document.getElementById('items-container');
    const template = `
        <div class="row g-3 item-row border-bottom pb-3 mb-3">
            <div class="col-md-3">
                <label class="form-label">Asset Type</label>
                <select name="items[\${itemIndex}][asset_type_id]" class="form-select">
                    <option value="">Select Type</option>
                    @foreach($types as $type)
                        <option value="{{ $type->id }}">{{ $type->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">What Requested <span class="text-danger">*</span></label>
                <input type="text" name="items[\${itemIndex}][catalog_sku]" class="form-control" placeholder="e.g., Laptop Dell Inspiron 15">
                <div class="form-text">Specific item or model name</div>
            </div>
            <div class="col-md-1">
                <label class="form-label">Qty</label>
                <input type="number" name="items[\${itemIndex}][quantity]" class="form-control" value="1" min="1">
            </div>
            <div class="col-md-4">
                <label class="form-label">Justification</label>
                <input type="text" name="items[\${itemIndex}][justification]" class="form-control" placeholder="Why this item is needed?">
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <button type="button" class="btn btn-danger btn-sm" onclick="removeItemRow(this)">
                    <i class="ti ti-trash"></i>
                </button>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', template);
    itemIndex++;
}

function removeItemRow(button) {
    button.closest('.item-row').remove();
}
</script>
@endsection