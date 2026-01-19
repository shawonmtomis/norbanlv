<div class="modal fade" id="forwardChatMessageUserModal" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Forward Message to</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body chat-user-filter-group">
                <input type="text" class="form-control nchat-user-filter" placeholder="Search name">
                <h5 class="mt-3">Recent Chats</h5>
                <div id="forwardMessageChatList"></div>

                <h5 class="mt-4">Other User</h5>
                <div id="forwardMessageUserList" class="px-2"></div>
            </div>
            <div class="modal-footer">
                <div class="flex-grow-1"></div>
                <div>
                    <button type="button" data-url="<?php echo e(route('nchat.forward.message')); ?>" id="confirmForwardChatMessageUser" class="btn btn-primary add-user-confirm-btn" disabled>Start</button>
                    <div id="forwardChatMessageUserError"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\wamp64\www\norbanlv\resources\views/nchat/component/nchat-forward-user-list-modal.blade.php ENDPATH**/ ?>