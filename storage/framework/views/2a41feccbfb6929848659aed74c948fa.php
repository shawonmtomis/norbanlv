<?php if(isset($openedChat) && $openedChat): ?>
    <?php $historyMessages = $openedChat->messages ?>
    <?php if(is_countable($historyMessages) && count($historyMessages) > 0): ?>
        <?php $__currentLoopData = $historyMessages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $historyMessageItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php echo $__env->make('nchat.component.chat-history.message', ['chat' => $openedChat, 'message' => $historyMessageItem], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php else: ?>
    <div class="h-100 d-flex flex-column justify-content-end align-items-start">
        <div class="bg-white p-3 rounded mb-2">
            <p class="m-0 text-muted">👍 <?php echo e($openedChat->created_by == auth()->user()->id ? "You started this chat" : $openedChat->createdBy->full_name . ' Started the chat'); ?></p>
        </div>
    </div>
    <?php endif; ?>
<?php endif; ?>
<?php /**PATH C:\wamp64\www\norbanlv\resources\views/nchat/component/chat-history/chat-history-body.blade.php ENDPATH**/ ?>