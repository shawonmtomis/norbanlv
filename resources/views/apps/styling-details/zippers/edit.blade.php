@include('layouts.partials.page-title', ['subtitle' => 'Styling Details', 'title' => 'Edit Zipper'])
@extends('layouts.vertical', ['title' => 'Edit Zipper'])
@section('content')
<div class="row"><div class="col-lg-8"><div class="card"><div class="card-body">
<div class="d-flex justify-content-between align-items-center mb-3"><h4 class="header-title">Edit Zipper</h4><a href="{{ route('stylingdetails.zippers.index') }}" class="btn btn-secondary"><i class="ti ti-arrow-left"></i> Back</a></div>
<form action="{{ route('stylingdetails.zippers.update', $zipper) }}" method="POST">@csrf @method('PUT')
<div class="mb-3"><label for="name" class="form-label">Name <span class="text-danger">*</span></label><input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $zipper->name) }}" required>@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="mb-3"><label for="description" class="form-label">Description</label><textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $zipper->description) }}</textarea>@error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="mb-3 form-check"><input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" {{ old('is_active', $zipper->is_active) ? 'checked' : '' }}><label class="form-check-label" for="is_active">Active</label></div>
<div class="text-end"><button class="btn btn-primary" type="submit"><i class="ti ti-device-floppy"></i> Update</button></div>
</form>
</div></div></div></div>
@endsection
