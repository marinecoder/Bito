
<?php $__env->startSection('title', $title); ?>
<?php $__env->startSection('content'); ?>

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

    <?php echo $__env->make('user.partials.ticker-tape', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('user.partials.quick-nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="inner-page">

        <div class="inner-hdr">
            <a href="<?php echo e(route('support')); ?>" class="inner-back"><i class="fa-solid fa-chevron-left"></i></a>
            <div>
                <div class="inner-title">New Support Ticket</div>
                <p style="font-size:.78rem;color:#555;margin-top:2px;">Describe your issue and we'll get back to you</p>
            </div>
        </div>

        <div class="max-w-2xl mx-auto">
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[18px]">
                <form method="POST" action="<?php echo e(route('support.store')); ?>" class="space-y-5">
                    <?php echo csrf_field(); ?>

                    <div>
                        <label style="display:block;font-size:.72rem;text-transform:uppercase;letter-spacing:.07em;color:#444;margin-bottom:6px;">
                            Subject <span class="text-red2">*</span>
                        </label>
                        <input type="text" name="subject" value="<?php echo e(old('subject')); ?>" required maxlength="255"
                               style="background:#111;border:1px solid #1e1e1e;border-radius:10px;padding:13px 15px;color:#fff;font-size:.88rem;width:100%;outline:none;"
                               onfocus="this.style.borderColor='#2a2a2a'" onblur="this.style.borderColor='#1e1e1e'"
                               placeholder="Brief summary of your issue" />
                        <?php $__errorArgs = ['subject'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p style="font-size:.72rem;color:#ff4560;margin-top:4px;"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div>
                        <label style="display:block;font-size:.72rem;text-transform:uppercase;letter-spacing:.07em;color:#444;margin-bottom:6px;">
                            Priority
                        </label>
                        <select name="priority"
                                style="background:#111;border:1px solid #1e1e1e;border-radius:10px;padding:13px 15px;color:#fff;font-size:.88rem;width:100%;outline:none;">
                            <option value="low" <?php echo e(old('priority') === 'low' ? 'selected' : ''); ?>>Low</option>
                            <option value="medium" <?php echo e(old('priority', 'medium') === 'medium' ? 'selected' : ''); ?>>Medium</option>
                            <option value="high" <?php echo e(old('priority') === 'high' ? 'selected' : ''); ?>>High</option>
                        </select>
                    </div>

                    <div>
                        <label style="display:block;font-size:.72rem;text-transform:uppercase;letter-spacing:.07em;color:#444;margin-bottom:6px;">
                            Message <span class="text-red2">*</span>
                        </label>
                        <textarea name="message" rows="6" required minlength="10"
                                  style="background:#111;border:1px solid #1e1e1e;border-radius:10px;padding:13px 15px;color:#fff;font-size:.88rem;width:100%;outline:none;resize:vertical;"
                                  onfocus="this.style.borderColor='#2a2a2a'" onblur="this.style.borderColor='#1e1e1e'"
                                  placeholder="Describe your issue in detail..."><?php echo e(old('message')); ?></textarea>
                        <?php $__errorArgs = ['message'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p style="font-size:.72rem;color:#ff4560;margin-top:4px;"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <button type="submit"
                            style="width:100%;padding:14px;border-radius:12px;background:#4a6cf7;color:#fff;font-size:.95rem;font-weight:500;border:none;cursor:pointer;"
                            onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">
                        Submit Ticket
                    </button>
                </form>
            </div>
        </div>

    </div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\support\create.blade.php ENDPATH**/ ?>