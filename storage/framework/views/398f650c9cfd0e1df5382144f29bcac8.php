

<?php $__env->startSection('css'); ?>
<!-- DataTables CSS -->
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/css/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('layouts.partials/page-title', ['subtitle' => 'Work Management', 'title' => 'Work Approvals'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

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
                            <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($user->id); ?>"><?php echo e($user->name); ?> <?php if($user->emp_id): ?>(<?php echo e($user->emp_id); ?>)<?php endif; ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Department</label>
                        <select class="form-select" id="filterDepartment">
                            <option value="">All Departments</option>
                            <?php $__currentLoopData = \App\Models\System\Department::where('is_active', true)->orderBy('name')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($department->id); ?>"><?php echo e($department->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Designation</label>
                        <select class="form-select" id="filterDesignation">
                            <option value="">All Designations</option>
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

                <?php if($works->isEmpty()): ?>
                    <div class="text-center py-5">
                        <i class="ti ti-clipboard-check display-3 text-muted"></i>
                        <h4 class="mt-3">No Pending Approvals</h4>
                        <p class="text-muted">All work entries have been processed.</p>
                    </div>
                <?php else: ?>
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
                                <?php $__currentLoopData = $works; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $work): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr id="work-row-<?php echo e($work->id); ?>">
                                    <td>
                                        <div>
                                            <span class="fw-semibold"><?php echo e($work->user->name); ?></span>
                                            <?php if($work->user->emp_id): ?>
                                                <br><small class="text-muted">(<?php echo e($work->user->emp_id); ?>)</small>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="text-muted"><?php echo e($work->user->department->name ?? 'N/A'); ?></span>
                                    </td>
                                    <td>
                                        <span class="text-muted"><?php echo e($work->user->designation->name ?? 'N/A'); ?></span>
                                    </td>
                                    <td>
                                        <span class="fw-semibold text-primary"><?php echo e($work->order->style_number_name ?? 'N/A'); ?></span>
                                    </td>
                                    <td>
                                        <div style="max-width: 250px;">
                                            <?php echo e(Str::limit($work->description, 60)); ?>

                                            <?php if(strlen($work->description) > 60): ?>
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
                                        <div class="btn-group" role="group">
                                            <?php if(auth()->user()->hasPermission('daily-work.approve')): ?>
                                                <button type="button" class="btn btn-sm btn-success" onclick="approveWork(<?php echo e($work->id); ?>)" title="Approve">
                                                    <i class="ti ti-check"></i> Approve
                                                </button>
                                                <button type="button" class="btn btn-sm btn-danger" onclick="rejectWork(<?php echo e($work->id); ?>)" title="Reject">
                                                    <i class="ti ti-x"></i> Reject
                                                </button>
                                            <?php else: ?>
                                                <span class="text-muted">No Permission</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
                    _token: '<?php echo e(csrf_token()); ?>'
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
                    _token: '<?php echo e(csrf_token()); ?>'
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
    
    window.location.href = '<?php echo e(route("daily-work.approvals")); ?>?' + params.toString();
}

// Clear Filters
function clearFilters() {
    window.location.href = '<?php echo e(route("daily-work.approvals")); ?>';
}
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.vertical', ['title' => 'Work Approvals'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\norbanlv\resources\views/daily-work/approvals.blade.php ENDPATH**/ ?>