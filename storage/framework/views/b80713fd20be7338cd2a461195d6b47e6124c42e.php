<?php $attributes = $attributes->exceptProps([
    'title'       => 'No records found',
    'description' => '',
    'icon'        => '',
    'actionLabel' => null,
    'actionUrl'   => null,
]); ?>
<?php foreach (array_filter(([
    'title'       => 'No records found',
    'description' => '',
    'icon'        => '',
    'actionLabel' => null,
    'actionUrl'   => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<div <?php echo e($attributes->merge(['class' => 'flex flex-col items-center justify-center py-16 px-6 text-center'])); ?>>
    
    <?php if($icon): ?>
        <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-surface-alt">
            <?php echo $icon; ?>

        </div>
    <?php else: ?>
        <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-surface-alt">
            <svg class="w-7 h-7 text-content-muted" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 13.5h3.86a2.25 2.25 0 012.012 1.244l.256.512a2.25 2.25 0 002.013 1.244h3.218a2.25 2.25 0 002.013-1.244l.256-.512a2.25 2.25 0 012.013-1.244h3.859m-19.5.338V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18v-4.162c0-.224-.034-.447-.1-.661L19.24 5.338a2.25 2.25 0 00-2.15-1.588H6.911a2.25 2.25 0 00-2.15 1.588L2.35 13.177a2.25 2.25 0 00-.1.661z" />
            </svg>
        </div>
    <?php endif; ?>

    
    <h3 class="text-base font-semibold text-content mb-1"><?php echo e($title); ?></h3>
    <?php if($description): ?>
        <p class="text-sm text-content-muted max-w-sm"><?php echo e($description); ?></p>
    <?php endif; ?>

    
    <?php if($actionLabel && $actionUrl): ?>
        <a href="<?php echo e($actionUrl); ?>"
           class="mt-5 inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:bg-primary-hover transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            <?php echo e($actionLabel); ?>

        </a>
    <?php endif; ?>

    
    <?php if($slot->isNotEmpty()): ?>
        <div class="mt-4"><?php echo e($slot); ?></div>
    <?php endif; ?>
</div>
<?php /**PATH C:\xampp\htdocs\llanebk\resources\views\components\admin\empty-state.blade.php ENDPATH**/ ?>