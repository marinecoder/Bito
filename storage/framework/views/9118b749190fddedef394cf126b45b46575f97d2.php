
<?php $__env->startSection('title', $title); ?>
<?php $__env->startSection('content'); ?>

<div class="inner-page">


<div class="inner-hdr">
  <div class="inner-back" onclick="history.back()"><i class="fa-solid fa-chevron-left"></i></div>
  <div class="inner-title">Account</div>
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
<?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.error-alert','data' => []]); ?>
<?php $component->withName('error-alert'); ?>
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


<div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
  <div class="flex items-center gap-[13px]">
    <div class="relative flex-shrink-0">
      <?php if(Auth::user()->profile_photo_path): ?>
        <img src="<?php echo e(asset('storage/app/public/photos/'.Auth::user()->profile_photo_path)); ?>"
             alt="<?php echo e(Auth::user()->name); ?>"
             class="w-[52px] h-[52px] rounded-full object-cover border-2 border-[#1e1e1e]">
      <?php else: ?>
        <div class="w-[52px] h-[52px] rounded-full bg-[#1a1a1a] border-2 border-[#1e1e1e] flex items-center justify-center">
          <i class="fa-solid fa-user text-[#333] text-[1.2rem]"></i>
        </div>
      <?php endif; ?>
      <?php if($settings->enable_kyc == 'yes' && Auth::user()->account_verify == 'Verified'): ?>
        <div class="absolute -bottom-0.5 -right-0.5 w-[16px] h-[16px] bg-grn rounded-full border-2 border-black flex items-center justify-center">
          <i class="fa-solid fa-check text-[.45rem] text-black"></i>
        </div>
      <?php endif; ?>
    </div>
    <div class="flex-1 min-w-0">
      <div class="font-semibold text-[.97rem] truncate"><?php echo e(Auth::user()->name); ?></div>
      <div class="text-[#444] text-[.72rem] truncate mt-0.5"><?php echo e(Auth::user()->email); ?></div>
      <?php if($settings->enable_kyc == 'yes'): ?>
        <?php if(Auth::user()->account_verify == 'Verified'): ?>
          <span class="inline-flex items-center gap-[4px] mt-1 text-[.67rem] px-[7px] py-[2px] rounded-[5px] bg-[rgba(0,212,124,.1)] text-grn border border-[rgba(0,212,124,.2)]">
            <i class="fa-solid fa-shield-check text-[.6rem]"></i> Verified
          </span>
        <?php else: ?>
          <span class="inline-flex items-center gap-[4px] mt-1 text-[.67rem] px-[7px] py-[2px] rounded-[5px] bg-[rgba(245,197,66,.08)] text-ylw border border-[rgba(245,197,66,.15)]">
            <i class="fa-solid fa-triangle-exclamation text-[.6rem]"></i> Not Verified
          </span>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
  <div class="grid grid-cols-3 gap-[10px] mt-[13px] pt-[13px] border-t border-[#1e1e1e]">
    <div class="text-center">
      <div class="text-[#444] text-[.65rem] uppercase tracking-[.07em] mb-[3px]">Balance</div>
      <div class="font-sora font-bold text-[.9rem] text-blue2"><?php echo \App\Helpers\CurrencyHelper::formatForUser(Auth::user()->account_bal); ?></div>
    </div>
    <div class="text-center">
      <div class="text-[#444] text-[.65rem] uppercase tracking-[.07em] mb-[3px]">Profit</div>
      <div class="font-sora font-bold text-[.9rem] text-grn"><?php echo \App\Helpers\CurrencyHelper::formatForUser(Auth::user()->roi); ?></div>
    </div>
    <div class="text-center">
      <div class="text-[#444] text-[.65rem] uppercase tracking-[.07em] mb-[3px]">Bonus</div>
      <div class="font-sora font-bold text-[.9rem] text-ylw"><?php echo \App\Helpers\CurrencyHelper::formatForUser(Auth::user()->bonus); ?></div>
    </div>
  </div>
</div>


<div x-data="{ tab: 'profile' }">

  
  <div class="flex border-b border-[#1e1e1e] mb-[14px] overflow-x-auto">
    <button @click="tab='profile'" :class="tab==='profile' ? 'border-blue2 text-white font-medium' : 'border-transparent text-[#444]'"
            class="px-[2px] pb-[13px] mr-[22px] text-[.86rem] border-b-2 transition-all whitespace-nowrap flex-shrink-0">Profile</button>
    <button @click="tab='records'" :class="tab==='records' ? 'border-blue2 text-white font-medium' : 'border-transparent text-[#444]'"
            class="px-[2px] pb-[13px] mr-[22px] text-[.86rem] border-b-2 transition-all whitespace-nowrap flex-shrink-0">Records</button>
    <button @click="tab='settings'" :class="tab==='settings' ? 'border-blue2 text-white font-medium' : 'border-transparent text-[#444]'"
            class="px-[2px] pb-[13px] text-[.86rem] border-b-2 transition-all whitespace-nowrap flex-shrink-0">Settings</button>
  </div>

  
  <div x-show="tab==='profile'" x-transition.opacity>
    <form method="POST" action="<?php echo e(route('profile.update')); ?>" class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
      <?php echo csrf_field(); ?>
      <div class="text-[#444] text-[.68rem] uppercase tracking-[.07em] mb-[14px]">Personal Information</div>
      <div class="space-y-[10px]">

        <div>
          <label class="block text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[5px]">Full Name</label>
          <input type="text" name="name" value="<?php echo e(Auth::user()->name); ?>" readonly
                 class="w-full bg-[#0d0d0d] border border-[#1e1e1e] rounded-[9px] px-[13px] py-[11px] text-[.82rem] text-[#333] outline-none">
        </div>

        <div class="grid grid-cols-2 gap-[10px]">
          <div>
            <label class="block text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[5px]">Username</label>
            <input type="text" value="<?php echo e(Auth::user()->username); ?>" readonly
                   class="w-full bg-[#0d0d0d] border border-[#1e1e1e] rounded-[9px] px-[13px] py-[11px] text-[.82rem] text-[#333] outline-none">
          </div>
          <div>
            <label class="block text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[5px]">Phone</label>
            <input type="text" value="<?php echo e(Auth::user()->phone); ?>" readonly
                   class="w-full bg-[#0d0d0d] border border-[#1e1e1e] rounded-[9px] px-[13px] py-[11px] text-[.82rem] text-[#333] outline-none">
          </div>
        </div>

        <div>
          <label class="block text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[5px]">Email</label>
          <input type="email" value="<?php echo e(Auth::user()->email); ?>" readonly
                 class="w-full bg-[#0d0d0d] border border-[#1e1e1e] rounded-[9px] px-[13px] py-[11px] text-[.82rem] text-[#333] outline-none">
        </div>

        <div>
          <label class="block text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[5px]">Country</label>
          <input type="text" name="country" value="<?php echo e(Auth::user()->country); ?>"
                 class="w-full bg-[#0d0d0d] border border-[#1e1e1e] rounded-[9px] px-[13px] py-[11px] text-[.82rem] text-white outline-none focus:border-[rgba(74,108,247,.4)] transition-colors">
        </div>

        <div>
          <label class="block text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[5px]">Preferred Currency</label>
          <?php $_cRates = \App\Models\ExchangeRate::where('is_active', true)->orderBy('currency_code')->get(); ?>
          <script>
            window._currencyOptions = <?php echo json_encode($_cRates->map(function($r){
              $sym = html_entity_decode($r->currency_symbol, ENT_QUOTES, 'UTF-8');
              return ['value' => $r->currency_code, 'label' => $r->currency_code.' ('.$sym.')'.($r->currency_name ? ' — '.$r->currency_name : '')];
            })->values()->toArray(), JSON_UNESCAPED_UNICODE); ?>;
          </script>
          <div x-data="{
            open: false, search: '',
            selected: '<?php echo e(Auth::user()->currency_code); ?>',
            selectedLabel: '',
            options: window._currencyOptions || [],
            get filtered() { if (!this.search) return this.options; var s = this.search.toLowerCase(); return this.options.filter(function(o){ return o.label.toLowerCase().indexOf(s) !== -1; }); },
            init() { var f = this.options.find(function(o){ return o.value === this.selected; }.bind(this)); this.selectedLabel = f ? f.label : this.selected; }
          }" @click.outside="open = false" class="relative">
            <input type="hidden" name="currency_code" :value="selected">
            <button type="button" @click="open = !open"
                    class="w-full bg-[#0d0d0d] border rounded-[9px] px-[13px] py-[11px] text-[.82rem] text-white outline-none text-left flex items-center justify-between transition-colors"
                    :class="open ? 'border-[rgba(74,108,247,.4)]' : 'border-[#1e1e1e]'">
              <span x-text="selectedLabel" class="truncate mr-2"></span>
              <i class="fa-solid fa-chevron-down text-[#444] text-[.7rem] flex-shrink-0 transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
            </button>
            <div x-show="open" x-transition.opacity style="display:none"
                 class="absolute z-50 w-full mt-[4px] bg-[#111] border border-[#1e1e1e] rounded-[10px] shadow-[0_10px_30px_rgba(0,0,0,.7)] overflow-hidden">
              <div class="p-[8px] border-b border-[#1e1e1e]">
                <input type="text" x-model="search" placeholder="Search currency..." @click.stop
                       class="w-full bg-[#0d0d0d] border border-[#1e1e1e] rounded-[7px] px-[10px] py-[7px] text-[.78rem] text-white outline-none focus:border-[rgba(74,108,247,.4)] transition-colors">
              </div>
              <div class="overflow-y-auto max-h-[210px]">
                <template x-for="opt in filtered" :key="opt.value">
                  <button type="button"
                          @click="selected = opt.value; selectedLabel = opt.label; open = false; search = ''"
                          class="w-full px-[13px] py-[10px] text-left text-[.8rem] flex items-center justify-between gap-2 hover:bg-[#1a1a1a] transition-colors"
                          :class="selected === opt.value ? 'text-blue2 bg-[rgba(74,108,247,.07)]' : 'text-[#666]'">
                    <span x-text="opt.label" class="truncate"></span>
                    <i x-show="selected === opt.value" class="fa-solid fa-check text-blue2 text-[.65rem] flex-shrink-0"></i>
                  </button>
                </template>
                <div x-show="!filtered.length" class="px-[13px] py-[10px] text-[.75rem] text-[#444]">No results</div>
              </div>
            </div>
          </div>
          <div class="text-[.68rem] text-[#333] mt-[5px]">Amounts will be displayed in this currency</div>
        </div>

        <div class="grid grid-cols-2 gap-[10px]">
          <div>
            <label class="block text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[5px]">State</label>
            <input type="text" name="state" value="<?php echo e(Auth::user()->state); ?>"
                   class="w-full bg-[#0d0d0d] border border-[#1e1e1e] rounded-[9px] px-[13px] py-[11px] text-[.82rem] text-white outline-none focus:border-[rgba(74,108,247,.4)] transition-colors">
          </div>
          <div>
            <label class="block text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[5px]">Zip Code</label>
            <input type="text" name="zipcode" value="<?php echo e(Auth::user()->zipcode); ?>"
                   class="w-full bg-[#0d0d0d] border border-[#1e1e1e] rounded-[9px] px-[13px] py-[11px] text-[.82rem] text-white outline-none focus:border-[rgba(74,108,247,.4)] transition-colors">
          </div>
        </div>

        <div>
          <label class="block text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[5px]">Address</label>
          <textarea name="address" rows="3"
                    class="w-full bg-[#0d0d0d] border border-[#1e1e1e] rounded-[9px] px-[13px] py-[11px] text-[.82rem] text-white outline-none focus:border-[rgba(74,108,247,.4)] transition-colors resize-none"><?php echo e(Auth::user()->address); ?></textarea>
        </div>

      </div>
      <div class="mt-[14px] pt-[14px] border-t border-[#1e1e1e]">
        <input type="hidden" name="_token" value="<?php echo e(csrf_token()); ?>">
        <button type="submit" name="client_update_info"
                class="w-full py-[13px] rounded-[12px] border-none bg-[#4a6cf7] text-white font-medium text-[.9rem] cursor-pointer flex items-center justify-center gap-2 hover:opacity-90 transition-opacity">
          <i class="fa-solid fa-floppy-disk"></i> Save Changes
        </button>
      </div>
    </form>
  </div>

  
  <div x-show="tab==='records'" x-cloak x-transition.opacity>

    
    <?php
      $stats = [
        ['label'=>'Net Worth',    'value'=>\App\Helpers\CurrencyHelper::formatForUser($netWorth),   'icon'=>'fa-wallet',       'bg'=>'rgba(74,108,247,.08)',                                                  'clr'=>'#6e8efb'],
        ['label'=>'Total Invested','value'=>\App\Helpers\CurrencyHelper::formatForUser($totalInvested),'icon'=>'fa-piggy-bank','bg'=>'rgba(74,108,247,.08)',                                                  'clr'=>'#4a6cf7'],
        ['label'=>'Total P/L',    'value'=>($totalPL>=0?'+':'-').\App\Helpers\CurrencyHelper::formatForUser(abs($totalPL)),'icon'=>'fa-arrow-trend-up','bg'=>$totalPL>=0?'rgba(0,212,124,.08)':'rgba(255,69,96,.08)','clr'=>$totalPL>=0?'#00d47c':'#ff4560'],
        ['label'=>'Win Rate',     'value'=>$winRate!==null?$winRate.'%':'N/A','icon'=>'fa-chart-bar','bg'=>($winRate!==null&&$winRate>=50)?'rgba(0,212,124,.08)':'rgba(255,69,96,.08)','clr'=>($winRate!==null&&$winRate>=50)?'#00d47c':'#ff4560','sub'=>($winCount+$lossCount)>0?$winCount.'W / '.$lossCount.'L':''],
      ];
    ?>
    <div class="grid grid-cols-2 gap-[9px] mb-[14px]">
      <?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[13px]">
        <div class="w-[32px] h-[32px] rounded-[8px] flex items-center justify-center mb-[9px]" style="background:<?php echo e($s['bg']); ?>">
          <i class="fa-solid <?php echo e($s['icon']); ?> text-[.8rem]" style="color:<?php echo e($s['clr']); ?>"></i>
        </div>
        <div class="font-sora font-bold text-[1rem]" style="color:<?php echo e($s['clr']); ?>"><?php echo e($s['value']); ?></div>
        <div class="text-[#444] text-[.68rem] mt-[3px]"><?php echo e($s['label']); ?></div>
        <?php if(!empty($s['sub'])): ?><div class="text-[.65rem] text-[#333] mt-[2px]"><?php echo e($s['sub']); ?></div><?php endif; ?>
      </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <?php if(count($categoryAllocation) > 0): ?>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
      <div class="text-[#444] text-[.68rem] uppercase tracking-[.07em] mb-[14px]">Portfolio Allocation</div>
      <div class="flex items-center gap-[18px]">
        <div class="relative w-[110px] h-[110px] flex-shrink-0">
          <canvas id="allocationChart"></canvas>
          <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
            <span class="text-[.6rem] text-[#444]">Total</span>
            <span class="font-sora font-bold text-[.82rem]"><?php echo e(\App\Helpers\CurrencyHelper::formatForUser(array_sum($categoryAllocation), null, 0)); ?></span>
          </div>
        </div>
        <div class="flex-1 space-y-[7px]">
          <?php
            $allocTotal  = array_sum($categoryAllocation) ?: 1;
            $chartColors = ['Trading'=>'#4a6cf7','Investments'=>'#6e8efb','Copy Trading'=>'#f5c542','Pre-IPO'=>'#00d47c','Stocks'=>'#8B5CF6','NFTs'=>'#EC4899'];
          ?>
          <?php $__currentLoopData = $categoryAllocation; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat => $amount): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php $pct = round(($amount/$allocTotal)*100,1); $clr = $chartColors[$cat] ?? '#555'; ?>
          <div class="flex items-center justify-between gap-[8px]">
            <div class="flex items-center gap-[6px] min-w-0">
              <span class="w-[6px] h-[6px] rounded-full flex-shrink-0" style="background:<?php echo e($clr); ?>"></span>
              <span class="text-[.73rem] text-[#777] truncate"><?php echo e($cat); ?></span>
            </div>
            <div class="flex items-center gap-[8px] flex-shrink-0">
              <span class="font-sora text-[.73rem] text-white"><?php echo \App\Helpers\CurrencyHelper::formatForUser($amount); ?></span>
              <span class="text-[.65rem] text-[#444] min-w-[32px] text-right"><?php echo e($pct); ?>%</span>
            </div>
          </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      </div>
    </div>
    <?php endif; ?>

    
    <div class="grid grid-cols-4 gap-[9px] mb-[9px]">
      <?php $__currentLoopData = [['Balance',Auth::user()->account_bal,'#6e8efb'],['Profit',Auth::user()->roi,'#00d47c'],['Bonus',Auth::user()->bonus,'#f5c542'],['Referral',Auth::user()->ref_bonus,'#6e8efb']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$lbl,$val,$clr]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div class="bg-[#111] border border-[#1e1e1e] rounded-[10px] p-[11px] text-center">
        <div class="text-[#444] text-[.62rem] uppercase tracking-[.06em] mb-[4px]"><?php echo e($lbl); ?></div>
        <div class="font-sora font-bold text-[.78rem]" style="color:<?php echo e($clr); ?>"><?php echo \App\Helpers\CurrencyHelper::formatForUser($val); ?></div>
      </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <div class="space-y-[9px]">

      <?php if(!empty($mod['trading'])): ?>
      <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="flex items-center gap-[10px] mb-[12px]">
          <div class="w-[32px] h-[32px] rounded-[9px] bg-[rgba(74,108,247,.08)] flex items-center justify-center flex-shrink-0">
            <i class="fa-solid fa-chart-line text-blue2 text-[.8rem]"></i>
          </div>
          <div><div class="font-medium text-[.87rem]">Trading</div><div class="text-[#444] text-[.68rem]"><?php echo e($totalTrades); ?> trades</div></div>
        </div>
        <div class="grid grid-cols-2 gap-[8px]">
          <?php $__currentLoopData = [['Open',$openTradesCount,'#6e8efb',false],['Invested',$totalTradeInvested,'#6e8efb',true],['+Profit',$totalTradeProfit,'#00d47c',true],['-Loss',$totalTradeLoss,'#ff4560',true]]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$l,$v,$c,$m]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="bg-[#0d0d0d] border border-[#1a1a1a] rounded-[9px] p-[10px]">
            <div class="text-[#444] text-[.62rem] uppercase tracking-[.06em] mb-[3px]"><?php echo e($l); ?></div>
            <div class="font-sora font-bold text-[.88rem]" style="color:<?php echo e($c); ?>"><?php if($m): ?><?php echo \App\Helpers\CurrencyHelper::formatForUser($v); ?><?php else: ?><?php echo e($v); ?><?php endif; ?></div>
          </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      </div>
      <?php endif; ?>

      <?php if(!empty($mod['copy_trading'])): ?>
      <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="flex items-center gap-[10px] mb-[12px]">
          <div class="w-[32px] h-[32px] rounded-[9px] bg-[rgba(245,197,66,.08)] flex items-center justify-center flex-shrink-0">
            <i class="fa-solid fa-users text-ylw text-[.8rem]"></i>
          </div>
          <div><div class="font-medium text-[.87rem]">Copy Trading</div><div class="text-[#444] text-[.68rem]"><?php echo e($activeCopyCount); ?> active</div></div>
        </div>
        <div class="grid grid-cols-2 gap-[8px]">
          <div class="bg-[#0d0d0d] border border-[#1a1a1a] rounded-[9px] p-[10px]">
            <div class="text-[#444] text-[.62rem] uppercase tracking-[.06em] mb-[3px]">Invested</div>
            <div class="font-sora font-bold text-[.88rem] text-ylw"><?php echo \App\Helpers\CurrencyHelper::formatForUser($totalCopyInvested); ?></div>
          </div>
          <div class="bg-[#0d0d0d] border border-[#1a1a1a] rounded-[9px] p-[10px]">
            <div class="text-[#444] text-[.62rem] uppercase tracking-[.06em] mb-[3px]">Profit</div>
            <div class="font-sora font-bold text-[.88rem]" style="color:<?php echo e($totalCopyProfit >= 0 ? '#00d47c' : '#ff4560'); ?>"><?php echo e($totalCopyProfit >= 0 ? '+' : '-'); ?><?php echo \App\Helpers\CurrencyHelper::formatForUser(abs($totalCopyProfit)); ?></div>
          </div>
        </div>
      </div>
      <?php endif; ?>

      <?php if(!empty($mod['investment'])): ?>
      <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="flex items-center gap-[10px] mb-[12px]">
          <div class="w-[32px] h-[32px] rounded-[9px] bg-[rgba(74,108,247,.08)] flex items-center justify-center flex-shrink-0">
            <i class="fa-solid fa-piggy-bank text-blue2 text-[.8rem]"></i>
          </div>
          <div><div class="font-medium text-[.87rem]">Investment Plans</div><div class="text-[#444] text-[.68rem]"><?php echo e($activePlansCount); ?> active</div></div>
        </div>
        <div class="grid grid-cols-2 gap-[8px]">
          <div class="bg-[#0d0d0d] border border-[#1a1a1a] rounded-[9px] p-[10px]">
            <div class="text-[#444] text-[.62rem] uppercase tracking-[.06em] mb-[3px]">Invested</div>
            <div class="font-sora font-bold text-[.88rem] text-blue2"><?php echo \App\Helpers\CurrencyHelper::formatForUser($totalPlanInvested); ?></div>
          </div>
          <div class="bg-[#0d0d0d] border border-[#1a1a1a] rounded-[9px] p-[10px]">
            <div class="text-[#444] text-[.62rem] uppercase tracking-[.06em] mb-[3px]">Earned</div>
            <div class="font-sora font-bold text-[.88rem] text-grn">+<?php echo \App\Helpers\CurrencyHelper::formatForUser($totalPlanProfit); ?></div>
          </div>
        </div>
      </div>
      <?php endif; ?>

      <?php if(!empty($mod['pre_ipo'])): ?>
      <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="flex items-center gap-[10px] mb-[12px]">
          <div class="w-[32px] h-[32px] rounded-[9px] bg-[rgba(0,212,124,.08)] flex items-center justify-center flex-shrink-0">
            <i class="fa-solid fa-building text-grn text-[.8rem]"></i>
          </div>
          <div><div class="font-medium text-[.87rem]">Pre-IPO</div><div class="text-[#444] text-[.68rem]"><?php echo e($preIpoCount); ?> holdings</div></div>
        </div>
        <div class="grid grid-cols-2 gap-[8px]">
          <div class="bg-[#0d0d0d] border border-[#1a1a1a] rounded-[9px] p-[10px]">
            <div class="text-[#444] text-[.62rem] uppercase tracking-[.06em] mb-[3px]">Cost</div>
            <div class="font-sora font-bold text-[.88rem] text-white"><?php echo \App\Helpers\CurrencyHelper::formatForUser($totalPreIpoCost); ?></div>
          </div>
          <div class="bg-[#0d0d0d] border border-[#1a1a1a] rounded-[9px] p-[10px]">
            <div class="text-[#444] text-[.62rem] uppercase tracking-[.06em] mb-[3px]">Value</div>
            <div class="font-sora font-bold text-[.88rem] text-grn"><?php echo \App\Helpers\CurrencyHelper::formatForUser($totalPreIpoValue); ?></div>
          </div>
        </div>
      </div>
      <?php endif; ?>

      <?php if(!empty($mod['stocktrading'])): ?>
      <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="flex items-center gap-[10px] mb-[12px]">
          <div class="w-[32px] h-[32px] rounded-[9px] bg-[rgba(139,92,246,.08)] flex items-center justify-center flex-shrink-0">
            <i class="fa-solid fa-chart-bar text-[#8B5CF6] text-[.8rem]"></i>
          </div>
          <div><div class="font-medium text-[.87rem]">Stock Shares</div><div class="text-[#444] text-[.68rem]"><?php echo e($stockCount); ?> positions</div></div>
        </div>
        <div class="grid grid-cols-2 gap-[8px]">
          <div class="bg-[#0d0d0d] border border-[#1a1a1a] rounded-[9px] p-[10px]">
            <div class="text-[#444] text-[.62rem] uppercase tracking-[.06em] mb-[3px]">Invested</div>
            <div class="font-sora font-bold text-[.88rem] text-[#8B5CF6]"><?php echo \App\Helpers\CurrencyHelper::formatForUser($totalStockInvested); ?></div>
          </div>
          <div class="bg-[#0d0d0d] border border-[#1a1a1a] rounded-[9px] p-[10px]">
            <div class="text-[#444] text-[.62rem] uppercase tracking-[.06em] mb-[3px]">Value</div>
            <div class="font-sora font-bold text-[.88rem] text-white"><?php echo \App\Helpers\CurrencyHelper::formatForUser($totalStockValue); ?></div>
          </div>
        </div>
      </div>
      <?php endif; ?>

      <?php if(!empty($mod['nft'])): ?>
      <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="flex items-center gap-[10px] mb-[12px]">
          <div class="w-[32px] h-[32px] rounded-[9px] bg-[rgba(236,72,153,.08)] flex items-center justify-center flex-shrink-0">
            <i class="fa-solid fa-gem text-[#EC4899] text-[.8rem]"></i>
          </div>
          <div><div class="font-medium text-[.87rem]">NFTs</div><div class="text-[#444] text-[.68rem]"><?php echo e($nftCount); ?> owned</div></div>
        </div>
        <div class="grid grid-cols-2 gap-[8px]">
          <div class="bg-[#0d0d0d] border border-[#1a1a1a] rounded-[9px] p-[10px]">
            <div class="text-[#444] text-[.62rem] uppercase tracking-[.06em] mb-[3px]">Value</div>
            <div class="font-sora font-bold text-[.88rem] text-[#EC4899]"><?php echo \App\Helpers\CurrencyHelper::formatForUser($totalNftValue); ?></div>
          </div>
          <div class="bg-[#0d0d0d] border border-[#1a1a1a] rounded-[9px] p-[10px]">
            <div class="text-[#444] text-[.62rem] uppercase tracking-[.06em] mb-[3px]">Items</div>
            <div class="font-sora font-bold text-[.88rem] text-white"><?php echo e($nftCount); ?></div>
          </div>
        </div>
      </div>
      <?php endif; ?>

      <div class="grid grid-cols-2 gap-[9px]">
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[14px]">
          <div class="w-[30px] h-[30px] rounded-[8px] bg-[rgba(0,212,124,.08)] flex items-center justify-center mb-[9px]">
            <i class="fa-solid fa-arrow-down text-grn text-[.75rem]"></i>
          </div>
          <div class="font-sora font-bold text-[.95rem] text-grn"><?php echo \App\Helpers\CurrencyHelper::formatForUser($totalDeposited); ?></div>
          <div class="text-[#444] text-[.68rem] mt-[3px]">Deposits</div>
          <div class="text-[#333] text-[.62rem]"><?php echo e($depositCount); ?> processed</div>
        </div>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[14px]">
          <div class="w-[30px] h-[30px] rounded-[8px] bg-[rgba(255,69,96,.08)] flex items-center justify-center mb-[9px]">
            <i class="fa-solid fa-arrow-up text-red2 text-[.75rem]"></i>
          </div>
          <div class="font-sora font-bold text-[.95rem] text-red2"><?php echo \App\Helpers\CurrencyHelper::formatForUser($totalWithdrawn); ?></div>
          <div class="text-[#444] text-[.68rem] mt-[3px]">Withdrawals</div>
          <div class="text-[#333] text-[.62rem]"><?php echo e($withdrawalCount); ?> processed</div>
        </div>
      </div>

      <?php if(!empty($mod['loan'])): ?>
      <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="flex items-center gap-[10px] mb-[12px]">
          <div class="w-[32px] h-[32px] rounded-[9px] bg-[rgba(245,197,66,.08)] flex items-center justify-center flex-shrink-0">
            <i class="fa-solid fa-hand-holding-dollar text-ylw text-[.8rem]"></i>
          </div>
          <div><div class="font-medium text-[.87rem]">Loans</div><div class="text-[#444] text-[.68rem]"><?php echo e($activeLoansCount); ?> active</div></div>
        </div>
        <div class="grid grid-cols-2 gap-[8px]">
          <div class="bg-[#0d0d0d] border border-[#1a1a1a] rounded-[9px] p-[10px]">
            <div class="text-[#444] text-[.62rem] uppercase tracking-[.06em] mb-[3px]">Outstanding</div>
            <div class="font-sora font-bold text-[.88rem] text-ylw"><?php echo \App\Helpers\CurrencyHelper::formatForUser($totalLoanOutstanding); ?></div>
          </div>
          <div class="bg-[#0d0d0d] border border-[#1a1a1a] rounded-[9px] p-[10px]">
            <div class="text-[#444] text-[.62rem] uppercase tracking-[.06em] mb-[3px]">Repaid</div>
            <div class="font-sora font-bold text-[.88rem] text-grn"><?php echo \App\Helpers\CurrencyHelper::formatForUser($totalRepaid); ?></div>
          </div>
        </div>
      </div>
      <?php endif; ?>

    </div>
  </div>

  
  <div x-show="tab==='settings'" x-cloak x-transition.opacity class="space-y-[9px]">

    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
      <div class="text-[#444] text-[.68rem] uppercase tracking-[.07em] mb-[4px]">Change Password</div>
      <p class="text-[.74rem] text-[#333] mb-[14px]">You will be logged out after changing your password.</p>
      <form method="POST" action="<?php echo e(route('updateuserpass')); ?>" class="space-y-[10px]">
        <?php echo method_field('PUT'); ?>
        <?php echo csrf_field(); ?>
        <div>
          <label class="block text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[5px]">Current Password</label>
          <input type="password" name="current_password" required autocomplete="off"
                 class="w-full bg-[#0d0d0d] border border-[#1e1e1e] rounded-[9px] px-[13px] py-[11px] text-[.82rem] text-white outline-none focus:border-[rgba(74,108,247,.4)] transition-colors">
        </div>
        <div>
          <label class="block text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[5px]">New Password</label>
          <input type="password" name="password" required autocomplete="off"
                 class="w-full bg-[#0d0d0d] border border-[#1e1e1e] rounded-[9px] px-[13px] py-[11px] text-[.82rem] text-white outline-none focus:border-[rgba(74,108,247,.4)] transition-colors">
        </div>
        <div>
          <label class="block text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[5px]">Confirm New Password</label>
          <input type="password" name="password_confirmation" required autocomplete="off"
                 class="w-full bg-[#0d0d0d] border border-[#1e1e1e] rounded-[9px] px-[13px] py-[11px] text-[.82rem] text-white outline-none focus:border-[rgba(74,108,247,.4)] transition-colors">
        </div>
        <div class="flex gap-[8px] pt-[4px]">
          <button type="submit"
                  class="flex-1 py-[13px] rounded-[12px] border-none bg-[#4a6cf7] text-white font-medium text-[.9rem] cursor-pointer hover:opacity-90 transition-opacity">
            Change Password
          </button>
          <button type="reset"
                  class="px-[16px] py-[13px] rounded-[12px] border border-[#222] text-[#444] text-[.88rem] cursor-pointer hover:border-[#333] hover:text-[#888] transition-colors">
            Clear
          </button>
        </div>
      </form>
    </div>

    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
      <div class="text-[#444] text-[.68rem] uppercase tracking-[.07em] mb-[14px]">Profile Photo</div>
      <form method="POST" action="<?php echo e(route('updateprofileimage')); ?>" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <div class="flex items-center gap-[14px] mb-[14px]">
          <?php if(Auth::user()->profile_photo_path): ?>
            <img src="<?php echo e(asset('storage/app/public/photos/'.Auth::user()->profile_photo_path)); ?>"
                 alt="<?php echo e(Auth::user()->name); ?>"
                 class="w-[58px] h-[58px] rounded-full object-cover border-2 border-[#1e1e1e] flex-shrink-0">
          <?php else: ?>
            <div class="w-[58px] h-[58px] rounded-full bg-[#1a1a1a] border-2 border-[#1e1e1e] flex items-center justify-center flex-shrink-0">
              <i class="fa-solid fa-user text-[#333] text-[1.3rem]"></i>
            </div>
          <?php endif; ?>
          <label for="photo-upload" class="flex-1 cursor-pointer">
            <div class="border border-dashed border-[#2a2a2a] rounded-[10px] px-[14px] py-[12px] text-center hover:border-[rgba(74,108,247,.4)] transition-colors">
              <i class="fa-solid fa-cloud-arrow-up text-[1.2rem] text-[#2a2a2a] block mb-[4px]"></i>
              <div class="text-[.74rem] text-[#444]">Tap to select photo</div>
            </div>
            <input id="photo-upload" type="file" name="profileimage" accept="image/*" class="hidden"
                   onchange="document.getElementById('photo-name').textContent = this.files[0]?.name || ''">
          </label>
        </div>
        <div id="photo-name" class="text-[.72rem] text-blue2 mb-[10px] min-h-[1rem]"></div>
        <input type="hidden" name="_token" value="<?php echo e(csrf_token()); ?>">
        <button type="submit"
                class="w-full py-[13px] rounded-[12px] border-none bg-[#4a6cf7] text-white font-medium text-[.9rem] cursor-pointer flex items-center justify-center gap-2 hover:opacity-90 transition-opacity">
          <i class="fa-solid fa-arrow-up-from-bracket"></i> Upload Photo
        </button>
      </form>
    </div>

  </div>

  
  <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mt-[9px]" x-data="{ copied: false }">
    <div class="text-[#444] text-[.68rem] uppercase tracking-[.07em] mb-[10px]">Your Referral Link</div>
    <div class="addr-field">
      <input type="text" x-ref="refLink" value="<?php echo e(Auth::user()->ref_link); ?>" readonly
             class="flex-1 bg-transparent border-none outline-none font-sora text-[.72rem] text-[#888] select-all min-w-0">
      <button @click="navigator.clipboard.writeText($refs.refLink.value); copied = true; setTimeout(() => copied = false, 2000)"
              class="copy-btn flex-shrink-0">
        <i class="fa-regular fa-copy"></i>
        <span x-text="copied ? 'Copied!' : 'Copy'"></span>
      </button>
    </div>
  </div>

</div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<?php if(count($categoryAllocation) > 0): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('allocationChart');
    if (!ctx) return;
    const data   = <?php echo json_encode($categoryAllocation, 15, 512) ?>;
    const labels = Object.keys(data);
    const values = Object.values(data);
    const colorMap = {
        'Trading':      '#4a6cf7',
        'Investments':  '#6e8efb',
        'Copy Trading': '#f5c542',
        'Pre-IPO':      '#00d47c',
        'Stocks':       '#8B5CF6',
        'NFTs':         '#EC4899',
    };
    const colors = labels.map(l => colorMap[l] || '#333');
    new Chart(ctx, {
        type: 'doughnut',
        data: { labels, datasets: [{ data: values, backgroundColor: colors, borderColor: '#111', borderWidth: 2, hoverOffset: 4 }] },
        options: {
            responsive: true, maintainAspectRatio: true, cutout: '68%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0d0d0d', titleColor: '#fff', bodyColor: '#888',
                    borderColor: '#1e1e1e', borderWidth: 1, cornerRadius: 8, padding: 10,
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a,b)=>a+b,0);
                            const pct = ((context.raw/total)*100).toFixed(1);
                            return context.label + ': <?php echo e($userCurrencySymbol); ?>' + context.raw.toLocaleString(undefined,{minimumFractionDigits:2}) + ' (' + pct + '%)';
                        }
                    }
                }
            },
            animation: { animateRotate: true, duration: 700 }
        }
    });
});
</script>
<?php endif; ?>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/bitonomy/public_html/resources/views/user/profile.blade.php ENDPATH**/ ?>