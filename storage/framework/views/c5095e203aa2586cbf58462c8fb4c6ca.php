

<?php $__env->startSection('css'); ?>
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('layouts.partials/page-title', ['subtitle' => 'Reports', 'title' => 'Monthly Work Report'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="card-title">
                            Monthly Work Report - <?php echo e(\Carbon\Carbon::create(request()->year, request()->month)->format('F Y')); ?>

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
                        <p class="text-muted">No work entries found for this month.</p>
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
                                    <h5 class="card-title">Total Users</h5>
                                    <h3><?php echo e($works->unique('user_id')->count()); ?></h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Unique Orders</h5>
                                    <h3><?php echo e($works->unique('order_id')->count()); ?></h3>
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

                    <!-- User Summary -->
                    <div class="row mb-4">
                        <div class="col-md-6">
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
                                                    <th>Hours</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $__currentLoopData = $works->groupBy('user_id'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $userId => $userWorks): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td>
                                                        <strong><?php echo e($userWorks->first()->user->name); ?></strong>
                                                        <?php if($userWorks->first()->user->emp_id): ?>
                                                            <br><small class="text-muted">(<?php echo e($userWorks->first()->user->emp_id); ?>)</small>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?php echo e($userWorks->count()); ?></td>
                                                    <td><?php echo e(round($userWorks->where('status', 'approved')->sum('total_minutes') / 60, 1)); ?>h</td>
                                                </tr>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Order-wise Summary</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Order</th>
                                                    <th>Entries</th>
                                                    <th>Hours</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $__currentLoopData = $works->groupBy('order_id'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $orderId => $orderWorks): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td><?php echo e($orderWorks->first()->order->style_number_name ?? 'N/A'); ?></td>
                                                    <td><?php echo e($orderWorks->count()); ?></td>
                                                    <td><?php echo e(round($orderWorks->where('status', 'approved')->sum('total_minutes') / 60, 1)); ?>h</td>
                                                </tr>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Work Entries Table -->
                    <div class="table-responsive">
                        <table class="table table-striped dt-responsive nowrap w-100" id="monthly-report-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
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
                                    <td><?php echo e($work->work_date->format('d-M-Y')); ?></td>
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
    $('#monthly-report-table').DataTable({
        responsive: true,
        pageLength: 25,
        order: [[0, 'desc']] // Order by date desc
    });
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.vertical', ['title' => 'Monthly Work Report'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\norbanlv\resources\views/daily-work/reports/monthly.blade.php ENDPATH**/ ?>