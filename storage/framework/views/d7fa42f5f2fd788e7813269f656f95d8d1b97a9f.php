<div>
    <?php if(Session::has('message')): ?>
        <div x-data="{ show: true }" x-show="show" x-transition
             class="flex items-start gap-[10px] rounded-[9px] px-[12px] py-[10px] mb-[9px]"
             style="background:rgba(255,69,96,.08);border:1px solid rgba(255,69,96,.2);">
            <i class="fa-solid fa-triangle-exclamation mt-[2px] flex-shrink-0" style="color:#ff4560;font-size:.82rem;"></i>
            <p class="flex-1" style="color:#ff4560;font-size:.82rem;line-height:1.55;"><?php echo e(Session::get('message')); ?></p>
            <button @click="show = false" class="flex-shrink-0 transition-opacity hover:opacity-100 opacity-60" style="color:#ff4560;">
                <i class="fa-solid fa-xmark text-[.8rem]"></i>
            </button>
        </div>
    <?php endif; ?>
</div><?php /**PATH /home/bitonomy/public_html/resources/views/components/danger-alert.blade.php ENDPATH**/ ?>