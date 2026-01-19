

<?php $__env->startSection('content'); ?>

<?php echo $__env->make('layouts.partials/page-title', ['subtitle' => 'Access Control', 'title' => 'Edit Role'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="card">
    <div class="card-body">
        <form action="<?php echo e(route('roles.update', $role)); ?>" method="post">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Role Name *</label>
                        <input type="text" name="name" value="<?php echo e(old('name', $role->name)); ?>" 
                               class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                  rows="2"><?php echo e(old('description', $role->description)); ?></textarea>
                        <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="mb-3">
                        <label class="form-label">Permissions</label>
                        <div class="card">
                            <div class="card-body">
                                <?php
                                    $groupedPermissions = $permissions->groupBy(function($permission) {
                                        return explode('.', $permission->name)[0];
                                    });
                                ?>

                                <?php $__currentLoopData = $groupedPermissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $module => $modulePermissions): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h6 class="text-primary mb-0">
                                            <strong><?php echo e(ucfirst(str_replace('_', ' ', $module))); ?></strong>
                                            <span class="badge bg-secondary ms-2"><?php echo e($modulePermissions->count()); ?></span>
                                        </h6>
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input select-all-module" 
                                                   id="select_all_<?php echo e($module); ?>" 
                                                   data-module="<?php echo e($module); ?>">
                                            <label class="form-check-label" for="select_all_<?php echo e($module); ?>">
                                                <small>Select All</small>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <?php $__currentLoopData = $modulePermissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="col-md-3">
                                            <div class="form-check mb-2">
                                                <input type="checkbox" class="form-check-input module-permission" 
                                                       name="permissions[]" value="<?php echo e($permission->id); ?>" 
                                                       id="perm_<?php echo e($permission->id); ?>"
                                                       data-module="<?php echo e($module); ?>"
                                                       <?php echo e(in_array($permission->id, old('permissions', $role->permissions->pluck('id')->toArray())) ? 'checked' : ''); ?>>
                                                <label class="form-check-label" for="perm_<?php echo e($permission->id); ?>">
                                                    <strong><?php echo e(ucfirst(explode('.', $permission->name)[1])); ?></strong>
                                                    <?php if($permission->description): ?>
                                                        <br><small class="text-muted"><?php echo e($permission->description); ?></small>
                                                    <?php endif; ?>
                                                </label>
                                            </div>
                                        </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                    <hr>
                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Update Role</button>
                <a href="<?php echo e(route('roles.index')); ?>" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
$(document).ready(function() {
    // Select all permissions for a module
    $('.select-all-module').on('change', function() {
        var module = $(this).data('module');
        var isChecked = $(this).is(':checked');
        $('.module-permission[data-module="' + module + '"]').prop('checked', isChecked);
    });

    // Update "Select All" checkbox if all permissions are manually selected/deselected
    $('.module-permission').on('change', function() {
        var module = $(this).data('module');
        var totalPermissions = $('.module-permission[data-module="' + module + '"]').length;
        var checkedPermissions = $('.module-permission[data-module="' + module + '"]:checked').length;
        $('#select_all_' + module).prop('checked', totalPermissions === checkedPermissions);
    });

    // Initialize "Select All" checkboxes on page load
    $('.select-all-module').each(function() {
        var module = $(this).data('module');
        var totalPermissions = $('.module-permission[data-module="' + module + '"]').length;
        var checkedPermissions = $('.module-permission[data-module="' + module + '"]:checked').length;
        $(this).prop('checked', totalPermissions === checkedPermissions);
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.vertical', ['title' => 'Edit Role'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\norbanlv\resources\views/roles/edit.blade.php ENDPATH**/ ?>