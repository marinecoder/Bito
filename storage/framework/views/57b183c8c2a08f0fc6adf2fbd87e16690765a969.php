
<?php $__env->startSection('title', $title ?? 'Verify Email Address'); ?>
<?php $__env->startSection('content'); ?>

<div class="inner-page">

  
  <div class="inner-hdr">
    <div class="inner-back" onclick="history.back()"><i class="fa-solid fa-chevron-left"></i></div>
    <div class="inner-title">Email Verification</div>
  </div>

  
  <?php if(session('status') == 'verification-link-sent' || session('status') || session('message')): ?>
    <div class="flex items-start gap-[10px] rounded-[9px] px-[12px] py-[10px] mb-[9px]"
         style="background:rgba(0,212,124,.08);border:1px solid rgba(0,212,124,.2);">
      <i class="fa-solid fa-circle-check mt-[2px] flex-shrink-0 text-grn text-[.82rem]"></i>
      <p class="flex-1 text-grn text-[.82rem] leading-[1.55]">
        <?php echo e(session('message') ?? 'A new verification link has been sent to your email address.'); ?>

      </p>
    </div>
  <?php endif; ?>

  
  <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[22px] text-center">

    <div class="w-[64px] h-[64px] rounded-full bg-[rgba(74,108,247,.08)] border border-[rgba(74,108,247,.2)] flex items-center justify-center mx-auto mb-[14px]">
      <i class="fa-solid fa-envelope text-[#4a6cf7] text-[1.4rem]"></i>
    </div>

    <h3 class="font-medium text-[1rem] text-white mb-[8px]">Verify Your Email Address</h3>
    <p class="text-[.82rem] text-[#aaa] mb-[6px] leading-[1.6]">
      We sent a verification link to your email address.
    </p>
    <p class="text-[.78rem] text-[#555] mb-[22px] leading-[1.6]">
      Please check your inbox and click the link to verify your account. If you didn't receive it, you can request a new one below.
    </p>

    
    <form method="POST" action="<?php echo e(route('verification.send')); ?>" class="mb-[14px]">
      <?php echo csrf_field(); ?>
      <button type="submit"
              class="w-full py-[14px] rounded-[12px] bg-[#4a6cf7] hover:opacity-[.88] text-white text-[.95rem] font-medium transition-opacity">
        Resend Verification Email
      </button>
    </form>

    
    <form method="POST" action="<?php echo e(route('logout')); ?>">
      <?php echo csrf_field(); ?>
      <button type="submit"
              class="w-full py-[14px] rounded-[12px] bg-transparent border border-[#222] hover:border-[#2a2a2a] text-[#555] hover:text-[#aaa] text-[.88rem] font-medium transition-colors">
        Log Out
      </button>
    </form>

  </div>

  
  <div class="bg-[rgba(245,197,66,.04)] border border-[rgba(245,197,66,.12)] rounded-[9px] px-[12px] py-[10px] mt-[14px]">
    <div class="flex items-start gap-[8px]">
      <i class="fa-solid fa-triangle-exclamation text-ylw text-[.78rem] mt-[2px] flex-shrink-0"></i>
      <p class="text-[.74rem] text-[#777] leading-[1.55]">
        Check your spam or junk folder if you don't see the email in your inbox within a few minutes.
      </p>
    </div>
  </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\verify-email.blade.php ENDPATH**/ ?>