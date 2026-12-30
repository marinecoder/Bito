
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

    
    <?php echo $__env->make('user.partials.page-header', ['title' => 'Fund Transfer', 'subtitle' => 'Send funds to another user on the platform'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="max-w-2xl mx-auto space-y-4">

        
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[18px] flex items-center gap-4">
            <div class="w-12 h-12 rounded-[12px] bg-[rgba(74,108,247,.1)] border border-[rgba(74,108,247,.25)] flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-wallet text-blue2 text-[1.05rem]"></i>
            </div>
            <div class="min-w-0">
                <div class="text-[#444] text-[.68rem] uppercase tracking-[.08em] mb-1">Account Balance</div>
                <div class="font-sora font-bold text-[1.5rem] text-blue2 leading-none">
                    <?php echo \App\Helpers\CurrencyHelper::formatForUser(Auth::user()->account_bal); ?>
                </div>
            </div>
        </div>

        
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden" x-data="transferForm()">
            <div class="px-[15px] py-3 border-b border-[#1e1e1e] flex items-center gap-2">
                <i class="fa-solid fa-paper-plane text-[.85rem] text-blue2"></i>
                <h3 class="text-[.88rem] font-medium text-white">Send Funds</h3>
            </div>

            <form @submit.prevent="submitTransfer()" id="transferform" class="p-[18px] space-y-4">
                <?php echo csrf_field(); ?>

                
                <div>
                    <label class="block text-[.72rem] uppercase tracking-[.07em] text-[#444] font-medium mb-2">
                        Recipient Email or Username <span class="text-red2">*</span>
                    </label>
                    <input type="text" name="email" required autocomplete="off"
                           class="w-full bg-[#0d0d0d] border border-[#1e1e1e] rounded-[10px] px-4 py-3 text-[.88rem] text-white placeholder-[#333] focus:outline-none focus:border-[#2a2a2a] transition-colors"
                           placeholder="user@example.com">
                </div>

                
                <div>
                    <label class="block text-[.72rem] uppercase tracking-[.07em] text-[#444] font-medium mb-2">
                        Amount (<?php echo \App\Helpers\CurrencyHelper::getUserSymbol(); ?>) <span class="text-red2">*</span>
                    </label>
                    <div class="bg-[#0d0d0d] border border-[#1e1e1e] rounded-[14px] p-[15px] flex items-center gap-2 focus-within:border-[rgba(74,108,247,.4)] transition-colors">
                        <span class="font-sora font-light text-[1.6rem] text-[#333] leading-none"><?php echo \App\Helpers\CurrencyHelper::getUserSymbol(); ?></span>
                        <input type="number" name="amount" min="<?php echo e($moresettings->min_transfer); ?>" step="0.01" required
                               x-model="amount"
                               class="flex-1 bg-transparent border-0 outline-none font-sora font-light text-[1.6rem] text-white placeholder-[#333] p-0 min-w-0"
                               placeholder="0.00">
                    </div>
                    <div class="text-[.72rem] text-[#555] mt-2">
                        Minimum transfer: <span class="text-[#aaa]"><?php echo \App\Helpers\CurrencyHelper::formatForUser($moresettings->min_transfer); ?></span>
                    </div>
                </div>

                
                <div class="flex gap-2">
                    <?php $userRate = \App\Helpers\CurrencyHelper::getUserRate(); ?>
                    <?php $__currentLoopData = [50, 100, 250, 500]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $preset): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $presetConverted = round($preset * $userRate, 2); ?>
                        <button type="button" @click="amount = <?php echo e($presetConverted); ?>"
                                class="flex-1 bg-[#1a1a1a] border border-[#222] rounded-[8px] py-[7px] text-[.75rem] text-[#666] hover:border-[#333] hover:text-[#ccc] transition-colors">
                            <?php echo \App\Helpers\CurrencyHelper::formatForUser($preset); ?>
                        </button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                
                <div class="bg-[rgba(245,197,66,.04)] border border-[rgba(245,197,66,.12)] rounded-[9px] px-[12px] py-[10px] flex items-start gap-2.5">
                    <i class="fa-solid fa-circle-info text-ylw text-[.85rem] mt-0.5 flex-shrink-0"></i>
                    <div class="text-[.74rem] text-[#777] leading-[1.55]">
                        Transfer charges: <span class="text-ylw font-medium"><?php echo e($moresettings->transfer_charges); ?>%</span> will be deducted from your account in addition to the transfer amount.
                    </div>
                </div>

                <input type="hidden" name="password" x-ref="acntpass">

                
                <button type="submit" :disabled="loading"
                        class="w-full py-[14px] rounded-[12px] bg-[#4a6cf7] text-white font-medium text-[.95rem] flex items-center justify-center gap-2 hover:opacity-[.88] disabled:opacity-50 disabled:cursor-not-allowed transition-opacity">
                    <span x-show="!loading" class="flex items-center gap-2">
                        <i class="fa-solid fa-paper-plane text-[.82rem]"></i> Proceed
                    </span>
                    <span x-show="loading" class="flex items-center gap-2">
                        <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                        </svg>
                        Processing...
                    </span>
                </button>
            </form>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
<style>
    /* ===== TradeRealWorld SweetAlert2 theme ===== */
    .swal2-container.trw-swal-container { backdrop-filter: blur(6px); background: rgba(0, 0, 0, .72) !important; }
    .swal2-popup.trw-swal {
        background: #0d0d0d !important;
        border: 1px solid #1e1e1e !important;
        border-radius: 22px !important;
        padding: 28px 22px 22px !important;
        color: #ffffff !important;
        font-family: 'DM Sans', sans-serif !important;
        box-shadow: 0 30px 80px rgba(0, 0, 0, .55) !important;
    }
    .swal2-popup.trw-swal .swal2-title {
        font-family: 'Sora', sans-serif !important;
        font-weight: 700 !important;
        font-size: 1.15rem !important;
        color: #ffffff !important;
        padding: 0 0 6px !important;
        margin: 0 !important;
    }
    .swal2-popup.trw-swal .swal2-html-container,
    .swal2-popup.trw-swal .swal2-input-label {
        color: #aaaaaa !important;
        font-size: .82rem !important;
        line-height: 1.55 !important;
        margin: 6px 0 14px !important;
    }
    .swal2-popup.trw-swal .swal2-input,
    .swal2-popup.trw-swal .swal2-textarea {
        background: #111 !important;
        border: 1px solid #1e1e1e !important;
        border-radius: 10px !important;
        color: #ffffff !important;
        font-size: .88rem !important;
        font-family: 'DM Sans', sans-serif !important;
        padding: 13px 15px !important;
        height: auto !important;
        box-shadow: none !important;
        transition: border-color .15s;
    }
    .swal2-popup.trw-swal .swal2-input::placeholder { color: #333 !important; }
    .swal2-popup.trw-swal .swal2-input:focus,
    .swal2-popup.trw-swal .swal2-textarea:focus { border-color: rgba(74, 108, 247, .5) !important; outline: none !important; }
    .swal2-popup.trw-swal .swal2-validation-message {
        background: rgba(255, 69, 96, .08) !important;
        color: #ff4560 !important;
        border-radius: 8px !important;
        font-size: .76rem !important;
    }
    .swal2-popup.trw-swal .swal2-actions { gap: 10px !important; margin-top: 18px !important; }
    .swal2-popup.trw-swal .swal2-styled {
        border-radius: 12px !important;
        padding: 12px 22px !important;
        font-size: .88rem !important;
        font-weight: 500 !important;
        font-family: 'DM Sans', sans-serif !important;
        box-shadow: none !important;
        transition: opacity .15s;
    }
    .swal2-popup.trw-swal .swal2-styled:hover { opacity: .88; }
    .swal2-popup.trw-swal .swal2-confirm { background: #4a6cf7 !important; color: #ffffff !important; border: none !important; }
    .swal2-popup.trw-swal .swal2-cancel  { background: #161616 !important; color: #aaaaaa !important; border: 1px solid #1e1e1e !important; }
    .swal2-popup.trw-swal.trw-swal-success .swal2-confirm { background: #00d47c !important; color: #000000 !important; }
    .swal2-popup.trw-swal.trw-swal-error   .swal2-confirm { background: #ff4560 !important; color: #ffffff !important; }
    /* Icons */
    .swal2-popup.trw-swal .swal2-icon { border-color: transparent !important; margin: 0 auto 14px !important; width: 64px !important; height: 64px !important; }
    .swal2-popup.trw-swal .swal2-icon.swal2-success { background: rgba(0, 212, 124, .1) !important; border: 1px solid rgba(0, 212, 124, .3) !important; }
    .swal2-popup.trw-swal .swal2-icon.swal2-success [class^='swal2-success-line'] { background-color: #00d47c !important; }
    .swal2-popup.trw-swal .swal2-icon.swal2-success .swal2-success-ring { border-color: rgba(0, 212, 124, .25) !important; }
    .swal2-popup.trw-swal .swal2-icon.swal2-error   { background: rgba(255, 69, 96, .1) !important; border: 1px solid rgba(255, 69, 96, .3) !important; }
    .swal2-popup.trw-swal .swal2-icon.swal2-error [class^='swal2-x-mark-line'] { background-color: #ff4560 !important; }
    .swal2-popup.trw-swal .swal2-icon.swal2-warning { background: rgba(245, 197, 66, .08) !important; border: 1px solid rgba(245, 197, 66, .3) !important; color: #f5c542 !important; }
    .swal2-popup.trw-swal .swal2-icon.swal2-info,
    .swal2-popup.trw-swal .swal2-icon.swal2-question { background: rgba(74, 108, 247, .08) !important; border: 1px solid rgba(74, 108, 247, .3) !important; color: #6e8efb !important; }
    .swal2-popup.trw-swal .swal2-loader { border-color: #4a6cf7 transparent #4a6cf7 transparent !important; }
</style>
<script>
function transferForm() {
    const trwSwalBase = {
        background: '#0d0d0d',
        color: '#ffffff',
        showClass: { popup: 'swal2-show' },
        buttonsStyling: false,
        customClass: {
            container: 'trw-swal-container',
            popup: 'trw-swal',
            confirmButton: 'swal2-confirm',
            cancelButton: 'swal2-cancel'
        }
    };
    const trwSwal = (opts = {}) => Swal.fire({
        ...trwSwalBase,
        ...opts,
        customClass: { ...trwSwalBase.customClass, ...(opts.customClass || {}) }
    });
    const trwSwalSuccess = (opts = {}) => trwSwal({
        ...opts,
        icon: 'success',
        customClass: { popup: 'trw-swal trw-swal-success' }
    });
    const trwSwalError = (opts = {}) => trwSwal({
        ...opts,
        icon: 'error',
        customClass: { popup: 'trw-swal trw-swal-error' }
    });

    return {
        loading: false,
        amount: '',
        async submitTransfer() {
            const { value: password } = await trwSwal({
                title: 'Confirm Transfer',
                html: '<div style="text-align:left;color:#aaa;font-size:.78rem;line-height:1.6;margin-bottom:6px;">Enter your account password to authorize this transfer.</div>',
                input: 'password',
                inputPlaceholder: 'Account password',
                inputAttributes: { autocapitalize: 'off', autocorrect: 'off', autocomplete: 'current-password' },
                showCancelButton: true,
                confirmButtonText: 'Confirm Transfer',
                cancelButtonText: 'Cancel',
                focusConfirm: false,
                reverseButtons: true
            });

            if (!password) {
                if (password === '') {
                    trwSwalError({ title: 'Password required', text: 'Please enter your account password to continue.' });
                }
                return;
            }

            this.$refs.acntpass.value = password;
            this.loading = true;

            const form = document.getElementById('transferform');
            const formData = new FormData(form);

            try {
                const res = await fetch("<?php echo e(route('transfertouser')); ?>", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                const data = await res.json();

                if (data.status === 200) {
                    trwSwalSuccess({ title: 'Transfer Sent', text: data.message, confirmButtonText: 'Done' });
                    setTimeout(() => {
                        window.location.href = "<?php echo e(url('/dashboard/transfer-funds')); ?>";
                    }, 2500);
                } else {
                    trwSwalError({ title: 'Transfer Failed', text: data.message, confirmButtonText: 'Try Again' });
                }
            } catch (err) {
                console.error(err);
                trwSwalError({ title: 'Something went wrong', text: 'An unexpected error occurred. Please try again.', confirmButtonText: 'Close' });
            } finally {
                this.loading = false;
            }
        }
    };
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\transfer.blade.php ENDPATH**/ ?>