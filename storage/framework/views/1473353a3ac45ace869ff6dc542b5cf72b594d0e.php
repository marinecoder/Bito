
<?php $__env->startSection('title', $title); ?>
<?php $__env->startSection('content'); ?>


<style>@keyframes  preloader-progress{from{width:0%}to{width:100%}}</style>
<div x-data="{loading:true}" x-show="loading" x-init="setTimeout(()=>loading=false,2000)"
     @chart-ready.window="loading=false"
     x-transition:leave="transition ease-in duration-300"
     x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-[60] bg-black flex items-center justify-center">
  <div class="flex flex-col items-center gap-5">
    <div class="relative">
      <div class="w-12 h-12 rounded-full border-[3px] border-[#1e1e1e] border-t-[#4a6cf7] animate-spin"></div>
      <div class="absolute inset-0 flex items-center justify-center">
        <div class="w-2 h-2 rounded-full bg-[#4a6cf7] animate-pulse"></div>
      </div>
    </div>
    <div class="text-center">
      <p class="text-white text-sm font-semibold tracking-wide">Loading Trading Platform</p>
      <p class="text-[#444] text-xs mt-1.5">Preparing your trading environment&hellip;</p>
    </div>
    <div class="w-48 h-[3px] rounded-full bg-[#1a1a1a] overflow-hidden">
      <div class="h-full bg-[#4a6cf7] rounded-full" style="animation:preloader-progress 2.5s ease-in-out forwards"></div>
    </div>
  </div>
</div>

<div class="inner-page">


<div class="inner-hdr">
  <div class="inner-back" onclick="history.back()"><i class="fa-solid fa-chevron-left"></i></div>
  <div class="inner-title">Trade</div>
  <a href="<?php echo e(route('user.trades.history')); ?>" class="ml-auto text-[#444] text-[.78rem] flex items-center gap-[5px] no-underline hover:text-[#888] transition-colors flex-shrink-0">
    <i class="fa-regular fa-clock text-[.72rem]"></i> History
  </a>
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


<div x-data="tradePanel()" x-init="init()">

  
  <div class="flex gap-[7px] overflow-x-auto pb-[3px] mb-[12px] hide-scroll">
    <template x-for="asset in allAssets.slice(0,12)" :key="asset.id">
      <button type="button" @click="selectedAssetId=asset.id; onAssetChange()"
              class="flex-shrink-0 px-[11px] py-[6px] rounded-[8px] text-[.76rem] font-medium border transition-colors"
              :class="selectedAssetId==asset.id ? 'bg-[rgba(74,108,247,.12)] border-[rgba(74,108,247,.4)] text-blue2' : 'bg-[#111] border-[#1e1e1e] text-[#444] hover:text-[#888]'"
              x-text="asset.symbol">
      </button>
    </template>
  </div>

  
  <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden mb-[12px]">
    <div class="flex items-center justify-between px-[14px] py-[10px] border-b border-[#1a1a1a]">
      <div class="flex items-center gap-[8px]">
        <i class="fa-solid fa-chart-candlestick text-[#444] text-[.8rem]"></i>
        <span class="text-[.84rem] font-medium truncate max-w-[160px]" x-text="selectedAsset ? selectedAsset.symbol+' — '+selectedAsset.name : 'Live Chart'"></span>
      </div>
      <div x-show="selectedAsset" x-cloak class="text-right flex-shrink-0 ml-2">
        <span class="font-sora font-bold text-[.88rem]" x-text="'<?php echo \App\Helpers\CurrencyHelper::getUserSymbol(); ?>'+formatPrice(selectedAsset?.price)"></span>
        <span class="text-[.7rem] ml-[4px]"
              :class="(selectedAsset?.price_change_pct_24h??0)>=0?'text-grn':'text-red2'"
              x-text="((selectedAsset?.price_change_pct_24h??0)>=0?'+':'')+Number(selectedAsset?.price_change_pct_24h??0).toFixed(2)+'%'"></span>
      </div>
    </div>
    <div id="tv_chart_wrapper" style="height:250px;">
      <div class="tradingview-widget-container" style="height:100%;width:100%">
        <div class="tradingview-widget-container__widget" style="height:100%;width:100%"></div>
        <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-advanced-chart.js" async>
        {"autosize":true,"symbol":"NASDAQ:AAPL","interval":"1","timezone":"Etc/UTC","theme":"dark","style":"1","locale":"en","backgroundColor":"rgba(17,17,17,1)","gridColor":"rgba(30,30,30,0.8)","allow_symbol_change":true,"hide_side_toolbar":true,"calendar":false,"studies":["MACD@tv-basicstudies"],"support_host":"https://www.tradingview.com"}
        </script>
      </div>
    </div>
  </div>

  
  <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden mb-[12px]">

    
    <div class="flex items-center justify-between px-[14px] py-[11px] border-b border-[#1a1a1a] flex-wrap gap-[8px]">
      <div class="flex items-center gap-[5px]">
        <button @click="isDemo=false"
                class="px-[10px] py-[5px] text-[.73rem] font-semibold rounded-[7px] border transition-colors"
                :class="!isDemo ? 'bg-[rgba(0,212,124,.1)] border-[rgba(0,212,124,.3)] text-grn' : 'bg-[#0d0d0d] border-[#1e1e1e] text-[#444]'">Live</button>
        <button @click="isDemo=true"
                class="px-[10px] py-[5px] text-[.73rem] font-semibold rounded-[7px] border transition-colors"
                :class="isDemo ? 'bg-[rgba(245,197,66,.1)] border-[rgba(245,197,66,.3)] text-ylw' : 'bg-[#0d0d0d] border-[#1e1e1e] text-[#444]'">Demo</button>
        <div class="ml-[8px] text-right">
          <div class="text-[.64rem] text-[#444]" x-text="isDemo?'Demo Bal':'Live Bal'"></div>
          <div class="font-sora font-bold text-[.82rem]" :class="isDemo?'text-ylw':'text-grn'">
            <span x-show="!isDemo"><?php echo \App\Helpers\CurrencyHelper::formatForUser(Auth::user()->account_bal); ?></span>
            <span x-show="isDemo" x-cloak><?php echo \App\Helpers\CurrencyHelper::formatForUser(Auth::user()->demo_bal); ?></span>
          </div>
        </div>
      </div>
      <div class="flex gap-[5px]">
        <button @click="tradeType='binary'"
                class="px-[10px] py-[5px] text-[.72rem] font-medium rounded-[7px] border transition-colors"
                :class="tradeType==='binary' ? 'bg-[rgba(74,108,247,.12)] border-[rgba(74,108,247,.4)] text-blue2' : 'bg-[#0d0d0d] border-[#1e1e1e] text-[#444]'">Binary</button>
        <button @click="tradeType='spot'"
                class="px-[10px] py-[5px] text-[.72rem] font-medium rounded-[7px] border transition-colors"
                :class="tradeType==='spot' ? 'bg-[rgba(74,108,247,.12)] border-[rgba(74,108,247,.4)] text-blue2' : 'bg-[#0d0d0d] border-[#1e1e1e] text-[#444]'">Spot</button>
      </div>
    </div>

    
    <template x-if="isDemo">
      <div class="px-[14px] py-[8px] bg-[rgba(245,197,66,.06)] border-b border-[rgba(245,197,66,.15)] text-[.72rem] text-ylw text-center">
        Demo Mode — Virtual funds, no real money at risk
      </div>
    </template>

    <form id="tradeForm" action="<?php echo e(route('trades.store')); ?>" method="POST" class="p-[14px] space-y-[11px]">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="trade_type" :value="tradeType">
      <input type="hidden" name="is_demo" :value="isDemo?1:0">
      <input type="hidden" name="action" x-ref="tradeAction">

      
      <div>
        <label class="block text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[7px]">Asset Class</label>
        <div class="flex flex-wrap gap-[6px]">
          <template x-for="cls in assetClasses" :key="cls.key">
            <button type="button" @click="filterClass=cls.key; filterAssets()"
                    class="px-[10px] py-[5px] text-[.72rem] font-medium rounded-[7px] border transition-colors"
                    :class="filterClass===cls.key ? 'bg-[rgba(74,108,247,.12)] border-[rgba(74,108,247,.4)] text-blue2' : 'bg-[#0d0d0d] border-[#1e1e1e] text-[#444] hover:text-[#888]'"
                    x-text="cls.label">
            </button>
          </template>
        </div>
      </div>

      
      <div x-data="{pickerOpen:false}" @click.outside="pickerOpen=false" class="relative">
        <label class="block text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[7px]">Select Asset</label>
        <input type="hidden" name="trading_asset_id" :value="selectedAssetId">
        <button type="button" @click="pickerOpen=!pickerOpen"
                class="w-full flex items-center gap-[9px] px-[13px] py-[11px] rounded-[9px] bg-[#0d0d0d] border text-[.82rem] text-white outline-none text-left transition-colors"
                :class="pickerOpen?'border-[rgba(74,108,247,.4)]':'border-[#1e1e1e]'">
          <template x-if="selectedAsset && selectedAsset.logo_url">
            <img :src="selectedAsset.logo_url" class="w-[18px] h-[18px] rounded-full flex-shrink-0" :alt="selectedAsset.symbol">
          </template>
          <template x-if="selectedAsset && !selectedAsset.logo_url">
            <span class="w-[18px] h-[18px] rounded-full bg-[rgba(74,108,247,.15)] text-blue2 text-[.6rem] font-bold flex items-center justify-center flex-shrink-0" x-text="selectedAsset.symbol.substring(0,2)"></span>
          </template>
          <template x-if="!selectedAsset">
            <span class="w-[18px] h-[18px] rounded-full bg-[#1a1a1a] flex-shrink-0"></span>
          </template>
          <span class="flex-1 truncate" x-text="selectedAsset ? selectedAsset.symbol+' — '+selectedAsset.name : '— Choose an asset —'"
                :class="selectedAsset?'text-white':'text-[#444]'"></span>
          <i class="fa-solid fa-chevron-down text-[#444] text-[.7rem] flex-shrink-0 transition-transform duration-200" :class="pickerOpen?'rotate-180':''"></i>
        </button>
        <div x-show="pickerOpen" x-cloak x-transition.opacity style="display:none"
             class="absolute z-50 mt-[4px] w-full max-h-[210px] overflow-y-auto rounded-[10px] bg-[#111] border border-[#1e1e1e] shadow-[0_10px_30px_rgba(0,0,0,.7)]">
          <template x-for="asset in filteredAssets" :key="asset.id">
            <button type="button" @click="selectedAssetId=asset.id; onAssetChange(); pickerOpen=false"
                    class="w-full flex items-center gap-[9px] px-[13px] py-[10px] hover:bg-[#1a1a1a] transition-colors"
                    :class="selectedAssetId==asset.id?'bg-[rgba(74,108,247,.07)]':''">
              <template x-if="asset.logo_url">
                <img :src="asset.logo_url" class="w-[18px] h-[18px] rounded-full flex-shrink-0" :alt="asset.symbol">
              </template>
              <template x-if="!asset.logo_url">
                <span class="w-[18px] h-[18px] rounded-full bg-[rgba(74,108,247,.15)] text-blue2 text-[.6rem] font-bold flex items-center justify-center flex-shrink-0" x-text="asset.symbol.substring(0,2)"></span>
              </template>
              <span class="text-[.82rem] font-medium flex-shrink-0" :class="selectedAssetId==asset.id?'text-blue2':'text-white'" x-text="asset.symbol"></span>
              <span class="text-[.72rem] text-[#444] truncate flex-1" x-text="asset.name"></span>
              <span class="text-[.72rem] font-medium flex-shrink-0"
                    :class="(asset.price_change_pct_24h??0)>=0?'text-grn':'text-red2'"
                    x-text="'<?php echo \App\Helpers\CurrencyHelper::getUserSymbol(); ?>'+formatPrice(asset.price)"></span>
            </button>
          </template>
          <div x-show="filteredAssets.length===0" class="px-[13px] py-[10px] text-[.75rem] text-[#444] text-center">No assets in this class</div>
        </div>
      </div>

      
      <div x-show="selectedAsset" x-cloak class="flex items-center justify-between bg-[#0d0d0d] border border-[#1e1e1e] rounded-[9px] px-[13px] py-[10px]">
        <div class="flex items-center gap-[7px]">
          <template x-if="selectedAsset && selectedAsset.logo_url">
            <img :src="selectedAsset.logo_url" class="w-[16px] h-[16px] rounded-full flex-shrink-0" :alt="selectedAsset.symbol">
          </template>
          <span class="text-[.72rem] text-[#444]">Entry Price</span>
        </div>
        <div>
          <span class="font-sora font-bold text-[.86rem]" x-text="'<?php echo \App\Helpers\CurrencyHelper::getUserSymbol(); ?>'+formatPrice(selectedAsset?.price)"></span>
          <span class="text-[.7rem] ml-[5px]"
                :class="(selectedAsset?.price_change_pct_24h??0)>=0?'text-grn':'text-red2'"
                x-text="((selectedAsset?.price_change_pct_24h??0)>=0?'+':'')+Number(selectedAsset?.price_change_pct_24h??0).toFixed(2)+'%'"></span>
        </div>
      </div>

      
      <div>
        <label class="block text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[7px]">Leverage</label>
        <input type="hidden" name="leverage" :value="leverage">
        <div class="grid grid-cols-6 gap-[6px]">
          <template x-for="lev in leverageOptions" :key="lev">
            <button type="button" @click="leverage=lev"
                    class="py-[8px] text-[.72rem] font-semibold rounded-[7px] border transition-colors text-center"
                    :class="leverage===lev ? 'bg-[rgba(74,108,247,.12)] border-[rgba(74,108,247,.4)] text-blue2' : 'bg-[#0d0d0d] border-[#1e1e1e] text-[#444] hover:text-[#888]'"
                    x-text="lev+'x'">
            </button>
          </template>
        </div>
      </div>

      
      <div x-show="tradeType==='binary'" x-cloak>
        <label class="block text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[7px]">Duration</label>
        <input type="hidden" name="duration" :value="duration">
        <div class="grid grid-cols-7 gap-[5px]">
          <template x-for="d in durationOptions" :key="d.value">
            <button type="button" @click="duration=d.value"
                    class="py-[8px] text-[.7rem] font-semibold rounded-[7px] border transition-colors text-center"
                    :class="duration===d.value ? 'bg-[rgba(74,108,247,.12)] border-[rgba(74,108,247,.4)] text-blue2' : 'bg-[#0d0d0d] border-[#1e1e1e] text-[#444] hover:text-[#888]'"
                    x-text="d.label">
            </button>
          </template>
        </div>
      </div>
      <template x-if="tradeType==='spot'">
        <p class="text-[.72rem] text-[#333] italic">Spot trades have no expiry — request close anytime, settled by admin.</p>
      </template>

      
      <div>
        <label class="block text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[7px]">Amount (<?php echo \App\Helpers\CurrencyHelper::getUserCode(); ?>)</label>
        <input type="number" name="amount" x-model.number="amount" step="0.01" min="1" required placeholder="0.00"
               class="form-inp w-full">
      </div>

      
      <div x-show="amount > 0 && leverage > 0" x-cloak class="bg-[#0d0d0d] border border-[#1e1e1e] rounded-[11px] p-[13px]">
        <div class="text-[.68rem] text-[#333] uppercase tracking-[.06em] mb-[9px]">Order Summary</div>
        <div class="flex justify-between text-[.8rem] mb-[6px]">
          <span class="text-[#444]">Est. Fee (0.1%)</span>
          <span class="font-sora" x-text="'<?php echo \App\Helpers\CurrencyHelper::getUserSymbol(); ?>'+(amount*0.001).toFixed(2)"></span>
        </div>
        <div class="flex justify-between text-[.8rem] mb-[6px]">
          <span class="text-[#444]">Leverage</span>
          <span x-text="leverage+'x'"></span>
        </div>
        <div class="flex justify-between text-[.8rem]">
          <span class="text-[#444]">Potential P/L</span>
          <div>
            <span class="font-sora font-medium text-grn" x-text="'+<?php echo \App\Helpers\CurrencyHelper::getUserSymbol(); ?>'+(amount*leverage/100).toFixed(2)"></span>
            <span class="text-[#333] mx-[4px]">/</span>
            <span class="font-sora font-medium text-red2" x-text="'-<?php echo \App\Helpers\CurrencyHelper::getUserSymbol(); ?>'+(amount*leverage/100).toFixed(2)"></span>
          </div>
        </div>
      </div>

      
      <div class="grid grid-cols-2 gap-[9px] pt-[2px]">
        <button type="button" @click="confirmTrade('buy')"
                class="w-full py-[13px] rounded-[12px] border-none bg-[#00d47c] text-black font-bold text-[.9rem] flex items-center justify-center gap-[7px] cursor-pointer hover:opacity-[.88] transition-opacity">
          <i class="fa-solid fa-arrow-up"></i> BUY / LONG
        </button>
        <button type="button" @click="confirmTrade('sell')"
                class="w-full py-[13px] rounded-[12px] border-none bg-[#ff4560] text-white font-bold text-[.9rem] flex items-center justify-center gap-[7px] cursor-pointer hover:opacity-[.88] transition-opacity">
          <i class="fa-solid fa-arrow-down"></i> SELL / SHORT
        </button>
      </div>

    </form>
  </div>

  
  <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden" x-data="{tradeTab:'open'}">
    <div class="flex items-center justify-between px-[14px] py-[11px] border-b border-[#1a1a1a]">
      <div class="text-[.84rem] font-medium">My Trades</div>
      <div class="flex gap-[6px]">
        <button @click="tradeTab='open'"
                class="px-[10px] py-[5px] text-[.72rem] font-medium rounded-[7px] border transition-colors"
                :class="tradeTab==='open'?'bg-[rgba(74,108,247,.12)] border-[rgba(74,108,247,.4)] text-blue2':'bg-[#0d0d0d] border-[#1e1e1e] text-[#444]'">
          Open (<?php echo e($tradesopen->total()); ?>)
        </button>
        <button @click="tradeTab='closed'"
                class="px-[10px] py-[5px] text-[.72rem] font-medium rounded-[7px] border transition-colors"
                :class="tradeTab==='closed'?'bg-[rgba(74,108,247,.12)] border-[rgba(74,108,247,.4)] text-blue2':'bg-[#0d0d0d] border-[#1e1e1e] text-[#444]'">
          Closed (<?php echo e($tradesclosed->total()); ?>)
        </button>
      </div>
    </div>

    
    <div x-show="tradeTab==='open'">
      <?php $__empty_1 = true; $__currentLoopData = $tradesopen; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <div class="px-[14px] py-[12px] border-b border-[#1a1a1a] last:border-b-0">
        <div class="flex items-center justify-between mb-[7px]">
          <div class="flex items-center gap-[6px] flex-wrap">
            <span class="font-medium text-[.86rem]"><?php echo e($trade->asset_name); ?></span>
            <span class="px-[6px] py-[2px] rounded-[5px] text-[.62rem] font-medium <?php echo e(($trade->trade_type??'binary')=='binary' ? 'bg-[rgba(74,108,247,.08)] text-blue2' : 'bg-[rgba(0,212,124,.08)] text-grn'); ?>">
              <?php echo e(ucfirst($trade->trade_type ?? 'binary')); ?>

            </span>
            <?php if($trade->is_demo): ?>
              <span class="px-[6px] py-[2px] rounded-[5px] text-[.62rem] font-medium bg-[rgba(245,197,66,.08)] text-ylw">DEMO</span>
            <?php endif; ?>
          </div>
          <span class="text-[.76rem] font-bold uppercase flex-shrink-0 <?php echo e($trade->action=='buy'?'text-grn':'text-red2'); ?>">
            <i class="fa-solid <?php echo e($trade->action=='buy'?'fa-arrow-up':'fa-arrow-down'); ?> text-[.65rem] mr-[2px]"></i><?php echo e($trade->action); ?>

          </span>
        </div>
        <div class="grid grid-cols-3 gap-[6px]">
          <div class="bg-[#0d0d0d] border border-[#1a1a1a] rounded-[8px] p-[8px]">
            <div class="text-[#444] text-[.6rem] uppercase tracking-[.05em] mb-[2px]">Amount</div>
            <div class="font-sora font-medium text-[.78rem]"><?php echo \App\Helpers\CurrencyHelper::formatForUser($trade->amount); ?></div>
          </div>
          <div class="bg-[#0d0d0d] border border-[#1a1a1a] rounded-[8px] p-[8px]">
            <div class="text-[#444] text-[.6rem] uppercase tracking-[.05em] mb-[2px]">Leverage</div>
            <div class="font-sora font-medium text-[.78rem]"><?php echo e($trade->leverage); ?>x</div>
          </div>
          <div class="bg-[#0d0d0d] border border-[#1a1a1a] rounded-[8px] p-[8px]">
            <div class="text-[#444] text-[.6rem] uppercase tracking-[.05em] mb-[2px]"><?php echo e(($trade->trade_type??'binary')=='spot'?'Status':'Expires'); ?></div>
            <?php if(($trade->trade_type??'binary')=='spot'): ?>
              <?php if($trade->close_requested_at): ?>
                <div class="text-[.7rem] text-ylw font-medium">Pending</div>
              <?php else: ?>
                <button type="button" onclick="requestCloseSpot(<?php echo e($trade->id); ?>)"
                        class="text-[.7rem] text-red2 font-medium bg-transparent border-none cursor-pointer p-0 leading-none">Close →</button>
              <?php endif; ?>
            <?php elseif($trade->expires_at): ?>
              <div class="trade-countdown font-sora text-[.75rem] text-blue2" data-expires="<?php echo e($trade->expires_at); ?>" data-trade-id="<?php echo e($trade->id); ?>">
                <?php echo e(\Carbon\Carbon::parse($trade->expires_at)->format('H:i:s')); ?>

              </div>
            <?php else: ?>
              <div class="text-[.7rem] text-[#333]">Auto</div>
            <?php endif; ?>
          </div>
        </div>
        <?php if($trade->entry_price): ?>
          <div class="mt-[6px] text-[.68rem] text-[#333]">Entry <span class="text-[#555] font-sora"><?php echo \App\Helpers\CurrencyHelper::formatForUser($trade->entry_price); ?></span></div>
        <?php endif; ?>
      </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <div class="py-[40px] text-center">
        <i class="fa-solid fa-chart-line text-[#1e1e1e] text-[2rem] block mb-[10px]"></i>
        <div class="text-[#333] text-[.8rem]">No open trades</div>
      </div>
      <?php endif; ?>
      <?php if($tradesopen->hasPages()): ?>
        <div class="px-[14px] py-[10px] border-t border-[#1a1a1a]"><?php echo e($tradesopen->links()); ?></div>
      <?php endif; ?>
    </div>

    
    <div x-show="tradeTab==='closed'" x-cloak>
      <?php $__empty_1 = true; $__currentLoopData = $tradesclosed; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <div class="px-[14px] py-[12px] border-b border-[#1a1a1a] last:border-b-0">
        <div class="flex items-center justify-between mb-[7px]">
          <div class="flex items-center gap-[6px] flex-wrap">
            <span class="font-medium text-[.86rem]"><?php echo e($trade->asset_name); ?></span>
            <?php if($trade->result=='WIN'): ?>
              <span class="px-[6px] py-[2px] rounded-[5px] text-[.62rem] font-medium bg-[rgba(0,212,124,.1)] text-grn">WIN</span>
            <?php elseif($trade->result=='LOSS'): ?>
              <span class="px-[6px] py-[2px] rounded-[5px] text-[.62rem] font-medium bg-[rgba(255,69,96,.1)] text-red2">LOSS</span>
            <?php else: ?>
              <span class="px-[6px] py-[2px] rounded-[5px] text-[.62rem] font-medium bg-[rgba(245,197,66,.08)] text-ylw"><?php echo e($trade->result ?? 'PENDING'); ?></span>
            <?php endif; ?>
            <?php if($trade->is_demo): ?>
              <span class="px-[6px] py-[2px] rounded-[5px] text-[.62rem] font-medium bg-[rgba(245,197,66,.08)] text-ylw">DEMO</span>
            <?php endif; ?>
          </div>
          <?php if($trade->profit_loss !== null): ?>
            <span class="font-sora font-bold text-[.86rem] flex-shrink-0 <?php echo e($trade->profit_loss>=0?'text-grn':'text-red2'); ?>">
              <?php echo e($trade->profit_loss>=0?'+':''); ?><?php echo \App\Helpers\CurrencyHelper::formatForUser($trade->profit_loss); ?>
            </span>
          <?php else: ?>
            <span class="text-[#333] text-[.8rem] flex-shrink-0">—</span>
          <?php endif; ?>
        </div>
        <div class="grid grid-cols-3 gap-[6px]">
          <div class="bg-[#0d0d0d] border border-[#1a1a1a] rounded-[8px] p-[8px]">
            <div class="text-[#444] text-[.6rem] uppercase tracking-[.05em] mb-[2px]">Amount</div>
            <div class="font-sora font-medium text-[.78rem]"><?php echo \App\Helpers\CurrencyHelper::formatForUser($trade->amount); ?></div>
          </div>
          <div class="bg-[#0d0d0d] border border-[#1a1a1a] rounded-[8px] p-[8px]">
            <div class="text-[#444] text-[.6rem] uppercase tracking-[.05em] mb-[2px]">Action</div>
            <div class="text-[.78rem] font-bold uppercase <?php echo e($trade->action=='buy'?'text-grn':'text-red2'); ?>"><?php echo e($trade->action); ?></div>
          </div>
          <div class="bg-[#0d0d0d] border border-[#1a1a1a] rounded-[8px] p-[8px]">
            <div class="text-[#444] text-[.6rem] uppercase tracking-[.05em] mb-[2px]">Settled</div>
            <div class="text-[.72rem] text-[#555]"><?php echo e($trade->settled_by ? ucfirst($trade->settled_by) : '—'); ?></div>
          </div>
        </div>
        <?php if($trade->entry_price || $trade->exit_price): ?>
          <div class="mt-[6px] text-[.68rem] text-[#333] flex gap-[10px]">
            <?php if($trade->entry_price): ?><span>Entry <span class="text-[#555] font-sora"><?php echo \App\Helpers\CurrencyHelper::formatForUser($trade->entry_price); ?></span></span><?php endif; ?>
            <?php if($trade->exit_price): ?><span>Exit <span class="text-[#555] font-sora"><?php echo \App\Helpers\CurrencyHelper::formatForUser($trade->exit_price); ?></span></span><?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <div class="py-[40px] text-center">
        <i class="fa-solid fa-clock-rotate-left text-[#1e1e1e] text-[2rem] block mb-[10px]"></i>
        <div class="text-[#333] text-[.8rem]">No closed trades</div>
      </div>
      <?php endif; ?>
      <?php if($tradesclosed->hasPages()): ?>
        <div class="px-[14px] py-[10px] border-t border-[#1a1a1a]"><?php echo e($tradesclosed->links()); ?></div>
      <?php endif; ?>
    </div>

  </div>

</div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<style>
.swal2-container{position:fixed!important;inset:0!important;display:flex!important;align-items:center!important;justify-content:center!important;z-index:99999!important;padding:16px!important}
.swal2-container.swal2-center>.swal2-popup{margin:auto!important}
.swal-dark-popup{background:#111!important;border:1px solid #1e1e1e!important;border-radius:16px!important;padding:24px!important;box-shadow:0 24px 60px rgba(0,0,0,.85)!important;max-width:360px!important;width:100%!important}
.swal-dark-popup .swal2-html-container{margin:0!important;padding:0!important;overflow:visible!important;background:transparent!important;color:#fff!important}
.swal-dark-popup .swal2-html-container span,
.swal-dark-popup .swal2-html-container div{background-color:transparent!important}
.swal-dark-popup .swal2-title{display:none!important}
.swal-dark-popup .swal2-icon{display:none!important}
.swal-dark-actions{display:flex!important;gap:9px!important;margin-top:4px!important;padding:0!important}
.swal-dark-confirm,.swal-dark-cancel{flex:1!important;padding:12px 0!important;border-radius:11px!important;font-size:.85rem!important;font-weight:700!important;border:none!important;cursor:pointer!important;transition:opacity .15s!important}
.swal-dark-confirm{background:#00d47c;color:#000!important}
.swal-dark-cancel{background:#1a1a1a!important;color:#555!important;border:1px solid #252525!important}
.swal-dark-confirm:hover,.swal-dark-cancel:hover{opacity:.85!important}
</style>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
<script>
function initChart(symbol) {
    symbol = symbol || 'NASDAQ:AAPL';
    var wrapper = document.getElementById('tv_chart_wrapper');
    if (!wrapper) return;
    wrapper.innerHTML = '';
    var container = document.createElement('div');
    container.className = 'tradingview-widget-container';
    container.style.cssText = 'height:100%;width:100%';
    var widgetDiv = document.createElement('div');
    widgetDiv.className = 'tradingview-widget-container__widget';
    widgetDiv.style.cssText = 'height:100%;width:100%';
    container.appendChild(widgetDiv);
    var script = document.createElement('script');
    script.type = 'text/javascript';
    script.src = 'https://s3.tradingview.com/external-embedding/embed-widget-advanced-chart.js';
    script.async = true;
    script.textContent = JSON.stringify({
        autosize:true, symbol:symbol, interval:'1', timezone:'Etc/UTC',
        theme:'dark', style:'1', locale:'en',
        backgroundColor:'rgba(17,17,17,1)', gridColor:'rgba(30,30,30,0.8)',
        allow_symbol_change:true, hide_side_toolbar:true, calendar:false,
        studies:['MACD@tv-basicstudies'], support_host:'https://www.tradingview.com'
    });
    container.appendChild(script);
    wrapper.appendChild(container);
    window.dispatchEvent(new Event('chart-ready'));
}
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() { window.dispatchEvent(new Event('chart-ready')); }, 1500);
});
</script>

<script>
function tradePanel() {
    return {
        isDemo: false,
        tradeType: 'binary',
        filterClass: 'crypto',
        selectedAssetId: '',
        selectedAsset: null,
        leverage: 5,
        duration: 5,
        amount: 0,
        leverageOptions: [2, 5, 10, 25, 50, 100],
        durationOptions: [
            {value:1,label:'1m'},{value:5,label:'5m'},{value:15,label:'15m'},
            {value:30,label:'30m'},{value:60,label:'1h'},{value:240,label:'4h'},{value:1440,label:'1d'}
        ],
        assetClasses: [
            {key:'crypto',label:'Crypto'},{key:'forex',label:'Forex'},
            {key:'stock',label:'Stocks'},{key:'etf',label:'ETFs'},{key:'index',label:'Indices'}
        ],
        allAssets: <?php echo json_encode($assets, 15, 512) ?>,
        filteredAssets: [],
        init() { this.filterAssets(); },
        filterAssets() {
            this.filteredAssets = this.allAssets.filter(a => a.asset_class === this.filterClass);
            if (this.selectedAssetId && !this.filteredAssets.find(a => a.id == this.selectedAssetId)) {
                this.selectedAssetId = ''; this.selectedAsset = null;
            }
        },
        onAssetChange() {
            const id = parseInt(this.selectedAssetId);
            this.selectedAsset = this.allAssets.find(a => a.id === id) || null;
            if (this.selectedAsset) this.updateChart(this.selectedAsset);
        },
        updateChart(asset) {
            let s = asset.symbol.toUpperCase().replace(/\//g,'').replace(/-/g,'').replace(/\s+/g,'');
            let tv = '';
            if (asset.asset_class==='crypto') { if (!s.endsWith('USDT')) s+='USDT'; tv='BINANCE:'+s; }
            else if (asset.asset_class==='forex') tv='FX:'+s;
            else if (asset.asset_class==='index') tv='TVC:'+s;
            else if (asset.asset_class==='etf')   tv='AMEX:'+s;
            else tv='NASDAQ:'+s;
            initChart(tv);
        },
        formatPrice(price) {
            if (!price) return '0.00';
            price = parseFloat(price);
            if (price >= 1) return price.toLocaleString('en-US',{minimumFractionDigits:2,maximumFractionDigits:2});
            if (price >= 0.01) return price.toFixed(4);
            return price.toFixed(6);
        },
        confirmTrade(action) {
            if (!this.selectedAssetId) {
                Swal.fire({
                    html: `<div style="text-align:center;padding:8px 0">
                        <div style="width:48px;height:48px;border-radius:50%;background:rgba(74,108,247,.12);border:1px solid rgba(74,108,247,.25);display:flex;align-items:center;justify-content:center;margin:0 auto 14px">
                            <svg width="22" height="22" fill="none" stroke="#4a6cf7" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        </div>
                        <div style="color:#fff;font-size:15px;font-weight:600;margin-bottom:6px">Select an Asset</div>
                        <div style="color:#555;font-size:13px">Please choose an asset before placing a trade.</div>
                    </div>`,
                    background:'#111', position:'center', showConfirmButton:true,
                    confirmButtonText:'OK', confirmButtonColor:'#4a6cf7',
                    customClass:{popup:'swal-dark-popup',confirmButton:'swal-dark-btn'}
                });
                return;
            }
            if (!this.amount || this.amount <= 0) {
                Swal.fire({
                    html: `<div style="text-align:center;padding:8px 0">
                        <div style="width:48px;height:48px;border-radius:50%;background:rgba(74,108,247,.12);border:1px solid rgba(74,108,247,.25);display:flex;align-items:center;justify-content:center;margin:0 auto 14px">
                            <svg width="22" height="22" fill="none" stroke="#4a6cf7" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        </div>
                        <div style="color:#fff;font-size:15px;font-weight:600;margin-bottom:6px">Enter Amount</div>
                        <div style="color:#555;font-size:13px">Please enter a valid trade amount.</div>
                    </div>`,
                    background:'#111', position:'center', showConfirmButton:true,
                    confirmButtonText:'OK', confirmButtonColor:'#4a6cf7',
                    customClass:{popup:'swal-dark-popup',confirmButton:'swal-dark-btn'}
                });
                return;
            }
            const modeLabel = this.isDemo ? ' · DEMO' : '';
            const typeLabel = this.tradeType === 'binary' ? 'Binary' : 'Spot';
            const profitLoss = (this.amount * this.leverage / 100).toFixed(2);
            const cs = '<?php echo \App\Helpers\CurrencyHelper::getUserSymbol(); ?>';
            const isBuy = action === 'buy';
            const accentColor = isBuy ? '#00d47c' : '#ff4560';
            const accentBg   = isBuy ? 'rgba(0,212,124,.1)' : 'rgba(255,69,96,.1)';
            const accentBd   = isBuy ? 'rgba(0,212,124,.25)' : 'rgba(255,69,96,.25)';
            const icon       = isBuy ? '↑' : '↓';
            const durLabel   = this.tradeType==='binary'
                ? this.durationOptions.find(d=>d.value===this.duration)?.label ?? '—'
                : 'No expiry';

            Swal.fire({
                html: `
                <div style="font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;padding:4px 0">
                  <!-- action badge -->
                  <div style="display:flex;align-items:center;justify-content:center;gap:9px;margin-bottom:18px">
                    <div style="width:42px;height:42px;border-radius:50%;background:${accentBg};border:1px solid ${accentBd};display:flex;align-items:center;justify-content:center;font-size:18px;color:${accentColor};font-weight:700">${icon}</div>
                    <div style="text-align:left">
                      <div style="color:#fff;font-size:15px;font-weight:700;letter-spacing:.01em">Confirm ${action.toUpperCase()} ${typeLabel}${modeLabel}</div>
                      <div style="color:#555;font-size:12px;margin-top:2px">${this.selectedAsset.symbol} &mdash; ${this.selectedAsset.name}</div>
                    </div>
                  </div>
                  <!-- rows -->
                  <div style="background:#0d0d0d;border:1px solid #1e1e1e;border-radius:11px;overflow:hidden;margin-bottom:14px">
                    <div style="display:flex;justify-content:space-between;padding:10px 14px;border-bottom:1px solid #1a1a1a">
                      <span style="color:#444;font-size:12px">Entry Price</span>
                      <span style="color:#fff;font-size:12px;font-weight:600">${cs}${this.formatPrice(this.selectedAsset.price)}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;padding:10px 14px;border-bottom:1px solid #1a1a1a">
                      <span style="color:#444;font-size:12px">Amount</span>
                      <span style="color:#fff;font-size:12px;font-weight:600">${cs}${Number(this.amount).toFixed(2)}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;padding:10px 14px;border-bottom:1px solid #1a1a1a">
                      <span style="color:#444;font-size:12px">Leverage</span>
                      <span style="color:#6e8efb;font-size:12px;font-weight:700">${this.leverage}x</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;padding:10px 14px;border-bottom:1px solid #1a1a1a">
                      <span style="color:#444;font-size:12px">Duration</span>
                      <span style="color:#fff;font-size:12px">${durLabel}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 14px">
                      <span style="color:#444;font-size:12px">Potential P/L</span>
                      <div>
                        <span style="color:#00d47c;font-size:12px;font-weight:700">+${cs}${profitLoss}</span>
                        <span style="color:#333;margin:0 4px;font-size:12px">/</span>
                        <span style="color:#ff4560;font-size:12px;font-weight:700">-${cs}${profitLoss}</span>
                      </div>
                    </div>
                  </div>
                  ${this.isDemo ? '<div style="background:rgba(245,197,66,.07);border:1px solid rgba(245,197,66,.18);border-radius:8px;padding:8px 12px;color:#f5c542;font-size:11px;text-align:center;margin-bottom:2px">Demo Mode — no real funds used</div>' : ''}
                </div>`,
                background: '#111',
                position: 'center',
                showCancelButton: true,
                confirmButtonText: `${icon} ${action.toUpperCase()} Now`,
                cancelButtonText: 'Cancel',
                customClass: {
                    popup:         'swal-dark-popup',
                    confirmButton: 'swal-dark-confirm',
                    cancelButton:  'swal-dark-cancel',
                    actions:       'swal-dark-actions'
                },
                buttonsStyling: false
            }).then((result) => {
                if (result.isConfirmed) {
                    this.$refs.tradeAction.value = action;
                    document.getElementById('tradeForm').submit();
                }
            });

            // Patch confirm button color after render (customClass can't bind runtime vars)
            setTimeout(() => {
                const btn = document.querySelector('.swal-dark-confirm');
                if (btn) btn.style.background = accentColor;
                if (btn && !isBuy) btn.style.color = '#fff';
            }, 0);
        }
    };
}
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const countdowns = document.querySelectorAll('.trade-countdown');
    if (!countdowns.length) return;
    setInterval(function() {
        countdowns.forEach(function(el) {
            const diff = new Date(el.dataset.expires).getTime() - Date.now();
            if (diff <= 0) {
                el.textContent = 'Settling...';
                el.style.color = '#f5c542';
                if (!el.dataset.processing) {
                    el.dataset.processing = 'true';
                    fetch("<?php echo e(route('trades.process')); ?>", {
                        method:'POST',
                        headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'<?php echo e(csrf_token()); ?>'},
                        body:JSON.stringify({trade_id: el.dataset.tradeId})
                    }).then(r=>r.json()).then(data=>{ if(data.success) setTimeout(()=>location.reload(),1500); });
                }
                return;
            }
            const h=Math.floor(diff/3600000), m=Math.floor((diff%3600000)/60000), s=Math.floor((diff%60000)/1000);
            el.textContent = (h>0?h+'h ':'')+m+'m '+s+'s';
        });
    }, 1000);
});
</script>

<script>
function requestCloseSpot(tradeId) {
    Swal.fire({
        html: `<div style="font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;text-align:center;padding:4px 0">
            <div style="width:46px;height:46px;border-radius:50%;background:rgba(255,69,96,.1);border:1px solid rgba(255,69,96,.25);display:flex;align-items:center;justify-content:center;margin:0 auto 14px;font-size:19px;color:#ff4560">↓</div>
            <div style="color:#fff;font-size:15px;font-weight:700;margin-bottom:7px">Request Close?</div>
            <div style="color:#555;font-size:13px;line-height:1.6">This will send a close request to admin.<br>Your trade will be settled at current price.</div>
        </div>`,
        background: '#111',
        position: 'center',
        showCancelButton: true,
        confirmButtonText: 'Yes, Request Close',
        cancelButtonText: 'Cancel',
        customClass: {
            popup: 'swal-dark-popup',
            confirmButton: 'swal-dark-confirm',
            cancelButton: 'swal-dark-cancel',
            actions: 'swal-dark-actions'
        },
        buttonsStyling: false
    }).then((result) => {
        if (result.isConfirmed) {
            fetch("<?php echo e(route('trades.requestClose')); ?>", {
                method:'POST',
                headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'<?php echo e(csrf_token()); ?>'},
                body:JSON.stringify({trade_id:tradeId})
            }).then(r=>r.json()).then(data=>{
                if (data.success) {
                    Swal.fire({
                        html:`<div style="text-align:center;padding:8px 0"><div style="color:#00d47c;font-size:32px;margin-bottom:10px">✓</div><div style="color:#fff;font-size:15px;font-weight:700;margin-bottom:6px">Submitted</div><div style="color:#555;font-size:13px">${data.message}</div></div>`,
                        background:'#111',confirmButtonText:'OK',confirmButtonColor:'#00d47c',
                        customClass:{popup:'swal-dark-popup',confirmButton:'swal-dark-confirm',actions:'swal-dark-actions'},buttonsStyling:false
                    }).then(()=>location.reload());
                } else {
                    Swal.fire({
                        html:`<div style="text-align:center;padding:8px 0"><div style="color:#ff4560;font-size:32px;margin-bottom:10px">✕</div><div style="color:#fff;font-size:15px;font-weight:700;margin-bottom:6px">Error</div><div style="color:#555;font-size:13px">${data.message}</div></div>`,
                        background:'#111',confirmButtonText:'OK',confirmButtonColor:'#ff4560',
                        customClass:{popup:'swal-dark-popup',confirmButton:'swal-dark-confirm',actions:'swal-dark-actions'},buttonsStyling:false
                    });
                }
            });
        }
    });
    setTimeout(()=>{ const b=document.querySelector('.swal-dark-confirm'); if(b){b.style.background='#ff4560';b.style.color='#fff';} },0);
}
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\llanebk\resources\views\user\trades\trade.blade.php ENDPATH**/ ?>