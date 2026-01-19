<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('layouts.partials/page-title', ['title' => 'Chat', 'subtitle' => 'Messaging'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php echo $__env->make('nchat.component.nchat-card', ['chats' => $chats], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.vertical', ['title' => 'Chat'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\norbanlv\resources\views/nchat/index.blade.php ENDPATH**/ ?>