<?php
    $captchaA = rand(1, 12);
    $captchaB = rand(1, 12);
    $captchaAnswer = (string) ($captchaA + $captchaB);
?>


<?php $__env->startSection('title', 'Sign up'); ?>
<?php $__env->startSection('content'); ?>

<div class="w-full max-w-2xl mx-auto">
    <div class="bg-surface-raised border border-surface-border rounded-2xl p-8 sm:p-10 animate-slide-up">

        
        <div class="flex justify-center mb-5">
            <i class="fa-solid fa-user-plus text-primary text-3xl"></i>
        </div>

        <h1 class="font-display font-extrabold text-2xl sm:text-3xl text-content-primary text-center tracking-tight">Create your account</h1>
        <p class="text-content-secondary text-sm text-center mt-2 mb-8">Start trading in minutes</p>

        
        <?php if(Session::has('status')): ?>
            <div class="mb-6 flex items-start gap-3 p-4 rounded-xl bg-red-500/10 border border-red-500/20">
                <i class="fa-solid fa-circle-exclamation text-red-400 mt-0.5 flex-shrink-0"></i>
                <p class="text-sm text-red-300"><?php echo e(session('status')); ?></p>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('register')); ?>" class="space-y-4">
            <?php echo csrf_field(); ?>

            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-content-secondary mb-1.5 uppercase tracking-wide">Full Name</label>
                    <div class="relative">
                        <i class="fa-solid fa-user absolute left-4 top-1/2 -translate-y-1/2 text-content-secondary text-sm pointer-events-none"></i>
                        <input type="text" name="name" value="<?php echo e(old('name')); ?>" required placeholder="Full name"
                            class="w-full bg-surface-overlay border border-surface-border rounded-xl pl-11 pr-4 py-3 text-sm text-content-primary placeholder:text-content-tertiary outline-none focus:border-primary transition-colors">
                    </div>
                    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-loss"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div>
                    <label class="block text-xs font-medium text-content-secondary mb-1.5 uppercase tracking-wide">Username</label>
                    <div class="relative">
                        <i class="fa-solid fa-at absolute left-4 top-1/2 -translate-y-1/2 text-content-secondary text-sm pointer-events-none"></i>
                        <input type="text" name="username" value="<?php echo e(old('username')); ?>" required placeholder="Username"
                            class="w-full bg-surface-overlay border border-surface-border rounded-xl pl-11 pr-4 py-3 text-sm text-content-primary placeholder:text-content-tertiary outline-none focus:border-primary transition-colors">
                    </div>
                    <?php $__errorArgs = ['username'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-loss"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-content-secondary mb-1.5 uppercase tracking-wide">Email</label>
                    <div class="relative">
                        <i class="fa-solid fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-content-secondary text-sm pointer-events-none"></i>
                        <input type="email" name="email" value="<?php echo e(old('email')); ?>" required autocomplete="username" placeholder="Email address"
                            class="w-full bg-surface-overlay border border-surface-border rounded-xl pl-11 pr-4 py-3 text-sm text-content-primary placeholder:text-content-tertiary outline-none focus:border-primary transition-colors">
                    </div>
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-loss"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div>
                    <label class="block text-xs font-medium text-content-secondary mb-1.5 uppercase tracking-wide">Phone</label>
                    <div class="relative">
                        <i class="fa-solid fa-phone absolute left-4 top-1/2 -translate-y-1/2 text-content-secondary text-sm pointer-events-none"></i>
                        <input type="text" name="phone" value="<?php echo e(old('phone')); ?>" required maxlength="13" placeholder="Phone number"
                            class="w-full bg-surface-overlay border border-surface-border rounded-xl pl-11 pr-4 py-3 text-sm text-content-primary placeholder:text-content-tertiary outline-none focus:border-primary transition-colors">
                    </div>
                    <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-loss"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-content-secondary mb-1.5 uppercase tracking-wide">Gender</label>
                    <div class="relative">
                        <i class="fa-solid fa-venus-mars absolute left-4 top-1/2 -translate-y-1/2 text-content-secondary text-sm pointer-events-none z-10"></i>
                        <select name="gender" required
                            class="w-full bg-surface-overlay border border-surface-border rounded-xl pl-11 pr-4 py-3 text-sm text-content-primary outline-none focus:border-primary transition-colors">
                            <option value="">Select Gender</option>
                            <option value="Female" <?php echo e(old('gender') == 'Female' ? 'selected' : ''); ?>>Female</option>
                            <option value="Male" <?php echo e(old('gender') == 'Male' ? 'selected' : ''); ?>>Male</option>
                            <option value="Others" <?php echo e(old('gender') == 'Others' ? 'selected' : ''); ?>>Others</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-content-secondary mb-1.5 uppercase tracking-wide">Country</label>
                    <div class="relative">
                        <i class="fa-solid fa-globe absolute left-4 top-1/2 -translate-y-1/2 text-content-secondary text-sm pointer-events-none z-10"></i>
                        <select name="country" required
                            class="w-full bg-surface-overlay border border-surface-border rounded-xl pl-11 pr-4 py-3 text-sm text-content-primary outline-none focus:border-primary transition-colors">
                            <?php echo $__env->make('auth.countries', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        </select>
                    </div>
                </div>
            </div>

            
            <div>
                <label class="block text-xs font-medium text-content-secondary mb-1.5 uppercase tracking-wide">Preferred Currency</label>
                <div class="relative">
                    <i class="fa-solid fa-coins absolute left-4 top-1/2 -translate-y-1/2 text-content-secondary text-sm pointer-events-none z-10"></i>
                    <select name="currency_code" required
                        class="w-full bg-surface-overlay border border-surface-border rounded-xl pl-11 pr-4 py-3 text-sm text-content-primary outline-none focus:border-primary transition-colors">  
                    <?php $__currentLoopData = \App\Models\ExchangeRate::where('is_active', true)->orderBy('currency_code')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rate): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($rate->currency_code); ?>" style="background:#1a1d23;color:#e5e7eb" <?php echo e(old('currency_code', 'USD') == $rate->currency_code ? 'selected' : ''); ?>>
                                <?php echo e($rate->currency_code); ?> (<?php echo e(html_entity_decode($rate->currency_symbol)); ?>)<?php echo e($rate->currency_name ? ' — ' . $rate->currency_name : ''); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <?php $__errorArgs = ['currency_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-loss"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                <p class="mt-1 text-xs text-content-tertiary">All balances and amounts will be displayed in this currency</p>
            </div>

            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-content-secondary mb-1.5 uppercase tracking-wide">Password</label>
                    <div x-data="{ show: false }" class="relative">
                        <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-content-secondary text-sm pointer-events-none"></i>
                        <input :type="show ? 'text' : 'password'" name="password" required autocomplete="new-password" placeholder="Password"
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
$message = $__bag->first($__errorArgs[0]); ?><p class="mt-1 text-xs text-loss"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div>
                    <label class="block text-xs font-medium text-content-secondary mb-1.5 uppercase tracking-wide">Confirm Password</label>
                    <div x-data="{ show2: false }" class="relative">
                        <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-content-secondary text-sm pointer-events-none"></i>
                        <input :type="show2 ? 'text' : 'password'" name="password_confirmation" required placeholder="Confirm password"
                            class="w-full bg-surface-overlay border border-surface-border rounded-xl pl-11 pr-11 py-3 text-sm text-content-primary placeholder:text-content-tertiary outline-none focus:border-primary transition-colors">
                        <button type="button" @click="show2 = !show2"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-content-secondary hover:text-content-primary p-1 bg-transparent border-0 cursor-pointer transition-colors">
                            <i :class="show2 ? 'fa-solid fa-eye' : 'fa-solid fa-eye-slash'" class="text-sm"></i>
                        </button>
                    </div>
                </div>
            </div>

            
            <?php if(Session::has('ref_by')): ?>
                <div>
                    <label class="block text-xs font-medium text-content-secondary mb-1.5 uppercase tracking-wide">Referral ID</label>
                    <div class="relative">
                        <i class="fa-solid fa-link absolute left-4 top-1/2 -translate-y-1/2 text-content-secondary text-sm pointer-events-none"></i>
                        <input type="text" name="ref_by" value="<?php echo e(session('ref_by')); ?>" required placeholder="Referral Code"
                            class="w-full bg-surface-overlay border border-surface-border rounded-xl pl-11 pr-4 py-3 text-sm text-content-primary placeholder:text-content-tertiary outline-none focus:border-primary transition-colors">
                    </div>
                </div>
            <?php endif; ?>

            
            <div>
                <label class="block text-xs font-medium text-content-secondary mb-1.5 uppercase tracking-wide">Security Check</label>
                <div class="flex items-center gap-3">
                    <div class="flex-shrink-0 bg-surface-overlay border border-surface-border rounded-xl px-4 py-3 text-sm font-medium text-content-primary select-none whitespace-nowrap">
                        <?php echo e($captchaA); ?> + <?php echo e($captchaB); ?> =
                    </div>
                    <input type="text" name="captcha" required inputmode="numeric" placeholder="Answer"
                        class="w-24 bg-surface-overlay border border-surface-border rounded-xl px-4 py-3 text-sm text-content-primary placeholder:text-content-tertiary outline-none focus:border-primary transition-colors text-center">
                </div>
                <?php if($errors->has('captcha')): ?>
                    <p class="mt-1 text-sm text-loss"><?php echo e($errors->first('captcha')); ?></p>
                <?php endif; ?>
                <input type="hidden" name="captcha_confirmation" value="<?php echo e($captchaAnswer); ?>">
            </div>

            
            <div class="mb-6" x-data="{ selected: [] }">
                <label class="block text-sm font-medium text-content-secondary mb-2">Account Type</label>
                <div class="flex flex-wrap gap-2">
                    <?php $__currentLoopData = [
                        'Binary Option Trading' => 'Binary Options',
                        'Forex Trading' => 'Forex',
                        'Stock Trading' => 'Stocks',
                        'CryptoCurrency Investment' => 'Crypto',
                        'NFT Trading' => 'NFTs',
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <label class="cursor-pointer">
                        <input type="checkbox" name="account[]" value="<?php echo e($value); ?>" class="peer sr-only"
                            x-on:change="$event.target.checked ? selected.push('<?php echo e($value); ?>') : selected = selected.filter(v => v !== '<?php echo e($value); ?>')"
                        >
                        <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-sm border transition-all
                                     border-surface-border text-content-tertiary
                                     peer-checked:border-primary/60 peer-checked:text-primary-light peer-checked:bg-primary/8
                                     hover:border-surface-border-light hover:text-content-secondary">
                            <?php echo e($label); ?>

                        </span>
                    </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <?php $__errorArgs = ['account'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-1.5 text-xs text-loss"><?php echo e($message); ?></p>
                <?php else: ?>
                    <p class="mt-1.5 text-xs text-content-tertiary">Select one or more</p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <button type="submit"
                class="w-full bg-primary hover:bg-primary-dark text-white font-display font-bold rounded-xl py-3.5 transition-colors flex items-center justify-center gap-2 cursor-pointer border-0">
                <i class="fa-solid fa-user-plus"></i>
                <span>Create account</span>
            </button>
        </form>

        <p class="text-center mt-6 text-sm text-content-secondary">
            Already have an account?
            <a href="<?php echo e(route('login')); ?>" class="text-content-primary hover:text-primary-light font-semibold no-underline transition-colors">Log in</a>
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

<?php echo $__env->make('layouts.guest1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/bitonomy/public_html/resources/views/auth/register.blade.php ENDPATH**/ ?>