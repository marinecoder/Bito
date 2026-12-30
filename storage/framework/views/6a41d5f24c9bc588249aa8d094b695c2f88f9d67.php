


<div class="grid grid-cols-2 gap-[9px] mb-[9px]">
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Active Positions</div>
        <div class="font-sora font-bold text-[1.2rem] text-white"><?php echo e($activeCopyPositions->count()); ?></div>
    </div>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Total Invested</div>
        <div class="font-sora font-bold text-[1.2rem] text-blue2"><?php echo \App\Helpers\CurrencyHelper::formatForUser($totalCopyInvested); ?></div>
    </div>
    <div class="col-span-2 bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Accumulated Profit</div>
        <div class="font-sora font-bold text-[1.2rem] <?php echo e($totalCopyProfit >= 0 ? 'text-grn' : 'text-red2'); ?>">
            <?php echo e($totalCopyProfit >= 0 ? '+' : ''); ?><?php echo \App\Helpers\CurrencyHelper::formatForUser($totalCopyProfit); ?>
        </div>
    </div>
</div>

<?php if($activeCopyPositions->count() > 0): ?>
    <div class="space-y-[9px]">
        <?php $__currentLoopData = $activeCopyPositions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $position): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $daysLeft = $position->expires_at ? now()->diffInDays(\Carbon\Carbon::parse($position->expires_at), false) : null; ?>
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                <div class="flex items-center gap-[12px] mb-[12px]">
                    <?php if($position->expert && $position->expert->profile_picture): ?>
                        <img src="<?php echo e(asset('storage/app/public/' . $position->expert->profile_picture)); ?>" class="w-[42px] h-[42px] rounded-full bg-[#1a1a1a] shrink-0" alt="">
                    <?php else: ?>
                        <div class="w-[42px] h-[42px] rounded-full bg-[#1a1a1a] flex items-center justify-center text-[.82rem] font-bold text-[#aaa] shrink-0">
                            <?php echo e(strtoupper(substr($position->expert->name ?? '?', 0, 2))); ?>

                        </div>
                    <?php endif; ?>
                    <div class="min-w-0 flex-1">
                        <div class="font-medium text-[.9rem] text-white truncate"><?php echo e($position->expert->name ?? 'Unknown'); ?></div>
                        <?php if($position->expert && $position->expert->area_of_expertise): ?>
                            <div class="text-[.72rem] text-[#444]"><?php echo e($position->expert->area_of_expertise); ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="text-right shrink-0">
                        <div class="text-[.68rem] text-[#444]">Daily ROI</div>
                        <div class="font-sora font-semibold text-[.88rem] text-white"><?php echo e(number_format($position->daily_roi_snapshot ?? 0, 2)); ?>%</div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-[9px] text-[.78rem]">
                    <div>
                        <div class="text-[#444] mb-0.5">Invested</div>
                        <div class="text-white font-medium"><?php echo \App\Helpers\CurrencyHelper::formatForUser($position->invested_amount); ?></div>
                    </div>
                    <div>
                        <div class="text-[#444] mb-0.5">Profit</div>
                        <div class="<?php echo e($position->accumulated_profit >= 0 ? 'text-grn' : 'text-red2'); ?> font-medium"><?php echo \App\Helpers\CurrencyHelper::formatForUser($position->accumulated_profit); ?></div>
                    </div>
                    <div>
                        <div class="text-[#444] mb-0.5">Started</div>
                        <div class="text-[#aaa]"><?php echo e($position->started_at ? \Carbon\Carbon::parse($position->started_at)->format('M d, Y') : '—'); ?></div>
                    </div>
                    <div>
                        <div class="text-[#444] mb-0.5">Expires</div>
                        <div class="<?php echo e($daysLeft !== null && $daysLeft <= 3 ? 'text-ylw' : 'text-[#aaa]'); ?>">
                            <?php echo e($position->expires_at ? \Carbon\Carbon::parse($position->expires_at)->format('M d, Y') : '—'); ?>

                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php else: ?>
    <?php echo $__env->make('user.trades.partials.empty-state', [
        'icon' => 'copy',
        'title' => 'No copy trading positions',
        'message' => 'You haven\'t started copying any experts yet.',
        'actionUrl' => route('copyTrading'),
        'actionLabel' => 'Browse Experts',
    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\trades\partials\portfolio-tab-copy-trading.blade.php ENDPATH**/ ?>