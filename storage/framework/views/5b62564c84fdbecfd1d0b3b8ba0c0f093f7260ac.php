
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
        <?php if($course): ?>
            <a href="<?php echo e(route('user.mycoursedetails', ['id' => $course->id])); ?>" class="inner-back">
                <i class="fa-solid fa-chevron-left"></i>
            </a>
        <?php else: ?>
            <div class="inner-back" onclick="history.back()"><i class="fa-solid fa-chevron-left"></i></div>
        <?php endif; ?>
        <div class="inner-title"><?php echo e($lesson->title); ?></div>
    </div>

    
    <?php if($lesson->description): ?>
        <div class="text-[.82rem] text-[#aaa] mb-[12px] px-[2px]"><?php echo e($lesson->description); ?></div>
    <?php endif; ?>

    
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden mb-[9px]">
        <div class="relative w-full bg-[#000]" style="padding-top: 56.25%;">
            <iframe src="<?php echo e($lesson->video_link); ?>" allowfullscreen
                    class="absolute inset-0 w-full h-full"></iframe>
        </div>
    </div>

    
    <?php if($course): ?>
        <div class="flex items-center gap-[9px]">
            <?php if($previous): ?>
                <a href="<?php echo e(route('user.learning', ['course' => $course->id, 'lesson' => $previous])); ?>"
                   class="flex-1 flex items-center justify-center gap-[8px] py-[13px] rounded-[12px] bg-[#111] border border-[#1e1e1e] text-[#aaa] text-[.88rem] font-medium hover:border-[#2a2a2a] hover:text-white transition-colors">
                    <i class="fa-solid fa-chevron-left text-[.78rem]"></i>
                    Prev
                </a>
            <?php else: ?>
                <button disabled
                    class="flex-1 flex items-center justify-center gap-[8px] py-[13px] rounded-[12px] bg-[#161616] text-[#2a2a2a] text-[.88rem] font-medium cursor-not-allowed">
                    <i class="fa-solid fa-chevron-left text-[.78rem]"></i>
                    Prev
                </button>
            <?php endif; ?>

            <?php if($next): ?>
                <a href="<?php echo e(route('user.learning', ['course' => $course->id, 'lesson' => $next])); ?>"
                   class="flex-1 flex items-center justify-center gap-[8px] py-[13px] rounded-[12px] bg-[#4a6cf7] text-white text-[.88rem] font-medium hover:opacity-[.88] transition-opacity">
                    Next
                    <i class="fa-solid fa-chevron-right text-[.78rem]"></i>
                </a>
            <?php else: ?>
                <button disabled
                    class="flex-1 flex items-center justify-center gap-[8px] py-[13px] rounded-[12px] bg-[#161616] text-[#2a2a2a] text-[.88rem] font-medium cursor-not-allowed">
                    Next
                    <i class="fa-solid fa-chevron-right text-[.78rem]"></i>
                </button>
            <?php endif; ?>
        </div>
    <?php endif; ?>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\membership\watchlesson.blade.php ENDPATH**/ ?>