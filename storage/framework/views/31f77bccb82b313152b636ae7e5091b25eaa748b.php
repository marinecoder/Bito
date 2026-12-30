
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
            <div class="inner-title">My Cards</div>
            <p style="font-size:.78rem;color:#555;margin-top:2px;">Manage your virtual and physical debit cards</p>
        </div>
        <a href="<?php echo e(route('cards.create')); ?>"
           style="display:inline-flex;align-items:center;gap:6px;padding:10px 18px;border-radius:10px;background:#4a6cf7;color:#fff;font-size:.82rem;font-weight:500;text-decoration:none;"
           onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">
            <svg style="width:14px;height:14px;" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
            Apply for Card
        </a>
    </div>

    <?php if($cards->isEmpty()): ?>
        <div style="text-align:center;padding:64px 0;">
            <svg style="width:56px;height:56px;color:#333;margin:0 auto 16px;" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
            </svg>
            <p style="color:#555;font-size:.85rem;">You don't have any cards yet.</p>
            <a href="<?php echo e(route('cards.create')); ?>"
               style="display:inline-block;margin-top:14px;padding:10px 22px;border-radius:10px;background:#4a6cf7;color:#fff;font-size:.82rem;font-weight:500;text-decoration:none;">
                Apply for Your First Card
            </a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $network = $card->cardType->network ?? 'Visa';
                    $type    = $card->cardType->type    ?? 'virtual';
                    $statusColors = [
                        'pending'   => '#f59e0b',
                        'active'    => '#22c55e',
                        'frozen'    => '#3b82f6',
                        'cancelled' => '#ef4444',
                        'rejected'  => '#ef4444',
                    ];
                    $statusColor = $statusColors[$card->status] ?? '#777';
                ?>

                
                <div style="background:linear-gradient(135deg,#0f1726 0%,#1a2040 60%,#0d1530 100%);border:1px solid #1e2640;border-radius:16px;padding:22px;color:#fff;position:relative;overflow:hidden;">
                    
                    <div style="position:absolute;top:-30px;right:-30px;width:100px;height:100px;background:rgba(74,108,247,.15);border-radius:50%;"></div>
                    <div style="position:absolute;bottom:-40px;left:-20px;width:130px;height:130px;background:rgba(74,108,247,.08);border-radius:50%;"></div>

                    
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:20px;position:relative;">
                        <div>
                            <p style="font-size:.68rem;color:#6b7280;text-transform:uppercase;letter-spacing:.08em;"><?php echo e(ucfirst($type)); ?> Card</p>
                            <p style="font-size:.8rem;color:#9ca3af;margin-top:2px;"><?php echo e($card->cardType->name ?? ''); ?></p>
                        </div>
                        <span style="font-size:.7rem;font-weight:600;padding:3px 10px;border-radius:20px;background:<?php echo e($statusColor); ?>22;color:<?php echo e($statusColor); ?>;border:1px solid <?php echo e($statusColor); ?>44;">
                            <?php echo e(ucfirst($card->status)); ?>

                        </span>
                    </div>

                    
                    <p style="font-size:1.05rem;letter-spacing:.18em;color:#e5e7eb;margin-bottom:16px;font-family:monospace;position:relative;">
                        <?php echo e($card->masked_number); ?>

                    </p>

                    
                    <div style="display:flex;justify-content:space-between;align-items:flex-end;position:relative;">
                        <div>
                            <p style="font-size:.6rem;color:#6b7280;text-transform:uppercase;letter-spacing:.08em;">Card Holder</p>
                            <p style="font-size:.78rem;color:#d1d5db;margin-top:2px;"><?php echo e(strtoupper($card->card_holder)); ?></p>
                            <p style="font-size:.6rem;color:#6b7280;text-transform:uppercase;letter-spacing:.08em;margin-top:6px;">Balance</p>
                            <p style="font-size:.9rem;color:#22c55e;font-weight:600;margin-top:2px;"><?php echo \App\Helpers\CurrencyHelper::formatForUser($card->balance); ?></p>
                        </div>
                        <div style="text-align:right;">
                            <p style="font-size:.6rem;color:#6b7280;text-transform:uppercase;letter-spacing:.08em;">Expires</p>
                            <p style="font-size:.78rem;color:#d1d5db;margin-top:2px;font-family:monospace;"><?php echo e($card->expiry_display); ?></p>
                            <p style="font-size:.78rem;font-weight:700;color:<?php echo e($network === 'Visa' ? '#1a1aff' : '#eb5c00'); ?>;margin-top:8px;font-style:italic;"><?php echo e($network); ?></p>
                        </div>
                    </div>

                    
                    <a href="<?php echo e(route('cards.show', $card)); ?>"
                       style="display:block;margin-top:16px;text-align:center;padding:9px;border-radius:9px;border:1px solid #2a2f50;color:#9ca3af;font-size:.78rem;text-decoration:none;transition:all .2s;position:relative;"
                       onmouseover="this.style.borderColor='#4a6cf7';this.style.color='#fff';"
                       onmouseout="this.style.borderColor='#2a2f50';this.style.color='#9ca3af';">
                        View Details →
                    </a>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\cards\index.blade.php ENDPATH**/ ?>