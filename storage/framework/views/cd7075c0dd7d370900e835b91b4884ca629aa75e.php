
<?php
    $asset = $trade->tradingAsset ?? null;
    $tradeType = $trade->trade_type ?? 'binary';
    $isSpot = $tradeType === 'spot';
    $isClosed = $trade->status === 'closed';
    $detailUrl = route('user.trades.show', $trade->id);
?>

<a href="<?php echo e($detailUrl); ?>" class="block bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden hover:border-[#2a2a2a] transition-colors" aria-label="Trade <?php echo e($trade->asset_name); ?> — <?php echo e(ucfirst($trade->action)); ?> — <?php echo e(ucfirst($trade->status)); ?>">
    
    <div class="px-[15px] py-[11px] flex items-center justify-between border-b border-[#1a1a1a]">
        <div class="flex items-center gap-2.5 min-w-0">
            <?php echo $__env->make('user.trades.partials.asset-cell', ['trade' => $trade], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
        <div class="flex items-center gap-1.5 shrink-0">
            <span class="px-1.5 py-0.5 text-[10px] font-semibold rounded-[6px] <?php echo e($tradeType === 'binary' ? 'bg-[rgba(0,212,156,.1)] text-acc' : 'bg-[rgba(74,108,247,.1)] text-blue2'); ?>">
                <?php echo e(ucfirst($tradeType)); ?>

            </span>
            <?php if($trade->is_demo): ?>
                <span class="px-1.5 py-0.5 text-[10px] font-semibold rounded-[6px] bg-[rgba(245,197,66,.08)] text-[#f5c542]">DEMO</span>
            <?php endif; ?>
            <span class="px-1.5 py-0.5 text-[10px] font-semibold rounded-[6px] uppercase <?php echo e($trade->action === 'buy' ? 'bg-[rgba(0,212,124,.1)] text-grn' : 'bg-[rgba(255,69,96,.1)] text-red2'); ?>">
                <?php echo e($trade->action); ?>

            </span>
        </div>
    </div>

    
    <div class="px-[15px] py-[11px]">
        <div class="grid grid-cols-3 gap-[9px]">
            
            <div>
                <p class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-0.5">Amount</p>
                <p class="font-sora text-[.88rem] font-semibold text-white"><?php echo \App\Helpers\CurrencyHelper::formatForUser($trade->amount); ?></p>
            </div>
            
            <div>
                <p class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-0.5">Leverage</p>
                <p class="font-sora text-[.88rem] font-semibold text-white"><?php echo e($trade->leverage); ?>x</p>
            </div>
            
            <div>
                <p class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-0.5">Entry</p>
                <p class="font-sora text-[.82rem] text-[#aaa]">
                    <?php if($trade->entry_price): ?> <?php echo \App\Helpers\CurrencyHelper::formatForUser($trade->entry_price); ?> <?php else: ?> — <?php endif; ?>
                </p>
            </div>
        </div>
    </div>

    
    <div class="px-[15px] py-[10px] bg-[#0d0d0d] border-t border-[#1a1a1a] flex items-center justify-between">
        <div class="flex items-center gap-2">
            
            <span class="px-2 py-0.5 text-[10px] font-medium rounded-full <?php echo e($isClosed ? 'bg-[#1a1a1a] text-[#444]' : 'bg-[rgba(0,212,156,.1)] text-acc'); ?>">
                <?php echo e(ucfirst($trade->status)); ?>

            </span>
            
            <?php if($trade->result === 'WIN'): ?>
                <span class="px-2 py-0.5 text-[10px] font-medium rounded-full bg-[rgba(0,212,124,.1)] text-grn">WIN</span>
            <?php elseif($trade->result === 'LOSS'): ?>
                <span class="px-2 py-0.5 text-[10px] font-medium rounded-full bg-[rgba(255,69,96,.1)] text-red2">LOSS</span>
            <?php else: ?>
                <span class="px-2 py-0.5 text-[10px] font-medium rounded-full bg-[rgba(245,197,66,.08)] text-[#f5c542]">PENDING</span>
            <?php endif; ?>
        </div>
        
        <?php echo $__env->make('user.trades.partials.pnl-display', ['value' => $trade->profit_loss, 'size' => 'base'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>

    
    <div class="px-[15px] py-[8px] border-t border-[#161616] flex items-center justify-between text-[.72rem] text-[#444]">
        <span title="<?php echo e(\Carbon\Carbon::parse($trade->created_at)->format('Y-m-d H:i:s')); ?>"><?php echo e(\Carbon\Carbon::parse($trade->created_at)->diffForHumans()); ?></span>
        <?php if($isClosed && $trade->settled_by): ?>
            <span>Settled by <?php echo e(ucfirst($trade->settled_by)); ?></span>
        <?php elseif(!$isClosed && $trade->expires_at): ?>
            <span class="countdown-timer text-[#f5c542] font-sora font-medium" data-expiry="<?php echo e(\Carbon\Carbon::parse($trade->expires_at)->timestamp); ?>" aria-live="polite"></span>
        <?php endif; ?>
    </div>
</a>
<?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\trades\partials\trade-card-mobile.blade.php ENDPATH**/ ?>