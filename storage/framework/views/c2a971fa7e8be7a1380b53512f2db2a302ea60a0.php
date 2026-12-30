
<?php
    $allocationTotal = $categoryAllocation->sum();
    $categoryColors = [
        'Trading'      => '#4a6cf7',
        'Investments'  => '#6e8efb',
        'Copy Trading' => '#f5c542',
        'Pre-IPO'      => '#00d47c',
        'NFTs'         => '#ff4560',
    ];
?>


<div class="grid grid-cols-2 gap-[9px] mb-[9px]">
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Account Balance</div>
        <div class="font-sora font-bold text-[1.2rem] text-blue2"><?php echo \App\Helpers\CurrencyHelper::formatForUser($user->account_bal ?? 0); ?></div>
        <div class="text-[.72rem] text-[#444] mt-0.5">Available cash</div>
    </div>
    <?php if(!empty($tabs['loans']) && $totalLoanOutstanding > 0): ?>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Outstanding Loans</div>
        <div class="font-sora font-bold text-[1.2rem] text-red2"><?php echo \App\Helpers\CurrencyHelper::formatForUser($totalLoanOutstanding); ?></div>
        <div class="text-[.72rem] text-[#444] mt-0.5"><?php echo e($activeLoans->count()); ?> active loan<?php echo e($activeLoans->count() !== 1 ? 's' : ''); ?></div>
    </div>
    <?php endif; ?>
</div>


<?php if($allocationTotal > 0): ?>
<div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
    <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[14px]">Portfolio Allocation</div>
    <div class="flex rounded-full overflow-hidden h-[6px] bg-[#1a1a1a] mb-[14px]" role="img" aria-label="Portfolio allocation breakdown">
        <?php $__currentLoopData = $categoryAllocation; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category => $amount): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $color = $categoryColors[$category] ?? '#333'; ?>
            <div style="width: <?php echo e(($amount / $allocationTotal) * 100); ?>%; background: <?php echo e($color); ?>;"
                 title="<?php echo e($category); ?>: <?php echo \App\Helpers\CurrencyHelper::formatForUser($amount); ?>"></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div class="grid grid-cols-2 gap-[9px]">
        <?php $__currentLoopData = $categoryAllocation; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category => $amount): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $color = $categoryColors[$category] ?? '#333'; ?>
            <div class="flex items-center gap-2">
                <div class="w-2 h-2 rounded-full shrink-0" style="background: <?php echo e($color); ?>;"></div>
                <div class="min-w-0">
                    <span class="text-[.72rem] text-[#444] block truncate"><?php echo e($category); ?></span>
                    <span class="font-sora font-semibold text-[.82rem] text-white"><?php echo \App\Helpers\CurrencyHelper::formatForUser($amount); ?></span>
                    <span class="text-[.68rem] text-[#444]">(<?php echo e(number_format(($amount / $allocationTotal) * 100, 1)); ?>%)</span>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php endif; ?>


<div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
    <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[14px]">Active Positions</div>
    <div class="space-y-[10px]">
        <?php if(!empty($tabs['trading'])): ?>
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2 text-[.82rem] text-[#aaa]"><i class="fa-solid fa-chart-bar text-[.75rem] text-[#444] w-4"></i> Open Trades</div>
            <span class="font-sora font-semibold text-[.88rem] text-white"><?php echo e($openTrades->count()); ?></span>
        </div>
        <?php endif; ?>
        <?php if(!empty($tabs['investments'])): ?>
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2 text-[.82rem] text-[#aaa]"><i class="fa-solid fa-money-bills text-[.75rem] text-[#444] w-4"></i> Active Plans</div>
            <span class="font-sora font-semibold text-[.88rem] text-white"><?php echo e($activePlans->count()); ?></span>
        </div>
        <?php endif; ?>
        <?php if(!empty($tabs['copy_trading'])): ?>
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2 text-[.82rem] text-[#aaa]"><i class="fa-solid fa-copy text-[.75rem] text-[#444] w-4"></i> Copy Positions</div>
            <span class="font-sora font-semibold text-[.88rem] text-white"><?php echo e($activeCopyPositions->count()); ?></span>
        </div>
        <?php endif; ?>
        <?php if(!empty($tabs['pre_ipo'])): ?>
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2 text-[.82rem] text-[#aaa]"><i class="fa-solid fa-building text-[.75rem] text-[#444] w-4"></i> Pre-IPO Holdings</div>
            <span class="font-sora font-semibold text-[.88rem] text-white"><?php echo e($preIpoHoldings->count()); ?></span>
        </div>
        <?php endif; ?>
        <?php if(!empty($tabs['nfts'])): ?>
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2 text-[.82rem] text-[#aaa]"><i class="fa-solid fa-gem text-[.75rem] text-[#444] w-4"></i> NFTs Owned</div>
            <span class="font-sora font-semibold text-[.88rem] text-white"><?php echo e($ownedNfts->count()); ?></span>
        </div>
        <?php endif; ?>
    </div>
</div>


<?php if($allocationTotal <= 0): ?>
<div class="text-center py-8 text-[#444]">
    <i class="fa-solid fa-grip text-[2rem] block mb-[10px] opacity-20"></i>
    <p class="text-[.84rem]">No active investments across any module.</p>
</div>
<?php endif; ?>


<?php if(($user->demo_bal ?? 0) > 0): ?>
<div class="bg-[rgba(245,197,66,.04)] border border-[rgba(245,197,66,.12)] rounded-[9px] p-[10px] p-[12px]">
    <div class="flex items-center gap-2">
        <i class="fa-solid fa-triangle-exclamation text-[#f5c542] text-[.82rem]"></i>
        <span class="text-[.74rem] text-[#777]">Demo Balance: <span class="text-ylw font-medium"><?php echo \App\Helpers\CurrencyHelper::formatForUser($user->demo_bal); ?></span></span>
    </div>
</div>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\trades\partials\portfolio-tab-overview.blade.php ENDPATH**/ ?>