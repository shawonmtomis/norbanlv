<!-- jQuery (CDN) - ensure $ is available for plugins and inline scripts -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>

<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Page-level JS stack (for plugins like Select2, SweetAlert2) -->

<!-- App js (Vite bundle) -->
<?php echo app('Illuminate\Foundation\Vite')('resources/js/app.js'); ?>
<?php echo app('Illuminate\Foundation\Vite')('public/js/global.js'); ?>

<?php echo $__env->yieldPushContent('js'); ?>
<!-- Page-level scripts -->
<?php echo $__env->yieldContent('script'); ?>
<?php echo $__env->yieldPushContent('script'); ?>
<?php echo $__env->yieldContent('scripts'); ?>
<?php echo $__env->yieldPushContent('scripts'); ?>
<?php echo $__env->yieldContent('script-bottom'); ?>
<?php /**PATH C:\wamp64\www\norbanlv\resources\views/layouts/partials/footer-scripts.blade.php ENDPATH**/ ?>