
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
            <div>
                <div class="inner-title">My Loans</div>
                <p style="font-size:.78rem;color:#555;margin-top:2px;">Track and manage your loan applications</p>
            </div>
            <a href="<?php echo e(route('loans.create')); ?>"
               style="display:inline-flex;align-items:center;gap:6px;padding:10px 16px;border-radius:10px;background:#4a6cf7;color:#fff;font-size:.82rem;font-weight:500;text-decoration:none;"
               onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">
                Apply for Loan
            </a>
        </div>

        
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-[9px] mb-[18px]">
            <?php echo $__env->make('user.partials.stat-card', ['label' => 'Active Loans', 'value' => $stats['active_count'], 'icon' => 'wallet'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php echo $__env->make('user.partials.stat-card', ['label' => 'Total Borrowed', 'value' => \App\Helpers\CurrencyHelper::formatForUser($stats['total_borrowed']), 'icon' => 'wallet'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php echo $__env->make('user.partials.stat-card', ['label' => 'Total Repaid', 'value' => \App\Helpers\CurrencyHelper::formatForUser($stats['total_repaid']), 'icon' => 'wallet'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php echo $__env->make('user.partials.stat-card', ['label' => 'Pending', 'value' => $stats['pending_count'], 'icon' => 'wallet'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>

        
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full" style="font-size:.82rem;">
                    <thead>
                        <tr class="border-b border-[#1e1e1e]">
                            <th class="px-5 py-3 text-left text-[#444]" style="font-size:.68rem;font-weight:500;text-transform:uppercase;letter-spacing:.07em;">#</th>
                            <th class="px-5 py-3 text-left text-[#444]" style="font-size:.68rem;font-weight:500;text-transform:uppercase;letter-spacing:.07em;">Plan</th>
                            <th class="px-5 py-3 text-left text-[#444]" style="font-size:.68rem;font-weight:500;text-transform:uppercase;letter-spacing:.07em;">Amount</th>
                            <th class="px-5 py-3 text-left text-[#444]" style="font-size:.68rem;font-weight:500;text-transform:uppercase;letter-spacing:.07em;">Duration</th>
                            <th class="px-5 py-3 text-left text-[#444]" style="font-size:.68rem;font-weight:500;text-transform:uppercase;letter-spacing:.07em;">Repayment</th>
                            <th class="px-5 py-3 text-left text-[#444]" style="font-size:.68rem;font-weight:500;text-transform:uppercase;letter-spacing:.07em;">Status</th>
                            <th class="px-5 py-3 text-left text-[#444]" style="font-size:.68rem;font-weight:500;text-transform:uppercase;letter-spacing:.07em;">Date</th>
                            <th class="px-5 py-3 text-left text-[#444]"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#1e1e1e]">
                        <?php $__empty_1 = true; $__currentLoopData = $loans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-[rgba(22,22,22,0.5)] transition-all">
                                <td class="px-5 py-3 text-[#555]"><?php echo e($loop->iteration); ?></td>
                                <td class="px-5 py-3 text-white"><?php echo e($loan->loanPlan->name ?? 'Legacy'); ?></td>
                                <td class="px-5 py-3 font-medium text-white">
                                    <?php echo \App\Helpers\CurrencyHelper::formatForUser($loan->approved_amount ?? $loan->amount); ?>
                                </td>
                                <td class="px-5 py-3 text-white"><?php echo e($loan->duration); ?> mo</td>
                                <td class="px-5 py-3">
                                    <?php if($loan->total_repayable > 0): ?>
                                        <div class="flex items-center space-x-2">
                                            <div class="flex-1 h-1.5 rounded-full bg-[#161616] overflow-hidden">
                                                <div class="h-full rounded-full bg-brand-blue" style="width: <?php echo e($loan->progress_percentage); ?>%"></div>
                                            </div>
                                            <span class="text-[#555]" style="font-size:.72rem;"><?php echo e($loan->progress_percentage); ?>%</span>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-[#555]" style="font-size:.72rem;">�</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-5 py-3">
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
                                    <span class="px-2.5 py-1 rounded-full <?php echo e($color); ?>" style="font-size:.72rem;font-weight:500;">
                                        <?php echo e(ucfirst($loan->status)); ?>

                                    </span>
                                    <?php if($loan->is_overdue): ?>
                                        <span class="ml-1 px-2 py-0.5 rounded-full bg-[rgba(255,69,96,.1)] text-red2" style="font-size:.72rem;font-weight:500;">Overdue</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-5 py-3 text-[#555]" style="font-size:.72rem;"><?php echo e($loan->created_at->format('M d, Y')); ?></td>
                                <td class="px-5 py-3">
                                    <a href="<?php echo e(route('loans.show', $loan)); ?>" class="text-blue2 hover:text-brand-blue" style="font-size:.72rem;font-weight:500;text-decoration:none;">
                                        View
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="8" class="px-5 py-8 text-center text-[#555]" style="font-size:.82rem;">
                                    No loan applications yet.
                                    <a href="<?php echo e(route('loans.create')); ?>" class="text-blue2 hover:underline">Apply for your first loan</a>.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\loans\my_loans.blade.php ENDPATH**/ ?>