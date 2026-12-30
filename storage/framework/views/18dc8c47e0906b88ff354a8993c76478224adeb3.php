<?php $__env->startSection('title', __('Page Expired')); ?>
<?php $__env->startSection('code', '419'); ?>
<?php $__env->startSection('message', __('Your session has expired. Please refresh the page and try again.')); ?>

<?php $__env->startSection('icon'); ?>
<i class="fa-regular fa-clock" style="color:#f5c542"></i>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('errors::minimal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/bitonomy/public_html/resources/views/errors/419.blade.php ENDPATH**/ ?>