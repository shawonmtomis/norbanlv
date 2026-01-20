@extends('layouts.vertical', ['title' => 'Daily Work'])

@section('css')
@endsection

@section('content')
@include('layouts.partials/page-title', ['subtitle' => 'Work Management', 'title' => 'Daily Work List'])

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="card-title">My Daily Work</h4>
                    </div>
                    <div class="col-auto">
                        @can('create', App\Models\DailyWork::class)
                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#createWorkModal">
                                <i class="ti ti-plus me-1"></i>Create Work
                            </button>
                        @endcan
                    </div>
                </div>
            </div>
            <div class="card-body">
                <!-- Filter Section -->
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label class="form-label">Order</label>
                        <select class="form-select form-select-sm select2-single" id="filterOrder">
                            <option value="">All Orders</option>
                            @foreach($orders as $order)
                                <option value="{{ $order->id }}">{{ $order->style_number_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Status</label>
                        <select class="form-select form-select-sm select2-single" id="filterStatus">
                            <option value="">All Status</option>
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
{{--                    <div class="col-md-2">--}}
{{--                        <label class="form-label">Date From</label>--}}
{{--                        <input type="date" class="form-control" id="filterDateFrom">--}}
{{--                    </div>--}}
{{--                    <div class="col-md-2">--}}
{{--                        <label class="form-label">Date To</label>--}}
{{--                        <input type="date" class="form-control" id="filterDateTo">--}}
{{--                    </div>--}}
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
                    <table class="table table-striped dt-responsive nowrap w-100" id="daily-works-table">
                        <thead>
                            <tr>
                                <th>Order</th>
                                <th>Work Description</th>
                                <th>Start Time/Date</th>
                                <th>End Time/Date</th>
                                <th>Duration</th>
                                <th>Status</th>
                                <th>Approved By</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($works as $work)
                            <tr id="work-row-{{ $work->id }}">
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
                                <td>
                                    <div class="btn-group" role="group">
                                        @can('finish', $work)
                                            <button type="button" class="btn btn-sm btn-success" onclick="finishWork({{ $work->id }})" title="Finish Work">
                                                <i class="ti ti-check"></i>
                                            </button>
                                        @endcan

                                        @can('update', $work)
                                            <button type="button" class="btn btn-sm btn-primary" onclick="editWork({{ $work->id }})" title="Edit">
                                                <i class="ti ti-edit"></i>
                                            </button>
                                        @endcan

                                        @can('delete', $work)
                                            <button type="button" class="btn btn-sm btn-danger" onclick="deleteWork({{ $work->id }})" title="Delete">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        @endcan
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

<!-- Create Work Modal -->
@can('create', App\Models\DailyWork::class)
<div class="modal fade" id="createWorkModal" tabindex="-1" aria-labelledby="createWorkModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-semibold" id="createWorkModalLabel">Daily Work Entry</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="createWorkForm">
                @csrf
                <div class="modal-body px-4 py-4">
                    @can('createForOthers', App\Models\DailyWork::class)
                        <div class="mb-3">
                            <label for="user_id" class="form-label">User <span class="text-danger">*</span></label>
                            <select class="form-select" id="user_id" name="user_id" required>
                                <option value="">-- Select User --</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ $user->id == auth()->id() ? 'selected' : '' }}>
                                        {{ $user->name }} @if($user->emp_id)({{ $user->emp_id }})@endif
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-info">This field is only visible to managers or admins.</small>
                            <div class="invalid-feedback"></div>
                        </div>
                    @else
                        <input type="hidden" name="user_id" value="{{ auth()->id() }}">
                    @endcan

                    <div class="mb-3">
                        <label for="order_id" class="form-label">Order <span class="text-danger">*</span></label>
                        <select class="form-select select2-single" id="order_id" name="order_id" required>
                            <option value="">-- Select Order --</option>
                            @foreach($orders as $order)
                                <option value="{{ $order->id }}">{{ $order->style_number_name }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="work_date" class="form-label">Start Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="work_date" name="work_date" value="{{ today()->format('Y-m-d') }}" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="start_time" class="form-label">Start Time <span class="text-danger">*</span></label>
                                <input type="time" class="form-control" id="start_time" name="start_time" value="{{ now()->format('H:i') }}" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Work Description <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="description" name="description" rows="4" placeholder="Describe the work done..." required></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
                <div class="modal-footer border-top px-4 py-3">
                    <button type="button" class="btn btn-sm btn-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary px-4" id="saveWorkBtn">
                        Save Work Entry
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endcan

<!-- Edit Work Modal -->
<div class="modal fade" id="editWorkModal" tabindex="-1" aria-labelledby="editWorkModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editWorkModalLabel">Edit Daily Work Entry</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editWorkForm">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit_work_id" name="work_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_order_id" class="form-label">Order <span class="text-danger">*</span></label>
                        <select class="form-select select2-single" id="edit_order_id" name="order_id" required>
                            <option value="">Select Order</option>
                            @foreach($orders as $order)
                                <option value="{{ $order->id }}">{{ $order->style_number_name }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="mb-3">
                        <label for="edit_work_date" class="form-label">Work Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="edit_work_date" name="work_date" required>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="mb-3">
                        <label for="edit_description" class="form-label">Work Description <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="edit_description" name="description" rows="4" required></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="ti ti-edit me-1"></i>Update Work Entry
                    </button>
                </div>
            </form>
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
@push('css')
    @vite(['public/plugins/select2/select2.min.css', 'public/plugins/select2/select2-bootstrap-5-theme.min.css', 'public/plugins/datatables/datatables.css', 'node_modules/daterangepicker/daterangepicker.css'])
@endpush
@section('script')
    <script type="text/javascript" src="{{asset('plugins/datatables/datatables.js')}}"></script>
    @vite(['public/plugins/select2/select2.min.js'])
    @vite(['public/js/select2-config.js'])
    @vite(['resources/js/pages/form-date-range-picker.js'])
    <script>
    $(document).ready(function() {
    // Initialize DataTables
    let table = new DataTable('#daily-works-table', {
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

    // Initialize Select2
    // $('#order_id, #edit_order_id').select2({
    //     theme: 'bootstrap-5',
    //     placeholder: 'Select Order',
    //     allowClear: true,
    //     dropdownParent: function() {
    //         return $(this).closest('.modal-body');
    //     }
    // });

    @can('createForOthers', App\Models\DailyWork::class)
    $('#user_id').select2({
        theme: 'bootstrap-5',
        placeholder: 'Select User',
        allowClear: true,
        dropdownParent: $('#createWorkModal')
    });
    @endcan

    // Modal debugging and forced close
    $('#createWorkModal').on('shown.bs.modal', function () {
        console.log('📖 Create modal opened');
    });

    $('#createWorkModal').on('hidden.bs.modal', function () {
        console.log('📕 Create modal closed - clearing form');
        $('#createWorkForm')[0].reset();
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').text('');
        $('#order_id, #user_id').val(null).trigger('change');
    });

    // Create Work Form Submit
    $('#createWorkForm').on('submit', function(e) {
        e.preventDefault();

        // Clear previous errors
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').text('');

        const formData = new FormData(this);
        const submitBtn = $('#saveWorkBtn');
        const originalText = submitBtn.text();

        // Debug: Log form data
        console.log('Form data being sent:');
        for (let [key, value] of formData.entries()) {
            console.log(key + ': ' + value);
        }

        submitBtn.prop('disabled', true).html('<i class="spinner-border spinner-border-sm me-1"></i>Saving...');

        $.ajax({
            url: '{{ route("daily-work.store") }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json'
            },
            success: function(response) {
                console.log('✅ Server Response:', response);

                if (response.success) {
                    console.log('✅ Save successful - immediately reloading...');

                    // 1. Reset button immediately
                    submitBtn.prop('disabled', false).text(originalText);

                    // 2. Close modal with multiple methods
                    try {
                        // Try jQuery method first
                        $('#createWorkModal').modal('hide');
                    } catch (e) {
                        console.log('jQuery modal failed, trying Bootstrap native...');
                        // Try Bootstrap native method
                        const modalElement = document.getElementById('createWorkModal');
                        if (modalElement && bootstrap.Modal) {
                            const modal = bootstrap.Modal.getInstance(modalElement) || new bootstrap.Modal(modalElement);
                            modal.hide();
                        }
                    }

                    // 3. Reset form
                    $('#createWorkForm')[0].reset();

                    // 4. Show SweetAlert success message
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: 'Work information has been saved successfully.',
                        showConfirmButton: false,
                        timer: 2000
                    });

                    // 5. Reload page after alert
                    setTimeout(function() {
                        window.location.reload(true);
                    }, 2100);

                } else {
                    submitBtn.prop('disabled', false).text(originalText);
                    alert('❌ Error: ' + (response.message || 'Some problem occurred!'));
                }
            },
            error: function(xhr) {
                console.log('❌ AJAX Error:', xhr);
                submitBtn.prop('disabled', false).text(originalText);

                const errors = xhr.responseJSON?.errors || {};

                // Show validation errors
                Object.keys(errors).forEach(field => {
                    $(`[name="${field}"]`).addClass('is-invalid');
                    $(`[name="${field}"]`).siblings('.invalid-feedback').text(errors[field][0]);
                });

                if (Object.keys(errors).length === 0) {
                    const errorMsg = xhr.responseJSON?.message || 'Server error occurred!';
                    alert('❌ Error: ' + errorMsg);
                }
            },
            complete: function() {
                // Always ensure button is enabled
                setTimeout(function() {
                    submitBtn.prop('disabled', false).text(originalText);
                }, 100);
            }
        });
    });

    // Edit Work Form Submit
    $('#editWorkForm').on('submit', function(e) {
        e.preventDefault();

        const workId = $('#edit_work_id').val();
        const formData = new FormData(this);
        const submitBtn = $(this).find('button[type="submit"]');

        submitBtn.prop('disabled', true).html('<i class="spinner-border spinner-border-sm me-1"></i>Updating...');

        $.ajax({
            url: `/daily-work/${workId}`,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    $('#editWorkModal').modal('hide');

                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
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
                const errors = xhr.responseJSON?.errors || {};

                // Clear previous errors
                $('.is-invalid').removeClass('is-invalid');
                $('.invalid-feedback').text('');

                // Show validation errors
                Object.keys(errors).forEach(field => {
                    $(`#edit_${field}`).addClass('is-invalid');
                    $(`#edit_${field}`).siblings('.invalid-feedback').text(errors[field][0]);
                });

                if (Object.keys(errors).length === 0) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: xhr.responseJSON?.message || 'Something went wrong!'
                    });
                }
            },
            complete: function() {
                submitBtn.prop('disabled', false).html('<i class="ti ti-edit me-1"></i>Update Work Entry');
            }
        });
    });

    // Clear form validation on modal close
    $('.modal').on('hidden.bs.modal', function () {
        $(this).find('form')[0].reset();
        $(this).find('.is-invalid').removeClass('is-invalid');
        $(this).find('.invalid-feedback').text('');
        $(this).find('select').val(null).trigger('change');
    });

    // Debug functions (you can test these in browser console)
    window.testModalClose = function() {
        console.log('Testing modal close...');
        try {
            $('#createWorkModal').modal('hide');
            console.log('✅ jQuery modal close successful');
        } catch (e) {
            console.log('jQuery failed, trying Bootstrap native...');
            const modalElement = document.getElementById('createWorkModal');
            if (modalElement && bootstrap.Modal) {
                const modal = bootstrap.Modal.getInstance(modalElement) || new bootstrap.Modal(modalElement);
                modal.hide();
                console.log('✅ Bootstrap native modal close successful');
            } else {
                console.log('❌ Both modal methods failed');
            }
        }
    };

    window.testPageReload = function() {
        console.log('🔄 Testing page reload...');
        window.location.reload(true);
    };

    window.testLibraries = function() {
        console.log('📚 Checking libraries:');
        console.log('jQuery:', typeof jQuery !== 'undefined' ? '✅' : '❌');
        console.log('Bootstrap:', typeof bootstrap !== 'undefined' ? '✅' : '❌');
        console.log('Modal function:', typeof $.fn.modal !== 'undefined' ? '✅' : '❌');
    };

    // Auto-check libraries on load
    window.testLibraries();

    console.log('🚀 Debug functions: testModalClose(), testPageReload(), testLibraries()');

    // Function to show full description in modal
    window.showFullDescription = function(description) {
        // Use Bootstrap modal directly
        $('#fullDescription').html(description.replace(/\n/g, '<br>'));
        $('#descriptionModal').modal('show');
    };

    console.log('📖 Description viewer loaded (SweetAlert + Modal fallback)');
});

// Finish Work
    function finishWork(workId) {
        Swal.fire({
            title: 'Finish Work?',
            text: 'This will mark the work as completed and submit for approval.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#198754',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, finish it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/daily-work/${workId}/finish`,
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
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

    // Edit Work
    function editWork(workId) {
        $.ajax({
            url: `/daily-work/${workId}/show`,
            method: 'GET',
            success: function(work) {
                $('#edit_work_id').val(work.id);
                $('#edit_order_id').val(work.order_id).trigger('change');
                $('#edit_work_date').val(work.work_date);
                $('#edit_description').val(work.description);

                $('#editWorkModal').modal('show');
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to load work details!'
                });
            }
        });
    }

    // Delete Work
    function deleteWork(workId) {
        Swal.fire({
            title: 'Delete Work?',
            text: 'This action cannot be undone!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/daily-work/${workId}`,
                    method: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                $(`#work-row-${workId}`).fadeOut(() => {
                                    $(`#work-row-${workId}`).remove();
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
        $('#fullDescription').text(description);
        $('#descriptionModal').modal('show');
    }

    // Apply Filters
    function applyFilters() {
        const params = new URLSearchParams();

        const orderId = $('#filterOrder').val();
        const status = $('#filterStatus').val();
        // const dateFrom = $('#filterDateFrom').val();
        // const dateTo = $('#filterDateTo').val();
        const dateRange = $('#dateRange').val();

        if (orderId) params.append('order_id', orderId);
        if (status) params.append('status', status);
        // if (dateFrom) params.append('date_from', dateFrom);
        // if (dateTo) params.append('date_to', dateTo);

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

        window.location.href = '{{ route("daily-work.index") }}?' + params.toString();
    }

    // Clear Filters
    function clearFilters() {
        window.location.href = '{{ route("daily-work.index") }}';
    }
</script>
@endsection
