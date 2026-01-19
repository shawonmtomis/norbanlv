<?php if($title): ?>
<div class="page-title-head d-flex align-items-center">
    <div class="flex-grow-1">
        <h4 class="fs-sm text-uppercase fw-bold m-0"><?php echo e($title); ?></h4>
    </div>

    <div class="text-end">
        <ol class="breadcrumb m-0 py-0">
            <li class="breadcrumb-item"><a href="javascript: void(0);">Norban Group</a></li>
            <?php if(isset($subtitle)): ?>
            <li class="breadcrumb-item"><a href="javascript: void(0);"><?php echo e($subtitle); ?></a></li>
            <?php endif; ?>
            <li class="breadcrumb-item active"><?php echo e($title); ?></li>
        </ol>
    </div>
</div>
<?php endif; ?><?php /**PATH C:\wamp64\www\norbanlv\resources\views/layouts/partials/page-title.blade.php ENDPATH**/ ?>