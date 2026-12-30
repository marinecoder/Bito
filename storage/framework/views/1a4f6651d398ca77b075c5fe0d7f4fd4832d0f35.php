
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
            <div>
                <div class="inner-title">Bot Trading</div>
                <p style="font-size:.78rem;color:#555;margin-top:2px;">Subscribe to automated trading bots and earn passive profits</p>
            </div>
        </div>

        
        <div x-data="{ tab: 'bots' }">
            <div class="flex items-center" style="border-bottom:1px solid #111;margin-bottom:22px;">
                <button @click="tab = 'bots'"
                        :style="tab === 'bots' ? 'color:#fff;font-weight:500;border-bottom:2px solid #6e8efb;margin-bottom:-1px;' : 'color:#444;border-bottom:2px solid transparent;margin-bottom:-1px;'"
                        class="py-[14px] mr-6 transition-colors"
                        style="font-size:.88rem;background:none;border:none;cursor:pointer;padding-bottom:14px;">
                    Available Bots
                </button>
                <button @click="tab = 'subscriptions'"
                        :style="tab === 'subscriptions' ? 'color:#fff;font-weight:500;border-bottom:2px solid #6e8efb;margin-bottom:-1px;' : 'color:#444;border-bottom:2px solid transparent;margin-bottom:-1px;'"
                        class="py-[14px] mr-6 transition-colors"
                        style="font-size:.88rem;background:none;border:none;cursor:pointer;padding-bottom:14px;">
                    My Subscriptions
                    <?php if($subscriptions->where('status', 'active')->count() > 0): ?>
                        <span class="ml-1 px-1.5 py-0.5 rounded-full bg-[rgba(74,108,247,.2)] text-blue2" style="font-size:.68rem;"><?php echo e($subscriptions->where('status', 'active')->count()); ?></span>
                    <?php endif; ?>
                </button>
            </div>

            
            <div x-show="tab === 'bots'">
                <?php if($bots->count() > 0): ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-[9px]">
                        <?php $__currentLoopData = $bots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('botTrading.bot', $bot->id)); ?>"
                               class="group block bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] transition-all duration-200"
                               style="text-decoration:none;"
                               onmouseover="this.style.borderColor='rgba(74,108,247,.4)';this.style.boxShadow='0 4px 20px rgba(74,108,247,.06)'"
                               onmouseout="this.style.borderColor='#1e1e1e';this.style.boxShadow='none'">
                                <div class="flex items-center gap-3.5 mb-4">
                                    <div style="width:48px;height:48px;border-radius:50%;background:rgba(74,108,247,.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                        <i class="fa-solid fa-microchip" style="font-size:1.1rem;color:#6e8efb;"></i>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <h4 class="truncate" style="font-size:.88rem;font-weight:500;color:#fff;"><?php echo e($bot->name); ?></h4>
                                        <div class="flex items-center gap-2 mt-0.5">
                                            <?php
                                                $strategyColors = [
                                                    'scalping'    => 'bg-[rgba(245,197,66,.1)] text-ylw',
                                                    'day_trading' => 'bg-[rgba(74,108,247,.1)] text-blue2',
                                                    'swing'       => 'bg-[rgba(74,108,247,.1)] text-blue2',
                                                ];
                                            ?>
                                            <span class="<?php echo e($strategyColors[$bot->strategy_type] ?? 'bg-[rgba(85,85,85,.1)] text-[#555]'); ?> px-1.5 py-0.5 rounded" style="font-size:.68rem;font-weight:500;"><?php echo e($bot->strategy_label); ?></span>
                                            
                                        </div>
                                    </div>
                                    <div class="text-right flex-shrink-0">
                                        <p class="font-sora font-bold text-grn" style="font-size:.95rem;"><?php echo e(number_format($bot->expected_roi, 2)); ?>%</p>
                                        <p style="font-size:.68rem;color:#555;">daily ROI</p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-4 gap-3 py-3 border-t border-[#1e1e1e]">
                                    <div class="text-center">
                                        <p style="font-size:.78rem;font-weight:600;color:#fff;"><?php echo e($bot->max_duration_days); ?>d</p>
                                        <p style="font-size:.68rem;color:#555;margin-top:2px;">Max Duration</p>
                                    </div>
                                    <div class="text-center">
                                        <p class="text-grn" style="font-size:.78rem;font-weight:600;"><?php echo e(number_format($bot->win_rate)); ?>%</p>
                                        <p style="font-size:.68rem;color:#555;margin-top:2px;">Win Rate</p>
                                    </div>
                                    <div class="text-center">
                                        <p style="font-size:.78rem;font-weight:600;color:#fff;"><?php echo \App\Helpers\CurrencyHelper::formatForUser($bot->min_investment); ?></p>
                                        <p style="font-size:.68rem;color:#555;margin-top:2px;">Min Invest</p>
                                    </div>
                                    <div class="text-center">
                                        <p style="font-size:.78rem;font-weight:600;color:#fff;"><?php echo e($bot->trade_interval_minutes); ?>m</p>
                                        <p style="font-size:.68rem;color:#555;margin-top:2px;">Interval</p>
                                    </div>
                                </div>

                                <div class="mt-3 flex items-center justify-center gap-1.5 py-2 rounded-[10px] transition-all duration-200"
                                     style="background:rgba(74,108,247,.1);color:#6e8efb;font-size:.78rem;font-weight:600;"
                                     onmouseover="this.style.background='#4a6cf7';this.style.color='#fff'"
                                     onmouseout="this.style.background='rgba(74,108,247,.1)';this.style.color='#6e8efb'">
                                    View Bot
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" /></svg>
                                </div>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <div class="mt-6"><?php echo e($bots->links()); ?></div>
                <?php else: ?>
                    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-8 text-center">
                        <i class="fa-solid fa-microchip" style="font-size:2.5rem;color:#333;display:block;margin-bottom:12px;"></i>
                        <p class="text-[#aaa]" style="font-size:.88rem;">No trading bots available at the moment.</p>
                    </div>
                <?php endif; ?>
            </div>

            
            <div x-show="tab === 'subscriptions'" x-cloak>
                <?php if($subscriptions->count() > 0): ?>
                    <div class="space-y-4">
                        <?php $__currentLoopData = $subscriptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                                <div class="flex items-center gap-3 mb-4">
                                    <div style="width:40px;height:40px;border-radius:50%;background:rgba(74,108,247,.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                        <i class="fa-solid fa-microchip" style="font-size:.9rem;color:#6e8efb;"></i>
                                    </div>
                                    <div>
                                        <h5 style="font-size:.88rem;font-weight:500;color:#fff;"><?php echo e($sub->tradingBot->name ?? 'Deleted Bot'); ?></h5>
                                        <?php if($sub->tradingBot): ?>
                                            <?php
                                                $strategyColors = [
                                                    'scalping'    => 'bg-[rgba(245,197,66,.1)] text-ylw',
                                                    'day_trading' => 'bg-[rgba(74,108,247,.1)] text-blue2',
                                                    'swing'       => 'bg-[rgba(74,108,247,.1)] text-blue2',
                                                ];
                                            ?>
                                            <span class="<?php echo e($strategyColors[$sub->tradingBot->strategy_type] ?? 'bg-[rgba(85,85,85,.1)] text-[#555]'); ?> px-2 py-0.5 rounded-full" style="font-size:.72rem;"><?php echo e($sub->tradingBot->strategy_label); ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="ml-auto">
                                        <?php
                                            $statusClass = match($sub->status) {
                                                'active'    => 'bg-[rgba(0,212,124,.1)] text-grn',
                                                'stopped'   => 'bg-[rgba(255,69,96,.1)] text-red2',
                                                'completed' => 'bg-[rgba(74,108,247,.1)] text-blue2',
                                                'settled'   => 'bg-[rgba(245,197,66,.1)] text-ylw',
                                                default     => 'bg-[rgba(85,85,85,.1)] text-[#555]',
                                            };
                                        ?>
                                        <span class="<?php echo e($statusClass); ?> px-2.5 py-1 rounded-full" style="font-size:.72rem;font-weight:500;"><?php echo e(ucfirst($sub->status)); ?></span>
                                    </div>
                                </div>

                                <div class="grid grid-cols-4 gap-4 py-3 border-t border-[#1e1e1e]">
                                    <div>
                                        <p style="font-size:.68rem;color:#555;">Invested</p>
                                        <p style="font-size:.82rem;font-weight:600;color:#fff;"><?php echo \App\Helpers\CurrencyHelper::formatForUser($sub->invested_amount); ?></p>
                                    </div>
                                    <div>
                                        <p style="font-size:.68rem;color:#555;">Profit</p>
                                        <p style="font-size:.82rem;font-weight:600;" class="<?php echo e($sub->accumulated_profit >= 0 ? 'text-grn' : 'text-red2'); ?>"><?php echo \App\Helpers\CurrencyHelper::formatForUser($sub->accumulated_profit); ?></p>
                                    </div>
                                    <div>
                                        <p style="font-size:.68rem;color:#555;">Daily ROI</p>
                                        <p class="text-grn" style="font-size:.82rem;font-weight:600;"><?php echo e(number_format($sub->daily_roi_snapshot, 2)); ?>%</p>
                                    </div>
                                    <div>
                                        <p style="font-size:.68rem;color:#555;">Expires</p>
                                        <p style="font-size:.82rem;color:#fff;"><?php echo e($sub->expires_at ? $sub->expires_at->format('M d, Y') : '—'); ?></p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3 mt-4">
                                    <a href="<?php echo e(route('botTrading.subscription', $sub->id)); ?>" class="text-blue2 hover:text-brand-blue" style="font-size:.78rem;font-weight:500;text-decoration:none;">View Details →</a>
                                    <?php if($sub->status === 'active'): ?>
                                        <form action="<?php echo e(route('botTrading.stop', $sub->id)); ?>" method="POST" class="ml-auto" onsubmit="return confirm('Stop this subscription? Your balance (invested + profit) will be credited back.')">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="text-red2" style="font-size:.78rem;font-weight:500;background:none;border:none;cursor:pointer;">Stop & Withdraw</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php else: ?>
                    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-8 text-center">
                        <i class="fa-solid fa-microchip" style="font-size:2.5rem;color:#333;display:block;margin-bottom:12px;"></i>
                        <p class="text-[#aaa]" style="font-size:.88rem;margin-bottom:8px;">You haven't subscribed to any bots yet.</p>
                        <button @click="tab = 'bots'" class="text-blue2 hover:text-brand-blue" style="font-size:.82rem;font-weight:500;background:none;border:none;cursor:pointer;">Browse Available Bots →</button>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\bot-trading\index.blade.php ENDPATH**/ ?>