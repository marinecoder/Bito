
<?php
    $asset = $trade->tradingAsset ?? null;
    $logoUrl = $asset->logo_url ?? null;
    $symbol = $asset ? $asset->symbol : ($trade->asset_name ?? '—');
    $name = $asset ? $asset->name : '';
?>

<div class="flex items-center gap-2.5 min-w-0">
    <?php if($logoUrl): ?>
        <img src="<?php echo e($logoUrl); ?>" alt="<?php echo e($symbol); ?>" class="w-6 h-6 rounded-full shrink-0 bg-[#1a1a1a]" loading="lazy" />
    <?php else: ?>
        <div class="w-6 h-6 rounded-full bg-[#1a1a1a] flex items-center justify-center shrink-0">
            <span class="text-[10px] font-bold text-[#444]"><?php echo e(strtoupper(substr($symbol, 0, 2))); ?></span>
        </div>
    <?php endif; ?>
    <div class="min-w-0">
        <p class="font-sora text-[.82rem] font-semibold text-white truncate" title="<?php echo e($symbol); ?><?php echo e($name ? ' — ' . $name : ''); ?>"><?php echo e($symbol); ?></p>
        <?php if($name): ?>
            <p class="text-[.72rem] text-[#444] truncate" title="<?php echo e($name); ?>"><?php echo e($name); ?></p>
        <?php endif; ?>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\trades\partials\asset-cell.blade.php ENDPATH**/ ?>