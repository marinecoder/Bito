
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

    
    <?php echo $__env->make('user.partials.page-header', ['title' => 'Transaction History', 'subtitle' => 'View all your trade transaction records'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    
    <div class="rounded-[13px] bg-[#111] border border-[#1e1e1e] overflow-hidden">
        <div class="px-[15px] py-3 border-b border-[#1e1e1e] flex items-center gap-2">
            <i class="fa-solid fa-clock-rotate-left text-[.85rem] text-blue2"></i>
            <h3 class="text-[.88rem] font-medium text-white">Trading History</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-[.88rem]">
                <thead>
                    <tr class="border-b border-[#1e1e1e]">
                        <th class="px-[15px] py-3 text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em]">Asset</th>
                        <th class="px-[15px] py-3 text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em]">Amount</th>
                        <th class="px-[15px] py-3 text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em]">Type</th>
                        <th class="px-[15px] py-3 text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em]">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1e1e1e]">
                    <?php $__empty_1 = true; $__currentLoopData = $t_history; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $history): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-[rgba(255,255,255,.025)] transition-colors">
                            <td class="px-[15px] py-3.5 text-white font-medium"><?php echo e($history->plan); ?></td>
                            <td class="px-[15px] py-3.5 text-white"><?php echo \App\Helpers\CurrencyHelper::formatForUser($history->amount); ?></td>
                            <td class="px-[15px] py-3.5">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[.72rem] font-medium
                                    <?php if(in_array(strtolower($history->type), ['profit','win'])): ?> bg-[rgba(0,212,124,.1)] text-grn
                                    <?php elseif(strtolower($history->type) === 'lose' || strtolower($history->type) === 'loss'): ?> bg-[rgba(255,69,96,.1)] text-red2
                                    <?php else: ?> bg-[#1a1a1a] text-[#aaa] <?php endif; ?>">
                                    <?php echo e($history->type); ?>

                                </span>
                            </td>
                            <td class="px-[15px] py-3.5 text-[#555] text-[.72rem]"><?php echo e(\Carbon\Carbon::parse($history->created_at)->toDayDateTimeString()); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="4" class="px-[15px] py-8 text-center text-[#555] text-[.82rem]">
                                <i class="fa-solid fa-folder-open block text-2xl mb-2 text-[#333]"></i>
                                No trading history yet.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if(method_exists($t_history, 'links')): ?>
            <div class="px-[15px] py-3 border-t border-[#1e1e1e]">
                <?php echo e($t_history->onEachSide(1)->links('vendor.pagination.trw')); ?>

            </div>
        <?php endif; ?>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\thistory.blade.php ENDPATH**/ ?>