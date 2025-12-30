@extends('layouts.vertical', ['title' => 'Advanced Reporting'])
@section('content')
<div class="container">
    <h2>Custom Report Builder</h2>
    <form method="POST" action="{{ route('reports.advanced.generate') }}">
        @csrf
        <div class="mb-3">
            <label>Report Type</label>
            <select name="type" class="form-select">
                <option value="vehicle">Vehicle</option>
                <option value="fuel">Fuel</option>
                <option value="maintenance">Maintenance</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Generate</button>
    </form>
</div>
@endsection
