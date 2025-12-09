@extends('layouts.vertical', ['title' => 'Edit Role'])

@section('content')

@include('layouts.partials/page-title', ['subtitle' => 'Access Control', 'title' => 'Edit Role'])

<div class="card">
    <div class="card-body">
        <form action="{{ route('roles.update', $role) }}" method="post">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Role Name *</label>
                        <input type="text" name="name" value="{{ old('name', $role->name) }}" 
                               class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                                  rows="2">{{ old('description', $role->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="mb-3">
                        <label class="form-label">Permissions</label>
                        <div class="card">
                            <div class="card-body">
                                @php
                                    $groupedPermissions = $permissions->groupBy(function($permission) {
                                        return explode('.', $permission->name)[0];
                                    });
                                @endphp

                                @foreach($groupedPermissions as $module => $modulePermissions)
                                <div class="mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h6 class="text-primary mb-0">
                                            <strong>{{ ucfirst(str_replace('_', ' ', $module)) }}</strong>
                                            <span class="badge bg-secondary ms-2">{{ $modulePermissions->count() }}</span>
                                        </h6>
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input select-all-module" 
                                                   id="select_all_{{ $module }}" 
                                                   data-module="{{ $module }}">
                                            <label class="form-check-label" for="select_all_{{ $module }}">
                                                <small>Select All</small>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="row">
                                        @foreach($modulePermissions as $permission)
                                        <div class="col-md-3">
                                            <div class="form-check mb-2">
                                                <input type="checkbox" class="form-check-input module-permission" 
                                                       name="permissions[]" value="{{ $permission->id }}" 
                                                       id="perm_{{ $permission->id }}"
                                                       data-module="{{ $module }}"
                                                       {{ in_array($permission->id, old('permissions', $role->permissions->pluck('id')->toArray())) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="perm_{{ $permission->id }}">
                                                    <strong>{{ ucfirst(explode('.', $permission->name)[1]) }}</strong>
                                                    @if($permission->description)
                                                        <br><small class="text-muted">{{ $permission->description }}</small>
                                                    @endif
                                                </label>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                    <hr>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Update Role</button>
                <a href="{{ route('roles.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection

@section('script')
<script>
$(document).ready(function() {
    // Select all permissions for a module
    $('.select-all-module').on('change', function() {
        var module = $(this).data('module');
        var isChecked = $(this).is(':checked');
        $('.module-permission[data-module="' + module + '"]').prop('checked', isChecked);
    });

    // Update "Select All" checkbox if all permissions are manually selected/deselected
    $('.module-permission').on('change', function() {
        var module = $(this).data('module');
        var totalPermissions = $('.module-permission[data-module="' + module + '"]').length;
        var checkedPermissions = $('.module-permission[data-module="' + module + '"]:checked').length;
        $('#select_all_' + module).prop('checked', totalPermissions === checkedPermissions);
    });

    // Initialize "Select All" checkboxes on page load
    $('.select-all-module').each(function() {
        var module = $(this).data('module');
        var totalPermissions = $('.module-permission[data-module="' + module + '"]').length;
        var checkedPermissions = $('.module-permission[data-module="' + module + '"]:checked').length;
        $(this).prop('checked', totalPermissions === checkedPermissions);
    });
});
</script>
@endsection
