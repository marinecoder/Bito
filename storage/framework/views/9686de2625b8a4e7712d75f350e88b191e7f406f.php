
<?php $__env->startSection('title', $title ?? 'Convert'); ?>
<?php $__env->startSection('content'); ?>

<?php
    $userId     = Auth::id();
    $usdBal     = Auth::user()->account_bal ?? 0;
    $feeVal     = $fee ?? 1.0;
    $gasFeeVal  = $gasFee ?? 0;

    $iconMap = [
        'BTC'  => ['fa-brands fa-bitcoin',          'linear-gradient(135deg,#f7931a,#e8820c)', '#fff'],
        'ETH'  => ['fa-brands fa-ethereum',          'linear-gradient(135deg,#627eea,#4a5fc7)', '#fff'],
        'SOL'  => ['fa-solid fa-bars-staggered',     'linear-gradient(135deg,#9945ff,#7733dd)', '#fff'],
        'XRP'  => ['fa-solid fa-droplet',            'linear-gradient(135deg,#00aae4,#0077b6)', '#fff'],
        'BNB'  => ['fa-solid fa-cubes',              'linear-gradient(135deg,#f0b90b,#c19407)', '#fff'],
        'USDT' => ['fa-solid fa-dollar-sign',        'linear-gradient(135deg,#26a17b,#1a8060)', '#fff'],
        'USDC' => ['fa-solid fa-dollar-sign',        'linear-gradient(135deg,#2775ca,#1c5ea7)', '#fff'],
        'LTC'  => ['fa-solid fa-litecoin-sign',      'linear-gradient(135deg,#a0a0a0,#6e6e6e)', '#fff'],
        'ADA'  => ['fa-solid fa-a',                  'linear-gradient(135deg,#0d1e4f,#1a3a7a)', '#fff'],
        'DOT'  => ['fa-solid fa-circle-dot',         'linear-gradient(135deg,#e6007a,#b00060)', '#fff'],
        'LINK' => ['fa-solid fa-link',               'linear-gradient(135deg,#2a5ada,#1a44c0)', '#fff'],
        'BCH'  => ['fa-solid fa-b',                  'linear-gradient(135deg,#0ac18e,#07906b)', '#fff'],
        'XLM'  => ['fa-solid fa-star',               'linear-gradient(135deg,#14b6e7,#0d8aae)', '#fff'],
        'AAVE' => ['fa-solid fa-ghost',              'linear-gradient(135deg,#b6509e,#8e3a7c)', '#fff'],
    ];
    $getIcon = function($sym) use ($iconMap) {
        $s = strtoupper($sym);
        return $iconMap[$s] ?? ['fa-solid fa-circle-dollar-to-slot', 'linear-gradient(135deg,#4a6cf7,#6e8efb)', '#fff'];
    };
?>

<div class="inner-page">

  
  <div class="inner-hdr">
    <div class="inner-back" onclick="history.back()"><i class="fa-solid fa-chevron-left"></i></div>
    <div class="inner-title">Convert</div>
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

  
  <div class="flex gap-[9px] overflow-x-auto mb-4 pb-1" style="scrollbar-width:none">
    
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] flex-shrink-0 min-w-[140px]">
      <div class="flex items-center gap-[8px] mb-[9px]">
        <div class="w-[34px] h-[34px] rounded-full flex items-center justify-center flex-shrink-0" style="background:linear-gradient(135deg,#4a6cf7,#6e8efb)">
          <i class="fa-solid fa-dollar-sign text-white text-[.8rem]"></i>
        </div>
        <span class="text-[#444] text-[.68rem] uppercase tracking-[.07em]">USD</span>
      </div>
      <div class="font-sora font-bold text-[1.1rem] text-blue2">$<?php echo e(number_format($usdBal, 2)); ?></div>
      <div class="text-[#444] text-[.68rem] mt-[3px]">Account Balance</div>
    </div>

    
    <?php $__currentLoopData = $balances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php if($bal->balance > 0 && $bal->asset): ?>
        <?php [$ic, $ibg, $icol] = $getIcon($bal->asset->symbol); ?>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] flex-shrink-0 min-w-[140px]">
          <div class="flex items-center gap-[8px] mb-[9px]">
            <div class="w-[34px] h-[34px] rounded-full flex items-center justify-center flex-shrink-0 overflow-hidden" style="background:<?php echo e($ibg); ?>">
              <?php if($bal->asset->logo_url): ?>
                <img src="<?php echo e($bal->asset->logo_url); ?>" class="w-full h-full object-cover" loading="lazy" onerror="this.outerHTML='<i class=\'<?php echo e($ic); ?>\' style=\'color:<?php echo e($icol); ?>\'></i>'" />
              <?php else: ?>
                <i class="<?php echo e($ic); ?>" style="color:<?php echo e($icol); ?>;font-size:.85rem"></i>
              <?php endif; ?>
            </div>
            <span class="text-[#444] text-[.68rem] uppercase tracking-[.07em]"><?php echo e($bal->asset->symbol); ?></span>
          </div>
          <div class="font-sora font-bold text-[1.1rem] text-white"><?php echo e(number_format($bal->balance, 6)); ?></div>
          <?php if($bal->asset->price > 0): ?>
            <div class="text-[#444] text-[.68rem] mt-[3px]">≈ $<?php echo e(number_format($bal->balance * $bal->asset->price, 2)); ?></div>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>

  
  <div class="bg-[#111] border border-[#1e1e1e] rounded-[14px] p-[18px] mb-[9px]" x-data="convertApp()">

    
    <div class="mb-[14px]">
      <div class="text-[#444] text-[.68rem] uppercase tracking-[.07em] mb-[8px]">From</div>
      <div class="flex items-center gap-[14px] p-[14px] bg-[#0d0d0d] border border-[#1e1e1e] rounded-[13px] cursor-pointer hover:border-[#2a2a2a] transition-colors"
           @click="openFromSheet()">
        <div class="w-[44px] h-[44px] rounded-[12px] flex items-center justify-center flex-shrink-0 overflow-hidden"
             :style="'background:' + fromIconBg">
          <template x-if="fromLogoUrl">
            <img :src="fromLogoUrl" class="w-full h-full object-cover" />
          </template>
          <template x-if="!fromLogoUrl">
            <i :class="fromIcon" :style="'color:' + fromIconColor + ';font-size:.9rem'"></i>
          </template>
        </div>
        <div class="flex-1">
          <div class="font-medium text-[.95rem]" x-text="fromSymbol"></div>
          <div class="text-[#444] text-[.72rem] mt-[2px]" x-text="'Available: ' + fromBalFmt"></div>
        </div>
        <i class="fa-solid fa-chevron-down text-[#444] text-[.75rem]"></i>
      </div>
    </div>

    
    <div class="mb-[14px]">
      <div class="text-[#444] text-[.68rem] uppercase tracking-[.07em] mb-[8px]">Amount</div>
      <div class="bg-[#0d0d0d] border border-[#1e1e1e] rounded-[14px] p-[15px] transition-colors"
           :class="{'border-[rgba(74,108,247,.4)]': amountFocused}">
        <div class="flex items-center gap-[10px]">
          <span class="font-sora text-[1.4rem] font-light text-[#333]" x-text="fromSymbol === 'USD' ? '$' : fromSymbol"></span>
          <input type="number" step="any" min="0" placeholder="0.00"
                 class="flex-1 bg-transparent outline-none font-sora text-[1.4rem] font-light text-white placeholder-[#2a2a2a] w-0"
                 x-model="amount"
                 @focus="amountFocused = true"
                 @blur="amountFocused = false"
                 @input="debouncePrice()" />
          <button type="button"
                  class="bg-[#1a1a1a] border border-[#222] rounded-[8px] px-[10px] py-[5px] text-[.72rem] text-[#666] hover:border-[#333] hover:text-[#ccc] transition-colors flex-shrink-0"
                  @click="setMax()">MAX</button>
        </div>
      </div>
    </div>

    
    <div class="mb-[14px]" x-show="amount > 0 && feeAmt > 0">
      <div class="flex items-start gap-[8px] p-[10px] rounded-[9px]" style="background:rgba(245,197,66,.04);border:1px solid rgba(245,197,66,.12)">
        <i class="fa-solid fa-circle-info mt-[1px] flex-shrink-0" style="color:#f5c542;font-size:.8rem"></i>
        <span class="text-[.74rem] leading-[1.55]" style="color:#777">
          Fee: <strong style="color:#f5c542" x-text="feeAmt + ' ' + fromSymbol"></strong>
          (<span x-text="<?php echo e($feeVal); ?>"></span>% conversion fee)
        </span>
      </div>
    </div>

    
    <div class="flex justify-center mb-[14px]">
      <div class="w-[36px] h-[36px] rounded-full bg-[#1a1a1a] border border-[#1e1e1e] flex items-center justify-center cursor-pointer hover:border-[#2a2a2a] transition-colors"
           @click="swapAssets()">
        <i class="fa-solid fa-arrow-down text-[#444] text-[.8rem]"></i>
      </div>
    </div>

    
    <div class="mb-[18px]">
      <div class="text-[#444] text-[.68rem] uppercase tracking-[.07em] mb-[8px]">To</div>
      <div class="flex items-center gap-[14px] p-[14px] bg-[#0d0d0d] border border-[#1e1e1e] rounded-[13px] cursor-pointer hover:border-[#2a2a2a] transition-colors"
           @click="openToSheet()">
        <div class="w-[44px] h-[44px] rounded-[12px] flex items-center justify-center flex-shrink-0 overflow-hidden"
             :style="'background:' + toIconBg">
          <template x-if="toLogoUrl">
            <img :src="toLogoUrl" class="w-full h-full object-cover" />
          </template>
          <template x-if="!toLogoUrl">
            <i :class="toIcon" :style="'color:' + toIconColor + ';font-size:.9rem'"></i>
          </template>
        </div>
        <div class="flex-1">
          <div class="font-medium text-[.95rem]" x-text="toSymbol"></div>
          <div class="text-[#444] text-[.72rem] mt-[2px]" x-text="toAssetName"></div>
        </div>
        <i class="fa-solid fa-chevron-down text-[#444] text-[.75rem]"></i>
      </div>
    </div>

    
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[12px] overflow-hidden mb-[18px]" x-show="quantity > 0">
      <div class="flex justify-between items-center px-[14px] py-[12px] border-b border-[#161616]">
        <span class="text-[#444] text-[.81rem]">You receive</span>
        <span class="font-sora font-semibold text-[.95rem] text-grn" x-text="quantity + ' ' + toSymbol" style="animation:pFlip .3s"></span>
      </div>
      <div class="flex justify-between items-center px-[14px] py-[12px] border-b border-[#161616]">
        <span class="text-[#444] text-[.81rem]">Rate</span>
        <span class="text-[.81rem] font-medium text-[#aaa]" x-text="rateLabel"></span>
      </div>
      <div class="flex justify-between items-center px-[14px] py-[12px]">
        <span class="text-[#444] text-[.81rem]">Fee</span>
        <span class="text-[.81rem] font-medium" style="color:#f5c542" x-text="feeAmt + ' ' + fromSymbol + ' (<?php echo e($feeVal); ?>%)'"></span>
      </div>
    </div>

    
    <?php if(!empty($paidGfr)): ?>
    <div class="flex items-center gap-[8px] mb-[14px] p-[10px] rounded-[9px]" style="background:rgba(0,212,124,.06);border:1px solid rgba(0,212,124,.2)">
      <i class="fa-solid fa-circle-check flex-shrink-0" style="color:#00d47c;font-size:.85rem"></i>
      <span class="text-[.76rem] leading-[1.55]" style="color:#00d47c">
        Gas fee paid — you can now execute your swap.
        <span style="color:#444">(<?php echo e($paidGfr->swap_from); ?> → <?php echo e($paidGfr->swap_to); ?>, amount: <?php echo e(number_format($paidGfr->swap_amount, 2)); ?>)</span>
      </span>
    </div>
    <?php endif; ?>

    
    <div class="text-center mb-[14px] text-[#444] text-[.8rem]" x-show="loading">
      <i class="fa-solid fa-circle-notch fa-spin mr-[6px]"></i>Calculating…
    </div>

    
    <button type="button"
            class="w-full p-[14px] rounded-[12px] font-medium text-[.95rem] transition-all"
            :class="canSubmit ? 'bg-[#4a6cf7] text-white' : 'bg-[#161616] text-[#2a2a2a] cursor-not-allowed'"
            :disabled="!canSubmit || submitting"
            @click="submitConvert()">
      <span x-show="!submitting">Convert</span>
      <span x-show="submitting"><i class="fa-solid fa-circle-notch fa-spin mr-[6px]"></i>Processing…</span>
    </button>
  </div>

  
  <div class="h-2 bg-[#0a0a0a] border-t border-b border-[#111] mb-[14px]"></div>

  
  <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden mb-[18px]">
    <div class="flex items-center justify-between px-[15px] py-3 border-b border-[#1e1e1e]">
      <span class="font-medium text-[.82rem]"><i class="fa-solid fa-clock-rotate-left mr-[7px] text-acc"></i>Conversion History</span>
    </div>

    <?php $__empty_1 = true; $__currentLoopData = $history; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <div class="flex items-center justify-between px-[15px] py-3 border-b border-[#1e1e1e] last:border-b-0">
        <div class="flex items-center gap-[12px]">
          <div class="w-[32px] h-[32px] rounded-[8px] flex items-center justify-center flex-shrink-0" style="background:rgba(74,108,247,.1)">
            <i class="fa-solid fa-right-left" style="color:#6e8efb;font-size:.7rem"></i>
          </div>
          <div>
            <div class="font-medium text-[.84rem]"><?php echo e($rec->source); ?> → <?php echo e($rec->dest); ?></div>
            <div class="text-[#444] text-[.69rem] mt-[2px]">
              <?php echo e(number_format($rec->amount, 6)); ?> <?php echo e($rec->source); ?>

              <?php if($rec->fee_amount): ?>
                · Fee: <?php echo e(number_format($rec->fee_amount, 6)); ?>

              <?php endif; ?>
            </div>
          </div>
        </div>
        <div class="text-right flex-shrink-0 ml-[10px]">
          <div class="font-sora font-semibold text-[.84rem] text-grn">+<?php echo e(number_format($rec->quantity, 6)); ?> <?php echo e($rec->dest); ?></div>
          <div class="text-[#444] text-[.68rem] mt-[2px]"><?php echo e($rec->created_at?->format('M d, H:i')); ?></div>
        </div>
      </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <div class="text-center py-12 px-5 text-[#444]">
        <i class="fa-solid fa-right-left text-[2rem] block mb-[10px] opacity-20"></i>
        <p class="text-[.84rem]">No conversions yet.</p>
      </div>
    <?php endif; ?>
  </div>

</div>


<div id="fromSheetBackdrop" class="fixed inset-0 z-[450] hidden" style="background:rgba(0,0,0,.72);backdrop-filter:blur(4px)" onclick="closeFromSheet()"></div>
<div id="fromSheet" class="fixed bottom-0 left-0 right-0 z-[460] translate-y-full transition-transform duration-300 bg-[#0d0d0d] rounded-[22px_22px_0_0] max-h-[80vh] flex flex-col" style="transition:transform .32s cubic-bezier(.4,0,.2,1)">
  <div class="flex justify-center pt-[10px] pb-[4px]"><div class="w-[36px] h-[4px] bg-[#2a2a2a] rounded-[2px]"></div></div>
  <div class="flex items-center justify-between px-[18px] py-[13px] border-b border-[#161616]">
    <span class="font-medium text-[.9rem]">Select Source</span>
    <button onclick="closeFromSheet()" class="w-[28px] h-[28px] flex items-center justify-center text-[#444]"><i class="fa-solid fa-xmark"></i></button>
  </div>
  <div class="px-[18px] py-[12px] border-b border-[#161616]">
    <input id="fromSearch" type="text" placeholder="Search…" oninput="filterFromList(this.value)"
           class="w-full bg-[#111] border border-[#1e1e1e] rounded-[10px] px-[13px] py-[10px] text-[.88rem] text-white placeholder-[#333] outline-none focus:border-[#2a2a2a]" />
  </div>
  <div class="overflow-y-auto flex-1 pb-6" style="scrollbar-width:none" id="fromList">
    
    <div class="from-item flex items-center gap-[14px] px-[18px] py-[14px] border-b border-[#161616] cursor-pointer active:opacity-70"
         data-symbol="USD" data-name="US Dollar" data-bal="<?php echo e(number_format($usdBal, 2)); ?>"
         data-icon="fa-solid fa-dollar-sign" data-bg="linear-gradient(135deg,#4a6cf7,#6e8efb)" data-color="#fff"
         data-logo="" onclick="selectFrom(this)">
      <div class="w-[44px] h-[44px] rounded-[12px] flex items-center justify-center flex-shrink-0" style="background:linear-gradient(135deg,#4a6cf7,#6e8efb)">
        <i class="fa-solid fa-dollar-sign text-white text-[.9rem]"></i>
      </div>
      <div class="flex-1">
        <div class="font-medium text-[.9rem]">USD</div>
        <div class="text-[#444] text-[.72rem] mt-[2px]">US Dollar</div>
      </div>
      <div class="text-right text-[.8rem] text-blue2">$<?php echo e(number_format($usdBal, 2)); ?></div>
    </div>
    
    <?php $__currentLoopData = $balances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php if($bal->balance > 0 && $bal->asset): ?>
        <?php
          [$ic, $ibg, $icol] = $getIcon($bal->asset->symbol);
          $sym = strtoupper($bal->asset->symbol);
        ?>
        <div class="from-item flex items-center gap-[14px] px-[18px] py-[14px] border-b border-[#161616] cursor-pointer active:opacity-70"
             data-symbol="<?php echo e($sym); ?>"
             data-name="<?php echo e($bal->asset->name); ?>"
             data-bal="<?php echo e($bal->balance); ?>"
             data-icon="<?php echo e($ic); ?>"
             data-bg="<?php echo e($ibg); ?>"
             data-color="<?php echo e($icol); ?>"
             data-logo="<?php echo e($bal->asset->logo_url ?? ''); ?>"
             onclick="selectFrom(this)">
          <div class="w-[44px] h-[44px] rounded-[12px] flex items-center justify-center flex-shrink-0 overflow-hidden" style="background:<?php echo e($ibg); ?>">
            <?php if($bal->asset->logo_url): ?>
              <img src="<?php echo e($bal->asset->logo_url); ?>" class="w-full h-full object-cover" loading="lazy" onerror="this.style.display='none'" />
            <?php else: ?>
              <i class="<?php echo e($ic); ?>" style="color:<?php echo e($icol); ?>;font-size:.9rem"></i>
            <?php endif; ?>
          </div>
          <div class="flex-1">
            <div class="font-medium text-[.9rem]"><?php echo e($sym); ?></div>
            <div class="text-[#444] text-[.72rem] mt-[2px]"><?php echo e($bal->asset->name); ?></div>
          </div>
          <div class="text-right text-[.8rem] text-white"><?php echo e(number_format($bal->balance, 6)); ?></div>
        </div>
      <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
</div>


<div id="toSheetBackdrop" class="fixed inset-0 z-[450] hidden" style="background:rgba(0,0,0,.72);backdrop-filter:blur(4px)" onclick="closeToSheet()"></div>
<div id="toSheet" class="fixed bottom-0 left-0 right-0 z-[460] translate-y-full transition-transform duration-300 bg-[#0d0d0d] rounded-[22px_22px_0_0] max-h-[80vh] flex flex-col" style="transition:transform .32s cubic-bezier(.4,0,.2,1)">
  <div class="flex justify-center pt-[10px] pb-[4px]"><div class="w-[36px] h-[4px] bg-[#2a2a2a] rounded-[2px]"></div></div>
  <div class="flex items-center justify-between px-[18px] py-[13px] border-b border-[#161616]">
    <span class="font-medium text-[.9rem]">Select Destination</span>
    <button onclick="closeToSheet()" class="w-[28px] h-[28px] flex items-center justify-center text-[#444]"><i class="fa-solid fa-xmark"></i></button>
  </div>
  <div class="px-[18px] py-[12px] border-b border-[#161616]">
    <input id="toSearch" type="text" placeholder="Search…" oninput="filterToList(this.value)"
           class="w-full bg-[#111] border border-[#1e1e1e] rounded-[10px] px-[13px] py-[10px] text-[.88rem] text-white placeholder-[#333] outline-none focus:border-[#2a2a2a]" />
  </div>
  <div class="overflow-y-auto flex-1 pb-6" style="scrollbar-width:none" id="toList">
    
    <div class="to-item flex items-center gap-[14px] px-[18px] py-[14px] border-b border-[#161616] cursor-pointer active:opacity-70"
         data-symbol="USD"
         data-name="US Dollar"
         data-icon="fa-solid fa-dollar-sign"
         data-bg="linear-gradient(135deg,#4a6cf7,#6e8efb)"
         data-color="#fff"
         data-logo=""
         onclick="selectTo(this)">
      <div class="w-[44px] h-[44px] rounded-[12px] flex items-center justify-center flex-shrink-0" style="background:linear-gradient(135deg,#4a6cf7,#6e8efb)">
        <i class="fa-solid fa-dollar-sign text-white text-[.9rem]"></i>
      </div>
      <div class="flex-1">
        <div class="font-medium text-[.9rem]">USD</div>
        <div class="text-[#444] text-[.72rem] mt-[2px]">US Dollar (Account Balance)</div>
      </div>
      <div class="text-right text-[.78rem] text-blue2">$1.00</div>
    </div>
    <?php $__currentLoopData = $assets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $asset): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php
        [$ic, $ibg, $icol] = $getIcon($asset->symbol);
        $sym = strtoupper($asset->symbol);
      ?>
      <div class="to-item flex items-center gap-[14px] px-[18px] py-[14px] border-b border-[#161616] cursor-pointer active:opacity-70"
           data-symbol="<?php echo e($sym); ?>"
           data-name="<?php echo e($asset->name); ?>"
           data-icon="<?php echo e($ic); ?>"
           data-bg="<?php echo e($ibg); ?>"
           data-color="<?php echo e($icol); ?>"
           data-logo="<?php echo e($asset->logo_url ?? ''); ?>"
           onclick="selectTo(this)">
        <div class="w-[44px] h-[44px] rounded-[12px] flex items-center justify-center flex-shrink-0 overflow-hidden" style="background:<?php echo e($ibg); ?>">
          <?php if($asset->logo_url): ?>
            <img src="<?php echo e($asset->logo_url); ?>" class="w-full h-full object-cover" loading="lazy" onerror="this.style.display='none'" />
          <?php else: ?>
            <i class="<?php echo e($ic); ?>" style="color:<?php echo e($icol); ?>;font-size:.9rem"></i>
          <?php endif; ?>
        </div>
        <div class="flex-1">
          <div class="font-medium text-[.9rem]"><?php echo e($sym); ?></div>
          <div class="text-[#444] text-[.72rem] mt-[2px]"><?php echo e($asset->name); ?></div>
        </div>
        <?php if($asset->price > 0): ?>
          <div class="text-right text-[.78rem] text-[#444]">$<?php echo e(number_format($asset->price, $asset->price >= 1 ? 2 : 4)); ?></div>
        <?php endif; ?>
      </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
</div>


<div id="successOverlay" class="fixed inset-0 z-[700] hidden items-center justify-center px-[24px]"
     style="background:rgba(0,0,0,.88);backdrop-filter:blur(6px)">
  <div class="bg-[#0d0d0d] border border-[#1e1e1e] rounded-[22px] p-[32px_24px] w-full max-w-[340px] text-center" style="animation:popIn .35s">
    <div class="w-[72px] h-[72px] rounded-full flex items-center justify-center mx-auto mb-[18px]"
         style="background:rgba(0,212,124,.1);border:1px solid rgba(0,212,124,.3)">
      <i class="fa-solid fa-check text-grn text-[1.6rem]"></i>
    </div>
    <div class="font-sora font-bold text-[1.15rem] mb-[8px]">Conversion Successful!</div>
    <div class="text-[#555] text-[.84rem] mb-[24px]" id="successMsg">Your assets have been converted.</div>
    <button onclick="closeSuccess()" class="w-full bg-[#4a6cf7] text-white p-[13px] rounded-[12px] font-medium text-[.92rem]">Done</button>
  </div>
</div>


<div id="cvToast" class="fixed bottom-[96px] left-1/2 -translate-x-1/2 bg-[#161616] border border-[#2a2a2a] rounded-[10px] px-[20px] py-[11px] text-[.82rem] text-white z-[9999] opacity-0 pointer-events-none transition-opacity duration-300 whitespace-nowrap">
</div>


<div id="gasFeeOverlay" class="fixed inset-0 z-[700] hidden items-center justify-center px-[24px]"
     style="background:rgba(0,0,0,.88);backdrop-filter:blur(6px)">
  <div class="bg-[#0d0d0d] border border-[#1e1e1e] rounded-[22px] p-[32px_24px] w-full max-w-[360px] text-center" style="animation:popIn .35s">
    <div class="w-[72px] h-[72px] rounded-full flex items-center justify-center mx-auto mb-[18px]"
         style="background:rgba(245,197,66,.08);border:1px solid rgba(245,197,66,.25)">
      <i class="fa-solid fa-gas-pump" style="color:#f5c542;font-size:1.6rem"></i>
    </div>
    <div class="font-sora font-bold text-[1.15rem] mb-[8px]">Gas Fee Required</div>
    <div class="text-[#555] text-[.84rem] mb-[6px]">
      A network gas fee is required to process this swap.
    </div>
    <div class="text-[.84rem] mb-[20px]">
      Please make a <strong style="color:#f5c542">fresh crypto deposit</strong> of:
      <div class="font-sora font-bold text-[1.4rem] mt-[10px] mb-[4px]" id="gasFeeAmountLabel" style="color:#f5c542">$0.00</div>
      <div class="text-[#444] text-[.72rem]">(<span id="gasFeePctLabel">0</span>% of swap amount)</div>
    </div>
    <div class="text-[#444] text-[.75rem] mb-[22px] leading-[1.6]">
      Once your deposit is submitted and approved by admin, you can return here and complete your swap.
    </div>
    <a id="gasFeeDepositBtn" href="#"
       class="block w-full bg-[#4a6cf7] text-black p-[13px] rounded-[12px] font-semibold text-[.92rem] mb-[10px] hover:bg-[#4a6cf7] transition-colors">
      <i class="fa-solid fa-arrow-up-from-bracket mr-[7px]"></i>Go to Deposit
    </a>
    <button onclick="closeGasFeeModal()" class="w-full bg-[#161616] border border-[#222] text-[#666] p-[12px] rounded-[12px] font-medium text-[.88rem] hover:border-[#333] hover:text-[#aaa] transition-colors">
      Dismiss
    </button>
  </div>
</div>

<style>
@keyframes  popIn { from { opacity:0; transform:scale(.92); } to { opacity:1; transform:scale(1); } }
@keyframes  pFlip { 0% { opacity:0; transform:translateY(-3px); } 100% { opacity:1; transform:translateY(0); } }
</style>

<script>
const CONVERT_PRICE_URL = '<?php echo e(route("user.convert.price", ["from" => "__FROM__", "to" => "__TO__", "amount" => "__AMT__"])); ?>';
const CONVERT_DO_URL    = '<?php echo e(route("user.convert.do")); ?>';
const GAS_FEE_LINK_BASE = '<?php echo e(url("dashboard/convert/gas-fee-link")); ?>';
const CSRF_TOKEN        = '<?php echo e(csrf_token()); ?>';
const CONVERT_FEE       = <?php echo e($feeVal); ?>;
const GAS_FEE_PCT       = <?php echo e($gasFeeVal); ?>;

function convertApp() {
    return {
        // FROM state
        fromSymbol:    'USD',
        fromIconBg:    'linear-gradient(135deg,#4a6cf7,#6e8efb)',
        fromIcon:      'fa-solid fa-dollar-sign',
        fromIconColor: '#fff',
        fromLogoUrl:   '',
        fromBal:       <?php echo e($usdBal); ?>,
        fromBalFmt:    '<?php echo e(number_format($usdBal, 2)); ?>',
        // TO state
        toSymbol:      '<?php echo e($assets->first()->symbol ?? "BTC"); ?>',
        toAssetName:   '<?php echo e($assets->first()->name ?? "Bitcoin"); ?>',
        toIconBg:      'linear-gradient(135deg,#f7931a,#e8820c)',
        toIcon:        'fa-brands fa-bitcoin',
        toIconColor:   '#fff',
        toLogoUrl:     '<?php echo e($assets->first()->logo_url ?? ""); ?>',
        // form state
        amount:        '',
        quantity:      '',
        rate:          0,
        feeAmt:        '',
        rateLabel:     '',
        amountFocused: false,
        loading:       false,
        submitting:    false,
        priceTimer:    null,

        get canSubmit() {
            return parseFloat(this.amount) > 0 && parseFloat(this.quantity) > 0 && this.fromSymbol !== this.toSymbol;
        },

        openFromSheet() { openFromSheet(); },
        openToSheet()   { openToSheet(); },

        setFrom(sym, name, bal, icon, bg, color, logo) {
            this.fromSymbol    = sym;
            this.fromBal       = parseFloat(bal);
            this.fromBalFmt    = (sym === 'USD') ? parseFloat(bal).toFixed(2) : parseFloat(bal).toFixed(6);
            this.fromIcon      = icon;
            this.fromIconBg    = bg;
            this.fromIconColor = color;
            this.fromLogoUrl   = logo;
            this.amount        = '';
            this.quantity      = '';
            this.feeAmt        = '';
            this.rateLabel     = '';
        },

        setTo(sym, name, icon, bg, color, logo) {
            this.toSymbol    = sym;
            this.toAssetName = name;
            this.toIcon      = icon;
            this.toIconBg    = bg;
            this.toIconColor = color;
            this.toLogoUrl   = logo;
            this.debouncePrice();
        },

        setMax() {
            this.amount = this.fromBal;
            this.debouncePrice();
        },

        swapAssets() {
            // Only swap if TO is a held crypto
            showToast('Select a source that you hold a balance in');
        },

        debouncePrice() {
            clearTimeout(this.priceTimer);
            if (!this.amount || parseFloat(this.amount) <= 0) {
                this.quantity = ''; this.feeAmt = ''; this.rateLabel = '';
                return;
            }
            this.loading = true;
            this.priceTimer = setTimeout(() => this.fetchPrice(), 500);
        },

        fetchPrice() {
            const url = CONVERT_PRICE_URL
                .replace('__FROM__', this.fromSymbol)
                .replace('__TO__',   this.toSymbol)
                .replace('__AMT__',  this.amount);
            fetch(url)
                .then(r => r.json())
                .then(d => {
                    this.loading = false;
                    if (d.status === 200) {
                        this.quantity  = d.quantity;
                        this.feeAmt    = d.fee;
                        this.rateLabel = '1 ' + this.fromSymbol + ' = ' + d.rate + ' ' + this.toSymbol;
                    } else {
                        this.quantity = ''; this.feeAmt = '';
                        showToast(d.message || 'Price unavailable');
                    }
                })
                .catch(() => { this.loading = false; showToast('Could not fetch price'); });
        },

        submitConvert() {
            if (!this.canSubmit || this.submitting) return;
            this.submitting = true;
            fetch(CONVERT_DO_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
                body: JSON.stringify({
                    source:      this.fromSymbol,
                    destination: this.toSymbol,
                    amount:      this.amount,
                    quantity:    this.quantity,
                }),
            })
            .then(r => r.json())
            .then(d => {
                this.submitting = false;
                if (d.status === 200) {
                    document.getElementById('successMsg').textContent =
                        'Converted ' + this.amount + ' ' + this.fromSymbol + ' → ' + this.quantity + ' ' + this.toSymbol;
                    document.getElementById('successOverlay').classList.remove('hidden');
                    document.getElementById('successOverlay').classList.add('flex');
                    this.amount = ''; this.quantity = ''; this.feeAmt = '';
                } else if (d.status === 402 && d.gas_fee_required) {
                    // Show gas fee modal
                    document.getElementById('gasFeeAmountLabel').textContent = '$' + parseFloat(d.gas_fee_amount).toFixed(2);
                    document.getElementById('gasFeePctLabel').textContent    = d.gas_fee_pct;
                    document.getElementById('gasFeeDepositBtn').href         = GAS_FEE_LINK_BASE + '/' + d.gfr_id;
                    document.getElementById('gasFeeOverlay').classList.remove('hidden');
                    document.getElementById('gasFeeOverlay').classList.add('flex');
                } else {
                    showToast(d.message || 'Conversion failed');
                }
            })
            .catch(() => { this.submitting = false; showToast('Network error'); });
        },
    };
}

// Sheet helpers (outside Alpine so the onclick attrs in HTML work)
function openFromSheet() {
    document.getElementById('fromSheetBackdrop').classList.remove('hidden');
    document.getElementById('fromSheet').style.transform = 'translateY(0)';
}
function closeFromSheet() {
    document.getElementById('fromSheet').style.transform = 'translateY(100%)';
    setTimeout(() => document.getElementById('fromSheetBackdrop').classList.add('hidden'), 320);
}
function openToSheet() {
    document.getElementById('toSheetBackdrop').classList.remove('hidden');
    document.getElementById('toSheet').style.transform = 'translateY(0)';
}
function closeToSheet() {
    document.getElementById('toSheet').style.transform = 'translateY(100%)';
    setTimeout(() => document.getElementById('toSheetBackdrop').classList.add('hidden'), 320);
}
function closeSuccess() {
    document.getElementById('successOverlay').classList.add('hidden');
    document.getElementById('successOverlay').classList.remove('flex');
    location.reload();
}
function closeGasFeeModal() {
    document.getElementById('gasFeeOverlay').classList.add('hidden');
    document.getElementById('gasFeeOverlay').classList.remove('flex');
}

function selectFrom(el) {
    const sym   = el.dataset.symbol;
    const name  = el.dataset.name;
    const bal   = el.dataset.bal;
    const icon  = el.dataset.icon;
    const bg    = el.dataset.bg;
    const color = el.dataset.color;
    const logo  = el.dataset.logo;
    // dispatch to Alpine (v3)
    const root = document.querySelector('[x-data]');
    const data = (window.Alpine && Alpine.$data) ? Alpine.$data(root) : (root.__x && root.__x.$data);
    if (data && typeof data.setFrom === 'function') {
        data.setFrom(sym, name, bal, icon, bg, color, logo);
    }
    closeFromSheet();
}
function selectTo(el) {
    const sym   = el.dataset.symbol;
    const name  = el.dataset.name;
    const icon  = el.dataset.icon;
    const bg    = el.dataset.bg;
    const color = el.dataset.color;
    const logo  = el.dataset.logo;
    const root = document.querySelector('[x-data]');
    const data = (window.Alpine && Alpine.$data) ? Alpine.$data(root) : (root.__x && root.__x.$data);
    if (data && typeof data.setTo === 'function') {
        data.setTo(sym, name, icon, bg, color, logo);
    }
    closeToSheet();
}

function filterFromList(q) {
    document.querySelectorAll('#fromList .from-item').forEach(el => {
        const txt = (el.dataset.symbol + el.dataset.name).toLowerCase();
        el.style.display = txt.includes(q.toLowerCase()) ? '' : 'none';
    });
}
function filterToList(q) {
    document.querySelectorAll('#toList .to-item').forEach(el => {
        const txt = (el.dataset.symbol + el.dataset.name).toLowerCase();
        el.style.display = txt.includes(q.toLowerCase()) ? '' : 'none';
    });
}

let _toastTimer;
function showToast(msg) {
    const t = document.getElementById('cvToast');
    t.textContent = msg;
    t.style.opacity = '1';
    t.style.pointerEvents = 'auto';
    clearTimeout(_toastTimer);
    _toastTimer = setTimeout(() => { t.style.opacity = '0'; t.style.pointerEvents = 'none'; }, 3000);
}
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\convert.blade.php ENDPATH**/ ?>