<?php $__env->startSection('title', __('Not Found')); ?>
<?php $__env->startSection('code', '404'); ?>
<?php $__env->startSection('message', __('The page you\'re looking for doesn\'t exist or has been moved. Check the URL or head back home.')); ?>

<?php $__env->startSection('icon'); ?>
<i class="fa-solid fa-magnifying-glass" style="color:#f5c542"></i>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('errors::minimal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/bitonomy/public_html/resources/views/errors/404.blade.php ENDPATH**/ ?>