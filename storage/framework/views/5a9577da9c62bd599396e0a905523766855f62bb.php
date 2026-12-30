<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title><?php echo e($settings->site_name); ?> — Trade With Ease</title>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800;900&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
<script src="https://cdn.tailwindcss.com"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: { primary: { DEFAULT: 'rgb(0 82 255)', hover: 'rgb(59 123 255)' },
          accent:  { DEFAULT: 'rgb(0 212 154)', hover: 'rgb(0 184 130)' },
          surface: { base: 'rgb(0 0 0)', raised: 'rgb(17 17 17)', card: 'rgb(22 22 22)', deep: 'rgb(26 26 26)' },
          content: { primary: 'rgb(255 255 255)', secondary: 'rgb(170 170 170)', muted: 'rgb(85 85 85)' },
          line:    { DEFAULT: 'rgb(30 30 30)', subtle: 'rgb(17 17 17)', strong: 'rgb(42 42 42)' },
          positive:'rgb(0 212 124)', negative:'rgb(255 69 96)', star:'rgb(245 197 66)',
          info:'rgb(30 122 255)', warning:'rgb(245 166 35)',
          coin: { btc:'rgb(247 147 26)', eth:'rgb(98 126 234)', sol:'rgb(153 69 255)', usdt:'rgb(38 161 123)' }
         
        },
        fontFamily: { sans:['DM Sans','sans-serif'], display:['Sora','sans-serif'] },
        borderRadius: { card: '18px' },
        keyframes: {
          fadeUp:    { from:{opacity:'0',transform:'translateY(30px)'}, to:{opacity:'1',transform:'translateY(0)'} },
          tickerScroll: { from:{transform:'translateX(0)'}, to:{transform:'translateX(-50%)'} },
          ping2:     { '0%,100%':{transform:'scale(1)',opacity:'1'}, '50%':{transform:'scale(1.7)',opacity:'0.35'} },
          floatBounce: { '0%,100%':{transform:'translateY(0)'}, '50%':{transform:'translateY(-10px)'} }
        },
        animation: {
          'fade-up':'fadeUp .8s ease both',
          'ticker':'tickerScroll 28s linear infinite',
          'ping2':'ping2 1.8s ease-in-out infinite',
          'float-bounce':'floatBounce 2s ease-in-out infinite'
        }
      }
    }
  }
</script>
<style>
  /* Resets and JS-driven states only — no hex colors, no decorative styling */
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  html { scroll-behavior: smooth; }
  body { font-family: 'DM Sans', sans-serif; cursor: none; }

  /* Scrollbar */
  ::-webkit-scrollbar { width: 4px; }
  ::-webkit-scrollbar-track { background: rgb(4 9 15); }
  ::-webkit-scrollbar-thumb { background: rgb(0 212 154); border-radius: 4px; }

  /* Background canvas */
  #cryptoBg { position: fixed; inset: 0; z-index: 0; pointer-events: none; }

  /* Custom cursor */
  #cursor { position: fixed; width: 10px; height: 10px; background: rgb(0 212 154); border-radius: 50%; pointer-events: none; z-index: 9999; transform: translate(-50%, -50%); transition: width .2s, height .2s; mix-blend-mode: screen; }
  #cursor-ring { position: fixed; width: 36px; height: 36px; border: 1px solid rgba(0,212,154,0.4); border-radius: 50%; pointer-events: none; z-index: 9998; transform: translate(-50%, -50%); transition: width .15s, height .15s, opacity .15s; }
  .link-hov #cursor { width: 22px; height: 22px; }
  .link-hov #cursor-ring { width: 52px; height: 52px; opacity: 0; }

  /* Nav scrolled state — toggled by JS */
  #mainnav.scrolled { background-color: rgba(4,9,15,0.85); border-bottom-color: rgba(255,255,255,0.06); backdrop-filter: blur(16px); }

  /* Market tab active state — toggled by JS */
  .mkttab { color: rgb(93 122 153); border-bottom: 2px solid transparent; }
  .mkttab.on { color: rgb(232 242 255); border-bottom-color: rgb(0 212 154); }

  /* Pause ticker on hover */
  .ticker-track:hover { animation-play-state: paused; }

  /* Scroll-reveal initial state and transitions */
  .rv  { opacity: 0; transform: translateY(32px); transition: opacity .75s ease, transform .75s ease; }
  .rvl { opacity: 0; transform: translateX(-32px); transition: opacity .75s ease, transform .75s ease; }
  .rvr { opacity: 0; transform: translateX(32px); transition: opacity .75s ease, transform .75s ease; }
  .rv.on, .rvl.on, .rvr.on { opacity: 1; transform: translate(0); }
  .d1 { transition-delay: .1s; } .d2 { transition-delay: .2s; } .d3 { transition-delay: .3s; }
  .d4 { transition-delay: .4s; } .d5 { transition-delay: .5s; }

  /* Hide custom cursor on touch */
  @media (max-width: 640px) {
    body { cursor: auto; }
    #cursor, #cursor-ring { display: none; }
  }
  html { scroll-behavior: smooth; }
</style>
<?php echo $__env->make('partials.theme-head', ['defaultTheme' => 'dark'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>
<body class="bg-surface-base text-content-primary overflow-x-hidden font-sans">
<script>if(document.documentElement.getAttribute('data-theme')==='light'){document.body.classList.add('light-mode');}</script>

<div id="cursor"></div>
<div id="cursor-ring"></div>

<canvas id="cryptoBg"></canvas>

<!-- ── NAV ── -->
<nav id="mainnav" class="fixed top-0 inset-x-0 z-50 h-16 flex items-center justify-between px-6 lg:px-12 border-b border-transparent transition-colors">
  <a href="#" class="flex items-center gap-3 font-display font-extrabold text-content-primary no-underline">
    <img src="<?php echo e(asset('storage/app/public/' . $settings->logo)); ?>" alt="<?php echo e($settings->site_name); ?>" class="h-8">
  </a>
  <ul class="hidden md:flex gap-8 list-none">
    <li><a href="#features" class="text-content-secondary hover:text-content-primary text-sm font-medium no-underline transition-colors">Explore</a></li>
    <li><a href="#about" class="text-content-secondary hover:text-content-primary text-sm font-medium no-underline transition-colors">Company</a></li>
    <li><a href="#trade" class="text-content-secondary hover:text-content-primary text-sm font-medium no-underline transition-colors">Trade</a></li>
  </ul>
  <div class="flex items-center gap-3">
    <a href="login" class="inline-flex items-center text-content-secondary hover:text-content-primary text-xs sm:text-sm font-medium px-3 sm:px-4 py-2 no-underline transition-colors">Log in</a>
    <a href="register" class="inline-flex items-center bg-primary hover:bg-primary-hover text-surface-base text-xs sm:text-sm font-display font-bold px-4 sm:px-5 py-2 sm:py-2.5 rounded-full no-underline transition-colors">Get started</a>
  </div>
</nav>

<!-- ── HERO ── -->
<section id="hero" class="min-h-screen flex flex-col items-center justify-center text-center px-6 pt-32 pb-20 relative z-10">
  <div class="inline-flex items-center gap-2 text-content-secondary text-xs font-medium tracking-widest uppercase mb-7">
    <span class="w-2 h-2 rounded-full bg-primary animate-ping2"></span>
    <span>Live Trading Platform</span>
  </div>

  <h1 class="font-display font-black text-5xl sm:text-6xl lg:text-7xl leading-tight tracking-tight max-w-4xl mx-auto">
    Upgrade the way<br/>you
    <span class="bg-gradient-to-r from-primary to-primary-hover bg-clip-text text-transparent">trade</span>
  </h1>

  <p class="text-content-secondary text-base sm:text-lg max-w-xl mx-auto mt-6 mb-10 leading-relaxed">
    A modern multi-asset trading platform with a clean interface, real-time market data, and round-the-clock support.
  </p>

  <div class="flex flex-wrap gap-4 justify-center">
    <a href="register" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-surface-base font-display font-bold text-base px-8 py-4 rounded-full no-underline transition-colors">
      <i class="fa-solid fa-rocket"></i>
      <span>Get started</span>
    </a>
    <a href="login" class="inline-flex items-center gap-2 bg-transparent border border-line-strong hover:border-content-primary text-content-primary font-display font-bold text-base px-8 py-4 rounded-full no-underline transition-colors">
      <i class="fa-solid fa-right-to-bracket"></i>
      <span>Log in</span>
    </a>
  </div>

  <!-- Hero image -->
  <div class="relative inline-block mt-16 rv">
    <img class="block w-full max-w-4xl rounded-2xl border border-line"
         src="temp/desktop-preview.png"
         onerror="this.src='https://images.unsplash.com/photo-1642790551116-18e4f75e2b09?w=1400&q=90'"
         alt="Trading platform preview"/>
    <img class="hidden sm:block absolute -right-6 -bottom-6 w-28 lg:w-32 rounded-xl border border-line"
         src="temp/mobile-preview.png"
         onerror="this.style.display='none'"
         alt="Mobile app"/>
  </div>
</section>

<!-- ── TICKER ── -->
<div class="border-y border-line py-3 overflow-hidden relative z-10">
  <div id="tickerTrack" class="ticker-track flex gap-10 w-max animate-ticker">
    
    <?php $__currentLoopData = $trading_assets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php
        $tPct   = round($ta->price_change_pct_24h ?? 0, 2);
        $tUp    = $tPct >= 0;
        $tPrice = $ta->price >= 1 ? number_format($ta->price, 2) : number_format($ta->price, 4);
      ?>
      <span class="flex items-center gap-2 text-sm whitespace-nowrap">
        <?php if($ta->logo_url): ?>
          <img src="<?php echo e($ta->logo_url); ?>" alt="<?php echo e($ta->symbol); ?>" class="w-4 h-4 rounded-full">
        <?php endif; ?>
        <span class="font-display font-bold"><?php echo e(strtoupper($ta->symbol)); ?></span>
        <span class="text-content-secondary">$<?php echo e($tPrice); ?></span>
        <span class="<?php echo e($tUp ? 'text-positive' : 'text-negative'); ?>"><?php echo e($tUp ? '▲' : '▼'); ?> <?php echo e(abs($tPct)); ?>%</span>
      </span>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    
    <?php $__currentLoopData = $trading_assets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php
        $tPct   = round($ta->price_change_pct_24h ?? 0, 2);
        $tUp    = $tPct >= 0;
        $tPrice = $ta->price >= 1 ? number_format($ta->price, 2) : number_format($ta->price, 4);
      ?>
      <span class="flex items-center gap-2 text-sm whitespace-nowrap">
        <?php if($ta->logo_url): ?>
          <img src="<?php echo e($ta->logo_url); ?>" alt="<?php echo e($ta->symbol); ?>" class="w-4 h-4 rounded-full">
        <?php endif; ?>
        <span class="font-display font-bold"><?php echo e(strtoupper($ta->symbol)); ?></span>
        <span class="text-content-secondary">$<?php echo e($tPrice); ?></span>
        <span class="<?php echo e($tUp ? 'text-positive' : 'text-negative'); ?>"><?php echo e($tUp ? '▲' : '▼'); ?> <?php echo e(abs($tPct)); ?>%</span>
      </span>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
</div>

<!-- ── FEATURES ── -->
<section id="features" class="py-24 px-6 lg:px-12 relative z-10">
  <div class="text-center max-w-2xl mx-auto rv">
    <div class="text-primary text-xs font-display font-bold uppercase tracking-widest mb-3">Features</div>
    <h2 class="font-display font-extrabold text-3xl sm:text-4xl lg:text-5xl text-content-primary tracking-tight leading-tight">Everything a serious trader needs</h2>
    <p class="text-content-secondary text-base mt-4 leading-relaxed">Portfolio, execution, and market data — in one streamlined platform.</p>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto mt-16">
    <div class="fcard rv d1 border border-line rounded-card p-7 hover:bg-surface-card transition-colors">
      <i class="fa-solid fa-chart-pie text-primary text-2xl mb-5"></i>
      <h3 class="font-display font-bold text-content-primary text-base mb-2">Portfolio management</h3>
      <p class="text-content-secondary text-sm leading-relaxed">Effortlessly manage your portfolio with our intuitive platform. Track all assets across markets in one unified view.</p>
      <img class="w-full h-40 object-cover rounded-lg mt-5 opacity-90" src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600&q=80" alt="Portfolio charts"/>
    </div>
    <div class="fcard rv d2 border border-line rounded-card p-7 hover:bg-surface-card transition-colors">
      <i class="fa-solid fa-copy text-primary text-2xl mb-5"></i>
      <h3 class="font-display font-bold text-content-primary text-base mb-2">One-click copy trading</h3>
      <p class="text-content-secondary text-sm leading-relaxed">Copy the trades of experienced traders with just a single click and mirror winning strategies automatically.</p>
      <img class="w-full h-40 object-cover rounded-lg mt-5 opacity-90" src="https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?w=600&q=80" alt="Copy trading"/>
    </div>
    <div class="fcard rv d3 border border-line rounded-card p-7 hover:bg-surface-card transition-colors">
      <i class="fa-solid fa-bolt text-primary text-2xl mb-5"></i>
      <h3 class="font-display font-bold text-content-primary text-base mb-2">Flexible leverage</h3>
      <p class="text-content-secondary text-sm leading-relaxed">Scale positions on major crypto and forex pairs with clearly displayed margin requirements. Leverage amplifies both gains and losses — use with care.</p>
      <img class="w-full h-40 object-cover rounded-lg mt-5 opacity-90" src="https://images.unsplash.com/photo-1642790106117-e829e14a795f?w=600&q=80" alt="Leverage"/>
    </div>
    <div class="fcard rv d1 border border-line rounded-card p-7 hover:bg-surface-card transition-colors">
      <i class="fa-solid fa-flask text-primary text-2xl mb-5"></i>
      <h3 class="font-display font-bold text-content-primary text-base mb-2">Demo Accounts</h3>
      <p class="text-content-secondary text-sm leading-relaxed">Test your trading strategies risk-free with a fully-featured demo account before committing real funds.</p>
      <img class="w-full h-40 object-cover rounded-lg mt-5 opacity-90" src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=600&q=80" alt="Analytics dashboard"/>
    </div>
    <div class="fcard rv d2 border border-line rounded-card p-7 hover:bg-surface-card transition-colors">
      <i class="fa-solid fa-satellite-dish text-primary text-2xl mb-5"></i>
      <h3 class="font-display font-bold text-content-primary text-base mb-2">Real-time trading</h3>
      <p class="text-content-secondary text-sm leading-relaxed">Live pricing, low-latency order execution, and transparent spreads across supported markets.</p>
      <img class="w-full h-40 object-cover rounded-lg mt-5 opacity-90" src="https://images.unsplash.com/photo-1518186285589-2f7649de83e0?w=600&q=80" alt="Data streams"/>
    </div>
    <div class="fcard rv d3 border border-line rounded-card p-7 hover:bg-surface-card transition-colors">
      <i class="fa-solid fa-headset text-primary text-2xl mb-5"></i>
      <h3 class="font-display font-bold text-content-primary text-base mb-2">24/7 live-chat support</h3>
      <p class="text-content-secondary text-sm leading-relaxed">Responsive support team available around the clock to help with account and platform questions.</p>
      <img class="w-full h-40 object-cover rounded-lg mt-5 opacity-90" src="https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?w=600&q=80" alt="Support team"/>
    </div>
  </div>
</section>

<!-- ── SPLIT — Markets ── -->
<section id="markets" class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center py-24 px-6 lg:px-12 relative z-10 max-w-7xl mx-auto">
  <div class="rvl">
    <div class="text-primary text-xs font-display font-bold uppercase tracking-widest mb-3">Why choose us?</div>
    <h2 class="font-display font-extrabold text-3xl sm:text-4xl text-content-primary tracking-tight leading-tight">Everything you need to trade, in one place</h2>
    <p class="text-content-secondary text-base mt-4 leading-relaxed max-w-md">Manage assets, place trades, track progress, and move funds seamlessly across markets, accounts, and devices.</p>

    <div class="mt-10 space-y-6">
      <div class="flex gap-4">
        <i class="fa-solid fa-landmark text-primary text-lg mt-1 w-6 flex-shrink-0"></i>
        <div>
          <h4 class="font-display font-semibold text-content-primary text-sm mb-1">Unified asset management</h4>
          <p class="text-content-secondary text-sm leading-relaxed">Manage multiple assets and accounts from a single beautifully designed interface.</p>
        </div>
      </div>
      <div class="flex gap-4">
        <i class="fa-solid fa-earth-americas text-primary text-lg mt-1 w-6 flex-shrink-0"></i>
        <div>
          <h4 class="font-display font-semibold text-content-primary text-sm mb-1">Global market access</h4>
          <p class="text-content-secondary text-sm leading-relaxed">Trade across crypto, stocks, forex and commodities in one unified view.</p>
        </div>
      </div>
      <div class="flex gap-4">
        <i class="fa-solid fa-repeat text-primary text-lg mt-1 w-6 flex-shrink-0"></i>
        <div>
          <h4 class="font-display font-semibold text-content-primary text-sm mb-1">Multi-account support</h4>
          <p class="text-content-secondary text-sm leading-relaxed">Swap between accounts and currencies instantly and conveniently.</p>
        </div>
      </div>
      <div class="flex gap-4">
        <i class="fa-solid fa-credit-card text-primary text-lg mt-1 w-6 flex-shrink-0"></i>
        <div>
          <h4 class="font-display font-semibold text-content-primary text-sm mb-1">Fast deposits &amp; withdrawals</h4>
          <p class="text-content-secondary text-sm leading-relaxed">Move funds in and out quickly with all major payment methods supported.</p>
        </div>
      </div>
    </div>
  </div>

  <div class="rvr">
    <!-- Market table -->
    <div class="border border-line rounded-card overflow-hidden">
      <div class="flex border-b border-line px-6">
        <div class="mkttab on px-4 py-4 text-sm font-medium cursor-pointer transition-colors -mb-px">Markets</div>
        <div class="mkttab px-4 py-4 text-sm font-medium cursor-pointer transition-colors -mb-px">Crypto</div>
        <div class="mkttab px-4 py-4 text-sm font-medium cursor-pointer transition-colors -mb-px">Stocks</div>
      </div>
      <table class="w-full border-collapse">
        <thead>
          <tr>
            <th class="text-content-secondary text-xs font-semibold uppercase tracking-wider px-6 py-3 text-left">Asset</th>
            <th class="text-content-secondary text-xs font-semibold uppercase tracking-wider px-6 py-3 text-left">Price (USD)</th>
            <th class="text-content-secondary text-xs font-semibold uppercase tracking-wider px-6 py-3 text-left">24h Chg.</th>
          </tr>
        </thead>
        <tbody>
          <?php $__currentLoopData = $trading_assets->take(8); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ma): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
              $mPct  = round($ma->price_change_pct_24h ?? 0, 2);
              $mUp   = $mPct >= 0;
              $mPrice = $ma->price >= 1 ? number_format($ma->price, 2) : number_format($ma->price, 4);
            ?>
            <tr class="border-t border-line-subtle">
              <td class="px-6 py-3 text-sm font-display font-bold text-content-primary">
                <span class="flex items-center gap-2">
                  <?php if($ma->logo_url): ?>
                    <img src="<?php echo e($ma->logo_url); ?>" alt="<?php echo e($ma->symbol); ?>" class="w-5 h-5 rounded-full">
                  <?php endif; ?>
                  <?php echo e(strtoupper($ma->symbol)); ?>

                </span>
              </td>
              <td class="px-6 py-3 text-sm text-content-primary"><?php echo e($mPrice); ?></td>
              <td class="px-6 py-3 text-sm <?php echo e($mUp ? 'text-positive' : 'text-negative'); ?>"><?php echo e($mUp ? '▲' : '▼'); ?> <?php echo e(abs($mPct)); ?>%</td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
      </table>
    </div>

    <!-- Copy trading card -->
    <div class="border border-line rounded-card p-6 mt-5">
      <div class="flex items-center justify-between mb-4">
        <div class="text-content-secondary text-xs font-semibold uppercase tracking-wider">Copy trading</div>
        <span class="text-content-tertiary text-[10px] uppercase tracking-widest px-2 py-0.5 border border-line rounded-full">Example</span>
      </div>
      <div class="flex items-center gap-4 mb-5">
        <div class="w-11 h-11 rounded-full bg-surface-deep flex items-center justify-center font-display font-bold text-content-primary text-sm flex-shrink-0">AM</div>
        <div class="flex-1">
          <div class="font-display font-bold text-content-primary text-sm">Alertia Mars</div>
          <div class="text-content-secondary text-xs">@alertiam_  · 69.6K Followers</div>
        </div>
        <button class="border border-primary text-primary hover:bg-primary hover:text-surface-base text-xs font-semibold px-4 py-1.5 rounded-full transition-colors cursor-pointer">Follow</button>
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div><div class="text-content-secondary text-xs uppercase tracking-wide mb-1">Win rate</div><div class="font-display font-bold text-primary text-lg">54.81%</div></div>
        <div><div class="text-content-secondary text-xs uppercase tracking-wide mb-1">Profit share</div><div class="font-display font-bold text-content-primary text-lg">43.3%</div></div>
        <div><div class="text-content-secondary text-xs uppercase tracking-wide mb-1">Total trades</div><div class="font-display font-bold text-content-primary text-lg">578</div></div>
        <div><div class="text-content-secondary text-xs uppercase tracking-wide mb-1">Min. startup</div><div class="font-display font-bold text-content-primary text-lg">$5,000</div></div>
      </div>
    </div>
  </div>
</section>

<!-- ── CRYPTO SHOWCASE ── -->
<section id="trade" class="py-24 px-6 lg:px-12 relative z-10">
  <div class="text-center max-w-2xl mx-auto rv">
    <div class="text-primary text-xs font-display font-bold uppercase tracking-widest mb-3">Supported assets</div>
    <h2 class="font-display font-extrabold text-3xl sm:text-4xl lg:text-5xl text-content-primary tracking-tight leading-tight">Trade the world's biggest assets</h2>
    <p class="text-content-secondary text-base mt-4 leading-relaxed">From Bitcoin to blue-chip stocks — access 50+ markets from one account.</p>
  </div>

  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-14 max-w-6xl mx-auto">
    <?php $__currentLoopData = $trading_assets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $asset): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php
        $pct   = round($asset->price_change_pct_24h ?? 0, 2);
        $isUp  = $pct >= 0;
        $arrow = $isUp ? '▲' : '▼';
        $color = $isUp ? 'text-positive' : 'text-negative';
        $price = $asset->price >= 1 ? number_format($asset->price, 2) : number_format($asset->price, 6);
        $bar   = min(100, max(5, abs($pct) * 10 + 30));
      ?>
      <div class="cryc rv d<?php echo e($i + 1); ?> border border-line rounded-card p-6 text-center hover:bg-surface-card transition-colors">
        <?php if($asset->logo_url): ?>
          <img src="<?php echo e($asset->logo_url); ?>" alt="<?php echo e($asset->symbol); ?>" class="w-10 h-10 mx-auto mb-4 rounded-full">
        <?php else: ?>
          <div class="w-10 h-10 mx-auto mb-4 rounded-full bg-surface-raised flex items-center justify-center text-content-secondary text-xs font-bold"><?php echo e(strtoupper(substr($asset->symbol, 0, 2))); ?></div>
        <?php endif; ?>
        <div class="font-display font-bold text-content-primary text-base"><?php echo e($asset->name); ?></div>
        <div class="text-content-tertiary text-xs mt-0.5"><?php echo e(strtoupper($asset->symbol)); ?></div>
        <div class="text-content-secondary text-sm mt-1">$<?php echo e($price); ?></div>
        <div class="<?php echo e($color); ?> text-sm font-semibold mt-2"><?php echo e($arrow); ?> <?php echo e(abs($pct)); ?>%</div>
        <div class="h-1 rounded-full bg-surface-raised mt-4 overflow-hidden">
          <div class="h-full bg-primary rounded-full" style="width:<?php echo e($bar); ?>%"></div>
        </div>
      </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
</section>

<!-- ── STAKING ── -->
<section id="staking" class="py-24 px-6 lg:px-12 relative z-10">
  <div class="text-center max-w-2xl mx-auto rv">
    <div class="text-primary text-xs font-display font-bold uppercase tracking-widest mb-3">Earn while you hold</div>
    <h2 class="font-display font-extrabold text-3xl sm:text-4xl lg:text-5xl text-content-primary tracking-tight leading-tight">Staking — put your crypto to work</h2>
    <p class="text-content-secondary text-base mt-4 leading-relaxed">Earn rewards on supported assets with flexible and fixed-term staking plans. Advertised APYs reflect recent network rates, are variable, and are not guaranteed.</p>
  </div>

  <div class="max-w-4xl mx-auto mt-14 border border-line rounded-card overflow-hidden rv">
    <div class="grid grid-cols-4 bg-surface-raised border-b border-line px-6 py-3 text-content-secondary text-xs font-display font-semibold uppercase tracking-widest">
      <span>Asset</span>
      <span class="text-center">APY</span>
      <span class="text-center">Min. stake</span>
      <span class="text-right">Lock period</span>
    </div>

    <div class="flex items-center gap-4 px-6 py-5 border-b border-line hover:bg-surface-raised transition-colors">
      <i class="fa-brands fa-ethereum text-coin-eth text-2xl w-8 flex-shrink-0"></i>
      <div class="flex-1">
        <div class="font-display font-bold text-content-primary text-sm">Ethereum</div>
        <div class="text-content-secondary text-xs mt-0.5">ETH</div>
      </div>
      <div class="text-center w-20">
        <span class="font-display font-bold text-positive text-base">3.2%</span>
      </div>
      <div class="text-center w-24 text-content-secondary text-sm">0.05 ETH</div>
      <div class="text-right w-24 text-content-secondary text-sm">Flexible</div>
    </div>

    <div class="flex items-center gap-4 px-6 py-5 border-b border-line hover:bg-surface-raised transition-colors">
      <i class="fa-solid fa-circle-dot text-coin-sol text-2xl w-8 flex-shrink-0"></i>
      <div class="flex-1">
        <div class="font-display font-bold text-content-primary text-sm">Solana</div>
        <div class="text-content-secondary text-xs mt-0.5">SOL</div>
      </div>
      <div class="text-center w-20">
        <span class="font-display font-bold text-positive text-base">6.5%</span>
      </div>
      <div class="text-center w-24 text-content-secondary text-sm">1 SOL</div>
      <div class="text-right w-24 text-content-secondary text-sm">Flexible</div>
    </div>

    <div class="flex items-center gap-4 px-6 py-5 border-b border-line hover:bg-surface-raised transition-colors">
      <i class="fa-solid fa-infinity text-content-primary text-2xl w-8 flex-shrink-0"></i>
      <div class="flex-1">
        <div class="font-display font-bold text-content-primary text-sm">Cardano</div>
        <div class="text-content-secondary text-xs mt-0.5">ADA</div>
      </div>
      <div class="text-center w-20">
        <span class="font-display font-bold text-positive text-base">2.8%</span>
      </div>
      <div class="text-center w-24 text-content-secondary text-sm">10 ADA</div>
      <div class="text-right w-24 text-content-secondary text-sm">Flexible</div>
    </div>

    <div class="flex items-center gap-4 px-6 py-5 hover:bg-surface-raised transition-colors">
      <i class="fa-solid fa-dollar-sign text-coin-usdt text-2xl w-8 flex-shrink-0"></i>
      <div class="flex-1">
        <div class="font-display font-bold text-content-primary text-sm">Tether</div>
        <div class="text-content-secondary text-xs mt-0.5">USDT</div>
      </div>
      <div class="text-center w-20">
        <span class="font-display font-bold text-positive text-base">5.0%</span>
      </div>
      <div class="text-center w-24 text-content-secondary text-sm">100 USDT</div>
      <div class="text-right w-24 text-content-secondary text-sm">30 days</div>
    </div>
  </div>

  <div class="text-center mt-8">
    <a href="register" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-surface-base font-display font-bold px-7 py-3.5 rounded-full text-sm no-underline transition-colors">
      <i class="fa-solid fa-seedling"></i>
      <span>Start earning now</span>
    </a>
  </div>
</section>

<!-- ── TOOLS ── -->
<section id="tools" class="py-24 px-6 lg:px-12 relative z-10">
  <div class="text-center max-w-2xl mx-auto rv">
    <div class="text-primary text-xs font-display font-bold uppercase tracking-widest mb-3">Trading tools</div>
    <h2 class="font-display font-extrabold text-3xl sm:text-4xl lg:text-5xl text-content-primary tracking-tight leading-tight">Tools that move at market speed</h2>
    <p class="text-content-secondary text-base mt-4 leading-relaxed">Trade in real time, manage multiple assets, and scale exposure confidently with tools built for fast-moving markets.</p>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-14 max-w-6xl mx-auto">
    <div class="tcard rvl border border-line rounded-card p-8">
      <h3 class="font-display font-bold text-content-primary text-xl mb-3 flex items-center gap-3">
        <i class="fa-solid fa-gauge-high text-primary"></i>
        <span>Built for speed</span>
      </h3>
      <p class="text-content-secondary text-sm leading-relaxed mb-7">Built to keep up with live markets — seamless execution and fast-moving signals at your fingertips every second.</p>
      <div class="grid grid-cols-2 gap-3">
        <div class="spdcell bg-surface-raised rounded-lg p-4 text-center">
          <div class="spdnum font-display font-black text-content-primary text-2xl leading-none" data-count="203">0</div>
          <div class="text-content-secondary text-xs uppercase tracking-wide mt-1">Trades / hr</div>
        </div>
        <div class="spdcell bg-surface-raised rounded-lg p-4 text-center">
          <div class="spdnum font-display font-black text-content-primary text-2xl leading-none" data-count="12">0</div>
          <div class="text-content-secondary text-xs uppercase tracking-wide mt-1">Asset classes</div>
        </div>
        <div class="spdcell bg-surface-raised rounded-lg p-4 text-center">
          <div class="spdnum font-display font-black text-content-primary text-2xl leading-none" data-count="400">0</div>
          <div class="text-content-secondary text-xs uppercase tracking-wide mt-1">Symbols</div>
        </div>
        <div class="spdcell bg-surface-raised rounded-lg p-4 text-center">
          <div class="spdnum font-display font-black text-content-primary text-2xl leading-none" data-count="20">0</div>
          <div class="text-content-secondary text-xs uppercase tracking-wide mt-1">Live signals</div>
        </div>
      </div>
      <img class="w-full h-48 object-cover rounded-lg mt-6 opacity-90" src="https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?w=900&q=85" alt="Live trading charts"/>
    </div>

    <div class="tcard rvr border border-line rounded-card p-8">
      <h3 class="font-display font-bold text-content-primary text-xl mb-3 flex items-center gap-3">
        <i class="fa-solid fa-sliders text-primary"></i>
        <span>Up to 50x leverage</span>
      </h3>
      <p class="text-content-secondary text-sm leading-relaxed mb-7">Adjust exposure with responsive controls. Higher leverage magnifies losses as well as gains — trade within your risk tolerance.</p>
      <div class="font-display font-black text-content-primary text-5xl leading-none mb-2">
        <em id="levNum" class="not-italic text-primary">30</em>x
      </div>
      <div class="text-content-secondary text-xs">Current leverage multiplier</div>
      <div class="h-1.5 rounded-full bg-surface-raised mt-4 overflow-hidden">
        <div id="levFill" class="h-full bg-primary rounded-full transition-all duration-500" style="width:60%"></div>
      </div>
      <div class="flex justify-between text-content-secondary text-xs mt-2">
        <span>1x</span><span>10x</span><span>25x</span><span>50x</span>
      </div>
      <img class="w-full h-48 object-cover rounded-lg mt-6 opacity-90" src="https://images.unsplash.com/photo-1642790106117-e829e14a795f?w=800&q=85" alt="Leverage trading"/>
    </div>
  </div>
</section>

<!-- ── SECURITY SPLIT ── -->
<section id="security" class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center py-24 px-6 lg:px-12 relative z-10 max-w-7xl mx-auto">
  <div class="rvl order-2 lg:order-1">
    <img class="w-full rounded-card border border-line" src="https://images.unsplash.com/photo-1563986768494-4dee2763ff3f?w=800&q=85" alt="Security vault protection"/>
  </div>
  <div class="rvr order-1 lg:order-2">
    <div class="text-primary text-xs font-display font-bold uppercase tracking-widest mb-3">Security first</div>
    <h2 class="font-display font-extrabold text-3xl sm:text-4xl text-content-primary tracking-tight leading-tight">Enterprise-grade security for your assets</h2>
    <p class="text-content-secondary text-base mt-4 leading-relaxed max-w-md">Your funds and data are protected by strong encryption, mandatory 2FA, and cold-storage custody for the majority of holdings.</p>

    <div class="mt-10 space-y-6">
      <div class="flex gap-4">
        <i class="fa-solid fa-lock text-primary text-lg mt-1 w-6 flex-shrink-0"></i>
        <div>
          <h4 class="font-display font-semibold text-content-primary text-sm mb-1">AES-256 encryption</h4>
          <p class="text-content-secondary text-sm leading-relaxed">Data and transactions encrypted in transit and at rest using industry-standard algorithms.</p>
        </div>
      </div>
      <div class="flex gap-4">
        <i class="fa-solid fa-snowflake text-primary text-lg mt-1 w-6 flex-shrink-0"></i>
        <div>
          <h4 class="font-display font-semibold text-content-primary text-sm mb-1">Cold-storage custody</h4>
          <p class="text-content-secondary text-sm leading-relaxed">The majority of user funds are held in offline cold-storage wallets, isolated from network access.</p>
        </div>
      </div>
      <div class="flex gap-4">
        <i class="fa-solid fa-shield-halved text-primary text-lg mt-1 w-6 flex-shrink-0"></i>
        <div>
          <h4 class="font-display font-semibold text-content-primary text-sm mb-1">KYC &amp; AML controls</h4>
          <p class="text-content-secondary text-sm leading-relaxed">Identity verification and transaction monitoring aligned with industry compliance practices.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ── ABOUT ── -->
<section id="about" class="py-24 px-6 lg:px-12 relative z-10">
  <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
    <div class="rvl">
      <div class="text-primary text-xs font-display font-bold uppercase tracking-widest mb-3">Who we are</div>
      <h2 class="font-display font-extrabold text-3xl sm:text-4xl text-content-primary tracking-tight leading-tight">Built by traders, for traders</h2>
      <p class="text-content-secondary text-base mt-4 leading-relaxed"><?php echo e($settings->site_name); ?> is a multi-asset trading platform focused on giving traders straightforward access to global markets — crypto, forex, stocks, and commodities — from a single account.</p>
      <p class="text-content-secondary text-base mt-4 leading-relaxed">Our team is focused on execution reliability, clear pricing, and a trading experience that gets out of your way.</p>
    </div>

    <div class="rvr">
      <img class="w-full rounded-card border border-line object-cover" src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=800&q=85" alt="<?php echo e($settings->site_name); ?> team"/>
      <div class="grid grid-cols-2 gap-4 mt-4">
        <div class="border border-line rounded-xl p-5 bg-surface-card">
          <i class="fa-solid fa-certificate text-primary text-xl mb-3"></i>
          <div class="font-display font-semibold text-content-primary text-sm mb-1">Multi-asset access</div>
          <div class="text-content-secondary text-xs leading-relaxed">Crypto, forex, stocks and commodities — all from one unified account.</div>
        </div>
        <div class="border border-line rounded-xl p-5 bg-surface-card">
          <i class="fa-solid fa-award text-primary text-xl mb-3"></i>
          <div class="font-display font-semibold text-content-primary text-sm mb-1">Trader-first design</div>
          <div class="text-content-secondary text-xs leading-relaxed">A clean interface built around what traders actually use every day.</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ── CONTACT ── -->
<section id="contact" class="py-24 px-6 lg:px-12 relative z-10">
  <div class="text-center max-w-2xl mx-auto rv">
    <div class="text-primary text-xs font-display font-bold uppercase tracking-widest mb-3">Get in touch</div>
    <h2 class="font-display font-extrabold text-3xl sm:text-4xl lg:text-5xl text-content-primary tracking-tight leading-tight">We're here whenever you need us</h2>
    <p class="text-content-secondary text-base mt-4 leading-relaxed">Reach our support team through any channel — we respond around the clock.</p>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-4xl mx-auto mt-14">
    <div class="rv d1 border border-line rounded-card p-8 text-center hover:bg-surface-card transition-colors">
      <i class="fa-solid fa-envelope text-primary text-2xl mb-5"></i>
      <h3 class="font-display font-bold text-content-primary text-sm mb-2">Email support</h3>
      <p class="text-content-secondary text-xs leading-relaxed mb-4">Send us a message and receive a reply within 2 hours on business days.</p>
      <a href="mailto:<?php echo e($settings->contact_email); ?>" class="text-primary text-sm font-medium no-underline hover:opacity-80 transition-opacity"><?php echo e($settings->contact_email); ?></a>
    </div>

    <div class="rv d2 border border-line rounded-card p-8 text-center hover:bg-surface-card transition-colors">
      <i class="fa-solid fa-comments text-primary text-2xl mb-5"></i>
      <h3 class="font-display font-bold text-content-primary text-sm mb-2">Live chat</h3>
      <p class="text-content-secondary text-xs leading-relaxed mb-4">Chat with a real support agent any time — average response under 3 minutes.</p>
      <button onclick="document.querySelector('.jivo-btn, #jvlabelWrap')?.click()" class="text-primary text-sm font-medium bg-transparent border-0 cursor-pointer hover:opacity-80 transition-opacity p-0">Start a conversation →</button>
    </div>

    <div class="rv d3 border border-line rounded-card p-8 text-center hover:bg-surface-card transition-colors">
      <i class="fa-solid fa-circle-question text-primary text-2xl mb-5"></i>
      <h3 class="font-display font-bold text-content-primary text-sm mb-2">Help center</h3>
      <p class="text-content-secondary text-xs leading-relaxed mb-4">Browse hundreds of articles covering account setup, trading, and withdrawals.</p>
      <a href="mailto:<?php echo e($settings->contact_email); ?>" class="text-primary text-sm font-medium no-underline hover:opacity-80 transition-opacity">Contact support →</a>
    </div>
  </div>
</section>

<!-- ── PARTNERS ── -->
<section id="partners" class="border-y border-line py-12 px-6 relative z-10 rv">
  <div class="text-center text-content-secondary text-xs uppercase tracking-widest mb-8">Accepted payment methods</div>
  <div class="flex flex-wrap gap-x-12 gap-y-6 justify-center items-center">
    <div class="plogo font-display font-bold text-content-secondary hover:text-content-primary text-base transition-colors">Visa</div>
    <div class="plogo font-display font-bold text-content-secondary hover:text-content-primary text-base transition-colors">Mastercard</div>
    <div class="plogo font-display font-bold text-content-secondary hover:text-content-primary text-base transition-colors">Bank transfer</div>
    <div class="plogo font-display font-bold text-content-secondary hover:text-content-primary text-base transition-colors">Crypto</div>
  </div>
</section>

<!-- ── CTA ── -->
<section id="cta" class="py-24 px-6 text-center relative z-10 rv">
  <h2 class="font-display font-extrabold text-3xl sm:text-4xl lg:text-5xl text-content-primary tracking-tight leading-tight max-w-2xl mx-auto">Start trading with confidence today</h2>
  <p class="text-content-secondary text-base mt-4">Open a free account and explore the platform with a demo balance.</p>
  <div class="flex flex-wrap gap-4 justify-center mt-8">
    <a href="register" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-surface-base font-display font-bold text-base px-8 py-4 rounded-full no-underline transition-colors">
      <i class="fa-solid fa-user-plus"></i>
      <span>Create free account</span>
    </a>
  </div>
</section>

<!-- ── FOOTER ── -->
<footer class="border-t border-line px-6 lg:px-12 pt-16 pb-10 relative z-10">
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-10 mb-12 max-w-7xl mx-auto">
    <div class="col-span-2 lg:col-span-1">
      <a href="#" class="flex items-center gap-3 font-display font-extrabold text-content-primary no-underline">
        <i class="fa-solid fa-chart-line text-primary text-lg"></i>
        <span><?php echo e($settings->site_name); ?></span>
      </a>
      <p class="text-content-secondary text-sm mt-4 leading-relaxed max-w-xs">Your trusted partner for multi-asset trading across crypto, stocks, forex and commodities.</p>
    </div>
    <div>
      <h4 class="font-display font-semibold text-content-primary text-xs uppercase tracking-widest mb-5">Explore</h4>
      <a href="#staking" class="block text-content-secondary hover:text-content-primary text-sm mb-3 no-underline transition-colors">Staking</a>
      <a href="#markets" class="block text-content-secondary hover:text-content-primary text-sm mb-3 no-underline transition-colors">Markets</a>
      <a href="#trade" class="block text-content-secondary hover:text-content-primary text-sm mb-3 no-underline transition-colors">Assets</a>
    </div>
    <div>
      <h4 class="font-display font-semibold text-content-primary text-xs uppercase tracking-widest mb-5">Company</h4>
      <a href="#about" class="block text-content-secondary hover:text-content-primary text-sm mb-3 no-underline transition-colors">About us</a>
      <a href="#contact" class="block text-content-secondary hover:text-content-primary text-sm mb-3 no-underline transition-colors">Contact</a>
      <a href="#contact" class="block text-content-secondary hover:text-content-primary text-sm mb-3 no-underline transition-colors">Help Center</a>
    </div>
    <div>
      <h4 class="font-display font-semibold text-content-primary text-xs uppercase tracking-widest mb-5">Trade</h4>
      <a href="#trade" class="block text-content-secondary hover:text-content-primary text-sm mb-3 no-underline transition-colors">Crypto</a>
      <a href="#markets" class="block text-content-secondary hover:text-content-primary text-sm mb-3 no-underline transition-colors">Stocks &amp; ETFs</a>
      <a href="#markets" class="block text-content-secondary hover:text-content-primary text-sm mb-3 no-underline transition-colors">Copy Trading</a>
    </div>
  </div>

  <div class="flex flex-wrap justify-between items-center gap-4 pt-6 border-t border-line max-w-7xl mx-auto">
    <p class="text-content-secondary text-xs">© <?php echo e(date('Y')); ?> <?php echo e($settings->site_name); ?> Ltd. All rights reserved.</p>
    <div class="flex gap-5">
      <a href="<?php echo e(route('terms')); ?>" class="text-content-secondary hover:text-content-primary text-xs no-underline transition-colors">Terms &amp; Conditions</a>
      <a href="<?php echo e(route('privacy')); ?>" class="text-content-secondary hover:text-content-primary text-xs no-underline transition-colors">Privacy Policy</a>
    </div>
  </div>

  <p class="text-content-secondary text-xs leading-relaxed mt-7 pt-7 border-t border-line max-w-7xl mx-auto">
    The risk of loss in online trading of stocks, options, futures, currencies, foreign equities, and fixed income can be substantial. Before trading, clients must read the relevant risk disclosure statements on our Warnings and Disclosures page. Trading on margin is only for experienced investors with high risk tolerance. You may lose more than your initial investment.
  </p>
</footer>

<script>
/* ══ CRYPTO MOVING BACKGROUND ══ */
const cvs = document.getElementById('cryptoBg');
const ctx = cvs.getContext('2d');
let W, H;
function resize() { W = cvs.width = window.innerWidth; H = cvs.height = window.innerHeight; }
resize();
window.addEventListener('resize', resize);

function drawGrid() {}

const candles = Array.from({ length: 18 }, () => ({
  x: Math.random() * W, y: Math.random() * H, vy: -(0.18 + Math.random() * 0.28),
  open: 0, close: 0, high: 0, low: 0,
  width: 8 + Math.random() * 10, bull: Math.random() > 0.45,
  alpha: 0.12 + Math.random() * 0.15,
  reset() {
    this.x = Math.random() * W; this.y = H + 60;
    this.vy = -(0.18 + Math.random() * 0.28);
    this.bull = Math.random() > 0.45;
    const body = 18 + Math.random() * 34;
    this.open = 0; this.close = body;
    this.high = body + Math.random() * 14; this.low = -(Math.random() * 14);
    this.alpha = 0.1 + Math.random() * 0.14;
    this.width = 8 + Math.random() * 10;
  }
}));
candles.forEach(c => c.reset());

function drawCandles() {
  candles.forEach(c => {
    c.y += c.vy;
    if (c.y < -80) c.reset();
    const color = c.bull ? `rgba(0,212,154,${c.alpha})` : `rgba(255,92,124,${c.alpha})`;
    const bodyTop = c.bull ? c.close : c.open;
    const bodyH = Math.abs(c.close - c.open) || 6;
    ctx.strokeStyle = color; ctx.lineWidth = 1.5;
    ctx.beginPath();
    ctx.moveTo(c.x + c.width / 2, c.y + (c.bull ? -c.high : c.low));
    ctx.lineTo(c.x + c.width / 2, c.y + bodyTop + bodyH + (c.bull ? c.low : -c.high) - 6);
    ctx.stroke();
    ctx.fillStyle = color;
    ctx.fillRect(c.x, c.y + bodyTop - bodyH / 2, c.width, bodyH);
  });
}

class ChartLine {
  constructor() { this.reset(); }
  reset() {
    this.x = -200; this.y = 80 + Math.random() * (H - 160);
    this.vx = 0.5 + Math.random() * 0.7;
    this.points = [{ x: this.x, y: this.y }];
    this.alpha = 0.09 + Math.random() * 0.12;
    this.color = Math.random() > 0.5 ? '0,212,154' : '30,122,255';
    this.drift = (Math.random() - 0.5) * 0.6;
    this.maxLen = 120 + Math.random() * 100;
  }
  update() {
    const last = this.points[this.points.length - 1];
    const ny = Math.max(20, Math.min(H - 20, last.y + this.drift + (Math.random() - 0.5) * 3.5));
    this.points.push({ x: last.x + this.vx * 3, y: ny });
    if (this.points.length > this.maxLen) this.points.shift();
    if (last.x > W + 200) this.reset();
  }
  draw() {
    if (this.points.length < 2) return;
    ctx.beginPath();
    ctx.moveTo(this.points[0].x, this.points[0].y);
    for (let i = 1; i < this.points.length; i++) ctx.lineTo(this.points[i].x, this.points[i].y);
    ctx.strokeStyle = `rgba(${this.color},${this.alpha})`;
    ctx.lineWidth = 1.2; ctx.stroke();
    const tip = this.points[this.points.length - 1];
    ctx.beginPath();
    ctx.arc(tip.x, tip.y, 2.5, 0, Math.PI * 2);
    ctx.fillStyle = `rgba(${this.color},${this.alpha * 2.5})`;
    ctx.fill();
  }
}
const chartLines = Array.from({ length: 7 }, () => new ChartLine());

const symbols = ['₿','Ξ','◎','$','€','✦','⟐'];
const floatSymbols = Array.from({ length: 14 }, () => ({
  x: Math.random() * W, y: Math.random() * H,
  sym: symbols[Math.floor(Math.random() * symbols.length)],
  size: 11 + Math.random() * 18,
  vx: (Math.random() - 0.5) * 0.22, vy: -(0.12 + Math.random() * 0.2),
  alpha: 0.04 + Math.random() * 0.1,
  rotation: Math.random() * Math.PI * 2,
  rotSpeed: (Math.random() - 0.5) * 0.008,
  color: Math.random() > 0.5 ? '0,212,154' : '91,164,255'
}));

function drawSymbols() {
  floatSymbols.forEach(s => {
    s.x += s.vx; s.y += s.vy; s.rotation += s.rotSpeed;
    if (s.y < -40) { s.y = H + 40; s.x = Math.random() * W; }
    if (s.x < -40) s.x = W + 40;
    if (s.x > W + 40) s.x = -40;
    ctx.save();
    ctx.translate(s.x, s.y);
    ctx.rotate(s.rotation);
    ctx.font = `${s.size}px 'Sora', sans-serif`;
    ctx.fillStyle = `rgba(${s.color},${s.alpha})`;
    ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
    ctx.fillText(s.sym, 0, 0);
    ctx.restore();
  });
}

const dataPts = Array.from({ length: 55 }, () => ({
  x: Math.random() * W, y: Math.random() * H,
  vx: (Math.random() - 0.5) * 0.3, vy: (Math.random() - 0.5) * 0.3,
  r: 0.8 + Math.random() * 1.4,
  alpha: 0.08 + Math.random() * 0.18,
  color: Math.random() > 0.6 ? '0,212,154' : '30,122,255'
}));

function drawParticles() {
  dataPts.forEach(p => {
    p.x = (p.x + p.vx + W) % W; p.y = (p.y + p.vy + H) % H;
    ctx.beginPath();
    ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
    ctx.fillStyle = `rgba(${p.color},${p.alpha})`;
    ctx.fill();
  });
}

function animate() {
  ctx.clearRect(0, 0, W, H);
  drawGrid();
  drawParticles();
  chartLines.forEach(l => { l.update(); l.draw(); });
  drawSymbols();
  drawCandles();
  requestAnimationFrame(animate);
}
animate();

/* ══ CURSOR ══ */
const cur = document.getElementById('cursor'), ring = document.getElementById('cursor-ring');
let mx = 0, my = 0, rx = 0, ry = 0;
document.addEventListener('mousemove', e => {
  mx = e.clientX; my = e.clientY;
  cur.style.left = mx + 'px'; cur.style.top = my + 'px';
});
(function lerpRing() {
  rx += (mx - rx) * 0.13; ry += (my - ry) * 0.13;
  ring.style.left = rx + 'px'; ring.style.top = ry + 'px';
  requestAnimationFrame(lerpRing);
})();
document.querySelectorAll('a,button,.plogo,.spdcell,.cryc').forEach(el => {
  el.addEventListener('mouseenter', () => document.body.classList.add('link-hov'));
  el.addEventListener('mouseleave', () => document.body.classList.remove('link-hov'));
});

/* ══ NAV SCROLL ══ */
const mainnav = document.getElementById('mainnav');
addEventListener('scroll', () => mainnav.classList.toggle('scrolled', scrollY > 50), { passive: true });

/* ══ SCROLL REVEAL ══ */
const obs = new IntersectionObserver(entries => {
  entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('on'); obs.unobserve(e.target); } });
}, { threshold: 0.1 });
document.querySelectorAll('.rv,.rvl,.rvr').forEach(el => obs.observe(el));

/* ══ COUNT UP ══ */
function countUp(el) {
  const raw = el.dataset.count, isFloat = raw.includes('.');
  const target = parseFloat(raw), prefix = el.dataset.prefix || '', suffix = el.dataset.suffix || '';
  const dur = 2200, start = performance.now();
  (function step(ts) {
    const p = Math.min((ts - start) / dur, 1), ease = 1 - Math.pow(1 - p, 3), v = target * ease;
    let disp;
    if (isFloat) disp = v.toFixed(1);
    else if (target >= 1000) disp = Math.round(v).toLocaleString();
    else disp = Math.round(v);
    el.textContent = prefix + disp + suffix;
    if (p < 1) requestAnimationFrame(step);
  })(performance.now());
}
const cobs = new IntersectionObserver(entries => {
  entries.forEach(e => { if (e.isIntersecting) { countUp(e.target); cobs.unobserve(e.target); } });
}, { threshold: 0.5 });
document.querySelectorAll('[data-count]').forEach(el => cobs.observe(el));

/* ══ LEVERAGE ANIMATION ══ */
const levEl = document.getElementById('levNum'), levFill = document.getElementById('levFill');
const levTargets = [5, 10, 20, 30, 50, 25, 15, 50, 35, 50];
let li = 0;
setInterval(() => {
  const v = levTargets[li++ % levTargets.length];
  if (levEl) levEl.textContent = v;
  if (levFill) levFill.style.width = (v / 50 * 100) + '%';
}, 2400);

/* ══ MARKET TAB ══ */
document.querySelectorAll('.mkttab').forEach(t => {
  t.addEventListener('click', () => {
    document.querySelectorAll('.mkttab').forEach(x => x.classList.remove('on'));
    t.classList.add('on');
  });
});

/* ══ LIVE TICKER PRICE FLICKER ══ */
document.querySelectorAll('#tickerTrack span > span:nth-child(2)').forEach(el => {
  setInterval(() => {
    const n = parseFloat(el.textContent.replace(/[$,]/g, ''));
    if (!isNaN(n)) {
      const j = (Math.random() - 0.5) * n * 0.0012;
      el.textContent = '$' + (n + j).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }
  }, 2800 + Math.random() * 2000);
});
</script>

    <?php echo $__env->make('layouts.livechat', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
 <?php echo $__env->make('layouts.lang', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
 <?php echo $__env->make('partials.theme-toggle', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</body>
</html>
<?php /**PATH /home/bitonomy/public_html/resources/views/home/index.blade.php ENDPATH**/ ?>