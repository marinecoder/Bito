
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
        <div class="inner-title">Expert Profile</div>
    </div>

    
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
        <div class="flex items-start gap-[14px]">
            
            <div class="relative flex-shrink-0">
                <?php if($expert->profile_picture): ?>
                    <img src="<?php echo e(asset('storage/app/public/' . $expert->profile_picture)); ?>"
                         alt="<?php echo e($expert->name); ?>"
                         class="w-[60px] h-[60px] rounded-[12px] object-cover border border-[#2a2a2a]">
                <?php else: ?>
                    <div class="w-[60px] h-[60px] rounded-[12px] bg-[#1a1a1a] border border-[#1e1e1e] flex items-center justify-center">
                        <i class="fa-solid fa-user-circle text-[#444] text-[1.8rem]"></i>
                    </div>
                <?php endif; ?>
                <span class="absolute -bottom-[3px] -right-[3px] w-[12px] h-[12px] bg-acc rounded-full border-2 border-[#111]"></span>
            </div>

            
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-[8px] flex-wrap">
                    <h2 class="font-medium text-[1.05rem] text-white"><?php echo e($expert->name); ?></h2>
                    <span class="bg-[rgba(74,108,247,.1)] text-blue2 text-[.68rem] font-medium px-[7px] py-[2px] rounded-[5px]"><?php echo e($expert->area_of_expertise); ?></span>
                </div>
                <?php if($expert->bio): ?>
                    <p class="text-[.78rem] text-[#aaa] leading-relaxed mt-[5px] line-clamp-2"><?php echo e($expert->bio); ?></p>
                <?php endif; ?>
                <div class="flex items-center gap-[14px] mt-[8px] text-[.72rem] text-[#444]">
                    <span><i class="fa-solid fa-users mr-[4px]"></i><?php echo e(number_format($expert->followers_count)); ?> followers</span>
                    <span><i class="fa-solid fa-clock mr-[4px]"></i><?php echo e($expert->duration_days); ?>-day plan</span>
                    <span><i class="fa-solid fa-chart-bar mr-[4px]"></i><?php echo e(number_format($expert->win_rate ?? 0)); ?>% win rate</span>
                </div>
            </div>

            
            <div class="text-right flex-shrink-0">
                <div class="font-sora font-bold text-[1.4rem] text-grn"><?php echo e(number_format($expert->daily_roi, 2)); ?>%</div>
                <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em]">daily ROI</div>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-3 gap-[9px] mb-[9px]">
        <?php if($expert->profit_percentage > 0): ?>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[12px] text-center">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[5px]">Target Profit</div>
            <div class="font-sora font-bold text-[1.05rem] text-grn"><?php echo e(number_format($expert->profit_percentage, 2)); ?>%</div>
        </div>
        <?php else: ?>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[12px] text-center">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[5px]">Daily ROI</div>
            <div class="font-sora font-bold text-[1.05rem] text-grn"><?php echo e(number_format($expert->daily_roi, 2)); ?>%</div>
        </div>
        <?php endif; ?>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[12px] text-center">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[5px]">Duration</div>
            <?php $dh = $expert->getDurationInHours(); ?>
            <div class="font-sora font-bold text-[1.05rem] text-white"><?php echo e($dh >= 24 ? round($dh/24).'d' : $dh.'h'); ?></div>
        </div>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[12px] text-center">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[5px]">Total ROI</div>
            <div class="font-sora font-bold text-[1.05rem] text-grn"><?php echo e(number_format($expert->total_roi, 2)); ?>%</div>
        </div>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[12px] text-center">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[5px]">Min Capital</div>
            <div class="font-sora font-bold text-[1.05rem] text-blue2"><?php echo \App\Helpers\CurrencyHelper::formatForUser($expert->min_startup_capital); ?></div>
        </div>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[12px] text-center">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[5px]">Entry Fee</div>
            <div class="font-sora font-bold text-[1.05rem] <?php echo e($expert->fee_percentage > 0 ? 'text-[#f5c542]' : 'text-[#444]'); ?>">
                <?php echo e($expert->fee_percentage > 0 ? number_format($expert->fee_percentage, 1).'%' : 'None'); ?>

            </div>
        </div>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[12px] text-center">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[5px]">Win Rate</div>
            <div class="font-sora font-bold text-[1.05rem] text-white"><?php echo e(number_format($expert->win_rate ?? 0)); ?>%</div>
        </div>
    </div>
    <?php if($expert->early_stop_penalty > 0): ?>
    <div class="bg-[rgba(255,69,96,.04)] border border-[rgba(255,69,96,.12)] rounded-[9px] p-[10px] mb-[9px]">
        <p class="text-[.74rem] text-[#777] leading-[1.55]">
            <i class="fa-solid fa-triangle-exclamation text-red2 mr-[5px]"></i>
            Early stop penalty: <span class="text-red2 font-medium"><?php echo e(number_format($expert->early_stop_penalty, 1)); ?>%</span> of your balance will be deducted if you stop before expiry.
        </p>
    </div>
    <?php endif; ?>

    
    <?php if($activePosition): ?>
        <div class="bg-[#111] border border-[rgba(74,108,247,.3)] rounded-[13px] p-[15px] mb-[9px]">
            <div class="flex items-center gap-[8px] mb-[14px]">
                <span class="bg-[rgba(0,212,124,.1)] text-grn text-[.72rem] px-[10px] py-[3px] rounded-full">Active</span>
                <h3 class="font-medium text-[.95rem] text-white">Your Active Position</h3>
            </div>
            <div class="grid grid-cols-2 gap-[9px] mb-[14px]">
                <div class="bg-[#161616] rounded-[10px] p-[10px]">
                    <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[4px]">Invested</div>
                    <div class="font-sora font-bold text-[.95rem] text-white"><?php echo \App\Helpers\CurrencyHelper::formatForUser($activePosition->invested_amount); ?></div>
                </div>
                <div class="bg-[#161616] rounded-[10px] p-[10px]">
                    <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[4px]">Profit</div>
                    <div class="font-sora font-bold text-[.95rem] text-grn"><?php echo \App\Helpers\CurrencyHelper::formatForUser($activePosition->accumulated_profit); ?></div>
                </div>
                <div class="bg-[#161616] rounded-[10px] p-[10px]">
                    <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[4px]">ROI Locked</div>
                    <div class="font-sora font-bold text-[.95rem] text-grn"><?php echo e(number_format($activePosition->daily_roi_snapshot, 2)); ?>%</div>
                </div>
                <div class="bg-[#161616] rounded-[10px] p-[10px]">
                    <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[4px]">Expires</div>
                    <div class="font-sora font-bold text-[.95rem] text-white"><?php echo e($activePosition->expires_at->format('M d, Y')); ?></div>
                </div>
            </div>
            <div class="flex items-center gap-[9px]">
                <a href="<?php echo e(route('copyTrading.position', $activePosition->id)); ?>"
                   class="flex-1 py-[12px] rounded-[12px] bg-brand-blue hover:opacity-90 text-white text-[.88rem] font-medium text-center transition-opacity">
                    View Position
                </a>
                <form id="stop-expert-form" action="<?php echo e(route('copyTrading.stop', $activePosition->id)); ?>" method="POST" class="flex-1">
                    <?php echo csrf_field(); ?>
                    <button type="button" id="stopExpertBtn"
                            class="w-full py-[12px] rounded-[12px] bg-[rgba(255,69,96,.1)] hover:bg-[rgba(255,69,96,.18)] text-red2 text-[.88rem] font-medium transition-colors border border-[rgba(255,69,96,.2)]">
                        Stop Copying
                    </button>
                </form>
            </div>
        </div>
    <?php else: ?>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]" x-data="{ amount: '' }">
            <h3 class="font-medium text-[.95rem] text-white mb-[14px]">Start Copying <?php echo e($expert->name); ?></h3>
            <form action="<?php echo e(route('copyTrading.start', $expert->id)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                
                <div class="bg-[#0d0d0d] border border-[#1e1e1e] rounded-[14px] p-[15px] mb-[12px] focus-within:border-[rgba(74,108,247,.4)] transition-colors">
                    <div class="text-[.72rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Investment Amount (<?php echo \App\Helpers\CurrencyHelper::getUserCode(); ?>)</div>
                    <input type="number" name="invested_amount" x-model="amount" step="0.01"
                           min="<?php echo e(round(Auth::user()->convertToUserCurrency($expert->min_startup_capital), 2)); ?>"
                           <?php if($expert->max_capital): ?> max="<?php echo e(round(Auth::user()->convertToUserCurrency($expert->max_capital), 2)); ?>" <?php endif; ?>
                           class="w-full bg-transparent text-white font-sora text-[1.6rem] font-[300] placeholder-[#333] outline-none"
                           placeholder="0.00" required>
                    <?php $__errorArgs = ['invested_amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-red2 text-[.72rem] mt-[5px]"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="bg-[rgba(245,197,66,.04)] border border-[rgba(245,197,66,.12)] rounded-[9px] p-[10px] mb-[12px]">
                    <p class="text-[.74rem] text-[#777] leading-[1.55]">
                        <i class="fa-solid fa-triangle-exclamation text-[#f5c542] mr-[5px]"></i>
                        Min: <?php echo e(\App\Helpers\CurrencyHelper::formatForUser($expert->min_startup_capital)); ?>

                        <?php if($expert->max_capital): ?> &nbsp;&mdash;&nbsp; Max: <?php echo e(\App\Helpers\CurrencyHelper::formatForUser($expert->max_capital)); ?><?php endif; ?>
                    </p>
                </div>

                
                <div class="bg-[#111] border border-[#1e1e1e] rounded-[12px] overflow-hidden mb-[14px]">
                    <?php if($expert->fee_percentage > 0): ?>
                    <div class="flex items-center justify-between px-[14px] py-[12px] border-b border-[#161616]">
                        <span class="text-[.81rem] text-[#444]">Entry Fee (<?php echo e(number_format($expert->fee_percentage, 1)); ?>%)</span>
                        <span class="text-[.81rem] font-medium text-[#f5c542]"
                              x-text="'<?php echo \App\Helpers\CurrencyHelper::getUserSymbol(); ?>' + (amount ? (parseFloat(amount) * <?php echo e($expert->fee_percentage); ?> / 100).toFixed(2) : '0.00')"></span>
                    </div>
                    <div class="flex items-center justify-between px-[14px] py-[12px] border-b border-[#161616]">
                        <span class="text-[.81rem] text-[#444]">Working Amount</span>
                        <span class="text-[.81rem] font-medium text-white"
                              x-text="'<?php echo \App\Helpers\CurrencyHelper::getUserSymbol(); ?>' + (amount ? (parseFloat(amount) * (1 - <?php echo e($expert->fee_percentage); ?> / 100)).toFixed(2) : '0.00')"></span>
                    </div>
                    <?php endif; ?>
                    <?php if($expert->profit_percentage > 0): ?>
                    <div class="flex items-center justify-between px-[14px] py-[12px] border-b border-[#161616]">
                        <span class="text-[.81rem] text-[#444]">Target Profit (<?php echo e(number_format($expert->profit_percentage, 1)); ?>%)</span>
                        <span class="text-[.81rem] font-medium text-grn"
                              x-text="'<?php echo \App\Helpers\CurrencyHelper::getUserSymbol(); ?>' + (amount ? ((parseFloat(amount) * (1 - <?php echo e($expert->fee_percentage); ?> / 100)) * <?php echo e($expert->profit_percentage); ?> / 100).toFixed(2) : '0.00')"></span>
                    </div>
                    <?php else: ?>
                    <div class="flex items-center justify-between px-[14px] py-[12px] border-b border-[#161616]">
                        <span class="text-[.81rem] text-[#444]">Estimated Daily Profit</span>
                        <span class="text-[.81rem] font-medium text-grn"
                              x-text="'<?php echo \App\Helpers\CurrencyHelper::getUserSymbol(); ?>' + (amount ? (parseFloat(amount) * <?php echo e($expert->daily_roi); ?> / 100).toFixed(2) : '0.00')"></span>
                    </div>
                    <?php endif; ?>
                    <div class="flex items-center justify-between px-[14px] py-[12px]">
                        <span class="text-[.81rem] text-[#444]">Plan Duration</span>
                        <?php $dh = $expert->getDurationInHours(); ?>
                        <span class="text-[.81rem] font-medium text-white"><?php echo e($dh >= 24 ? round($dh/24).' days' : $dh.' hours'); ?></span>
                    </div>
                </div>

                <button type="submit"
                        class="w-full py-[14px] rounded-[12px] bg-brand-blue hover:opacity-90 text-white text-[.95rem] font-medium transition-opacity">
                    Start Copying &mdash; <?php echo e($dh >= 24 ? round($dh/24).' Day' : $dh.'h'); ?> Plan
                </button>
            </form>
        </div>
    <?php endif; ?>

    
    <?php if($recentTrades->count() > 0): ?>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
            <div class="px-[15px] py-[13px] border-b border-[#1e1e1e]">
                <h3 class="font-medium text-[.95rem] text-white">Recent Simulated Trades</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-[.82rem]">
                    <thead>
                        <tr class="text-[#444] text-[.72rem] border-b border-[#1e1e1e]">
                            <th class="text-left px-[15px] py-[10px] font-medium uppercase tracking-[.05em]">Asset</th>
                            <th class="text-left px-[15px] py-[10px] font-medium uppercase tracking-[.05em]">Action</th>
                            <th class="text-right px-[15px] py-[10px] font-medium uppercase tracking-[.05em]">Entry</th>
                            <th class="text-right px-[15px] py-[10px] font-medium uppercase tracking-[.05em]">Exit</th>
                            <th class="text-right px-[15px] py-[10px] font-medium uppercase tracking-[.05em]">P/L</th>
                            <th class="text-left px-[15px] py-[10px] font-medium uppercase tracking-[.05em]">Result</th>
                            <th class="text-left px-[15px] py-[10px] font-medium uppercase tracking-[.05em]">Time</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#0d0d0d]">
                        <?php $__currentLoopData = $recentTrades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="text-[#aaa] hover:bg-[#161616] transition-colors">
                                <td class="px-[15px] py-[11px] font-medium text-white"><?php echo e($trade->asset_name); ?></td>
                                <td class="px-[15px] py-[11px]">
                                    <span class="text-[.72rem] font-bold px-[7px] py-[3px] rounded-[6px] <?php echo e($trade->action === 'buy' ? 'bg-[rgba(0,212,124,.1)] text-grn' : 'bg-[rgba(255,69,96,.1)] text-red2'); ?>">
                                        <?php echo e(strtoupper($trade->action)); ?>

                                    </span>
                                </td>
                                <td class="px-[15px] py-[11px] text-right font-sora text-[.78rem]"><?php echo \App\Helpers\CurrencyHelper::formatForUser($trade->entry_price); ?></td>
                                <td class="px-[15px] py-[11px] text-right font-sora text-[.78rem]"><?php echo \App\Helpers\CurrencyHelper::formatForUser($trade->exit_price); ?></td>
                                <td class="px-[15px] py-[11px] text-right font-sora font-bold text-[.82rem] <?php echo e($trade->profit_loss >= 0 ? 'text-grn' : 'text-red2'); ?>">
                                    <?php echo e($trade->profit_loss >= 0 ? '+' : ''); ?><?php echo \App\Helpers\CurrencyHelper::formatForUser($trade->profit_loss); ?>
                                </td>
                                <td class="px-[15px] py-[11px]">
                                    <span class="font-bold text-[.72rem] <?php echo e($trade->result === 'WIN' ? 'text-grn' : 'text-red2'); ?>"><?php echo e($trade->result); ?></span>
                                </td>
                                <td class="px-[15px] py-[11px] text-[#444] text-[.72rem]"><?php echo e($trade->executed_at->diffForHumans()); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
<script>
var stopBtn = document.getElementById('stopExpertBtn');
if (stopBtn) {
    stopBtn.addEventListener('click', function() {
        var penalty = <?php echo e($expert->early_stop_penalty ?? 0); ?>;
        var msg = penalty > 0
            ? 'An early stop penalty of ' + penalty + '% will be deducted from your balance. Continue?'
            : 'Your invested amount plus accumulated profit will be credited to your balance.';
        Swal.fire({
            title: 'Stop Copying?',
            text: msg,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#4a6cf7',
            cancelButtonColor: '#1a1a1a',
            confirmButtonText: 'Yes, Stop',
            cancelButtonText: 'Cancel',
            background: '#0d0d0d',
            color: '#fff'
        }).then(function(result) {
            if (result.isConfirmed) document.getElementById('stop-expert-form').submit();
        });
    });
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\copy_trading\show.blade.php ENDPATH**/ ?>