<?php $__env->startSection('title', __('Method Not Allowed')); ?>
<?php $__env->startSection('code', '405'); ?>
<?php $__env->startSection('message', __('This action isn\'t available from a direct link. Please use the form or button on the previous page, then try again.')); ?>

<?php $__env->startSection('icon'); ?>
<i class="fa-solid fa-ban" style="color:#ff4560"></i>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('errors::minimal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/bitonomy/public_html/resources/views/errors/405.blade.php ENDPATH**/ ?>