<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?php echo e($settings?->site_name ?? config('app.name')); ?> - <?php echo $__env->yieldContent('title'); ?>">
    <title><?php echo $__env->yieldContent('title'); ?> | <?php echo e($settings?->site_name ?? config('app.name')); ?></title>

    <!-- Favicon -->
    <link rel="icon" href="<?php echo e(asset('storage/app/public/' . ($settings?->favicon ?? 'favicon.ico'))); ?>" sizes="any">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

    <!-- Tailwind CSS (Play CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
    tailwind.config = {
        theme: {
            extend: {
                fontFamily: {
                    sans: ['DM Sans', 'system-ui', 'sans-serif'],
                    display: ['Sora', 'sans-serif'],
                },
                colors: {
                    surface: {
                        base: '<?php echo e($themeColors->surface_base ?? '#0F1115'); ?>',
                        raised: '<?php echo e($themeColors->surface_raised ?? '#161A1E'); ?>',
                        overlay: '<?php echo e($themeColors->surface_overlay ?? '#1C2127'); ?>',
                        border: '<?php echo e($themeColors->surface_border ?? '#2A2F36'); ?>',
                        'border-light': '<?php echo e($themeColors->surface_border_light ?? '#363C44'); ?>',
                    },
                    content: {
                        primary: '<?php echo e($themeColors->content_primary ?? '#E8EAED'); ?>',
                        secondary: '<?php echo e($themeColors->content_secondary ?? '#9AA0AB'); ?>',
                        tertiary: '<?php echo e($themeColors->content_tertiary ?? '#6B7280'); ?>',
                        inverse: '<?php echo e($themeColors->surface_base ?? '#0F1115'); ?>',
                    },
                    primary: {
                        DEFAULT: '<?php echo e($themeColors->primary_color ?? '#059669'); ?>',
                        hover: '<?php echo e($themeColors->primary_light ?? '#34D399'); ?>',
                        light: '<?php echo e($themeColors->primary_light ?? '#34D399'); ?>',
                        dark: '<?php echo e($themeColors->primary_dark ?? '#047857'); ?>',
                        subtle: '<?php echo \App\Models\ThemeColor::hexToRgba($themeColors->primary_color ?? '#059669', 0.12); ?>',
                    },
                    line: {
                        DEFAULT: '<?php echo e($themeColors->surface_border ?? '#2A2F36'); ?>',
                        subtle: '<?php echo e($themeColors->surface_base ?? '#0F1115'); ?>',
                        strong: '<?php echo e($themeColors->surface_border_light ?? '#363C44'); ?>',
                    },
                    gain:     '<?php echo e($themeColors->gain_color ?? '#22C55E'); ?>',
                    loss:     '<?php echo e($themeColors->loss_color ?? '#EF4444'); ?>',
                    positive: '<?php echo e($themeColors->gain_color ?? '#22C55E'); ?>',
                    negative: '<?php echo e($themeColors->loss_color ?? '#EF4444'); ?>',
                    warning:  '<?php echo e($themeColors->warning_color ?? '#F59E0B'); ?>',
                    info:     '<?php echo e($themeColors->info_color ?? '#3B82F6'); ?>',
                },
                keyframes: {
                    slideUp: {
                        from: { opacity: '0', transform: 'translateY(28px)' },
                        to:   { opacity: '1', transform: 'translateY(0)' }
                    }
                },
                animation: {
                    'slide-up': 'slideUp .6s ease both',
                },
            },
        },
    }
    </script>
    <style type="text/tailwindcss">
    @layer  base {
        :root {
            --color-surface-base: <?php echo e($themeColors->surface_base ?? '#0F1115'); ?>;
            --color-surface-raised: <?php echo e($themeColors->surface_raised ?? '#161A1E'); ?>;
            --color-surface-overlay: <?php echo e($themeColors->surface_overlay ?? '#1C2127'); ?>;
            --color-surface-border: <?php echo e($themeColors->surface_border ?? '#2A2F36'); ?>;
            --color-surface-border-light: <?php echo e($themeColors->surface_border_light ?? '#363C44'); ?>;
            --color-content-primary: <?php echo e($themeColors->content_primary ?? '#E8EAED'); ?>;
            --color-content-secondary: <?php echo e($themeColors->content_secondary ?? '#9AA0AB'); ?>;
            --color-content-tertiary: <?php echo e($themeColors->content_tertiary ?? '#6B7280'); ?>;
        }
        html { background-color: <?php echo e($themeColors->surface_base ?? '#0F1115'); ?>; }
        body { font-family: 'DM Sans', system-ui, sans-serif; color: <?php echo e($themeColors->content_secondary ?? '#9AA0AB'); ?>; -webkit-font-smoothing: antialiased; }
        select {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236B7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.5rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
            -webkit-appearance: none; -moz-appearance: none; appearance: none;
            padding-right: 2.5rem;
        }
    }
    </style>
    <style>
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: <?php echo e($themeColors->surface_base ?? '#0F1115'); ?>; }
        ::-webkit-scrollbar-thumb { background: <?php echo e($themeColors->primary_color ?? '#059669'); ?>; border-radius: 4px; }
        #bgCanvas { position: fixed; inset: 0; z-index: 0; pointer-events: none; }
    </style>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>

    <?php echo $__env->yieldContent('styles'); ?>
    <?php echo $__env->make('partials.theme-head', ['defaultTheme' => 'dark'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>
<body class="bg-surface-base min-h-screen flex flex-col font-sans overflow-x-hidden">
<script>if(document.documentElement.getAttribute('data-theme')==='light'){document.body.classList.add('light-mode');}</script>

<canvas id="bgCanvas"></canvas>

<?php $showLiveActivity = ($settings->site_preference ?? 'live_activity_on') !== 'live_activity_off'; ?>


<?php if($showLiveActivity): ?>
<div x-data="liveActivity()" x-init="start()" class="fixed top-20 left-6 z-50 pointer-events-none" style="max-width: 360px;">
    <div x-show="visible"
         x-transition:enter="transition ease-out duration-500"
         x-transition:enter-start="opacity-0 -translate-y-6"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-300"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-6"
         class="pointer-events-auto relative bg-surface-raised border border-line rounded-xl p-4 flex items-start space-x-3 shadow-xl">
        <span class="absolute -top-1 -right-1 flex h-3 w-3">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-positive opacity-75"></span>
            <span class="relative inline-flex rounded-full h-3 w-3 bg-positive"></span>
        </span>
        <div class="flex-shrink-0 w-10 h-10 rounded-full flex items-center justify-center" :class="current.iconBg">
            <template x-if="current.type === 'trade'">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
            </template>
            <template x-if="current.type === 'deposit'">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m0 0l-4-4m4 4l4-4"/></svg>
            </template>
            <template x-if="current.type === 'withdrawal'">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 20V4m0 0l-4 4m4-4l4 4"/></svg>
            </template>
            <template x-if="current.type === 'copy'">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </template>
            <template x-if="current.type === 'signup'">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            </template>
        </div>
        <div class="flex-1 min-w-0">
            <p class="text-xs font-semibold text-primary uppercase tracking-wide mb-0.5" x-text="current.label"></p>
            <p class="text-sm font-medium text-content-primary leading-snug" x-text="current.message"></p>
            <p class="text-xs text-content-secondary mt-1" x-text="current.time"></p>
        </div>
        <button @click="visible = false" class="flex-shrink-0 text-content-secondary hover:text-content-primary transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
</div>
<?php endif; ?>

<!-- ── NAV ── -->
<nav class="fixed top-0 inset-x-0 z-50 h-16 flex items-center justify-between px-6 sm:px-10 bg-surface-base border-b border-surface-border">
    <a href="/" class="flex items-center gap-3 no-underline">
        <img src="<?php echo e(asset('storage/app/public/' . ($settings?->logo ?? 'logo.png'))); ?>" alt="<?php echo e($settings?->site_name ?? config('app.name')); ?>" class="h-8">
    </a>
    <a href="/" class="flex items-center gap-2 border border-surface-border text-content-secondary hover:text-content-primary rounded-full px-4 py-2 text-sm transition-colors no-underline">
        <i class="fa-solid fa-arrow-left text-xs"></i>
        <span class="hidden sm:inline">Back to homepage</span>
    </a>
</nav>

<!-- ── MAIN ── -->
<main class="flex-1 flex items-center justify-center px-5 pt-28 pb-12 relative z-10">
    <?php echo $__env->yieldContent('content'); ?>
</main>

<!-- Language Selector -->
<?php echo $__env->make('layouts.lang', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php echo $__env->yieldContent('scripts'); ?>

<?php if($showLiveActivity): ?>
<script>
function liveActivity() {
    const cities = [
        'Sarajevo', 'London', 'New York', 'Tokyo', 'Dubai', 'Sydney',
        'Frankfurt', 'Singapore', 'Hong Kong', 'Toronto', 'Zurich',
        'Paris', 'Seoul', 'Mumbai', 'Sao Paulo', 'Lagos', 'Nairobi',
        'Istanbul', 'Cairo', 'Bangkok', 'Kuala Lumpur', 'Johannesburg',
        'Berlin', 'Madrid', 'Amsterdam', 'Stockholm', 'Vienna',
        'Warsaw', 'Prague', 'Budapest', 'Bucharest', 'Dublin',
        'Milan', 'Lisbon', 'Athens', 'Riyadh', 'Doha', 'Abu Dhabi',
        'Manila', 'Jakarta', 'Mexico City', 'Lima', 'Buenos Aires',
        'Santiago', 'Bogota', 'Accra', 'Casablanca', 'Tunis'
    ];
    const assets = ['Gold', 'Silver', 'Bitcoin', 'Ethereum', 'EUR/USD', 'GBP/USD', 'USD/JPY', 'Crude Oil', 'Apple', 'Tesla', 'S&P 500', 'Solana', 'Platinum', 'Natural Gas', 'AUD/USD', 'NASDAQ', 'Ripple', 'Litecoin'];
    const cryptos = ['Bitcoin', 'Ethereum', 'USDT', 'Solana', 'Ripple', 'Litecoin', 'BNB', 'Cardano'];
    const experts = ['Alex M.', 'Sarah K.', 'James W.', 'Maria L.', 'David R.', 'Chen Y.', 'Omar H.', 'Elena V.'];

    function rand(arr) { return arr[Math.floor(Math.random() * arr.length)]; }
    function randAmount(min, max) { return (Math.floor(Math.random() * (max - min + 1)) + min).toLocaleString(); }
    function randTime() {
        var h = Math.floor(Math.random() * 24), m = Math.floor(Math.random() * 60);
        return (h < 10 ? '0' : '') + h + ':' + (m < 10 ? '0' : '') + m;
    }

    function generate() {
        var types = ['trade', 'trade', 'trade', 'deposit', 'deposit', 'withdrawal', 'copy', 'signup'];
        var type = rand(types), city = rand(cities);
        switch (type) {
            case 'trade':
                return { type: 'trade', label: 'Live Trading', iconBg: 'bg-positive',
                    message: 'Trader from ' + city + ' just earned $' + randAmount(500, 250000) + ' trading ' + rand(assets),
                    time: randTime() + ' UTC' };
            case 'deposit':
                return { type: 'deposit', label: 'New Deposit', iconBg: 'bg-primary',
                    message: 'Investor from ' + city + ' deposited $' + randAmount(1000, 100000) + ' via ' + rand(cryptos),
                    time: randTime() + ' UTC' };
            case 'withdrawal':
                return { type: 'withdrawal', label: 'Withdrawal Processed', iconBg: 'bg-info',
                    message: 'Trader from ' + city + ' withdrew $' + randAmount(2000, 150000) + ' successfully',
                    time: randTime() + ' UTC' };
            case 'copy':
                return { type: 'copy', label: 'Copy Trading', iconBg: 'bg-warning',
                    message: 'Trader from ' + city + ' copied ' + rand(experts) + ' with $' + randAmount(5000, 200000),
                    time: randTime() + ' UTC' };
            case 'signup':
                return { type: 'signup', label: 'New Member', iconBg: 'bg-primary',
                    message: 'New trader from ' + city + ' just joined the platform',
                    time: randTime() + ' UTC' };
        }
    }

    return {
        visible: false,
        current: generate(),
        start() {
            var self = this;
            setTimeout(function() { self.show(); }, 3000);
        },
        show() {
            var self = this;
            self.current = generate();
            self.visible = true;
            setTimeout(function() {
                self.visible = false;
                var delay = 3000 + Math.floor(Math.random() * 3000);
                setTimeout(function() { self.show(); }, delay);
            }, 4000);
        }
    };
}
</script>
<?php endif; ?>

<script>
/* ── ANIMATED BACKGROUND ── */
const cvs=document.getElementById('bgCanvas'),ctx=cvs.getContext('2d');
let W,H,tick=0;
function resize(){W=cvs.width=innerWidth;H=cvs.height=innerHeight;}resize();addEventListener('resize',resize);
const CANDLES=Array.from({length:20},mkC);
function mkC(){const bull=Math.random()>.42,bh=12+Math.random()*28;return{x:Math.random()*innerWidth,y:innerHeight+60+Math.random()*200,vy:-(0.14+Math.random()*.28),w:6+Math.random()*8,bull,bh,wT:bh+Math.random()*10,wB:Math.random()*10,a:0.08+Math.random()*.12};}
class PL{constructor(){this.init();}init(){this.pts=[];this.x=-60;this.y=60+Math.random()*(innerHeight-120);this.spd=0.5+Math.random()*.65;this.drift=(Math.random()-.5)*.45;this.col=Math.random()>.5?'0,212,154':'30,122,255';this.a=0.06+Math.random()*.1;this.max=90+Math.floor(Math.random()*70);}update(){const l=this.pts.length?this.pts[this.pts.length-1]:{x:this.x,y:this.y};const ny=Math.max(20,Math.min(H-20,l.y+this.drift+(Math.random()-.5)*3.5));this.pts.push({x:l.x+this.spd*3,y:ny});if(this.pts.length>this.max)this.pts.shift();if(l.x>W+80)this.init();}draw(){if(this.pts.length<2)return;ctx.beginPath();ctx.moveTo(this.pts[0].x,this.pts[0].y);this.pts.forEach(p=>ctx.lineTo(p.x,p.y));ctx.strokeStyle=`rgba(${this.col},${this.a})`;ctx.lineWidth=1.1;ctx.stroke();}}
const LINES=Array.from({length:7},()=>new PL());
const SYM=['₿','Ξ','◎','✦','$','€'];
const FS=Array.from({length:14},()=>({x:Math.random()*innerWidth,y:Math.random()*innerHeight,sym:SYM[Math.floor(Math.random()*SYM.length)],size:10+Math.random()*18,vx:(Math.random()-.5)*.16,vy:-(0.1+Math.random()*.2),a:0.025+Math.random()*.06,rot:Math.random()*Math.PI*2,rs:(Math.random()-.5)*.006,col:Math.random()>.5?'0,212,154':'91,164,255'}));
const PT=Array.from({length:50},()=>({x:Math.random()*innerWidth,y:Math.random()*innerHeight,vx:(Math.random()-.5)*.25,vy:(Math.random()-.5)*.25,r:0.7+Math.random()*1.2,a:0.06+Math.random()*.13,col:Math.random()>.55?'0,212,154':'30,122,255'}));
function loop(){tick++;ctx.clearRect(0,0,W,H);const gs=58,off=(tick*.2)%gs;ctx.strokeStyle='rgba(74,108,247,0.02)';ctx.lineWidth=1;for(let x=-gs+off;x<W+gs;x+=gs){ctx.beginPath();ctx.moveTo(x,0);ctx.lineTo(x,H);ctx.stroke();}for(let y=-gs+off;y<H+gs;y+=gs){ctx.beginPath();ctx.moveTo(0,y);ctx.lineTo(W,y);ctx.stroke();}PT.forEach(p=>{p.x=(p.x+p.vx+W)%W;p.y=(p.y+p.vy+H)%H;ctx.beginPath();ctx.arc(p.x,p.y,p.r,0,Math.PI*2);ctx.fillStyle=`rgba(${p.col},${p.a})`;ctx.fill();});for(let i=0;i<PT.length;i++)for(let j=i+1;j<PT.length;j++){const dx=PT[i].x-PT[j].x,dy=PT[i].y-PT[j].y,d=Math.sqrt(dx*dx+dy*dy);if(d<95){ctx.beginPath();ctx.moveTo(PT[i].x,PT[i].y);ctx.lineTo(PT[j].x,PT[j].y);ctx.strokeStyle=`rgba(74,108,247,${(1-d/95)*.048})`;ctx.lineWidth=.5;ctx.stroke();}}LINES.forEach(l=>{l.update();l.draw();});FS.forEach(s=>{s.x+=s.vx;s.y+=s.vy;s.rot+=s.rs;if(s.y<-40){s.y=H+40;s.x=Math.random()*W;}if(s.x<-40)s.x=W+40;if(s.x>W+40)s.x=-40;ctx.save();ctx.translate(s.x,s.y);ctx.rotate(s.rot);ctx.globalAlpha=s.a;ctx.font=`600 ${s.size}px 'Sora',sans-serif`;ctx.fillStyle=`rgb(${s.col})`;ctx.textAlign='center';ctx.textBaseline='middle';ctx.fillText(s.sym,0,0);ctx.globalAlpha=1;ctx.restore();});CANDLES.forEach((c,i)=>{c.y+=c.vy;if(c.y<-100)CANDLES[i]=mkC();const col=c.bull?`rgba(0,212,154,${c.a})`:`rgba(255,80,110,${c.a})`;ctx.strokeStyle=col;ctx.lineWidth=1.1;ctx.beginPath();ctx.moveTo(c.x+c.w/2,c.y-c.wT);ctx.lineTo(c.x+c.w/2,c.y+c.bh+c.wB);ctx.stroke();ctx.fillStyle=col;ctx.fillRect(c.x,c.y,c.w,c.bh);});requestAnimationFrame(loop);}
loop();
</script>
<?php echo $__env->make('partials.theme-toggle', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</body>
</html>

<?php /**PATH /home/bitonomy/public_html/resources/views/layouts/guest1.blade.php ENDPATH**/ ?>