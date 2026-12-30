
<?php $__env->startSection('title', $title); ?>
<?php $__env->startSection('content'); ?>

<div class="inner-page">

    <div class="inner-hdr">
        <div class="inner-back" onclick="history.back()"><i class="fa-solid fa-chevron-left"></i></div>
        <div class="inner-title">Mining Subscription</div>
    </div>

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

    
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
        <div class="flex items-center justify-between mb-[14px]">
            <div class="flex items-center gap-[10px]">
                <div class="w-[42px] h-[42px] rounded-[11px] flex items-center justify-center" style="background:<?php echo e($subscription->plan->icon_color ?? '#4a6cf7'); ?>22;border:1px solid <?php echo e($subscription->plan->icon_color ?? '#4a6cf7'); ?>44">
                    <i class="fa-solid fa-microchip text-[1rem]" style="color:<?php echo e($subscription->plan->icon_color ?? '#4a6cf7'); ?>"></i>
                </div>
                <div>
                    <div class="text-[.95rem] font-medium text-white"><?php echo e($subscription->plan->name ?? 'Mining Plan'); ?></div>
                    <div class="text-[.72rem] text-[#444]"><?php echo e($subscription->hashrate_snapshot); ?></div>
                </div>
            </div>
            <?php
                $statusColors = [
                    'active'    => ['bg'=>'rgba(0,212,124,.1)','color'=>'#00d47c'],
                    'stopped'   => ['bg'=>'rgba(245,197,66,.1)','color'=>'#f5c542'],
                    'completed' => ['bg'=>'rgba(74,108,247,.1)','color'=>'#6e8efb'],
                    'settled'   => ['bg'=>'rgba(74,108,247,.1)','color'=>'#6e8efb'],
                ];
                $sc = $statusColors[$subscription->status] ?? ['bg'=>'rgba(85,85,85,.1)','color'=>'#555'];
            ?>
            <span class="text-[.65rem] font-bold px-[8px] py-[4px] rounded-[6px] uppercase" style="background:<?php echo e($sc['bg']); ?>;color:<?php echo e($sc['color']); ?>"><?php echo e($subscription->status); ?></span>
        </div>

        
        <?php if($subscription->status === 'active'): ?>
        <div class="mb-[4px]">
            <div class="flex justify-between mb-[5px]">
                <div class="text-[.65rem] text-[#444]">Mining Progress</div>
                <div class="text-[.65rem] text-[#444]"><?php echo e($subscription->progressPercent()); ?>%</div>
            </div>
            <div class="h-[5px] bg-[#1a1a1a] rounded-full overflow-hidden">
                <div class="h-full rounded-full" style="width:<?php echo e($subscription->progressPercent()); ?>%;background:linear-gradient(90deg,#4a6cf7,#00d49a)"></div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    
    <div class="grid grid-cols-2 gap-[9px] mb-[9px]">
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-[.68rem] uppercase tracking-[.07em] text-[#444] mb-[4px]">Invested</div>
            <div class="font-sora font-bold text-[1.2rem] text-blue2"><?php echo \App\Helpers\CurrencyHelper::formatForUser($subscription->invested_amount); ?></div>
        </div>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-[.68rem] uppercase tracking-[.07em] text-[#444] mb-[4px]">Earned</div>
            <div class="font-sora font-bold text-[1.2rem] text-grn"><?php echo \App\Helpers\CurrencyHelper::formatForUser($subscription->accumulated_profit + $subscription->admin_profit_adjustment); ?></div>
        </div>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-[.68rem] uppercase tracking-[.07em] text-[#444] mb-[4px]">Daily ROI</div>
            <div class="font-sora font-bold text-[1.2rem] text-white"><?php echo e(number_format($subscription->daily_roi_snapshot, 2)); ?>%</div>
        </div>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-[.68rem] uppercase tracking-[.07em] text-[#444] mb-[4px]">Days Left</div>
            <div class="font-sora font-bold text-[1.2rem] text-white"><?php echo e($subscription->daysRemaining()); ?></div>
        </div>
    </div>

    
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[12px] overflow-hidden mb-[9px]">
        <div class="flex justify-between px-[14px] py-[12px] border-b border-[#161616]">
            <span class="text-[.81rem] text-[#444]">Plan</span>
            <span class="text-[.81rem] font-medium text-white"><?php echo e($subscription->plan->name ?? '—'); ?></span>
        </div>
        <div class="flex justify-between px-[14px] py-[12px] border-b border-[#161616]">
            <span class="text-[.81rem] text-[#444]">Hashrate</span>
            <span class="text-[.81rem] font-medium text-white"><?php echo e($subscription->hashrate_snapshot); ?></span>
        </div>
        <div class="flex justify-between px-[14px] py-[12px] border-b border-[#161616]">
            <span class="text-[.81rem] text-[#444]">Started</span>
            <span class="text-[.81rem] font-medium text-white"><?php echo e($subscription->started_at?->format('M d, Y H:i') ?? '—'); ?></span>
        </div>
        <div class="flex justify-between px-[14px] py-[12px] border-b border-[#161616]">
            <span class="text-[.81rem] text-[#444]">Expires</span>
            <span class="text-[.81rem] font-medium text-white"><?php echo e($subscription->expires_at?->format('M d, Y H:i') ?? '—'); ?></span>
        </div>
        <div class="flex justify-between px-[14px] py-[12px]">
            <span class="text-[.81rem] text-[#444]">Est. Total Payout</span>
            <span class="text-[.81rem] font-medium text-grn"><?php echo \App\Helpers\CurrencyHelper::formatForUser($subscription->totalPayout()); ?></span>
        </div>
    </div>

    <?php if($subscription->status === 'active'): ?>
    
    <div class="mx-[0] mb-[14px] rounded-[9px] p-[11px] flex gap-[9px]" style="background:rgba(245,197,66,.04);border:1px solid rgba(245,197,66,.12)">
        <i class="fa-solid fa-circle-exclamation text-[#f5c542] mt-[1px] flex-shrink-0"></i>
        <p class="text-[.74rem] text-[#777] leading-[1.55]">Stopping your rig early means your funds will be held until admin settlement. Completed rigs are settled automatically.</p>
    </div>

    <form method="POST" action="<?php echo e(route('mining.stop', $subscription->id)); ?>" onsubmit="return confirm('Are you sure you want to stop this mining subscription?')">
        <?php echo csrf_field(); ?>
        <button type="submit" class="w-full py-[14px] rounded-[12px] text-[.95rem] font-medium text-[#ff4560]" style="background:rgba(255,69,96,.08);border:1px solid rgba(255,69,96,.2)">
            Stop Mining Rig
        </button>
    </form>
    <?php endif; ?>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\mining\subscription.blade.php ENDPATH**/ ?>