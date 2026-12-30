
<?php
    $allocationTotal = $tradeAllocation->sum();
    $allocationColors = [
        'crypto'  => '#4a6cf7',
        'forex'   => '#6e8efb',
        'stock'   => '#f5c542',
        'etf'     => '#00d47c',
        'index'   => '#ff4560',
        'unknown' => '#333',
    ];
?>


<div class="grid grid-cols-2 gap-[9px] mb-[9px]">
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Invested</div>
        <div class="font-sora font-bold text-[1.2rem] text-white"><?php echo \App\Helpers\CurrencyHelper::formatForUser($totalTradeInvested); ?></div>
    </div>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Unrealized P/L</div>
        <div class="font-sora font-bold text-[1.2rem] <?php echo e($totalUnrealizedPL >= 0 ? 'text-grn' : 'text-red2'); ?>">
            <?php echo e($totalUnrealizedPL >= 0 ? '+' : ''); ?><?php echo \App\Helpers\CurrencyHelper::formatForUser($totalUnrealizedPL); ?>
        </div>
    </div>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Realized P/L</div>
        <div class="font-sora font-bold text-[1.2rem] <?php echo e($realizedPL >= 0 ? 'text-grn' : 'text-red2'); ?>">
            <?php echo e($realizedPL >= 0 ? '+' : ''); ?><?php echo \App\Helpers\CurrencyHelper::formatForUser($realizedPL); ?>
        </div>
    </div>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Open Positions</div>
        <div class="font-sora font-bold text-[1.2rem] text-white"><?php echo e($openTrades->count()); ?></div>
    </div>
</div>


<?php if($allocationTotal > 0): ?>
<div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
    <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[12px]">Asset Allocation</div>
    <div class="flex rounded-full overflow-hidden h-[6px] bg-[#1a1a1a] mb-[12px]">
        <?php $__currentLoopData = $tradeAllocation; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class => $amount): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div style="width: <?php echo e(($amount / $allocationTotal) * 100); ?>%; background: <?php echo e($allocationColors[$class] ?? '#333'); ?>;"
                 title="<?php echo e(ucfirst($class)); ?>: <?php echo \App\Helpers\CurrencyHelper::formatForUser($amount); ?>"></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div class="flex flex-wrap gap-x-[14px] gap-y-[6px]">
        <?php $__currentLoopData = $tradeAllocation; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class => $amount): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="flex items-center gap-1.5">
            <div class="w-2 h-2 rounded-full shrink-0" style="background: <?php echo e($allocationColors[$class] ?? '#333'); ?>;"></div>
            <span class="text-[.72rem] text-[#444] capitalize"><?php echo e($class); ?></span>
            <span class="text-[.72rem] font-medium text-white"><?php echo \App\Helpers\CurrencyHelper::formatForUser($amount); ?></span>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php endif; ?>


<div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[9px] px-0.5">Open Positions</div>

<?php if($positionsByAsset->count() > 0): ?>
    <?php $__currentLoopData = $positionsByAsset; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assetId => $trades): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $asset = $trades->first()->tradingAsset;
            $assetInvested = $trades->sum('amount');
            $assetPL = $trades->sum('unrealized_pl');
        ?>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] mb-[9px] overflow-hidden">
            
            <div class="flex items-center justify-between px-[15px] py-[12px] border-b border-[#1e1e1e]">
                <div class="flex items-center gap-[10px]">
                    <?php if($asset && $asset->logo_url): ?>
                        <img src="<?php echo e($asset->logo_url); ?>" alt="" class="w-[36px] h-[36px] rounded-full bg-[#1a1a1a]" loading="lazy">
                    <?php else: ?>
                        <div class="w-[36px] h-[36px] rounded-full bg-[#1a1a1a] flex items-center justify-center text-[.72rem] font-bold text-[#aaa]">
                            <?php echo e(strtoupper(substr(($asset ? $asset->symbol : '?'), 0, 2))); ?>

                        </div>
                    <?php endif; ?>
                    <div>
                        <div class="font-medium text-[.9rem] text-white"><?php echo e($asset ? $asset->name : 'Unknown'); ?></div>
                        <?php if($asset && $asset->symbol): ?><div class="text-[.72rem] text-[#444]"><?php echo e($asset->symbol); ?></div><?php endif; ?>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-[.68rem] text-[#444] mb-0.5">Net P/L</div>
                    <?php echo $__env->make('user.trades.partials.pnl-display', ['value' => $assetPL], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
            </div>
            
            <?php $__currentLoopData = $trades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('user.trades.show', $trade->id)); ?>" class="flex items-center justify-between px-[15px] py-[11px] border-b border-[#161616] active:bg-[#161616] transition-colors">
                <div class="flex items-center gap-[10px]">
                    <div class="w-[32px] h-[32px] rounded-[8px] flex items-center justify-center text-[.65rem] font-bold <?php echo e($trade->action === 'buy' ? 'bg-[rgba(0,212,124,.1)] text-grn' : 'bg-[rgba(255,69,96,.1)] text-red2'); ?>">
                        <?php echo e(strtoupper($trade->action)); ?>

                    </div>
                    <div>
                        <div class="font-medium text-[.88rem] text-white"><?php echo \App\Helpers\CurrencyHelper::formatForUser($trade->amount); ?></div>
                        <div class="text-[.72rem] text-[#444]"><?php echo e($trade->leverage); ?>x leverage</div>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <?php echo $__env->make('user.trades.partials.pnl-display', ['value' => $trade->unrealized_pl, 'size' => 'sm'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    <i class="fa-solid fa-chevron-right text-[#333] text-[.65rem]"></i>
                </div>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <div class="px-[15px] py-[8px] text-[.72rem] text-[#444]">
                <?php echo e($trades->count()); ?> position<?php echo e($trades->count() !== 1 ? 's' : ''); ?> &middot; <?php echo \App\Helpers\CurrencyHelper::formatForUser($assetInvested); ?> invested
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php else: ?>
    <?php echo $__env->make('user.trades.partials.empty-state', [
        'icon' => 'chart-bar',
        'title' => 'No open trades',
        'message' => 'You have no open live trades. Start trading to build your portfolio.',
        'actionUrl' => route('trade'),
        'actionLabel' => 'Start Trading',
    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php endif; ?>


<?php if($recentClosed->count() > 0): ?>
<div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mt-[9px]">
    <div class="flex items-center justify-between mb-[12px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em]">Recent Activity</div>
        <a href="<?php echo e(route('user.trades.history')); ?>" class="text-[.72rem] text-blue2">View All</a>
    </div>
    <div class="space-y-[12px]">
        <?php $__currentLoopData = $recentClosed; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $asset = $trade->tradingAsset; ?>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-[10px] min-w-0">
                    <?php if($asset && $asset->logo_url): ?>
                        <img src="<?php echo e($asset->logo_url); ?>" alt="" class="w-[28px] h-[28px] rounded-full bg-[#1a1a1a] shrink-0" loading="lazy">
                    <?php else: ?>
                        <div class="w-[28px] h-[28px] rounded-full bg-[#1a1a1a] flex items-center justify-center text-[.65rem] font-bold text-[#aaa] shrink-0">
                            <?php echo e(strtoupper(substr(($asset ? $asset->symbol : $trade->asset_name) ?? '?', 0, 2))); ?>

                        </div>
                    <?php endif; ?>
                    <div class="min-w-0">
                        <div class="text-[.82rem] font-medium text-white truncate"><?php echo e($asset ? $asset->name : $trade->asset_name); ?></div>
                        <div class="text-[.7rem] text-[#444]"><?php echo e(\Carbon\Carbon::parse($trade->settled_at ?? $trade->updated_at)->diffForHumans()); ?></div>
                    </div>
                </div>
                <?php echo $__env->make('user.trades.partials.pnl-display', ['value' => $trade->profit_loss, 'size' => 'sm'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php endif; ?>


<?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\trades\partials\portfolio-tab-trading.blade.php ENDPATH**/ ?>