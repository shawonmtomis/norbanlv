<div class="nchat-card">

    <div class="nchat-aside">
        <div class="nchat-aside-header">
            <?php echo $__env->make('nchat.component.nchat-filter-user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <div class="nchat-aside-body">
            <?php echo $__env->make('nchat.component.nchat-contact-list', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <div class="nchat-inside-footer"></div>
    </div>

    <div class="nchat-body">
        <?php echo $__env->make('nchat.component.chat-history.chat-history', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
</div>
<?php /**PATH C:\wamp64\www\norbanlv\resources\views/nchat/component/nchat-card.blade.php ENDPATH**/ ?>