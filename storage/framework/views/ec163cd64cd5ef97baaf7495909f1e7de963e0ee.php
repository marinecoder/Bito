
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
        <div class="inner-back" onclick="history.back()"><i class="fa-solid fa-chevron-left"></i></div>
        <div class="inner-title">Copy Trading</div>
    </div>

    
    <div class="grid grid-cols-2 gap-[9px] mb-[18px]">
        <a href="<?php echo e(route('copyTrading.active')); ?>"
           class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[12px] flex items-center gap-[10px] hover:border-[#2a2a2a] transition-colors">
            <div class="w-[36px] h-[36px] rounded-[10px] bg-[rgba(0,212,124,.1)] flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-circle-play text-grn text-[.95rem]"></i>
            </div>
            <div>
                <div class="font-medium text-[.85rem] text-white">Active Copies</div>
                <?php if($activeCount > 0): ?>
                    <div class="text-[.72rem] text-grn"><?php echo e($activeCount); ?> running</div>
                <?php else: ?>
                    <div class="text-[.72rem] text-[#444]">None active</div>
                <?php endif; ?>
            </div>
        </a>
        <a href="<?php echo e(route('copyTrading.history')); ?>"
           class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[12px] flex items-center gap-[10px] hover:border-[#2a2a2a] transition-colors">
            <div class="w-[36px] h-[36px] rounded-[10px] bg-[rgba(74,108,247,.1)] flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-clock-rotate-left text-blue2 text-[.95rem]"></i>
            </div>
            <div>
                <div class="font-medium text-[.85rem] text-white">History</div>
                <div class="text-[.72rem] text-[#444]">Past sessions</div>
            </div>
        </a>
    </div>

    
    <div class="flex items-center border-b border-[#111] mb-[18px]">
        <div class="text-white border-b-2 border-blue2 font-medium text-[.88rem] pb-[8px] mr-[24px]">Available Experts</div>
    </div>

    
    <?php if($experts->count() > 0): ?>
        <div class="grid grid-cols-1 gap-[9px]">
            <?php $__currentLoopData = $experts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $expert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('copyTrading.expert', $expert->id)); ?>"
                   class="block bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] hover:border-[#2a2a2a] transition-colors">
                    
                    <div class="flex items-center gap-[12px] mb-[12px]">
                        <div class="relative flex-shrink-0">
                            <?php if($expert->profile_picture): ?>
                                <img src="<?php echo e(asset('storage/app/public/' . $expert->profile_picture)); ?>"
                                     alt="<?php echo e($expert->name); ?>"
                                     class="w-[46px] h-[46px] rounded-full object-cover border border-[#2a2a2a]">
                            <?php else: ?>
                                <div class="w-[46px] h-[46px] rounded-full bg-[#1a1a1a] border border-[#1e1e1e] flex items-center justify-center">
                                    <i class="fa-solid fa-user text-[#444] text-[1rem]"></i>
                                </div>
                            <?php endif; ?>
                            <span class="absolute bottom-0 right-0 w-[10px] h-[10px] bg-acc rounded-full border-2 border-[#111]"></span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="font-medium text-[.95rem] text-white truncate"><?php echo e($expert->name); ?></div>
                            <div class="flex items-center gap-[8px] mt-[3px] flex-wrap">
                                <span class="bg-[rgba(74,108,247,.1)] text-blue2 text-[.68rem] font-medium px-[7px] py-[2px] rounded-[5px]"><?php echo e($expert->area_of_expertise); ?></span>
                                <?php if($expert->fee_percentage > 0): ?>
                                    <span class="bg-[rgba(245,197,66,.1)] text-[#f5c542] text-[.68rem] px-[7px] py-[2px] rounded-[5px]"><?php echo e(number_format($expert->fee_percentage, 1)); ?>% fee</span>
                                <?php endif; ?>
                                <span class="text-[#444] text-[.72rem]"><?php echo e(number_format($expert->followers_count)); ?> followers</span>
                            </div>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <?php if($expert->profit_percentage > 0): ?>
                                <div class="font-sora font-bold text-[1.1rem] text-grn"><?php echo e(number_format($expert->profit_percentage, 1)); ?>%</div>
                                <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em]">target profit</div>
                            <?php else: ?>
                                <div class="font-sora font-bold text-[1.1rem] text-grn"><?php echo e(number_format($expert->daily_roi, 2)); ?>%</div>
                                <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em]">daily ROI</div>
                            <?php endif; ?>
                        </div>
                    </div>

                    
                    <div class="grid grid-cols-4 gap-[9px] pt-[12px] border-t border-[#1e1e1e]">
                        <div class="text-center">
                            <?php $dh = $expert->getDurationInHours(); ?>
                            <div class="font-sora font-bold text-[.88rem] text-white"><?php echo e($dh >= 24 ? round($dh/24).'d' : $dh.'h'); ?></div>
                            <div class="text-[.68rem] text-[#444] mt-[2px]">Duration</div>
                        </div>
                        <div class="text-center">
                            <div class="font-sora font-bold text-[.88rem] text-grn"><?php echo e(number_format($expert->total_roi, 1)); ?>%</div>
                            <div class="text-[.68rem] text-[#444] mt-[2px]">Total ROI</div>
                        </div>
                        <div class="text-center">
                            <div class="font-sora font-bold text-[.88rem] text-white"><?php echo e(number_format($expert->win_rate ?? 0)); ?>%</div>
                            <div class="text-[.68rem] text-[#444] mt-[2px]">Win Rate</div>
                        </div>
                        <div class="text-center">
                            <div class="font-sora font-bold text-[.88rem] text-blue2"><?php echo \App\Helpers\CurrencyHelper::formatForUser($expert->min_startup_capital); ?></div>
                            <div class="text-[.68rem] text-[#444] mt-[2px]">Min Cap</div>
                        </div>
                    </div>

                    
                    <div class="mt-[12px] flex items-center justify-center gap-[6px] py-[10px] rounded-[10px] bg-[rgba(74,108,247,.08)] border border-[rgba(74,108,247,.2)] text-blue2 text-[.82rem] font-medium hover:bg-[rgba(74,108,247,.15)] transition-colors">
                        <i class="fa-solid fa-arrow-right text-[.72rem]"></i>
                        View Expert
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="mt-[18px]"><?php echo e($experts->links()); ?></div>
    <?php else: ?>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[32px] text-center">
            <i class="fa-solid fa-users text-[#2a2a2a] text-[2.5rem] mb-[12px] block"></i>
            <p class="text-[#aaa] text-[.88rem]">No experts available at the moment.</p>
        </div>
    <?php endif; ?>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\copy_trading\index.blade.php ENDPATH**/ ?>