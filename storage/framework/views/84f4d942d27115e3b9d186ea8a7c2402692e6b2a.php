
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
            <a href="<?php echo e(route('botTrading')); ?>" class="inner-back"><i class="fa-solid fa-chevron-left"></i></a>
            <div>
                <div class="inner-title"><?php echo e($subscription->tradingBot->name ?? 'Deleted Bot'); ?></div>
                <p style="font-size:.78rem;color:#555;margin-top:2px;">Subscription #<?php echo e($subscription->id); ?></p>
            </div>
        </div>

        
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[18px] mb-[18px]">
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center gap-3">
                    <div style="width:48px;height:48px;border-radius:50%;background:rgba(74,108,247,.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fa-solid fa-microchip" style="font-size:1.1rem;color:#6e8efb;"></i>
                    </div>
                    <div>
                        <h2 style="font-size:1rem;font-weight:500;color:#fff;"><?php echo e($subscription->tradingBot->name ?? 'Deleted Bot'); ?></h2>
                        <p class="text-[#555]" style="font-size:.72rem;">Subscription #<?php echo e($subscription->id); ?></p>
                    </div>
                </div>
                <?php
                    $statusClass = match($subscription->status) {
                        'active'    => 'bg-[rgba(0,212,124,.1)] text-grn',
                        'stopped'   => 'bg-[rgba(255,69,96,.1)] text-red2',
                        'completed' => 'bg-[rgba(74,108,247,.1)] text-blue2',
                        'settled'   => 'bg-[rgba(245,197,66,.1)] text-ylw',
                        default     => 'bg-[rgba(85,85,85,.1)] text-[#555]',
                    };
                ?>
                <span class="<?php echo e($statusClass); ?> px-3 py-1.5 rounded-full" style="font-size:.72rem;font-weight:500;"><?php echo e(ucfirst($subscription->status)); ?></span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-5 gap-4 pt-4 border-t border-[#1e1e1e]">
                <div>
                    <p class="text-[#555]" style="font-size:.72rem;">Invested</p>
                    <p class="font-sora font-bold text-white" style="font-size:1.2rem;"><?php echo \App\Helpers\CurrencyHelper::formatForUser($subscription->invested_amount); ?></p>
                </div>
                <div>
                    <p class="text-[#555]" style="font-size:.72rem;">Accumulated Profit</p>
                    <p class="font-sora font-bold <?php echo e($subscription->accumulated_profit >= 0 ? 'text-grn' : 'text-red2'); ?>" style="font-size:1.2rem;"><?php echo \App\Helpers\CurrencyHelper::formatForUser($subscription->accumulated_profit); ?></p>
                </div>
                <div>
                    <p class="text-[#555]" style="font-size:.72rem;">Daily ROI</p>
                    <p class="font-sora font-bold text-grn" style="font-size:1.2rem;"><?php echo e(number_format($subscription->daily_roi_snapshot, 2)); ?>%</p>
                </div>
                <div>
                    <p class="text-[#555]" style="font-size:.72rem;">Started</p>
                    <p class="font-medium text-white" style="font-size:.82rem;"><?php echo e($subscription->started_at->format('M d, Y')); ?></p>
                </div>
                <div>
                    <p class="text-[#555]" style="font-size:.72rem;">Expires</p>
                    <p class="font-medium text-white" style="font-size:.82rem;"><?php echo e($subscription->expires_at ? $subscription->expires_at->format('M d, Y') : '—'); ?></p>
                </div>
            </div>

            <?php if($subscription->status === 'active'): ?>
                <div class="mt-4 pt-4 border-t border-[#1e1e1e] flex items-center justify-between">
                    <div>
                        <p class="text-[#555]" style="font-size:.72rem;">Total Payout if Stopped Now</p>
                        <p class="font-sora font-bold text-blue2" style="font-size:1.3rem;"><?php echo \App\Helpers\CurrencyHelper::formatForUser($subscription->totalPayout()); ?></p>
                    </div>
                    <form action="<?php echo e(route('botTrading.stop', $subscription->id)); ?>" method="POST" onsubmit="return confirm('Stop this subscription and withdraw your funds?')">
                        <?php echo csrf_field(); ?>
                        <button type="submit"
                                style="padding:10px 20px;border-radius:10px;background:rgba(255,69,96,.1);color:#ff4560;font-size:.82rem;font-weight:500;border:none;cursor:pointer;"
                                onmouseover="this.style.background='#ff4560';this.style.color='#fff'"
                                onmouseout="this.style.background='rgba(255,69,96,.1)';this.style.color='#ff4560'">Stop & Withdraw</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>

        
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px]">
            <div class="px-5 py-4 border-b border-[#1e1e1e] flex items-center justify-between">
                <p style="font-size:.88rem;font-weight:500;color:#fff;">Simulated Trades</p>
                <span class="text-[#555]" style="font-size:.72rem;"><?php echo e($trades->total()); ?> total</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full" style="font-size:.82rem;">
                    <thead>
                        <tr style="background:rgba(22,22,22,0.5);">
                            <th class="text-left text-[#555] px-5 py-2.5" style="font-size:.72rem;font-weight:500;">Asset</th>
                            <th class="text-left text-[#555] px-5 py-2.5" style="font-size:.72rem;font-weight:500;">Action</th>
                            <th class="text-left text-[#555] px-5 py-2.5" style="font-size:.72rem;font-weight:500;">Amount</th>
                            <th class="text-left text-[#555] px-5 py-2.5" style="font-size:.72rem;font-weight:500;">Entry</th>
                            <th class="text-left text-[#555] px-5 py-2.5" style="font-size:.72rem;font-weight:500;">Exit</th>
                            <th class="text-left text-[#555] px-5 py-2.5" style="font-size:.72rem;font-weight:500;">P/L</th>
                            <th class="text-left text-[#555] px-5 py-2.5" style="font-size:.72rem;font-weight:500;">Result</th>
                            <th class="text-left text-[#555] px-5 py-2.5" style="font-size:.72rem;font-weight:500;">Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $trades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="border-b border-[#1e1e1e] last:border-b-0">
                                <td class="px-5 py-3">
                                    <p style="font-weight:500;color:#fff;"><?php echo e($trade->asset_name); ?></p>
                                    <p class="text-[#555]" style="font-size:.68rem;"><?php echo e($trade->asset_class); ?></p>
                                </td>
                                <td class="px-5 py-3">
                                    <span class="<?php echo e($trade->action === 'buy' ? 'text-grn' : 'text-red2'); ?>" style="font-size:.72rem;font-weight:600;text-transform:uppercase;"><?php echo e($trade->action); ?></span>
                                </td>
                                <td class="px-5 py-3 text-white"><?php echo \App\Helpers\CurrencyHelper::formatForUser($trade->amount); ?></td>
                                <td class="px-5 py-3 text-white"><?php echo e(number_format($trade->entry_price, 4)); ?></td>
                                <td class="px-5 py-3 text-white"><?php echo e(number_format($trade->exit_price, 4)); ?></td>
                                <td class="px-5 py-3 font-medium <?php echo e($trade->profit_loss >= 0 ? 'text-grn' : 'text-red2'); ?>"><?php echo \App\Helpers\CurrencyHelper::formatForUser($trade->profit_loss); ?></td>
                                <td class="px-5 py-3">
                                    <span class="<?php echo e($trade->result === 'WIN' ? 'bg-[rgba(0,212,124,.1)] text-grn' : 'bg-[rgba(255,69,96,.1)] text-red2'); ?> px-2 py-0.5 rounded-full" style="font-size:.72rem;font-weight:500;"><?php echo e($trade->result); ?></span>
                                </td>
                                <td class="px-5 py-3 text-[#555]" style="font-size:.72rem;"><?php echo e($trade->executed_at->format('M d, H:i')); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="8" class="px-5 py-8 text-center text-[#555]" style="font-size:.82rem;">No trades recorded yet. The bot will start trading shortly.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if($trades->hasPages()): ?>
            <div class="mt-4"><?php echo e($trades->links()); ?></div>
        <?php endif; ?>

    </div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\bot-trading\subscription.blade.php ENDPATH**/ ?>