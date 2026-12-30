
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
    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.error-alert','data' => []]); ?>
<?php $component->withName('error-alert'); ?>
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

    
    <div class="inner-hdr">
        <a href="<?php echo e(route('copyTrading')); ?>" class="inner-back"><i class="fa-solid fa-chevron-left"></i></a>
        <div class="inner-title">Position Details</div>
    </div>

    
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
        
        <div class="flex items-center justify-between mb-[14px]">
            <div class="flex items-center gap-[12px]">
                <?php if($position->expert && $position->expert->profile_picture): ?>
                    <img src="<?php echo e(asset('storage/app/public/' . $position->expert->profile_picture)); ?>"
                         class="w-[46px] h-[46px] rounded-full object-cover border border-[#2a2a2a] flex-shrink-0">
                <?php else: ?>
                    <div class="w-[46px] h-[46px] rounded-full bg-[#1a1a1a] border border-[#1e1e1e] flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-user text-[#444] text-[1.1rem]"></i>
                    </div>
                <?php endif; ?>
                <div>
                    <div class="font-medium text-[.95rem] text-white"><?php echo e($position->expert->name ?? 'Unknown'); ?></div>
                    <a href="<?php echo e(route('copyTrading.expert', $position->expert_id)); ?>"
                       class="text-[.72rem] text-blue2 hover:text-[#8ea8ff] transition-colors">View Expert Profile</a>
                </div>
            </div>
            <?php
                $statusClass = match($position->status) {
                    'active'    => 'bg-[rgba(0,212,124,.1)] text-grn',
                    'stopped'   => 'bg-[rgba(255,69,96,.1)] text-red2',
                    'completed' => 'bg-[rgba(74,108,247,.1)] text-blue2',
                    'settled'   => 'bg-[rgba(245,197,66,.1)] text-[#f5c542]',
                    default     => 'bg-[#1a1a1a] text-[#444]',
                };
            ?>
            <span class="text-[.72rem] px-[10px] py-[4px] rounded-full <?php echo e($statusClass); ?>"><?php echo e(ucfirst($position->status)); ?></span>
        </div>

        
        <div class="grid grid-cols-3 gap-[9px] mb-[14px]">
            <div class="bg-[#161616] rounded-[10px] p-[10px] text-center">
                <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[4px]">Invested</div>
                <div class="font-sora font-bold text-[.88rem] text-white"><?php echo \App\Helpers\CurrencyHelper::formatForUser($position->invested_amount); ?></div>
            </div>
            <div class="bg-[#161616] rounded-[10px] p-[10px] text-center">
                <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[4px]">Profit</div>
                <?php
                    $displayProfit = ($position->accumulated_profit ?? 0) + ($position->admin_profit_adjustment ?? 0);
                ?>
                <div class="font-sora font-bold text-[.88rem] <?php echo e($displayProfit >= 0 ? 'text-grn' : 'text-red2'); ?>"><?php echo \App\Helpers\CurrencyHelper::formatForUser($displayProfit); ?></div>
            </div>
            <div class="bg-[#161616] rounded-[10px] p-[10px] text-center">
                <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[4px]">Daily ROI</div>
                <div class="font-sora font-bold text-[.88rem] text-grn"><?php echo e(number_format($position->daily_roi_snapshot, 2)); ?>%</div>
            </div>
            <div class="bg-[#161616] rounded-[10px] p-[10px] text-center">
                <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[4px]">Total Payout</div>
                <div class="font-sora font-bold text-[.88rem] text-blue2"><?php echo \App\Helpers\CurrencyHelper::formatForUser($position->totalPayout()); ?></div>
            </div>
            <div class="bg-[#161616] rounded-[10px] p-[10px] text-center">
                <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[4px]">Started</div>
                <div class="font-sora font-bold text-[.88rem] text-white"><?php echo e($position->started_at->format('M d, Y')); ?></div>
            </div>
            <div class="bg-[#161616] rounded-[10px] p-[10px] text-center">
                <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[4px]">Expires</div>
                <div class="font-sora font-bold text-[.88rem] text-white"><?php echo e($position->expires_at->format('M d, Y')); ?></div>
            </div>
        </div>

        
        <?php
            $totalDays = $position->started_at->diffInDays($position->expires_at);
            $elapsed   = $position->started_at->diffInDays(now());
            $pct       = $totalDays > 0 ? min(100, round(($elapsed / $totalDays) * 100)) : 100;
            $remaining = max(0, $totalDays - $elapsed);
        ?>
        <div class="mb-[14px]">
            <div class="flex items-center justify-between text-[.68rem] text-[#444] mb-[6px]">
                <span>Day <?php echo e(min($elapsed, $totalDays)); ?> of <?php echo e($totalDays); ?></span>
                <span><?php echo e($pct); ?>% &mdash; <?php echo e($remaining); ?> days remaining</span>
            </div>
            <div class="w-full bg-[#1a1a1a] rounded-full h-[6px] overflow-hidden">
                <div class="bg-brand-blue h-[6px] rounded-full transition-all" style="width: <?php echo e($pct); ?>%"></div>
            </div>
        </div>

        
        <?php if($position->status === 'active'): ?>
            <form id="stop-position-form" action="<?php echo e(route('copyTrading.stop', $position->id)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button type="button" id="stopPositionBtn"
                        class="py-[12px] px-[20px] rounded-[12px] bg-[rgba(255,69,96,.1)] hover:bg-[rgba(255,69,96,.18)] text-red2 text-[.82rem] font-medium transition-colors border border-[rgba(255,69,96,.2)]">
                    <i class="fa-solid fa-stop mr-[6px]"></i>Stop Copying
                </button>
            </form>
        <?php endif; ?>

        <?php if($position->settled_at): ?>
            <div class="mt-[12px] text-[.72rem] text-[#444]">
                Settled <?php echo e($position->settled_at->format('M d, Y H:i')); ?> by <?php echo e($position->settled_by ?? 'system'); ?>

                <?php if($position->admin_profit_adjustment): ?>
                    &mdash; Admin adjustment: <?php echo \App\Helpers\CurrencyHelper::formatForUser($position->admin_profit_adjustment); ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
        <div class="px-[15px] py-[13px] border-b border-[#1e1e1e] flex items-center justify-between">
            <h3 class="font-medium text-[.95rem] text-white">Trades</h3>
            <span class="text-[.72rem] text-[#444]"><?php echo e($trades->total()); ?> total</span>
        </div>

        <?php if($trades->count() > 0): ?>
            <div class="overflow-x-auto">
                <table class="w-full text-[.82rem]">
                    <thead>
                        <tr class="text-[#444] text-[.68rem] border-b border-[#1e1e1e]">
                            <th class="text-left px-[15px] py-[10px] font-medium uppercase tracking-[.05em]">Asset</th>
                            <th class="text-left px-[15px] py-[10px] font-medium uppercase tracking-[.05em]">Class</th>
                            <th class="text-left px-[15px] py-[10px] font-medium uppercase tracking-[.05em]">Side</th>
                            <th class="text-right px-[15px] py-[10px] font-medium uppercase tracking-[.05em]">Entry</th>
                            <th class="text-right px-[15px] py-[10px] font-medium uppercase tracking-[.05em]">Exit</th>
                            <th class="text-right px-[15px] py-[10px] font-medium uppercase tracking-[.05em]">Amount</th>
                            <th class="text-right px-[15px] py-[10px] font-medium uppercase tracking-[.05em]">P/L</th>
                            <th class="text-left px-[15px] py-[10px] font-medium uppercase tracking-[.05em]">Result</th>
                            <th class="text-left px-[15px] py-[10px] font-medium uppercase tracking-[.05em]">Time</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#0d0d0d]">
                        <?php $__currentLoopData = $trades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="text-[#aaa] hover:bg-[#161616] transition-colors">
                                <td class="px-[15px] py-[11px]">
                                    <div class="flex items-center gap-[8px]">
                                        <?php if($trade->tradingAsset && $trade->tradingAsset->logo_url): ?>
                                            <img src="<?php echo e($trade->tradingAsset->logo_url); ?>"
                                                 alt="<?php echo e($trade->asset_name); ?>"
                                                 class="w-[28px] h-[28px] rounded-full bg-[#1a1a1a] flex-shrink-0"
                                                 loading="lazy">
                                        <?php else: ?>
                                            <div class="w-[28px] h-[28px] rounded-full bg-[rgba(74,108,247,.15)] text-blue2 text-[.62rem] font-bold flex items-center justify-center flex-shrink-0">
                                                <?php echo e(strtoupper(substr($trade->asset_name, 0, 2))); ?>

                                            </div>
                                        <?php endif; ?>
                                        <span class="font-medium text-white text-[.82rem]"><?php echo e($trade->asset_name); ?></span>
                                    </div>
                                </td>
                                <td class="px-[15px] py-[11px] text-[.72rem]"><?php echo e($trade->asset_class); ?></td>
                                <td class="px-[15px] py-[11px]">
                                    <span class="text-[.65rem] font-bold px-[7px] py-[3px] rounded-[6px] <?php echo e($trade->action === 'buy' ? 'bg-[rgba(0,212,124,.1)] text-grn' : 'bg-[rgba(255,69,96,.1)] text-red2'); ?>">
                                        <?php echo e(strtoupper($trade->action)); ?>

                                    </span>
                                </td>
                                <td class="px-[15px] py-[11px] text-right font-sora text-[.78rem]"><?php echo \App\Helpers\CurrencyHelper::formatForUser($trade->entry_price); ?></td>
                                <td class="px-[15px] py-[11px] text-right font-sora text-[.78rem]"><?php echo \App\Helpers\CurrencyHelper::formatForUser($trade->exit_price); ?></td>
                                <td class="px-[15px] py-[11px] text-right font-sora text-[.78rem]"><?php echo \App\Helpers\CurrencyHelper::formatForUser($trade->amount); ?></td>
                                <td class="px-[15px] py-[11px] text-right font-sora font-bold text-[.82rem] <?php echo e($trade->profit_loss >= 0 ? 'text-grn' : 'text-red2'); ?>">
                                    <?php echo e($trade->profit_loss >= 0 ? '+' : ''); ?><?php echo \App\Helpers\CurrencyHelper::formatForUser($trade->profit_loss); ?>
                                </td>
                                <td class="px-[15px] py-[11px]">
                                    <span class="font-bold text-[.72rem] <?php echo e($trade->result === 'WIN' ? 'text-grn' : 'text-red2'); ?>"><?php echo e($trade->result); ?></span>
                                </td>
                                <td class="px-[15px] py-[11px] text-[#444] text-[.68rem]"><?php echo e($trade->executed_at->format('M d H:i')); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <div class="px-[15px] py-[13px] border-t border-[#1e1e1e]"><?php echo e($trades->links()); ?></div>
        <?php else: ?>
            <div class="p-[32px] text-center">
                <i class="fa-solid fa-chart-bar text-[#2a2a2a] text-[2.5rem] mb-[12px] block"></i>
                <p class="text-[#aaa] text-[.82rem]">No trades yet. Trades are generated automatically.</p>
            </div>
        <?php endif; ?>
    </div>

</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<?php echo \Illuminate\View\Factory::parentPlaceholder('scripts'); ?>
<script>
var stopBtn = document.getElementById('stopPositionBtn');
if (stopBtn) {
    stopBtn.addEventListener('click', function() {
        Swal.fire({
            title: 'Stop Copying?',
            text: 'Your invested amount plus accumulated profit will be credited to your balance.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#4a6cf7',
            cancelButtonColor: '#1a1a1a',
            confirmButtonText: 'Yes, Stop',
            cancelButtonText: 'Cancel',
            background: '#0d0d0d',
            color: '#fff'
        }).then(function(result) {
            if (result.isConfirmed) document.getElementById('stop-position-form').submit();
        });
    });
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\copy_trading\position.blade.php ENDPATH**/ ?>