<?php if($settings->enable_kyc == 'yes' && !in_array(Auth::user()->account_verify, ['Verified', 'Under review'])): ?>
<div x-data="{ show: true }" x-show="show" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2" style="margin-bottom:14px;">
    <div style="display:flex;align-items:center;justify-content:space-between;background:linear-gradient(90deg,rgba(245,158,11,.08) 0%,rgba(245,158,11,.04) 100%);border:1px solid rgba(245,158,11,.25);border-radius:12px;padding:11px 14px;gap:10px;">
        <div style="display:flex;align-items:center;gap:10px;flex:1;min-width:0;">
            <div style="width:32px;height:32px;border-radius:50%;background:rgba(245,158,11,.12);border:1px solid rgba(245,158,11,.3);display:flex;align-items:center;justify-content:center;flex-shrink:0;color:#f59e0b;font-size:.82rem;">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div>
                <p style="font-size:.82rem;font-weight:600;color:#f59e0b;margin:0 0 1px;">Identity Verification Required</p>
                <p style="font-size:.76rem;color:#6b7280;margin:0;">Complete KYC to unlock deposits, withdrawals, and full platform access.</p>
            </div>
        </div>
        <div style="display:flex;align-items:center;gap:8px;flex-shrink:0;">
            <a href="<?php echo e(route('account.verify')); ?>" style="font-size:.78rem;font-weight:600;background:rgba(245,158,11,.15);border:1px solid rgba(245,158,11,.35);color:#f59e0b;padding:6px 14px;border-radius:8px;text-decoration:none;white-space:nowrap;transition:background .15s;">Verify Now</a>
            <button @click="show = false" style="width:26px;height:26px;border-radius:50%;background:rgba(255,255,255,.04);border:1px solid #222;color:#444;font-size:.72rem;cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    </div>
</div>
<?php elseif($settings->enable_kyc == 'yes' && Auth::user()->account_verify == 'Under review'): ?>
<div style="margin-bottom:14px;">
    <div style="display:flex;align-items:center;gap:10px;background:linear-gradient(90deg,rgba(99,102,241,.07) 0%,rgba(99,102,241,.03) 100%);border:1px solid rgba(99,102,241,.2);border-radius:12px;padding:11px 14px;">
        <div style="width:32px;height:32px;border-radius:50%;background:rgba(99,102,241,.1);border:1px solid rgba(99,102,241,.25);display:flex;align-items:center;justify-content:center;flex-shrink:0;color:#818cf8;font-size:.82rem;">
            <i class="fa-solid fa-hourglass-half"></i>
        </div>
        <div>
            <p style="font-size:.82rem;font-weight:600;color:#818cf8;margin:0 0 1px;">KYC Under Review</p>
            <p style="font-size:.76rem;color:#6b7280;margin:0;">Your identity documents have been submitted and are being reviewed. This usually takes 1–2 business days.</p>
        </div>
    </div>
</div>
<?php endif; ?>
<?php /**PATH /home/bitonomy/public_html/resources/views/user/partials/kyc-banner.blade.php ENDPATH**/ ?>