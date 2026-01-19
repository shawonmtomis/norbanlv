<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Tabler Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
<style>
    .ti {
        width: 1em;
        height: 1em;
        fill: currentColor;
    }
</style>

<?php echo app('Illuminate\Foundation\Vite')('resources/scss/app.scss'); ?>
<?php echo app('Illuminate\Foundation\Vite')('public/plugins/summernote/summernote-lite.css'); ?>
<?php echo $__env->yieldContent('css'); ?>
<?php echo $__env->yieldPushContent('css'); ?>
<?php echo app('Illuminate\Foundation\Vite')('public/css/global.css'); ?>
<?php echo app('Illuminate\Foundation\Vite')('public/css/nchat.css'); ?>

<?php echo app('Illuminate\Foundation\Vite')('resources/js/config.js'); ?>
<?php /**PATH C:\wamp64\www\norbanlv\resources\views/layouts/partials/head-css.blade.php ENDPATH**/ ?>