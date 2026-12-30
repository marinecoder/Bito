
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

        <div class="inner-hdr">
            <a href="<?php echo e(route('support')); ?>" class="inner-back"><i class="fa-solid fa-chevron-left"></i></a>
            <div>
                <div class="inner-title"><?php echo e($ticket->subject); ?></div>
                <p style="font-size:.78rem;color:#555;margin-top:2px;">Ticket <?php echo e($ticket->ticket_id); ?></p>
            </div>
        </div>

        <div class="max-w-3xl mx-auto">

            
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[13px] mb-4 flex flex-wrap items-center gap-4" style="font-size:.82rem;">
                <div>
                    <span class="text-[#555]">Status:</span>
                    <?php if($ticket->status === 'open'): ?>
                        <span class="px-2 py-0.5 rounded-full bg-[rgba(245,197,66,.1)] text-ylw ml-1" style="font-size:.72rem;font-weight:500;">Open</span>
                    <?php elseif($ticket->status === 'answered'): ?>
                        <span class="px-2 py-0.5 rounded-full bg-[rgba(0,212,124,.1)] text-grn ml-1" style="font-size:.72rem;font-weight:500;">Answered</span>
                    <?php else: ?>
                        <span class="px-2 py-0.5 rounded-full bg-[rgba(85,85,85,.1)] text-[#555] ml-1" style="font-size:.72rem;font-weight:500;">Closed</span>
                    <?php endif; ?>
                </div>
                <div>
                    <span class="text-[#555]">Priority:</span>
                    <span class="text-white font-medium ml-1 capitalize"><?php echo e($ticket->priority); ?></span>
                </div>
                <div>
                    <span class="text-[#555]">Created:</span>
                    <span class="text-white ml-1"><?php echo e($ticket->created_at->format('M d, Y h:i A')); ?></span>
                </div>
            </div>

            
            <div class="space-y-4 mb-6">
                <?php $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $msg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex <?php echo e($msg->sender_type === 'user' ? 'justify-end' : 'justify-start'); ?>">
                        <div class="max-w-[80%] rounded-[13px] p-[13px] border <?php echo e($msg->sender_type === 'user' ? 'bg-[rgba(74,108,247,.07)] border-[rgba(74,108,247,.2)]' : 'bg-[#111] border-[#1e1e1e]'); ?>">
                            <div class="flex items-center gap-2 mb-2">
                                <?php if($msg->sender_type === 'admin'): ?>
                                    <div style="width:24px;height:24px;border-radius:50%;background:rgba(0,212,124,.12);display:flex;align-items:center;justify-content:center;">
                                        <i class="fa-solid fa-shield-halved" style="font-size:.6rem;color:#00d47c;"></i>
                                    </div>
                                    <span style="font-size:.72rem;font-weight:600;color:#00d47c;">Support Team</span>
                                <?php else: ?>
                                    <div style="width:24px;height:24px;border-radius:50%;background:rgba(74,108,247,.15);display:flex;align-items:center;justify-content:center;">
                                        <i class="fa-solid fa-user" style="font-size:.6rem;color:#6e8efb;"></i>
                                    </div>
                                    <span style="font-size:.72rem;font-weight:600;color:#6e8efb;">You</span>
                                <?php endif; ?>
                                <span style="font-size:.72rem;color:#555;"><?php echo e($msg->created_at->format('M d, Y h:i A')); ?></span>
                            </div>
                            <p style="font-size:.82rem;color:#fff;white-space:pre-wrap;"><?php echo e($msg->message); ?></p>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            
            <?php if($ticket->status !== 'closed'): ?>
                <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                    <p style="font-size:.72rem;font-weight:500;color:#444;text-transform:uppercase;letter-spacing:.07em;margin-bottom:10px;">Reply</p>
                    <form method="POST" action="<?php echo e(route('support.reply', $ticket->ticket_id)); ?>" class="space-y-4">
                        <?php echo csrf_field(); ?>
                        <textarea name="message" rows="4" required minlength="5"
                                  style="background:#111;border:1px solid #1e1e1e;border-radius:10px;padding:13px 15px;color:#fff;font-size:.88rem;width:100%;outline:none;resize:vertical;"
                                  onfocus="this.style.borderColor='#2a2a2a'" onblur="this.style.borderColor='#1e1e1e'"
                                  placeholder="Type your reply..."></textarea>
                        <?php $__errorArgs = ['message'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p style="font-size:.72rem;color:#ff4560;margin-top:4px;"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <div class="flex justify-end">
                            <button type="submit"
                                    style="padding:10px 24px;border-radius:10px;background:#4a6cf7;color:#fff;font-size:.88rem;font-weight:500;border:none;cursor:pointer;"
                                    onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">
                                Send Reply
                            </button>
                        </div>
                    </form>
                </div>
            <?php else: ?>
                <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-5 text-center">
                    <p style="font-size:.82rem;color:#555;">This ticket has been closed. If you need further assistance, please create a new ticket.</p>
                </div>
            <?php endif; ?>

        </div>

    </div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\support\show.blade.php ENDPATH**/ ?>