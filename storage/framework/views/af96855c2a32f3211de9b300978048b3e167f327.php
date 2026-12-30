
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
            <div class="inner-title">Trading Signals</div>
        </div>

        
        <div class="flex items-center gap-[7px] mb-5 overflow-x-auto" style="scrollbar-width:none">
            <a href="<?php echo e(route('user.signal.plans')); ?>" class="px-[13px] py-[6px] rounded-[20px] text-[.75rem] font-medium bg-[#111] border border-[#1e1e1e] text-[#444] hover:border-[#2a2a2a] hover:text-[#aaa] whitespace-nowrap flex-shrink-0 no-underline transition-all">Signal Plans</a>
            <a href="<?php echo e(route('user.signal.subscriptions')); ?>" class="px-[13px] py-[6px] rounded-[20px] text-[.75rem] font-medium bg-[#111] border border-[#1e1e1e] text-[#444] hover:border-[#2a2a2a] hover:text-[#aaa] whitespace-nowrap flex-shrink-0 no-underline transition-all">My Plans</a>
        </div>

        
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
            <?php if($signals->isEmpty()): ?>
                <div class="p-8 text-center flex flex-col items-center gap-3">
                    <div class="w-[52px] h-[52px] rounded-[14px] bg-[#1a1a1a] flex items-center justify-center text-[#333] text-[1.3rem]"><i class="fa-solid fa-signal-bars-slash"></i></div>
                    <p class="text-[#555] text-[.85rem]">No signals available at the moment.</p>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-[#1e1e1e]">
                                <th class="px-5 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">#</th>
                                <th class="px-5 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Signal</th>
                                <th class="px-5 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Entry Price</th>
                                <th class="px-5 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Take Profit</th>
                                <th class="px-5 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Stop Loss</th>
                                <th class="px-5 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Leverage</th>
                                <th class="px-5 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Status</th>
                                <th class="px-5 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#161616]">
                            <?php $__currentLoopData = $signals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $signal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="hover:bg-[#161616] transition-colors">
                                    <td class="px-5 py-3 text-[#555] text-[.82rem]"><?php echo e($key + 1); ?></td>
                                    <td class="px-5 py-3 font-medium text-white text-[.88rem]"><?php echo e($signal->name); ?></td>
                                    <td class="px-5 py-3 text-white font-sora text-[.82rem]"><?php echo \App\Helpers\CurrencyHelper::formatForUser($signal->entry_price); ?></td>
                                    <td class="px-5 py-3 text-grn font-sora text-[.82rem]"><?php echo \App\Helpers\CurrencyHelper::formatForUser($signal->take_profit); ?></td>
                                    <td class="px-5 py-3 text-red2 font-sora text-[.82rem]"><?php echo \App\Helpers\CurrencyHelper::formatForUser($signal->stop_loss); ?></td>
                                    <td class="px-5 py-3 text-blue2 font-sora text-[.82rem]"><?php echo e($signal->leverage); ?>x</td>
                                    <td class="px-5 py-3">
                                        <?php if(strtolower($signal->status) == 'active'): ?>
                                            <span class="px-[9px] py-[3px] text-[.68rem] font-medium rounded-full bg-grn/10 text-grn"><?php echo e($signal->status); ?></span>
                                        <?php elseif(strtolower($signal->status) == 'closed'): ?>
                                            <span class="px-[9px] py-[3px] text-[.68rem] font-medium rounded-full bg-[#555]/10 text-[#555]"><?php echo e($signal->status); ?></span>
                                        <?php else: ?>
                                            <span class="px-[9px] py-[3px] text-[.68rem] font-medium rounded-full bg-ylw/10 text-ylw"><?php echo e($signal->status); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-5 py-3 text-[#555] text-[.72rem]"><?php echo e(\Carbon\Carbon::parse($signal->updated_at)->toDayDateTimeString()); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\signals\index.blade.php ENDPATH**/ ?>