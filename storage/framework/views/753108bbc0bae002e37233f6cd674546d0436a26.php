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

    <?php echo $__env->make('user.partials.page-header', ['title' => 'Transactions', 'subtitle' => 'View your deposit, withdrawal, and other transaction history'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden"
         x-data="{
            tab: (new URLSearchParams(window.location.search)).has('others') ? 'others'
                 : (window.location.hash || '').replace('#','') || 'deposits',
            switchTab(t) { this.tab = t; history.replaceState(null, '', '#' + t); }
         }">
        
        <div class="px-[15px] py-3 border-b border-[#1e1e1e] flex items-center gap-2">
            <i class="fa-solid fa-receipt text-[.85rem] text-blue2"></i>
            <h3 class="text-[.88rem] font-medium text-white">Account Transactions</h3>
        </div>

        
        <div class="flex border-b border-[#1e1e1e] bg-black">
            <button @click="switchTab('deposits')"
                    :class="tab === 'deposits' ? 'text-white border-blue2' : 'text-[#444] border-transparent hover:text-[#aaa]'"
                    class="flex-1 px-4 py-[14px] text-[.88rem] font-medium border-b-2 transition-colors text-center">
                Deposits
            </button>
            <button @click="switchTab('withdrawals')"
                    :class="tab === 'withdrawals' ? 'text-white border-blue2' : 'text-[#444] border-transparent hover:text-[#aaa]'"
                    class="flex-1 px-4 py-[14px] text-[.88rem] font-medium border-b-2 transition-colors text-center">
                Withdrawals
            </button>
            <button @click="switchTab('others')"
                    :class="tab === 'others' ? 'text-white border-blue2' : 'text-[#444] border-transparent hover:text-[#aaa]'"
                    class="flex-1 px-4 py-[14px] text-[.88rem] font-medium border-b-2 transition-colors text-center">
                Others
            </button>
        </div>

        
        <div x-show="tab === 'deposits'" class="overflow-x-auto">
            <table class="w-full text-[.88rem]">
                <thead>
                    <tr class="border-b border-[#1e1e1e]">
                        <th class="text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em] px-[15px] py-3">Amount</th>
                        <th class="text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em] px-[15px] py-3">Payment Mode</th>
                        <th class="text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em] px-[15px] py-3">Status</th>
                        <th class="text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em] px-[15px] py-3">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1e1e1e]">
                    <?php $__empty_1 = true; $__currentLoopData = $deposits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $deposit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-[rgba(255,255,255,.025)] transition-colors">
                        <td class="px-[15px] py-3.5 text-white font-medium"><?php echo \App\Helpers\CurrencyHelper::formatForUser(is_numeric($deposit->amount) ? $deposit->amount : floatval($deposit->amount)); ?></td>
                        <td class="px-[15px] py-3.5 text-[#aaa]"><?php echo e($deposit->payment_mode); ?></td>
                        <td class="px-[15px] py-3.5">
                            <?php if($deposit->status == 'Processed'): ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[.72rem] font-medium bg-[rgba(0,212,124,.1)] text-grn"><?php echo e($deposit->status); ?></span>
                            <?php else: ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[.72rem] font-medium bg-[rgba(245,197,66,.06)] text-ylw"><?php echo e($deposit->status); ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="px-[15px] py-3.5 text-[#555] text-[.72rem]"><?php echo e(\Carbon\Carbon::parse($deposit->created_at)->toDayDateTimeString()); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="4" class="px-[15px] py-8 text-center text-[#555]">No deposit records found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        
        <div x-show="tab === 'withdrawals'" x-cloak class="overflow-x-auto">
            <table class="w-full text-[.88rem]">
                <thead>
                    <tr class="border-b border-[#1e1e1e]">
                        <th class="text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em] px-[15px] py-3">Amount</th>
                        <th class="text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em] px-[15px] py-3">With Charges</th>
                        <th class="text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em] px-[15px] py-3">Mode</th>
                        <th class="text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em] px-[15px] py-3">Status</th>
                        <th class="text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em] px-[15px] py-3">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1e1e1e]">
                    <?php $__empty_1 = true; $__currentLoopData = $withdrawals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $withdrawal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-[rgba(255,255,255,.025)] transition-colors">
                        <td class="px-[15px] py-3.5 text-white font-medium"><?php echo \App\Helpers\CurrencyHelper::formatForUser($withdrawal->amount); ?></td>
                        <td class="px-[15px] py-3.5 text-[#aaa]"><?php echo \App\Helpers\CurrencyHelper::formatForUser($withdrawal->to_deduct); ?></td>
                        <td class="px-[15px] py-3.5 text-[#aaa]"><?php echo e($withdrawal->payment_mode); ?></td>
                        <td class="px-[15px] py-3.5">
                            <?php if($withdrawal->status == 'Processed'): ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[.72rem] font-medium bg-[rgba(0,212,124,.1)] text-grn"><?php echo e($withdrawal->status); ?></span>
                            <?php else: ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[.72rem] font-medium bg-[rgba(245,197,66,.06)] text-ylw"><?php echo e($withdrawal->status); ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="px-[15px] py-3.5 text-[#555] text-[.72rem]"><?php echo e(\Carbon\Carbon::parse($withdrawal->created_at)->toDayDateTimeString()); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="px-[15px] py-8 text-center text-[#555]">No withdrawal records found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        
        <div x-show="tab === 'others'" x-cloak>
            <div class="overflow-x-auto">
            <table class="w-full text-[.88rem]">
                <thead>
                    <tr class="border-b border-[#1e1e1e]">
                        <th class="text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em] px-[15px] py-3">Amount</th>
                        <th class="text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em] px-[15px] py-3">Type</th>
                        <th class="text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em] px-[15px] py-3">Plan / Narration</th>
                        <th class="text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em] px-[15px] py-3">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1e1e1e]">
                    <?php $__empty_1 = true; $__currentLoopData = $t_history; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $history): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-[rgba(255,255,255,.025)] transition-colors">
                        <td class="px-[15px] py-3.5 text-white font-medium"><?php echo \App\Helpers\CurrencyHelper::formatForUser($history->amount); ?></td>
                        <td class="px-[15px] py-3.5 text-[#aaa]"><?php echo e($history->type); ?></td>
                        <td class="px-[15px] py-3.5 text-[#aaa]"><?php echo e($history->plan); ?></td>
                        <td class="px-[15px] py-3.5 text-[#555] text-[.72rem]"><?php echo e(\Carbon\Carbon::parse($history->created_at)->toDayDateTimeString()); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="4" class="px-[15px] py-8 text-center text-[#555]">No other transactions found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            </div>
            <?php if(method_exists($t_history, 'links') && $t_history->hasPages()): ?>
                <div class="px-[15px] py-3 border-t border-[#1e1e1e]">
                    <?php echo e($t_history->onEachSide(1)->links('vendor.pagination.trw')); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\transactions.blade.php ENDPATH**/ ?>