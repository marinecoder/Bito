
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

    
    <div class="flex items-center gap-[12px] mb-[22px]">
        <a href="<?php echo e(route('assetbalance')); ?>" class="inner-back"><i class="fa-solid fa-chevron-left"></i></a>
        <div>
            <div class="inner-title">Swap History</div>
            <p class="text-[.82rem] text-[#555] mt-[2px]">Your crypto swap transaction history</p>
        </div>
    </div>

    
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-[#1e1e1e]">
                        <th class="px-[15px] py-[11px] text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Source</th>
                        <th class="px-[15px] py-[11px] text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Destination</th>
                        <th class="px-[15px] py-[11px] text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Amount (src)</th>
                        <th class="px-[15px] py-[11px] text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Quantity (dest)</th>
                        <th class="px-[15px] py-[11px] text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1e1e1e]">
                    <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tran): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-[#161616] transition-colors">
                            <td class="px-[15px] py-[11px] font-medium text-white"><?php echo e($tran->source); ?></td>
                            <td class="px-[15px] py-[11px] text-white"><?php echo e($tran->dest); ?></td>
                            <td class="px-[15px] py-[11px] text-white"><?php echo e(rtrim(rtrim(number_format((float) $tran->amount, 6, '.', ','), '0'), '.')); ?></td>
                            <td class="px-[15px] py-[11px] text-white"><?php echo e(rtrim(rtrim(number_format((float) $tran->quantity, 6, '.', ''), '0'), '.')); ?></td>
                            <td class="px-[15px] py-[11px] text-[#555] text-[.75rem]"><?php echo e(\Carbon\Carbon::parse($tran->created_at)->toDayDateTimeString()); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="px-[15px] py-[32px] text-center text-[#444] text-[.84rem]">No record available</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="px-[15px] py-[11px] border-t border-[#1e1e1e]"><?php echo e($transactions->links()); ?></div>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\crypto-transaction.blade.php ENDPATH**/ ?>