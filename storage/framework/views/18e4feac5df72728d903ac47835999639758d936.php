<?php $__env->startSection('title', __('Unauthorized')); ?>
<?php $__env->startSection('code', '401'); ?>
<?php $__env->startSection('message', __('You need to be authenticated to access this resource. Please log in and try again.')); ?>

<?php $__env->startSection('icon'); ?>
<i class="fa-solid fa-lock" style="color:#6e8efb"></i>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('errors::minimal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\errors\401.blade.php ENDPATH**/ ?>