@extends('layouts.vertical', ['title' => 'Assign Asset'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Asset Management', 'title' => 'Assign Asset'])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h4 class="card-title">Assign Asset to User/Department</h4>
                        <a href="{{ route('assignments.index') }}" class="btn btn-secondary btn-sm">
                            <i class="ti ti-arrow-left me-1"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <h5>Validation Errors:</h5>
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('assignments.store') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="asset_id" class="form-label">Asset <span class="text-danger">*</span></label>
                                <select class="form-select @error('asset_id') is-invalid @enderror" id="asset_id" name="asset_id" required>
                                    <option value="">Select Asset</option>
                                    @foreach($assets as $asset)
                                        <option value="{{ $asset->id }}" {{ old('asset_id') == $asset->id ? 'selected' : '' }}>
                                            {{ $asset->asset_tag }} - {{ $asset->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('asset_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Assignee Type <span class="text-danger">*</span></label>
                                <div class="mt-2">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input @error('assignee_type') is-invalid @enderror" type="radio" name="assignee_type" id="assignee_user" value="App\Models\User" {{ old('assignee_type', 'App\Models\User') === 'App\Models\User' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="assignee_user">User</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input @error('assignee_type') is-invalid @enderror" type="radio" name="assignee_type" id="assignee_department" value="App\Models\System\Department" {{ old('assignee_type') === 'App\Models\System\Department' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="assignee_department">Department</label>
                                    </div>
                                </div>
                                @error('assignee_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6" id="user-select">
                                <label for="user_select" class="form-label">User <span class="text-danger">*</span></label>
                                <select class="form-select @error('assignee_id') is-invalid @enderror" id="user_select" name="assignee_id">
                                    <option value="">Select User</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ old('assignee_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                                    @endforeach
                                </select>
                                @error('assignee_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 d-none" id="department-select">
                                <label for="department_select" class="form-label">Department <span class="text-danger">*</span></label>
                                <select class="form-select @error('assignee_id') is-invalid @enderror" id="department_select" name="assignee_id_dept" disabled>
                                    <option value="">Select Department</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept->id }}" {{ old('assignee_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                    @endforeach
                                </select>
                                @error('assignee_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="assigned_at" class="form-label">Assigned Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('assigned_at') is-invalid @enderror" id="assigned_at" name="assigned_at" value="{{ old('assigned_at', now()->format('Y-m-d')) }}" required>
                                @error('assigned_at')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="expected_return_at" class="form-label">Expected Return Date</label>
                                <input type="date" class="form-control @error('expected_return_at') is-invalid @enderror" id="expected_return_at" name="expected_return_at" value="{{ old('expected_return_at') }}">
                                @error('expected_return_at')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="condition_out" class="form-label">Condition Out</label>
                                <select class="form-select @error('condition_out') is-invalid @enderror" id="condition_out" name="condition_out">
                                    <option value="">Select Condition</option>
                                    @foreach(['new','good','fair','poor'] as $cond)
                                        <option value="{{ $cond }}" {{ old('condition_out') == $cond ? 'selected' : '' }}>{{ ucfirst($cond) }}</option>
                                    @endforeach
                                </select>
                                @error('condition_out')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-12">
                                <label for="remarks" class="form-label">Remarks</label>
                                <textarea class="form-control @error('remarks') is-invalid @enderror" id="remarks" name="remarks" rows="3">{{ old('remarks') }}</textarea>
                                @error('remarks')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('assignments.index') }}" class="btn btn-secondary btn-sm">Cancel</a>
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="ti ti-user-plus me-1"></i> Assign Asset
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
document.addEventListener('DOMContentLoaded', function() {
    const userRadio = document.getElementById('assignee_user');
    const deptRadio = document.getElementById('assignee_department');
    const userSelect = document.getElementById('user-select');
    const deptSelect = document.getElementById('department-select');
    const userSelectField = document.getElementById('user_select');
    const deptSelectField = document.getElementById('department_select');
    
    function toggleAssignee() {
        if(userRadio.checked) {
            userSelect.classList.remove('d-none');
            deptSelect.classList.add('d-none');
            userSelectField.setAttribute('name', 'assignee_id');
            userSelectField.disabled = false;
            deptSelectField.setAttribute('name', 'assignee_id_dept');
            deptSelectField.disabled = true;
        } else if(deptRadio.checked) {
            deptSelect.classList.remove('d-none');
            userSelect.classList.add('d-none');
            deptSelectField.setAttribute('name', 'assignee_id');
            deptSelectField.disabled = false;
            userSelectField.setAttribute('name', 'assignee_id_user');
            userSelectField.disabled = true;
        }
    }
    
    userRadio.addEventListener('change', toggleAssignee);
    deptRadio.addEventListener('change', toggleAssignee);
    toggleAssignee(); // Initialize on page load
});
</script>
@endsection