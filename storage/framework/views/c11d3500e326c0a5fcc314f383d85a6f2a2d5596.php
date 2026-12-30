
<?php
    $iconMap = [
        'BTC'  => ['fa-brands fa-bitcoin',       'linear-gradient(135deg,#f7931a,#e8820c)'],
        'ETH'  => ['fa-brands fa-ethereum',       'linear-gradient(135deg,#627eea,#4a5fc7)'],
        'SOL'  => ['fa-solid fa-bars-staggered',  'linear-gradient(135deg,#9945ff,#7733dd)'],
        'XRP'  => ['fa-solid fa-droplet',         'linear-gradient(135deg,#00aae4,#0077b6)'],
        'BNB'  => ['fa-solid fa-cubes',           'linear-gradient(135deg,#f0b90b,#c19407)'],
        'USDT' => ['fa-solid fa-dollar-sign',     'linear-gradient(135deg,#26a17b,#1a8060)'],
        'USDC' => ['fa-solid fa-dollar-sign',     'linear-gradient(135deg,#2775ca,#1c5ea7)'],
        'LTC'  => ['fa-solid fa-litecoin-sign',   'linear-gradient(135deg,#a0a0a0,#6e6e6e)'],
        'ADA'  => ['fa-solid fa-a',               'linear-gradient(135deg,#0d1e4f,#1a3a7a)'],
        'DOT'  => ['fa-solid fa-circle-dot',      'linear-gradient(135deg,#e6007a,#b00060)'],
        'LINK' => ['fa-solid fa-link',            'linear-gradient(135deg,#2a5ada,#1a44c0)'],
        'BCH'  => ['fa-solid fa-b',               'linear-gradient(135deg,#0ac18e,#07906b)'],
        'XLM'  => ['fa-solid fa-star',            'linear-gradient(135deg,#14b6e7,#0d8aae)'],
        'AAVE' => ['fa-solid fa-ghost',           'linear-gradient(135deg,#b6509e,#8e3a7c)'],
        'USD'  => ['fa-solid fa-dollar-sign',     'linear-gradient(135deg,#4a6cf7,#6e8efb)'],
    ];
    $coinIcon = function(string $sym) use ($iconMap): array {
        return $iconMap[strtoupper($sym)] ?? ['fa-solid fa-circle-dollar-to-slot', 'linear-gradient(135deg,#444,#666)'];
    };
?>


<div class="grid grid-cols-2 gap-[9px] mb-[9px]">
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Holdings Value</div>
        <div class="font-sora font-bold text-[1.2rem] text-blue2"><?php echo \App\Helpers\CurrencyHelper::formatForUser($totalCryptoValue); ?></div>
    </div>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Unrealized P/L</div>
        <div class="font-sora font-bold text-[1.2rem] <?php echo e($totalCryptoPL >= 0 ? 'text-grn' : 'text-red2'); ?>">
            <?php echo e($totalCryptoPL >= 0 ? '+' : ''); ?><?php echo \App\Helpers\CurrencyHelper::formatForUser($totalCryptoPL); ?>
        </div>
    </div>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Total Swaps</div>
        <div class="font-sora font-bold text-[1.2rem] text-white"><?php echo e($totalSwapCount); ?></div>
    </div>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Fees Paid</div>
        <div class="font-sora font-bold text-[1.2rem] text-[#aaa]"><?php echo \App\Helpers\CurrencyHelper::formatForUser($totalSwapFees); ?></div>
    </div>
</div>


<div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[9px] px-0.5">Current Holdings</div>

<?php if($cryptoHoldings->count() > 0): ?>
    <div class="space-y-[7px] mb-[9px]">
        <?php $__currentLoopData = $cryptoHoldings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $sym = strtoupper($h->asset->symbol);
                [$icon, $grad] = $coinIcon($sym);
                $pl    = $h->unrealized_pl;
                $plPct = $h->pl_pct;
                $isUp  = $pl >= 0;
            ?>
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] px-[15px] py-[13px]">
                <div class="flex items-center justify-between gap-3">
                    
                    <div class="flex items-center gap-[10px] shrink-0">
                        <div class="w-[40px] h-[40px] rounded-full flex items-center justify-center shrink-0"
                             style="background: <?php echo e($grad); ?>">
                            <i class="<?php echo e($icon); ?> text-white text-[.88rem]"></i>
                        </div>
                        <div>
                            <div class="text-[.92rem] font-semibold text-white"><?php echo e($sym); ?></div>
                            <div class="text-[.72rem] text-[#444]">
                                <?php echo e(number_format($h->balance, 8, '.', '')); ?> <?php echo e($sym); ?>

                            </div>
                        </div>
                    </div>

                    
                    <div class="text-right">
                        <div class="font-sora font-bold text-[1.05rem] text-white"><?php echo \App\Helpers\CurrencyHelper::formatForUser($h->current_value); ?></div>
                        <div class="text-[.78rem] font-medium <?php echo e($isUp ? 'text-grn' : 'text-red2'); ?>">
                            <?php echo e($isUp ? '+' : ''); ?><?php echo \App\Helpers\CurrencyHelper::formatForUser($pl); ?>
                            <span class="text-[.68rem] opacity-70">(<?php echo e($isUp ? '+' : ''); ?><?php echo e(number_format($plPct, 2)); ?>%)</span>
                        </div>
                        <div class="text-[.68rem] text-[#444] mt-0.5">
                            <?php echo \App\Helpers\CurrencyHelper::formatForUser($h->current_price); ?> / <?php echo e($sym); ?> &middot; avg <?php echo \App\Helpers\CurrencyHelper::formatForUser($h->avg_cost); ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php else: ?>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[20px] text-center mb-[9px]">
        <div class="text-[.82rem] text-[#444]">No crypto holdings yet</div>
    </div>
<?php endif; ?>


<a href="<?php echo e(route('user.convert')); ?>"
   class="flex items-center justify-between bg-[#111] border border-[#1e1e1e] rounded-[13px] px-[15px] py-[12px] mb-[9px] group hover:border-blue2/30 transition-colors">
    <div class="flex items-center gap-[10px]">
        <div class="w-[36px] h-[36px] rounded-full flex items-center justify-center" style="background:linear-gradient(135deg,#4a6cf7,#6e8efb)">
            <i class="fa-solid fa-arrows-rotate text-white text-[.82rem]"></i>
        </div>
        <div>
            <div class="text-[.88rem] font-medium text-white">New Swap</div>
            <div class="text-[.72rem] text-[#444]">Go to Convert</div>
        </div>
    </div>
    <i class="fa-solid fa-chevron-right text-[#444] text-[.78rem] group-hover:text-[#aaa] transition-colors"></i>
</a>


<div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[9px] px-0.5">Swap History</div>

<?php if($swapHistory->count() > 0): ?>
    <div class="space-y-[7px]">
        <?php $__currentLoopData = $swapHistory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $swap): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                [$fromIcon, $fromGrad] = $coinIcon($swap->source);
                [$toIcon,   $toGrad]   = $coinIcon($swap->dest);
            ?>
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] px-[15px] py-[12px]">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-[10px] shrink-0">
                        <div class="relative shrink-0">
                            <div class="w-[36px] h-[36px] rounded-full flex items-center justify-center"
                                 style="background: <?php echo e($fromGrad); ?>">
                                <i class="<?php echo e($fromIcon); ?> text-white text-[.8rem]"></i>
                            </div>
                            <div class="absolute -bottom-[2px] -right-[6px] w-[20px] h-[20px] rounded-full flex items-center justify-center border-2 border-[#111]"
                                 style="background: <?php echo e($toGrad); ?>">
                                <i class="<?php echo e($toIcon); ?> text-white text-[.6rem]"></i>
                            </div>
                        </div>
                        <div class="ml-[6px]">
                            <div class="text-[.85rem] font-medium text-white">
                                <?php echo e(strtoupper($swap->source)); ?> → <?php echo e(strtoupper($swap->dest)); ?>

                            </div>
                            <div class="text-[.72rem] text-[#444]"><?php echo e($swap->created_at->diffForHumans()); ?></div>
                        </div>
                    </div>
                    <div class="text-right shrink-0">
                        <div class="text-[.88rem] font-semibold text-white">
                            <?php echo e(number_format($swap->amount, 8, '.', '')); ?>

                            <span class="text-[.7rem] font-normal text-[#444]"><?php echo e(strtoupper($swap->source)); ?></span>
                        </div>
                        <div class="text-[.78rem] text-[#4a6cf7]">
                            → <?php echo e(number_format($swap->quantity, 8, '.', '')); ?>

                            <span class="text-[.65rem] text-[#444]"><?php echo e(strtoupper($swap->dest)); ?></span>
                        </div>
                        <?php if(!empty($swap->fee_amount) && $swap->fee_amount > 0): ?>
                            <div class="text-[.65rem] text-[#444] mt-0.5">Fee <?php echo \App\Helpers\CurrencyHelper::formatForUser($swap->fee_amount); ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php else: ?>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[30px] text-center">
        <i class="fa-solid fa-arrows-rotate text-[#333] text-[2rem] mb-[12px] block"></i>
        <div class="text-[.88rem] text-[#444]">No swaps yet</div>
        <div class="text-[.75rem] text-[#333] mt-1">Your swap history will appear here</div>
    </div>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\trades\partials\portfolio-tab-crypto-swaps.blade.php ENDPATH**/ ?>