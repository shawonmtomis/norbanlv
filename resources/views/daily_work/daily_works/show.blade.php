@extends('layouts.vertical', ['title' => 'Daily Work Details'])

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Daily Work Entry Details</h5>
                    <div class="btn-group">
                        <a href="{{ route('daily-work.daily-works.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left"></i> Back to List
                        </a>
                        @can('update', $dailyWork)
                            <a href="{{ route('daily-work.daily-works.edit', $dailyWork) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                        @endcan
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-muted">Basic Information</h6>
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Work Date:</strong></td>
                                <td>{{ $dailyWork->work_date }}</td>
                            </tr>
                            <tr>
                                <td><strong>User:</strong></td>
                                <td>{{ $dailyWork->user->name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Hours Worked:</strong></td>
                                <td>{{ $dailyWork->hours_worked }} hours</td>
                            </tr>
                            <tr>
                                <td><strong>Status:</strong></td>
                                <td>
                                    <span class="badge bg-{{ $dailyWork->status === 'approved' ? 'success' : ($dailyWork->status === 'rejected' ? 'danger' : 'warning') }}">
                                        {{ ucfirst($dailyWork->status) }}
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    
                    <div class="col-md-6">
                        <h6 class="text-muted">Order & Task Information</h6>
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Order:</strong></td>
                                <td>
                                    @if($dailyWork->order)
                                        {{ $dailyWork->order->style_number_name ?? 'Order #' . $dailyWork->order->id }}
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Task:</strong></td>
                                <td>
                                    @if($dailyWork->task)
                                        {{ $dailyWork->task->name }}
                                    @else
                                        <span class="text-muted">No Task Assigned</span>
                                    @endif
                                </td>
                            </tr>
                            @if($dailyWork->approved_by)
                            <tr>
                                <td><strong>Approved By:</strong></td>
                                <td>{{ $dailyWork->approvedBy ? ($dailyWork->approvedBy->full_name ?? $dailyWork->approvedBy->name ?? 'Unknown') : 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Approved At:</strong></td>
                                <td>{{ $dailyWork->approved_at ? $dailyWork->approved_at->format('M d, Y H:i A') : 'N/A' }}</td>
                            </tr>
                            @endif
                        </table>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-12">
                        <h6 class="text-muted">Work Description</h6>
                        <div class="p-3 bg-light rounded">
                            {{ $dailyWork->work_description }}
                        </div>
                    </div>
                </div>

                @if($dailyWork->rejection_reason)
                <div class="row mt-4">
                    <div class="col-12">
                        <h6 class="text-muted text-danger">Rejection Reason</h6>
                        <div class="p-3 bg-danger bg-opacity-10 rounded border border-danger">
                            {{ $dailyWork->rejection_reason }}
                        </div>
                    </div>
                </div>
                @endif

                @can('approve', $dailyWork)
                    @if($dailyWork->status === 'pending')
                    <div class="row mt-4">
                        <div class="col-12">
                            <hr>
                            <div class="d-flex gap-2">
                                <form method="POST" action="{{ route('daily-work.daily-works.approve', $dailyWork) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success" onclick="return confirm('Are you sure you want to approve this work entry?')">
                                        <i class="bi bi-check-lg"></i> Approve
                                    </button>
                                </form>
                                
                                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">
                                    <i class="bi bi-x-lg"></i> Reject
                                </button>
                            </div>
                        </div>
                    </div>
                    @endif
                @endcan
            </div>
        </div>
    </div>
</div>

@can('approve', $dailyWork)
    @if($dailyWork->status === 'pending')
    <!-- Reject Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reject Work Entry</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('daily-work.daily-works.reject', $dailyWork) }}">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="reason" class="form-label">Reason for Rejection <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="reason" name="reason" rows="4" placeholder="Please provide a reason for rejecting this work entry..." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Reject Entry</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
@endcan
@endsection