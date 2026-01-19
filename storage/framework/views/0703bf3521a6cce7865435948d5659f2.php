<!DOCTYPE html>
<html lang="en" <?php echo $__env->yieldContent('html_attribute'); ?>>

<head>

    <meta charset="utf-8">
    <title><?php echo e($title); ?> | Norban Group Limited</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Norban Group Limited Admin Dashboard Template">
    <meta name="keywords" content="Norban Group Limited, Marketing Summary, Yarn Import Export Management, ERP Integration,Knitwear Manufacturing">
    <meta name="author" content="Norban Group Limited">

    <!-- App favicon -->
    <link rel="shortcut icon" href="/images/favicon.ico">        

    <?php echo $__env->make('layouts.partials/head-css', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

</head>

<body <?php echo $__env->yieldContent('body_attribute'); ?>>

    <?php echo $__env->yieldContent('content'); ?>

    <?php echo $__env->make('layouts.partials/footer-scripts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

</body>

</html><?php /**PATH C:\wamp64\www\norbanlv\resources\views/layouts/base.blade.php ENDPATH**/ ?>