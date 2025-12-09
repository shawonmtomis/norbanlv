@extends('layouts.vertical', ['title' => 'Part Details'])

@section('content')
    @include('layouts.partials.page-title', ['subtitle' => 'Styling Details', 'title' => 'Part Details'])

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Part Information</h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th width="200">ID</th>
                                <td>{{ $part->id }}</td>
                            </tr>
                            <tr>
                                <th>Name</th>
                                <td>{{ $part->name }}</td>
                            </tr>
                            <tr>
                                <th>Description</th>
                                <td>{{ $part->description ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    @if($part->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Created At</th>
                                <td>{{ $part->created_at->format('d M Y, h:i A') }}</td>
                            </tr>
                            <tr>
                                <th>Updated At</th>
                                <td>{{ $part->updated_at->format('d M Y, h:i A') }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="d-flex justify-content-between mt-3">
                        <a href="{{ route('stylingdetails.parts.index') }}" class="btn btn-secondary">
                            <i class="ti ti-arrow-left"></i> Back to List
                        </a>
                        <div>
                            <a href="{{ route('stylingdetails.parts.edit', $part->id) }}" class="btn btn-warning">
                                <i class="ti ti-pencil"></i> Edit
                            </a>
                            <form action="{{ route('stylingdetails.parts.destroy', $part->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this part?')">
                                    <i class="ti ti-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
