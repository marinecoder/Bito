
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
        <a href="<?php echo e(route('user.mycourses')); ?>" class="inner-back"><i class="fa-solid fa-chevron-left"></i></a>
        <div class="inner-title"><?php echo e($course->title); ?></div>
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
                <div class="text-[#444] text-[.68rem] uppercase tracking-[.07em] mb-[4px]">Purchased</div>
                <div class="text-white text-[.82rem] font-medium"><?php echo e(\Carbon\Carbon::parse($course->pivot->created_at ?? $course->created_at)->format('M d, Y')); ?></div>
            </div>
        </div>
    </div>

    
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
        <div class="px-[15px] py-[12px] border-b border-[#161616]">
            <div class="text-[.88rem] font-medium text-white">Course Lessons</div>
        </div>
        <?php $__empty_1 = true; $__currentLoopData = $lessons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lesson): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="flex items-center justify-between px-[15px] py-[12px] border-b border-[#0d0d0d] last:border-0 hover:bg-[#161616] transition-colors">
                <div class="flex items-center gap-[12px]">
                    <div class="w-8 h-8 rounded-[8px] bg-[rgba(255,69,96,.1)] flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-play text-[#ff4560] text-[.65rem]"></i>
                    </div>
                    <div>
                        <div class="text-[.82rem] font-medium text-white"><?php echo e($lesson->title); ?></div>
                        <div class="text-[.72rem] text-[#555]"><?php echo e($lesson->description); ?><?php echo e($lesson->length ? ' · ' . $lesson->length : ''); ?></div>
                    </div>
                </div>
                <a href="<?php echo e(route('user.learning', ['lesson' => $lesson->id, 'course' => $course->id])); ?>"
                   class="px-[10px] py-[5px] rounded-[8px] bg-[rgba(74,108,247,.1)] text-[#6e8efb] text-[.72rem] font-medium hover:bg-[rgba(74,108,247,.2)] transition-colors">
                    Watch
                </a>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="text-center py-10 px-5 text-[#444]">
                <i class="fa-solid fa-book-open text-[2rem] block mb-[10px] opacity-20"></i>
                <p class="text-[.84rem]">No lessons available.</p>
            </div>
        <?php endif; ?>
    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\membership\mycourse-details.blade.php ENDPATH**/ ?>