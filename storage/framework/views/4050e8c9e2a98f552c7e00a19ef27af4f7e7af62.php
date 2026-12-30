
<?php
    $value = $value ?? null;
    $size = $size ?? 'sm';
    $showSign = $showSign ?? true;
    $currency = $currency ?? ($userCurrencySymbol ?? '$');

    $sizeClass = match($size) {
        'lg' => 'font-sora text-[1.2rem] font-bold',
        'base' => 'font-sora text-[.95rem] font-semibold',
        default => 'font-sora text-[.82rem] font-medium',
    };

    if ($value === null) {
        $colorClass = 'text-[#444]';
        $display = '—';
    } elseif ($value >= 0) {
        $colorClass = 'text-grn';
        $sign = $showSign ? '+' : '';
        $display = $sign . $currency . number_format(abs($value), 2);
    } else {
        $colorClass = 'text-red2';
        $sign = $showSign ? '-' : '';
        $display = $sign . $currency . number_format(abs($value), 2);
    }
?>

<span class="<?php echo e($sizeClass); ?> <?php echo e($colorClass); ?>" aria-label="Profit and loss: <?php echo e($display); ?>">
    <?php echo e($display); ?>

</span>
<?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\trades\partials\pnl-display.blade.php ENDPATH**/ ?>