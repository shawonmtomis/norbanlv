<?php if(isset($pinedMessage) && $pinedMessage): ?>
<div class="pined-message <?php echo e(isset($active) && $active ? 'active': ''); ?>" data-message-id="<?php echo e($pinedMessage->id); ?>">
    <i class="bi bi-pin-fill fs-5 me-2"></i> <?php echo $pinedMessage->message ? nl2br(\Illuminate\Support\Str::limit($pinedMessage->message, 60)) : ($pinedMessage->attachments && $pinedMessage->attachments[0] ? $pinedMessage->attachments[0]->file_name : ''); ?>

</div>
<?php endif; ?>
<?php /**PATH C:\wamp64\www\norbanlv\resources\views/nchat/component/chat-history/pined-message.blade.php ENDPATH**/ ?>