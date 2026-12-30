
<?php
    $label = $label ?? '';
    $value = $value ?? '';
    $icon  = $icon  ?? 'chart-bar';
    $color = $color ?? 'primary';

    $faMap = [
        'chart-bar'           => 'fa-chart-bar',
        'folder-open'         => 'fa-folder-open',
        'folder'              => 'fa-folder',
        'arrow-trending-up'   => 'fa-arrow-trend-up',
        'arrow-trending-down' => 'fa-arrow-trend-down',
        'banknotes'           => 'fa-money-bill',
    ];
    $faIcon = $faMap[$icon] ?? 'fa-circle';

    $colorMap = [
        'primary' => ['bg' => 'rgba(74,108,247,.1)',  'icon' => '#6e8efb'],
        'gain'    => ['bg' => 'rgba(0,212,124,.1)',   'icon' => '#00d47c'],
        'loss'    => ['bg' => 'rgba(255,69,96,.1)',   'icon' => '#ff4560'],
        'warning' => ['bg' => 'rgba(245,197,66,.1)',  'icon' => '#f5c542'],
        'info'    => ['bg' => 'rgba(74,108,247,.1)',  'icon' => '#6e8efb'],
    ];
    $c = $colorMap[$color] ?? $colorMap['primary'];
?>

<div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] hover:border-[#2a2a2a] transition-colors flex items-center gap-3">
    <div class="w-8 h-8 rounded-[8px] flex items-center justify-center flex-shrink-0" style="background:<?php echo e($c['bg']); ?>">
        <i class="fa-solid <?php echo e($faIcon); ?> text-[.8rem]" style="color:<?php echo e($c['icon']); ?>"></i>
    </div>
    <div class="min-w-0">
        <p class="text-[.68rem] text-[#444] font-medium uppercase tracking-[.07em] truncate"><?php echo e($label); ?></p>
        <p class="font-sora font-bold text-[1.1rem] text-white leading-tight"><?php echo e($value); ?></p>
        <?php if(!empty($subvalue)): ?>
            <p class="text-[.72rem] font-medium <?php echo e(($color ?? 'primary') === 'gain' ? 'text-grn' : (($color ?? 'primary') === 'loss' ? 'text-red2' : 'text-[#aaa]')); ?>"><?php echo e($subvalue); ?></p>
        <?php endif; ?>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\partials\stat-card-compact.blade.php ENDPATH**/ ?>