
<?php $preIpoPL = $totalPreIpoValue - $totalPreIpoCost; ?>


<div class="grid grid-cols-2 gap-[9px] mb-[9px]">
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Holdings</div>
        <div class="font-sora font-bold text-[1.2rem] text-white"><?php echo e($preIpoHoldings->count()); ?></div>
    </div>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Total Cost</div>
        <div class="font-sora font-bold text-[1.2rem] text-blue2"><?php echo \App\Helpers\CurrencyHelper::formatForUser($totalPreIpoCost); ?></div>
    </div>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Current Value</div>
        <div class="font-sora font-bold text-[1.2rem] text-white"><?php echo \App\Helpers\CurrencyHelper::formatForUser($totalPreIpoValue); ?></div>
    </div>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Unrealized P/L</div>
        <div class="font-sora font-bold text-[1.2rem] <?php echo e($preIpoPL >= 0 ? 'text-grn' : 'text-red2'); ?>">
            <?php echo e($preIpoPL >= 0 ? '+' : ''); ?><?php echo \App\Helpers\CurrencyHelper::formatForUser($preIpoPL); ?>
        </div>
    </div>
</div>

<?php if($preIpoHoldings->count() > 0): ?>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
        <?php $__currentLoopData = $preIpoHoldings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $holding): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $pnl = $holding->unrealized_pnl ?? 0; ?>
            <div class="flex items-center gap-[14px] px-[15px] py-[14px] border-b border-[#0d0d0d]">
                <div class="w-[46px] h-[46px] rounded-full bg-[#1a1a1a] flex items-center justify-center shrink-0">
                    <?php if($holding->company && $holding->company->logo): ?>
                        <img src="<?php echo e(asset('storage/app/public/' . $holding->company->logo)); ?>" alt="" class="w-full h-full rounded-full object-cover">
                    <?php else: ?>
                        <span class="text-[.72rem] font-bold text-[#aaa]"><?php echo e(strtoupper(substr($holding->company->symbol ?? $holding->company->name ?? '?', 0, 2))); ?></span>
                    <?php endif; ?>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="font-medium text-[.95rem] text-white"><?php echo e($holding->company->name ?? 'Unknown'); ?></div>
                    <div class="text-[.78rem] text-[#444] mt-0.5"><?php echo e(number_format($holding->shares)); ?> shares &middot; <?php echo \App\Helpers\CurrencyHelper::formatForUser($holding->purchase_price); ?> avg</div>
                </div>
                <div class="text-right shrink-0">
                    <div class="font-medium text-[.95rem] text-white"><?php echo \App\Helpers\CurrencyHelper::formatForUser($holding->current_value ?? 0); ?></div>
                    <div class="text-[.78rem] mt-0.5 <?php echo e($pnl >= 0 ? 'text-grn' : 'text-red2'); ?>">
                        <?php echo e($pnl >= 0 ? '+' : ''); ?><?php echo \App\Helpers\CurrencyHelper::formatForUser($pnl); ?>
                        <?php if($holding->unrealized_pnl_percent): ?>
                            (<?php echo e($pnl >= 0 ? '+' : ''); ?><?php echo e(number_format($holding->unrealized_pnl_percent, 1)); ?>%)
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php else: ?>
    <?php echo $__env->make('user.trades.partials.empty-state', [
        'icon' => 'building',
        'title' => 'No Pre-IPO holdings',
        'message' => 'You haven\'t purchased any Pre-IPO shares yet.',
        'actionUrl' => route('user.pre-ipo.index'),
        'actionLabel' => 'Browse Pre-IPO',
    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php endif; ?>


<?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\trades\partials\portfolio-tab-pre-ipo.blade.php ENDPATH**/ ?>