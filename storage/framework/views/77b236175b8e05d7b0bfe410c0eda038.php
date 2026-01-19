<div class="modal fade" id="newChatUserModal" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">New Chat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body chat-user-filter-group">
                <input type="text" class="form-control nchat-user-filter" placeholder="Search name">
                <div id="newChatList"></div>
            </div>
            <div class="modal-footer">
                <div class="flex-grow-1">
                    <div class="d-flex nchat-new-selected-users mb-2"></div>
                    <div class="d-flex gap-2">
                        <div class="flex-grow-1">
                            <input type="text" name="chat_name" id="newGroupChatName" class="form-control" placeholder="Enter group chat name" style="display: none">
                        </div>
                        <button type="button" data-url="<?php echo e(route('nchat.start.new.chat')); ?>" id="confirmNewChatBtn" class="btn btn-primary add-user-confirm-btn" disabled>Start</button>
                    </div>
                    <div id="confirmNewChatBtnError"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\wamp64\www\norbanlv\resources\views/nchat/component/nchat-new-user-list-modal.blade.php ENDPATH**/ ?>