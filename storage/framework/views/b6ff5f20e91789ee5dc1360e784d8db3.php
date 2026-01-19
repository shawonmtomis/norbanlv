<?php if(isset($users) && is_countable($users) && count($users) > 0): ?>
<ul class="list-group list-group-flush">
    <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <li class="list-group-item nchat-user-item p-0">
            <label class="d-flex align-items-center gap-2 nchat-new-user py-2">
                <span>
                    <img src="<?php echo e($user->photo ? asset('storage/' . Auth::user()->photo) : '/images/users/user-2.jpg'); ?>" alt="user-image" class="nchat-avatar">
                </span>
                <div class="nchat-user-info">
                    <div class="nchat-user-name"><?php echo e($user->full_name); ?></div>

                </div>
                <input type="checkbox" name="nchat_new_user" value="<?php echo e($user->id); ?>" data-user-name="<?php echo e($user->full_name); ?>" class="ms-auto nchat-new-user-selector">
            </label>
        </li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</ul>
<?php endif; ?>
<?php /**PATH C:\wamp64\www\norbanlv\resources\views/nchat/component/nchat-new-user-list.blade.php ENDPATH**/ ?>