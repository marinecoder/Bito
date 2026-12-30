<?php
    $u = Auth::user();
    $tpOn   = (bool) ($u->trading_progress_enabled ?? false);
    $tpVal  = max(0, min(100, (int) ($u->trading_progress_score ?? 0)));
    $ssOn   = (bool) ($u->signal_strength_enabled ?? false);
    $ssVal  = max(0, min(100, (int) ($u->signal_strength_score ?? 0)));
    $bars   = 15;
    $litBars = (int) round(($ssVal / 100) * $bars);
?>
<?php if($tpOn || $ssOn): ?>
<div style="background:#111;border:1px solid #1e1e1e;border-radius:14px;padding:16px 16px 18px;margin-bottom:14px;">
    <?php if($tpOn): ?>
        <div style="margin-bottom:<?php echo e($ssOn ? '16px' : '0'); ?>;">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
                <p style="font-size:.78rem;color:#9ca3af;margin:0;font-weight:500;">Trading progress</p>
                <p style="font-size:.86rem;color:#fff;margin:0;font-weight:600;"><?php echo e($tpVal); ?>%</p>
            </div>
            <div style="position:relative;width:100%;height:6px;border-radius:6px;background:#1f1f1f;overflow:hidden;">
                <div style="height:100%;width:<?php echo e($tpVal); ?>%;background:linear-gradient(90deg,#10b981,#22c55e);border-radius:6px;transition:width .4s ease;"></div>
            </div>
        </div>
    <?php endif; ?>

    <?php if($ssOn): ?>
        <?php
            if ($ssVal >= 50)      { $ssColor = '#10b981'; $ssTextCls = 'color:#10b981;'; }
            elseif ($ssVal >= 25)  { $ssColor = '#f59e0b'; $ssTextCls = 'color:#f59e0b;'; }
            else                   { $ssColor = '#ff3344'; $ssTextCls = 'color:#ff3344;'; }
        ?>
        <div>
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
                <p style="font-size:.78rem;color:#9ca3af;margin:0;font-weight:500;">Signal strength</p>
                <p style="font-size:.86rem;margin:0;font-weight:600;<?php echo e($ssTextCls); ?>"><?php echo e($ssVal); ?>%</p>
            </div>
            <div style="display:flex;gap:3px;width:100%;">
                <?php for($i = 0; $i < $bars; $i++): ?>
                    <?php
                        $isLit = $i < $litBars;
                        $bg    = $isLit ? $ssColor : 'rgba(255,51,68,.18)';
                    ?>
                    <div style="flex:1;height:14px;border-radius:2px;background:<?php echo e($bg); ?>;"></div>
                <?php endfor; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\partials\trading-stats.blade.php ENDPATH**/ ?>