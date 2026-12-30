

<?php $__env->startSection('preheader'); ?>Update on your loan application@endsection

<?php $__env->startSection('greeting'); ?>Dear <?php echo e($loan->user->name); ?>,<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<h2 style="margin: 0 0 16px; font-size: 20px; font-weight: 700; color: #ffffff;">Loan Application Rejected</h2>

<p style="margin: 0 0 16px; font-size: 15px; line-height: 1.6; color: #aaaaaa;">
    We regret to inform you that your loan application has been <span style="color: #ff4560; font-weight: 600;">rejected</span>.
</p>

<p style="margin: 0; font-size: 15px; line-height: 1.6; color: #aaaaaa;">
    If you have any questions, please feel free to contact us.
</p>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('signoff'); ?> 
Thank you for using our services
<?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\emails\loan_rejected.blade.php ENDPATH**/ ?>