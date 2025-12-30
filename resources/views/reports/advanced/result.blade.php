@extends('layouts.vertical', ['title' => 'Advanced Report Result'])
@section('content')
<div class="container">
    <h2>Report Result</h2>
    <table class="table table-bordered">
        <thead><tr>@foreach($data['columns'] as $col)<th>{{ $col }}</th>@endforeach</tr></thead>
        <tbody>
        @foreach($data['rows'] as $row)
            <tr>@foreach($row as $cell)<td>{{ $cell }}</td>@endforeach</tr>
        @endforeach
        </tbody>
    </table>
    <a href="{{ route('reports.advanced.index') }}" class="btn btn-secondary">Back</a>
</div>
@endsection
