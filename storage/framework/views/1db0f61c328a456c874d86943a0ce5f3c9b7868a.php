<?php $__env->startSection('title', __('Service Unavailable')); ?>
<?php $__env->startSection('code', '503'); ?>
<?php $__env->startSection('message', __('We\'re currently performing maintenance. We\'ll be back shortly — thanks for your patience.')); ?>

<?php $__env->startSection('icon'); ?>
<i class="fa-solid fa-screwdriver-wrench" style="color:#6e8efb"></i>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('errors::minimal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\errors\503.blade.php ENDPATH**/ ?>