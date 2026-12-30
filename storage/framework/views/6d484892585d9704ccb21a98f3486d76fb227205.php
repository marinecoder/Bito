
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
    <?php if (isset($component)) { $__componentOriginald4c8f106e1e33ab85c5d037c2504e2574c1b0975 = $component; } ?>
<?php $component = $__env->getContainer()->make(App\View\Components\Alert::class, []); ?>
<?php $component->withName('alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald4c8f106e1e33ab85c5d037c2504e2574c1b0975)): ?>
<?php $component = $__componentOriginald4c8f106e1e33ab85c5d037c2504e2574c1b0975; ?>
<?php unset($__componentOriginald4c8f106e1e33ab85c5d037c2504e2574c1b0975); ?>
<?php endif; ?>

    
    <?php echo $__env->make('user.partials.ticker-tape', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('user.partials.quick-nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<div class="inner-page">

    
    <div class="inner-hdr">
        <div class="inner-back" onclick="history.back()"><i class="fa-solid fa-chevron-left"></i></div>
        <div class="inner-title">Open Positions</div>
    </div>

    
    <div class="grid grid-cols-2 gap-[9px] mb-[9px]">
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Total Open</div>
            <div class="font-sora font-bold text-[1.2rem] text-white"><?php echo e($stats['total']); ?></div>
        </div>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Binary Open</div>
            <div class="font-sora font-bold text-[1.2rem] text-white"><?php echo e($stats['binary']); ?></div>
        </div>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Spot Open</div>
            <div class="font-sora font-bold text-[1.2rem] text-white"><?php echo e($stats['spot']); ?></div>
        </div>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Capital at Risk</div>
            <div class="font-sora font-bold text-[1.2rem] text-blue2"><?php echo e(\App\Helpers\CurrencyHelper::formatForUser($stats['capital_at_risk'])); ?></div>
        </div>
    </div>

    
    <?php
        $currentType = request('type', 'all');
        $currentDemo = request('demo', 'all');
    ?>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-[9px]">
        <div class="flex items-center gap-[7px] overflow-x-auto scrollbar-none" role="group" aria-label="Filter by trade type">
            <?php $__currentLoopData = ['all' => 'All Positions', 'binary' => 'Binary', 'spot' => 'Spot']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $count = $key === 'all' ? $stats['total'] : ($key === 'binary' ? $stats['binary'] : $stats['spot']);
                    $isActive = $currentType === $key;
                ?>
                <a href="<?php echo e(route('user.trades.positions', array_merge(request()->except('type'), $key !== 'all' ? ['type' => $key] : []))); ?>"
                   class="inline-flex items-center gap-1.5 px-[13px] py-[6px] text-[.75rem] font-medium rounded-[20px] whitespace-nowrap flex-shrink-0 transition-all <?php echo e($isActive ? 'bg-[rgba(74,108,247,.12)] border border-[rgba(74,108,247,.5)] text-blue2' : 'bg-[#111] border border-[#1e1e1e] text-[#444] hover:border-[#2a2a2a] hover:text-[#aaa]'); ?>"
                   aria-pressed="<?php echo e($isActive ? 'true' : 'false'); ?>">
                    <?php echo e($label); ?>

                    <span class="px-1.5 py-0.5 text-[10px] font-bold rounded-full <?php echo e($isActive ? 'bg-[rgba(74,108,247,.2)] text-blue2' : 'bg-[#1a1a1a] text-[#444]'); ?>"><?php echo e($count); ?></span>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="flex items-center gap-[7px]" role="group" aria-label="Filter demo or live">
            <?php $__currentLoopData = ['all' => 'All', 'live' => 'Live', 'demo' => 'Demo']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $isActive = $currentDemo === $key; ?>
                <a href="<?php echo e(route('user.trades.positions', array_merge(request()->except('demo'), $key !== 'all' ? ['demo' => $key] : []))); ?>"
                   class="inline-flex items-center px-[13px] py-[6px] text-[.72rem] font-medium rounded-[20px] transition-all <?php echo e($isActive ? 'bg-[rgba(74,108,247,.12)] border border-[rgba(74,108,247,.5)] text-blue2' : 'bg-[#111] border border-[#1e1e1e] text-[#444] hover:border-[#2a2a2a] hover:text-[#aaa]'); ?>"
                   aria-pressed="<?php echo e($isActive ? 'true' : 'false'); ?>">
                    <?php echo e($label); ?>

                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    <?php if($openTrades->count() > 0): ?>

        
        <?php if($spotTrades->count() > 0 && ($currentType === 'all' || $currentType === 'spot')): ?>
            <div class="mb-[9px]">
                <div class="flex items-center gap-2 mb-[9px]">
                    <i class="fa-solid fa-chart-bar text-blue2 text-[.82rem]"></i>
                    <span class="text-[.68rem] text-[#444] uppercase tracking-[.07em] font-medium">Spot Positions</span>
                    <span class="px-1.5 py-0.5 text-[10px] font-bold rounded-full bg-[rgba(74,108,247,.1)] text-blue2"><?php echo e($spotTrades->count()); ?></span>
                </div>
                <div class="space-y-[9px]">
                    <?php $__currentLoopData = $spotTrades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $asset = $trade->tradingAsset;
                            $currentPrice = $asset ? $asset->price : null;
                            $isBuy = $trade->action === 'buy';
                            $priceUp = $currentPrice && $trade->entry_price
                                ? ($isBuy ? $currentPrice >= $trade->entry_price : $currentPrice <= $trade->entry_price)
                                : null;
                        ?>
                        <article class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden <?php echo e($trade->close_requested_at ? 'border-l-4 border-l-[#f5c542]' : ''); ?>"
                                 aria-label="Spot position for <?php echo e($asset ? $asset->name : $trade->asset_name); ?>">
                            <div class="p-[15px]">
                                
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-[12px]">
                                    <div class="flex items-center gap-3">
                                        <?php if($asset && $asset->logo_url): ?>
                                            <img src="<?php echo e($asset->logo_url); ?>" alt="" class="w-[34px] h-[34px] rounded-full bg-[#1a1a1a]" loading="lazy">
                                        <?php else: ?>
                                            <div class="w-[34px] h-[34px] rounded-full bg-[#1a1a1a] flex items-center justify-center text-xs font-bold text-[#aaa]">
                                                <?php echo e(strtoupper(substr(($asset ? $asset->symbol : $trade->asset_name) ?? '?', 0, 2))); ?>

                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <div class="flex items-center gap-2">
                                                <span class="text-[.88rem] font-semibold text-white"><?php echo e($asset ? $asset->name : $trade->asset_name); ?></span>
                                                <?php if($asset && $asset->symbol): ?>
                                                    <span class="text-[.72rem] text-[#444]"><?php echo e($asset->symbol); ?></span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="flex items-center gap-1.5 mt-0.5">
                                                <span class="inline-flex items-center gap-1 text-[.75rem] font-semibold uppercase <?php echo e($isBuy ? 'text-grn' : 'text-red2'); ?>">
                                                    <i class="fa-solid <?php echo e($isBuy ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down'); ?> text-[.7rem]"></i>
                                                    <?php echo e($trade->action); ?>

                                                </span>
                                                <?php if($trade->is_demo): ?>
                                                    <span class="px-1.5 py-0.5 text-[10px] font-semibold rounded-[6px] bg-[rgba(245,197,66,.08)] text-[#f5c542]">DEMO</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>

                                    
                                    <div class="text-left sm:text-right" aria-live="polite">
                                        <span class="text-[.68rem] text-[#444] block">Unrealized P/L</span>
                                        <span class="font-sora font-bold text-[1.1rem] <?php echo e(($trade->unrealized_pl ?? 0) >= 0 ? 'text-grn' : 'text-red2'); ?>">
                                            <?php echo e(($trade->unrealized_pl ?? 0) >= 0 ? '+' : ''); ?><?php echo \App\Helpers\CurrencyHelper::formatForUser($trade->unrealized_pl ?? 0); ?>
                                        </span>
                                    </div>
                                </div>

                                
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-[9px] mb-[12px]">
                                    <div class="bg-[#161616] border border-[#1e1e1e] rounded-[10px] p-[10px]">
                                        <span class="text-[.68rem] text-[#444] uppercase tracking-[.07em] block mb-0.5">Entry</span>
                                        <span class="font-sora text-[.82rem] font-medium text-white"><?php echo e($trade->entry_price ? \App\Helpers\CurrencyHelper::formatForUser($trade->entry_price) : '—'); ?></span>
                                    </div>
                                    <div class="bg-[#161616] border border-[#1e1e1e] rounded-[10px] p-[10px]">
                                        <span class="text-[.68rem] text-[#444] uppercase tracking-[.07em] block mb-0.5">Current</span>
                                        <span class="font-sora text-[.82rem] font-medium <?php echo e($priceUp === true ? 'text-grn' : ($priceUp === false ? 'text-red2' : 'text-white')); ?>">
                                            <?php echo e($currentPrice ? \App\Helpers\CurrencyHelper::formatForUser($currentPrice) : '—'); ?>

                                        </span>
                                    </div>
                                    <div class="bg-[#161616] border border-[#1e1e1e] rounded-[10px] p-[10px]">
                                        <span class="text-[.68rem] text-[#444] uppercase tracking-[.07em] block mb-0.5">Amount</span>
                                        <span class="font-sora text-[.82rem] font-medium text-white"><?php echo \App\Helpers\CurrencyHelper::formatForUser($trade->amount); ?></span>
                                    </div>
                                    <div class="bg-[#161616] border border-[#1e1e1e] rounded-[10px] p-[10px]">
                                        <span class="text-[.68rem] text-[#444] uppercase tracking-[.07em] block mb-0.5">Leverage</span>
                                        <span class="font-sora text-[.82rem] font-medium text-white"><?php echo e($trade->leverage); ?>x</span>
                                    </div>
                                </div>

                                
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pt-[12px] border-t border-[#1e1e1e]">
                                    <span class="text-[.72rem] text-[#444]">
                                        Opened <?php echo e(\Carbon\Carbon::parse($trade->created_at)->diffForHumans()); ?>

                                    </span>
                                    <div class="flex items-center gap-2">
                                        <a href="<?php echo e(route('user.trades.show', $trade->id)); ?>" class="text-[.75rem] text-blue2 hover:underline font-medium">
                                            View Details
                                        </a>
                                        <?php if(!$trade->close_requested_at): ?>
                                            <form method="POST" action="<?php echo e(route('trades.requestClose')); ?>" onsubmit="return confirm('Close this spot position?')">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="trade_id" value="<?php echo e($trade->id); ?>">
                                                <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 text-[.72rem] font-medium rounded-[10px] bg-[rgba(255,69,96,.1)] text-red2 border border-[rgba(255,69,96,.15)] hover:opacity-[.88] transition-opacity">
                                                    <i class="fa-solid fa-circle-xmark text-[.7rem]"></i>
                                                    Request Close
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <span class="inline-flex items-center gap-1 px-3 py-1.5 text-[.72rem] font-medium rounded-[10px] bg-[rgba(245,197,66,.06)] text-[#f5c542] border border-[rgba(245,197,66,.12)]">
                                                <i class="fa-solid fa-clock text-[.7rem]"></i>
                                                Close Pending
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php endif; ?>

        
        <?php if($binaryTrades->count() > 0 && ($currentType === 'all' || $currentType === 'binary')): ?>
            <div class="mb-[9px]">
                <div class="flex items-center gap-2 mb-[9px]">
                    <i class="fa-solid fa-bolt text-acc text-[.82rem]"></i>
                    <span class="text-[.68rem] text-[#444] uppercase tracking-[.07em] font-medium">Binary Positions</span>
                    <span class="px-1.5 py-0.5 text-[10px] font-bold rounded-full bg-[rgba(0,212,156,.1)] text-acc"><?php echo e($binaryTrades->count()); ?></span>
                </div>

                
                <div class="hidden md:block bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
                    <table class="w-full text-sm" role="table">
                        <caption class="sr-only">Open binary trades with countdown timers</caption>
                        <thead>
                            <tr class="border-b border-[#1e1e1e]">
                                <th scope="col" class="px-4 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Asset</th>
                                <th scope="col" class="px-4 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Direction</th>
                                <th scope="col" class="px-4 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Amount</th>
                                <th scope="col" class="px-4 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Leverage</th>
                                <th scope="col" class="px-4 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Entry</th>
                                <th scope="col" class="px-4 py-3 text-center text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Time Left</th>
                                <th scope="col" class="px-4 py-3 text-right text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Unrealized P/L</th>
                                <th scope="col" class="px-4 py-3 text-right text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]"><span class="sr-only">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#1a1a1a]">
                            <?php $__currentLoopData = $binaryTrades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="hover:bg-[#161616] transition-colors cursor-pointer"
                                    onclick="window.location='<?php echo e(route('user.trades.show', $trade->id)); ?>'"
                                    role="link" tabindex="0"
                                    data-trade-id="<?php echo e($trade->id); ?>">
                                    <td class="px-4 py-3">
                                        <?php echo $__env->make('user.trades.partials.asset-cell', ['trade' => $trade], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center gap-1 text-[.75rem] font-semibold uppercase <?php echo e($trade->action === 'buy' ? 'text-grn' : 'text-red2'); ?>">
                                            <i class="fa-solid <?php echo e($trade->action === 'buy' ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down'); ?> text-[.7rem]"></i>
                                            <?php echo e($trade->action); ?>

                                        </span>
                                        <?php if($trade->is_demo): ?>
                                            <span class="ml-1 px-1 py-0.5 text-[10px] font-semibold rounded-[6px] bg-[rgba(245,197,66,.08)] text-[#f5c542]">DEMO</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-4 py-3 text-white font-medium font-sora text-[.88rem]"><?php echo \App\Helpers\CurrencyHelper::formatForUser($trade->amount); ?></td>
                                    <td class="px-4 py-3">
                                        <span class="px-1.5 py-0.5 text-[.72rem] font-medium rounded-[6px] bg-[#1a1a1a] text-[#aaa]"><?php echo e($trade->leverage); ?>x</span>
                                    </td>
                                    <td class="px-4 py-3 text-[#aaa] font-sora text-[.82rem]"><?php echo e($trade->entry_price ? \App\Helpers\CurrencyHelper::formatForUser($trade->entry_price) : '—'); ?></td>
                                    <td class="px-4 py-3 text-center">
                                        <?php if($trade->expires_at): ?>
                                            <span class="countdown-timer font-sora font-bold text-[.88rem] text-[#f5c542]" data-expiry="<?php echo e(\Carbon\Carbon::parse($trade->expires_at)->timestamp); ?>" aria-live="polite"></span>
                                        <?php else: ?>
                                            <span class="text-[#444]">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <?php echo $__env->make('user.trades.partials.pnl-display', ['value' => $trade->unrealized_pl], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <a href="<?php echo e(route('user.trades.show', $trade->id)); ?>" class="text-[.75rem] text-blue2 hover:underline font-medium" onclick="event.stopPropagation()">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>

                
                <div class="md:hidden space-y-[9px]">
                    <?php $__currentLoopData = $binaryTrades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php echo $__env->make('user.trades.partials.trade-card-mobile', ['trade' => $trade], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php endif; ?>

    <?php else: ?>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[18px]">
            <?php echo $__env->make('user.trades.partials.empty-state', [
                'icon' => 'briefcase',
                'title' => 'No open positions',
                'message' => 'You don\'t have any active trades right now. Open a position to get started.',
                'actionUrl' => route('trade'),
                'actionLabel' => 'Start Trading',
            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
    <?php endif; ?>

</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    // Countdown timers for binary trades
    document.querySelectorAll('.countdown-timer').forEach(function(el) {
        const expiry = parseInt(el.dataset.expiry);
        const tradeRow = el.closest('[data-trade-id]');

        function tick() {
            const now = Math.floor(Date.now() / 1000);
            const diff = expiry - now;
            if (diff <= 0) {
                el.textContent = 'Settling...';
                el.classList.add('animate-pulse');
                // Auto-settle
                if (tradeRow) {
                    const tradeId = tradeRow.dataset.tradeId;
                    fetch('<?php echo e(route("trades.process")); ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({ trade_id: tradeId })
                    }).then(function() {
                        setTimeout(function() { window.location.reload(); }, 1500);
                    });
                }
                return;
            }

            const h = Math.floor(diff / 3600);
            const m = Math.floor((diff % 3600) / 60);
            const s = diff % 60;
            el.textContent = (h > 0 ? h + ':' : '') + String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');

            if (diff <= 60) {
                el.classList.add('animate-pulse');
                el.style.color = '#ff4560';
            }
            requestAnimationFrame(tick);
        }
        tick();
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\trades\positions.blade.php ENDPATH**/ ?>