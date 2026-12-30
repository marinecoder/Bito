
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
        <div class="inner-title">Your Courses</div>
    </div>

    
    <?php $__empty_1 = true; $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden mb-[9px] hover:border-[#2a2a2a] transition-colors">
            <img src="<?php echo e($course->image && str_starts_with($course->image, 'http') ? $course->image : asset('storage/' . $course->image)); ?>"
                 alt="course image" class="w-full h-40 object-cover">
            <div class="p-[15px]">
                <div class="text-[.88rem] font-medium text-white mb-[8px]"><?php echo e($course->title); ?></div>
                <div class="flex items-center gap-[6px] text-[#555] text-[.72rem] mb-[12px]">
                    <i class="fa-solid fa-book-open text-[.72rem]"></i>
                    <span><?php echo e($course->lessons->count()); ?> <?php echo e($course->lessons->count() === 1 ? 'Lesson' : 'Lessons'); ?></span>
                </div>
                <a href="<?php echo e(route('user.mycoursedetails', $course->id)); ?>"
                   class="w-full block text-center py-[13px] rounded-[12px] bg-[#4a6cf7] text-white text-[.88rem] font-medium hover:opacity-[.88] transition-opacity">
                    Watch Course
                </a>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-center py-10 px-5 text-[#444]">
                <i class="fa-solid fa-graduation-cap text-[2rem] block mb-[10px] opacity-20"></i>
                <p class="text-[.84rem] mb-[14px]">You haven't purchased any courses yet.</p>
                <a href="<?php echo e(route('user.courses')); ?>"
                   class="inline-block px-[20px] py-[10px] rounded-[12px] bg-[#4a6cf7] text-white text-[.88rem] font-medium hover:opacity-[.88] transition-opacity">
                    Browse Courses
                </a>
            </div>
        </div>
    <?php endif; ?>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\membership\my-course.blade.php ENDPATH**/ ?>