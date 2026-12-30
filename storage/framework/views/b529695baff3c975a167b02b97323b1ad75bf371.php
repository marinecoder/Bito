<?php $__env->startSection('title', 'Signal Plan Details'); ?>
<?php $__env->startSection('content'); ?>

    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.admin.page-header','data' => ['title' => 'Signal Plan Details','subtitle' => ''.e($signalPlan->name).'']]); ?>
<?php $component->withName('admin.page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['title' => 'Signal Plan Details','subtitle' => ''.e($signalPlan->name).'']); ?>
         <?php $__env->slot('actions', null, []); ?> 
            <a href="<?php echo e(route('signal-plans.index')); ?>"
               class="inline-flex items-center gap-1.5 bg-surface-alt text-content hover:bg-surface-alt/80 rounded-lg px-3 py-1.5 text-xs font-medium transition-colors border border-border">
                Back to Plans
            </a>
            <a href="<?php echo e(route('signal-plans.edit', $signalPlan->id)); ?>"
               class="inline-flex items-center gap-1.5 bg-primary text-primary-foreground hover:bg-primary-hover rounded-lg px-4 py-2 text-sm font-medium transition-colors">
                Edit
            </a>
         <?php $__env->endSlot(); ?>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>

    <div class="mt-6 max-w-2xl">
        <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.admin.card','data' => []]); ?>
<?php $component->withName('admin.card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes([]); ?>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <dt class="text-content-muted text-xs uppercase tracking-wide mb-1">Plan Name</dt>
                    <dd class="text-content font-medium"><?php echo e($signalPlan->name); ?></dd>
                </div>
                <div>
                    <dt class="text-content-muted text-xs uppercase tracking-wide mb-1">Price</dt>
                    <dd class="text-content">$<?php echo e(number_format($signalPlan->price, 2)); ?></dd>
                </div>
                <div>
                    <dt class="text-content-muted text-xs uppercase tracking-wide mb-1">Duration</dt>
                    <dd class="text-content"><?php echo e($signalPlan->duration); ?> Week(s)</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-content-muted text-xs uppercase tracking-wide mb-1">Features</dt>
                    <dd class="text-content"><?php echo e($signalPlan->features); ?></dd>
                </div>
            </dl>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin-dash', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\admin\signals\plans\show.blade.php ENDPATH**/ ?>