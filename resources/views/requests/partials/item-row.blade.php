<div class="row g-3 item-row border-bottom pb-3 mb-3">
    <div class="col-md-3">
        <label class="form-label">Asset Type</label>
        <select name="items[{{ $index }}][asset_type_id]" class="form-select">
            <option value="">Select Type</option>
            @foreach($types as $type)
                <option value="{{ $type->id }}" {{ (isset($item) ? ($item->asset_type_id ?? $item['asset_type_id'] ?? '') : '') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">What Requested <span class="text-danger">*</span></label>
        <input type="text" name="items[{{ $index }}][catalog_sku]" class="form-control" placeholder="e.g., Laptop Dell Inspiron 15" value="{{ isset($item) ? ($item->catalog_sku ?? $item['catalog_sku'] ?? '') : '' }}">
        <div class="form-text">Specific item or model name</div>
    </div>
    <div class="col-md-1">
        <label class="form-label">Qty</label>
        <input type="number" name="items[{{ $index }}][quantity]" class="form-control" value="{{ isset($item) ? ($item->quantity ?? $item['quantity'] ?? 1) : 1 }}" min="1">
    </div>
    <div class="col-md-4">
        <label class="form-label">Justification</label>
        <input type="text" name="items[{{ $index }}][justification]" class="form-control" placeholder="Why this item is needed?" value="{{ isset($item) ? ($item->justification ?? $item['justification'] ?? '') : '' }}">
    </div>
    <div class="col-md-1 d-flex align-items-end">
        @if($index > 0)
            <button type="button" class="btn btn-danger btn-sm" onclick="removeItemRow(this)">
                <i class="ti ti-trash"></i>
            </button>
        @endif
    </div>
</div>