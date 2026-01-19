
<?php if(!(isset($isChatPage) && $isChatPage)): ?>
    <?php echo $__env->make('nchat.popup.nchat-popup', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php endif; ?>

<?php echo $__env->make('nchat.component.nchat-new-user-list-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php echo $__env->make('nchat.component.nchat-forward-user-list-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php echo $__env->make('nchat.component.nchat-add-user-to-group-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php echo $__env->make('nchat.component.chat-history.message-action-dropdown', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


<div id="nchatImageGallery" class="nchat-gallery d-none">
    <span class="nchat-gallery-close">&times;</span>
    <span class="nchat-gallery-prev">&#10094;</span>
    <img class="nchat-gallery-image" src="">
    <span class="nchat-gallery-next">&#10095;</span>
</div>


<div class="controls">

</div>



<?php $__env->startPush('script'); ?>
    <?php echo app('Illuminate\Foundation\Vite')('public/plugins/summernote/summernote-lite.js'); ?>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\wamp64\www\norbanlv\resources\views/nchat/nchat-global.blade.php ENDPATH**/ ?>