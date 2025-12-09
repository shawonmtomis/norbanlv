@include('layouts.partials.page-title', ['subtitle' => 'Styling Details', 'title' => 'Zipper Details'])
@extends('layouts.vertical', ['title' => 'Zipper Details'])
@section('content')
<div class="row"><div class="col-lg-8"><div class="card"><div class="card-body">
<div class="d-flex justify-content-between align-items-center mb-3"><h4 class="header-title">Details</h4><div><a href="{{ route('stylingdetails.zippers.edit', $zipper) }}" class="btn btn-warning"><i class="ti ti-edit"></i> Edit</a> <a href="{{ route('stylingdetails.zippers.index') }}" class="btn btn-secondary"><i class="ti ti-list"></i> List</a></div></div>
<table class="table table-bordered"><tbody>
<tr><th style="width:200px">ID</th><td>{{ $zipper->id }}</td></tr>
<tr><th>Name</th><td>{{ $zipper->name }}</td></tr>
<tr><th>Description</th><td>{{ $zipper->description ?? 'N/A' }}</td></tr>
<tr><th>Active</th><td>{!! $zipper->is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>' !!}</td></tr>
<tr><th>Created At</th><td>{{ $zipper->created_at->format('d M Y, h:i A') }}</td></tr>
<tr><th>Updated At</th><td>{{ $zipper->updated_at->format('d M Y, h:i A') }}</td></tr>
</tbody></table>
</div></div></div></div>
@endsection
