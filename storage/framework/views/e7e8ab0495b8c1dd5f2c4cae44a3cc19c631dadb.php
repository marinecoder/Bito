
<?php $__env->startSection('title', $title); ?>
<?php $__env->startSection('content'); ?>

<div class="inner-page">

  
  <div class="inner-hdr">
    <div class="inner-back" onclick="history.back()"><i class="fa-solid fa-chevron-left"></i></div>
    <div class="inner-title">ID Verification</div>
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

      <div class="bg-[#0d0d0d] border border-[#1a1a1a] rounded-[10px] px-[15px] py-[12px] flex items-center justify-between mb-[18px]">
        <span class="text-[#444] text-[.81rem]">Status</span>
        <span class="text-ylw text-[.81rem] font-medium flex items-center gap-[6px]">
          <span class="w-[6px] h-[6px] rounded-full bg-ylw" style="animation:sigPulse 1.4s ease-in-out infinite"></span>
          Pending Review
        </span>
      </div>

      <a href="<?php echo e(route('account.verify')); ?>" class="text-[.81rem] text-[#6e8efb] hover:opacity-[.8] transition-opacity">
        &larr; Back to verification overview
      </a>
    </div>

  <?php else: ?>

    
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">

      
      <div class="px-[15px] py-[14px] border-b border-[#161616] flex items-center gap-[11px]">
        <div class="w-[38px] h-[38px] rounded-[10px] bg-[#1a1a1a] flex items-center justify-center flex-shrink-0">
          <i class="fa-solid fa-shield-halved text-[#4a6cf7] text-[.95rem]"></i>
        </div>
        <div>
          <div class="text-white text-[.92rem] font-medium">Begin ID Verification</div>
          <div class="text-[#444] text-[.72rem] mt-[2px]">Complete KYC to unlock all platform features</div>
        </div>
      </div>

      <form action="<?php echo e(route('kycsubmit')); ?>" method="POST" enctype="multipart/form-data" class="p-[15px] space-y-[18px]">
        <?php echo csrf_field(); ?>

        
        <div>
          <div class="text-[#444] text-[.68rem] uppercase tracking-[.07em] mb-[10px]">Document Type</div>
          <div x-data="{ docType: 'Int\'l Passport' }" class="flex flex-wrap gap-[8px]">
            <label @click="docType = 'Int\'l Passport'"
                   :class="docType === 'Int\'l Passport' ? 'border-[#4a6cf7] bg-[rgba(74,108,247,.08)] text-white' : 'border-[#1e1e1e] bg-[#111] text-[#444] hover:border-[#2a2a2a] hover:text-[#aaa]'"
                   class="flex items-center gap-[7px] px-[13px] py-[9px] rounded-[10px] border cursor-pointer transition-all text-[.82rem] font-medium">
              <i class="fa-solid fa-passport text-[.8rem]"></i>
              <input type="radio" name="document_type" value="Int'l Passport" class="sr-only" checked>
              Int'l Passport
            </label>
            <label @click="docType = 'National ID'"
                   :class="docType === 'National ID' ? 'border-[#4a6cf7] bg-[rgba(74,108,247,.08)] text-white' : 'border-[#1e1e1e] bg-[#111] text-[#444] hover:border-[#2a2a2a] hover:text-[#aaa]'"
                   class="flex items-center gap-[7px] px-[13px] py-[9px] rounded-[10px] border cursor-pointer transition-all text-[.82rem] font-medium">
              <i class="fa-solid fa-id-card text-[.8rem]"></i>
              <input type="radio" name="document_type" value="National ID" class="sr-only">
              National ID
            </label>
            <label @click="docType = 'Drivers License'"
                   :class="docType === 'Drivers License' ? 'border-[#4a6cf7] bg-[rgba(74,108,247,.08)] text-white' : 'border-[#1e1e1e] bg-[#111] text-[#444] hover:border-[#2a2a2a] hover:text-[#aaa]'"
                   class="flex items-center gap-[7px] px-[13px] py-[9px] rounded-[10px] border cursor-pointer transition-all text-[.82rem] font-medium">
              <i class="fa-solid fa-car text-[.8rem]"></i>
              <input type="radio" name="document_type" value="Drivers License" class="sr-only">
              Driver's License
            </label>
          </div>
        </div>

        
        <div class="bg-[rgba(245,197,66,.04)] border border-[rgba(245,197,66,.12)] rounded-[9px] px-[12px] py-[10px]">
          <div class="flex items-center gap-[6px] mb-[8px]">
            <i class="fa-solid fa-triangle-exclamation text-ylw text-[.78rem]"></i>
            <span class="text-ylw text-[.78rem] font-medium">Document Requirements</span>
          </div>
          <ul class="space-y-[5px] text-[.74rem] text-[#777] leading-[1.55]">
            <li class="flex items-center gap-[7px]">
              <i class="fa-solid fa-check text-grn text-[.65rem] flex-shrink-0"></i>
              Chosen credential must not have expired.
            </li>
            <li class="flex items-center gap-[7px]">
              <i class="fa-solid fa-check text-grn text-[.65rem] flex-shrink-0"></i>
              Document should be in good condition and clearly visible.
            </li>
            <li class="flex items-center gap-[7px]">
              <i class="fa-solid fa-check text-grn text-[.65rem] flex-shrink-0"></i>
              Make sure there is no light glare on the document.
            </li>
          </ul>
        </div>

        
        <div>
          <div class="text-[#444] text-[.68rem] uppercase tracking-[.07em] mb-[8px]">
            Front Side <span class="text-red2 normal-case tracking-normal">*</span>
          </div>
          <label class="flex items-center gap-[12px] bg-[#0d0d0d] border border-dashed border-[#2a2a2a] hover:border-[#4a6cf7] rounded-[10px] p-[14px] cursor-pointer transition-colors group">
            <div class="w-[38px] h-[38px] rounded-[10px] bg-[#1a1a1a] flex items-center justify-center flex-shrink-0 group-hover:bg-[rgba(74,108,247,.08)] transition-colors">
              <i class="fa-solid fa-arrow-up-from-bracket text-[#444] group-hover:text-[#4a6cf7] text-[.9rem] transition-colors"></i>
            </div>
            <div class="flex-1 min-w-0">
              <div class="text-[.82rem] text-[#aaa]">Upload front side</div>
              <div class="text-[.72rem] text-[#444] mt-[2px]">JPG, PNG or PDF — max 5MB</div>
            </div>
            <input type="file" name="frontimg" required accept="image/*,.pdf" class="sr-only">
          </label>
        </div>

        
        <div>
          <div class="text-[#444] text-[.68rem] uppercase tracking-[.07em] mb-[8px]">
            Back Side <span class="text-red2 normal-case tracking-normal">*</span>
          </div>
          <label class="flex items-center gap-[12px] bg-[#0d0d0d] border border-dashed border-[#2a2a2a] hover:border-[#4a6cf7] rounded-[10px] p-[14px] cursor-pointer transition-colors group">
            <div class="w-[38px] h-[38px] rounded-[10px] bg-[#1a1a1a] flex items-center justify-center flex-shrink-0 group-hover:bg-[rgba(74,108,247,.08)] transition-colors">
              <i class="fa-solid fa-arrow-up-from-bracket text-[#444] group-hover:text-[#4a6cf7] text-[.9rem] transition-colors"></i>
            </div>
            <div class="flex-1 min-w-0">
              <div class="text-[.82rem] text-[#aaa]">Upload back side</div>
              <div class="text-[.72rem] text-[#444] mt-[2px]">JPG, PNG or PDF — max 5MB</div>
            </div>
            <input type="file" name="backimg" required accept="image/*,.pdf" class="sr-only">
          </label>
        </div>

        
        <label class="flex items-start gap-[10px] cursor-pointer group">
          <input type="checkbox" id="kycAgree" required
                 class="mt-[2px] w-[16px] h-[16px] rounded-[4px] border border-[#2a2a2a] bg-[#1a1a1a] text-[#4a6cf7] focus:ring-[#4a6cf7] flex-shrink-0 cursor-pointer">
          <span class="text-[.82rem] text-[#555] leading-[1.55] group-hover:text-[#aaa] transition-colors">
            All information I have entered is correct and I consent to the verification process.
          </span>
        </label>

        
        <button type="submit"
                class="w-full py-[14px] rounded-[12px] bg-[#4a6cf7] hover:opacity-[.88] text-white text-[.95rem] font-medium transition-opacity">
          Submit Application
        </button>

      </form>
    </div>

  <?php endif; ?>

</div>

<script>
  // Show filename on file input change
  document.querySelectorAll('input[type="file"]').forEach(input => {
    input.addEventListener('change', function () {
      const label = this.closest('label');
      const nameEl = label ? label.querySelector('.text-\\[.82rem\\]') : null;
      if (nameEl && this.files.length) nameEl.textContent = this.files[0].name;
    });
  });
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\verification.blade.php ENDPATH**/ ?>