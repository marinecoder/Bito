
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
            <div class="inner-title">My Signal Plans</div>
        </div>

        
        <div class="flex items-center gap-[7px] mb-5 overflow-x-auto" style="scrollbar-width:none">
            <a href="<?php echo e(route('user.signal.plans')); ?>" class="px-[13px] py-[6px] rounded-[20px] text-[.75rem] font-medium bg-[#111] border border-[#1e1e1e] text-[#444] hover:border-[#2a2a2a] hover:text-[#aaa] whitespace-nowrap flex-shrink-0 no-underline transition-all">Browse Plans</a>
            <a href="<?php echo e(route('user.signal.index')); ?>" class="px-[13px] py-[6px] rounded-[20px] text-[.75rem] font-medium bg-[#111] border border-[#1e1e1e] text-[#444] hover:border-[#2a2a2a] hover:text-[#aaa] whitespace-nowrap flex-shrink-0 no-underline transition-all">Live Signals</a>
        </div>

        
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
            <?php if($subscriptions->isEmpty()): ?>
                <div class="p-8 text-center flex flex-col items-center gap-3">
                    <div class="w-[52px] h-[52px] rounded-[14px] bg-[#1a1a1a] flex items-center justify-center text-[#333] text-[1.3rem]"><i class="fa-solid fa-file-circle-xmark"></i></div>
                    <p class="text-[#555] text-[.85rem]">You have no active subscriptions.</p>
                    <a href="<?php echo e(route('user.signal.plans')); ?>" class="px-[14px] py-[9px] rounded-[10px] bg-[#4a6cf7] hover:opacity-[.88] text-white text-[.82rem] font-medium no-underline transition-all">Browse Plans</a>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-[#1e1e1e]">
                                <th class="px-5 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">#</th>
                                <th class="px-5 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Plan</th>
                                <th class="px-5 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Price</th>
                                <th class="px-5 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Status</th>
                                <th class="px-5 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Expires</th>
                                <th class="px-5 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#161616]">
                            <?php $__currentLoopData = $subscriptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $subscription): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="hover:bg-[#161616] transition-colors">
                                    <td class="px-5 py-3 text-[#555] text-[.82rem]"><?php echo e($key + 1); ?></td>
                                    <td class="px-5 py-3 font-medium text-white text-[.88rem]"><?php echo e($subscription->plan->name); ?></td>
                                    <td class="px-5 py-3 text-blue2 font-sora text-[.82rem]"><?php echo \App\Helpers\CurrencyHelper::formatForUser($subscription->plan->price); ?></td>
                                    <td class="px-5 py-3">
                                        <?php if(\Carbon\Carbon::parse($subscription->expires_at)->gt(now())): ?>
                                            <span class="px-[9px] py-[3px] text-[.68rem] font-medium rounded-full bg-grn/10 text-grn">Active</span>
                                        <?php else: ?>
                                            <span class="px-[9px] py-[3px] text-[.68rem] font-medium rounded-full bg-red2/10 text-red2">Expired</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-5 py-3 text-[#555] text-[.72rem]"><?php echo e(\Carbon\Carbon::parse($subscription->expires_at)->toDayDateTimeString()); ?></td>
                                    <td class="px-5 py-3">
                                        <form id="renew-form-<?php echo e($subscription->id); ?>" action="<?php echo e(route('renewsignals', $subscription->id)); ?>" method="POST" class="inline">
                                            <?php echo csrf_field(); ?>
                                            <div class="inline-flex items-center gap-1">
                                                <select name="payment_method" id="rpm-<?php echo e($subscription->id); ?>" class="bg-[#181818] border border-[#2a2a2a] rounded-[8px] px-2 py-1 text-white text-[.72rem] focus:outline-none focus:border-[#4a6cf7]">
                                                    <option value="">Deposit</option>
                                                    <?php $__currentLoopData = $payment_methods ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <option value="<?php echo e($method->id); ?>"><?php echo e($method->name); ?></option>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </select>
                                                <button type="button" onclick="confirmRenewal(<?php echo e($subscription->id); ?>, '<?php echo e($subscription->plan->name); ?>', <?php echo e($subscription->plan->price); ?>)"
                                                        class="px-[10px] py-[6px] rounded-[8px] bg-[#4a6cf7] hover:opacity-[.88] text-white text-[.72rem] font-medium transition-all flex items-center gap-1">
                                                    <i class="fa-solid fa-sync text-[.65rem]"></i> Renew
                                                </button>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    function confirmRenewal(subscriptionId, planName, price) {
        const rpmSelect = document.getElementById('rpm-' + subscriptionId);
        const selectedMethodText = rpmSelect && rpmSelect.options[rpmSelect.selectedIndex] ? rpmSelect.options[rpmSelect.selectedIndex].text : '';

        Swal.fire({
            title: 'Renew via Fresh Deposit',
            html: 'Renew <b>' + planName + '</b> for <b><?php echo e($settings->currency); ?>' + price.toLocaleString() + '</b> via fresh deposit?' +
                  (selectedMethodText && selectedMethodText !== 'Deposit' ? '<br><span style="font-size:0.8rem;color:#aaa">Payment Method: ' + selectedMethodText + '</span>' : ''),
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#4a6cf7',
            cancelButtonColor: '#161616',
            confirmButtonText: 'Proceed to Deposit',
            cancelButtonText: 'Cancel',
            background: '#111',
            color: '#fff'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('renew-form-' + subscriptionId).submit();
            }
        });
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\signals\subscriptions.blade.php ENDPATH**/ ?>