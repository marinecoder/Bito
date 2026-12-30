<div>
    <?php if(Session::has('success')): ?>
        <div x-data="{ show: true }" x-show="show" x-transition
             x-init="setTimeout(() => show = false, 6000)"
             role="alert" aria-live="polite"
             class="flex items-start gap-[10px] rounded-[9px] px-[12px] py-[10px] mb-[9px]"
             style="background:rgba(0,212,124,.10);border:1px solid rgba(0,212,124,.35);box-shadow:0 0 0 1px rgba(0,212,124,.06), 0 8px 24px -12px rgba(0,212,124,.45);">
            <i class="fa-solid fa-circle-check mt-[2px] flex-shrink-0" style="color:#00d47c;font-size:.82rem;"></i>
            <p class="flex-1" style="color:#00d47c;font-size:.82rem;line-height:1.55;font-weight:500;"><?php echo e(Session::get('success')); ?></p>
            <button @click="show = false" class="flex-shrink-0 transition-opacity hover:opacity-100 opacity-60" style="color:#00d47c;">
                <i class="fa-solid fa-xmark text-[.8rem]"></i>
            </button>
        </div>
    <?php endif; ?>
</div>
<?php /**PATH /home/bitonomy/public_html/resources/views/components/success-alert.blade.php ENDPATH**/ ?>