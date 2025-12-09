@extends('layouts.vertical', ['title' => 'Create Audit Session'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Asset Management', 'title' => 'Create Audit Session'])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="card-title">Add New Audit Session</h4>
                        <a href="{{ route('audits.index') }}" class="btn btn-secondary btn-sm">
                            <i class="ti ti-arrow-left me-1"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('audits.store') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Audit Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required placeholder="Enter audit session name">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="scheduled_for" class="form-label">Scheduled Date</label>
                                <input type="date" class="form-control @error('scheduled_for') is-invalid @enderror" id="scheduled_for" name="scheduled_for" value="{{ old('scheduled_for') }}">
                                @error('scheduled_for')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-12">
                                <label for="scope_type" class="form-label">Audit Scope Type</label>
                                <select class="form-select @error('scope.type') is-invalid @enderror" id="scope_type" name="scope[type]" onchange="toggleScopeOptions()">
                                    <option value="">All Assets</option>
                                    <option value="department" {{ old('scope.type') == 'department' ? 'selected' : '' }}>By Department</option>
                                    <option value="factory" {{ old('scope.type') == 'factory' ? 'selected' : '' }}>By Factory</option>
                                    <option value="location" {{ old('scope.type') == 'location' ? 'selected' : '' }}>By Location</option>
                                    <option value="asset_type" {{ old('scope.type') == 'asset_type' ? 'selected' : '' }}>By Asset Type</option>
                                </select>
                                @error('scope.type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12" id="scope_value_section" style="display: none;">
                                <!-- Department Selection -->
                                <div id="department_selection" class="scope-option" style="display: none;">
                                    <label for="scope_department" class="form-label">Select Department</label>
                                    <select class="form-select @error('scope.value') is-invalid @enderror" id="scope_department" name="scope[value]">
                                        <option value="">Choose Department...</option>
                                        @foreach(\App\Models\System\Department::all() as $dept)
                                            <option value="{{ $dept->id }}" {{ old('scope.value') == $dept->id ? 'selected' : '' }}>
                                                {{ $dept->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Factory Selection -->
                                <div id="factory_selection" class="scope-option" style="display: none;">
                                    <label for="scope_factory" class="form-label">Select Factory</label>
                                    <select class="form-select @error('scope.value') is-invalid @enderror" id="scope_factory" name="scope[value]">
                                        <option value="">Choose Factory...</option>
                                        @foreach(\App\Models\System\Factory::all() as $factory)
                                            <option value="{{ $factory->id }}" {{ old('scope.value') == $factory->id ? 'selected' : '' }}>
                                                {{ $factory->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Location Selection -->
                                <div id="location_selection" class="scope-option" style="display: none;">
                                    <label for="scope_location" class="form-label">Select Location</label>
                                    <select class="form-select @error('scope.value') is-invalid @enderror" id="scope_location" name="scope[value]">
                                        <option value="">Choose Location...</option>
                                        @foreach(\App\Models\System\Location::all() as $location)
                                            <option value="{{ $location->id }}" {{ old('scope.value') == $location->id ? 'selected' : '' }}>
                                                {{ $location->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Asset Type Selection -->
                                <div id="asset_type_selection" class="scope-option" style="display: none;">
                                    <label for="scope_asset_type" class="form-label">Select Asset Type</label>
                                    <select class="form-select @error('scope.value') is-invalid @enderror" id="scope_asset_type" name="scope[value]">
                                        <option value="">Choose Asset Type...</option>
                                        @foreach(\App\Models\AssetType::all() as $type)
                                            <option value="{{ $type->id }}" {{ old('scope.value') == $type->id ? 'selected' : '' }}>
                                                {{ $type->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                @error('scope.value')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-12">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3" placeholder="Describe the purpose and scope of this audit session...">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-12">
                                <label for="notes" class="form-label">Additional Notes</label>
                                <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="4" placeholder="Any additional notes or instructions for this audit...">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('audits.index') }}" class="btn btn-secondary btn-sm">Cancel</a>
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="ti ti-device-floppy me-1"></i> Create Audit Session
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function toggleScopeOptions() {
            const scopeType = document.getElementById('scope_type').value;
            const scopeValueSection = document.getElementById('scope_value_section');
            const scopeOptions = document.querySelectorAll('.scope-option');

            // Hide all scope options first
            scopeOptions.forEach(option => {
                option.style.display = 'none';
                // Clear the value of hidden selects
                const select = option.querySelector('select');
                if (select) select.value = '';
            });

            if (scopeType) {
                scopeValueSection.style.display = 'block';
                const selectedOption = document.getElementById(scopeType + '_selection');
                if (selectedOption) {
                    selectedOption.style.display = 'block';
                }
            } else {
                scopeValueSection.style.display = 'none';
            }
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            toggleScopeOptions();
        });
    </script>
    @endpush
@endsection