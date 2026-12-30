
<?php $__env->startSection('title', 'My Real Estate Investments'); ?>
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
    <?php echo $__env->make('user.partials.page-header', ['title' => 'My Real Estate', 'subtitle' => 'Your property investment portfolio'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <?php echo $__env->make('user.partials.stat-card', [
            'label' => 'Total Invested',
            'value' => \App\Helpers\CurrencyHelper::formatForUser($totalInvested),
            'icon'  => 'banknotes',
            'color' => 'primary',
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('user.partials.stat-card', [
            'label' => 'Total Profit',
            'value' => \App\Helpers\CurrencyHelper::formatForUser($totalProfit),
            'icon'  => 'arrow-trending-up',
            'color' => 'gain',
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('user.partials.stat-card', [
            'label' => 'Active',
            'value' => $activeCount,
            'icon'  => 'chart-bar',
            'color' => 'info',
        ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>

    
    <div class="flex items-center justify-between mb-4">
        <a href="<?php echo e(route('realestate')); ?>"
           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary hover:opacity-90 text-white text-sm font-medium transition-colors">
            <i class="fa-solid fa-building"></i>
            Browse Properties
        </a>
    </div>

    
    <div class="space-y-4">
        <?php $__empty_1 = true; $__currentLoopData = $investments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $progressPercent = 0;
                $daysLeft = 0;
                if ($inv->status === 'active' && $inv->activated_at && $inv->expire_date) {
                    $totalDays = max(1, $inv->activated_at->diffInDays($inv->expire_date));
                    $elapsed   = $inv->activated_at->diffInDays(now()->min($inv->expire_date));
                    $progressPercent = round(($elapsed / $totalDays) * 100, 1);
                    $daysLeft  = max(0, (int) now()->diffInDays($inv->expire_date, false));
                }
                $statusColor = match($inv->status) {
                    'active'    => 'text-emerald-400 bg-emerald-500/10 border-emerald-500/20',
                    'expired'   => 'text-amber-400 bg-amber-500/10 border-amber-500/20',
                    'cancelled' => 'text-red-400 bg-red-500/10 border-red-500/20',
                    default     => 'text-[#666] bg-[#111] border-[#222]',
                };
            ?>
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[14px] overflow-hidden">

                
                <?php if($inv->property?->image): ?>
                    <div class="relative h-[100px] overflow-hidden">
                        <img src="<?php echo e(asset('storage/app/public/' . $inv->property->image)); ?>"
                             alt="<?php echo e($inv->property->name); ?>"
                             class="w-full h-full object-cover opacity-60">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#111] via-transparent to-transparent"></div>
                        <div class="absolute bottom-3 left-4">
                            <div class="font-semibold text-[.9rem]"><?php echo e($inv->property->name); ?></div>
                            <div class="text-[#888] text-[.72rem] flex items-center gap-1">
                                <i class="fa-solid fa-location-dot text-[.65rem]"></i><?php echo e($inv->property->location); ?>

                            </div>
                        </div>
                        <span class="absolute top-3 right-3 px-2 py-0.5 rounded-[6px] border text-[.7rem] font-medium <?php echo e($statusColor); ?>">
                            <?php echo e(ucfirst($inv->status)); ?>

                        </span>
                    </div>
                <?php else: ?>
                    <div class="flex items-center justify-between px-4 pt-4 pb-2">
                        <div>
                            <div class="font-semibold text-[.9rem]"><?php echo e($inv->property->name ?? 'Property'); ?></div>
                            <div class="text-[#555] text-[.72rem]"><?php echo e($inv->property->location ?? ''); ?></div>
                        </div>
                        <span class="px-2 py-0.5 rounded-[6px] border text-[.7rem] font-medium <?php echo e($statusColor); ?>">
                            <?php echo e(ucfirst($inv->status)); ?>

                        </span>
                    </div>
                <?php endif; ?>

                <div class="px-4 py-4 space-y-3">
                    
                    <div class="grid grid-cols-3 gap-3 text-center">
                        <div>
                            <div class="font-semibold text-[.85rem]"><?php echo \App\Helpers\CurrencyHelper::formatForUser($inv->amount); ?></div>
                            <div class="text-[#444] text-[.65rem] mt-0.5">Invested</div>
                        </div>
                        <div>
                            <div class="font-semibold text-[.85rem] text-[#00d47c]"><?php echo \App\Helpers\CurrencyHelper::formatForUser($inv->profit_earned); ?></div>
                            <div class="text-[#444] text-[.65rem] mt-0.5">Profit</div>
                        </div>
                        <div>
                            <div class="font-semibold text-[.85rem]"><?php echo e(number_format($inv->tokens)); ?></div>
                            <div class="text-[#444] text-[.65rem] mt-0.5">Tokens</div>
                        </div>
                    </div>

                    
                    <?php if($inv->status === 'active'): ?>
                        <div>
                            <div class="flex items-center justify-between text-[.72rem] text-[#555] mb-1.5">
                                <span>Progress</span>
                                <span><?php echo e($daysLeft); ?> days left</span>
                            </div>
                            <div class="w-full h-1.5 bg-[#1a1a1a] rounded-full overflow-hidden">
                                <div class="h-full bg-[#4a6cf7] rounded-full transition-all"
                                     style="width: <?php echo e(min(100, $progressPercent)); ?>%"></div>
                            </div>
                        </div>
                    <?php endif; ?>

                    
                    <div class="flex items-center justify-between text-[.74rem]">
                        <div>
                            <span class="text-[#555]">Started:</span>
                            <span class="text-[#aaa] ml-1"><?php echo e($inv->activated_at?->format('M d, Y') ?? '—'); ?></span>
                        </div>
                        <div>
                            <span class="text-[#555]">Expires:</span>
                            <span class="text-[#aaa] ml-1"><?php echo e($inv->expire_date?->format('M d, Y') ?? '—'); ?></span>
                        </div>
                    </div>

                    
                    <?php if($inv->status === 'active'): ?>
                        <a href="<?php echo e(route('realestate.cancel', $inv->id)); ?>"
                           onclick="return confirm('Cancel this investment? Your capital will be returned to your account.')"
                           class="block w-full text-center py-2.5 rounded-[9px] border border-[#2a2a2a] bg-[#1a1a1a] text-[#aaa] text-[.8rem] font-medium hover:border-red-500/40 hover:text-red-400 transition-colors">
                            Cancel Investment
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="text-center py-16 text-[#555]">
                <i class="fa-solid fa-building text-4xl mb-3 block"></i>
                <div class="text-[.9rem] mb-4">You haven't invested in any properties yet.</div>
                <a href="<?php echo e(route('realestate')); ?>"
                   class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#4a6cf7] text-white rounded-[9px] text-[.85rem] font-medium hover:opacity-90">
                    <i class="fa-solid fa-building"></i> Browse Properties
                </a>
            </div>
        <?php endif; ?>
    </div>

    <?php if($investments instanceof \Illuminate\Pagination\LengthAwarePaginator): ?>
        <div class="mt-6"><?php echo e($investments->links()); ?></div>
    <?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\my-real-estate.blade.php ENDPATH**/ ?>