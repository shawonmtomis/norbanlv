@extends('layouts.vertical', ['title' => 'Reprint Shipment Modes'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Delay Summary', 'title' => 'Reprint Shipment Modes'])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Reprint Shipment Modes List</h4>
                        <a href="{{ route('delaysummary.reprint-shipment-modes.create') }}" class="btn btn-primary">
                            <i class="ti ti-plus me-1"></i> Add Reprint Shipment Mode
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <table id="reprintShipmentModesTable" class="table table-striped dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reprintShipmentModes as $mode)
                                <tr>
                                    <td>{{ $mode->id }}</td>
                                    <td>{{ $mode->name }}</td>
                                    <td>{{ Str::limit($mode->description, 50) }}</td>
                                    <td>
                                        @if($mode->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('delaysummary.reprint-shipment-modes.show', $mode) }}" class="btn btn-sm btn-info" title="View">
                                            <i class="ti ti-eye"></i>
                                        </a>
                                        <a href="{{ route('delaysummary.reprint-shipment-modes.edit', $mode) }}" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="ti ti-pencil"></i>
                                        </a>
                                        <form action="{{ route('delaysummary.reprint-shipment-modes.destroy', $mode) }}" method="POST" style="display: inline-block;">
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
            $('#reprintShipmentModesTable').DataTable({
                pageLength: 10,
                ordering: true,
                searching: true
            });
        });
    </script>
@endsection

@section('style')
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@endsection
