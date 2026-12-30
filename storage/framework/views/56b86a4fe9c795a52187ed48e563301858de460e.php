<?php $__env->startSection('title', 'Confirm your password'); ?>
<?php $__env->startSection('content'); ?>

<div class="w-full max-w-md mx-auto">
    <div class="bg-surface-raised border border-surface-border rounded-2xl p-8 sm:p-10 animate-slide-up">

        <div class="w-16 h-16 mx-auto rounded-full flex items-center justify-center mb-6" style="background:rgba(5,150,105,0.12)">
            <i class="fa-solid fa-lock text-primary text-2xl"></i>
        </div>

        <h1 class="font-display font-extrabold text-2xl text-content-primary text-center tracking-tight">Confirm Password</h1>
        <p class="text-content-secondary text-sm text-center mt-3 mb-8">This is a secure area. Please confirm your password before continuing.</p>

        
        <?php if($errors->any()): ?>
            <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/20">
                <ul class="space-y-1">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="text-sm text-red-300"><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('password.confirm')); ?>" class="space-y-4">
            <?php echo csrf_field(); ?>

            <div>
                <div x-data="{ show: false }" class="relative">
                    <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-content-secondary text-sm pointer-events-none"></i>
                    <input :type="show ? 'text' : 'password'" name="password" required autocomplete="current-password" autofocus
                        placeholder="Your password"
                        class="w-full bg-surface-overlay border border-surface-border rounded-xl pl-11 pr-11 py-3 text-sm text-content-primary placeholder:text-content-tertiary outline-none focus:border-primary transition-colors">
                    <button type="button" @click="show = !show"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-content-secondary hover:text-content-primary p-1 bg-transparent border-0 cursor-pointer transition-colors">
                        <i :class="show ? 'fa-solid fa-eye' : 'fa-solid fa-eye-slash'" class="text-sm"></i>
                    </button>
                </div>
            </div>

            <button type="submit"
                class="w-full bg-primary hover:bg-primary-dark text-white font-display font-bold rounded-xl py-3.5 transition-colors flex items-center justify-center gap-2 cursor-pointer border-0">
                <i class="fa-solid fa-check"></i>
                <span>Confirm</span>
            </button>
        </form>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\auth\confirm-password.blade.php ENDPATH**/ ?>