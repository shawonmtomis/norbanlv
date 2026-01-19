<ul class="nchat-contact-list">
    <?php if(isset($chats) && is_countable($chats) && count($chats) > 0): ?>
        <?php $__currentLoopData = $chats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php echo $__env->make('nchat.component.nchat-contact', ['chat' => $chat, 'allowCheckBoxSelector' => isset($allowCheckBoxSelector) ? $allowCheckBoxSelector : false], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
</ul>


<?php /**PATH C:\wamp64\www\norbanlv\resources\views/nchat/component/nchat-contact-list.blade.php ENDPATH**/ ?>