<?php $__env->startSection('title', 'Authenticate account'); ?>
<?php $__env->startSection('content'); ?>

<div class="w-full max-w-md mx-auto" x-data="{ recovery: false }">
    
    <?php if($errors->any()): ?>
        <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/20 animate-slide-up">
            <ul class="space-y-1">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="text-sm text-red-300"><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="bg-surface-raised border border-surface-border rounded-2xl p-8 sm:p-10 animate-slide-up">

        <div class="w-16 h-16 mx-auto rounded-full flex items-center justify-center mb-6" style="background:rgba(5,150,105,0.12)">
            <i class="fa-solid fa-shield-halved text-primary text-2xl"></i>
        </div>

        <h1 class="font-display font-extrabold text-2xl text-content-primary text-center tracking-tight">2-Step Verification</h1>

        <p class="text-content-secondary text-sm text-center mt-3 mb-8" x-show="!recovery">
            <?php echo e(__('Enter the authentication code from your authenticator app.')); ?>

        </p>
        <p class="text-content-secondary text-sm text-center mt-3 mb-8" x-show="recovery" x-cloak>
            <?php echo e(__('Enter one of your emergency recovery codes.')); ?>

        </p>

        <form method="POST" action="<?php echo e(route('two-factor.login')); ?>" class="space-y-4">
            <?php echo csrf_field(); ?>

            <div x-show="!recovery">
                <div class="relative">
                    <i class="fa-solid fa-mobile-screen-button absolute left-4 top-1/2 -translate-y-1/2 text-content-secondary text-sm pointer-events-none"></i>
                    <input type="text" inputmode="numeric" name="code" autofocus x-ref="code" autocomplete="one-time-code"
                        placeholder="6-digit auth code"
                        class="w-full bg-surface-overlay border border-surface-border rounded-xl pl-11 pr-4 py-3 text-sm text-content-primary placeholder:text-content-tertiary outline-none focus:border-primary transition-colors tracking-widest text-center">
                </div>
            </div>

            <div x-show="recovery" x-cloak>
                <div class="relative">
                    <i class="fa-solid fa-life-ring absolute left-4 top-1/2 -translate-y-1/2 text-content-secondary text-sm pointer-events-none"></i>
                    <input type="text" name="recovery_code" x-ref="recovery_code" autocomplete="one-time-code"
                        placeholder="Recovery code"
                        class="w-full bg-surface-overlay border border-surface-border rounded-xl pl-11 pr-4 py-3 text-sm text-content-primary placeholder:text-content-tertiary outline-none focus:border-primary transition-colors">
                </div>
            </div>

            <div class="text-center">
                <button type="button" x-show="!recovery"
                    x-on:click="recovery = true; $nextTick(() => { $refs.recovery_code.focus() })"
                    class="text-sm text-primary-light hover:text-primary transition-colors bg-transparent border-0 cursor-pointer">
                    <?php echo e(__('Use a recovery code instead')); ?>

                </button>
                <button type="button" x-show="recovery" x-cloak
                    x-on:click="recovery = false; $nextTick(() => { $refs.code.focus() })"
                    class="text-sm text-primary-light hover:text-primary transition-colors bg-transparent border-0 cursor-pointer">
                    <?php echo e(__('Use an authentication code instead')); ?>

                </button>
            </div>

            <button type="submit"
                class="w-full bg-primary hover:bg-primary-dark text-white font-display font-bold rounded-xl py-3.5 transition-colors flex items-center justify-center gap-2 cursor-pointer border-0">
                <i class="fa-solid fa-shield-check"></i>
                <span>Verify & Sign In</span>
            </button>
        </form>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\auth\two-factor-challenge.blade.php ENDPATH**/ ?>