
<?php $stockPL = $totalStockValue - $totalStockInvested; ?>


<div class="grid grid-cols-2 gap-[9px] mb-[9px]">
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Total Invested</div>
        <div class="font-sora font-bold text-[1.2rem] text-white"><?php echo \App\Helpers\CurrencyHelper::formatForUser($totalStockInvested); ?></div>
    </div>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Current Value</div>
        <div class="font-sora font-bold text-[1.2rem] text-blue2"><?php echo \App\Helpers\CurrencyHelper::formatForUser($totalStockValue); ?></div>
    </div>
    <div class="col-span-2 bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Unrealized P/L</div>
        <div class="font-sora font-bold text-[1.2rem] <?php echo e($stockPL >= 0 ? 'text-grn' : 'text-red2'); ?>">
            <?php echo e($stockPL >= 0 ? '+' : ''); ?><?php echo \App\Helpers\CurrencyHelper::formatForUser($stockPL); ?>
        </div>
    </div>
</div>

<?php if($stockPositions->count() > 0): ?>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
        <div class="flex items-center justify-between px-[15px] py-[12px] border-b border-[#1e1e1e]">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em]">Stock Holdings</div>
            <a href="<?php echo e(route('user.stocks.portfolio')); ?>" class="text-[.72rem] text-blue2">Full Portfolio</a>
        </div>
        <?php $__currentLoopData = $stockPositions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pos): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="flex items-center gap-[14px] px-[15px] py-[14px] border-b border-[#0d0d0d]">
            <div class="w-[46px] h-[46px] rounded-full bg-[#1a1a1a] flex items-center justify-center shrink-0">
                <?php if($pos->asset && $pos->asset->logo_url): ?>
                    <img src="<?php echo e($pos->asset->logo_url); ?>" alt="<?php echo e($pos->asset->symbol); ?>" class="w-full h-full rounded-full object-cover">
                <?php else: ?>
                    <span class="text-[.72rem] font-bold text-[#aaa]"><?php echo e(strtoupper(substr($pos->asset->symbol ?? 'ST', 0, 2))); ?></span>
                <?php endif; ?>
            </div>
            <div class="flex-1 min-w-0">
                <div class="font-medium text-[.95rem] text-white"><?php echo e($pos->asset->symbol ?? 'N/A'); ?></div>
                <div class="text-[.78rem] text-[#444] mt-0.5"><?php echo e(number_format($pos->shares, 4)); ?> shares &middot; <?php echo \App\Helpers\CurrencyHelper::formatForUser($pos->avg_buy_price); ?> avg</div>
            </div>
            <div class="text-right shrink-0">
                <div class="font-medium text-[.95rem] text-white"><?php echo \App\Helpers\CurrencyHelper::formatForUser($pos->current_value); ?></div>
                <div class="text-[.78rem] mt-0.5 <?php echo e($pos->unrealized_pnl >= 0 ? 'text-grn' : 'text-red2'); ?>">
                    <?php echo e($pos->unrealized_pnl >= 0 ? '+' : ''); ?><?php echo \App\Helpers\CurrencyHelper::formatForUser($pos->unrealized_pnl); ?>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php else: ?>
    <?php echo $__env->make('user.trades.partials.empty-state', [
        'icon' => 'chart-bar',
        'title' => 'No stock positions yet',
        'message' => 'Browse available stocks to start building your portfolio.',
        'actionUrl' => route('user.stocks.index'),
        'actionLabel' => 'Browse Stocks',
    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\trades\partials\portfolio-tab-stocks.blade.php ENDPATH**/ ?>