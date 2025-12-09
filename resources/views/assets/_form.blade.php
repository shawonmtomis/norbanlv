@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label for="asset_tag" class="form-label">Asset Tag</label>
        <input type="text" name="asset_tag" id="asset_tag" class="form-control" value="{{ old('asset_tag', $asset->asset_tag ?? '') }}" placeholder="Leave blank to auto generate">
    </div>
    <div class="col-md-6">
        <label for="name" class="form-label">Asset Name</label>
        <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $asset->name ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label for="model" class="form-label">Model</label>
        <input type="text" name="model" id="model" class="form-control" value="{{ old('model', $asset->model ?? '') }}">
    </div>
    <div class="col-md-6">
        <label for="serial" class="form-label">Serial No.</label>
        <input type="text" name="serial" id="serial" class="form-control" value="{{ old('serial', $asset->serial ?? '') }}">
    </div>
    <div class="col-md-6">
        <label for="asset_status_id" class="form-label">Status <span class="text-danger">*</span></label>
        <select name="asset_status_id" id="asset_status_id" class="form-select" required>
            <option value="">Select Status</option>
            @foreach($statuses as $status)
                @php
                    $isSelected = false;
                    if (isset($asset)) {
                        // For existing assets, use the asset's current status
                        $isSelected = (old('asset_status_id', $asset->asset_status_id) == $status->id);
                    } else {
                        // For new assets, default to 'In Stock' status
                        $isSelected = (old('asset_status_id') == $status->id) || ($status->code == 'in_stock' && !old('asset_status_id'));
                    }
                @endphp
                <option value="{{ $status->id }}" {{ $isSelected ? 'selected' : '' }}>{{ $status->label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label for="asset_type_id" class="form-label">Type</label>
        <select name="asset_type_id" id="asset_type_id" class="form-select">
            <option value="">Select Type</option>
            @foreach($types as $type)
                <option value="{{ $type->id }}" {{ (old('asset_type_id', $asset->asset_type_id ?? '') == $type->id) ? 'selected' : '' }}>{{ $type->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label for="vendor_id" class="form-label">Vendor</label>
        <select name="vendor_id" id="vendor_id" class="form-select">
            <option value="">Select Vendor</option>
            @foreach($vendors as $vendor)
                <option value="{{ $vendor->id }}" {{ (old('vendor_id', $asset->vendor_id ?? '') == $vendor->id) ? 'selected' : '' }}>{{ $vendor->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label for="department_id" class="form-label">Department</label>
        <select name="department_id" id="department_id" class="form-select">
            <option value="">Select Department</option>
            @foreach($departments as $dept)
                <option value="{{ $dept->id }}" {{ (old('department_id', $asset->department_id ?? '') == $dept->id) ? 'selected' : '' }}>{{ $dept->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label for="factory_id" class="form-label">Factory</label>
        <select name="factory_id" id="factory_id" class="form-select">
            <option value="">Select Factory</option>
            @foreach($factories as $fac)
                <option value="{{ $fac->id }}" {{ (old('factory_id', $asset->factory_id ?? '') == $fac->id) ? 'selected' : '' }}>{{ $fac->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label for="location_id" class="form-label">Location</label>
        <select name="location_id" id="location_id" class="form-select">
            <option value="">Select Location</option>
            @foreach($locations as $location)
                <option value="{{ $location->id }}" {{ (old('location_id', $asset->location_id ?? '') == $location->id) ? 'selected' : '' }}>{{ $location->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-12">
        <label for="location_text" class="form-label">Specific Location (optional details)</label>
        <input type="text" name="location_text" id="location_text" class="form-control" value="{{ old('location_text', $asset->location_text ?? '') }}" placeholder="e.g. Store A / Rack 3">
    </div>
    <div class="col-md-4">
        <label for="purchase_date" class="form-label">Purchase Date</label>
        <input type="date" name="purchase_date" id="purchase_date" class="form-control" value="{{ old('purchase_date', isset($asset->purchase_date) ? $asset->purchase_date->format('Y-m-d') : '') }}">
    </div>
    <div class="col-md-4">
        <label for="purchase_cost" class="form-label">Purchase Cost</label>
        <input type="number" step="0.01" name="purchase_cost" id="purchase_cost" class="form-control" value="{{ old('purchase_cost', $asset->purchase_cost ?? '') }}">
    </div>
    <div class="col-md-4">
        <label for="warranty_months" class="form-label">Warranty (months)</label>
        <input type="number" name="warranty_months" id="warranty_months" class="form-control" value="{{ old('warranty_months', $asset->warranty_months ?? '') }}">
    </div>
    <div class="col-md-4">
        <label for="depreciation_method" class="form-label">Depreciation Method</label>
        <select name="depreciation_method" id="depreciation_method" class="form-select">
            <option value="">Select Method</option>
            @foreach(['straight_line' => 'Straight Line', 'declining' => 'Declining'] as $key => $label)
                <option value="{{ $key }}" {{ (old('depreciation_method', $asset->depreciation_method ?? '') == $key) ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label for="useful_life_months" class="form-label">Useful Life (months)</label>
        <input type="number" name="useful_life_months" id="useful_life_months" class="form-control" value="{{ old('useful_life_months', $asset->useful_life_months ?? '') }}">
    </div>
    <div class="col-md-4">
        <label for="residual_value" class="form-label">Residual Value</label>
        <input type="number" step="0.01" name="residual_value" id="residual_value" class="form-control" value="{{ old('residual_value', $asset->residual_value ?? '') }}">
    </div>
    <div class="col-md-6">
        <label for="invoice" class="form-label">Invoice (PDF)</label>
        <input type="file" name="invoice" id="invoice" class="form-control asset-invoice-file" accept="application/pdf">
        <small class="text-muted asset-invoice-filename">
            @if(isset($asset) && !empty($asset->invoice_path))
                📄 {{ basename($asset->invoice_path) }}
            @endif
        </small>
    </div>
    <div class="col-md-6">
        <label for="photo" class="form-label">Photo (Image)</label>
        <input type="file" name="photo" id="photo" class="form-control asset-photo-file" accept="image/jpeg,image/png,image/jpg,image/gif">
        <small class="text-muted asset-photo-filename">
            @if(isset($asset) && !empty($asset->photo_path))
                📄 {{ basename($asset->photo_path) }}
            @endif
        </small>
        @error('photo')
            <div class="text-danger">{{ $message }}</div>
        @enderror
        
        <!-- Photo Preview -->
        <div class="asset-photo-preview mt-2">
            @if(isset($asset) && !empty($asset->photo_path))
                <img src="{{ asset('storage/' . $asset->photo_path) }}" class="img-thumbnail" style="max-width: 150px; max-height: 150px;" alt="Current Photo">
            @endif
        </div>
    </div>
</div>

<style>
.asset-photo-filename,
.asset-invoice-filename {
    font-size: 0.85rem;
    margin-top: 4px;
    display: block;
}

.asset-photo-filename.text-success,
.asset-invoice-filename.text-success {
    color: #28a745 !important;
}

.asset-photo-preview img {
    border: 2px solid #dee2e6;
    border-radius: 8px;
    transition: border-color 0.3s ease;
}

.asset-photo-preview img:hover {
    border-color: #007bff;
    cursor: pointer;
}

.asset-photo-preview {
    min-height: 50px;
}
</style>