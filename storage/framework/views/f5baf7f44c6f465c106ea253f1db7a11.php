

<?php $__env->startSection('css'); ?>
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('layouts.partials/page-title', ['subtitle' => 'Reports', 'title' => 'Daily Work Report'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="card-title">
                            Daily Work Report - <?php echo e(request()->date ? \Carbon\Carbon::parse(request()->date)->format('d M Y') : \Carbon\Carbon::today()->format('d M Y')); ?>

                        </h4>
                    </div>
                    <div class="col-auto">
                        <a href="<?php echo e(route('daily-work.reports.index')); ?>" class="btn btn-sm btn-secondary">
                            <i class="ti ti-arrow-left me-1"></i>Back to Reports
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <?php if($works->isEmpty()): ?>
                    <div class="text-center py-5">
                        <i class="ti ti-clipboard-off display-3 text-muted"></i>
                        <h4 class="mt-3">No Work Entries Found</h4>
                        <p class="text-muted">No work entries found for this date.</p>
                    </div>
                <?php else: ?>
                    <!-- Summary Stats -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Total Entries</h5>
                                    <h3><?php echo e($works->count()); ?></h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Approved</h5>
                                    <h3><?php echo e($works->where('status', 'approved')->count()); ?></h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Pending</h5>
                                    <h3><?php echo e($works->where('status', 'completed')->count()); ?></h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Total Hours</h5>
                                    <h3><?php echo e(round($works->where('status', 'approved')->sum('total_minutes') / 60, 1)); ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Work Entries Table -->
                    <div class="table-responsive">
                        <table class="table table-striped dt-responsive nowrap w-100" id="daily-report-table">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Department</th>
                                    <th>Designation</th>
                                    <th>Order</th>
                                    <th>Description</th>
                                    <th>Start Time</th>
                                    <th>End Time</th>
                                    <th>Duration</th>
                                    <th>Status</th>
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
                                        <span class="text-muted"><?php echo e($work->user->department->name ?? 'N/A'); ?></span>
                                    </td>
                                    <td>
                                        <span class="text-muted"><?php echo e($work->user->designation->name ?? 'N/A'); ?></span>
                                    </td>
                                    <td><?php echo e($work->order->style_number_name ?? 'N/A'); ?></td>
                                    <td><?php echo e(Str::limit($work->description, 60)); ?></td>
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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    $('#daily-report-table').DataTable({
        responsive: true,
        pageLength: 25,
        order: [[3, 'asc']] // Order by start time
    });
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.vertical', ['title' => 'Daily Work Report'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\norbanlv\resources\views/daily-work/reports/daily.blade.php ENDPATH**/ ?>