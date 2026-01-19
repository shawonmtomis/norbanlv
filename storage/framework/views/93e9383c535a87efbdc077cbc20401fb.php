<?php if(isset($chat)): ?>
    <li class="nchat-contact-item <?php echo e($chat->is_group ? 'group': ''); ?> <?php echo e($chat->is_pined ? 'chat-pined': ''); ?>" data-chat-id="<?php echo e($chat->id); ?>">
        <div class="position-relative">
            <?php if($chat->is_group): ?>
                <div class="nchat-contact">
                    <div class="nchat-avatar-group">
                        <?php if($chat->chat_group_image_path): ?>
                            <img src="<?php echo e(asset('storage/'.$chat->chat_group_image_path)); ?>" alt="Avatar" class="nchat-avatar nchat-avatar-md">
                        <?php else: ?>
                            <span class="nchat-avatar nchat-avatar-md">
                                <i class="bi bi-people fs-3"></i>
                            </span>
                        <?php endif; ?>
                        <span class="nchat-online-status"></span>
                    </div>
                    <div class="chat-contact-info flex-grow-1 min-w-0 ps-3">
                        <div class="d-flex justify-content-between mb-05">
                            <h5 class="nchat-contact-name"><?php echo e($chat->chat_name != null && $chat->chat_name != "" ? $chat->chat_name : 'Group Chat'); ?></h5>
                            <?php if($chat->lastMessage): ?>
                                <small class="nchat-contact-time"> <?php echo e(\Carbon\Carbon::parse($chat->lastMessage->created_at)->diffForHumans()); ?></small>
                            <?php endif; ?>
                        </div>
    
                        <div class="d-flex gap-2">
                            <small>Total <span class="nchat-group-user-count"><?php echo e(count($chat->users)); ?></span>  Participant</small>
                            <div class="unread-chat-count ms-auto pe-4" data-unread-count="<?php echo e(count($chat->unreadMessages)); ?>">
                                <?php if(count($chat->unreadMessages) > 0): ?>
                                    <span title="Total unread"><?php echo e(count($chat->unreadMessages)); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="nchat-contact">
                    <div class="nchat-avatar-group">
                        <?php if($chat->singleChatReceiver->user->photo): ?>
                            <img src="<?php echo e(asset('storage/' . $chat->singleChatReceiver->user->photo)); ?>" alt="user-image" class="nchat-avatar nchat-avatar-md">
                        <?php else: ?>
                            <span class="nchat-avatar nchat-avatar-md"><?php echo e(ucfirst(substr($chat->singleChatReceiver->user->full_name, 0, 1))); ?></span>
                        <?php endif; ?>
                        <span class="nchat-online-status <?php echo e($chat->singleChatReceiver->user->is_online ? 'online': 'offline'); ?>"></span>
                    </div>
                    <div class="chat-contact-info flex-grow-1 min-w-0 ps-3">
                        <div class="d-flex justify-content-between mb-05">
                            <h5 class="nchat-contact-name text-ellipsis"><?php echo e($chat->singleChatReceiver->user->full_name); ?></h5>
                        </div>
                        <div class="d-flex gap-2">
                            <?php if($chat->lastMessage): ?>
                                <small class="nchat-contact-time pe-4"> <?php echo e(\Carbon\Carbon::parse($chat->lastMessage->created_at)->diffForHumans()); ?></small>
                            <?php else: ?>
                                <small class="nchat-contact-time pe-4">No message yet</small>
                            <?php endif; ?>
                            <div class="unread-chat-count ms-auto pe-4" data-unread-count="<?php echo e(count($chat->unreadMessages)); ?>">
                                <?php if(count($chat->unreadMessages) > 0): ?>
                                    <span title="Total unread"><?php echo e(count($chat->unreadMessages)); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>

                    </div>
                </div>
            <?php endif; ?>
            <a href="javascript:void(0)" data-url="<?php echo e(route('nchat.open', [$chat->id])); ?>" data-chat-id="<?php echo e($chat->id); ?>" class="nchat-opener nchat-overlay-element"></a>
            <a href="javascript:void(0)" data-url="<?php echo e(route('nchat.toggle.pin', [$chat->id])); ?>" title="<?php echo e($chat->is_pined ? 'Pined' : 'Set pin'); ?>" class="nchat-contact-overlay-btn toggle-chat-pin"><i class="bi bi-pin"></i></a>
        </div>
    </li>
<?php endif; ?>

<?php /**PATH C:\wamp64\www\norbanlv\resources\views/nchat/component/nchat-contact.blade.php ENDPATH**/ ?>