<div>
    <?php if(Auth::user()->taxtype=='on'): ?>
        <div class="flex items-start gap-[10px] rounded-[9px] px-[12px] py-[10px] mb-[9px]"
             style="background:rgba(245,197,66,.04);border:1px solid rgba(245,197,66,.12);">
            <i class="fa-solid fa-triangle-exclamation mt-[2px] flex-shrink-0" style="color:#f5c542;font-size:.82rem;"></i>
            <div style="color:#777;font-size:.74rem;line-height:1.55;">
                <p>You are required to pay a tax fee of <?php echo \App\Helpers\CurrencyHelper::formatForUser(Auth::user()->taxamount); ?>.</p>
                <p class="mt-[4px]">Contact support at <?php echo e($settings->contact_email); ?></p>
            </div>
        </div>
    <?php endif; ?>
</div><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\components\alert.blade.php ENDPATH**/ ?>