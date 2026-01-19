

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('layouts.partials/page-title', ['subtitle' => 'Work Management', 'title' => 'Daily Work Reports'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="ti ti-calendar-event me-2"></i>Daily Report
                </h5>
            </div>
            <div class="card-body">
                <p class="text-muted">View work entries for a specific date</p>
                <form method="GET" action="<?php echo e(route('daily-work.reports.daily')); ?>">
                    <div class="mb-3">
                        <label class="form-label">Select Date</label>
                        <input type="date" name="date" class="form-control" value="<?php echo e(today()->format('Y-m-d')); ?>" required>
                    </div>
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="ti ti-file-report me-1"></i>Generate Report
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="ti ti-calendar me-2"></i>Monthly Report
                </h5>
            </div>
            <div class="card-body">
                <p class="text-muted">View work summary for a specific month</p>
                <form method="GET" action="<?php echo e(route('daily-work.reports.monthly')); ?>">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Year</label>
                            <select name="year" class="form-select" required>
                                <?php for($i = 2020; $i <= date('Y') + 1; $i++): ?>
                                    <option value="<?php echo e($i); ?>" <?php echo e($i == date('Y') ? 'selected' : ''); ?>><?php echo e($i); ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Month</label>
                            <select name="month" class="form-select" required>
                                <?php for($i = 1; $i <= 12; $i++): ?>
                                    <option value="<?php echo e($i); ?>" <?php echo e($i == date('n') ? 'selected' : ''); ?>><?php echo e(date('F', mktime(0, 0, 0, $i, 1))); ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="ti ti-file-report me-1"></i>Generate Report
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="ti ti-user me-2"></i>User-wise Report
                </h5>
            </div>
            <div class="card-body">
                <p class="text-muted">View work entries for a specific user</p>
                <form method="GET" action="<?php echo e(route('daily-work.reports.user')); ?>">
                    <div class="mb-3">
                        <label class="form-label">Select User</label>
                        <select name="user_id" class="form-select" required>
                            <option value="">Choose User</option>
                            <?php $__currentLoopData = \App\Models\User::where('is_active', true)->orderBy('name')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($user->id); ?>"><?php echo e($user->name); ?> <?php if($user->emp_id): ?>(<?php echo e($user->emp_id); ?>)<?php endif; ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date From</label>
                            <input type="date" name="date_from" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date To</label>
                            <input type="date" name="date_to" class="form-control">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="ti ti-file-report me-1"></i>Generate Report
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="ti ti-package me-2"></i>Order-wise Report
                </h5>
            </div>
            <div class="card-body">
                <p class="text-muted">View work entries for a specific order</p>
                <form method="GET" action="<?php echo e(route('daily-work.reports.order')); ?>">
                    <div class="mb-3">
                        <label class="form-label">Select Order</label>
                        <select name="order_id" class="form-select" required>
                            <option value="">Choose Order</option>
                            <?php $__currentLoopData = \App\Models\OrderMaster::whereNotNull('style_number_name')->orderBy('style_number_name')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($order->id); ?>"><?php echo e($order->style_number_name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date From</label>
                            <input type="date" name="date_from" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date To</label>
                            <input type="date" name="date_to" class="form-control">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="ti ti-file-report me-1"></i>Generate Report
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.vertical', ['title' => 'Daily Work Reports'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\norbanlv\resources\views/daily-work/reports/index.blade.php ENDPATH**/ ?>