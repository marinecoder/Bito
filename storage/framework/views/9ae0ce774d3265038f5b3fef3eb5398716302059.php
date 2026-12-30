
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

    <div class="inner-page">

        
        <div class="inner-hdr" style="flex-wrap:wrap;row-gap:10px">
            <div class="inner-back" onclick="history.back()"><i class="fa-solid fa-chevron-left"></i></div>
            <div style="flex:1;min-width:0">
                <div class="inner-title">Trade History</div>
                <p class="text-[.78rem] text-[#444] mt-[2px]">Review all your open and closed trades</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="<?php echo e(route('user.trades.positions')); ?>" class="inline-flex items-center gap-[6px] px-3 py-2 rounded-[10px] bg-[#111] border border-[#1e1e1e] text-[#aaa] hover:text-white text-[.8rem] font-medium transition-colors no-underline">
                    <i class="fa-solid fa-bolt text-[.75rem]"></i>
                    <span>Positions</span>
                </a>
                <a href="<?php echo e(route('trade')); ?>" class="inline-flex items-center gap-[6px] px-4 py-2 rounded-[10px] bg-[#4a6cf7] text-white text-[.8rem] font-medium hover:opacity-90 transition-opacity no-underline">
                    <i class="fa-solid fa-chart-bar text-[.75rem]"></i>
                    Trade Now
                </a>
            </div>
        </div>

        
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-[9px] mb-[18px]">
            <?php echo $__env->make('user.partials.stat-card-compact', ['label' => 'Total Trades', 'value' => $stats['total'], 'icon' => 'chart-bar', 'color' => 'info'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php echo $__env->make('user.partials.stat-card-compact', ['label' => 'Open', 'value' => $stats['open_count'], 'icon' => 'folder-open', 'color' => 'primary'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php echo $__env->make('user.partials.stat-card-compact', ['label' => 'Closed', 'value' => $stats['closed_count'], 'icon' => 'folder', 'color' => 'warning'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php echo $__env->make('user.partials.stat-card-compact', ['label' => 'Wins', 'value' => $stats['wins'], 'icon' => 'arrow-trending-up', 'color' => 'gain'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php echo $__env->make('user.partials.stat-card-compact', ['label' => 'Losses', 'value' => $stats['losses'], 'icon' => 'arrow-trending-down', 'color' => 'loss'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php echo $__env->make('user.partials.stat-card-compact', [
                'label' => 'Net P/L',
                'value' => \App\Helpers\CurrencyHelper::formatForUser($stats['net_pl']),
                'icon' => 'banknotes',
                'color' => $stats['net_pl'] >= 0 ? 'gain' : 'loss'
            ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>

        
        <?php echo $__env->make('user.trades.partials.trade-filters', [
            'currentType' => request('type', 'all'),
            'currentStatus' => request('status', 'all'),
            'currentDemo' => request('demo', 'all'),
            'currentSearch' => request('search', ''),
            'baseUrl' => route('user.trades.history'),
            'stats' => $stats,
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        
        <div class="mt-[18px] bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
            <div class="px-[18px] py-3 border-b border-[#1e1e1e] flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i class="fa-regular fa-clock text-blue2 text-[.9rem]"></i>
                    <span class="text-[.88rem] font-semibold text-white">
                        Trades
                        <span class="text-[#444] font-normal">(<?php echo e($trades->total()); ?>)</span>
                    </span>
                </div>
                <p class="text-[.72rem] text-[#444] hidden sm:block">
                    Showing <?php echo e($trades->firstItem() ?? 0); ?>–<?php echo e($trades->lastItem() ?? 0); ?> of <?php echo e($trades->total()); ?>

                </p>
            </div>

            <div id="trade-history-container">
                <?php echo $__env->make('user.trades.partials.history_table', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>

            
            <?php if($trades->hasPages()): ?>
                <div class="px-[18px] py-3 border-t border-[#1e1e1e]">
                    <?php echo e($trades->links()); ?>

                </div>
            <?php endif; ?>
        </div>

    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<?php echo \Illuminate\View\Factory::parentPlaceholder('scripts'); ?>
<script>
    function updateCountdowns() {
        document.querySelectorAll('.countdown-timer').forEach((el) => {
            const expiryTimestamp = parseInt(el.getAttribute('data-expiry')) * 1000;
            const now = Date.now();
            const timeLeft = expiryTimestamp - now;

            if (timeLeft > 0) {
                const hours = Math.floor(timeLeft / 3600000);
                const minutes = Math.floor((timeLeft % 3600000) / 60000);
                const seconds = Math.floor((timeLeft % 60000) / 1000);
                el.textContent = hours > 0 ? `${hours}h ${minutes}m ${seconds}s` : `${minutes}m ${seconds}s`;

                // Pulse when <= 1 minute
                if (timeLeft <= 60000) {
                    el.classList.add('animate-pulse');
                }
            } else {
                el.textContent = "Settling...";
                el.classList.remove('text-warning', 'animate-pulse');
                el.classList.add('text-content-tertiary');

                const row = el.closest('[data-trade-id]');
                const tradeId = row?.getAttribute('data-trade-id');
                if (tradeId && !el.dataset.processing) {
                    el.dataset.processing = '1';
                    processExpiredTrade(tradeId, row);
                }
            }
        });
    }

    function processExpiredTrade(tradeId, row) {
        fetch("<?php echo e(route('trades.process')); ?>", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ trade_id: tradeId })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // Refresh the page to show updated data
                window.location.reload();
            }
        })
        .catch(err => console.error('Trade processing error:', err));
    }

    setInterval(updateCountdowns, 1000);
    updateCountdowns();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\trades\history.blade.php ENDPATH**/ ?>