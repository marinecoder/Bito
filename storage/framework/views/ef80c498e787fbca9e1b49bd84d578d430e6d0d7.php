<?php $__env->startSection('title', __('Forbidden')); ?>
<?php $__env->startSection('code', '403'); ?>
<?php $__env->startSection('message', __($exception->getMessage() ?: 'You don\'t have permission to access this page. Contact support if you believe this is an error.')); ?>

<?php $__env->startSection('icon'); ?>
<i class="fa-solid fa-ban" style="color:#ff4560"></i>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('errors::minimal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\errors\403.blade.php ENDPATH**/ ?>