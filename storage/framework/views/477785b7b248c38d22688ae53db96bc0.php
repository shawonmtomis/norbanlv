

<?php $__env->startSection('content'); ?>

<?php echo $__env->make('layouts.partials/page-title', ['subtitle' => 'Users', 'title' => 'User Details'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col">
                        <h4 class="card-title">User Information</h4>
                    </div>
                    <div class="col-auto">
                        <a href="<?php echo e(route('users.edit', $user)); ?>" class="btn btn-primary">
                            <i class="ti ti-edit me-1"></i>Edit
                        </a>
                        <a href="<?php echo e(route('users.index')); ?>" class="btn btn-secondary">
                            <i class="ti ti-arrow-left me-1"></i>Back to List
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="200">Photo:</th>
                                <td>
                                    <img src="<?php echo e($user->photo_url); ?>" alt="<?php echo e($user->full_name); ?>" class="rounded" style="width:150px;height:150px;object-fit:cover;">
                                </td>
                            </tr>
                            <tr>
                                <th width="200">Employee ID:</th>
                                <td><?php echo e($user->emp_id); ?></td>
                            </tr>
                            <tr>
                                <th>Full Name:</th>
                                <td><?php echo e($user->full_name); ?></td>
                            </tr>
                            <tr>
                                <th>Username:</th>
                                <td><?php echo e($user->username); ?></td>
                            </tr>
                            <tr>
                                <th>Email:</th>
                                <td><?php echo e($user->email); ?></td>
                            </tr>
                            <tr>
                                <th>Phone:</th>
                                <td><?php echo e($user->phone ?? '-'); ?></td>
                            </tr>
                            <tr>
                                <th>Address:</th>
                                <td><?php echo e($user->address ?? '-'); ?></td>
                            </tr>
                            <tr>
                                <th>Status:</th>
                                <td>
                                    <span class="badge <?php echo e($user->is_active ? 'bg-success' : 'bg-danger'); ?>">
                                        <?php echo e($user->is_active ? 'Active' : 'Inactive'); ?>

                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="200">Factory:</th>
                                <td>
                                    <?php if($user->factory): ?>
                                        <a href="<?php echo e(route('system.factories.show', $user->factory)); ?>">
                                            <?php echo e($user->factory->name); ?>

                                        </a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Location:</th>
                                <td>
                                    <?php if($user->location): ?>
                                        <a href="<?php echo e(route('system.locations.show', $user->location)); ?>">
                                            <?php echo e($user->location->name); ?>

                                        </a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Department:</th>
                                <td>
                                    <?php if($user->department): ?>
                                        <a href="<?php echo e(route('system.departments.show', $user->department)); ?>">
                                            <?php echo e($user->department->name); ?>

                                        </a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Designation:</th>
                                <td>
                                    <?php if($user->designation): ?>
                                        <a href="<?php echo e(route('system.designations.show', $user->designation)); ?>">
                                            <?php echo e($user->designation->name); ?>

                                        </a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Created At:</th>
                                <td><?php echo e($user->created_at->format('d M Y, h:i A')); ?></td>
                            </tr>
                            <tr>
                                <th>Updated At:</th>
                                <td><?php echo e($user->updated_at->format('d M Y, h:i A')); ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Roles & Permissions</h5>
            </div>
            <div class="card-body">
                <h6>Assigned Roles (<?php echo e($user->roles->count()); ?>)</h6>
                <?php if($user->roles->count() > 0): ?>
                <div class="row">
                    <?php $__currentLoopData = $user->roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-md-3">
                        <div class="card mb-2">
                            <div class="card-body py-2">
                                <strong><?php echo e($role->name); ?></strong>
                                <?php if($role->description): ?>
                                    <br><small class="text-muted"><?php echo e($role->description); ?></small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <?php else: ?>
                <p class="text-muted">No roles assigned to this user.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.vertical', ['title' => 'User Details'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\norbanlv\resources\views/users/show.blade.php ENDPATH**/ ?>