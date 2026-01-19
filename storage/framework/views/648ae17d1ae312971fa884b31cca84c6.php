<div class="nchat-group-details">

    <div class="text-center mb-4">
        <div>
            <div class="w-100px mx-auto my-3">
                <form action="<?php echo e(route('nchat.update.chat.info.image', [$chatGroupInfo->id])); ?>" method="post" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div class="ratio ratio-1x1">
                        <label class="rounded-circle border bg-light d-flex flex-column justify-content-center align-items-center file-preview-area <?php echo e($chatGroupInfo->chat_group_image_path ? 'uploaded': ''); ?>">
                            <input type="file" name="chat_group_image" accept="image/*" class="file-selector-input upload-chat-image">
                            <div class="file-preview-area-icons">
                                <i class="bi bi-cloud-upload"></i> Image
                            </div>
                            <img src="<?php echo e(asset('storage/'.$chatGroupInfo->chat_group_image_path)); ?>" class="file-preview-area-image" alt="Preview image">
                        </label>
                    </div>
                </form>
            </div>
            <div class="text-center mt-1">
                <h4 class="fw-normal nchat-group-name"><?php echo e($chatGroupInfo->chat_name); ?></h4>
            </div>
        </div>

        <div class="d-flex justify-content-center gap-3 py-3">
            <div>
                <a href="#" data-bs-toggle="collapse" data-bs-target="#groupInfoUpdateNameCollapsible" class="text-primary fs-4 px-1"><i class="ti ti-edit me-1"></i> <?php echo e($chatGroupInfo->chat_name == '' ? 'Add': 'Edit'); ?> Group Name</a>
            </div>
            <div>
                <a href="#" data-chat-id="<?php echo e($chatGroupInfo->id); ?>" data-url="<?php echo e(route('nchat.users')); ?>" class="text-secondary fs-4 px-1 add-nchat-group-user"><i class="bi bi-person-fill-add me-1"></i> Add User</a>
            </div>
        </div>

        <div class="collapse" id="groupInfoUpdateNameCollapsible">
            <div class="py-2">
                <form action="<?php echo e(route('nchat.update.chat.name')); ?>" method="post" class="nchat-update-chat-info">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="chat_id" value="<?php echo e($chatGroupInfo->id); ?>">
                    <div class="input-group mb-3">
                        <input type="text" value="<?php echo e($chatGroupInfo->chat_name); ?>" class="form-control" name="chat_name" placeholder="Enter group name">
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                    <span class="nchat-name-form-error"></span>
                </form>
            </div>
        </div>

        <span>Created By: <?php echo e($chatGroupInfo->createdBy->full_name); ?></span>
    </div>

    <div class="mb-4">
        <h5 class="fw-normal mb-4"><?php echo e(count($chatGroupInfo->users)); ?> Members</h5>
        <ul class="list-unstyled">
            <?php $__currentLoopData = $chatGroupInfo->users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $groupInfoChatUser): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="d-flex gap-2 align-items-center mb-3">
                    <div class="nchat-avatar-group">
                        <?php if($groupInfoChatUser->user->photo): ?>
                            <img src="<?php echo e(asset('storage/' . $groupInfoChatUser->user->photo)); ?>" alt="user-image" class="nchat-avatar nchat-avatar-md">
                        <?php else: ?>
                            <span class="nchat-avatar nchat-avatar-md"><?php echo e(ucfirst(substr($groupInfoChatUser->user->full_name, 0, 1))); ?></span>
                        <?php endif; ?>
                        <span class="nchat-online-status"></span>
                    </div>
                    <div>
                        <div><?php echo e($groupInfoChatUser->user->full_name); ?></div>
                        <span class="text-muted-dark text-nowrap fs-small"><?php echo e($groupInfoChatUser->user->designation ? 'Title: '. $groupInfoChatUser->user->designation->name: ''); ?></span>
                        <span class="text-muted-dark text-nowrap fs-small"><?php echo e($groupInfoChatUser->user->department ? ' Dept: '. $groupInfoChatUser->user->department->name : ''); ?></span>
                    </div>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>

</div>
<?php /**PATH C:\wamp64\www\norbanlv\resources\views/nchat/component/nchat-group-info.blade.php ENDPATH**/ ?>