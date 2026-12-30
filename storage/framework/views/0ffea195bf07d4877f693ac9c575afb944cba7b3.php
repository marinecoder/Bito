
<?php $title = $title ?? 'Dashboard'; $subtitle = $subtitle ?? ''; ?>

<div class="mb-[18px]">
    <h2 class="font-medium text-[1.1rem] text-white"><?php echo e($title); ?></h2>
    <?php if($subtitle): ?>
        <p class="text-[.78rem] text-[#444] mt-1"><?php echo e($subtitle); ?></p>
    <?php endif; ?>
</div>
<?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\partials\page-header.blade.php ENDPATH**/ ?>