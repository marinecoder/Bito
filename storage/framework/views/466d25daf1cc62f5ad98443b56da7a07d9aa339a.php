<div>
    <?php if($errors->any()): ?>
        <div x-data="{ show: true }" x-show="show" x-transition
             class="rounded-[9px] px-[12px] py-[10px] mb-[9px]"
             style="background:rgba(255,69,96,.08);border:1px solid rgba(255,69,96,.2);">
            <div class="flex items-center justify-between mb-[8px]">
                <div class="flex items-center gap-[8px]">
                    <i class="fa-solid fa-triangle-exclamation" style="color:#ff4560;font-size:.82rem;"></i>
                    <p style="color:#ff4560;font-size:.78rem;font-weight:500;">Please fix the following errors:</p>
                </div>
                <button @click="show = false" class="transition-opacity hover:opacity-100 opacity-60" style="color:#ff4560;">
                    <i class="fa-solid fa-xmark text-[.8rem]"></i>
                </button>
            </div>
            <ul class="list-disc list-inside space-y-[4px] pl-[18px]">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li style="color:rgba(255,69,96,.85);font-size:.74rem;line-height:1.55;"><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>
</div><?php /**PATH /home/bitonomy/public_html/resources/views/components/error-alert.blade.php ENDPATH**/ ?>