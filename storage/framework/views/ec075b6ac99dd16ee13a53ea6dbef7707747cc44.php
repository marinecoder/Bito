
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
    <div class="inner-hdr">
        <a href="<?php echo e(route('cards.index')); ?>" class="inner-back"><i class="fa-solid fa-chevron-left"></i></a>
        <div>
            <div class="inner-title">Card Details</div>
            <p style="font-size:.78rem;color:#555;margin-top:2px;"><?php echo e($card->cardType->name ?? 'Digital Card'); ?></p>
        </div>
    </div>

    <?php
        $statusColors = [
            'pending'   => '#f59e0b',
            'active'    => '#22c55e',
            'frozen'    => '#3b82f6',
            'cancelled' => '#ef4444',
            'rejected'  => '#ef4444',
        ];
        $sc = $statusColors[$card->status] ?? '#777';
        $network = $card->cardType->network ?? 'Visa';
    ?>

    
    <div style="background:linear-gradient(135deg,#0f1726 0%,#1a2040 60%,#0d1530 100%);border:1px solid #1e2640;border-radius:18px;padding:26px;color:#fff;position:relative;overflow:hidden;margin-bottom:20px;">
        <div style="position:absolute;top:-30px;right:-30px;width:120px;height:120px;background:rgba(74,108,247,.15);border-radius:50%;"></div>
        <div style="position:absolute;bottom:-40px;left:-20px;width:150px;height:150px;background:rgba(74,108,247,.08);border-radius:50%;"></div>

        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:24px;position:relative;">
            <div>
                <p style="font-size:.65rem;color:#6b7280;text-transform:uppercase;letter-spacing:.08em;"><?php echo e(ucfirst($card->cardType->type ?? 'Virtual')); ?> Debit Card</p>
                <p style="font-size:.8rem;color:#9ca3af;margin-top:2px;"><?php echo e($card->cardType->name ?? ''); ?></p>
            </div>
            <span style="font-size:.7rem;font-weight:600;padding:4px 12px;border-radius:20px;background:<?php echo e($sc); ?>22;color:<?php echo e($sc); ?>;border:1px solid <?php echo e($sc); ?>44;">
                <?php echo e(ucfirst($card->status)); ?>

            </span>
        </div>

        <div x-data="{ revealed: false, number: '<?php echo e($card->masked_number); ?>', cvv: '•••', loading: false }"
             style="margin-bottom:20px;position:relative;">
            <p style="font-size:1.15rem;letter-spacing:.2em;color:#e5e7eb;font-family:monospace;" x-text="number"></p>
            <div style="display:flex;align-items:center;gap:14px;margin-top:6px;">
                <span style="font-size:.65rem;color:#6b7280;text-transform:uppercase;letter-spacing:.08em;">CVV</span>
                <span style="font-family:monospace;font-size:.85rem;color:#d1d5db;letter-spacing:.12em;" x-text="cvv"></span>
            </div>
            <button @click="
                if (revealed) {
                    revealed = false;
                    number = '<?php echo e($card->masked_number); ?>';
                    cvv = '•••';
                } else {
                    loading = true;
                    fetch('<?php echo e(route('cards.reveal', $card)); ?>', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                        .then(r => r.json())
                        .then(d => {
                            let n = d.card_number.replace(/(\d{4})/g,'$1 ').trim();
                            number = n;
                            cvv = d.cvv;
                            revealed = true;
                            loading = false;
                        })
                        .catch(() => { loading = false; });
                }
            "
            style="margin-top:8px;font-size:.7rem;color:#6b7280;background:none;border:none;cursor:pointer;text-decoration:underline;padding:0;"
            x-text="loading ? 'Loading…' : (revealed ? 'Hide Details' : 'Show Full Card Details')"></button>
        </div>

        <div style="display:flex;justify-content:space-between;align-items:flex-end;position:relative;">
            <div>
                <p style="font-size:.6rem;color:#6b7280;text-transform:uppercase;letter-spacing:.08em;">Card Holder</p>
                <p style="font-size:.82rem;color:#d1d5db;margin-top:2px;"><?php echo e(strtoupper($card->card_holder)); ?></p>
                <p style="font-size:.6rem;color:#6b7280;text-transform:uppercase;letter-spacing:.08em;margin-top:10px;">Balance</p>
                <p style="font-size:1.1rem;color:#22c55e;font-weight:700;margin-top:2px;"><?php echo \App\Helpers\CurrencyHelper::formatForUser($card->balance); ?></p>
            </div>
            <div style="text-align:right;">
                <p style="font-size:.6rem;color:#6b7280;text-transform:uppercase;letter-spacing:.08em;">Expires</p>
                <p style="font-size:.82rem;color:#d1d5db;margin-top:2px;font-family:monospace;"><?php echo e($card->expiry_display); ?></p>
                <p style="font-size:.9rem;font-weight:700;color:<?php echo e($network === 'Visa' ? '#1a5fff' : '#eb5c00'); ?>;margin-top:10px;font-style:italic;"><?php echo e($network); ?></p>
            </div>
        </div>
    </div>

    
    <?php if($card->status === 'active'): ?>
    <div x-data="{ showFund: false, showWithdraw: false }" class="grid grid-cols-2 gap-3 mb-5">

        
        <div>
            <button @click="showFund = !showFund"
                    style="width:100%;padding:11px;border-radius:10px;background:rgba(74,108,247,.12);color:#6e8efb;border:1px solid rgba(74,108,247,.2);font-size:.82rem;font-weight:500;cursor:pointer;">
                + Fund Card
            </button>
            <div x-show="showFund" x-transition class="mt-2 bg-[#111] border border-[#1e1e1e] rounded-[11px] p-4">
                <form method="POST" action="<?php echo e(route('cards.fund', $card)); ?>">
                    <?php echo csrf_field(); ?>
                    <label style="font-size:.75rem;color:#6b7280;display:block;margin-bottom:5px;">Amount (<?php echo e($settings->currency); ?>)</label>
                    <input type="number" name="amount" step="0.01" min="1"
                           style="width:100%;background:#0a0a0a;border:1px solid #1e1e1e;border-radius:8px;padding:9px 12px;color:#fff;font-size:.85rem;box-sizing:border-box;margin-bottom:10px;"
                           placeholder="0.00" required>
                    <p style="font-size:.72rem;color:#4b5563;margin-bottom:10px;">Available: <?php echo \App\Helpers\CurrencyHelper::formatForUser(auth()->user()->available_bal); ?></p>
                    <button type="submit"
                            style="width:100%;padding:9px;border-radius:9px;background:#4a6cf7;color:#fff;font-size:.82rem;font-weight:500;border:none;cursor:pointer;">
                        Confirm Fund
                    </button>
                </form>
            </div>
        </div>

        
        <div>
            <button @click="showWithdraw = !showWithdraw"
                    style="width:100%;padding:11px;border-radius:10px;background:rgba(34,197,94,.08);color:#22c55e;border:1px solid rgba(34,197,94,.2);font-size:.82rem;font-weight:500;cursor:pointer;">
                ← Withdraw
            </button>
            <div x-show="showWithdraw" x-transition class="mt-2 bg-[#111] border border-[#1e1e1e] rounded-[11px] p-4">
                <form method="POST" action="<?php echo e(route('cards.withdraw', $card)); ?>">
                    <?php echo csrf_field(); ?>
                    <label style="font-size:.75rem;color:#6b7280;display:block;margin-bottom:5px;">Amount (<?php echo e($settings->currency); ?>)</label>
                    <input type="number" name="amount" step="0.01" min="1" max="<?php echo e($card->balance); ?>"
                           style="width:100%;background:#0a0a0a;border:1px solid #1e1e1e;border-radius:8px;padding:9px 12px;color:#fff;font-size:.85rem;box-sizing:border-box;margin-bottom:10px;"
                           placeholder="0.00" required>
                    <p style="font-size:.72rem;color:#4b5563;margin-bottom:10px;">Card balance: <?php echo \App\Helpers\CurrencyHelper::formatForUser($card->balance); ?></p>
                    <button type="submit"
                            style="width:100%;padding:9px;border-radius:9px;background:#22c55e;color:#fff;font-size:.82rem;font-weight:500;border:none;cursor:pointer;">
                        Confirm Withdrawal
                    </button>
                </form>
            </div>
        </div>
    </div>

    
    <form method="POST" action="<?php echo e(route('cards.freeze', $card)); ?>" class="mb-5">
        <?php echo csrf_field(); ?>
        <button type="submit"
                style="width:100%;padding:11px;border-radius:10px;background:rgba(59,130,246,.08);color:#3b82f6;border:1px solid rgba(59,130,246,.2);font-size:.82rem;font-weight:500;cursor:pointer;"
                onclick="return confirm('Freeze this card? No transactions will be allowed while frozen.')">
            Freeze Card
        </button>
    </form>
    <?php endif; ?>

    <?php if($card->status === 'frozen'): ?>
    <form method="POST" action="<?php echo e(route('cards.unfreeze', $card)); ?>" class="mb-5">
        <?php echo csrf_field(); ?>
        <button type="submit"
                style="width:100%;padding:11px;border-radius:10px;background:rgba(59,130,246,.12);color:#3b82f6;border:1px solid rgba(59,130,246,.3);font-size:.82rem;font-weight:500;cursor:pointer;">
            Unfreeze Card
        </button>
    </form>
    <?php endif; ?>

    
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
        <div style="padding:14px 18px;border-bottom:1px solid #1e1e1e;">
            <p style="font-size:.78rem;font-weight:500;color:#aaa;">Transaction History</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full" style="font-size:.82rem;">
                <thead>
                    <tr class="border-b border-[#1e1e1e]">
                        <th class="px-5 py-3 text-left text-[#444]" style="font-size:.65rem;text-transform:uppercase;letter-spacing:.07em;">Date</th>
                        <th class="px-5 py-3 text-left text-[#444]" style="font-size:.65rem;text-transform:uppercase;letter-spacing:.07em;">Type</th>
                        <th class="px-5 py-3 text-left text-[#444]" style="font-size:.65rem;text-transform:uppercase;letter-spacing:.07em;">Amount</th>
                        <th class="px-5 py-3 text-left text-[#444]" style="font-size:.65rem;text-transform:uppercase;letter-spacing:.07em;">Description</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1e1e1e]">
                    <?php $__empty_1 = true; $__currentLoopData = $card->transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $txn): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-[#0f0f0f] transition-colors">
                        <td class="px-5 py-3 text-[#555]"><?php echo e($txn->created_at->format('M d, Y')); ?></td>
                        <td class="px-5 py-3 text-[#aaa] capitalize"><?php echo e(str_replace('_', ' ', $txn->type)); ?></td>
                        <td class="px-5 py-3 font-medium <?php echo e(in_array($txn->type, ['fund','credit']) ? 'text-[#22c55e]' : 'text-[#ef4444]'); ?>">
                            <?php echo \App\Helpers\CurrencyHelper::formatForUser($txn->amount); ?>
                        </td>
                        <td class="px-5 py-3 text-[#555]"><?php echo e($txn->description); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="4" class="px-5 py-8 text-center text-[#333]">No transactions yet.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\cards\show.blade.php ENDPATH**/ ?>