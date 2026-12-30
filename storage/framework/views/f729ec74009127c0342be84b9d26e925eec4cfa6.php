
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

        
        <div class="inner-hdr" style="justify-content:space-between;">
            <div class="flex items-center gap-3">
                <a href="<?php echo e(route('loans.my')); ?>" class="inner-back"><i class="fa-solid fa-chevron-left"></i></a>
                <div>
                    <div class="inner-title"><?php echo e($title); ?></div>
                    <p style="font-size:.78rem;color:#555;margin-top:2px;">
                        <?php echo e($loan->loanPlan->name ?? 'Legacy Loan'); ?>

                        &middot;
                        <?php
                            $statusColors = [
                                'pending'   => 'bg-[rgba(245,197,66,.1)] text-ylw',
                                'active'    => 'bg-[rgba(74,108,247,.1)] text-blue2',
                                'repaying'  => 'bg-[rgba(74,108,247,.1)] text-blue2',
                                'completed' => 'bg-[rgba(0,212,124,.1)] text-grn',
                                'rejected'  => 'bg-[rgba(255,69,96,.1)] text-red2',
                                'defaulted' => 'bg-[rgba(255,69,96,.1)] text-red2',
                                'cancelled' => 'bg-[rgba(85,85,85,.1)] text-[#555]',
                            ];
                            $color = $statusColors[$loan->status] ?? 'bg-[rgba(85,85,85,.1)] text-[#555]';
                        ?>
                        <span class="px-2.5 py-1 rounded-full <?php echo e($color); ?>" style="font-size:.72rem;font-weight:500;"><?php echo e(ucfirst($loan->status)); ?></span>
                    </p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-[18px]">

            
            <div class="lg:col-span-2 space-y-[18px]">

                
                <?php if($loan->status === 'rejected' && $loan->rejection_reason): ?>
                    <div class="rounded-[13px] p-4" style="background:rgba(255,69,96,.05);border:1px solid rgba(255,69,96,.15);">
                        <h4 style="font-size:.82rem;font-weight:600;color:#ff4560;margin-bottom:4px;">Application Rejected</h4>
                        <p style="font-size:.82rem;color:rgba(255,69,96,.7);"><?php echo e($loan->rejection_reason); ?></p>
                    </div>
                <?php endif; ?>

                
                <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                    <p style="font-size:.68rem;font-weight:500;color:#444;text-transform:uppercase;letter-spacing:.07em;margin-bottom:14px;">Loan Details</p>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4" style="font-size:.82rem;">
                        <div>
                            <p class="text-[#555]">Requested Amount</p>
                            <p class="font-medium text-white"><?php echo \App\Helpers\CurrencyHelper::formatForUser($loan->amount); ?></p>
                        </div>
                        <?php if($loan->approved_amount): ?>
                        <div>
                            <p class="text-[#555]">Approved Amount</p>
                            <p class="font-medium text-white"><?php echo \App\Helpers\CurrencyHelper::formatForUser($loan->approved_amount); ?></p>
                        </div>
                        <?php endif; ?>
                        <div>
                            <p class="text-[#555]">Duration</p>
                            <p class="font-medium text-white"><?php echo e($loan->duration); ?> months</p>
                        </div>
                        <?php if($loan->interest_rate): ?>
                        <div>
                            <p class="text-[#555]">Interest Rate</p>
                            <p class="font-medium text-white"><?php echo e($loan->interest_rate); ?>% <?php echo e(ucfirst($loan->interest_type ?? '')); ?></p>
                        </div>
                        <?php endif; ?>
                        <?php if($loan->processing_fee): ?>
                        <div>
                            <p class="text-[#555]">Processing Fee</p>
                            <p class="font-medium text-white"><?php echo \App\Helpers\CurrencyHelper::formatForUser($loan->processing_fee); ?></p>
                        </div>
                        <?php endif; ?>
                        <?php if($loan->total_repayable): ?>
                        <div>
                            <p class="text-[#555]">Total Repayable</p>
                            <p class="font-bold text-white"><?php echo \App\Helpers\CurrencyHelper::formatForUser($loan->total_repayable); ?></p>
                        </div>
                        <?php endif; ?>
                        <?php if($loan->disbursed_at): ?>
                        <div>
                            <p class="text-[#555]">Disbursed</p>
                            <p class="font-medium text-white"><?php echo e($loan->disbursed_at->format('M d, Y')); ?></p>
                        </div>
                        <?php endif; ?>
                        <?php if($loan->maturity_date): ?>
                        <div>
                            <p class="text-[#555]">Maturity Date</p>
                            <p class="font-medium text-white"><?php echo e($loan->maturity_date->format('M d, Y')); ?></p>
                        </div>
                        <?php endif; ?>
                        <div>
                            <p class="text-[#555]">Applied</p>
                            <p class="font-medium text-white"><?php echo e($loan->created_at->format('M d, Y')); ?></p>
                        </div>
                    </div>
                    <?php if($loan->purpose): ?>
                        <div class="mt-4 pt-4 border-t border-[#1e1e1e]">
                            <p class="text-[#555]" style="font-size:.78rem;">Purpose</p>
                            <p class="text-white mt-1" style="font-size:.82rem;"><?php echo e($loan->purpose); ?></p>
                        </div>
                    <?php endif; ?>
                </div>

                
                <?php if($loan->repaymentSchedules->count() > 0): ?>
                <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
                    <div class="px-5 py-4 border-b border-[#1e1e1e]">
                        <p style="font-size:.68rem;font-weight:500;color:#444;text-transform:uppercase;letter-spacing:.07em;">Repayment Schedule</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full" style="font-size:.82rem;">
                            <thead>
                                <tr class="border-b border-[#1e1e1e]">
                                    <th class="px-5 py-3 text-left text-[#444]" style="font-size:.68rem;font-weight:500;text-transform:uppercase;">#</th>
                                    <th class="px-5 py-3 text-left text-[#444]" style="font-size:.68rem;font-weight:500;text-transform:uppercase;">Due Date</th>
                                    <th class="px-5 py-3 text-left text-[#444]" style="font-size:.68rem;font-weight:500;text-transform:uppercase;">Principal</th>
                                    <th class="px-5 py-3 text-left text-[#444]" style="font-size:.68rem;font-weight:500;text-transform:uppercase;">Interest</th>
                                    <th class="px-5 py-3 text-left text-[#444]" style="font-size:.68rem;font-weight:500;text-transform:uppercase;">Total</th>
                                    <th class="px-5 py-3 text-left text-[#444]" style="font-size:.68rem;font-weight:500;text-transform:uppercase;">Late Fee</th>
                                    <th class="px-5 py-3 text-left text-[#444]" style="font-size:.68rem;font-weight:500;text-transform:uppercase;">Status</th>
                                    <th class="px-5 py-3 text-left text-[#444]"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#1e1e1e]">
                                <?php $__currentLoopData = $loan->repaymentSchedules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $schedule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $rowStyle = match($schedule->status) {
                                            'paid'    => 'background:rgba(0,212,124,.02)',
                                            'overdue' => 'background:rgba(255,69,96,.02)',
                                            'due'     => 'background:rgba(245,197,66,.02)',
                                            'partial' => 'background:rgba(74,108,247,.02)',
                                            default   => '',
                                        };
                                        $schedStatusColor = match($schedule->status) {
                                            'paid'    => 'bg-[rgba(0,212,124,.1)] text-grn',
                                            'overdue' => 'bg-[rgba(255,69,96,.1)] text-red2',
                                            'due'     => 'bg-[rgba(245,197,66,.1)] text-ylw',
                                            'partial' => 'bg-[rgba(74,108,247,.1)] text-blue2',
                                            default   => 'bg-[rgba(85,85,85,.1)] text-[#555]',
                                        };
                                    ?>
                                    <tr style="<?php echo e($rowStyle); ?>" class="hover:bg-[rgba(22,22,22,0.5)] transition-all">
                                        <td class="px-5 py-3 text-[#555]"><?php echo e($schedule->installment_number); ?></td>
                                        <td class="px-5 py-3 text-white"><?php echo e($schedule->due_date->format('M d, Y')); ?></td>
                                        <td class="px-5 py-3 text-white"><?php echo \App\Helpers\CurrencyHelper::formatForUser($schedule->principal_amount); ?></td>
                                        <td class="px-5 py-3 text-white"><?php echo \App\Helpers\CurrencyHelper::formatForUser($schedule->interest_amount); ?></td>
                                        <td class="px-5 py-3 font-medium text-white"><?php echo \App\Helpers\CurrencyHelper::formatForUser($schedule->total_amount); ?></td>
                                        <td class="px-5 py-3 text-white">
                                            <?php if($schedule->late_fee > 0): ?>
                                                <span class="text-red2"><?php echo \App\Helpers\CurrencyHelper::formatForUser($schedule->late_fee); ?></span>
                                            <?php else: ?>
                                                �
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-5 py-3">
                                            <span class="px-2 py-0.5 rounded-full <?php echo e($schedStatusColor); ?>" style="font-size:.72rem;font-weight:500;">
                                                <?php echo e(ucfirst($schedule->status)); ?>

                                            </span>
                                        </td>
                                        <td class="px-5 py-3">
                                            <?php if(in_array($schedule->status, ['due', 'overdue', 'upcoming', 'partial']) && in_array($loan->status, ['active', 'repaying'])): ?>
                                                <div x-data="{ showPayModal: false }">
                                                    <button @click="showPayModal = true"
                                                            style="padding:6px 12px;border-radius:8px;background:#4a6cf7;color:#fff;font-size:.72rem;font-weight:500;border:none;cursor:pointer;">
                                                        Pay <?php echo \App\Helpers\CurrencyHelper::formatForUser($schedule->total_due); ?>
                                                    </button>

                                                    <template x-teleport="body">
                                                        <div x-show="showPayModal" x-cloak
                                                             class="fixed inset-0 z-50 flex items-center justify-center p-4"
                                                             @keydown.escape.window="showPayModal = false">
                                                            <div class="fixed inset-0" style="background:rgba(0,0,0,.72);backdrop-filter:blur(4px);" @click="showPayModal = false"></div>
                                                            <div class="relative w-full max-w-lg max-h-[90vh] overflow-y-auto z-10"
                                                                 style="background:#0d0d0d;border:1px solid #1e1e1e;border-radius:14px;"
                                                                 @click.stop>
                                                                <div class="px-5 py-4 flex items-center justify-between" style="border-bottom:1px solid #161616;">
                                                                    <div>
                                                                        <h3 style="font-size:.95rem;font-weight:500;color:#fff;">Pay Installment #<?php echo e($schedule->installment_number); ?></h3>
                                                                        <p style="font-size:.78rem;color:#aaa;margin-top:2px;">Amount due: <span class="text-blue2 font-semibold"><?php echo \App\Helpers\CurrencyHelper::formatForUser($schedule->total_due); ?></span></p>
                                                                    </div>
                                                                    <button @click="showPayModal = false" class="text-[#555] hover:text-white transition-all">
                                                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                                    </button>
                                                                </div>
                                                                <div class="p-5 space-y-5">
                                                                    <div class="rounded-[10px] border border-[#1e1e1e] p-4">
                                                                        <h4 style="font-size:.82rem;font-weight:600;color:#fff;margin-bottom:8px;">Pay from Account Balance</h4>
                                                                        <p style="font-size:.78rem;color:#aaa;margin-bottom:12px;">
                                                                            Available balance: <span class="font-medium text-white"><?php echo \App\Helpers\CurrencyHelper::formatForUser(auth()->user()->available_bal); ?></span>
                                                                        </p>
                                                                        <form action="<?php echo e(route('loans.repay', $loan)); ?>" method="POST"
                                                                              onsubmit="return confirm('Deduct <?php echo e(\App\Helpers\CurrencyHelper::formatForUser($schedule->total_due)); ?> from your account balance?')">
                                                                            <?php echo csrf_field(); ?>
                                                                            <input type="hidden" name="schedule_id" value="<?php echo e($schedule->id); ?>">
                                                                            <button type="submit"
                                                                                    style="width:100%;padding:11px;border-radius:10px;background:#4a6cf7;color:#fff;font-size:.82rem;font-weight:500;border:none;cursor:pointer;<?php echo e(auth()->user()->available_bal < $schedule->total_due ? 'opacity:.5;cursor:not-allowed;' : ''); ?>"
                                                                                    <?php echo e(auth()->user()->available_bal < $schedule->total_due ? 'disabled' : ''); ?>>
                                                                                Pay <?php echo \App\Helpers\CurrencyHelper::formatForUser($schedule->total_due); ?> from Balance
                                                                            </button>
                                                                        </form>
                                                                        <?php if(auth()->user()->available_bal < $schedule->total_due): ?>
                                                                            <p style="font-size:.72rem;color:#ff4560;margin-top:8px;">Insufficient balance. Use the deposit option below.</p>
                                                                        <?php endif; ?>
                                                                    </div>

                                                                    <div class="flex items-center gap-3">
                                                                        <div class="flex-1 border-t border-[#1e1e1e]"></div>
                                                                        <span style="font-size:.68rem;color:#555;text-transform:uppercase;letter-spacing:.07em;">or</span>
                                                                        <div class="flex-1 border-t border-[#1e1e1e]"></div>
                                                                    </div>

                                                                    <div class="rounded-[10px] border border-[#1e1e1e] p-4" x-data="{ selectedMethod: null }">
                                                                        <h4 style="font-size:.82rem;font-weight:600;color:#fff;margin-bottom:8px;">Pay via New Deposit</h4>
                                                                        <p style="font-size:.78rem;color:#aaa;margin-bottom:12px;">
                                                                            Make a deposit using one of the methods below. Your loan payment will be applied once admin verifies the deposit.
                                                                        </p>
                                                                        <?php if($dmethods->count() > 0): ?>
                                                                            <form action="<?php echo e(route('loans.repay-deposit', $loan)); ?>" method="POST">
                                                                                <?php echo csrf_field(); ?>
                                                                                <input type="hidden" name="schedule_id" value="<?php echo e($schedule->id); ?>">
                                                                                <input type="hidden" name="payment_method" x-model="selectedMethod">
                                                                                <div class="grid grid-cols-2 gap-2 mb-3">
                                                                                    <?php $__currentLoopData = $dmethods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                                        <button type="button"
                                                                                                @click="selectedMethod = '<?php echo e($dm->id); ?>'"
                                                                                                :class="selectedMethod == '<?php echo e($dm->id); ?>' ? 'border-brand-blue bg-[rgba(74,108,247,.1)] ring-1 ring-brand-blue' : 'border-[#1e1e1e] hover:border-[#2a2a2a]'"
                                                                                                class="flex items-center gap-2 p-3 rounded-[10px] border transition-all text-left">
                                                                                            <?php if($dm->img_url): ?>
                                                                                                <img src="<?php echo e(asset($dm->img_url)); ?>" alt="<?php echo e($dm->name); ?>" class="w-8 h-8 rounded object-contain bg-[#161616] p-0.5">
                                                                                            <?php else: ?>
                                                                                                <div class="w-8 h-8 rounded bg-[#161616] flex items-center justify-center">
                                                                                                    <i class="fa-solid fa-money-bill" style="font-size:.72rem;color:#555;"></i>
                                                                                                </div>
                                                                                            <?php endif; ?>
                                                                                            <span class="truncate text-white" style="font-size:.72rem;font-weight:500;"><?php echo e($dm->name); ?></span>
                                                                                        </button>
                                                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                                </div>
                                                                                <button type="submit"
                                                                                        x-bind:disabled="!selectedMethod"
                                                                                        :style="selectedMethod ? 'background:#4a6cf7;cursor:pointer;' : 'background:#161616;cursor:not-allowed;opacity:.5;'"
                                                                                        style="width:100%;padding:11px;border-radius:10px;color:#fff;font-size:.82rem;font-weight:500;border:none;">
                                                                                    Continue to Payment
                                                                                </button>
                                                                            </form>
                                                                        <?php else: ?>
                                                                            <p style="font-size:.72rem;color:#555;">No deposit methods available.</p>
                                                                        <?php endif; ?>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </template>
                                                </div>
                                            <?php elseif($schedule->status === 'paid'): ?>
                                                <span class="text-[#555]" style="font-size:.72rem;"><?php echo e($schedule->paid_at ? $schedule->paid_at->format('M d') : ''); ?></span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            
            <div class="space-y-[9px]">
                <?php if($loan->total_repayable > 0): ?>
                <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                    <p style="font-size:.68rem;font-weight:500;color:#444;text-transform:uppercase;letter-spacing:.07em;margin-bottom:14px;">Repayment Progress</p>
                    <div class="flex items-center justify-center mb-4">
                        <div class="relative w-32 h-32">
                            <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                                <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                      fill="none" stroke="#1a1a1a" stroke-width="3"/>
                                <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                      fill="none" stroke="#4a6cf7" stroke-width="3"
                                      stroke-dasharray="<?php echo e($loan->progress_percentage); ?>, 100"/>
                            </svg>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <span class="font-sora font-bold text-white" style="font-size:1.1rem;"><?php echo e($loan->progress_percentage); ?>%</span>
                            </div>
                        </div>
                    </div>
                    <div class="space-y-2" style="font-size:.82rem;">
                        <div class="flex justify-between">
                            <span class="text-[#555]">Paid</span>
                            <span class="text-grn font-medium"><?php echo \App\Helpers\CurrencyHelper::formatForUser($loan->total_repaid); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-[#555]">Remaining</span>
                            <span class="text-white font-medium"><?php echo \App\Helpers\CurrencyHelper::formatForUser($loan->remaining_balance); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-[#555]">Total</span>
                            <span class="text-white font-medium"><?php echo \App\Helpers\CurrencyHelper::formatForUser($loan->total_repayable); ?></span>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <?php if($loan->next_installment && in_array($loan->status, ['active', 'repaying'])): ?>
                <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                    <p style="font-size:.68rem;font-weight:500;color:#444;text-transform:uppercase;letter-spacing:.07em;margin-bottom:10px;">Next Payment</p>
                    <p class="font-sora font-bold text-white" style="font-size:1.2rem;"><?php echo \App\Helpers\CurrencyHelper::formatForUser($loan->next_installment->total_due); ?></p>
                    <p class="text-[#aaa]" style="font-size:.82rem;">Due <?php echo e($loan->next_installment->due_date->format('M d, Y')); ?></p>
                    <?php if($loan->next_installment->due_date->isPast()): ?>
                        <p class="text-red2 font-medium" style="font-size:.72rem;margin-top:4px;">Overdue</p>
                    <?php elseif($loan->next_installment->due_date->diffInDays(now()) <= 7): ?>
                        <p class="text-ylw" style="font-size:.72rem;margin-top:4px;">Due in <?php echo e($loan->next_installment->due_date->diffInDays(now())); ?> days</p>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <?php if($loan->status === 'completed'): ?>
                <div class="rounded-[13px] p-5 text-center" style="background:rgba(0,212,124,.05);border:1px solid rgba(0,212,124,.2);">
                    <p class="text-grn font-semibold" style="font-size:.88rem;">Loan Fully Repaid</p>
                    <p style="font-size:.72rem;color:rgba(0,212,124,.6);margin-top:4px;">All installments have been paid</p>
                </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\loans\show.blade.php ENDPATH**/ ?>