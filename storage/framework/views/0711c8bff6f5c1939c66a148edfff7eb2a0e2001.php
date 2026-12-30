
<?php $__env->startSection('title', $title); ?>
<?php $__env->startSection('content'); ?>

<div class="inner-page">

  
  <div class="inner-hdr">
    <div class="inner-back" onclick="history.back()"><i class="fa-solid fa-chevron-left"></i></div>
    <div class="inner-title">KYC Verification</div>
  </div>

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

  <?php if(Auth::user()->account_verify == 'Under review'): ?>

    
    <div class="bg-[#111] border border-[rgba(245,197,66,.25)] rounded-[13px] p-[22px] text-center">

      <div class="w-[64px] h-[64px] rounded-full bg-[rgba(245,197,66,.08)] border border-[rgba(245,197,66,.2)] flex items-center justify-center mx-auto mb-[14px]">
        <i class="fa-solid fa-clock text-ylw text-[1.4rem]"></i>
      </div>

      <div class="inline-flex items-center gap-[6px] px-[10px] py-[5px] rounded-full bg-[rgba(245,197,66,.08)] border border-[rgba(245,197,66,.2)] text-ylw text-[.72rem] font-medium mb-[14px]">
        <span class="w-[6px] h-[6px] rounded-full bg-ylw" style="animation:sigPulse 1.4s ease-in-out infinite"></span>
        Under Review
      </div>

      <h3 class="font-medium text-[1rem] text-white mb-[8px]">KYC Application Submitted</h3>
      <p class="text-[.82rem] text-[#aaa] mb-[6px] leading-[1.6]">
        Your identity documents have been submitted and are currently being reviewed by our compliance team.
      </p>
      <p class="text-[.78rem] text-[#555] mb-[18px] leading-[1.6]">
        This process typically takes 1–3 business days. You will be notified once verification is complete.
      </p>

      <div class="bg-[#0d0d0d] border border-[#1a1a1a] rounded-[10px] px-[15px] py-[12px] flex items-center justify-between">
        <span class="text-[#444] text-[.81rem]">Status</span>
        <span class="text-ylw text-[.81rem] font-medium flex items-center gap-[6px]">
          <span class="w-[6px] h-[6px] rounded-full bg-ylw" style="animation:sigPulse 1.4s ease-in-out infinite"></span>
          Pending Review
        </span>
      </div>
    </div>

  <?php else: ?>

    
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[22px] text-center">

      <div class="w-[64px] h-[64px] rounded-full bg-[rgba(74,108,247,.08)] border border-[rgba(74,108,247,.2)] flex items-center justify-center mx-auto mb-[14px]">
        <i class="fa-solid fa-id-card text-[#4a6cf7] text-[1.4rem]"></i>
      </div>

      <h3 class="font-medium text-[1rem] text-white mb-[8px]">Identity Verification Required</h3>
      <p class="text-[.82rem] text-[#aaa] mb-[6px] leading-[1.6]">
        To comply with regulations, each participant must complete identity verification (KYC/AML) to prevent fraud.
      </p>
      <p class="text-[.78rem] text-[#555] mb-[20px] leading-[1.6]">
        You have not yet submitted your verification documents. Please complete KYC to unlock all platform features.
      </p>

      <a href="<?php echo e(route('kycform')); ?>"
         class="block w-full py-[14px] rounded-[12px] bg-[#4a6cf7] hover:opacity-[.88] text-white text-[.95rem] font-medium transition-opacity">
        Begin Verification
      </a>
    </div>

  <?php endif; ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\verify.blade.php ENDPATH**/ ?>