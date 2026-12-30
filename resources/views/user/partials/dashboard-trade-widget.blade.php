{{--
    Desktop-only inline trade widget for the dashboard.
    - Hidden on screens < 1024px (mobile keeps the existing dashboard layout)
    - Two-column: TradingView chart (left) + Buy/Sell/Convert form (right)
    - Reuses existing POST route: trades.store
    - Convert pill simply navigates to the existing /convert page
--}}
@if(!empty($assets) && count($assets))
<div class="px-[18px] pt-[10px] pb-[18px]">
  <div x-data="dashTradePanel()" x-init="init()"
       class="bg-[#111] border border-[#1e1e1e] rounded-[14px] overflow-hidden grid grid-cols-1"
       :class="chartVisible ? 'lg:grid-cols-[1fr_380px]' : 'lg:grid-cols-1'">

    {{-- ── LEFT: chart ───────────────────────────────────────────── --}}
    <div x-show="chartVisible" x-cloak class="border-r border-[#1a1a1a] flex flex-col">
      <div class="flex items-center justify-between px-[16px] py-[12px] border-b border-[#1a1a1a]">
        <div class="flex items-center gap-[10px]">
          <i class="fa-solid fa-chart-candlestick text-[#555] text-[.85rem]"></i>
          <span class="text-[.92rem] font-semibold tracking-[-0.01em]">Trade</span>
          <span class="text-[#333] text-[.78rem]" x-text="selectedAsset ? '· '+selectedAsset.symbol+' — '+selectedAsset.name : ''"></span>
        </div>
        <div class="flex items-center gap-[10px]">
          <div x-show="selectedAsset" x-cloak class="text-right">
            <span class="font-sora font-bold text-[.9rem]" x-text="'@userCurrency'+formatPrice(selectedAsset?.price)"></span>
            <span class="text-[.7rem] ml-[5px]"
                  :class="(selectedAsset?.price_change_pct_24h??0)>=0?'text-grn':'text-red2'"
                  x-text="((selectedAsset?.price_change_pct_24h??0)>=0?'+':'')+Number(selectedAsset?.price_change_pct_24h??0).toFixed(2)+'%'"></span>
          </div>
          <button type="button" @click="toggleChart()"
                  class="px-[10px] py-[5px] text-[.72rem] font-medium rounded-[7px] border border-[#1e1e1e] bg-[#0d0d0d] text-[#888] hover:text-white transition-colors flex items-center gap-[6px]">
            <i class="fa-solid" :class="chartVisible?'fa-eye-slash':'fa-eye'"></i>
            <span x-text="chartVisible?'Hide chart':'Show chart'"></span>
          </button>
        </div>
      </div>
      <div id="dash_tv_wrapper" class="h-[360px] lg:h-[560px] w-full">
        <div class="tradingview-widget-container" style="height:100%;width:100%">
          <div class="tradingview-widget-container__widget" style="height:100%;width:100%"></div>
        </div>
      </div>
    </div>

    {{-- ── RIGHT: form panel ─────────────────────────────────────── --}}
    <div class="flex flex-col" :class="!chartVisible ? 'lg:max-w-[440px] lg:mx-auto w-full' : ''">

      {{-- Header (when chart is hidden, expose toggle here too) --}}
      <div x-show="!chartVisible" x-cloak class="flex items-center justify-between px-[16px] py-[12px] border-b border-[#1a1a1a]">
        <span class="text-[.92rem] font-semibold tracking-[-0.01em]">Trade</span>
        <button type="button" @click="toggleChart()"
                class="px-[10px] py-[5px] text-[.72rem] font-medium rounded-[7px] border border-[#1e1e1e] bg-[#0d0d0d] text-[#888] hover:text-white transition-colors flex items-center gap-[6px]">
          <i class="fa-solid fa-eye"></i><span>Show chart</span>
        </button>
      </div>

      {{-- Buy / Sell / Convert switcher --}}
      <div class="px-[16px] pt-[14px]">
        <div class="grid grid-cols-3 gap-[6px] bg-[#0d0d0d] border border-[#1e1e1e] rounded-[10px] p-[4px]">
          <button type="button" @click="action='buy'"
                  class="py-[8px] text-[.78rem] font-semibold rounded-[7px] transition-colors"
                  :class="action==='buy' ? 'bg-[#00d47c] text-black' : 'text-[#888] hover:text-white'">Buy</button>
          <button type="button" @click="action='sell'"
                  class="py-[8px] text-[.78rem] font-semibold rounded-[7px] transition-colors"
                  :class="action==='sell' ? 'bg-[#ff4560] text-white' : 'text-[#888] hover:text-white'">Sell</button>
          <a href="{{ route('user.convert') }}"
             class="py-[8px] text-[.78rem] font-semibold rounded-[7px] text-center text-[#888] hover:text-white no-underline transition-colors">Convert</a>
        </div>
      </div>

      {{-- Hidden form posted on confirm --}}
      <form id="dashTradeForm" action="{{ route('trades.store') }}" method="POST" class="px-[16px] py-[14px] space-y-[12px] flex-1">
        @csrf
        <input type="hidden" name="trade_type" value="binary">
        <input type="hidden" name="is_demo" value="0">
        <input type="hidden" name="action" :value="action">
        <input type="hidden" name="trading_asset_id" :value="selectedAssetId">
        <input type="hidden" name="leverage" :value="leverage">
        <input type="hidden" name="duration" :value="duration">
        <input type="hidden" name="amount" :value="amount">

        {{-- Trade type (asset class filter) --}}
        <div>
          <label class="block text-[.7rem] text-[#666] mb-[6px]">Trade type</label>
          <div class="relative">
            <select x-model="filterClass" @change="filterAssets(); autoSelectFirst()"
                    class="w-full appearance-none bg-[#0d0d0d] border border-[#1e1e1e] rounded-[9px] px-[13px] py-[11px] text-[.85rem] text-white outline-none focus:border-[rgba(74,108,247,.5)] cursor-pointer">
              <template x-for="cls in assetClasses" :key="cls.key">
                <option :value="cls.key" x-text="cls.label"></option>
              </template>
            </select>
            <i class="fa-solid fa-chevron-down text-[#444] text-[.7rem] absolute right-[14px] top-1/2 -translate-y-1/2 pointer-events-none"></i>
          </div>
        </div>

        {{-- Amount + asset chip --}}
        <div>
          <label class="block text-[.7rem] text-[#666] mb-[6px]">Amount</label>
          <div class="flex bg-[#0d0d0d] border border-[#1e1e1e] rounded-[9px] overflow-hidden focus-within:border-[rgba(74,108,247,.5)]">
            <input type="number" x-model.number="amount" step="0.01" min="0" placeholder="0.00"
                   class="flex-1 bg-transparent border-0 outline-none px-[13px] py-[11px] text-[.95rem] font-sora text-white placeholder-[#444]">
            <button type="button" @click="pickerOpen=!pickerOpen"
                    class="flex items-center gap-[7px] px-[12px] border-l border-[#1e1e1e] bg-[#0a0a0a] hover:bg-[#161616] transition-colors">
              <template x-if="selectedAsset && selectedAsset.logo_url">
                <img :src="selectedAsset.logo_url" class="w-[18px] h-[18px] rounded-full" :alt="selectedAsset.symbol">
              </template>
              <template x-if="selectedAsset && !selectedAsset.logo_url">
                <span class="w-[18px] h-[18px] rounded-full bg-[rgba(74,108,247,.15)] text-blue2 text-[.55rem] font-bold flex items-center justify-center" x-text="selectedAsset.symbol.substring(0,2)"></span>
              </template>
              <span class="text-[.82rem] font-semibold text-white" x-text="selectedAsset ? selectedAsset.symbol : '—'"></span>
              <i class="fa-solid fa-chevron-down text-[#666] text-[.65rem] transition-transform" :class="pickerOpen?'rotate-180':''"></i>
            </button>
          </div>

          {{-- Searchable asset dropdown --}}
          <div x-show="pickerOpen" x-cloak @click.outside="pickerOpen=false" x-transition.opacity
               class="relative">
            <div class="absolute z-50 mt-[6px] w-full bg-[#111] border border-[#1e1e1e] rounded-[10px] shadow-[0_18px_40px_rgba(0,0,0,.7)] overflow-hidden">
              <div class="p-[10px] border-b border-[#1a1a1a]">
                <div class="flex items-center gap-[8px] bg-[#0d0d0d] border border-[#1e1e1e] rounded-[8px] px-[11px] py-[8px]">
                  <i class="fa-solid fa-magnifying-glass text-[#444] text-[.72rem]"></i>
                  <input type="text" x-model="search" x-ref="searchInput" placeholder="Search assets..."
                         class="flex-1 bg-transparent border-0 outline-none text-[.78rem] text-white placeholder-[#444]">
                </div>
              </div>
              <div class="max-h-[260px] overflow-y-auto">
                <template x-for="asset in searchedAssets" :key="asset.id">
                  <button type="button" @click="selectAsset(asset)"
                          class="w-full flex items-center gap-[10px] px-[13px] py-[10px] hover:bg-[#1a1a1a] transition-colors text-left"
                          :class="selectedAssetId==asset.id?'bg-[rgba(74,108,247,.07)]':''">
                    <template x-if="asset.logo_url">
                      <img :src="asset.logo_url" class="w-[22px] h-[22px] rounded-full flex-shrink-0" :alt="asset.symbol">
                    </template>
                    <template x-if="!asset.logo_url">
                      <span class="w-[22px] h-[22px] rounded-full bg-[rgba(74,108,247,.15)] text-blue2 text-[.6rem] font-bold flex items-center justify-center flex-shrink-0" x-text="asset.symbol.substring(0,2)"></span>
                    </template>
                    <div class="flex-1 min-w-0">
                      <div class="flex items-center gap-[6px]">
                        <span class="text-[.82rem] font-semibold text-white" x-text="asset.symbol"></span>
                        <span class="text-[.7rem] text-[#555] truncate" x-text="asset.name"></span>
                      </div>
                      <div class="text-[.68rem] text-[#444]" x-text="(asset.asset_class||'').toUpperCase()"></div>
                    </div>
                    <div class="text-right flex-shrink-0">
                      <div class="font-sora text-[.78rem] text-white" x-text="'@userCurrency'+formatPrice(asset.price)"></div>
                      <div class="text-[.66rem]"
                           :class="(asset.price_change_pct_24h??0)>=0?'text-grn':'text-red2'"
                           x-text="((asset.price_change_pct_24h??0)>=0?'+':'')+Number(asset.price_change_pct_24h??0).toFixed(2)+'%'"></div>
                    </div>
                  </button>
                </template>
                <div x-show="searchedAssets.length===0" class="px-[14px] py-[18px] text-[.76rem] text-[#444] text-center">No assets found</div>
              </div>
            </div>
          </div>
        </div>

        {{-- Captions: balance + price --}}
        <div class="flex items-center justify-between text-[.72rem]">
          <div class="text-[#555]">
            Available balance · <span class="text-white font-sora">@money(Auth::user()->account_bal)</span>
          </div>
          <div class="text-[#555]" x-show="selectedAsset" x-cloak>
            <span x-text="selectedAsset?.symbol"></span> price · <span class="text-white font-sora" x-text="'@userCurrency'+formatPrice(selectedAsset?.price)"></span>
          </div>
        </div>

        {{-- Leverage slider --}}
        <div class="bg-[#0d0d0d] border border-[#1e1e1e] rounded-[10px] p-[12px]">
          <div class="flex items-center justify-between mb-[10px]">
            <span class="text-[.72rem] text-[#666]">Leverage</span>
            <span class="text-[.78rem] font-bold text-blue2 px-[10px] py-[3px] rounded-[6px] bg-[rgba(74,108,247,.12)]"
                  x-text="leverage+'x'"></span>
          </div>
          <input type="range" min="0" :max="leverageOptions.length-1" step="1"
                 :value="leverageOptions.indexOf(leverage)"
                 @input="leverage=leverageOptions[parseInt($event.target.value)]"
                 class="w-full h-[4px] appearance-none bg-[#1e1e1e] rounded-full outline-none dash-leverage-range">
          <div class="flex justify-between mt-[8px] text-[.65rem] text-[#444]">
            <template x-for="lev in leverageOptions" :key="lev">
              <button type="button" @click="leverage=lev"
                      class="px-[5px] hover:text-white transition-colors"
                      :class="leverage===lev ? 'text-blue2 font-bold' : ''"
                      x-text="lev+'x'"></button>
            </template>
          </div>
        </div>

        {{-- TP/SL toggle row --}}
        <div class="flex items-center justify-between">
          <label class="flex items-center gap-[8px] cursor-pointer select-none">
            <input type="checkbox" x-model="useTpSl" class="w-[15px] h-[15px] accent-blue2">
            <span class="text-[.78rem] text-[#ccc]">Use TP/SL</span>
          </label>
          <button type="button" @click="setWithAi()" :disabled="!selectedAsset"
                  class="px-[10px] py-[5px] text-[.7rem] font-medium rounded-[7px] border border-[#1e1e1e] bg-[#0d0d0d] text-[#888] hover:text-white disabled:opacity-40 disabled:cursor-not-allowed transition-colors flex items-center gap-[5px]">
            <i class="fa-solid fa-wand-magic-sparkles text-[.65rem]"></i> Set with AI
          </button>
        </div>

        {{-- TP/SL inputs --}}
        <div x-show="useTpSl" x-cloak class="grid grid-cols-2 gap-[8px]">
          <div>
            <label class="block text-[.65rem] text-[#666] mb-[4px]">Stop Loss</label>
            <input type="number" x-model.number="stopLoss" step="0.0001" min="0" placeholder="0.00"
                   class="w-full bg-[#0d0d0d] border border-[#1e1e1e] rounded-[8px] px-[11px] py-[9px] text-[.82rem] font-sora text-white outline-none focus:border-[rgba(255,69,96,.4)]">
          </div>
          <div>
            <label class="block text-[.65rem] text-[#666] mb-[4px]">Take Profit</label>
            <input type="number" x-model.number="takeProfit" step="0.0001" min="0" placeholder="0.00"
                   class="w-full bg-[#0d0d0d] border border-[#1e1e1e] rounded-[8px] px-[11px] py-[9px] text-[.82rem] font-sora text-white outline-none focus:border-[rgba(0,212,124,.4)]">
          </div>
        </div>

        {{-- Duration --}}
        <div>
          <label class="block text-[.7rem] text-[#666] mb-[6px]">Duration</label>
          <div class="relative">
            <select x-model.number="duration"
                    class="w-full appearance-none bg-[#0d0d0d] border border-[#1e1e1e] rounded-[9px] px-[13px] py-[11px] text-[.85rem] text-white outline-none focus:border-[rgba(74,108,247,.5)] cursor-pointer">
              <template x-for="d in durationOptions" :key="d.value">
                <option :value="d.value" x-text="d.label"></option>
              </template>
            </select>
            <i class="fa-solid fa-chevron-down text-[#444] text-[.7rem] absolute right-[14px] top-1/2 -translate-y-1/2 pointer-events-none"></i>
          </div>
        </div>

        {{-- CTA --}}
        <button type="button" @click="confirmTrade()"
                :class="action==='buy' ? 'bg-[#00d47c] text-black' : 'bg-[#ff4560] text-white'"
                class="w-full py-[14px] rounded-[12px] border-none font-bold text-[.92rem] cursor-pointer hover:opacity-[.9] transition-opacity flex items-center justify-center gap-[8px]">
          <i class="fa-solid" :class="action==='buy'?'fa-arrow-up':'fa-arrow-down'"></i>
          <span x-text="(action==='buy'?'Buy':'Sell')+(selectedAsset?(' '+selectedAsset.symbol):'')"></span>
        </button>
      </form>
    </div>
  </div>
</div>

@push('scripts')
{{-- SweetAlert2 (only loaded by widget if absent on page) --}}
<script>
if (typeof Swal === 'undefined') {
  var s = document.createElement('script');
  s.src = 'https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js';
  document.head.appendChild(s);
}
</script>
<style>
.swal2-container{position:fixed!important;inset:0!important;display:flex!important;align-items:center!important;justify-content:center!important;z-index:99999!important;padding:16px!important;background:rgba(0,0,0,.55)!important}
.swal2-container.swal2-center>.swal2-popup{margin:auto!important}
.swal-dark-popup{background:#111!important;border:1px solid #1e1e1e!important;border-radius:16px!important;padding:24px!important;box-shadow:0 24px 60px rgba(0,0,0,.85)!important;max-width:380px!important;width:100%!important;color:#fff!important}
.swal-dark-popup .swal2-html-container{margin:0!important;padding:0!important;overflow:visible!important;background:transparent!important;color:#fff!important}
.swal-dark-popup .swal2-html-container span,
.swal-dark-popup .swal2-html-container div{background-color:transparent!important}
.swal-dark-popup .swal2-title,.swal-dark-popup .swal2-icon{display:none!important}
.swal-dark-actions{display:flex!important;gap:9px!important;margin-top:6px!important;padding:0!important;background:transparent!important}
.swal-dark-confirm,.swal-dark-cancel{flex:1!important;padding:12px 0!important;border-radius:11px!important;font-size:.85rem!important;font-weight:700!important;border:none!important;cursor:pointer!important}
.swal-dark-confirm{background:#00d47c;color:#000!important}
.swal-dark-cancel{background:#1a1a1a!important;color:#888!important;border:1px solid #252525!important}
.dash-leverage-range{-webkit-appearance:none;appearance:none;background:linear-gradient(to right,#4a6cf7 0%,#4a6cf7 var(--lev-pct,40%),#1e1e1e var(--lev-pct,40%),#1e1e1e 100%)}
.dash-leverage-range::-webkit-slider-thumb{-webkit-appearance:none;appearance:none;width:18px;height:18px;border-radius:50%;background:#fff;border:3px solid #4a6cf7;cursor:pointer;box-shadow:0 2px 6px rgba(0,0,0,.5)}
.dash-leverage-range::-moz-range-thumb{width:18px;height:18px;border-radius:50%;background:#fff;border:3px solid #4a6cf7;cursor:pointer}
</style>

<script>
function dashInitChart(symbol) {
  var wrapper = document.getElementById('dash_tv_wrapper');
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
    autosize:true, symbol:symbol||'BINANCE:BTCUSDT', interval:'15', timezone:'Etc/UTC',
    theme:'dark', style:'1', locale:'en',
    backgroundColor:'rgba(17,17,17,1)', gridColor:'rgba(30,30,30,0.8)',
    allow_symbol_change:true, hide_side_toolbar:false, calendar:false,
    studies:['MACD@tv-basicstudies'], support_host:'https://www.tradingview.com'
  });
  container.appendChild(script);
  wrapper.appendChild(container);
}

function dashTradePanel() {
  return {
    chartVisible: true,
    action: 'buy',
    filterClass: 'crypto',
    selectedAssetId: '',
    selectedAsset: null,
    pickerOpen: false,
    search: '',
    leverage: 5,
    duration: 5,
    amount: 0,
    useTpSl: false,
    stopLoss: 0,
    takeProfit: 0,
    leverageOptions: [2, 5, 10, 25, 50, 100],
    durationOptions: [
      {value:1,label:'1 minute'}, {value:5,label:'5 minutes'}, {value:15,label:'15 minutes'},
      {value:30,label:'30 minutes'}, {value:60,label:'1 hour'}, {value:240,label:'4 hours'}, {value:1440,label:'1 day'}
    ],
    assetClasses: [
      {key:'crypto',label:'Crypto'}, {key:'forex',label:'Forex'},
      {key:'stock',label:'Stocks'}, {key:'etf',label:'ETFs'}, {key:'index',label:'Indices'}
    ],
    allAssets: @json($assets),
    filteredAssets: [],

    init() {
      // Restore "hide chart" preference
      try { this.chartVisible = localStorage.getItem('dashTradeChartVisible') !== '0'; } catch(e) {}
      this.filterAssets();
      this.autoSelectFirst();
      this.$watch('leverage', () => this.updateRangeBg());
      this.updateRangeBg();
      // Initial chart render (a tick after DOM settles)
      this.$nextTick(() => { if (this.chartVisible && this.selectedAsset) this.updateChart(this.selectedAsset); });
      // Refocus search input when picker opens
      this.$watch('pickerOpen', (v) => { if (v) this.$nextTick(() => this.$refs.searchInput && this.$refs.searchInput.focus()); });
    },
    toggleChart() {
      this.chartVisible = !this.chartVisible;
      try { localStorage.setItem('dashTradeChartVisible', this.chartVisible ? '1' : '0'); } catch(e) {}
      if (this.chartVisible) this.$nextTick(() => this.selectedAsset && this.updateChart(this.selectedAsset));
    },
    filterAssets() {
      this.filteredAssets = this.allAssets.filter(a => a.asset_class === this.filterClass);
    },
    autoSelectFirst() {
      const inClass = this.filteredAssets;
      if (inClass.length && (!this.selectedAsset || this.selectedAsset.asset_class !== this.filterClass)) {
        this.selectAsset(inClass[0]);
      }
    },
    selectAsset(asset) {
      this.selectedAssetId = asset.id;
      this.selectedAsset = asset;
      this.pickerOpen = false;
      if (this.chartVisible) this.updateChart(asset);
    },
    get searchedAssets() {
      const q = (this.search || '').toLowerCase().trim();
      if (!q) return this.filteredAssets;
      return this.filteredAssets.filter(a =>
        (a.symbol || '').toLowerCase().includes(q) ||
        (a.name   || '').toLowerCase().includes(q));
    },
    updateChart(asset) {
      let s = (asset.symbol || '').toUpperCase().replace(/[\/\-\s]/g, '');
      let tv = '';
      if (asset.asset_class === 'crypto')      { if (!s.endsWith('USDT')) s += 'USDT'; tv = 'BINANCE:' + s; }
      else if (asset.asset_class === 'forex')  tv = 'FX:' + s;
      else if (asset.asset_class === 'index')  tv = 'TVC:' + s;
      else if (asset.asset_class === 'etf')    tv = 'AMEX:' + s;
      else                                     tv = 'NASDAQ:' + s;
      dashInitChart(tv);
    },
    updateRangeBg() {
      const idx = this.leverageOptions.indexOf(this.leverage);
      const pct = (idx / (this.leverageOptions.length - 1)) * 100;
      this.$el.querySelectorAll('.dash-leverage-range').forEach(el => el.style.setProperty('--lev-pct', pct + '%'));
    },
    setWithAi() {
      if (!this.selectedAsset || !this.selectedAsset.price) return;
      const p = parseFloat(this.selectedAsset.price);
      if (this.action === 'buy') {
        this.takeProfit = +(p * 1.015).toFixed(6);
        this.stopLoss   = +(p * 0.99).toFixed(6);
      } else {
        this.takeProfit = +(p * 0.985).toFixed(6);
        this.stopLoss   = +(p * 1.01).toFixed(6);
      }
      this.useTpSl = true;
    },
    formatPrice(price) {
      if (!price) return '0.00';
      price = parseFloat(price);
      if (price >= 1)    return price.toLocaleString('en-US',{minimumFractionDigits:2,maximumFractionDigits:2});
      if (price >= 0.01) return price.toFixed(4);
      return price.toFixed(6);
    },
    dashAlert(title, msg) {
      if (typeof Swal === 'undefined') { alert(title + '\n' + msg); return; }
      Swal.fire({
        html:`<div style="text-align:center;padding:8px 0">
            <div style="width:48px;height:48px;border-radius:50%;background:rgba(74,108,247,.12);border:1px solid rgba(74,108,247,.25);display:flex;align-items:center;justify-content:center;margin:0 auto 14px">
              <svg width="22" height="22" fill="none" stroke="#4a6cf7" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            </div>
            <div style="color:#fff;font-size:15px;font-weight:600;margin-bottom:6px">${title}</div>
            <div style="color:#666;font-size:13px">${msg}</div>
          </div>`,
        background:'#111', position:'center', showConfirmButton:true,
        confirmButtonText:'OK', confirmButtonColor:'#4a6cf7',
        customClass:{popup:'swal-dark-popup',confirmButton:'swal-dark-confirm',actions:'swal-dark-actions'},
        buttonsStyling:false
      });
    },
    confirmTrade() {
      if (!this.selectedAssetId) { this.dashAlert('Select an asset', 'Please choose an asset before placing a trade.'); return; }
      if (!this.amount || this.amount <= 0) { this.dashAlert('Enter amount', 'Please enter a valid trade amount.'); return; }

      const cs = '@userCurrency';
      const isBuy = this.action === 'buy';
      const accent = isBuy ? '#00d47c' : '#ff4560';
      const accentBg = isBuy ? 'rgba(0,212,124,.1)' : 'rgba(255,69,96,.1)';
      const accentBd = isBuy ? 'rgba(0,212,124,.25)' : 'rgba(255,69,96,.25)';
      const icon = isBuy ? '↑' : '↓';
      const durLabel = (this.durationOptions.find(d => d.value === this.duration) || {}).label || '—';
      const profitLoss = (this.amount * this.leverage / 100).toFixed(2);

      if (typeof Swal === 'undefined') {
        if (confirm('Confirm ' + this.action.toUpperCase() + ' ' + this.selectedAsset.symbol + ' for ' + this.amount + '?')) {
          document.getElementById('dashTradeForm').submit();
        }
        return;
      }

      Swal.fire({
        html: `
          <div style="font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;padding:4px 0">
            <div style="display:flex;align-items:center;justify-content:center;gap:9px;margin-bottom:18px">
              <div style="width:42px;height:42px;border-radius:50%;background:${accentBg};border:1px solid ${accentBd};display:flex;align-items:center;justify-content:center;font-size:18px;color:${accent};font-weight:700">${icon}</div>
              <div style="text-align:left">
                <div style="color:#fff;font-size:15px;font-weight:700">Confirm ${this.action.toUpperCase()}</div>
                <div style="color:#666;font-size:12px;margin-top:2px">${this.selectedAsset.symbol} — ${this.selectedAsset.name}</div>
              </div>
            </div>
            <div style="background:#0d0d0d;border:1px solid #1e1e1e;border-radius:11px;overflow:hidden;margin-bottom:14px">
              <div style="display:flex;justify-content:space-between;padding:10px 14px;border-bottom:1px solid #1a1a1a"><span style="color:#666;font-size:12px">Entry Price</span><span style="color:#fff;font-size:12px;font-weight:600">${cs}${this.formatPrice(this.selectedAsset.price)}</span></div>
              <div style="display:flex;justify-content:space-between;padding:10px 14px;border-bottom:1px solid #1a1a1a"><span style="color:#666;font-size:12px">Amount</span><span style="color:#fff;font-size:12px;font-weight:600">${cs}${Number(this.amount).toFixed(2)}</span></div>
              <div style="display:flex;justify-content:space-between;padding:10px 14px;border-bottom:1px solid #1a1a1a"><span style="color:#666;font-size:12px">Leverage</span><span style="color:#6e8efb;font-size:12px;font-weight:700">${this.leverage}x</span></div>
              <div style="display:flex;justify-content:space-between;padding:10px 14px;border-bottom:1px solid #1a1a1a"><span style="color:#666;font-size:12px">Duration</span><span style="color:#fff;font-size:12px">${durLabel}</span></div>
              <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 14px"><span style="color:#666;font-size:12px">Potential P/L</span><div><span style="color:#00d47c;font-size:12px;font-weight:700">+${cs}${profitLoss}</span><span style="color:#333;margin:0 4px;font-size:12px">/</span><span style="color:#ff4560;font-size:12px;font-weight:700">-${cs}${profitLoss}</span></div></div>
            </div>
          </div>`,
        background:'#111', position:'center',
        showCancelButton:true, confirmButtonText:`${icon} ${this.action.toUpperCase()} Now`, cancelButtonText:'Cancel',
        customClass:{popup:'swal-dark-popup',confirmButton:'swal-dark-confirm',cancelButton:'swal-dark-cancel',actions:'swal-dark-actions'},
        buttonsStyling:false
      }).then(r => {
        if (r.isConfirmed) document.getElementById('dashTradeForm').submit();
      });

      setTimeout(() => {
        const btn = document.querySelector('.swal-dark-confirm');
        if (btn) { btn.style.background = accent; btn.style.color = isBuy ? '#000' : '#fff'; }
      }, 0);
    }
  };
}
</script>
@endpush
@endif
