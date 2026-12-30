<?php $__env->startSection('title', __('Server Error')); ?>
<?php $__env->startSection('code', '500'); ?>
<?php $__env->startSection('message', __('Something went wrong on our end. Please try refreshing the page or contact support if the problem persists.')); ?>

<?php $__env->startSection('icon'); ?>
<i class="fa-solid fa-triangle-exclamation" style="color:#ff4560"></i>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('errors::minimal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\errors\500.blade.php ENDPATH**/ ?>