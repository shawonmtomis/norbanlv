<?php if(isset($openedChat) && $openedChat): ?>
    <div class="d-flex justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center">
            <?php if($openedChat->is_group): ?>
                <div class="nchat-avatar-group">
                    <?php if($openedChat->chat_group_image_path): ?>
                        <img src="<?php echo e(asset('storage/'.$openedChat->chat_group_image_path)); ?>" alt="Avatar" class="nchat-avatar nchat-avatar-md">
                    <?php else: ?>
                        <span class="nchat-avatar nchat-avatar-md">
                            <i class="bi bi-people fs-3"></i>
                        </span>
                    <?php endif; ?>
                </div>
                <div class="px-3 min-w-0">
                    <h5 class="nchat-contact-name">
                        <?php echo e($openedChat->chat_name ??  'Group Chat'); ?>

                    </h5>
                    <div>
                        <small <?php if(is_countable($openedChatGroupUsers) && count($openedChatGroupUsers) > 0): ?> title="<?php echo e(implode(', ', $openedChatGroupUsers->pluck('full_name')->toArray())); ?>" <?php endif; ?>>Total <span class="nchat-group-user-count"><?php echo e(count($openedChatGroupUsers)); ?></span>  Participant</small>
                    </div>
                </div>
            <?php else: ?>
                <?php $singleChatReceiverUser = $openedChat->singleChatReceiver ? $openedChat->singleChatReceiver->user : null ?>
                <?php if($singleChatReceiverUser): ?>
                    <div class="nchat-avatar-group">
                        <?php if($singleChatReceiverUser->photo): ?>
                            <img src="<?php echo e(asset('storage/' . $singleChatReceiverUser->photo)); ?>" alt="user-image" class="nchat-avatar nchat-avatar-md">
                        <?php else: ?>
                            <span class="nchat-avatar nchat-avatar-md"><?php echo e(ucfirst(substr($singleChatReceiverUser->full_name, 0, 1))); ?></span>
                        <?php endif; ?>
                            <span class="nchat-online-status <?php echo e($singleChatReceiverUser->is_online ? 'online': 'offline'); ?>"></span>
                    </div>
                    <div class="min-w-0 px-3">
                        <h5 class="nchat-contact-name"><?php echo e($singleChatReceiverUser->full_name); ?></h5>
                        <span class="text-muted-dark text-nowrap fs-small"><?php echo e($singleChatReceiverUser->designation ? 'Title: '. $singleChatReceiverUser->designation->name: ''); ?></span>
                        <span class="text-muted-dark text-nowrap fs-small"><?php echo e($singleChatReceiverUser->department ? ' Dept: '. $singleChatReceiverUser->department->name : ''); ?></span>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
        <div class="d-flex align-items-center gap-2 align-self-start">
            <div>
                <div class="dropdown">
                    <a href="#" data-bs-toggle="dropdown" data-bs-auto-close="false" class="text-primary fs-4"><i class="bi bi-search fw-bold"></i></a>
                    <div class="dropdown-menu dropdown-menu-end min-w-280">
                        <div class="px-2 py-1">
                            <div class="input-group input-group-sm chat-filter-group">
                                <input type="search" name="chat_history_filter" placeholder="Search message..." data-target=".nchat-history-body" data-filterable-content=".nchat-message" class="form-control form-control-sm rounded nchat-message-filter">
                                
                                <button type="reset" class="btn btn-sm border-0 reset-filter"><i class="bi bi-x-lg fw-bold"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php if($openedChat->is_group): ?>
            <div>
                <div class="dropdown">
                    <a href="#" data-bs-toggle="dropdown" class="text-primary px-1 fs-4"><i class="bi bi-three-dots-vertical"></i></a>
                    <div class="dropdown-menu dropdown-menu-end min-w-280 p-2">
                        <a href="#" data-url="<?php echo e(route('nchat.group.info', $openedChat->id)); ?>" class="dropdown-item py-2 nchat-group-info fs-5"><i class="bi bi-info-square me-2"></i> Group Info</a>
                        <a href="#" data-chat-id="<?php echo e($openedChat->id); ?>" data-url="<?php echo e(route('nchat.users')); ?>" class="dropdown-item py-2 add-nchat-group-user fs-5"><i class="bi bi-person-fill-add me-2"></i> Add Group User</a>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <div>
                <button type="button" data-chat-id="<?php echo e($openedChat->id); ?>" data-chat-type="<?php echo e($openedChat->type); ?>" class="nchat-chat-closer"><i class="bi bi-x-lg"></i></button>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php /**PATH C:\wamp64\www\norbanlv\resources\views/nchat/component/chat-history/chat-history-header.blade.php ENDPATH**/ ?>