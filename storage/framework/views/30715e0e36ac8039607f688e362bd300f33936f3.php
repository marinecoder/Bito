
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

    <?php echo $__env->make('user.partials.ticker-tape', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('user.partials.quick-nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="inner-page">

        <div class="inner-hdr" style="justify-content:space-between;">
            <div>
                <div class="inner-title">Support Tickets</div>
                <p style="font-size:.78rem;color:#555;margin-top:2px;">View and manage your support conversations</p>
            </div>
            <a href="<?php echo e(route('support.create')); ?>"
               style="display:inline-flex;align-items:center;gap:6px;padding:10px 16px;border-radius:10px;background:#4a6cf7;color:#fff;font-size:.82rem;font-weight:500;text-decoration:none;"
               onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">
                <i class="fa-solid fa-plus" style="font-size:.75rem;"></i>
                New Ticket
            </a>
        </div>

        <?php if($tickets->count() > 0): ?>
            <div class="space-y-3">
                <?php $__currentLoopData = $tickets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ticket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('support.show', $ticket->ticket_id)); ?>"
                       class="block bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] transition-all"
                       style="text-decoration:none;"
                       onmouseover="this.style.borderColor='rgba(74,108,247,.4)'" onmouseout="this.style.borderColor='#1e1e1e'">
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <span style="font-size:.72rem;font-family:monospace;color:#555;"><?php echo e($ticket->ticket_id); ?></span>
                                    <?php if($ticket->status === 'open'): ?>
                                        <span class="px-2 py-0.5 rounded-full bg-[rgba(245,197,66,.1)] text-ylw" style="font-size:.72rem;font-weight:500;">Open</span>
                                    <?php elseif($ticket->status === 'answered'): ?>
                                        <span class="px-2 py-0.5 rounded-full bg-[rgba(0,212,124,.1)] text-grn" style="font-size:.72rem;font-weight:500;">Answered</span>
                                    <?php else: ?>
                                        <span class="px-2 py-0.5 rounded-full bg-[rgba(85,85,85,.1)] text-[#555]" style="font-size:.72rem;font-weight:500;">Closed</span>
                                    <?php endif; ?>
                                    <?php if($ticket->priority === 'high'): ?>
                                        <span class="px-2 py-0.5 rounded-full bg-[rgba(255,69,96,.1)] text-red2" style="font-size:.72rem;font-weight:500;">High</span>
                                    <?php endif; ?>
                                </div>
                                <h3 style="font-size:.88rem;font-weight:500;color:#fff;" class="truncate">
                                    <?php echo e($ticket->subject); ?>

                                </h3>
                                <?php if($ticket->latestMessage): ?>
                                    <p class="truncate mt-1 text-[#555]" style="font-size:.78rem;">
                                        <?php echo e($ticket->latestMessage->sender_type === 'admin' ? 'Admin: ' : 'You: '); ?><?php echo e(Str::limit($ticket->latestMessage->message, 80)); ?>

                                    </p>
                                <?php endif; ?>
                            </div>
                            <div class="text-right shrink-0">
                                <p style="font-size:.72rem;color:#555;"><?php echo e($ticket->updated_at->diffForHumans()); ?></p>
                                <p style="font-size:.72rem;color:#555;margin-top:2px;"><?php echo e($ticket->messages()->count()); ?> <?php echo e(Str::plural('message', $ticket->messages()->count())); ?></p>
                            </div>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="mt-6">
                <?php echo e($tickets->links()); ?>

            </div>
        <?php else: ?>
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-8 text-center">
                <div style="display:inline-flex;align-items:center;justify-content:center;width:56px;height:56px;border-radius:50%;background:rgba(74,108,247,.1);margin-bottom:16px;">
                    <i class="fa-regular fa-comments" style="font-size:1.3rem;color:#6e8efb;"></i>
                </div>
                <h3 style="font-size:1rem;font-weight:500;color:#fff;margin-bottom:8px;">No Support Tickets</h3>
                <p style="font-size:.82rem;color:#aaa;margin-bottom:16px;">You haven't created any support tickets yet.</p>
                <a href="<?php echo e(route('support.create')); ?>"
                   style="display:inline-flex;align-items:center;gap:6px;padding:10px 18px;border-radius:10px;background:#4a6cf7;color:#fff;font-size:.82rem;font-weight:500;text-decoration:none;">
                    <i class="fa-solid fa-plus" style="font-size:.75rem;"></i>
                    Create Your First Ticket
                </a>
            </div>
        <?php endif; ?>

    </div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\support\index.blade.php ENDPATH**/ ?>