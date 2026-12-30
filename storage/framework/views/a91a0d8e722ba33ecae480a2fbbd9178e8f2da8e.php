
<?php $__env->startSection('title', $title); ?>
<?php $__env->startSection('content'); ?>

<div class="inner-page">

    
    <div class="inner-hdr">
        <div class="inner-back" onclick="history.back()"><i class="fa-solid fa-chevron-left"></i></div>
        <div class="inner-title">Cloud Mining</div>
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
        <div class="flex items-center gap-[10px] mb-[14px]">
            <div class="w-[38px] h-[38px] rounded-[10px] flex items-center justify-center" style="background:linear-gradient(135deg,#f7931a,#e8820c)">
                <i class="fa-solid fa-microchip text-white text-[.9rem]"></i>
            </div>
            <div>
                <div class="text-[.68rem] uppercase tracking-[.07em] text-[#444]">Total Mining Earnings</div>
                <div class="font-sora font-bold text-[1.2rem] text-grn"><?php echo \App\Helpers\CurrencyHelper::formatForUser($totalEarned); ?></div>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-[9px]">
            <div class="bg-[#161616] rounded-[10px] p-[12px]">
                <div class="text-[.68rem] uppercase tracking-[.07em] text-[#444] mb-[4px]">Active Investment</div>
                <div class="font-sora font-bold text-[1rem] text-blue2"><?php echo \App\Helpers\CurrencyHelper::formatForUser($totalInvested); ?></div>
            </div>
            <div class="bg-[#161616] rounded-[10px] p-[12px]">
                <div class="text-[.68rem] uppercase tracking-[.07em] text-[#444] mb-[4px]">Active Rigs</div>
                <div class="font-sora font-bold text-[1rem] text-white"><?php echo e($subscriptions->where('status','active')->count()); ?></div>
            </div>
        </div>
    </div>

    
    <div class="h-2 bg-[#0a0a0a] border-t border-b border-[#111] my-[0]"></div>

    
    <?php if($subscriptions->where('status','active')->count()): ?>
    <div class="px-[18px] pt-[16px] pb-[6px]">
        <div class="text-[.68rem] uppercase tracking-[.07em] text-[#444]">Your Active Rigs</div>
    </div>

    <?php $__currentLoopData = $subscriptions->where('status','active'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="mx-[18px] mb-[9px] bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="flex items-center justify-between mb-[10px]">
            <div class="flex items-center gap-[10px]">
                <div class="w-[38px] h-[38px] rounded-[10px] flex items-center justify-center" style="background:<?php echo e($sub->plan->icon_color ?? '#4a6cf7'); ?>22;border:1px solid <?php echo e($sub->plan->icon_color ?? '#4a6cf7'); ?>44">
                    <i class="fa-solid fa-microchip" style="color:<?php echo e($sub->plan->icon_color ?? '#4a6cf7'); ?>"></i>
                </div>
                <div>
                    <div class="text-[.9rem] font-medium text-white"><?php echo e($sub->plan->name ?? 'Mining Plan'); ?></div>
                    <div class="text-[.75rem] text-[#444]"><?php echo e($sub->hashrate_snapshot); ?></div>
                </div>
            </div>
            <span class="text-[.65rem] font-bold px-[8px] py-[4px] rounded-[6px]" style="background:rgba(0,212,124,.1);color:#00d47c">ACTIVE</span>
        </div>

        
        <div class="grid grid-cols-3 gap-[9px] mb-[12px]">
            <div>
                <div class="text-[.65rem] uppercase tracking-[.07em] text-[#444] mb-[2px]">Invested</div>
                <div class="font-sora text-[.88rem] font-bold text-blue2"><?php echo \App\Helpers\CurrencyHelper::formatForUser($sub->invested_amount); ?></div>
            </div>
            <div>
                <div class="text-[.65rem] uppercase tracking-[.07em] text-[#444] mb-[2px]">Earned</div>
                <div class="font-sora text-[.88rem] font-bold text-grn"><?php echo \App\Helpers\CurrencyHelper::formatForUser($sub->accumulated_profit + $sub->admin_profit_adjustment); ?></div>
            </div>
            <div>
                <div class="text-[.65rem] uppercase tracking-[.07em] text-[#444] mb-[2px]">Days Left</div>
                <div class="font-sora text-[.88rem] font-bold text-white"><?php echo e($sub->daysRemaining()); ?></div>
            </div>
        </div>

        
        <div class="mb-[10px]">
            <div class="flex justify-between mb-[4px]">
                <div class="text-[.65rem] text-[#444]">Progress</div>
                <div class="text-[.65rem] text-[#444]"><?php echo e($sub->progressPercent()); ?>%</div>
            </div>
            <div class="h-[4px] bg-[#1a1a1a] rounded-full overflow-hidden">
                <div class="h-full rounded-full" style="width:<?php echo e($sub->progressPercent()); ?>%;background:linear-gradient(90deg,#4a6cf7,#6e8efb)"></div>
            </div>
        </div>

        <div class="flex gap-[9px]">
            <a href="<?php echo e(route('mining.subscription', $sub->id)); ?>" class="flex-1 text-center py-[10px] rounded-[10px] text-[.8rem] font-medium text-[#6e8efb] bg-[rgba(74,108,247,.08)] border border-[rgba(74,108,247,.15)]">
                View Details
            </a>
            <form method="POST" action="<?php echo e(route('mining.stop', $sub->id)); ?>" class="flex-1" onsubmit="return confirm('Stop this mining subscription?')">
                <?php echo csrf_field(); ?>
                <button type="submit" class="w-full py-[10px] rounded-[10px] text-[.8rem] font-medium text-[#ff4560] bg-[rgba(255,69,96,.08)] border border-[rgba(255,69,96,.15)]">
                    Stop Rig
                </button>
            </form>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <div class="h-2 bg-[#0a0a0a] border-t border-b border-[#111]"></div>
    <?php endif; ?>

    
    <div class="px-[18px] pt-[16px] pb-[6px]">
        <div class="text-[.68rem] uppercase tracking-[.07em] text-[#444]">Available Plans</div>
    </div>

    <?php $__empty_1 = true; $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="mx-[18px] mb-[9px] bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="flex items-center justify-between mb-[12px]">
            <div class="flex items-center gap-[10px]">
                <div class="w-[42px] h-[42px] rounded-[11px] flex items-center justify-center" style="background:<?php echo e($plan->icon_color); ?>22;border:1px solid <?php echo e($plan->icon_color); ?>44">
                    <i class="fa-solid fa-microchip text-[1rem]" style="color:<?php echo e($plan->icon_color); ?>"></i>
                </div>
                <div>
                    <div class="text-[.95rem] font-medium text-white"><?php echo e($plan->name); ?></div>
                    <div class="text-[.75rem] text-[#444]"><?php echo e($plan->hashrate); ?></div>
                </div>
            </div>
            <div class="text-right">
                <div class="font-sora font-bold text-[1.1rem] text-grn"><?php echo e(number_format($plan->daily_roi_percentage, 2)); ?>%</div>
                <div class="text-[.65rem] text-[#444]">Daily ROI</div>
            </div>
        </div>

        <?php if($plan->description): ?>
        <div class="text-[.78rem] text-[#666] mb-[12px] leading-[1.55]"><?php echo e($plan->description); ?></div>
        <?php endif; ?>

        <div class="grid grid-cols-3 gap-[9px] mb-[14px]">
            <div class="bg-[#161616] rounded-[9px] p-[10px] text-center">
                <div class="text-[.65rem] uppercase tracking-[.07em] text-[#444] mb-[2px]">Min</div>
                <div class="font-sora text-[.82rem] font-bold text-blue2"><?php echo \App\Helpers\CurrencyHelper::formatForUser($plan->min_investment); ?></div>
            </div>
            <div class="bg-[#161616] rounded-[9px] p-[10px] text-center">
                <div class="text-[.65rem] uppercase tracking-[.07em] text-[#444] mb-[2px]">Duration</div>
                <div class="font-sora text-[.82rem] font-bold text-white"><?php echo e($plan->duration_days); ?>d</div>
            </div>
            <div class="bg-[#161616] rounded-[9px] p-[10px] text-center">
                <div class="text-[.65rem] uppercase tracking-[.07em] text-[#444] mb-[2px]">Monthly</div>
                <div class="font-sora text-[.82rem] font-bold text-grn"><?php echo e(number_format($plan->monthlyRoi(), 1)); ?>%</div>
            </div>
        </div>

        <button type="button"
            onclick="openSubscribeSheet(<?php echo e($plan->id); ?>, '<?php echo e($plan->name); ?>', <?php echo e($plan->min_investment); ?>, <?php echo e($plan->max_investment ?? 'null'); ?>, '<?php echo e($plan->daily_roi_percentage); ?>', <?php echo e($plan->duration_days); ?>)"
            class="w-full py-[13px] rounded-[12px] text-[.92rem] font-medium text-white" style="background:#4a6cf7">
            Start Mining
        </button>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="text-center py-12 px-5 text-[#444]">
        <i class="fa-solid fa-microchip text-[2rem] block mb-[10px] opacity-20"></i>
        <p class="text-[.84rem]">No mining plans available right now.</p>
    </div>
    <?php endif; ?>

    
    <?php if($subscriptions->whereNotIn('status',['active'])->count()): ?>
    <div class="h-2 bg-[#0a0a0a] border-t border-b border-[#111]"></div>
    <div class="px-[18px] pt-[16px] pb-[6px]">
        <div class="text-[.68rem] uppercase tracking-[.07em] text-[#444]">History</div>
    </div>
    <?php $__currentLoopData = $subscriptions->whereNotIn('status',['active']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <a href="<?php echo e(route('mining.subscription', $sub->id)); ?>" class="flex items-center justify-between px-[18px] py-[14px] border-b border-[#0d0d0d]">
        <div class="flex items-center gap-[12px]">
            <div class="w-[32px] h-[32px] rounded-[8px] flex items-center justify-center" style="background:rgba(74,108,247,.1)">
                <i class="fa-solid fa-microchip text-[.75rem] text-blue2"></i>
            </div>
            <div>
                <div class="text-[.85rem] text-white font-medium"><?php echo e($sub->plan->name ?? 'Mining Plan'); ?></div>
                <div class="text-[.72rem] text-[#444]"><?php echo e($sub->created_at->format('M d, Y')); ?></div>
            </div>
        </div>
        <div class="text-right">
            <div class="font-sora text-[.82rem] font-bold <?php echo e($sub->status === 'completed' || $sub->status === 'settled' ? 'text-grn' : 'text-[#f5c542]'); ?>">
                <?php echo \App\Helpers\CurrencyHelper::formatForUser($sub->accumulated_profit + $sub->admin_profit_adjustment); ?>
            </div>
            <div class="text-[.65rem] text-[#444] capitalize"><?php echo e($sub->status); ?></div>
        </div>
    </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>

</div>


<div id="subscribeBackdrop" class="fixed inset-0 z-[450] hidden" style="background:rgba(0,0,0,.72);backdrop-filter:blur(4px)" onclick="closeSubscribeSheet()"></div>
<div id="subscribeSheet" class="fixed bottom-0 left-0 right-0 z-[460] translate-y-full transition-transform duration-300" style="background:#0d0d0d;border-radius:22px 22px 0 0">
    <div class="flex justify-center pt-[10px] pb-[4px]">
        <div class="w-[36px] h-[4px] rounded-[2px] bg-[#2a2a2a]"></div>
    </div>
    <div class="flex items-center justify-between px-[18px] py-[14px] border-b border-[#161616]">
        <div class="text-[.95rem] font-medium text-white" id="sheetPlanName">Start Mining</div>
        <button onclick="closeSubscribeSheet()" class="w-[32px] h-[32px] rounded-[8px] bg-[#1a1a1a] flex items-center justify-center text-[#666]">
            <i class="fa-solid fa-xmark text-[.85rem]"></i>
        </button>
    </div>
    <form method="POST" action="<?php echo e(route('mining.subscribe')); ?>" id="subscribeForm">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="mining_plan_id" id="sheetPlanId">
        <div class="p-[18px] overflow-y-auto" style="max-height:60vh">
            
            <div class="mb-[16px]">
                <div class="text-[.72rem] uppercase tracking-[.07em] text-[#444] mb-[6px]">Investment Amount (USD)</div>
                <div class="flex items-center gap-[10px] bg-[#0d0d0d] border border-[#1e1e1e] rounded-[14px] px-[15px] py-[13px] focus-within:border-[rgba(74,108,247,.4)]">
                    <span class="font-sora text-[1.4rem] font-light text-[#333]">$</span>
                    <input type="number" name="amount" id="sheetAmount" min="0" step="0.01" placeholder="0.00"
                        class="flex-1 bg-transparent font-sora text-[1.4rem] font-light text-white outline-none"
                        oninput="updateSheetSummary()" required>
                </div>
                <div class="text-[.72rem] text-[#444] mt-[5px]">Min: $<span id="sheetMin">0</span> · Max: $<span id="sheetMax">—</span></div>
            </div>

            
            <div class="flex gap-[7px] mb-[16px]" id="quickAmounts">
                <button type="button" onclick="setAmount('25')" class="flex-1 py-[7px] rounded-[8px] text-[.75rem] text-[#666] bg-[#1a1a1a] border border-[#222]">+25%</button>
                <button type="button" onclick="setAmount('50')" class="flex-1 py-[7px] rounded-[8px] text-[.75rem] text-[#666] bg-[#1a1a1a] border border-[#222]">+50%</button>
                <button type="button" onclick="setAmount('75')" class="flex-1 py-[7px] rounded-[8px] text-[.75rem] text-[#666] bg-[#1a1a1a] border border-[#222]">+75%</button>
                <button type="button" onclick="setAmount('max')" class="flex-1 py-[7px] rounded-[8px] text-[.75rem] text-[#666] bg-[#1a1a1a] border border-[#222]">Max</button>
            </div>

            
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[12px] overflow-hidden mb-[6px]">
                <div class="flex justify-between px-[14px] py-[11px] border-b border-[#161616]">
                    <span class="text-[.81rem] text-[#444]">Daily Earnings</span>
                    <span class="text-[.81rem] font-medium text-grn" id="sheetDailyEarn">$0.00</span>
                </div>
                <div class="flex justify-between px-[14px] py-[11px] border-b border-[#161616]">
                    <span class="text-[.81rem] text-[#444]">Duration</span>
                    <span class="text-[.81rem] font-medium text-white" id="sheetDuration">— days</span>
                </div>
                <div class="flex justify-between px-[14px] py-[11px]">
                    <span class="text-[.81rem] text-[#444]">Est. Total Return</span>
                    <span class="text-[.81rem] font-medium text-grn" id="sheetTotalReturn">$0.00</span>
                </div>
            </div>
        </div>
        <div class="px-[18px] py-[14px] border-t border-[#111]" style="background:rgba(10,10,10,.98)">
            <button type="submit" id="sheetSubmitBtn" class="w-full py-[14px] rounded-[12px] text-[.95rem] font-medium text-white" style="background:#4a6cf7">
                Confirm &amp; Start Mining
            </button>
        </div>
    </form>
</div>

<script>
let sheetPlanMin = 0;
let sheetPlanMax = null;
let sheetDailyRoi = 0;
let sheetDays = 0;
const userBalance = <?php echo e(auth()->user()->account_bal ?? 0); ?>;

function openSubscribeSheet(id, name, min, max, roi, days) {
    sheetPlanMin  = min;
    sheetPlanMax  = max;
    sheetDailyRoi = parseFloat(roi);
    sheetDays     = days;

    document.getElementById('sheetPlanId').value   = id;
    document.getElementById('sheetPlanName').textContent = 'Start Mining — ' + name;
    document.getElementById('sheetMin').textContent = min.toLocaleString();
    document.getElementById('sheetMax').textContent = max ? max.toLocaleString() : '—';
    document.getElementById('sheetDuration').textContent = days + ' days';
    document.getElementById('sheetAmount').value = '';
    updateSheetSummary();

    document.getElementById('subscribeBackdrop').classList.remove('hidden');
    document.getElementById('subscribeSheet').style.transform = 'translateY(0)';
}

function closeSubscribeSheet() {
    document.getElementById('subscribeSheet').style.transform = 'translateY(100%)';
    setTimeout(() => document.getElementById('subscribeBackdrop').classList.add('hidden'), 300);
}

function setAmount(pct) {
    const base = Math.min(userBalance, sheetPlanMax || userBalance);
    let amt = pct === 'max' ? base : base * (parseInt(pct) / 100);
    amt = Math.max(sheetPlanMin, Math.min(sheetPlanMax || amt, amt));
    document.getElementById('sheetAmount').value = amt.toFixed(2);
    updateSheetSummary();
}

function updateSheetSummary() {
    const amt = parseFloat(document.getElementById('sheetAmount').value) || 0;
    const daily = amt * (sheetDailyRoi / 100);
    const total = daily * sheetDays;
    document.getElementById('sheetDailyEarn').textContent = '$' + daily.toFixed(2);
    document.getElementById('sheetTotalReturn').textContent = '$' + total.toFixed(2);
}
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\mining\index.blade.php ENDPATH**/ ?>