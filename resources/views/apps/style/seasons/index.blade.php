@extends('layouts.vertical', ['title' => 'Seasons'])

@section('css')
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
@endsection

@section('content')
@include('layouts.partials/page-title', ['subtitle' => 'Style', 'title' => 'Seasons'])

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="card-title">Season List</h4>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('style.seasons.create') }}" class="btn btn-primary">
                            <i class="ti ti-plus me-1"></i>Add Season
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table id="seasons-table" class="table table-striped dt-responsive nowrap w-100">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($seasons as $season)
                        <tr>
                            <td>{{ $season->id }}</td>
                            <td>{{ $season->name }}</td>
                            <td>{{ $season->description ?? 'N/A' }}</td>
                            <td>{{ $season->start_date ? $season->start_date->format('d M Y') : 'N/A' }}</td>
                            <td>{{ $season->end_date ? $season->end_date->format('d M Y') : 'N/A' }}</td>
                            <td>
                                <span class="badge bg-{{ $season->is_active ? 'success' : 'danger' }}">
                                    {{ $season->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('style.seasons.show', $season) }}" class="btn btn-sm btn-info" title="View">
                                    <i class="ti ti-eye"></i>
                                </a>
                                <a href="{{ route('style.seasons.edit', $season) }}" class="btn btn-sm btn-primary" title="Edit">
                                    <i class="ti ti-edit"></i>
                                </a>
                                <form action="{{ route('style.seasons.destroy', $season) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure?')">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function() {
        $('#seasons-table').DataTable({
            "pageLength": 10,
            "ordering": true,
            "searching": true
        });
    });
</script>
@endsection
