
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
            <div class="inner-title"><?php echo e($bot->name); ?></div>
        </div>

        
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[18px] mb-[18px]">
            <div class="flex items-start gap-4">
                <div style="width:56px;height:56px;border-radius:50%;background:rgba(74,108,247,.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="fa-solid fa-microchip" style="font-size:1.3rem;color:#6e8efb;"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-3 mb-1">
                        <h2 style="font-size:1.1rem;font-weight:500;color:#fff;"><?php echo e($bot->name); ?></h2>
                        <?php
                            $strategyColors = [
                                'scalping'    => 'bg-[rgba(245,197,66,.1)] text-ylw',
                                'day_trading' => 'bg-[rgba(74,108,247,.1)] text-blue2',
                                'swing'       => 'bg-[rgba(74,108,247,.1)] text-blue2',
                            ];
                        ?>
                        <span class="<?php echo e($strategyColors[$bot->strategy_type] ?? 'bg-[rgba(85,85,85,.1)] text-[#555]'); ?> px-2 py-0.5 rounded" style="font-size:.72rem;font-weight:500;"><?php echo e($bot->strategy_label); ?></span>
                    </div>
                    <?php if($bot->description): ?>
                        <p class="text-[#aaa]" style="font-size:.82rem;margin-top:4px;line-height:1.5;"><?php echo e($bot->description); ?></p>
                    <?php endif; ?>
                </div>
                <div class="text-right flex-shrink-0">
                    <p class="font-sora font-bold text-grn" style="font-size:1.6rem;"><?php echo e(number_format($bot->expected_roi, 2)); ?>%</p>
                    <p class="text-[#555]" style="font-size:.72rem;">daily ROI</p>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-5 gap-4 mt-[18px] pt-[15px] border-t border-[#1e1e1e]">
                <div>
                    <p class="text-[#555]" style="font-size:.72rem;">Win Rate</p>
                    <p class="font-sora font-bold text-grn" style="font-size:1.2rem;"><?php echo e(number_format($bot->win_rate)); ?>%</p>
                </div>
                <div>
                    <p class="text-[#555]" style="font-size:.72rem;">Trade Interval</p>
                    <p class="font-sora font-bold text-white" style="font-size:1.2rem;"><?php echo e($bot->trade_interval_minutes); ?>m</p>
                </div>
                <div>
                    <p class="text-[#555]" style="font-size:.72rem;">Min Investment</p>
                    <p class="font-sora font-bold text-white" style="font-size:1.2rem;"><?php echo \App\Helpers\CurrencyHelper::formatForUser($bot->min_investment); ?></p>
                </div>
                <div>
                    <p class="text-[#555]" style="font-size:.72rem;">Max Investment</p>
                    <p class="font-sora font-bold text-white" style="font-size:1.2rem;"><?php echo e($bot->max_investment ? \App\Helpers\CurrencyHelper::formatForUser($bot->max_investment) : 'No limit'); ?></p>
                </div>
                <div>
                    <p class="text-[#555]" style="font-size:.72rem;">Max Duration</p>
                    <p class="font-sora font-bold text-white" style="font-size:1.2rem;"><?php echo e($bot->max_duration_days); ?> days</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-[18px]">

            
            <div class="lg:col-span-2">
                <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px]">
                    <div class="px-5 py-4 border-b border-[#1e1e1e]">
                        <p style="font-size:.88rem;font-weight:500;color:#fff;">Recent Bot Trades</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full" style="font-size:.82rem;">
                            <thead>
                                <tr style="background:rgba(22,22,22,0.5);">
                                    <th class="text-left text-[#555] px-5 py-2.5" style="font-size:.72rem;font-weight:500;">Asset</th>
                                    <th class="text-left text-[#555] px-5 py-2.5" style="font-size:.72rem;font-weight:500;">Action</th>
                                    <th class="text-left text-[#555] px-5 py-2.5" style="font-size:.72rem;font-weight:500;">P/L</th>
                                    <th class="text-left text-[#555] px-5 py-2.5" style="font-size:.72rem;font-weight:500;">Result</th>
                                    <th class="text-left text-[#555] px-5 py-2.5" style="font-size:.72rem;font-weight:500;">Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $recentTrades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr class="border-b border-[#1e1e1e] last:border-b-0">
                                        <td class="px-5 py-3">
                                            <p style="font-weight:500;color:#fff;"><?php echo e($trade->asset_name); ?></p>
                                            <p class="text-[#555]" style="font-size:.68rem;"><?php echo e($trade->asset_class); ?></p>
                                        </td>
                                        <td class="px-5 py-3">
                                            <span class="<?php echo e($trade->action === 'buy' ? 'text-grn' : 'text-red2'); ?>" style="font-size:.72rem;font-weight:600;text-transform:uppercase;"><?php echo e($trade->action); ?></span>
                                        </td>
                                        <td class="px-5 py-3 font-medium <?php echo e($trade->profit_loss >= 0 ? 'text-grn' : 'text-red2'); ?>"><?php echo \App\Helpers\CurrencyHelper::formatForUser($trade->profit_loss); ?></td>
                                        <td class="px-5 py-3">
                                            <span class="<?php echo e($trade->result === 'WIN' ? 'bg-[rgba(0,212,124,.1)] text-grn' : 'bg-[rgba(255,69,96,.1)] text-red2'); ?> px-2 py-0.5 rounded-full" style="font-size:.72rem;font-weight:500;"><?php echo e($trade->result); ?></span>
                                        </td>
                                        <td class="px-5 py-3 text-[#555]" style="font-size:.72rem;"><?php echo e($trade->executed_at->diffForHumans()); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr><td colspan="5" class="px-5 py-8 text-center text-[#555]" style="font-size:.82rem;">No trades recorded yet.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            
            <div>
                <?php if($activeSubscription): ?>
                    <div class="bg-[#111] rounded-[13px] p-[15px]" style="border:1px solid rgba(74,108,247,.3);">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="bg-[rgba(0,212,124,.1)] text-grn px-2.5 py-1 rounded-full" style="font-size:.72rem;font-weight:500;">Active</span>
                            <span class="text-[#555]" style="font-size:.72rem;">Subscription #<?php echo e($activeSubscription->id); ?></span>
                        </div>
                        <div class="space-y-3">
                            <div>
                                <p class="text-[#555]" style="font-size:.72rem;">Invested</p>
                                <p class="font-sora font-bold text-white" style="font-size:1.2rem;"><?php echo \App\Helpers\CurrencyHelper::formatForUser($activeSubscription->invested_amount); ?></p>
                            </div>
                            <div>
                                <p class="text-[#555]" style="font-size:.72rem;">Profit Earned</p>
                                <p class="font-sora font-bold <?php echo e($activeSubscription->accumulated_profit >= 0 ? 'text-grn' : 'text-red2'); ?>" style="font-size:1.2rem;"><?php echo \App\Helpers\CurrencyHelper::formatForUser($activeSubscription->accumulated_profit); ?></p>
                            </div>
                            <div>
                                <p class="text-[#555]" style="font-size:.72rem;">Expires</p>
                                <p class="text-white" style="font-size:.82rem;"><?php echo e($activeSubscription->expires_at->format('M d, Y H:i')); ?></p>
                            </div>
                        </div>
                        <div class="mt-4 flex gap-2">
                            <a href="<?php echo e(route('botTrading.subscription', $activeSubscription->id)); ?>"
                               class="flex-1 text-center rounded-[10px] py-2.5 transition-all"
                               style="background:rgba(74,108,247,.1);color:#6e8efb;font-size:.82rem;font-weight:500;text-decoration:none;"
                               onmouseover="this.style.background='#4a6cf7';this.style.color='#fff'"
                               onmouseout="this.style.background='rgba(74,108,247,.1)';this.style.color='#6e8efb'">View Details</a>
                            <form action="<?php echo e(route('botTrading.stop', $activeSubscription->id)); ?>" method="POST" class="flex-1" onsubmit="return confirm('Stop this subscription? Your balance will be returned.')">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="w-full rounded-[10px] py-2.5 transition-all"
                                        style="background:rgba(255,69,96,.1);color:#ff4560;font-size:.82rem;font-weight:500;border:none;cursor:pointer;"
                                        onmouseover="this.style.background='#ff4560';this.style.color='#fff'"
                                        onmouseout="this.style.background='rgba(255,69,96,.1)';this.style.color='#ff4560'">Stop</button>
                            </form>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]"
                         x-data="{ amount: <?php echo e(old('invested_amount', Auth::user()->convertToUserCurrency($bot->min_investment))); ?>, days: <?php echo e(old('duration_days', min(30, $bot->max_duration_days))); ?> }">
                        <p style="font-size:.88rem;font-weight:500;color:#fff;margin-bottom:14px;">Subscribe to this Bot</p>
                        <form action="<?php echo e(route('botTrading.subscribe')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="trading_bot_id" value="<?php echo e($bot->id); ?>">
                            <div class="space-y-4">
                                <div>
                                    <label style="display:block;font-size:.72rem;text-transform:uppercase;letter-spacing:.07em;color:#444;margin-bottom:6px;">Investment Amount (<?php echo \App\Helpers\CurrencyHelper::getUserCode(); ?>)</label>
                                    <input type="number" name="invested_amount" x-model="amount"
                                           min="<?php echo e(round(Auth::user()->convertToUserCurrency($bot->min_investment), 2)); ?>"
                                           <?php echo e($bot->max_investment ? 'max='.round(Auth::user()->convertToUserCurrency($bot->max_investment), 2) : ''); ?>

                                           step="0.01" required
                                           style="background:#111;border:1px solid #1e1e1e;border-radius:10px;padding:13px 15px;color:#fff;font-size:.88rem;width:100%;outline:none;"
                                           onfocus="this.style.borderColor='#2a2a2a'" onblur="this.style.borderColor='#1e1e1e'">
                                    <p class="text-[#555]" style="font-size:.68rem;margin-top:4px;">Min: <?php echo \App\Helpers\CurrencyHelper::formatForUser($bot->min_investment); ?><?php echo e($bot->max_investment ? ' · Max: ' . \App\Helpers\CurrencyHelper::formatForUser($bot->max_investment) : ''); ?></p>
                                </div>
                                <div>
                                    <label style="display:block;font-size:.72rem;text-transform:uppercase;letter-spacing:.07em;color:#444;margin-bottom:6px;">Duration (Days)</label>
                                    <input type="number" name="duration_days" x-model="days" min="1" max="<?php echo e($bot->max_duration_days); ?>" required
                                           style="background:#111;border:1px solid #1e1e1e;border-radius:10px;padding:13px 15px;color:#fff;font-size:.88rem;width:100%;outline:none;"
                                           onfocus="this.style.borderColor='#2a2a2a'" onblur="this.style.borderColor='#1e1e1e'">
                                    <p class="text-[#555]" style="font-size:.68rem;margin-top:4px;">Max: <?php echo e($bot->max_duration_days); ?> days</p>
                                </div>
                                <div class="rounded-[10px] p-3 border border-[#1e1e1e]" style="background:rgba(22,22,22,0.5);">
                                    <p class="text-[#555]" style="font-size:.72rem;margin-bottom:8px;">Estimated Earnings</p>
                                    <div class="flex justify-between" style="font-size:.82rem;">
                                        <span class="text-[#aaa]">Daily Profit</span>
                                        <span class="font-semibold text-grn" x-text="'<?php echo \App\Helpers\CurrencyHelper::getUserSymbol(); ?>' + (amount * <?php echo e($bot->expected_roi); ?> / 100).toFixed(2)"></span>
                                    </div>
                                    <div class="flex justify-between mt-1" style="font-size:.82rem;">
                                        <span class="text-[#aaa]">Total Estimated</span>
                                        <span class="font-semibold text-grn" x-text="'<?php echo \App\Helpers\CurrencyHelper::getUserSymbol(); ?>' + (amount * <?php echo e($bot->expected_roi); ?> / 100 * days).toFixed(2)"></span>
                                    </div>
                                </div>
                            </div>
                            <button type="submit"
                                    style="width:100%;margin-top:16px;padding:14px;border-radius:12px;background:#4a6cf7;color:#fff;font-size:.95rem;font-weight:500;border:none;cursor:pointer;"
                                    onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">
                                Subscribe Now
                            </button>
                            <p class="text-center mt-2 text-[#555]" style="font-size:.68rem;">Amount will be deducted from your account balance</p>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\bot-trading\show.blade.php ENDPATH**/ ?>