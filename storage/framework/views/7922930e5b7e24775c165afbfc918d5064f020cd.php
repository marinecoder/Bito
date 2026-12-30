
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
        <a href="<?php echo e(route('copyTrading')); ?>" class="inner-back"><i class="fa-solid fa-chevron-left"></i></a>
        <div class="inner-title">Copy Trade History</div>
    </div>

    <?php if($sessions->count() > 0): ?>
        <div class="grid grid-cols-1 gap-[9px]">
            <?php $__currentLoopData = $sessions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $position): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $payout = $position->totalPayout();
                    $profit = $payout - $position->invested_amount;
                    $statusClass = match($position->status) {
                        'completed' => 'bg-[rgba(74,108,247,.1)] text-blue2',
                        'stopped'   => 'bg-[rgba(255,69,96,.1)] text-red2',
                        'settled'   => 'bg-[rgba(245,197,66,.1)] text-[#f5c542]',
                        default     => 'bg-[#1a1a1a] text-[#444]',
                    };
                ?>

                <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">

                    
                    <div class="flex items-center gap-[12px] mb-[14px]">
                        <?php if($position->expert && $position->expert->profile_picture): ?>
                            <img src="<?php echo e(asset('storage/app/public/' . $position->expert->profile_picture)); ?>"
                                 class="w-[42px] h-[42px] rounded-full object-cover border border-[#2a2a2a] flex-shrink-0"
                                 alt="<?php echo e($position->expert->name); ?>">
                        <?php else: ?>
                            <div class="w-[42px] h-[42px] rounded-full bg-[#1a1a1a] border border-[#1e1e1e] flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-user text-[#444]"></i>
                            </div>
                        <?php endif; ?>
                        <div class="flex-1 min-w-0">
                            <div class="font-medium text-[.92rem] text-white truncate"><?php echo e($position->expert->name ?? 'Unknown Expert'); ?></div>
                            <div class="text-[.72rem] text-[#444]"><?php echo e($position->started_at->format('M d, Y')); ?> &ndash; <?php echo e($position->expires_at->format('M d, Y')); ?></div>
                        </div>
                        <span class="text-[.72rem] px-[10px] py-[3px] rounded-full flex-shrink-0 <?php echo e($statusClass); ?>"><?php echo e(ucfirst($position->status)); ?></span>
                    </div>

                    
                    <div class="grid grid-cols-3 gap-[9px] mb-[12px]">
                        <div class="bg-[#161616] rounded-[10px] p-[10px]">
                            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[4px]">Invested</div>
                            <div class="font-sora font-bold text-[.88rem] text-white"><?php echo \App\Helpers\CurrencyHelper::formatForUser($position->invested_amount); ?></div>
                        </div>
                        <div class="bg-[#161616] rounded-[10px] p-[10px]">
                            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[4px]">Profit</div>
                            <div class="font-sora font-bold text-[.88rem] <?php echo e($profit >= 0 ? 'text-grn' : 'text-red2'); ?>">
                                <?php echo e($profit >= 0 ? '+' : ''); ?><?php echo \App\Helpers\CurrencyHelper::formatForUser($profit); ?>
                            </div>
                        </div>
                        <div class="bg-[#161616] rounded-[10px] p-[10px]">
                            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[4px]">Payout</div>
                            <div class="font-sora font-bold text-[.88rem] text-blue2"><?php echo \App\Helpers\CurrencyHelper::formatForUser($payout); ?></div>
                        </div>
                    </div>

                    
                    <?php if($position->settled_at): ?>
                        <div class="flex items-center justify-between text-[.74rem] text-[#444] border-t border-[#1e1e1e] pt-[10px]">
                            <span>
                                <i class="fa-solid fa-check-circle text-grn mr-[4px]"></i>
                                Settled <?php echo e($position->settled_at->format('M d, Y \a\t H:i')); ?>

                            </span>
                            <?php if($position->settled_by): ?>
                                <span class="text-[#333]">by <?php echo e($position->settled_by); ?></span>
                            <?php endif; ?>
                        </div>
                    <?php elseif($position->status === 'stopped'): ?>
                        <div class="flex items-center text-[.74rem] text-[#444] border-t border-[#1e1e1e] pt-[10px]">
                            <i class="fa-solid fa-stop-circle text-red2 mr-[4px]"></i>
                            Stopped manually on <?php echo e($position->updated_at->format('M d, Y')); ?>

                        </div>
                    <?php endif; ?>

                    
                    <div class="mt-[12px]">
                        <a href="<?php echo e(route('copyTrading.position', $position->id)); ?>"
                           class="flex items-center justify-center gap-[6px] py-[9px] rounded-[10px] bg-[rgba(74,108,247,.06)] border border-[rgba(74,108,247,.15)] text-blue2 text-[.78rem] font-medium hover:bg-[rgba(74,108,247,.12)] transition-colors">
                            <i class="fa-solid fa-chart-line text-[.72rem]"></i>
                            View Trade History
                        </a>
                    </div>

                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        
        <div class="mt-[18px]"><?php echo e($sessions->links()); ?></div>

    <?php else: ?>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[40px] text-center">
            <i class="fa-solid fa-clock-rotate-left text-[#2a2a2a] text-[2.5rem] mb-[14px] block"></i>
            <p class="text-[#aaa] text-[.88rem] mb-[14px]">No past copy trade sessions found.</p>
            <a href="<?php echo e(route('copyTrading')); ?>"
               class="inline-flex items-center gap-[7px] bg-[rgba(74,108,247,.12)] border border-[rgba(74,108,247,.2)] text-blue2 text-[.82rem] font-medium px-[18px] py-[10px] rounded-[10px] hover:bg-[rgba(74,108,247,.2)] transition-colors">
                <i class="fa-solid fa-users text-[.75rem]"></i>
                Browse Experts
            </a>
        </div>
    <?php endif; ?>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\copy_trading\history.blade.php ENDPATH**/ ?>