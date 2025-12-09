@extends('layouts.vertical', ['title' => 'Import Items'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Styling Details', 'title' => 'Import Items'])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Import Items List</h4>
                        <a href="{{ route('stylingdetails.import-items.create') }}" class="btn btn-primary">
                            <i class="ti ti-plus me-1"></i> Add Import Item
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <table id="importItemsTable" class="table table-striped dt-responsive nowrap w-100">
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
                            @foreach($importItems as $importItem)
                                <tr>
                                    <td>{{ $importItem->id }}</td>
                                    <td>{{ $importItem->name }}</td>
                                    <td>{{ Str::limit($importItem->description, 50) }}</td>
                                    <td>
                                        @if($importItem->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('stylingdetails.import-items.show', $importItem) }}" class="btn btn-sm btn-info" title="View"><i class="ti ti-eye"></i></a>
                                        <a href="{{ route('stylingdetails.import-items.edit', $importItem) }}" class="btn btn-sm btn-warning" title="Edit"><i class="ti ti-pencil"></i></a>
                                        <form action="{{ route('stylingdetails.import-items.destroy', $importItem) }}" method="POST" style="display:inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')" title="Delete"><i class="ti ti-trash"></i></button>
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
        $(function(){
            $('#importItemsTable').DataTable({
                pageLength:10,
                ordering:true,
                searching:true
            });
        });
    </script>
@endsection

@section('style')
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
@endsection