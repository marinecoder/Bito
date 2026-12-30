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

    <?php
        $totalSteps = count($enabledSteps);
        $currentIndex = 0;
        foreach ($enabledSteps as $idx => $s) {
            if ($s['step'] == $currentStep) { $currentIndex = $idx; break; }
        }
        $progress = $totalSteps > 0 ? round(($currentIndex / $totalSteps) * 100) : 0;
        $currentLabel = $enabledSteps[$currentIndex]['label'] ?? 'Verification Code';
    ?>

    <div class="inner-page">

        
        <div class="inner-hdr">
            <a href="#" onclick="confirmCancelWithdrawal(event)" class="inner-back">
                <i class="fa-solid fa-chevron-left"></i>
            </a>
            <div>
                <div class="inner-title">Withdrawal Verification</div>
                <p class="text-[.72rem] text-[#444] mt-0.5">Complete security verification to process your withdrawal</p>
            </div>
        </div>

       
        

        
        <?php if($withdrawal): ?>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px] flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-[38px] h-[38px] rounded-[10px] flex items-center justify-center flex-shrink-0" style="background:rgba(74,108,247,.1)">
                    <i class="fa-solid fa-money-bill-transfer text-blue2 text-[.9rem]"></i>
                </div>
                <div>
                    <p class="text-[.68rem] uppercase tracking-[.07em] text-[#444]">Withdrawal Amount</p>
                    <p class="text-[.88rem] font-medium text-[#fff]"><?php echo \App\Helpers\CurrencyHelper::formatForUser($withdrawal->amount); ?> <span class="text-[#555] font-normal">via <?php echo e($withdrawal->payment_mode); ?></span></p>
                </div>
            </div>
            <span class="text-[.7rem] font-medium px-2.5 py-1 rounded-[20px] whitespace-nowrap" style="background:rgba(245,197,66,.1);color:#f5c542;border:1px solid rgba(245,197,66,.2)">Pending</span>
        </div>
        <?php endif; ?>

        
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
            <div class="flex items-center mb-3">
                <?php $__currentLoopData = $enabledSteps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $isCompleted = $idx < $currentIndex;
                        $isCurrent   = $idx == $currentIndex;
                    ?>
                    <div class="flex items-center <?php echo e($idx < count($enabledSteps) - 1 ? 'flex-1' : ''); ?>">
                        <div class="w-[28px] h-[28px] rounded-full flex items-center justify-center text-xs font-semibold transition-all flex-shrink-0
                            <?php echo e($isCompleted ? 'bg-grn text-[#000]' : ($isCurrent ? 'bg-[#4a6cf7] text-[#fff]' : 'bg-[#1a1a1a] border border-[#252525] text-[#333]')); ?>"
                            <?php if($isCurrent): ?> style="box-shadow:0 0 12px rgba(74,108,247,.4)" <?php endif; ?>>
                            <?php if($isCompleted): ?><i class="fa-solid fa-check" style="font-size:.6rem"></i><?php else: ?><?php echo e($idx + 1); ?><?php endif; ?>
                        </div>
                        <?php if($idx < count($enabledSteps) - 1): ?>
                            <div class="flex-1 mx-2 rounded-full" style="height:1.5px;background:<?php echo e($isCompleted ? '#00d47c' : '#1a1a1a'); ?>"></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="flex items-center justify-between">
                <p class="text-[.68rem] uppercase tracking-[.07em] text-[#444]">Step <?php echo e($currentIndex + 1); ?> of <?php echo e($totalSteps); ?></p>
                <p class="text-[.72rem] font-medium text-blue2"><?php echo e($progress); ?>% complete</p>
            </div>
        </div>

        
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
            
            <div class="px-[15px] py-[13px] bg-[#0d0d0d] border-b border-[#161616] flex items-center gap-3">
                <div class="w-[38px] h-[38px] rounded-[10px] flex items-center justify-center flex-shrink-0" style="background:rgba(74,108,247,.1)">
                    <i class="fa-solid fa-shield-halved text-blue2 text-[.9rem]"></i>
                </div>
                <div>
                    <p class="text-[.88rem] font-medium text-[#fff]"><?php echo e($currentLabel); ?></p>
                    <p class="text-[.72rem] text-[#555]">Enter the verification code to continue</p>
                </div>
            </div>

            <div class="p-[15px] space-y-[14px]">
                
                <div class="rounded-[9px] p-[10px_12px] flex items-start gap-2.5" style="background:rgba(245,197,66,.04);border:1px solid rgba(245,197,66,.12)">
                    <i class="fa-solid fa-triangle-exclamation flex-shrink-0 mt-0.5" style="color:#f5c542;font-size:.85rem"></i>
                    <p class="text-[.74rem] text-[#777] leading-[1.55]">
                        Your <span class="font-semibold text-[#aaa]"><?php echo e($currentLabel); ?></span> is required to proceed.
                        Enter the code provided to you. If you don't have it, contact support for assistance.
                    </p>
                </div>

                
                <form action="<?php echo e(route('brokercode')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-[14px]">
                        <label class="block text-[.72rem] uppercase tracking-[.07em] text-[#444] mb-[6px]"><?php echo e($currentLabel); ?></label>
                        <div class="bg-[#0d0d0d] border border-[#1e1e1e] rounded-[14px] p-[15px] transition-colors" style="--tw-border-opacity:1" onfocus="this.style.borderColor='rgba(74,108,247,.4)'" onfocusout="this.style.borderColor='#1e1e1e'">
                            <input type="text" name="pin" id="pin" required
                                   placeholder="Enter verification code"
                                   autocomplete="off"
                                   class="w-full bg-transparent font-sora text-[1.4rem] font-light text-[#fff] text-center tracking-[0.35em] placeholder-[#333] focus:outline-none">
                        </div>
                    </div>
                    <input type="hidden" value="<?php echo e($currentStep); ?>" name="step">
                    <div class="flex gap-3">
                        <a href="#" onclick="confirmCancelWithdrawal(event)"
                           class="flex-1 inline-flex items-center justify-center gap-2 bg-transparent border border-[#222] text-[#666] rounded-[12px] p-[14px] text-[.88rem] font-medium hover:opacity-[.88] transition-all no-underline">
                            <i class="fa-solid fa-arrow-left" style="font-size:.8rem"></i>
                            Cancel & Back
                        </a>
                        <button type="submit"
                                class="flex-1 inline-flex items-center justify-center gap-2 bg-[#4a6cf7] text-[#fff] rounded-[12px] p-[14px] text-[.95rem] font-medium hover:opacity-[.88] transition-all">
                            <i class="fa-solid fa-shield-check" style="font-size:.85rem"></i>
                            Verify & Continue
                        </button>
                    </div>
                </form>

                <div class="text-center pt-1">
                    <button type="button" onclick="document.getElementById('cancel-withdrawal-form').submit()"
                            class="text-[.78rem] text-red-400 hover:text-red-300 underline bg-transparent border-0 cursor-pointer transition-colors">
                        Cancel this request and start new withdrawal
                    </button>
                </div>

                
                <div class="border-t border-[#161616] pt-[14px]">
                    <p class="text-[.68rem] uppercase tracking-[.07em] text-[#444] font-semibold mb-2">Verification Steps</p>
                    <div class="space-y-[6px]">
                        <?php $__currentLoopData = $enabledSteps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $isCompleted = $idx < $currentIndex;
                                $isCurrent   = $idx == $currentIndex;
                            ?>
                            <div class="flex items-center gap-2 text-[.78rem]">
                                <?php if($isCompleted): ?>
                                    <i class="fa-solid fa-circle-check text-grn" style="font-size:.88rem"></i>
                                    <span class="text-[#444] line-through"><?php echo e($s['label']); ?></span>
                                <?php elseif($isCurrent): ?>
                                    <i class="fa-solid fa-circle-dot text-blue2 animate-pulse" style="font-size:.88rem"></i>
                                    <span class="text-blue2 font-medium"><?php echo e($s['label']); ?></span>
                                <?php else: ?>
                                    <i class="fa-regular fa-circle text-[#333]" style="font-size:.88rem"></i>
                                    <span class="text-[#444]"><?php echo e($s['label']); ?></span>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <form id="cancel-withdrawal-form" action="<?php echo e(route('cancelwithdrawal')); ?>" method="POST" style="display: none;">
        <?php echo csrf_field(); ?>
    </form>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    function confirmCancelWithdrawal(event) {
        event.preventDefault();
        if (typeof Swal === 'undefined') {
            if (confirm('Cancel this withdrawal request and refund your balance to start a new request?')) {
                document.getElementById('cancel-withdrawal-form').submit();
            }
            return;
        }

        Swal.fire({
            title: 'Withdrawal Options',
            text: 'Would you like to cancel this pending withdrawal request and start a new request, or return to your dashboard?',
            icon: 'warning',
            showCancelButton: true,
            showDenyButton: true,
            confirmButtonText: 'Cancel & Start New Request',
            denyButtonText: 'Go to Dashboard',
            cancelButtonText: 'Stay on Page',
            customClass: {
                confirmButton: 'bg-red2 text-white px-4 py-2 rounded-md mx-1 font-medium text-xs',
                denyButton: 'bg-blue2 text-white px-4 py-2 rounded-md mx-1 font-medium text-xs',
                cancelButton: 'bg-bd2 text-white px-4 py-2 rounded-md mx-1 font-medium text-xs'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('cancel-withdrawal-form').submit();
            } else if (result.isDenied) {
                window.location.href = "<?php echo e(route('dashboard')); ?>";
            }
        });
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\withdraw.blade.php ENDPATH**/ ?>