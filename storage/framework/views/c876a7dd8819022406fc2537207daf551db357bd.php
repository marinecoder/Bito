


<div class="grid grid-cols-2 gap-[9px] mb-[9px]">
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Active Plans</div>
        <div class="font-sora font-bold text-[1.2rem] text-white"><?php echo e($activePlans->count()); ?></div>
    </div>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Total Invested</div>
        <div class="font-sora font-bold text-[1.2rem] text-blue2"><?php echo \App\Helpers\CurrencyHelper::formatForUser($totalPlanInvested); ?></div>
    </div>
    <div class="col-span-2 bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Profit Earned</div>
        <div class="font-sora font-bold text-[1.2rem] text-grn"><?php echo \App\Helpers\CurrencyHelper::formatForUser($totalPlanProfit); ?></div>
    </div>
</div>

<?php if($activePlans->count() > 0): ?>
    <div class="space-y-[9px]">
        <?php $__currentLoopData = $activePlans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $daysLeft = $plan->expire_date ? now()->diffInDays(\Carbon\Carbon::parse($plan->expire_date), false) : null; ?>
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                <div class="flex items-center justify-between mb-[12px]">
                    <span class="font-medium text-[.9rem] text-white"><?php echo e($plan->planDetails->name ?? 'Unknown Plan'); ?></span>
                    <span class="px-2 py-0.5 text-[.65rem] font-semibold rounded-full bg-[rgba(0,212,124,.1)] text-grn border border-[rgba(0,212,124,.2)]">Active</span>
                </div>
                <div class="grid grid-cols-2 gap-[9px] text-[.78rem]">
                    <div>
                        <div class="text-[#444] mb-0.5">Invested</div>
                        <div class="text-white font-medium"><?php echo \App\Helpers\CurrencyHelper::formatForUser($plan->amount ?? 0); ?></div>
                    </div>
                    <div>
                        <div class="text-[#444] mb-0.5">Profit</div>
                        <div class="text-grn font-medium"><?php echo \App\Helpers\CurrencyHelper::formatForUser($plan->profit_earned ?? 0); ?></div>
                    </div>
                    <div>
                        <div class="text-[#444] mb-0.5">Started</div>
                        <div class="text-[#aaa]"><?php echo e($plan->activated_at ? \Carbon\Carbon::parse($plan->activated_at)->format('M d, Y') : '—'); ?></div>
                    </div>
                    <div>
                        <div class="text-[#444] mb-0.5">Expires</div>
                        <div class="<?php echo e($daysLeft !== null && $daysLeft <= 3 ? 'text-ylw font-medium' : 'text-[#aaa]'); ?>">
                            <?php echo e($plan->expire_date ? \Carbon\Carbon::parse($plan->expire_date)->format('M d, Y') : '—'); ?>

                            <?php if($daysLeft !== null && $daysLeft <= 3 && $daysLeft >= 0): ?>
                                <span class="text-[.65rem] text-ylw block"><?php echo e($daysLeft); ?>d left</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php else: ?>
    <?php echo $__env->make('user.trades.partials.empty-state', [
        'icon' => 'money-bills',
        'title' => 'No active investment plans',
        'message' => 'You haven\'t subscribed to any investment plans yet.',
        'actionUrl' => route('mplans'),
        'actionLabel' => 'Browse Plans',
    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\trades\partials\portfolio-tab-investments.blade.php ENDPATH**/ ?>