@extends('layouts.vertical', ['title' => 'Service Due Alerts'])
@section('content')
<div class="container">
    <h2>Upcoming Service Due (Next 7 Days)</h2>
    <table class="table table-bordered">
        <thead><tr><th>Vehicle</th><th>Service Type</th><th>Due Date</th><th>Status</th></tr></thead>
        <tbody>
        @forelse($upcoming as $log)
            <tr>
                <td>{{ $log->vehicle->registration_no ?? 'N/A' }}</td>
                <td>{{ $log->maintenance_type }}</td>
                <td>{{ $log->next_service_due ? $log->next_service_due->format('Y-m-d') : 'N/A' }}</td>
                <td>{{ $log->status }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center">No upcoming service due.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
