


<div class="grid grid-cols-2 gap-[9px] mb-[9px]">
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Active Loans</div>
        <div class="font-sora font-bold text-[1.2rem] text-white"><?php echo e($activeLoans->count()); ?></div>
    </div>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Outstanding</div>
        <div class="font-sora font-bold text-[1.2rem] text-red2"><?php echo \App\Helpers\CurrencyHelper::formatForUser($totalLoanOutstanding); ?></div>
    </div>
    <div class="col-span-2 bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Total Repaid</div>
        <div class="font-sora font-bold text-[1.2rem] text-grn"><?php echo \App\Helpers\CurrencyHelper::formatForUser($activeLoans->sum('total_repaid')); ?></div>
    </div>
</div>

<?php if($activeLoans->count() > 0): ?>
    <div class="space-y-[9px]">
        <?php $__currentLoopData = $activeLoans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $progress = $loan->progress_percentage ?? 0;
                $remaining = $loan->total_repayable - $loan->total_repaid;
                $isOverdue = $loan->is_overdue ?? false;
            ?>
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                <div class="flex items-start justify-between gap-3 mb-[12px]">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-medium text-[.9rem] text-white"><?php echo \App\Helpers\CurrencyHelper::formatForUser($loan->amount); ?> Loan</span>
                            <span class="px-2 py-0.5 text-[.65rem] font-semibold rounded-full <?php echo e($isOverdue ? 'bg-[rgba(255,69,96,.1)] text-red2 border border-[rgba(255,69,96,.2)]' : 'bg-[rgba(0,212,124,.1)] text-grn border border-[rgba(0,212,124,.2)]'); ?>">
                                <?php echo e($isOverdue ? 'Overdue' : ucfirst($loan->status)); ?>

                            </span>
                        </div>
                        <div class="text-[.72rem] text-[#444] mt-0.5"><?php echo e(number_format($loan->interest_rate, 1)); ?>% interest &middot; <?php echo e($loan->duration ?? '—'); ?> months</div>
                    </div>
                    <div class="text-right shrink-0">
                        <div class="text-[.68rem] text-[#444] mb-0.5">Remaining</div>
                        <div class="font-sora font-bold text-[1.1rem] text-white"><?php echo \App\Helpers\CurrencyHelper::formatForUser($remaining); ?></div>
                    </div>
                </div>
                <div class="mb-[12px]">
                    <div class="flex items-center justify-between text-[.72rem] mb-1.5">
                        <span class="text-[#aaa]">Repayment Progress</span>
                        <span class="text-white font-medium"><?php echo e(number_format($progress, 1)); ?>%</span>
                    </div>
                    <div class="w-full h-[6px] rounded-full bg-[#1a1a1a] overflow-hidden">
                        <div class="h-full rounded-full transition-all duration-300 <?php echo e($isOverdue ? 'bg-red2' : 'bg-[#4a6cf7]'); ?>"
                             style="width: <?php echo e(min($progress, 100)); ?>%"></div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-[9px] text-[.78rem]">
                    <div>
                        <div class="text-[#444] mb-0.5">Total Repayable</div>
                        <div class="text-white font-medium"><?php echo \App\Helpers\CurrencyHelper::formatForUser($loan->total_repayable); ?></div>
                    </div>
                    <div>
                        <div class="text-[#444] mb-0.5">Repaid</div>
                        <div class="text-grn font-medium"><?php echo \App\Helpers\CurrencyHelper::formatForUser($loan->total_repaid); ?></div>
                    </div>
                    <div>
                        <div class="text-[#444] mb-0.5">Next Payment</div>
                        <div class="<?php echo e($isOverdue ? 'text-red2 font-medium' : 'text-[#aaa]'); ?>">
                            <?php echo e($loan->next_payment_date ? \Carbon\Carbon::parse($loan->next_payment_date)->format('M d, Y') : '—'); ?>

                        </div>
                    </div>
                    <div>
                        <div class="text-[#444] mb-0.5">Maturity</div>
                        <div class="text-[#aaa]"><?php echo e($loan->maturity_date ? \Carbon\Carbon::parse($loan->maturity_date)->format('M d, Y') : '—'); ?></div>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php else: ?>
    <?php echo $__env->make('user.trades.partials.empty-state', [
        'icon' => 'hand',
        'title' => 'No active loans',
        'message' => 'You don\'t have any outstanding loans.',
        'actionUrl' => route('loans.create'),
        'actionLabel' => 'Apply for Loan',
    ], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php endif; ?>


<?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\trades\partials\portfolio-tab-loans.blade.php ENDPATH**/ ?>