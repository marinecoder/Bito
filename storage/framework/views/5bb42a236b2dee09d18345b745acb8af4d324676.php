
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

    <?php
        $tabLabels = [
            'overview'     => ['label' => 'Overview',      'icon' => 'fa-grip'],
            'trading'      => ['label' => 'Trading',       'icon' => 'fa-chart-bar'],
            'investments'  => ['label' => 'Investments',   'icon' => 'fa-money-bills'],
            'copy_trading' => ['label' => 'Copy Trading',  'icon' => 'fa-copy'],
            'bot_trading'  => ['label' => 'Bot Trading',   'icon' => 'fa-microchip'],
            'pre_ipo'      => ['label' => 'Pre-IPO',       'icon' => 'fa-building'],
            'stocktrading' => ['label' => 'Stocks',        'icon' => 'fa-chart-bar'],
            'nfts'         => ['label' => 'NFTs',          'icon' => 'fa-gem'],
            'loans'        => ['label' => 'Loans',         'icon' => 'fa-hand'],
            'crypto_swaps' => ['label' => 'Crypto Swaps',  'icon' => 'fa-arrows-rotate'],
        ];
    ?>

<div class="inner-page">

    
    <div class="inner-hdr">
        <div class="inner-back" onclick="history.back()"><i class="fa-solid fa-chevron-left"></i></div>
        <div class="inner-title">Portfolio</div>
    </div>

    
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
        <div class="grid grid-cols-2 gap-[9px]">
            <div>
                <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Net Worth</div>
                <div class="font-sora font-bold text-[1.6rem] text-white"><?php echo \App\Helpers\CurrencyHelper::formatForUser($netWorth); ?></div>
                <div class="text-[.72rem] text-[#444] mt-0.5">All assets combined</div>
            </div>
            <div>
                <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Total Invested</div>
                <div class="font-sora font-bold text-[1.2rem] text-white"><?php echo \App\Helpers\CurrencyHelper::formatForUser($totalInvested); ?></div>
                <div class="text-[.72rem] text-[#444] mt-0.5">Across all modules</div>
            </div>
            <div>
                <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Total P/L</div>
                <div class="font-sora font-bold text-[1.2rem] <?php echo e($totalPL >= 0 ? 'text-grn' : 'text-red2'); ?>">
                    <?php echo e($totalPL >= 0 ? '+' : ''); ?><?php echo \App\Helpers\CurrencyHelper::formatForUser($totalPL); ?>
                </div>
                <div class="text-[.72rem] text-[#444] mt-0.5">Realized + unrealized</div>
            </div>
            <div>
                <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Account Balance</div>
                <div class="font-sora font-bold text-[1.2rem] text-blue2"><?php echo \App\Helpers\CurrencyHelper::formatForUser($user->account_bal ?? 0); ?></div>
                <div class="text-[.72rem] text-[#444] mt-0.5">Available cash</div>
            </div>
        </div>
    </div>

    
    <div x-data="{ tab: 'overview' }">
        
        <div class="mb-[9px] overflow-x-auto scrollbar-none border-b border-[#111]">
            <div class="flex items-center gap-0 min-w-max" role="tablist" aria-label="Portfolio sections">
                <?php $__currentLoopData = $tabLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $meta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if(!empty($tabs[$key])): ?>
                        <button @click="tab = '<?php echo e($key); ?>'"
                                :class="tab === '<?php echo e($key); ?>' ? 'text-white border-b-2 border-blue2 font-medium' : 'text-[#444] border-b-2 border-transparent hover:text-[#aaa]'"
                                class="inline-flex items-center gap-1.5 px-0 py-[14px] mr-6 text-[.88rem] transition-colors whitespace-nowrap shrink-0"
                                role="tab"
                                :aria-selected="tab === '<?php echo e($key); ?>' ? 'true' : 'false'">
                            <i class="fa-solid <?php echo e($meta['icon']); ?> text-[.82rem]"></i>
                            <?php echo e($meta['label']); ?>

                        </button>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        
        <?php if(!empty($tabs['overview'])): ?>
            <div x-show="tab === 'overview'" x-cloak>
                <?php echo $__env->make('user.trades.partials.portfolio-tab-overview', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        <?php endif; ?>

        <?php if(!empty($tabs['trading'])): ?>
            <div x-show="tab === 'trading'" x-cloak>
                <?php echo $__env->make('user.trades.partials.portfolio-tab-trading', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        <?php endif; ?>

        <?php if(!empty($tabs['investments'])): ?>
            <div x-show="tab === 'investments'" x-cloak>
                <?php echo $__env->make('user.trades.partials.portfolio-tab-investments', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        <?php endif; ?>

        <?php if(!empty($tabs['copy_trading'])): ?>
            <div x-show="tab === 'copy_trading'" x-cloak>
                <?php echo $__env->make('user.trades.partials.portfolio-tab-copy-trading', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        <?php endif; ?>

        <?php if(!empty($tabs['bot_trading'])): ?>
            <div x-show="tab === 'bot_trading'" x-cloak>
                <?php echo $__env->make('user.trades.partials.portfolio-tab-bot-trading', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        <?php endif; ?>

        <?php if(!empty($tabs['pre_ipo'])): ?>
            <div x-show="tab === 'pre_ipo'" x-cloak>
                <?php echo $__env->make('user.trades.partials.portfolio-tab-pre-ipo', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        <?php endif; ?>

        <?php if(!empty($tabs['stocktrading'])): ?>
            <div x-show="tab === 'stocktrading'" x-cloak>
                <?php echo $__env->make('user.trades.partials.portfolio-tab-stocks', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        <?php endif; ?>

        <?php if(!empty($tabs['nfts'])): ?>
            <div x-show="tab === 'nfts'" x-cloak>
                <?php echo $__env->make('user.trades.partials.portfolio-tab-nfts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        <?php endif; ?>

        <?php if(!empty($tabs['loans'])): ?>
            <div x-show="tab === 'loans'" x-cloak>
                <?php echo $__env->make('user.trades.partials.portfolio-tab-loans', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        <?php endif; ?>

        <?php if(!empty($tabs['crypto_swaps'])): ?>
            <div x-show="tab === 'crypto_swaps'" x-cloak>
                <?php echo $__env->make('user.trades.partials.portfolio-tab-crypto-swaps', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        <?php endif; ?>
    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\trades\portfolio.blade.php ENDPATH**/ ?>