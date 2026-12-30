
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
            <div class="inner-title">Signal Plans</div>
        </div>

        
        <div class="flex items-center gap-[7px] mb-5 overflow-x-auto" style="scrollbar-width:none">
            <a href="<?php echo e(route('user.signal.subscriptions')); ?>" class="px-[13px] py-[6px] rounded-[20px] text-[.75rem] font-medium bg-[#111] border border-[#1e1e1e] text-[#444] hover:border-[#2a2a2a] hover:text-[#aaa] whitespace-nowrap flex-shrink-0 no-underline transition-all">My Plans</a>
            <a href="<?php echo e(route('user.signal.index')); ?>" class="px-[13px] py-[6px] rounded-[20px] text-[.75rem] font-medium bg-[#111] border border-[#1e1e1e] text-[#444] hover:border-[#2a2a2a] hover:text-[#aaa] whitespace-nowrap flex-shrink-0 no-underline transition-all">Live Signals</a>
        </div>

        
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-5 flex items-center gap-[14px]">
            <div class="w-[38px] h-[38px] rounded-[10px] bg-[#1a1a1a] flex items-center justify-center text-grn flex-shrink-0"><i class="fa-solid fa-money-bill-transfer"></i></div>
            <div>
                <div class="text-[.68rem] uppercase tracking-[.07em] text-grn font-medium mb-[2px]">Fresh Deposit Required</div>
                <div class="text-[.78rem] text-[#aaa]">Signal subscriptions are paid via direct fresh deposit. Select a payment method below to proceed.</div>
            </div>
        </div>

        
        <div class="flex flex-col gap-[9px]">
            <?php $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden hover:border-[#2a2a2a] transition-colors">
                
                <div class="flex items-center justify-between p-[15px] border-b border-[#161616]">
                    <div>
                        <div class="font-medium text-white text-[.95rem]"><?php echo e($plan->name); ?></div>
                        <div class="text-[.72rem] text-[#555] mt-[2px] uppercase tracking-[.07em]"><?php echo e($plan->duration); ?> Weeks duration</div>
                    </div>
                    <div class="font-sora font-bold text-[1.2rem] text-blue2"><?php echo \App\Helpers\CurrencyHelper::formatForUser($plan->price); ?></div>
                </div>
                
                <div class="p-[15px] space-y-[10px]">
                    <div class="flex items-center gap-[10px]">
                        <i class="fa-solid fa-circle-check text-grn text-[.8rem] flex-shrink-0"></i>
                        <span class="text-[.82rem] text-[#aaa]">General trading signals</span>
                    </div>
                    <div class="flex items-center gap-[10px]">
                        <i class="fa-solid fa-circle-check text-grn text-[.8rem] flex-shrink-0"></i>
                        <span class="text-[.82rem] text-[#aaa]"><?php echo e($plan->features); ?></span>
                    </div>
                    <div class="flex items-center gap-[10px]">
                        <i class="fa-solid fa-circle-check text-grn text-[.8rem] flex-shrink-0"></i>
                        <span class="text-[.82rem] text-[#aaa]">24/7 Expert support</span>
                    </div>
                    <div class="flex items-center gap-[10px]">
                        <i class="fa-regular fa-clock text-blue2 text-[.8rem] flex-shrink-0"></i>
                        <span class="text-[.82rem] text-[#aaa]">Duration: <?php echo e($plan->duration); ?> Weeks</span>
                    </div>
                </div>
                
                <div class="px-[15px] pb-[15px]">
                    <form id="subscribe-form-<?php echo e($plan->id); ?>" action="<?php echo e(route('user.signal.subscribe')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="plan_id" value="<?php echo e($plan->id); ?>">
                        
                        <div class="mb-3">
                            <label class="block text-[.7rem] uppercase tracking-[.07em] text-[#666] mb-1 font-medium">Payment Method</label>
                            <select name="payment_method" id="pm-<?php echo e($plan->id); ?>" class="w-full bg-[#181818] border border-[#2a2a2a] rounded-[10px] px-3 py-2 text-white text-[.82rem] focus:outline-none focus:border-[#4a6cf7]">
                                <option value="">Auto Redirect to Deposit</option>
                                <?php $__currentLoopData = $payment_methods ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($method->id); ?>"><?php echo e($method->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <button type="button" onclick="confirmSubscription(<?php echo e($plan->id); ?>, <?php echo e($plan->price); ?>)"
                                class="w-full py-[12px] rounded-[12px] bg-[#4a6cf7] hover:opacity-[.88] text-white text-[.88rem] font-medium transition-all flex items-center justify-center gap-2">
                            <i class="fa-solid fa-credit-card text-[.85rem]"></i> Pay &amp; Subscribe via Fresh Deposit
                        </button>
                    </form>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    function confirmSubscription(planId, price) {
        const pmSelect = document.getElementById('pm-' + planId);
        const selectedMethodText = pmSelect && pmSelect.options[pmSelect.selectedIndex] ? pmSelect.options[pmSelect.selectedIndex].text : '';

        Swal.fire({
            title: 'Subscribe via Fresh Deposit',
            html: 'Subscribe for <b><?php echo e($settings->currency); ?>' + price.toLocaleString() + '</b> via fresh deposit?' + 
                  (selectedMethodText && selectedMethodText !== 'Auto Redirect to Deposit' ? '<br><span style="font-size:0.8rem;color:#aaa">Payment Method: ' + selectedMethodText + '</span>' : ''),
            icon: 'info',
            showCancelButton: true,
            confirmButtonColor: '#4a6cf7',
            cancelButtonColor: '#161616',
            confirmButtonText: 'Proceed to Deposit',
            cancelButtonText: 'Cancel',
            background: '#111',
            color: '#fff'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('subscribe-form-' + planId).submit();
            }
        });
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\signals\subscribe.blade.php ENDPATH**/ ?>