<?php $__env->startSection('title', 'Verify email address'); ?>
<?php $__env->startSection('content'); ?>

<div class="w-full max-w-md mx-auto">
    
    <?php if(session('status') || session('message')): ?>
        <div class="mb-6 flex items-start gap-3 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 animate-slide-up">
            <i class="fa-solid fa-circle-check text-emerald-400 mt-0.5 flex-shrink-0"></i>
            <p class="text-sm text-emerald-300"><?php echo e(session('status') ?? session('message')); ?></p>
        </div>
    <?php endif; ?>

    <div class="bg-surface-raised border border-surface-border rounded-2xl p-8 sm:p-10 text-center animate-slide-up">

        <div class="w-16 h-16 mx-auto rounded-full flex items-center justify-center mb-6" style="background:rgba(5,150,105,0.12)">
            <i class="fa-solid fa-envelope text-primary text-2xl"></i>
        </div>

        <h1 class="font-display font-extrabold text-2xl text-content-primary tracking-tight">Verify Your Email</h1>
        <p class="text-content-secondary text-sm mt-3 mb-8">We've sent a verification link to your email.<br>Follow the link inside to activate your account.</p>

        <form method="POST" action="<?php echo e(route('verification.send')); ?>" class="mb-3">
            <?php echo csrf_field(); ?>
            <p class="text-sm text-content-secondary mb-3">Didn't receive the email?</p>
            <button type="submit"
                class="w-full bg-primary hover:bg-primary-dark text-white font-display font-bold rounded-xl py-3.5 transition-colors flex items-center justify-center gap-2 cursor-pointer border-0 mb-3">
                <i class="fa-solid fa-rotate-right"></i>
                <span>Resend Verification Email</span>
            </button>
        </form>

        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit"
                class="w-full border border-surface-border text-content-secondary hover:text-content-primary hover:border-surface-border-light font-medium rounded-xl py-3 transition-colors flex items-center justify-center gap-2 cursor-pointer bg-transparent">
                <i class="fa-solid fa-arrow-right-from-bracket text-sm"></i>
                <span>Log Out</span>
            </button>
        </form>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\auth\verify-email.blade.php ENDPATH**/ ?>