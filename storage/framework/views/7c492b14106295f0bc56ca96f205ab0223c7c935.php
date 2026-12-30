<?php $__env->startSection('title', $title ?? 'Security Settings'); ?>
<?php $__env->startSection('content'); ?>
<?php
    $user = Auth::user();
    $twoFactorEnabled = !is_null($user->two_factor_secret);
    $recoveryCodes = [];
    if ($twoFactorEnabled) {
        try {
            $decoded = $user->recoveryCodes();
            if (is_array($decoded)) {
                $recoveryCodes = $decoded;
            }
        } catch (\Throwable $e) {
            $recoveryCodes = [];
        }
    }
?>

    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.danger-alert','data' => []]); ?>
<?php $component->withName('danger-alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.success-alert','data' => []]); ?>
<?php $component->withName('success-alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.error-alert','data' => []]); ?>
<?php $component->withName('error-alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>

    
    <?php echo $__env->make('user.partials.ticker-tape', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    
    <?php echo $__env->make('user.partials.quick-nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    
    <?php echo $__env->make('user.partials.page-header', ['title' => 'Security Settings', 'subtitle' => 'Manage your password, two-factor authentication and account security'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="space-y-6">

        
        <div class="rounded-xl bg-surface-raised border border-surface-border overflow-hidden">
            <div class="px-5 py-4 border-b border-surface-border flex items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.icon','data' => ['name' => 'shield-check','class' => 'w-5 h-5 text-primary']]); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['name' => 'shield-check','class' => 'w-5 h-5 text-primary']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                    <h3 class="text-sm font-semibold text-content-primary">Two-Factor Authentication</h3>
                </div>
                <span class="inline-flex items-center text-[11px] font-medium px-2 py-0.5 rounded <?php echo e($twoFactorEnabled ? 'bg-gain/10 text-gain' : 'bg-surface-overlay text-content-tertiary'); ?>">
                    <?php echo e($twoFactorEnabled ? 'Enabled' : 'Disabled'); ?>

                </span>
            </div>

            <div class="p-5">
                <?php if(!$twoFactorEnabled): ?>
                    <p class="text-sm text-content-secondary mb-4">
                        Add an extra layer of security to your account. You'll be asked for a code from your authenticator app each time you sign in.
                    </p>
                    <form method="POST" action="<?php echo e(route('security.2fa.enable')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="px-5 py-2.5 rounded-lg bg-primary hover:bg-primary-dark text-content-inverse text-sm font-semibold transition-colors">
                            Enable Two-Factor Authentication
                        </button>
                    </form>
                <?php else: ?>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div>
                            <h4 class="text-sm font-semibold text-content-primary mb-2">1. Scan this QR code</h4>
                            <p class="text-xs text-content-tertiary mb-3">
                                Use Google Authenticator, Authy, or any TOTP-compatible app to scan the code below.
                            </p>
                            <div class="inline-block bg-white p-3 rounded-lg">
                                <?php echo $user->twoFactorQrCodeSvg(); ?>

                            </div>
                        </div>
                        <div>
                            <h4 class="text-sm font-semibold text-content-primary mb-2">2. Save your recovery codes</h4>
                            <p class="text-xs text-content-tertiary mb-3">
                                Store these somewhere safe. Each code can be used once if you lose access to your authenticator app.
                            </p>
                            <?php if(count($recoveryCodes)): ?>
                                <div class="grid grid-cols-2 gap-1.5 font-mono text-xs bg-surface-overlay border border-surface-border rounded-lg p-3">
                                    <?php $__currentLoopData = $recoveryCodes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <span class="text-content-secondary"><?php echo e($code); ?></span>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php else: ?>
                                <p class="text-xs text-content-tertiary">Recovery codes are not available. Regenerate them below.</p>
                            <?php endif; ?>

                            <div class="flex flex-wrap items-center gap-2 mt-4">
                                <form method="POST" action="<?php echo e(route('security.2fa.recovery')); ?>">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="px-3 py-2 rounded-lg bg-surface-overlay border border-surface-border hover:border-primary/40 text-content-primary text-xs font-medium transition-colors">
                                        Regenerate Recovery Codes
                                    </button>
                                </form>
                                <form method="POST" action="<?php echo e(route('security.2fa.disable')); ?>" onsubmit="return confirm('Disable two-factor authentication? This makes your account less secure.');">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="px-3 py-2 rounded-lg bg-loss/10 text-loss hover:bg-loss/20 text-xs font-medium transition-colors">
                                        Disable 2FA
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="rounded-xl bg-surface-raised border border-surface-border overflow-hidden">
            <div class="px-5 py-4 border-b border-surface-border flex items-center gap-2">
                <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.icon','data' => ['name' => 'lock-closed','class' => 'w-5 h-5 text-primary']]); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['name' => 'lock-closed','class' => 'w-5 h-5 text-primary']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                <h3 class="text-sm font-semibold text-content-primary">Change Password</h3>
            </div>
            <form method="POST" action="<?php echo e(route('updateuserpass')); ?>" class="p-5 space-y-4">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="current_password" class="block text-sm font-medium text-content-secondary mb-1">Current Password</label>
                        <input type="password" name="current_password" id="current_password" required autocomplete="current-password"
                               class="w-full px-3 py-2.5 rounded-lg bg-surface-overlay border border-surface-border text-content-primary text-sm focus:outline-none focus:ring-1 focus:ring-primary">
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-medium text-content-secondary mb-1">New Password</label>
                        <input type="password" name="password" id="password" required autocomplete="new-password"
                               class="w-full px-3 py-2.5 rounded-lg bg-surface-overlay border border-surface-border text-content-primary text-sm focus:outline-none focus:ring-1 focus:ring-primary">
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-content-secondary mb-1">Confirm New Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" required autocomplete="new-password"
                               class="w-full px-3 py-2.5 rounded-lg bg-surface-overlay border border-surface-border text-content-primary text-sm focus:outline-none focus:ring-1 focus:ring-primary">
                    </div>
                </div>
                <?php if($errors->any()): ?>
                    <div class="rounded-lg bg-loss/10 border border-loss/30 px-3 py-2 text-xs text-loss">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <p><?php echo e($error); ?></p>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-primary hover:bg-primary-dark text-content-inverse text-sm font-semibold transition-colors">
                    Update Password
                </button>
            </form>
        </div>

        
        <div class="rounded-xl bg-surface-raised border border-surface-border overflow-hidden">
            <div class="px-5 py-4 border-b border-surface-border flex items-center gap-2">
                <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.icon','data' => ['name' => 'bell','class' => 'w-5 h-5 text-primary']]); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['name' => 'bell','class' => 'w-5 h-5 text-primary']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                <h3 class="text-sm font-semibold text-content-primary">Email Notifications</h3>
            </div>
            <form id="updateemailpref" method="POST" action="<?php echo e(route('updateemail')); ?>" class="p-5 space-y-5">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <?php
                    $prefs = [
                        'otpsend' => ['label' => 'Send confirmation OTP to my email when withdrawing funds.', 'value' => $user->sendotpemail],
                        'roiemail' => ['label' => 'Send me an email when I get profit.', 'value' => $user->sendroiemail],
                        'invplanemail' => ['label' => 'Send me an email when my investment plan expires.', 'value' => $user->sendinvplanemail],
                    ];
                ?>
                <?php $__currentLoopData = $prefs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $name => $pref): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                        <p class="text-sm text-content-secondary"><?php echo e($pref['label']); ?></p>
                        <div class="flex items-center gap-4">
                            <label class="inline-flex items-center gap-1.5 text-sm text-content-primary cursor-pointer">
                                <input type="radio" name="<?php echo e($name); ?>" value="Yes" <?php echo e($pref['value'] == 'Yes' ? 'checked' : ''); ?> class="accent-primary"> Yes
                            </label>
                            <label class="inline-flex items-center gap-1.5 text-sm text-content-primary cursor-pointer">
                                <input type="radio" name="<?php echo e($name); ?>" value="No" <?php echo e($pref['value'] != 'Yes' ? 'checked' : ''); ?> class="accent-primary"> No
                            </label>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-primary hover:bg-primary-dark text-content-inverse text-sm font-semibold transition-colors">
                    Save Preferences
                </button>
            </form>
        </div>

        
        <div class="rounded-xl bg-surface-raised border border-loss/30 overflow-hidden">
            <div class="px-5 py-4 border-b border-loss/20 flex items-center gap-2">
                <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.icon','data' => ['name' => 'exclamation-triangle','class' => 'w-5 h-5 text-loss']]); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['name' => 'exclamation-triangle','class' => 'w-5 h-5 text-loss']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                <h3 class="text-sm font-semibold text-loss">Delete Account</h3>
            </div>
            <form method="POST" action="<?php echo e(route('security.account.delete')); ?>" class="p-5 space-y-4"
                  onsubmit="return confirm('This will permanently delete your account and all associated data. This action cannot be undone. Continue?');">
                <?php echo csrf_field(); ?>
                <p class="text-sm text-content-secondary">
                    Permanently delete your account, deposits, withdrawals, and active plans. This action cannot be undone.
                </p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="delete_password" class="block text-sm font-medium text-content-secondary mb-1">Confirm your password</label>
                        <input type="password" name="password" id="delete_password" required autocomplete="current-password"
                               class="w-full px-3 py-2.5 rounded-lg bg-surface-overlay border border-surface-border text-content-primary text-sm focus:outline-none focus:ring-1 focus:ring-primary">
                    </div>
                    <label class="flex items-center gap-2 text-sm text-content-secondary md:mt-7">
                        <input type="checkbox" name="confirm_delete" value="1" required class="accent-loss">
                        I understand this action is permanent
                    </label>
                </div>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-loss hover:bg-loss/80 text-white text-sm font-semibold transition-colors">
                    Delete My Account
                </button>
            </form>
        </div>

    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\twofa.blade.php ENDPATH**/ ?>