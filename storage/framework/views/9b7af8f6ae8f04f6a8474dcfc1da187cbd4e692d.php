

<?php if($trades->count() > 0): ?>
    
    <div class="hidden md:block bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm" role="table">
                <caption class="sr-only">Trade history table showing your binary and spot trades</caption>
                <thead>
                    <tr class="border-b border-[#1e1e1e]">
                        <th scope="col" class="px-4 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Asset</th>
                        <th scope="col" class="px-4 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Type</th>
                        <th scope="col" class="px-4 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Direction</th>
                        <th scope="col" class="px-4 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Amount</th>
                        <th scope="col" class="px-4 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Leverage</th>
                        <th scope="col" class="px-4 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">
                            Entry <i class="fa-solid fa-arrow-right-long text-[.65rem] text-[#333] mx-0.5"></i> Exit
                        </th>
                        <th scope="col" class="px-4 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Status</th>
                        <th scope="col" class="px-4 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Result</th>
                        <th scope="col" class="px-4 py-3 text-right text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">P/L</th>
                        <th scope="col" class="px-4 py-3 text-right text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Time</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1a1a1a]">
                    <?php $__currentLoopData = $trades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr data-trade-id="<?php echo e($trade->id); ?>"
                            class="hover:bg-[#161616] transition-colors cursor-pointer"
                            onclick="window.location='<?php echo e(route('user.trades.show', $trade->id)); ?>'"
                            role="link"
                            tabindex="0"
                            aria-label="View trade <?php echo e($trade->asset_name); ?>">
                            
                            <td class="px-4 py-3">
                                <?php echo $__env->make('user.trades.partials.asset-cell', ['trade' => $trade], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                            </td>
                            
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-1">
                                    <span class="inline-flex items-center px-1.5 py-0.5 text-[10px] font-semibold rounded-[6px] <?php echo e(($trade->trade_type ?? 'binary') === 'binary' ? 'bg-[rgba(0,212,156,.1)] text-acc' : 'bg-[rgba(74,108,247,.1)] text-blue2'); ?>">
                                        <?php echo e(ucfirst($trade->trade_type ?? 'binary')); ?>

                                    </span>
                                    <?php if($trade->is_demo): ?>
                                        <span class="inline-flex items-center px-1.5 py-0.5 text-[10px] font-semibold rounded-[6px] bg-[rgba(245,197,66,.08)] text-[#f5c542]">DEMO</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center gap-1 text-[.75rem] font-semibold uppercase <?php echo e($trade->action === 'buy' ? 'text-grn' : 'text-red2'); ?>">
                                    <i class="fa-solid <?php echo e($trade->action === 'buy' ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down'); ?> text-[.7rem]"></i>
                                    <?php echo e($trade->action); ?>

                                </span>
                            </td>
                            
                            <td class="px-4 py-3 text-white font-medium font-sora text-[.88rem]"><?php echo \App\Helpers\CurrencyHelper::formatForUser($trade->amount); ?></td>
                            
                            <td class="px-4 py-3">
                                <span class="px-1.5 py-0.5 text-[.72rem] font-medium rounded-[6px] bg-[#1a1a1a] text-[#aaa]"><?php echo e($trade->leverage); ?>x</span>
                            </td>
                            
                            <td class="px-4 py-3 text-[.82rem]">
                                <?php
                                    $entryStr = $trade->entry_price ? \App\Helpers\CurrencyHelper::formatForUser($trade->entry_price) : '—';
                                    $exitStr = $trade->exit_price ? \App\Helpers\CurrencyHelper::formatForUser($trade->exit_price) : '—';
                                    $priceGain = $trade->exit_price && $trade->entry_price
                                        ? ($trade->action === 'buy'
                                            ? $trade->exit_price >= $trade->entry_price
                                            : $trade->exit_price <= $trade->entry_price)
                                        : null;
                                ?>
                                <span class="font-sora text-[#aaa]"><?php echo e($entryStr); ?></span>
                                <i class="fa-solid fa-arrow-right-long text-[.65rem] text-[#333] mx-0.5"></i>
                                <span class="font-sora <?php echo e($priceGain === true ? 'text-grn' : ($priceGain === false ? 'text-red2' : 'text-[#aaa]')); ?>"><?php echo e($exitStr); ?></span>
                            </td>
                            
                            <td class="px-4 py-3 trade-status">
                                <?php if($trade->status === 'closed'): ?>
                                    <span class="inline-flex items-center px-2 py-0.5 text-[10px] font-medium rounded-full bg-[#1a1a1a] text-[#444]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#444] mr-1.5" aria-hidden="true"></span>
                                        Closed
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center px-2 py-0.5 text-[10px] font-medium rounded-full bg-[rgba(0,212,156,.1)] text-acc">
                                        <span class="w-1.5 h-1.5 rounded-full bg-acc mr-1.5 animate-pulse" aria-hidden="true"></span>
                                        Open
                                    </span>
                                <?php endif; ?>
                            </td>
                            
                            <td class="px-4 py-3 trade-result">
                                <?php if($trade->result === 'WIN'): ?>
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[10px] font-medium rounded-full bg-[rgba(0,212,124,.1)] text-grn">
                                        <i class="fa-solid fa-arrow-trend-up text-[9px]"></i>
                                        WIN
                                    </span>
                                <?php elseif($trade->result === 'LOSS'): ?>
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[10px] font-medium rounded-full bg-[rgba(255,69,96,.1)] text-red2">
                                        <i class="fa-solid fa-arrow-trend-down text-[9px]"></i>
                                        LOSS
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[10px] font-medium rounded-full bg-[rgba(245,197,66,.08)] text-[#f5c542]">
                                        <i class="fa-solid fa-clock text-[9px]"></i>
                                        PENDING
                                    </span>
                                <?php endif; ?>
                            </td>
                            
                            <td class="px-4 py-3 text-right trade-profit">
                                <?php echo $__env->make('user.trades.partials.pnl-display', ['value' => $trade->profit_loss], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                            </td>
                            
                            <td class="px-4 py-3 text-right text-[.72rem]">
                                <?php if($trade->status === 'closed'): ?>
                                    <span class="text-[#444]" title="<?php echo e(\Carbon\Carbon::parse($trade->created_at)->format('Y-m-d H:i:s')); ?>">
                                        <?php echo e(\Carbon\Carbon::parse($trade->created_at)->diffForHumans()); ?>

                                    </span>
                                    <?php if($trade->settled_by): ?>
                                        <span class="block text-[10px] text-[#333] mt-0.5">by <?php echo e(ucfirst($trade->settled_by)); ?></span>
                                    <?php endif; ?>
                                <?php elseif(($trade->trade_type ?? 'binary') === 'spot'): ?>
                                    <?php if($trade->close_requested_at): ?>
                                        <span class="text-[#f5c542] font-medium">Close Pending</span>
                                    <?php else: ?>
                                        <span class="text-[#333] italic">No expiry</span>
                                    <?php endif; ?>
                                <?php elseif($trade->expires_at): ?>
                                    <span class="countdown-timer text-[#f5c542] font-sora font-medium" data-expiry="<?php echo e(\Carbon\Carbon::parse($trade->expires_at)->timestamp); ?>" aria-live="polite"></span>
                                <?php else: ?>
                                    <span class="text-[#444]">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>

    
    <div class="md:hidden space-y-[9px]">
        <?php $__currentLoopData = $trades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php echo $__env->make('user.trades.partials.trade-card-mobile', ['trade' => $trade], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php else: ?>
    <?php echo $__env->make('user.trades.partials.empty-state', [
        'icon' => 'chart-bar',
        'title' => 'No trades found',
        'message' => request()->hasAny(['type', 'status', 'demo', 'search'])
            ? 'No trades match your current filters. Try adjusting or clearing your filters.'
            : 'You haven\'t placed any trades yet. Start trading to see your history here.',
        'actionUrl' => request()->hasAny(['type', 'status', 'demo', 'search'])
            ? route('user.trades.history')
            : route('trade'),
        'actionLabel' => request()->hasAny(['type', 'status', 'demo', 'search'])
            ? 'Clear Filters'
            : 'Place a Trade',
    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\trades\partials\history_table.blade.php ENDPATH**/ ?>