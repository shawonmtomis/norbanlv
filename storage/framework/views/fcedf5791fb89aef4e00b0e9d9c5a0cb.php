<?php if(isset($chats) && is_countable($chats) && count($chats) > 0): ?>
    <ul class="nchat-contact-list">
        <?php $__currentLoopData = $chats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <li class="nchat-contact-item <?php echo e($chat->is_group ? 'group': ''); ?> <?php echo e($chat->is_pined ? 'chat-pined': ''); ?>" data-chat-id="<?php echo e($chat->id); ?>">
            <div class="position-relative">
                <?php if($chat->is_group): ?>
                    <div class="nchat-contact align-items-center">
                        <div class="nchat-avatar-group">
                            <?php if($chat->chat_group_image_path): ?>
                                <img src="<?php echo e(asset('storage/'.$chat->chat_group_image_path)); ?>" alt="Avatar" class="nchat-avatar nchat-avatar-md">
                            <?php else: ?>
                                <span class="nchat-avatar nchat-avatar-md"><i class="bi bi-people fs-3"></i></span>
                            <?php endif; ?>
                            <span class="nchat-online-status"></span>
                        </div>
                        <div class="nchat-user-info flex-grow-1 min-w-0 ps-3">
                            <div class="d-flex justify-content-between mb-05">
                                <h5 class="nchat-contact-name"><?php echo e($chat->chat_name != null && $chat->chat_name != "" ? $chat->chat_name : 'Group Chat'); ?></h5>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="nchat-contact align-items-center">
                        <div class="nchat-avatar-group">
                            <?php if($chat->singleChatReceiver->user->photo): ?>
                                <img src="<?php echo e(asset('storage/' . $chat->singleChatReceiver->user->photo)); ?>" alt="user-image" class="nchat-avatar nchat-avatar-md">
                            <?php else: ?>
                                <span class="nchat-avatar nchat-avatar-md"><?php echo e(ucfirst(substr($chat->singleChatReceiver->user->full_name, 0, 1))); ?></span>
                            <?php endif; ?>
                            <span class="nchat-online-status <?php echo e($chat->singleChatReceiver->user->is_online ? 'online': 'offline'); ?>"></span>
                        </div>
                        <div class="nchat-user-info flex-grow-1 min-w-0 ps-3">
                            <div class="d-flex justify-content-between mb-05">
                                <h5 class="nchat-contact-name text-ellipsis"><?php echo e($chat->singleChatReceiver->user->full_name); ?></h5>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                <label class="nchat-overlay-element d-flex justify-content-end align-items-center pe-2">
                    <input type="checkbox" name="existing_contact_chat_input" value="<?php echo e($chat->id); ?>" class="nchat-new-contact-selector">
                </label>
            </div>
        </li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
<?php endif; ?>

<?php /**PATH C:\wamp64\www\norbanlv\resources\views/nchat/component/message-forward-contact-list.blade.php ENDPATH**/ ?>