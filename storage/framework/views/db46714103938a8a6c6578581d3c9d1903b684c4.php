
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
        <div class="inner-title">Trade Analytics</div>
    </div>

    
    <div class="grid grid-cols-2 gap-[9px] mb-[9px]">
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Total Trades</div>
            <div class="font-sora font-bold text-[1.2rem] text-white"><?php echo e($totalCount); ?></div>
        </div>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Win Rate</div>
            <div class="font-sora font-bold text-[1.2rem] text-grn"><?php echo e($winRate); ?>%</div>
        </div>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Total Profit</div>
            <div class="font-sora font-bold text-[1.2rem] text-grn"><?php echo e(\App\Helpers\CurrencyHelper::formatForUser($totalProfit)); ?></div>
        </div>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Total Loss</div>
            <div class="font-sora font-bold text-[1.2rem] text-red2"><?php echo e(\App\Helpers\CurrencyHelper::formatForUser(-$totalLoss)); ?></div>
        </div>
    </div>
    <div class="grid grid-cols-2 gap-[9px] mb-[9px]">
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Net P/L</div>
            <div class="font-sora font-bold text-[1.2rem] <?php echo e($netPL >= 0 ? 'text-grn' : 'text-red2'); ?>"><?php echo e(\App\Helpers\CurrencyHelper::formatForUser($netPL)); ?></div>
        </div>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Avg Trade Size</div>
            <div class="font-sora font-bold text-[1.2rem] text-blue2"><?php echo e(\App\Helpers\CurrencyHelper::formatForUser($avgTradeSize)); ?></div>
        </div>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Best Trade</div>
            <div class="font-sora font-bold text-[1.2rem] text-grn"><?php echo e($bestTrade ? \App\Helpers\CurrencyHelper::formatForUser($bestTrade->profit_loss) : '—'); ?></div>
        </div>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Worst Trade</div>
            <div class="font-sora font-bold text-[1.2rem] text-red2"><?php echo e($worstTrade ? \App\Helpers\CurrencyHelper::formatForUser($worstTrade->profit_loss) : '—'); ?></div>
        </div>
    </div>

    
    <?php if(count($timelineData) > 1): ?>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
            <div class="text-[.82rem] font-medium text-white mb-[14px]">Cumulative P/L Over Time</div>
            <div style="height: 220px;" aria-label="Profit and loss chart over time">
                <canvas id="plChart"></canvas>
            </div>
            
            <details class="mt-2">
                <summary class="text-[.72rem] text-[#444] cursor-pointer hover:text-[#aaa]">View data table</summary>
                <table class="w-full text-[.72rem] mt-2 sr-only focus-within:not-sr-only">
                    <thead>
                        <tr><th class="text-left text-[#444]">Date</th><th class="text-right text-[#444]">Cumulative P/L</th></tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $timelineData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="text-[#aaa]"><?php echo e($dp['date']); ?></td>
                                <td class="text-right text-[#aaa]"><?php echo \App\Helpers\CurrencyHelper::formatForUser($dp['cumulative_pl']); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </details>
        </div>
    <?php endif; ?>

    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-[9px] mb-[9px]">
        
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-[.82rem] font-medium text-white mb-[14px]">By Trade Type</div>
            <div class="grid grid-cols-2 gap-[9px]">
                <?php $__currentLoopData = ['binary' => 'Binary', 'spot' => 'Spot']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $data = $byType[$type]; ?>
                    <div class="bg-[#161616] border border-[#1e1e1e] rounded-[10px] p-[12px]">
                        <div class="flex items-center gap-2 mb-[10px]">
                            <i class="fa-solid <?php echo e($type === 'binary' ? 'fa-bolt' : 'fa-chart-bar'); ?> text-[.82rem] <?php echo e($type === 'binary' ? 'text-acc' : 'text-blue2'); ?>"></i>
                            <span class="text-[.82rem] font-semibold text-white"><?php echo e($label); ?></span>
                        </div>
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-[.72rem] text-[#444]">Trades</span>
                                <span class="font-sora text-[.82rem] font-medium text-white"><?php echo e($data['count']); ?></span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-[.72rem] text-[#444]">Win Rate</span>
                                <span class="font-sora text-[.82rem] font-medium <?php echo e($data['win_rate'] >= 50 ? 'text-grn' : 'text-red2'); ?>"><?php echo e($data['win_rate']); ?>%</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-[.72rem] text-[#444]">P/L</span>
                                <?php echo $__env->make('user.trades.partials.pnl-display', ['value' => $data['pl'], 'size' => 'sm'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                            </div>
                            <div class="h-[4px] rounded-full bg-[#0a0a0a] overflow-hidden">
                                <div class="h-full rounded-full <?php echo e($data['win_rate'] >= 50 ? 'bg-grn' : 'bg-red2'); ?>" style="width: <?php echo e($data['win_rate']); ?>%"></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-[.82rem] font-medium text-white mb-[14px]">By Direction</div>
            <div class="grid grid-cols-2 gap-[9px]">
                <?php $__currentLoopData = ['buy' => 'Buy (Long)', 'sell' => 'Sell (Short)']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dir => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $data = $byDirection[$dir]; ?>
                    <div class="bg-[#161616] border border-[#1e1e1e] rounded-[10px] p-[12px]">
                        <div class="flex items-center gap-2 mb-[10px]">
                            <i class="fa-solid <?php echo e($dir === 'buy' ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down'); ?> text-[.82rem] <?php echo e($dir === 'buy' ? 'text-grn' : 'text-red2'); ?>"></i>
                            <span class="text-[.82rem] font-semibold text-white"><?php echo e($label); ?></span>
                        </div>
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-[.72rem] text-[#444]">Trades</span>
                                <span class="font-sora text-[.82rem] font-medium text-white"><?php echo e($data['count']); ?></span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-[.72rem] text-[#444]">Win Rate</span>
                                <span class="font-sora text-[.82rem] font-medium <?php echo e($data['win_rate'] >= 50 ? 'text-grn' : 'text-red2'); ?>"><?php echo e($data['win_rate']); ?>%</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-[.72rem] text-[#444]">P/L</span>
                                <?php echo $__env->make('user.trades.partials.pnl-display', ['value' => $data['pl'], 'size' => 'sm'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                            </div>
                            <div class="h-[4px] rounded-full bg-[#0a0a0a] overflow-hidden">
                                <div class="h-full rounded-full <?php echo e($data['win_rate'] >= 50 ? 'bg-grn' : 'bg-red2'); ?>" style="width: <?php echo e($data['win_rate']); ?>%"></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>

    
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
        <div class="text-[.82rem] font-medium text-white mb-[14px]">By Asset Class</div>
        <?php if($byClass->count() > 0): ?>
            <div class="overflow-x-auto">
                <table class="w-full text-sm" role="table">
                    <caption class="sr-only">Trading performance broken down by asset class</caption>
                    <thead>
                        <tr class="border-b border-[#1e1e1e]">
                            <th scope="col" class="px-4 py-2 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Class</th>
                            <th scope="col" class="px-4 py-2 text-right text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Trades</th>
                            <th scope="col" class="px-4 py-2 text-right text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Win Rate</th>
                            <th scope="col" class="px-4 py-2 text-right text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">P/L</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#1a1a1a]">
                        <?php $__currentLoopData = $byClass; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-[#161616] transition-colors">
                                <td class="px-4 py-2.5">
                                    <span class="text-[.82rem] font-medium text-white capitalize"><?php echo e($class); ?></span>
                                </td>
                                <td class="px-4 py-2.5 text-right text-[#aaa] font-sora text-[.82rem]"><?php echo e($data['count']); ?></td>
                                <td class="px-4 py-2.5 text-right">
                                    <span class="inline-flex items-center gap-1.5">
                                        <span class="font-sora text-[.82rem] font-medium <?php echo e($data['win_rate'] >= 50 ? 'text-grn' : 'text-red2'); ?>"><?php echo e($data['win_rate']); ?>%</span>
                                        <span class="inline-block w-12 h-[4px] rounded-full bg-[#1a1a1a] overflow-hidden">
                                            <span class="block h-full rounded-full <?php echo e($data['win_rate'] >= 50 ? 'bg-grn' : 'bg-red2'); ?>" style="width: <?php echo e($data['win_rate']); ?>%"></span>
                                        </span>
                                    </span>
                                </td>
                                <td class="px-4 py-2.5 text-right">
                                    <?php echo $__env->make('user.trades.partials.pnl-display', ['value' => $data['pl'], 'size' => 'sm'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-[.72rem] text-[#444] text-center py-4">No closed trades to analyze</p>
        <?php endif; ?>
    </div>

    
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
        <div class="flex items-center justify-between mb-[14px]">
            <div class="text-[.82rem] font-medium text-white">Recent Trades</div>
            <a href="<?php echo e(route('user.trades.history')); ?>" class="text-[.75rem] text-blue2 hover:underline font-medium">View Full History</a>
        </div>

        <?php if($recentTrades->count() > 0): ?>
            <div class="space-y-0">
                <?php $__currentLoopData = $recentTrades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $asset = $trade->tradingAsset; ?>
                    <a href="<?php echo e(route('user.trades.show', $trade->id)); ?>"
                       class="flex items-center justify-between py-[12px] px-[14px] rounded-[10px] hover:bg-[#161616] transition-colors border-b border-[#0d0d0d] last:border-b-0">
                        <div class="flex items-center gap-3 min-w-0">
                            <?php if($asset && $asset->logo_url): ?>
                                <img src="<?php echo e($asset->logo_url); ?>" alt="" class="w-[34px] h-[34px] rounded-full bg-[#1a1a1a] flex-shrink-0" loading="lazy">
                            <?php else: ?>
                                <div class="w-[34px] h-[34px] rounded-full bg-[#1a1a1a] flex items-center justify-center text-[10px] font-bold text-[#aaa] flex-shrink-0">
                                    <?php echo e(strtoupper(substr(($asset ? $asset->symbol : $trade->asset_name) ?? '?', 0, 2))); ?>

                                </div>
                            <?php endif; ?>
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="text-[.88rem] font-medium text-white truncate" title="<?php echo e($asset ? $asset->name : $trade->asset_name); ?>">
                                        <?php echo e($asset ? $asset->name : $trade->asset_name); ?>

                                    </span>
                                    <span class="inline-flex items-center gap-0.5 text-[10px] font-semibold uppercase <?php echo e($trade->action === 'buy' ? 'text-grn' : 'text-red2'); ?>">
                                        <i class="fa-solid <?php echo e($trade->action === 'buy' ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down'); ?> text-[9px]"></i>
                                        <?php echo e($trade->action); ?>

                                    </span>
                                </div>
                                <span class="text-[.72rem] text-[#444]">
                                    <?php echo e(\Carbon\Carbon::parse($trade->settled_at ?? $trade->updated_at)->diffForHumans()); ?>

                                    &middot; <?php echo \App\Helpers\CurrencyHelper::formatForUser($trade->amount); ?>
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 flex-shrink-0">
                            <?php if($trade->result === 'WIN'): ?>
                                <span class="inline-flex items-center gap-0.5 px-2 py-0.5 text-[10px] font-semibold rounded-full bg-[rgba(0,212,124,.1)] text-grn">
                                    <i class="fa-solid fa-arrow-trend-up text-[9px]"></i> WIN
                                </span>
                            <?php elseif($trade->result === 'LOSS'): ?>
                                <span class="inline-flex items-center gap-0.5 px-2 py-0.5 text-[10px] font-semibold rounded-full bg-[rgba(255,69,96,.1)] text-red2">
                                    <i class="fa-solid fa-arrow-trend-down text-[9px]"></i> LOSS
                                </span>
                            <?php endif; ?>
                            <?php echo $__env->make('user.trades.partials.pnl-display', ['value' => $trade->profit_loss, 'size' => 'sm'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php else: ?>
            <p class="text-[.72rem] text-[#444] text-center py-4">No closed trades yet</p>
        <?php endif; ?>
    </div>

</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<?php if(count($timelineData) > 1): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
    (function() {
        const data = <?php echo json_encode($timelineData, 15, 512) ?>;
        const ctx = document.getElementById('plChart').getContext('2d');

        const gradient = ctx.createLinearGradient(0, 0, 0, 220);
        const lastValue = data[data.length - 1].cumulative_pl;
        const isGain = lastValue >= 0;
        const color = isGain ? '0, 212, 124' : '255, 69, 96';
        gradient.addColorStop(0, 'rgba(' + color + ', 0.15)');
        gradient.addColorStop(1, 'rgba(' + color + ', 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: data.map(d => d.date),
                datasets: [{
                    label: 'Cumulative P/L',
                    data: data.map(d => d.cumulative_pl),
                    borderColor: 'rgb(' + color + ')',
                    backgroundColor: gradient,
                    borderWidth: 2,
                    fill: true,
                    tension: 0.3,
                    pointRadius: 0,
                    pointHoverRadius: 4,
                    pointHoverBackgroundColor: 'rgb(' + color + ')',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { intersect: false, mode: 'index' },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#111111',
                        titleColor: '#555555',
                        bodyColor: '#ffffff',
                        borderColor: '#1e1e1e',
                        borderWidth: 1,
                        padding: 10,
                        callbacks: {
                            label: function(ctx) {
                                const v = ctx.parsed.y;
                                return (v >= 0 ? '+' : '-') + '<?php echo \App\Helpers\CurrencyHelper::getUserSymbol(); ?>' + Math.abs(v).toFixed(2);
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { color: 'rgba(255,255,255,0.03)' },
                        ticks: { color: '#444444', maxRotation: 0, maxTicksLimit: 8, font: { size: 11 } },
                        border: { display: false }
                    },
                    y: {
                        grid: { color: 'rgba(255,255,255,0.03)' },
                        ticks: {
                            color: '#444444',
                            font: { size: 11 },
                            callback: function(v) { return (v >= 0 ? '+' : '-') + '<?php echo \App\Helpers\CurrencyHelper::getUserSymbol(); ?>' + Math.abs(v).toFixed(0); }
                        },
                        border: { display: false }
                    }
                }
            }
        });
    })();
</script>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\trades\analytics.blade.php ENDPATH**/ ?>