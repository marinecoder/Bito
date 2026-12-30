
<?php $pm = $payment_mode; ?>

<div class="space-y-[10px]">
    <?php $__currentLoopData = [
        ['bankname',       'Bank Name',       false],
        ['account_name',   'Account Name',    false],
        ['account_number', 'Account Number',  true],
        ['swift_code',     'Swift / BIC Code', true],
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$field, $label, $mono]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php if(!empty($pm->$field)): ?>
    <div x-data="{ copied: false }">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]"><?php echo e($label); ?></div>
        <div class="addr-field">
            <input type="text" x-ref="f<?php echo e($loop->index); ?>" value="<?php echo e($pm->$field); ?>" readonly
                   class="flex-1 bg-transparent border-none outline-none text-[.8rem] text-[#888] select-all min-w-0 <?php echo e($mono ? 'font-sora' : ''); ?>">
            <button @click="navigator.clipboard.writeText($refs.f<?php echo e($loop->index); ?>.value); copied = true; setTimeout(() => copied = false, 2000)"
                    class="copy-btn flex-shrink-0">
                <i class="fa-regular fa-copy"></i>
                <span x-text="copied ? 'Copied!' : 'Copy'"></span>
            </button>
        </div>
    </div>
    <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\partials\_bank-details.blade.php ENDPATH**/ ?>