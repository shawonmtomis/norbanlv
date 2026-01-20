@extends('layouts.vertical', ['title' => 'Team Daily Work'])


@section('content')
@include('layouts.partials/page-title', ['subtitle' => 'Work Management', 'title' => 'Team Daily Work'])

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="card-title">Team Daily Work</h4>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <!-- Filter Section -->
                <div class="row mb-3">
                    <div class="col-md-2">
                        <label class="form-label">User</label>
                        <select class="form-select form-select-sm select2-single" id="filterUser">
                            <option value="">All Users</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }} @if($user->emp_id)({{ $user->emp_id }})@endif</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">Department</label>
                        <select class="form-select form-select-sm select2-single" id="filterDepartment">
                            <option value="">All</option>
                            @foreach(\App\Models\System\Department::where('is_active', true)->orderBy('name')->get() as $department)
                                <option value="{{ $department->id }}">{{ $department->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">Designation</label>
                        <select class="form-select form-select-sm select2-single" id="filterDesignation">
                            <option value="">All</option>
                            @foreach(\App\Models\System\Designation::where('is_active', true)->orderBy('name')->get() as $designation)
                                <option value="{{ $designation->id }}">{{ $designation->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Order</label>
                        <select class="form-select form-select-sm select2-single" id="filterOrder">
                            <option value="">All Orders</option>
                            @foreach(\App\Models\OrderMaster::whereNotNull('style_number_name')->orderBy('style_number_name')->get() as $order)
                                <option value="{{ $order->id }}">{{ $order->style_number_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">Status</label>
                        <select class="form-select form-select-sm select2-single" id="filterStatus">
                            <option value="">All</option>
                            <option value="working">Working</option>
                            <option value="completed">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Date Range</label>
                        <input type="text" class="form-control form-control-sm" id="dateRange" placeholder="Select date range" readonly>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="applyFilters()">
                            <i class="ti ti-filter me-1"></i>Filter
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary ms-2" onclick="clearFilters()">
                            <i class="ti ti-x me-1"></i>Clear
                        </button>
                    </div>
                </div>

                <!-- Works Table -->
                <div class="table-responsive">
                    <table class="table table-striped dt-responsive nowrap w-100" id="team-works-table">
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
                                <th>Approved By</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($works as $work)
                            <tr>
                                <td>
                                    <div>
                                        <span class="fw-semibold">{{ $work->user->name }}</span>
                                        @if($work->user->emp_id)
                                            <br><small class="text-muted">({{ $work->user->emp_id }})</small>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-semibold">{{ $work->user->department->name ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <span class="fw-semibold">{{ $work->user->designation->name ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <span class="fw-semibold text-primary">{{ $work->order->style_number_name ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <div style="max-width: 200px;">
                                        {{ Str::limit($work->description, 50) }}
                                        @if(strlen($work->description) > 50)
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
                                    @if($work->approvedBy)
                                        <div>
                                            <span class="fw-semibold">{{ $work->approvedBy->name }}</span><br>
                                            <small class="text-muted">{{ $work->approved_at->format('d-M-Y g:i A') }}</small>
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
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
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection


@push('css')
    <link rel="stylesheet" type="text/css" href="{{asset('plugins/datatables/datatables.css')}}">
    @vite(['public/plugins/select2/select2.min.css', 'public/plugins/select2/select2-bootstrap-5-theme.min.css', 'node_modules/daterangepicker/daterangepicker.css'])
    <style>
        /* Custom styling for date range picker */
        #dateRange {
            cursor: pointer;
            background-color: white;
            border: 1px solid #ced4da;
        }
        #dateRange:focus {
            border-color: #86b7fe;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }
        .daterangepicker {
            z-index: 1050;
        }
    </style>
@endpush

@section('script')
<script type="text/javascript" src="{{asset('plugins/datatables/datatables.js')}}"></script>
@vite(['public/plugins/select2/select2.min.js'])
@vite(['public/js/select2-config.js'])
@vite(['resources/js/pages/form-date-range-picker.js'])
<script>
$(document).ready(function() {
    // Initialize DataTables
    let table = new DataTable('#team-works-table', {
        responsive: true,
        pageLength: 25,
        order: [[5, 'desc']], // Order by start time desc
        language: {
            search: "Search:",
            lengthMenu: "Show _MENU_ entries",
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            infoEmpty: "Showing 0 to 0 of 0 entries",
            infoFiltered: "(filtered from _MAX_ total entries)",
            paginate: {
                first: "First",
                last: "Last",
                next: "Next",
                previous: "Previous"
            }
        }
    });


    // Initialize Select2
    // $('#filterUser, #filterDepartment, #filterDesignation, #filterOrder, #filterStatus').select2({
    //     theme: 'bootstrap-5',
    //     allowClear: true,
    //     width: '100%'
    // });

    // Initialize Date Range Picker
    $('#dateRange').daterangepicker({
        autoUpdateInput: false,
        showDropdowns: true,
        locale: {
            cancelLabel: 'Clear',
            format: 'DD-MM-YYYY',
            separator: ' to ',
            applyLabel: 'Apply',
            fromLabel: 'From',
            toLabel: 'To',
            customRangeLabel: 'Custom',
            weekLabel: 'W',
            daysOfWeek: ['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa'],
            monthNames: ['January', 'February', 'March', 'April', 'May', 'June',
                'July', 'August', 'September', 'October', 'November', 'December']
        },
        ranges: {
            'Today': [moment(), moment()],
            'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
            'Last 7 Days': [moment().subtract(6, 'days'), moment()],
            'Last 30 Days': [moment().subtract(29, 'days'), moment()],
            'This Month': [moment().startOf('month'), moment().endOf('month')],
            'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        }
    });

    $('#dateRange').on('apply.daterangepicker', function(ev, picker) {
        $(this).val(picker.startDate.format('DD-MM-YYYY') + ' to ' + picker.endDate.format('DD-MM-YYYY'));
    });

    $('#dateRange').on('cancel.daterangepicker', function(ev, picker) {
        $(this).val('');
    });
});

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
    const status = $('#filterStatus').val();
    const dateRange = $('#dateRange').val();

    if (userId) params.append('user_id', userId);
    if (departmentId) params.append('department_id', departmentId);
    if (designationId) params.append('designation_id', designationId);
    if (orderId) params.append('order_id', orderId);
    if (status) params.append('status', status);

    if (dateRange) {
        const dates = dateRange.split(' to ');
        if (dates.length === 2) {
            // Convert DD-MM-YYYY to YYYY-MM-DD
            const fromDate = moment(dates[0], 'DD-MM-YYYY').format('YYYY-MM-DD');
            const toDate = moment(dates[1], 'DD-MM-YYYY').format('YYYY-MM-DD');
            params.append('date_from', fromDate);
            params.append('date_to', toDate);
        }
    }

    window.location.href = '{{ route("daily-work.team") }}?' + params.toString();
}

// Clear Filters
function clearFilters() {
    window.location.href = '{{ route("daily-work.team") }}';
}
</script>
@endsection
