<?php if(isset($message) && $message): ?>
<?php $messageChat = isset($chat) ? $chat : $message->chat ?>

<div class="nchat-message <?php echo e($message->is_read ? 'message-read': ''); ?> <?php echo e($message->user_id == auth()->user()->id ? 'outgoing': ''); ?>" data-message-id="<?php echo e($message->id); ?>">
    <div class="nchat-message-content">
        <div class="emoji-reaction-group align-self-center px-2">
            <a href="javascript:void(0)" data-bs-toggle="dropdown" class="message-emoji-btn"><i class="bi bi-emoji-smile"></i></a>
            <div class="dropdown-menu">
                <div class="reaction-row">
                    <?php $__currentLoopData = emojiList(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emoji): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span class="message-reaction-btn" data-message-id="<?php echo e($message->id); ?>" data-reaction="<?php echo e($emoji); ?>"><?php echo e($emoji); ?></span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>

        <div class="nchat-message-content-body">
            <?php if(is_countable($message->replyToAttachments) && count($message->replyToAttachments) > 0): ?>
                <div class="replied-attachments-list mb-2">
                    <?php if($message->replyToAttachments[0]->user): ?>
                        <div class="fw-bold fs-6 text-primary"><?php echo e($message->replyToAttachments[0]->user->id == auth()->user()->id ? 'You' : $message->replyToAttachments[0]->user->full_name); ?></div>
                    <?php endif; ?>
                    <?php $__currentLoopData = $message->replyToAttachments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $replyToAttachmentItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if(Str::startsWith($replyToAttachmentItem->attachment->mime_type, 'image/')): ?>
                            <div data-reply-to-attachment-id="<?php echo e($replyToAttachmentItem->attachment->id); ?>" class="replied-attachment-item d-inline-block w-100px mb-1">
                                <img src="<?php echo e(route('nchat.attachment.show', $replyToAttachmentItem->attachment->id)); ?>" loading="lazy" class="img-thumbnail">
                            </div>
                        <?php else: ?>
                            <div data-reply-to-attachment-id="<?php echo e($replyToAttachmentItem->attachment->id); ?>" class="mb-1 text-muted replied-attachment-item nchat-message-file">
                                <?php echo e($replyToAttachmentItem->attachment->file_name); ?>

                            </div>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>


            <?php if($message->replyToMessage): ?>
                <a href="#" data-reply-to-message-id="<?php echo e($message->reply_to_message_id); ?>" class="reply-to-message-content-text">
                    <div class="fw-bold fs-6 text-primary"><?php echo e($message->replyToMessage->user->full_name); ?></div>
                    <?php if($message->replyToMessage && !empty($message->replyToMessage->message)): ?>
                        <?php echo nl2br($message->replyToMessage->message); ?>

                    <?php else: ?>

                    <?php endif; ?>
                    <?php echo implode(', ', $message->replyToMessage->attachments->pluck('file_name')->toArray()); ?>

                </a>
            <?php endif; ?>

            <div>
                <?php if($messageChat->is_group): ?>
                    <div class="fw-bold fs-6 text-primary"><?php echo e($message->user->full_name); ?></div>
                <?php endif; ?>
                <div class="nchat-message-text">
                    <?php echo nl2br($message->message); ?>

                </div>
            </div>


            <div class="nchat-message-attachment">
                <?php $__currentLoopData = $message->attachments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attachment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if(Str::startsWith($attachment->mime_type, 'image/')): ?>
                        <div class="nchat-attachment-item mt-2" data-attachment-id="<?php echo e($attachment->id); ?>">
                            <input type="checkbox" value="<?php echo e($attachment->id); ?>" data-attachment-id="<?php echo e($attachment->id); ?>" class="attachment-selector-input me-2">
                            <div>
                                <img src="<?php echo e(route('nchat.attachment.show', $attachment->id)); ?>?v=<?php echo e($attachment->updated_at->timestamp); ?>" data-attachment-id="<?php echo e($attachment->id); ?>" loading="lazy" data-attachment-name="<?php echo e($attachment->file_name); ?>" class="nchat-message-image nchat-attachment-file">
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="nchat-attachment-item mt-2" data-attachment-id="<?php echo e($attachment->id); ?>">
                            <input type="checkbox" value="<?php echo e($attachment->id); ?>" data-attachment-id="<?php echo e($attachment->id); ?>" class="attachment-selector-input me-2">
                            <div>
                                <a href="<?php echo e(route('nchat.attachment.show', $attachment->id)); ?>?v=<?php echo e($attachment->updated_at->timestamp); ?>" data-attachment-id="<?php echo e($attachment->id); ?>" data-attachment-name="<?php echo e($attachment->file_name); ?>" class="nchat-message-file nchat-attachment-file">
                                    Download <?php echo e($attachment->file_name); ?>

                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <time class="nchat-message-time"><?php echo e(\Illuminate\Support\Carbon::parse($message->created_at)->format('d M h:i A')); ?></time>
                <?php if($message->user_id == auth()->user()->id): ?>
                    <?php if($messageChat->is_group): ?>
                        <a href="javascript:void(0)" data-url="<?php echo e(route('nchat.message.read.by', [$message->id])); ?>" class="nchat-message-read-status check-read-by"><i class="bi bi-check-all"></i></a>
                    <?php else: ?>
                        <span class="nchat-message-read-status"><i class="bi bi-check-all"></i></span>
                    <?php endif; ?>
                <?php endif; ?>
                <div class="nchat-message-reactions">
                    <?php $__currentLoopData = $message->reactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span class="message-reacted" data-user-id="<?php echo e($reaction->user_id); ?>" title="<?php echo e($reaction->user->name); ?>"><?php echo e($reaction->reaction); ?></span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <?php if($message->forwardedFrom): ?>
                <div class="message-forwarded">
                    <small class="fst-italic"><i class="bi bi-arrow-90deg-right"></i> Forwarded</small>
                </div>
            <?php endif; ?>
        </div>
    </div>


    <div class="nchat-message-info ">
        <div class="dropdown">
            <button class="btn btn-sm" data-bs-toggle="dropdown" data-bs-boundary="scrollParent" type="button" data-message-id="<?php echo e($message->id); ?>">
                <i class="ti ti-dots"></i>
            </button>
            <div class="dropdown-menu shadow p-2">
                <?php if($message->user_id == auth()->user()->id && $message->created_at > \Carbon\Carbon::now()->subMinute(10)): ?>
                    <a href="javascript:void(0)" data-url="<?php echo e(route('nchat.edit.message', $message->id)); ?>" data-expire-at="<?php echo e(\Carbon\Carbon::parse($message->created_at)->addMinute(10)->toIso8601String()); ?>" data-countdown class="dropdown-item px-2 edit-message auto-expire"><i class="bi bi-pencil-square text-primary fs-4 me-1"></i> Edit</a>
                    <a href="javascript:void(0)" data-url="<?php echo e(route('nchat.delete.message', $message->id)); ?>" data-expire-at="<?php echo e(\Carbon\Carbon::parse($message->created_at)->addMinute(10)->toIso8601String()); ?>" data-countdown class="dropdown-item px-2 delete-message auto-expire"><i class="bi bi-trash text-primary fs-4 me-1"></i> Delete</a>
                <?php endif; ?>
                <a href="javascript:void(0)" data-message-id="<?php echo e($message->id); ?>" class="dropdown-item px-2 reply-message"><i class="bi bi-reply text-primary fs-4 me-1"></i> Reply</a>
                <a href="javascript:void(0)" data-message-id="<?php echo e($message->id); ?>"  data-url="<?php echo e(route('nchat.users.for.forward.message', [$message->id])); ?>"  class="dropdown-item px-2 forward-message"><i class="bi bi-arrow-90deg-right text-primary fs-4 me-1"></i> Forward to</a>
                <?php if($message->pinedMessage): ?>
                    <a href="javascript:void(0)" data-url="<?php echo e(route('nchat.toggle.message.pin', $message->id)); ?>" data-message-id="<?php echo e($message->id); ?>" class="dropdown-item px-2 toggle-message-pin pined">Unpin message</a>
                <?php else: ?>
                    <a href="javascript:void(0)" data-url="<?php echo e(route('nchat.toggle.message.pin', $message->id)); ?>" data-message-id="<?php echo e($message->id); ?>" class="dropdown-item px-2 toggle-message-pin">Pin message</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
<?php /**PATH C:\wamp64\www\norbanlv\resources\views/nchat/component/chat-history/message.blade.php ENDPATH**/ ?>