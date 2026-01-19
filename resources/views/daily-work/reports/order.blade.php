@extends('layouts.vertical', ['title' => 'Order Work Report'])

@section('css')
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
@endsection

@section('content')
@include('layouts.partials/page-title', ['subtitle' => 'Reports', 'title' => 'Order Work Report'])

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="card-title">
                            Work Report for Order: {{ $order->style_number_name }}
                        </h4>
                        @if(request()->date_from && request()->date_to)
                            <p class="text-muted mb-0">{{ \Carbon\Carbon::parse(request()->date_from)->format('d M Y') }} to {{ \Carbon\Carbon::parse(request()->date_to)->format('d M Y') }}</p>
                        @endif
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('daily-work.reports.index') }}" class="btn btn-sm btn-secondary">
                            <i class="ti ti-arrow-left me-1"></i>Back to Reports
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                @if($works->isEmpty())
                    <div class="text-center py-5">
                        <i class="ti ti-clipboard-off display-3 text-muted"></i>
                        <h4 class="mt-3">No Work Entries Found</h4>
                        <p class="text-muted">No work entries found for this order in the selected period.</p>
                    </div>
                @else
                    <!-- Summary Stats -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Total Entries</h5>
                                    <h3>{{ $works->count() }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Contributors</h5>
                                    <h3>{{ $works->unique('user_id')->count() }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Approved</h5>
                                    <h3>{{ $works->where('status', 'approved')->count() }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Total Hours</h5>
                                    <h3>{{ round($works->where('status', 'approved')->sum('total_minutes') / 60, 1) }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- User Summary -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">User-wise Summary</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>User</th>
                                                    <th>Entries</th>
                                                    <th>Total Hours</th>
                                                    <th>Approved Hours</th>
                                                    <th>Last Work Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($works->groupBy('user_id') as $userId => $userWorks)
                                                <tr>
                                                    <td>
                                                        <strong>{{ $userWorks->first()->user->name }}</strong>
                                                        @if($userWorks->first()->user->emp_id)
                                                            <br><small class="text-muted">({{ $userWorks->first()->user->emp_id }})</small>
                                                        @endif
                                                    </td>
                                                    <td>{{ $userWorks->count() }}</td>
                                                    <td>{{ round($userWorks->sum('total_minutes') / 60, 1) }}h</td>
                                                    <td>{{ round($userWorks->where('status', 'approved')->sum('total_minutes') / 60, 1) }}h</td>
                                                    <td>{{ $userWorks->sortByDesc('work_date')->first()->work_date->format('d-M-Y') }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Work Progress Timeline -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Work Progress Timeline</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Total Entries</th>
                                                    <th>Hours Worked</th>
                                                    <th>Progress</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($works->groupBy(function($work) { return $work->work_date->format('Y-m-d'); }) as $date => $dateWorks)
                                                <tr>
                                                    <td>{{ \Carbon\Carbon::parse($date)->format('d-M-Y') }}</td>
                                                    <td>{{ $dateWorks->count() }}</td>
                                                    <td>{{ round($dateWorks->where('status', 'approved')->sum('total_minutes') / 60, 1) }}h</td>
                                                    <td>
                                                        @php
                                                            $approved = $dateWorks->where('status', 'approved')->count();
                                                            $total = $dateWorks->count();
                                                            $percentage = $total > 0 ? round(($approved / $total) * 100) : 0;
                                                        @endphp
                                                        <div class="progress" style="height: 20px;">
                                                            <div class="progress-bar bg-success" role="progressbar" style="width: {{ $percentage }}%;" aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100">
                                                                {{ $percentage }}%
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Work Entries Table -->
                    <div class="table-responsive">
                        <table class="table table-striped dt-responsive nowrap w-100" id="order-report-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>User</th>
                                    <th>Department</th>
                                    <th>Designation</th>
                                    <th>Description</th>
                                    <th>Start Time</th>
                                    <th>End Time</th>
                                    <th>Duration</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($works as $work)
                                <tr>
                                    <td>{{ $work->work_date->format('d-M-Y') }}</td>
                                    <td>
                                        <div>
                                            <span class="fw-semibold">{{ $work->user->name }}</span>
                                            @if($work->user->emp_id)
                                                <br><small class="text-muted">({{ $work->user->emp_id }})</small>
                                            @endif
                                        </div>
                                    </td>                                    <td>
                                        <span class="text-muted">{{ $work->user->department->name ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <span class="text-muted">{{ $work->user->designation->name ?? 'N/A' }}</span>
                                    </td>                                    <td>{{ Str::limit($work->description, 60) }}</td>
                                    <td>
                                        <div>
                                            <span class="fw-semibold">{{ $work->start_time->format('g:i A') }}</span><br>
                                            <small class="text-muted">{{ $work->start_time->format('d-M-Y') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($work->end_time)
                                            <div>
                                                <span class="fw-semibold">{{ $work->end_time->format('g:i A') }}</span><br>
                                                <small class="text-muted">{{ $work->end_time->format('d-M-Y') }}</small>
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($work->total_minutes)
                                            <span class="badge bg-success">{{ $work->formatted_duration }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>{!! $work->status_badge !!}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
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
    $('#order-report-table').DataTable({
        responsive: true,
        pageLength: 25,
        order: [[0, 'desc']] // Order by date desc
    });
});
</script>
@endsection