<!DOCTYPE html>
<html <?php echo $__env->yieldContent('html_attribute'); ?>>

<head>
    <?php echo $__env->make('layouts.partials/title-meta', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php echo $__env->make('layouts.partials/head-css', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body>

    <!-- Begin page -->
    <div class="wrapper">

        <?php echo $__env->make('layouts.partials/menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <!-- ============================================================== -->
        <!-- Start Main Content -->
        <!-- ============================================================== -->

        <div class="content-page">

            <div class="container-fluid">

                <?php echo $__env->yieldContent('content'); ?>

            </div>

            <?php echo $__env->make('layouts.partials/footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        </div>

        <?php echo $__env->make('layouts.partials/customizer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


    </div>


    <?php echo $__env->make('nchat.nchat-global', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


    <div class="global-preloader"><div class="loader"></div></div>
    <script>
        window.authUserId = <?php echo json_encode(auth()->id(), 15, 512) ?>;
        window.chatJsonListUrl = '<?php echo e(route('nchat.json.chat.list')); ?>';
    </script>

    <?php echo $__env->make('layouts.partials/footer-scripts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo app('Illuminate\Foundation\Vite')('public/js/pages/nchat.js'); ?>
</body>
</html>
<?php /**PATH C:\wamp64\www\norbanlv\resources\views/layouts/vertical.blade.php ENDPATH**/ ?>