<?php $__env->startSection('title', __('Too Many Requests')); ?>
<?php $__env->startSection('code', '429'); ?>
<?php $__env->startSection('message', __('You\'ve made too many requests. Please wait a moment and try again.')); ?>

<?php $__env->startSection('icon'); ?>
<i class="fa-solid fa-hand" style="color:#f5c542"></i>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('errors::minimal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\errors\429.blade.php ENDPATH**/ ?>