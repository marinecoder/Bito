
<?php $__env->startSection('title', $title); ?>
<?php $__env->startSection('content'); ?>

<div class="inner-page">

  
  <div class="inner-hdr">
    <div class="inner-back" onclick="history.back()"><i class="fa-solid fa-chevron-left"></i></div>
    <div class="inner-title">Deposit Funds</div>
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
  <?php if (isset($component)) { $__componentOriginald4c8f106e1e33ab85c5d037c2504e2574c1b0975 = $component; } ?>
<?php $component = $__env->getContainer()->make(App\View\Components\Alert::class, []); ?>
<?php $component->withName('alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald4c8f106e1e33ab85c5d037c2504e2574c1b0975)): ?>
<?php $component = $__componentOriginald4c8f106e1e33ab85c5d037c2504e2574c1b0975; ?>
<?php unset($__componentOriginald4c8f106e1e33ab85c5d037c2504e2574c1b0975); ?>
<?php endif; ?>

  
  <?php echo $__env->make('user.partials.ticker-tape', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

  
  <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] px-[15px] py-[14px] mb-[14px] flex items-center justify-between">
    <div>
      <div class="text-[#444] text-[.68rem] uppercase tracking-[.07em] mb-1 flex items-center gap-[5px]">
        <i class="fa-solid fa-circle-check text-grn"></i> Approved
      </div>
      <div class="font-sora font-bold text-[1.2rem] text-grn"><?php echo \App\Helpers\CurrencyHelper::formatForUser($deposited ?? 0); ?></div>
    </div>
    <div class="text-center">
      <div class="text-[#444] text-[.68rem] uppercase tracking-[.07em] mb-1">
        <i class="fa-solid fa-clock text-ylw"></i> Pending
      </div>
      <div class="font-sora font-bold text-[1.2rem] text-ylw"><?php echo \App\Helpers\CurrencyHelper::formatForUser($depositedPending ?? 0); ?></div>
    </div>
    <div class="text-right">
      <div class="text-[#444] text-[.68rem] uppercase tracking-[.07em] mb-1">Methods</div>
      <div class="font-sora font-bold text-[1.2rem]"><?php echo e($dmethods->count()); ?></div>
    </div>
  </div>

  
  <div class="text-[#444] text-[.7rem] uppercase tracking-[.08em] mb-3 flex items-center gap-2">
    <span>Select a payment method</span>
    <span class="flex-1 h-px bg-[#1e1e1e]"></span>
  </div>

  
  <?php $__empty_1 = true; $__currentLoopData = $dmethods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
  <div x-data="{ open: false }" class="bg-[#111] border border-[#1e1e1e] rounded-[13px] mb-[9px] overflow-hidden transition-colors">

    
    <div class="flex items-center gap-[14px] p-[15px] cursor-pointer" @click="open = !open">
      <div class="w-[44px] h-[44px] rounded-[12px] flex items-center justify-center text-[1.1rem] flex-shrink-0 bg-[#1a1a1a] overflow-hidden">
        <?php if($method->img_url): ?>
          <img src="<?php echo e(asset($method->img_url)); ?>" alt="<?php echo e($method->name); ?>" class="w-full h-full object-contain p-1" loading="lazy">
        <?php else: ?>
          <i class="fa-solid fa-wallet text-blue2"></i>
        <?php endif; ?>
      </div>
      <div class="flex-1 min-w-0">
        <div class="font-medium text-[.9rem]"><?php echo e($method->name); ?></div>
        <div class="text-[#444] text-[.72rem] mt-0.5">Tap to enter amount &amp; continue</div>
      </div>
      <div class="flex items-center gap-[10px] flex-shrink-0">
        <span class="text-[.67rem] px-[8px] py-[3px] rounded-[5px] bg-[rgba(0,212,124,.1)] text-grn border border-[rgba(0,212,124,.2)] font-medium">Active</span>
        <i class="fa-solid fa-chevron-down text-[#333] text-[.65rem] transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
      </div>
    </div>

    
    <div x-show="open" x-transition.opacity class="border-t border-[#1e1e1e] p-[15px]">
      <form method="POST" action="<?php echo e(route('newdeposit')); ?>">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="payment_method" value="<?php echo e($method->name); ?>">

        
        <div class="bg-[#0d0d0d] border border-[#1e1e1e] rounded-[14px] px-[16px] py-[15px] mb-[10px] focus-within:border-[rgba(74,108,247,.4)] transition-colors">
          <div class="flex justify-between mb-[10px]">
            <span class="text-[#444] text-[.7rem] uppercase tracking-[.07em]">Amount</span>
            <span class="text-[#444] text-[.72rem]">Bal: <span class="text-blue2 font-medium"><?php echo \App\Helpers\CurrencyHelper::formatForUser(Auth::user()->account_bal ?? 0); ?></span></span>
          </div>
          <div class="flex items-center gap-2">
            <span class="font-sora text-[1.6rem] font-light text-[#333]"><?php echo \App\Helpers\CurrencyHelper::getUserSymbol(); ?></span>
            <input type="number" name="amount" step="0.01" min="1" placeholder="0.00" required
              id="amt-<?php echo e($method->id); ?>"
              class="flex-1 bg-transparent border-none outline-none font-sora text-[1.6rem] font-light text-white min-w-0">
          </div>
        </div>

        
        <div class="flex gap-[6px] mb-[13px]">
          <?php $userRate = \App\Helpers\CurrencyHelper::getUserRate(); ?>
          <?php $__currentLoopData = [100, 250, 500, 1000]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $preset): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $presetConverted = round($preset * $userRate, 2); ?>
            <button type="button"
              onclick="document.getElementById('amt-<?php echo e($method->id); ?>').value='<?php echo e($presetConverted); ?>'"
              class="flex-1 py-[7px] bg-[#1a1a1a] border border-[#222] rounded-[8px] text-[#666] text-[.75rem] cursor-pointer hover:border-[#333] hover:text-[#ccc] transition-all">
              <?php echo \App\Helpers\CurrencyHelper::formatForUser($preset); ?>
            </button>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <button type="submit"
          class="w-full py-[14px] rounded-[12px] border-none bg-[#4a6cf7] text-white font-medium text-[.9rem] cursor-pointer flex items-center justify-center gap-2 hover:opacity-90 transition-opacity">
          <i class="fa-solid fa-arrow-right"></i> Continue to Payment
        </button>
      </form>
    </div>

  </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
  <div class="text-center py-12 px-5 text-[#444]">
    <i class="fa-solid fa-money-bill-transfer text-[2rem] block mb-[10px] opacity-20"></i>
    <p class="text-[.84rem]">No deposit methods available right now.</p>
  </div>
  <?php endif; ?>

  
  <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mt-[6px]">
    <div class="flex items-start gap-[9px] bg-[rgba(245,197,66,.04)] border border-[rgba(245,197,66,.12)] rounded-[9px] p-[10px] mb-[14px]">
      <i class="fa-solid fa-triangle-exclamation text-ylw text-[.8rem] flex-shrink-0 mt-0.5"></i>
      <span class="text-[.74rem] text-[#777] leading-[1.55]">
        Once payment is made, send your proof to
        <a href="mailto:<?php echo e($settings->contact_email ?? ''); ?>" class="text-blue2 no-underline"><?php echo e($settings->contact_email ?? 'support'); ?></a>.
        You will receive payment details via support email.
      </span>
    </div>
    <a href="mailto:<?php echo e($settings->contact_email ?? ''); ?>"
      class="w-full py-[13px] rounded-[12px] border border-[#222] text-[#555] font-medium text-[.88rem] cursor-pointer flex items-center justify-center gap-2 hover:border-[#333] hover:text-[#ccc] transition-colors no-underline">
      <i class="fa-solid fa-envelope"></i> Contact Support
    </a>
  </div>

  
  <?php if($deposits && $deposits->count()): ?>
  <div class="mt-6">
    <div class="text-[#444] text-[.7rem] uppercase tracking-[.08em] mb-3 flex items-center gap-2">
      <span>Recent Deposits</span>
      <span class="flex-1 h-px bg-[#1e1e1e]"></span>
    </div>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
      <?php $__currentLoopData = $deposits->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dep): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php
        $isOk  = $dep->status === 'Processed';
        $isDn  = $dep->status === 'Declined';
        $sCls  = $isOk ? 'text-grn' : ($isDn ? 'text-red2' : 'text-ylw');
      ?>
      <div class="flex items-center justify-between px-[15px] py-[12px] <?php echo e(!$loop->last ? 'border-b border-[#1e1e1e]' : ''); ?>">
        <div class="flex items-center gap-[10px]">
          <div class="w-[32px] h-[32px] rounded-[8px] bg-[rgba(74,108,247,.08)] flex items-center justify-center text-[.65rem] font-bold text-blue2 flex-shrink-0">
            <i class="fa-solid fa-arrow-down"></i>
          </div>
          <div>
            <div class="font-medium text-[.84rem]"><?php echo e($dep->payment_mode); ?></div>
            <div class="text-[#444] text-[.68rem] mt-0.5"><?php echo e($dep->created_at->format('M d, Y')); ?></div>
          </div>
        </div>
        <div class="text-right">
          <div class="font-medium text-[.84rem]"><?php echo \App\Helpers\CurrencyHelper::formatForUser($dep->amount); ?></div>
          <div class="text-[.68rem] font-medium mt-0.5 <?php echo e($sCls); ?>"><?php echo e($dep->status); ?></div>
        </div>
      </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  </div>
  <?php endif; ?>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\deposits.blade.php ENDPATH**/ ?>