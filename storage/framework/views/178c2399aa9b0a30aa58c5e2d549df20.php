<div class="modal fade" id="messageReadByUserModal" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Message Info</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">

                <h5 class="mb-4 fw-normal">Message read by</h5>

                <?php $__currentLoopData = $message->myMessageReadsBy; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $readBy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="d-flex mb-3">
                        <div class="nchat-avatar-group">
                            <?php if($readBy->user->photo): ?>
                                <img src="<?php echo e(asset('storage/' . $readBy->user->photo)); ?>" alt="user-image" class="nchat-avatar nchat-avatar-md">
                            <?php else: ?>
                                <span class="nchat-avatar nchat-avatar-md"><?php echo e(ucfirst(substr($readBy->user->full_name, 0, 1))); ?></span>
                            <?php endif; ?>
                            <span class="nchat-online-status <?php echo e($readBy->user->is_online ? 'online': 'offline'); ?>"></span>
                        </div>
                        <div class="min-w-0 px-3">
                            <h5 class="nchat-contact-name"><?php echo e($readBy->user->full_name); ?> <span class="text-muted-dark fs-small"><?php echo e($readBy->user->designation ? '('.$readBy->user->designation->name.')' : ''); ?></span></h5>
                            <span><?php echo e(\Carbon\Carbon::parse($readBy->created_at)->format('Y-m-d H:i A')); ?></span>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</div>


<?php /**PATH C:\wamp64\www\norbanlv\resources\views/nchat/component/chat-history/chat-message-read-users-modal.blade.php ENDPATH**/ ?>