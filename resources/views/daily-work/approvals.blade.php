@extends('layouts.vertical', ['title' => 'Work Approvals'])

@section('css')
@endsection

@section('content')
@include('layouts.partials/page-title', ['subtitle' => 'Work Management', 'title' => 'Work Approvals'])

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="card-title">Pending Work Approvals</h4>
                        <p class="text-muted mb-0">Review and approve completed work entries</p>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <!-- Filter Section -->
                <div class="row mb-3">
                    <div class="col-md-2">
                        <label class="form-label">User</label>
                        <select class="form-select" id="filterUser">
                            <option value="">All Users</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }} @if($user->emp_id)({{ $user->emp_id }})@endif</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Department</label>
                        <select class="form-select" id="filterDepartment">
                            <option value="">All Departments</option>
                            @foreach(\App\Models\System\Department::where('is_active', true)->orderBy('name')->get() as $department)
                                <option value="{{ $department->id }}">{{ $department->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Designation</label>
                        <select class="form-select" id="filterDesignation">
                            <option value="">All Designations</option>
                            @foreach(\App\Models\System\Designation::where('is_active', true)->orderBy('name')->get() as $designation)
                                <option value="{{ $designation->id }}">{{ $designation->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Order</label>
                        <select class="form-select" id="filterOrder">
                            <option value="">All Orders</option>
                            @foreach(\App\Models\OrderMaster::whereNotNull('style_number_name')->orderBy('style_number_name')->get() as $order)
                                <option value="{{ $order->id }}">{{ $order->style_number_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Date From</label>
                        <input type="date" class="form-control" id="filterDateFrom">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Date To</label>
                        <input type="date" class="form-control" id="filterDateTo">
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="d-flex align-items-end">
                            <button type="button" class="btn btn-outline-primary" onclick="applyFilters()">
                                <i class="ti ti-filter me-1"></i>Filter
                            </button>
                            <button type="button" class="btn btn-outline-secondary ms-2" onclick="clearFilters()">
                                <i class="ti ti-x me-1"></i>Clear
                            </button>
                        </div>
                    </div>
                </div>

                @if($works->isEmpty())
                    <div class="text-center py-5">
                        <i class="ti ti-clipboard-check display-3 text-muted"></i>
                        <h4 class="mt-3">No Pending Approvals</h4>
                        <p class="text-muted">All work entries have been processed.</p>
                    </div>
                @else
                    <!-- Works Table -->
                    <div class="table-responsive">
                        <table class="table table-striped dt-responsive nowrap w-100" id="approvals-table">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Department</th>
                                    <th>Designation</th>
                                    <th>Order</th>
                                    <th>Work Description</th>
                                    <th>Start Time/Date</th>
                                    <th>End Time/Date</th>
                                    <th>Duration</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($works as $work)
                                <tr id="work-row-{{ $work->id }}">
                                    <td>
                                        <div>
                                            <span class="fw-semibold">{{ $work->user->name }}</span>
                                            @if($work->user->emp_id)
                                                <br><small class="text-muted">({{ $work->user->emp_id }})</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <span class="text-muted">{{ $work->user->department->name ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <span class="text-muted">{{ $work->user->designation->name ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <span class="fw-semibold text-primary">{{ $work->order->style_number_name ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <div style="max-width: 250px;">
                                            {{ Str::limit($work->description, 60) }}
                                            @if(strlen($work->description) > 60)
                                                <span class="text-primary ms-2" 
                                                      style="cursor: pointer; text-decoration: underline;"
                                                      onclick="showFullDescription(`{{ addslashes($work->description) }}`)"
                                                      title="View Full Description">
                                                    More
                                                </span>
                                            @endif
                                        </div>
                                    </td>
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
                                    <td>
                                        <div class="btn-group" role="group">
                                            @if(auth()->user()->hasPermission('daily-work.approve'))
                                                <button type="button" class="btn btn-sm btn-success" onclick="approveWork({{ $work->id }})" title="Approve">
                                                    <i class="ti ti-check"></i> Approve
                                                </button>
                                                <button type="button" class="btn btn-sm btn-danger" onclick="rejectWork({{ $work->id }})" title="Reject">
                                                    <i class="ti ti-x"></i> Reject
                                                </button>
                                            @else
                                                <span class="text-muted">No Permission</span>
                                            @endif
                                        </div>
                                    </td>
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

<!-- Description Modal -->
<div class="modal fade" id="descriptionModal" tabindex="-1" aria-labelledby="descriptionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="descriptionModalLabel">Work Description</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="fullDescription"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
$(document).ready(function() {
    // Initialize DataTables
    $('#approvals-table').DataTable({
        responsive: true,
        pageLength: 25,
        order: [[3, 'desc']], // Order by start time desc
        columnDefs: [
            { orderable: false, targets: [7] } // Disable ordering on actions column
        ]
    });

    // Initialize Select2
    $('#filterUser, #filterDepartment, #filterDesignation, #filterOrder').select2({
        theme: 'bootstrap-5',
        allowClear: true
    });
});

// Approve Work
function approveWork(workId) {
    Swal.fire({
        title: 'Approve Work?',
        text: 'This will approve the work entry.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#198754',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, approve it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/daily-work/${workId}/approve`,
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Approved!',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            $(`#work-row-${workId}`).fadeOut(() => {
                                $(`#work-row-${workId}`).remove();
                                
                                // Check if table is empty
                                if ($('#approvals-table tbody tr:visible').length === 0) {
                                    location.reload();
                                }
                            });
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: response.message
                        });
                    }
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: xhr.responseJSON?.message || 'Something went wrong!'
                    });
                }
            });
        }
    });
}

// Reject Work
function rejectWork(workId) {
    Swal.fire({
        title: 'Reject Work?',
        text: 'This will reject the work entry.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, reject it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/daily-work/${workId}/reject`,
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Rejected!',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            $(`#work-row-${workId}`).fadeOut(() => {
                                $(`#work-row-${workId}`).remove();
                                
                                // Check if table is empty
                                if ($('#approvals-table tbody tr:visible').length === 0) {
                                    location.reload();
                                }
                            });
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: response.message
                        });
                    }
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: xhr.responseJSON?.message || 'Something went wrong!'
                    });
                }
            });
        }
    });
}

// Show Full Description
function showFullDescription(description) {
    $('#fullDescription').html(description.replace(/\n/g, '<br>'));
    $('#descriptionModal').modal('show');
}

// Apply Filters
function applyFilters() {
    const params = new URLSearchParams();
    
    const userId = $('#filterUser').val();
    const departmentId = $('#filterDepartment').val();
    const designationId = $('#filterDesignation').val();
    const orderId = $('#filterOrder').val();
    const dateFrom = $('#filterDateFrom').val();
    const dateTo = $('#filterDateTo').val();
    
    if (userId) params.append('user_id', userId);
    if (departmentId) params.append('department_id', departmentId);
    if (designationId) params.append('designation_id', designationId);
    if (orderId) params.append('order_id', orderId);
    if (dateFrom) params.append('date_from', dateFrom);
    if (dateTo) params.append('date_to', dateTo);
    
    window.location.href = '{{ route("daily-work.approvals") }}?' + params.toString();
}

// Clear Filters
function clearFilters() {
    window.location.href = '{{ route("daily-work.approvals") }}';
}
</script>
@endsection