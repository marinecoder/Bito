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

        
        <div class="inner-hdr">
            <div class="inner-back" onclick="history.back()"><i class="fa-solid fa-chevron-left"></i></div>
            <div>
                <div class="inner-title">Investment Plans</div>
                <div class="text-[#555] text-[.72rem] mt-[1px]">
                    <?php echo e(count($plans)); ?> plans available<?php echo e($activePlanCount > 0 ? ' · ' . $activePlanCount . ' active' : ''); ?>

                </div>
            </div>
            <a href="<?php echo e(route('myplans', 'All')); ?>"
               class="ml-auto px-[13px] py-[6px] rounded-[20px] text-[.75rem] font-medium bg-[#111] border border-[#1e1e1e] text-[#444] hover:border-[#2a2a2a] hover:text-[#aaa] whitespace-nowrap no-underline transition-all inline-flex items-center gap-[6px]">
                <i class="fa-regular fa-folder text-[.7rem]"></i> My Plans
            </a>
        </div>

        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-[9px]">
            <?php $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $tag = strtolower($plan->tag ?? '');
                    if (in_array($tag, ['elite', 'platinum', 'vip'])) {
                        $tierBorderColor = '#00d47c';
                        $tierBadgeBg    = 'rgba(0,212,124,.1)';
                        $tierBadgeTxt   = '#00d47c';
                        $tierFaIcon     = 'fa-star';
                        $tierHeaderBg   = 'rgba(0,212,124,.03)';
                        $tierRateColor  = '#00d47c';
                    } elseif (in_array($tag, ['premium', 'gold', 'best value'])) {
                        $tierBorderColor = '#f5c542';
                        $tierBadgeBg    = 'rgba(245,197,66,.1)';
                        $tierBadgeTxt   = '#f5c542';
                        $tierFaIcon     = 'fa-trophy';
                        $tierHeaderBg   = 'rgba(245,197,66,.03)';
                        $tierRateColor  = '#f5c542';
                    } elseif (in_array($tag, ['popular', 'silver', 'recommended'])) {
                        $tierBorderColor = '#4a6cf7';
                        $tierBadgeBg    = 'rgba(74,108,247,.1)';
                        $tierBadgeTxt   = '#6e8efb';
                        $tierFaIcon     = 'fa-bolt';
                        $tierHeaderBg   = 'rgba(74,108,247,.03)';
                        $tierRateColor  = '#6e8efb';
                    } else {
                        $tierBorderColor = '#1e1e1e';
                        $tierBadgeBg    = 'rgba(74,108,247,.1)';
                        $tierBadgeTxt   = '#6e8efb';
                        $tierFaIcon     = 'fa-coins';
                        $tierHeaderBg   = '';
                        $tierRateColor  = '#6e8efb';
                    }
                ?>
                <div class="bg-[#111] rounded-[13px] overflow-hidden transition-all"
                     style="border:1px solid <?php echo e($tierBorderColor); ?>;"
                     x-data="{
                        amount: <?php echo e($plan->min_price); ?>,
                        min: <?php echo e($plan->min_price); ?>,
                        max: <?php echo e($plan->max_price); ?>,
                        rate: <?php echo e($plan->increment_amount); ?>,
                        type: '<?php echo e($plan->increment_type); ?>',
                        interval: '<?php echo e($plan->increment_interval); ?>',
                        get roi() {
                            let amt = Math.max(this.min, Math.min(this.max, this.amount || this.min));
                            return this.type === 'Percentage' ? (amt * this.rate / 100).toFixed(2) : parseFloat(this.rate).toFixed(2);
                        },
                        get projected() {
                            let r = parseFloat(this.roi);
                            let multipliers = {'Monthly': 1, 'Weekly': 4.3, 'Daily': 30, 'Hourly': 720, 'Every 30 Minutes': 1440};
                            let m = multipliers[this.interval] || 30;
                            return (r * m).toFixed(2);
                        }
                     }">

                    
                    <div class="p-[15px] text-center border-b border-[#161616]"
                         style="<?php echo e($tierHeaderBg ? 'background:' . $tierHeaderBg . ';' : ''); ?>">
                        <div class="inline-flex items-center justify-center w-[38px] h-[38px] rounded-[10px] bg-[#1a1a1a] mb-[10px]">
                            <i class="fa-solid <?php echo e($tierFaIcon); ?>" style="color:<?php echo e($tierRateColor); ?>;font-size:.9rem;"></i>
                        </div>
                        <h3 class="text-[.95rem] font-[500] text-white"><?php echo e($plan->name); ?></h3>
                        <?php if($plan->tag): ?>
                            <span class="inline-block mt-[4px] px-[8px] py-[2px] text-[.68rem] font-[600] rounded-[20px]"
                                  style="background:<?php echo e($tierBadgeBg); ?>;color:<?php echo e($tierBadgeTxt); ?>;"><?php echo e($plan->tag); ?></span>
                        <?php endif; ?>
                        <div class="mt-[10px]">
                            <span class="font-sora font-[300] text-[1.6rem]"
                                  style="color:<?php echo e($tierRateColor); ?>;"><?php echo e($plan->increment_amount); ?><?php echo e($plan->increment_type == 'Percentage' ? '%' : \App\Helpers\CurrencyHelper::getUserSymbol()); ?></span>
                            <span class="text-[.72rem] text-[#555] ml-[4px]"><?php echo e($plan->increment_interval); ?></span>
                        </div>
                    </div>

                    
                    <div class="p-[15px] space-y-[8px]">
                        <div class="flex items-center justify-between">
                            <span class="text-[#444] text-[.72rem] uppercase tracking-[.07em]">Minimum</span>
                            <span class="text-white text-[.82rem] font-[500] font-sora"><?php echo \App\Helpers\CurrencyHelper::formatForUser($plan->min_price); ?></span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[#444] text-[.72rem] uppercase tracking-[.07em]">Maximum</span>
                            <span class="text-white text-[.82rem] font-[500] font-sora"><?php echo \App\Helpers\CurrencyHelper::formatForUser($plan->max_price); ?></span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[#444] text-[.72rem] uppercase tracking-[.07em]">Duration</span>
                            <span class="text-white text-[.82rem] font-[500]"><?php echo e($plan->expiration); ?></span>
                        </div>
                        <?php if($plan->gift > 0): ?>
                            <div class="flex items-center justify-between">
                                <span class="text-[#444] text-[.72rem] uppercase tracking-[.07em]">Bonus</span>
                                <span class="text-grn text-[.82rem] font-[500] font-sora"><?php echo \App\Helpers\CurrencyHelper::formatForUser($plan->gift); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>

                    
                    <div class="px-[15px] pb-[12px]">
                        <div class="bg-[#0d0d0d] border border-[#1e1e1e] rounded-[10px] p-[12px]">
                            <div class="text-[#444] text-[.68rem] uppercase tracking-[.07em] mb-[8px]">Calculate Returns</div>
                            <input type="number" x-model.number="amount"
                                   :min="min" :max="max"
                                   :placeholder="'<?php echo \App\Helpers\CurrencyHelper::getUserSymbol(); ?>' + min + ' – <?php echo \App\Helpers\CurrencyHelper::getUserSymbol(); ?>' + max"
                                   class="w-full px-[13px] py-[10px] rounded-[10px] bg-[#111] border border-[#1e1e1e] text-white text-[.88rem] placeholder-[#333] focus:outline-none focus:border-[#2a2a2a] mb-[8px]">
                            <div class="flex items-center justify-between text-[.72rem]">
                                <span class="text-[#555]">Per <?php echo e($plan->increment_interval); ?></span>
                                <span class="text-grn font-[500] font-sora" x-text="'<?php echo \App\Helpers\CurrencyHelper::getUserSymbol(); ?>' + roi"></span>
                            </div>
                            <div class="flex items-center justify-between text-[.72rem] mt-[4px]">
                                <span class="text-[#555]">Est. Monthly</span>
                                <span class="text-blue2 font-[500] font-sora" x-text="'<?php echo \App\Helpers\CurrencyHelper::getUserSymbol(); ?>' + projected"></span>
                            </div>
                        </div>
                    </div>

                    
                    <div class="px-[15px] pb-[15px]">
                        <button type="button"
                                onclick="openInvestDrawer(<?php echo e($plan->id); ?>)"
                                class="w-full py-[14px] rounded-[12px] bg-[#4a6cf7] hover:opacity-[.88] text-white text-[.95rem] font-[500] transition-all">
                            Invest Now
                        </button>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        
        <?php if(count($plans) == 0): ?>
            <div class="text-center py-12 px-5 text-[#444]">
                <i class="fa-solid fa-chart-bar text-[2rem] block mb-[10px] opacity-20"></i>
                <p class="text-[.84rem]">No investment plans available at the moment.</p>
            </div>
        <?php endif; ?>

    </div>

    
    <div x-data="{ open: false }"
         x-on:open-invest-drawer.window="open = true"
         x-on:keydown.escape.window="open = false">
        
        <div x-show="open" x-cloak
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-40"
             style="background:rgba(0,0,0,.72);backdrop-filter:blur(4px);"
             @click="open = false"></div>
        
        <div x-show="open" x-cloak
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="translate-x-full"
             class="fixed inset-y-0 right-0 z-50 w-full max-w-lg overflow-y-auto"
             style="background:#0d0d0d;border-left:1px solid #1e1e1e;">
            
            <div class="sticky top-0 z-10 flex items-center justify-between px-[18px] py-[14px]"
                 style="background:rgba(13,13,13,.98);border-bottom:1px solid #161616;">
                <div class="flex items-center gap-[12px]">
                    <button @click="open = false"
                            class="w-[36px] h-[36px] flex items-center justify-center rounded-[10px] text-[#888] hover:text-white transition-colors"
                            style="background:#111;border:1px solid #1e1e1e;">
                        <i class="fa-solid fa-chevron-left text-[.75rem]"></i>
                    </button>
                    <div class="text-[.95rem] font-[500] text-white">Invest in Plan</div>
                </div>
                <button @click="open = false"
                        class="w-[36px] h-[36px] flex items-center justify-center rounded-[10px] text-[#888] hover:text-white transition-colors"
                        style="background:#111;border:1px solid #1e1e1e;">
                    <i class="fa-solid fa-xmark text-[.85rem]"></i>
                </button>
            </div>
            
            <div class="p-[18px]">
                <?php
if (! isset($_instance)) {
    $html = \Livewire\Livewire::mount('user.investment-plan', [])->html();
} elseif ($_instance->childHasBeenRendered('jHHvYiP')) {
    $componentId = $_instance->getRenderedChildComponentId('jHHvYiP');
    $componentTag = $_instance->getRenderedChildComponentTagName('jHHvYiP');
    $html = \Livewire\Livewire::dummyMount($componentId, $componentTag);
    $_instance->preserveRenderedChild('jHHvYiP');
} else {
    $response = \Livewire\Livewire::mount('user.investment-plan', []);
    $html = $response->html();
    $_instance->logRenderedChild('jHHvYiP', $response->id(), \Livewire\Livewire::getRootElementTagName($html));
}
echo $html;
?>
            </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    function openInvestDrawer(planId) {
        Livewire.emit('selectPlanById', planId);
        window.dispatchEvent(new CustomEvent('open-invest-drawer'));
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\mplans.blade.php ENDPATH**/ ?>