

<?php $__env->startSection('css'); ?>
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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('layouts.partials/page-title', ['subtitle' => 'Work Management', 'title' => 'Team Daily Work'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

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
                        <select class="form-select" id="filterUser">
                            <option value="">All Users</option>
                            <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($user->id); ?>"><?php echo e($user->name); ?> <?php if($user->emp_id): ?>(<?php echo e($user->emp_id); ?>)<?php endif; ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">Department</label>
                        <select class="form-select" id="filterDepartment">
                            <option value="">All</option>
                            <?php $__currentLoopData = \App\Models\System\Department::where('is_active', true)->orderBy('name')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($department->id); ?>"><?php echo e($department->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">Designation</label>
                        <select class="form-select" id="filterDesignation">
                            <option value="">All</option>
                            <?php $__currentLoopData = \App\Models\System\Designation::where('is_active', true)->orderBy('name')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $designation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($designation->id); ?>"><?php echo e($designation->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Order</label>
                        <select class="form-select" id="filterOrder">
                            <option value="">All Orders</option>
                            <?php $__currentLoopData = \App\Models\OrderMaster::whereNotNull('style_number_name')->orderBy('style_number_name')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($order->id); ?>"><?php echo e($order->style_number_name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">Status</label>
                        <select class="form-select" id="filterStatus">
                            <option value="">All</option>
                            <option value="working">Working</option>
                            <option value="completed">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Date Range</label>
                        <input type="text" class="form-control" id="dateRange" placeholder="Select date range" readonly>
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
                            <?php $__currentLoopData = $works; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $work): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td>
                                    <div>
                                        <span class="fw-semibold"><?php echo e($work->user->name); ?></span>
                                        <?php if($work->user->emp_id): ?>
                                            <br><small class="text-muted">(<?php echo e($work->user->emp_id); ?>)</small>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-semibold"><?php echo e($work->user->department->name ?? 'N/A'); ?></span>
                                </td>
                                <td>
                                    <span class="fw-semibold"><?php echo e($work->user->designation->name ?? 'N/A'); ?></span>
                                </td>
                                <td>
                                    <span class="fw-semibold text-primary"><?php echo e($work->order->style_number_name ?? 'N/A'); ?></span>
                                </td>
                                <td>
                                    <div style="max-width: 200px;">
                                        <?php echo e(Str::limit($work->description, 50)); ?>

                                        <?php if(strlen($work->description) > 50): ?>
                                            <span class="text-primary ms-2" 
                                                  style="cursor: pointer; text-decoration: underline;"
                                                  onclick="showFullDescription(`<?php echo e(addslashes($work->description)); ?>`)"
                                                  title="View Full Description">
                                                More
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <span class="fw-semibold"><?php echo e($work->start_time->format('g:i A')); ?></span><br>
                                        <small class="text-muted"><?php echo e($work->start_time->format('d-M-Y')); ?></small>
                                    </div>
                                </td>
                                <td>
                                    <?php if($work->end_time): ?>
                                        <div>
                                            <span class="fw-semibold"><?php echo e($work->end_time->format('g:i A')); ?></span><br>
                                            <small class="text-muted"><?php echo e($work->end_time->format('d-M-Y')); ?></small>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($work->total_minutes): ?>
                                        <span class="badge bg-success"><?php echo e($work->formatted_duration); ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $work->status_badge; ?></td>
                                <td>
                                    <?php if($work->approvedBy): ?>
                                        <div>
                                            <span class="fw-semibold"><?php echo e($work->approvedBy->name); ?></span><br>
                                            <small class="text-muted"><?php echo e($work->approved_at->format('d-M-Y g:i A')); ?></small>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
$(document).ready(function() {
    // Initialize DataTables
    $('#team-works-table').DataTable({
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
    $('#filterUser, #filterDepartment, #filterDesignation, #filterOrder, #filterStatus').select2({
        theme: 'bootstrap-5',
        allowClear: true,
        width: '100%'
    });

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
    
    window.location.href = '<?php echo e(route("daily-work.team")); ?>?' + params.toString();
}

// Clear Filters
function clearFilters() {
    window.location.href = '<?php echo e(route("daily-work.team")); ?>';
}
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.vertical', ['title' => 'Team Daily Work'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\norbanlv\resources\views/daily-work/team.blade.php ENDPATH**/ ?>