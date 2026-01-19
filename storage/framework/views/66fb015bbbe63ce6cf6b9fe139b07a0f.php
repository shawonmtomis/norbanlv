<?php if(isset($openedChat) && $openedChat): ?>
    <?php
        $openedChatGroupUsers = $openedChat->is_group ? $openedChat->users->pluck('user') : collect([]);
    ?>

    <div class="nchat-history" data-chat-id="<?php echo e($openedChat->id); ?>" data-chat-type="<?php echo e($openedChat->type); ?>">
        <div class="nchat-history-header position-relative">
            <?php echo $__env->make('nchat.component.chat-history.chat-history-header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <div class="pined-messages-group <?php echo e(count($openedChat->pinedMessages) == 0 ? 'collapsed': ''); ?>">
            <div class="pined-message-list flex-grow-1 min-w-0">
                <?php if(is_countable($openedChat->pinedMessages) && count($openedChat->pinedMessages) > 0): ?>
                    <?php $__currentLoopData = $openedChat->pinedMessages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $pinedMessage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php echo $__env->make('nchat.component.chat-history.pined-message', ['pinedMessage' => $pinedMessage, 'active' => $key == (count($openedChat->pinedMessages) - 1)], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            </div>
            <div class="pined-message-action-group align-self-center">
                <span class="pined-message-counter" data-count="<?php echo e(count($openedChat->pinedMessages)); ?>"><?php echo e(count($openedChat->pinedMessages)); ?></span>
            </div>
        </div>

        <div class="nchat-history-body">
            <?php echo $__env->make('nchat.component.chat-history.chat-history-body', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>

        <div class="nchat-history-footer">
            <?php echo $__env->make('nchat.component.chat-history.chat-history-footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>


    </div>
<?php else: ?>
    <div class="nchat-history">
        <div class="h-100 d-flex flex-column justify-content-center align-items-center">
            <div class="text-center">
                <h3>Welcome to Norban Chat</h3>
                <p>Select a message or start <a href="javascript:void(0)" data-url="<?php echo e(route('nchat.users')); ?>" class="start-new-chat" data-bs-toggle="tooltip" title="New chat">new chat</a></p>
            </div>
        </div>
    </div>
<?php endif; ?>
<div class="preloader"><div class="loader"></div></div>


<?php /**PATH C:\wamp64\www\norbanlv\resources\views/nchat/component/chat-history/chat-history.blade.php ENDPATH**/ ?>