<div class="d-flex gap-2 align-items-center">
    <div class="flex-grow-1">
        <input type="search" name="filter_chat_contact" placeholder="Search chat . . ." class="form-control form-control-sm border-primary nchat-contact-filter">
    </div>
    <div>
        <a href="javascript:void(0)" data-url="<?php echo e(route('nchat.users')); ?>" class="fs-3 start-new-chat" data-bs-toggle="tooltip" title="New chat"><i class="ti ti-edit"></i></a>
    </div>
</div>
<div class="d-flex flex-wrap justify-content-center gap-2 mt-1 chat-filter-btn-group">
    <div>
        <a href="javascript:void(0)" data-target-filter="all" class="btn rounded-pill btn-outline-primary px-3 btn-sm chat-filter-btn active">All</a>
    </div>
    <div>
        <a href="javascript:void(0)" data-target-filter="group" class="btn rounded-pill btn-outline-primary btn-sm chat-filter-btn">Group</a>
    </div>
</div>
<?php /**PATH C:\wamp64\www\norbanlv\resources\views/nchat/component/nchat-filter-user.blade.php ENDPATH**/ ?>