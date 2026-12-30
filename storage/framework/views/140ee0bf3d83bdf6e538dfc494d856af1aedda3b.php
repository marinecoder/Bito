
<?php $__env->startSection('title', $title); ?>
<?php $__env->startSection('content'); ?>

<div class="inner-page">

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

    
    <div class="inner-hdr">
        <div class="inner-back" onclick="history.back()"><i class="fa-solid fa-chevron-left"></i></div>
        <div class="inner-title"><?php echo e($course->title); ?></div>
    </div>

    
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden mb-[9px]">
        <img src="<?php echo e($course->image && str_starts_with($course->image, 'http') ? $course->image : asset('storage/' . $course->image)); ?>"
             alt="course image" class="w-full h-48 object-cover">
        <div class="p-[15px]">
            <div class="font-sora font-bold text-[1.6rem] text-white mb-[14px]">
                <?php echo e(!$course->amount ? 'Free' : \App\Helpers\CurrencyHelper::formatForUser($course->amount)); ?>

            </div>
            <button type="button" onclick="confirmBuy()"
                class="w-full py-[14px] rounded-[12px] bg-[#4a6cf7] text-white text-[.95rem] font-medium hover:opacity-[.88] transition-opacity">
                Buy Now
            </button>
        </div>
    </div>

    
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
        <div class="grid grid-cols-3 gap-[9px]">
            <div>
                <div class="text-[#444] text-[.68rem] uppercase tracking-[.07em] mb-[4px]">Created By</div>
                <div class="text-white text-[.82rem] font-medium"><?php echo e($settings->site_name); ?></div>
            </div>
            <div>
                <div class="text-[#444] text-[.68rem] uppercase tracking-[.07em] mb-[4px]">Category</div>
                <div class="text-white text-[.82rem] font-medium"><?php echo e($course->category->name ?? '—'); ?></div>
            </div>
            <div>
                <div class="text-[#444] text-[.68rem] uppercase tracking-[.07em] mb-[4px]">Updated</div>
                <div class="text-white text-[.82rem] font-medium"><?php echo e(\Carbon\Carbon::parse($course->updated_at)->format('M d, Y')); ?></div>
            </div>
        </div>
    </div>

    
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
        <div class="text-[.88rem] font-medium text-white mb-[8px]">About Course</div>
        <div class="text-[.82rem] text-[#aaa] leading-relaxed"><?php echo e($course->description); ?></div>
    </div>

    
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden mb-[9px]">
        <div class="px-[15px] py-[12px] border-b border-[#161616]">
            <div class="text-[.88rem] font-medium text-white">Course Lessons</div>
        </div>
        <?php $__empty_1 = true; $__currentLoopData = $lessons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lesson): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="flex items-center justify-between px-[15px] py-[12px] border-b border-[#0d0d0d] last:border-0">
                <div class="flex items-center gap-[12px]">
                    <div class="w-8 h-8 rounded-[8px] bg-[rgba(255,69,96,.1)] flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-play text-[#ff4560] text-[.65rem]"></i>
                    </div>
                    <div>
                        <div class="text-[.82rem] font-medium text-white"><?php echo e($lesson->title); ?></div>
                        <div class="text-[.72rem] text-[#555]"><?php echo e($lesson->description); ?><?php echo e($lesson->length ? ' · ' . $lesson->length : ''); ?></div>
                    </div>
                </div>
                <div>
                    <?php if($lesson->is_preview): ?>
                        <button onclick="openPreview('<?php echo e($lesson->video_link); ?>')"
                            class="px-[10px] py-[5px] rounded-[8px] bg-[rgba(74,108,247,.1)] text-[#6e8efb] text-[.72rem] font-medium hover:bg-[rgba(74,108,247,.2)] transition-colors">
                            Preview
                        </button>
                    <?php else: ?>
                        <i class="fa-solid fa-lock text-[#333] text-[.82rem]"></i>
                    <?php endif; ?>
                </div>
            </div>

            <?php if($loop->iteration == 5 && $loop->remaining > 0): ?>
                <div class="px-[15px] py-[10px] text-[.78rem] text-[#555]">
                    +<?php echo e($loop->remaining); ?> more lesson<?php echo e($loop->remaining > 1 ? 's' : ''); ?>

                </div>
            <?php endif; ?>
            <?php if($loop->iteration == 5) break; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="text-center py-10 px-5 text-[#444]">
                <i class="fa-solid fa-book-open text-[2rem] block mb-[10px] opacity-20"></i>
                <p class="text-[.84rem]">No lessons available.</p>
            </div>
        <?php endif; ?>
    </div>

</div>


<form id="buyForm" action="<?php echo e(route('user.buycourse')); ?>" method="POST" class="hidden">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="course_id" value="<?php echo e($course->id); ?>">
</form>


<div id="previewSheet" class="fixed inset-0 z-[450] hidden">
    <div class="absolute inset-0 bg-[rgba(0,0,0,.72)] backdrop-blur-[4px]" onclick="closePreview()"></div>
    <div class="absolute bottom-0 left-0 right-0 bg-[#0d0d0d] rounded-[22px_22px_0_0]" style="animation: slideUp .32s cubic-bezier(.4,0,.2,1)">
        <div class="flex justify-center pt-[10px] pb-[6px]">
            <div class="w-9 h-1 bg-[#2a2a2a] rounded-[2px]"></div>
        </div>
        <div class="flex items-center justify-between px-[18px] py-[12px] border-b border-[#161616]">
            <div class="text-[.88rem] font-medium text-white">Lesson Preview</div>
            <button onclick="closePreview()"
                class="w-8 h-8 rounded-[8px] bg-[#111] border border-[#1e1e1e] flex items-center justify-center text-[#888] hover:text-white transition-colors">
                <i class="fa-solid fa-xmark text-[.82rem]"></i>
            </button>
        </div>
        <div class="p-[18px]">
            <div class="relative w-full rounded-[12px] overflow-hidden bg-[#000]" style="padding-top: 56.25%;">
                <iframe id="previewIframe" src="" allowfullscreen class="absolute inset-0 w-full h-full"></iframe>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    function confirmBuy() {
        const purchaseText = '<?php echo e(!$course->amount ? \App\Helpers\CurrencyHelper::formatForUser(0) : \App\Helpers\CurrencyHelper::formatForUser($course->amount)); ?> will be deducted from your account balance.';

        if (typeof window.Swal === 'undefined') {
            if (window.confirm('Purchase Course?\n\n' + purchaseText)) {
                document.getElementById('buyForm').submit();
            }
            return;
        }

        Swal.fire({
            title: 'Purchase Course?',
            text: purchaseText,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#4a6cf7',
            cancelButtonColor: '#1e1e1e',
            confirmButtonText: 'Confirm Purchase',
            cancelButtonText: 'Cancel',
            background: '#111',
            color: '#fff'
        }).then((result) => {
            if (result.isConfirmed) document.getElementById('buyForm').submit();
        });
    }

    function openPreview(url) {
        document.getElementById('previewIframe').src = url;
        document.getElementById('previewSheet').classList.remove('hidden');
    }

    function closePreview() {
        document.getElementById('previewIframe').src = '';
        document.getElementById('previewSheet').classList.add('hidden');
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\membership\courseDetails.blade.php ENDPATH**/ ?>