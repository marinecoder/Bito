
<?php $__env->startSection('title', $title); ?>
<?php $__env->startSection('content'); ?>

<?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.admin.page-header','data' => ['title' => 'Mining Subscriptions','subtitle' => 'Manage user cloud mining subscriptions']]); ?>
<?php $component->withName('admin.page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['title' => 'Mining Subscriptions','subtitle' => 'Manage user cloud mining subscriptions']); ?>
     <?php $__env->slot('actions', null, []); ?> 
        <a href="<?php echo e(route('admin.mining.plans')); ?>" class="bg-surface-alt text-content border border-border hover:bg-surface-alt/80 rounded-lg px-4 py-2 text-sm font-medium inline-flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
            Back to Plans
        </a>
     <?php $__env->endSlot(); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>


<div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mt-6">
    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.admin.stat-card','data' => ['label' => 'Active Subscriptions','value' => $totalActive,'icon' => '<svg class="w-5 h-5 text-success" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>']]); ?>
<?php $component->withName('admin.stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['label' => 'Active Subscriptions','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($totalActive),'icon' => '<svg class="w-5 h-5 text-success" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.admin.stat-card','data' => ['label' => 'Total Invested','value' => '$' . number_format($totalInvested, 2),'icon' => '<svg class="w-5 h-5 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>']]); ?>
<?php $component->withName('admin.stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['label' => 'Total Invested','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('$' . number_format($totalInvested, 2)),'icon' => '<svg class="w-5 h-5 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.admin.stat-card','data' => ['label' => 'Total Profit','value' => '$' . number_format($totalProfit, 2),'icon' => '<svg class="w-5 h-5 text-warning" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" /></svg>']]); ?>
<?php $component->withName('admin.stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['label' => 'Total Profit','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('$' . number_format($totalProfit, 2)),'icon' => '<svg class="w-5 h-5 text-warning" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" /></svg>']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.admin.stat-card','data' => ['label' => 'Settled','value' => $totalSettled,'icon' => '<svg class="w-5 h-5 text-info" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" /></svg>']]); ?>
<?php $component->withName('admin.stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['label' => 'Settled','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($totalSettled),'icon' => '<svg class="w-5 h-5 text-info" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" /></svg>']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
</div>


<div class="mt-6 flex flex-wrap items-center justify-between gap-4" x-data="{ selectedIds: [], bulkSettleUrl: '<?php echo e(route('admin.mining.bulk-settle')); ?>' }">
    <form method="GET" class="flex items-center gap-3">
        <select name="status" onchange="this.form.submit()" class="bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:ring-2 focus:ring-primary/30">
            <option value="all" <?php echo e($currentStatus === 'all' ? 'selected' : ''); ?>>All Status</option>
            <option value="active" <?php echo e($currentStatus === 'active' ? 'selected' : ''); ?>>Active</option>
            <option value="stopped" <?php echo e($currentStatus === 'stopped' ? 'selected' : ''); ?>>Stopped</option>
            <option value="completed" <?php echo e($currentStatus === 'completed' ? 'selected' : ''); ?>>Completed</option>
            <option value="settled" <?php echo e($currentStatus === 'settled' ? 'selected' : ''); ?>>Settled</option>
        </select>
        <input type="text" name="search" value="<?php echo e($currentSearch); ?>" placeholder="Search user or plan..." class="bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content placeholder:text-content-muted focus:ring-2 focus:ring-primary/30 w-56">
        <button type="submit" class="bg-primary text-primary-foreground hover:bg-primary-hover rounded-lg px-4 py-2 text-sm font-medium">Filter</button>
    </form>

    
    <form id="bulkSettleForm" method="POST" action="<?php echo e(route('admin.mining.bulk-settle')); ?>" style="display:none">
        <?php echo csrf_field(); ?>
        <div id="bulkSettleInputs"></div>
    </form>
    <button x-cloak x-show="selectedIds.length > 0"
        @click="if(confirm('Settle ' + selectedIds.length + ' subscription(s)?')) {
            let f = document.getElementById('bulkSettleInputs');
            f.innerHTML = '';
            selectedIds.forEach(id => {
                let inp = document.createElement('input');
                inp.type = 'hidden'; inp.name = 'subscription_ids[]'; inp.value = id;
                f.appendChild(inp);
            });
            document.getElementById('bulkSettleForm').submit();
        }"
        class="bg-success text-white hover:bg-success/90 rounded-lg px-4 py-2 text-sm font-medium inline-flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
        Settle Selected (<span x-text="selectedIds.length"></span>)
    </button>

    
    <div class="w-full mt-2">
        <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.admin.table-card','data' => ['title' => 'Subscriptions']]); ?>
<?php $component->withName('admin.table-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['title' => 'Subscriptions']); ?>
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-surface-alt">
                        <th class="px-5 py-3">
                            <input type="checkbox" class="rounded border-border text-primary focus:ring-primary"
                                @change="selectedIds = $event.target.checked
                                    ? <?php echo e(json_encode($subscriptions->pluck('id')->filter(fn($id) => $subscriptions->firstWhere('id', $id)?->isSettleable())->values()->all())); ?>

                                    : []">
                        </th>
                        <th class="text-left text-xs font-medium text-content-muted uppercase tracking-wide px-5 py-3">User</th>
                        <th class="text-left text-xs font-medium text-content-muted uppercase tracking-wide px-5 py-3">Plan</th>
                        <th class="text-left text-xs font-medium text-content-muted uppercase tracking-wide px-5 py-3">Invested</th>
                        <th class="text-left text-xs font-medium text-content-muted uppercase tracking-wide px-5 py-3">Accrued</th>
                        <th class="text-left text-xs font-medium text-content-muted uppercase tracking-wide px-5 py-3">Adj.</th>
                        <th class="text-left text-xs font-medium text-content-muted uppercase tracking-wide px-5 py-3">Payout</th>
                        <th class="text-left text-xs font-medium text-content-muted uppercase tracking-wide px-5 py-3">Expires</th>
                        <th class="text-left text-xs font-medium text-content-muted uppercase tracking-wide px-5 py-3">Status</th>
                        <th class="text-right text-xs font-medium text-content-muted uppercase tracking-wide px-5 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $subscriptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-b border-border hover:bg-surface-alt/50"
                        x-data="{ showAdjust: false }">
                        <td class="px-5 py-3">
                            <?php if($sub->isSettleable()): ?>
                            <input type="checkbox" class="rounded border-border text-primary focus:ring-primary"
                                :checked="selectedIds.includes(<?php echo e($sub->id); ?>)"
                                @change="$event.target.checked ? selectedIds.push(<?php echo e($sub->id); ?>) : selectedIds.splice(selectedIds.indexOf(<?php echo e($sub->id); ?>), 1)">
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3">
                            <p class="font-medium text-content"><?php echo e($sub->user->name ?? 'N/A'); ?></p>
                            <p class="text-xs text-content-muted"><?php echo e($sub->user->email ?? ''); ?></p>
                        </td>
                        <td class="px-5 py-3">
                            <p class="font-medium text-content"><?php echo e($sub->plan->name ?? 'Deleted'); ?></p>
                            <p class="text-xs text-content-muted"><?php echo e($sub->hashrate_snapshot); ?></p>
                        </td>
                        <td class="px-5 py-3 text-content">$<?php echo e(number_format($sub->invested_amount, 2)); ?></td>
                        <td class="px-5 py-3 text-success font-medium">$<?php echo e(number_format($sub->accumulated_profit, 2)); ?></td>
                        <td class="px-5 py-3 <?php echo e($sub->admin_profit_adjustment >= 0 ? 'text-info' : 'text-danger'); ?> font-medium">
                            <?php echo e($sub->admin_profit_adjustment >= 0 ? '+' : ''); ?>$<?php echo e(number_format($sub->admin_profit_adjustment, 2)); ?>

                        </td>
                        <td class="px-5 py-3 font-medium text-content">$<?php echo e(number_format($sub->totalPayout(), 2)); ?></td>
                        <td class="px-5 py-3 text-content-muted text-xs"><?php echo e($sub->expires_at ? $sub->expires_at->format('M d, Y') : '—'); ?></td>
                        <td class="px-5 py-3">
                            <?php
                                $sc = ['active'=>'success','stopped'=>'warning','completed'=>'info','settled'=>'neutral'];
                            ?>
                            <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.admin.badge','data' => ['type' => ''.e($sc[$sub->status] ?? 'neutral').'']]); ?>
<?php $component->withName('admin.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['type' => ''.e($sc[$sub->status] ?? 'neutral').'']); ?><?php echo e(ucfirst($sub->status)); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                        </td>
                        <td class="px-5 py-3 text-right">
                            <div class="flex items-center justify-end gap-2">
                                
                                <?php if($sub->isSettleable()): ?>
                                <button @click="showAdjust = !showAdjust" title="Adjust Profit"
                                    class="text-content-secondary hover:text-primary transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75" /></svg>
                                </button>
                                
                                <form action="<?php echo e(route('admin.mining.settle', $sub->id)); ?>" method="POST" class="inline"
                                    onsubmit="return confirm('Settle #<?php echo e($sub->id); ?>? $<?php echo e(number_format($sub->totalPayout(), 2)); ?> credited to user.')">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" title="Settle" class="text-content-secondary hover:text-success transition-colors">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    </button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>

                    
                    <?php if($sub->isSettleable()): ?>
                    <tr x-show="showAdjust" x-cloak class="bg-surface-alt/60 border-b border-border">
                        <td colspan="10" class="px-5 py-4">
                            <form action="<?php echo e(route('admin.mining.adjust', $sub->id)); ?>" method="POST" class="flex flex-wrap items-end gap-4">
                                <?php echo csrf_field(); ?>
                                <div>
                                    <label class="block text-xs font-medium text-content-muted mb-1">Profit Adjustment ($)</label>
                                    <input type="number" name="admin_profit_adjustment" step="0.01"
                                        value="<?php echo e($sub->admin_profit_adjustment); ?>"
                                        class="bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:ring-2 focus:ring-primary/30 w-40"
                                        placeholder="e.g. 25.00 or -10.00">
                                    <p class="text-xs text-content-muted mt-1">Positive adds to payout, negative reduces it.</p>
                                </div>
                                <div class="flex-1 min-w-[200px]">
                                    <label class="block text-xs font-medium text-content-muted mb-1">Admin Notes</label>
                                    <input type="text" name="admin_notes" value="<?php echo e($sub->admin_notes); ?>"
                                        class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:ring-2 focus:ring-primary/30"
                                        placeholder="Reason for adjustment...">
                                </div>
                                <div class="flex items-center gap-2">
                                    <button type="submit" class="bg-primary text-primary-foreground hover:bg-primary-hover rounded-lg px-4 py-2 text-sm font-medium">Save Adjustment</button>
                                    <button type="button" @click="showAdjust = false" class="text-sm text-content-muted hover:text-content">Cancel</button>
                                </div>
                            </form>
                        </td>
                    </tr>
                    <?php endif; ?>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="10" class="px-5 py-8 text-center text-content-muted">No subscriptions found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <div class="px-5 py-3"><?php echo e($subscriptions->appends(request()->query())->links()); ?></div>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin-dash', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\admin\mining\subscriptions.blade.php ENDPATH**/ ?>