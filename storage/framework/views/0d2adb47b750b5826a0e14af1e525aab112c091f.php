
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

<div class="inner-page">

    
    <div class="inner-hdr">
        <a href="<?php echo e(route('copyTrading')); ?>" class="inner-back"><i class="fa-solid fa-chevron-left"></i></a>
        <div class="inner-title">Active Copy Sessions</div>
    </div>

    <?php if($sessions->count() > 0): ?>
        <div class="grid grid-cols-1 gap-[9px]">
            <?php $__currentLoopData = $sessions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $position): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $workingAmount = $position->working_amount ?? $position->invested_amount;
                    $targetProfit  = $position->target_profit ?? ($position->invested_amount * ($position->daily_roi_snapshot / 100) * ($position->started_at->diffInHours($position->expires_at) / 24));
                    $current       = $position->accumulated_profit;
                    $progressPct   = $targetProfit > 0 ? min(100, max(0, round(($current / $targetProfit) * 100))) : 0;
                    $totalMin      = max(1, $position->started_at->diffInMinutes($position->expires_at));
                    $elapsedMin    = $position->started_at->diffInMinutes(now());
                    $timePct       = min(100, round(($elapsedMin / $totalMin) * 100));
                    $remaining     = now()->diff($position->expires_at);
                ?>

                <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">

                    
                    <div class="flex items-center gap-[12px] mb-[14px]">
                        <?php if($position->expert && $position->expert->profile_picture): ?>
                            <img src="<?php echo e(asset('storage/app/public/' . $position->expert->profile_picture)); ?>"
                                 class="w-[42px] h-[42px] rounded-full object-cover border border-[#2a2a2a] flex-shrink-0"
                                 alt="<?php echo e($position->expert->name); ?>">
                        <?php else: ?>
                            <div class="w-[42px] h-[42px] rounded-full bg-[#1a1a1a] border border-[#1e1e1e] flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-user text-[#444]"></i>
                            </div>
                        <?php endif; ?>
                        <div class="flex-1 min-w-0">
                            <div class="font-medium text-[.92rem] text-white truncate"><?php echo e($position->expert->name ?? 'Unknown Expert'); ?></div>
                            <div class="text-[.72rem] text-[#444]">Started <?php echo e($position->started_at->format('M d, Y')); ?></div>
                        </div>
                        <span class="bg-[rgba(0,212,124,.1)] text-grn text-[.72rem] px-[10px] py-[3px] rounded-full flex-shrink-0">Active</span>
                    </div>

                    
                    <div class="grid grid-cols-2 gap-[9px] mb-[14px]">
                        <div class="bg-[#161616] rounded-[10px] p-[10px]">
                            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[4px]">Invested</div>
                            <div class="font-sora font-bold text-[.92rem] text-white"><?php echo \App\Helpers\CurrencyHelper::formatForUser($position->invested_amount); ?></div>
                        </div>
                        <div class="bg-[#161616] rounded-[10px] p-[10px]">
                            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[4px]">Working Amount</div>
                            <div class="font-sora font-bold text-[.92rem] text-white"><?php echo \App\Helpers\CurrencyHelper::formatForUser($workingAmount); ?></div>
                        </div>
                        <div class="bg-[#161616] rounded-[10px] p-[10px]">
                            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[4px]">Profit / Target</div>
                            <div class="flex items-baseline gap-[4px]">
                                <span class="font-sora font-bold text-[.92rem] text-grn"><?php echo \App\Helpers\CurrencyHelper::formatForUser($current); ?></span>
                                <span class="text-[.72rem] text-[#444]">/ <?php echo \App\Helpers\CurrencyHelper::formatForUser($targetProfit); ?></span>
                            </div>
                        </div>
                        <div class="bg-[#161616] rounded-[10px] p-[10px]">
                            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[4px]">Expires</div>
                            <div class="font-sora font-bold text-[.92rem] text-white"><?php echo e($position->expires_at->format('M d, Y')); ?></div>
                            <div class="text-[.68rem] text-[#444] mt-[2px]">
                                <?php if(now()->lt($position->expires_at)): ?>
                                    <?php echo e($remaining->d > 0 ? $remaining->d.'d ' : ''); ?><?php echo e($remaining->h); ?>h <?php echo e($remaining->i); ?>m left
                                <?php else: ?>
                                    Expiring
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    
                    <div class="mb-[12px]">
                        <div class="flex items-center justify-between text-[.72rem] text-[#444] mb-[5px]">
                            <span>Profit Progress</span>
                            <span class="<?php echo e($progressPct >= 100 ? 'text-grn' : 'text-[#aaa]'); ?>"><?php echo e($progressPct); ?>%</span>
                        </div>
                        <div class="w-full bg-[#1a1a1a] rounded-full h-[5px] overflow-hidden">
                            <div class="bg-grn h-[5px] rounded-full transition-all" style="width: <?php echo e($progressPct); ?>%"></div>
                        </div>
                    </div>

                    
                    <div class="mb-[14px]">
                        <div class="flex items-center justify-between text-[.72rem] text-[#444] mb-[5px]">
                            <span>Time Elapsed</span>
                            <span><?php echo e($timePct); ?>%</span>
                        </div>
                        <div class="w-full bg-[#1a1a1a] rounded-full h-[5px] overflow-hidden">
                            <div class="bg-blue2 h-[5px] rounded-full transition-all" style="width: <?php echo e($timePct); ?>%"></div>
                        </div>
                    </div>

                    
                    <div class="flex items-center gap-[9px]">
                        <a href="<?php echo e(route('copyTrading.position', $position->id)); ?>"
                           class="flex-1 py-[10px] rounded-[10px] bg-brand-blue hover:opacity-90 text-white text-[.82rem] font-medium text-center transition-opacity">
                            View Trades
                        </a>
                        <form id="stop-form-<?php echo e($position->id); ?>" action="<?php echo e(route('copyTrading.stop', $position->id)); ?>" method="POST" class="flex-1">
                            <?php echo csrf_field(); ?>
                            <button type="button"
                                    class="stopCopyBtn w-full py-[10px] rounded-[10px] bg-[rgba(255,69,96,.1)] hover:bg-[rgba(255,69,96,.18)] text-red2 text-[.82rem] font-medium transition-colors border border-[rgba(255,69,96,.2)]"
                                    data-id="<?php echo e($position->id); ?>"
                                    data-penalty="<?php echo e($position->expert->early_stop_penalty ?? 0); ?>">
                                Stop Copying
                            </button>
                        </form>
                    </div>

                    
                    <?php if($position->simulatedTrades && $position->simulatedTrades->count() > 0): ?>
                        <div class="mt-[14px] pt-[12px] border-t border-[#1e1e1e]">
                            <div class="text-[.72rem] text-[#444] uppercase tracking-[.07em] mb-[8px]">Recent Trades</div>
                            <div class="grid grid-cols-1 gap-[5px]">
                                <?php $__currentLoopData = $position->simulatedTrades->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="flex items-center justify-between bg-[#161616] rounded-[8px] px-[10px] py-[7px]">
                                        <div class="flex items-center gap-[8px]">
                                            <span class="text-[.7rem] font-bold px-[6px] py-[2px] rounded-[5px] <?php echo e($trade->action === 'buy' ? 'bg-[rgba(0,212,124,.1)] text-grn' : 'bg-[rgba(255,69,96,.1)] text-red2'); ?>">
                                                <?php echo e(strtoupper($trade->action)); ?>

                                            </span>
                                            <span class="text-[.78rem] text-[#aaa]"><?php echo e($trade->asset_name); ?></span>
                                        </div>
                                        <div class="flex items-center gap-[10px]">
                                            <span class="font-sora font-bold text-[.78rem] <?php echo e($trade->profit_loss >= 0 ? 'text-grn' : 'text-red2'); ?>">
                                                <?php echo e($trade->profit_loss >= 0 ? '+' : ''); ?><?php echo \App\Helpers\CurrencyHelper::formatForUser($trade->profit_loss); ?>
                                            </span>
                                            <span class="font-bold text-[.68rem] <?php echo e($trade->result === 'WIN' ? 'text-grn' : 'text-red2'); ?>"><?php echo e($trade->result); ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

    <?php else: ?>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[40px] text-center">
            <i class="fa-solid fa-circle-play text-[#2a2a2a] text-[2.5rem] mb-[14px] block"></i>
            <p class="text-[#aaa] text-[.88rem] mb-[14px]">You have no active copy sessions.</p>
            <a href="<?php echo e(route('copyTrading')); ?>"
               class="inline-flex items-center gap-[7px] bg-[rgba(74,108,247,.12)] border border-[rgba(74,108,247,.2)] text-blue2 text-[.82rem] font-medium px-[18px] py-[10px] rounded-[10px] hover:bg-[rgba(74,108,247,.2)] transition-colors">
                <i class="fa-solid fa-users text-[.75rem]"></i>
                Browse Experts
            </a>
        </div>
    <?php endif; ?>

</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
<script>
document.querySelectorAll('.stopCopyBtn').forEach(function(button) {
    button.addEventListener('click', function() {
        var id      = this.dataset.id;
        var penalty = parseFloat(this.dataset.penalty || 0);
        var msg     = penalty > 0
            ? 'An early stop penalty of ' + penalty + '% will be deducted from your balance. Continue?'
            : 'Your invested amount plus accumulated profit will be credited to your balance.';
        Swal.fire({
            title: 'Stop Copying?',
            text: msg,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#4a6cf7',
            cancelButtonColor: '#1a1a1a',
            confirmButtonText: 'Yes, Stop',
            cancelButtonText: 'Cancel',
            background: '#0d0d0d',
            color: '#fff'
        }).then(function(result) {
            if (result.isConfirmed) document.getElementById('stop-form-' + id).submit();
        });
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\copy_trading\active.blade.php ENDPATH**/ ?>