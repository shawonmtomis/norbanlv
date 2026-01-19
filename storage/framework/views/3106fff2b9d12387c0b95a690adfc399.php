<div class="modal fade" id="newChatUserAddToGroupModal" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Add user to this group</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body chat-user-filter-group">
                <input type="text" class="form-control nchat-user-filter" placeholder="Search name">
                <div id="newChatUserListForAddToGroup"></div>
            </div>
            <div class="modal-footer">
                <div class="flex-grow-1">
                    <div class="d-flex nchat-new-selected-users mb-2"></div>
                    <div class="d-flex flex-wrap gap-2">
                        <div id="confirmAddUserToGroupError" class="text-danger"></div>
                        <div class="ms-auto">
                            <button type="button" data-url="<?php echo e(route('nchat.add.user.to.group')); ?>" id="confirmAddUserToGroup" class="btn btn-primary add-user-confirm-btn" disabled>Start</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="nchatGroupInfoModal" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Group Info</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body"></div>
        </div>
    </div>
</div>


<?php /**PATH C:\wamp64\www\norbanlv\resources\views/nchat/component/nchat-add-user-to-group-modal.blade.php ENDPATH**/ ?>