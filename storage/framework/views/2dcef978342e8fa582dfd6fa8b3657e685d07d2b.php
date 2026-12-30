<?php $__env->startSection('title', 'Login account'); ?>
<?php $__env->startSection('content'); ?>

<div class="w-full max-w-md mx-auto">
    <div class="bg-surface-raised border border-surface-border rounded-2xl p-8 sm:p-10 animate-slide-up">

        
        <div class="flex justify-center mb-5">
            <i class="fa-solid fa-right-to-bracket text-primary text-3xl"></i>
        </div>

        <h1 class="font-display font-extrabold text-2xl sm:text-3xl text-content-primary text-center tracking-tight">Welcome back</h1>
        <p class="text-content-secondary text-sm text-center mt-2 mb-8">Log in to your trading account</p>

        
        <?php if(Session::has('status')): ?>
            <div class="mb-6 flex items-start gap-3 p-4 rounded-xl bg-blue-500/10 border border-blue-500/20">
                <i class="fa-solid fa-circle-info text-blue-400 mt-0.5 flex-shrink-0"></i>
                <p class="text-sm text-blue-300"><?php echo e(session('status')); ?></p>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('login')); ?>" class="space-y-4">
            <?php echo csrf_field(); ?>

            
            <div>
                <div class="relative">
                    <i class="fa-solid fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-content-secondary text-sm pointer-events-none"></i>
                    <input type="text" name="email" value="<?php echo e(old('email')); ?>" required
                        placeholder="Email or Username"
                        class="w-full bg-surface-overlay border border-surface-border rounded-xl pl-11 pr-4 py-3 text-sm text-content-primary placeholder:text-content-tertiary outline-none focus:border-primary transition-colors">
                </div>
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1.5 text-xs text-loss"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div x-data="{ show: false }">
                <div class="relative">
                    <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-content-secondary text-sm pointer-events-none"></i>
                    <input :type="show ? 'text' : 'password'" name="password" required
                        placeholder="Password"
                        class="w-full bg-surface-overlay border border-surface-border rounded-xl pl-11 pr-11 py-3 text-sm text-content-primary placeholder:text-content-tertiary outline-none focus:border-primary transition-colors">
                    <button type="button" @click="show = !show"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-content-secondary hover:text-content-primary p-1 bg-transparent border-0 cursor-pointer transition-colors">
                        <i :class="show ? 'fa-solid fa-eye' : 'fa-solid fa-eye-slash'" class="text-sm"></i>
                    </button>
                </div>
                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1.5 text-xs text-loss"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div class="flex items-center justify-between pt-1">
                <label class="flex items-center gap-2 text-sm text-content-secondary cursor-pointer">
                    <input type="checkbox" name="remember" class="w-4 h-4 cursor-pointer accent-primary">
                    <span>Remember me</span>
                </label>
                <a href="<?php echo e(route('password.request')); ?>" class="text-sm text-content-secondary hover:text-primary-light transition-colors">Forgot password?</a>
            </div>

            
            <button type="submit"
                class="w-full bg-primary hover:bg-primary-dark text-white font-display font-bold rounded-xl py-3.5 transition-colors flex items-center justify-center gap-2 cursor-pointer border-0">
                <i class="fa-solid fa-arrow-right-to-bracket"></i>
                <span>Log in</span>
            </button>
        </form>

        
        <div class="flex items-center gap-3 my-6 text-content-secondary text-xs">
            <span class="flex-1 h-px bg-surface-border"></span>
            <span>or</span>
            <span class="flex-1 h-px bg-surface-border"></span>
        </div>

        <p class="text-center text-sm text-content-secondary">
            Don't have an account?
            <a href="<?php echo e(url('register')); ?>" class="text-content-primary hover:text-primary-light font-semibold no-underline transition-colors">Sign up free</a>
        </p>

        
        <div class="flex justify-center gap-6 mt-6 pt-5 border-t border-surface-border">
            <span class="flex items-center gap-2 text-xs text-content-secondary">
                <i class="fa-solid fa-lock text-primary"></i> SSL Secured
            </span>
            <span class="flex items-center gap-2 text-xs text-content-secondary">
                <i class="fa-solid fa-shield-halved text-primary"></i> 2FA Ready
            </span>
            <span class="flex items-center gap-2 text-xs text-content-secondary">
                <i class="fa-solid fa-eye-slash text-primary"></i> Encrypted
            </span>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/bitonomy/public_html/resources/views/auth/login.blade.php ENDPATH**/ ?>