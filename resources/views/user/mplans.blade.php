@extends('layouts.dash1')
@section('title', $title)
@section('content')

    <x-danger-alert />
    <x-success-alert />

    {{-- Ticker Tape --}}
    @include('user.partials.ticker-tape')

    {{-- Quick Nav --}}
    @include('user.partials.quick-nav')

    <div class="inner-page">

        {{-- Page Header --}}
        <div class="inner-hdr">
            <div class="inner-back" onclick="history.back()"><i class="fa-solid fa-chevron-left"></i></div>
            <div>
                <div class="inner-title">Investment Plans</div>
                <div class="text-[#555] text-[.72rem] mt-[1px]">
                    {{ count($plans) }} plans available{{ $activePlanCount > 0 ? ' · ' . $activePlanCount . ' active' : '' }}
                </div>
            </div>
            <a href="{{ route('myplans', 'All') }}"
               class="ml-auto px-[13px] py-[6px] rounded-[20px] text-[.75rem] font-medium bg-[#111] border border-[#1e1e1e] text-[#444] hover:border-[#2a2a2a] hover:text-[#aaa] whitespace-nowrap no-underline transition-all inline-flex items-center gap-[6px]">
                <i class="fa-regular fa-folder text-[.7rem]"></i> My Plans
            </a>
        </div>

        {{-- Plans Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-[9px]">
            @foreach ($plans as $plan)
                @php
                    $tag = strtolower($plan->tag ?? '');
                    if (in_array($tag, ['elite', 'platinum', 'vip'])) {
                        $tierBorderColor = '#00d47c';
                        $tierBadgeBg    = 'rgba(0,212,124,.1)';
                        $tierBadgeTxt   = '#00d47c';
                        $tierFaIcon     = 'fa-star';
                        $tierHeaderBg   = 'rgba(0,212,124,.03)';
                        $tierRateColor  = '#00d47c';
                    } elseif (in_array($tag, ['premium', 'gold', 'best value'])) {
                        $tierBorderColor = '#f5c542';
                        $tierBadgeBg    = 'rgba(245,197,66,.1)';
                        $tierBadgeTxt   = '#f5c542';
                        $tierFaIcon     = 'fa-trophy';
                        $tierHeaderBg   = 'rgba(245,197,66,.03)';
                        $tierRateColor  = '#f5c542';
                    } elseif (in_array($tag, ['popular', 'silver', 'recommended'])) {
                        $tierBorderColor = '#4a6cf7';
                        $tierBadgeBg    = 'rgba(74,108,247,.1)';
                        $tierBadgeTxt   = '#6e8efb';
                        $tierFaIcon     = 'fa-bolt';
                        $tierHeaderBg   = 'rgba(74,108,247,.03)';
                        $tierRateColor  = '#6e8efb';
                    } else {
                        $tierBorderColor = '#1e1e1e';
                        $tierBadgeBg    = 'rgba(74,108,247,.1)';
                        $tierBadgeTxt   = '#6e8efb';
                        $tierFaIcon     = 'fa-coins';
                        $tierHeaderBg   = '';
                        $tierRateColor  = '#6e8efb';
                    }
                @endphp
                <div class="bg-[#111] rounded-[13px] overflow-hidden transition-all"
                     style="border:1px solid {{ $tierBorderColor }};"
                     x-data="{
                        amount: {{ $plan->min_price }},
                        min: {{ $plan->min_price }},
                        max: {{ $plan->max_price }},
                        rate: {{ $plan->increment_amount }},
                        type: '{{ $plan->increment_type }}',
                        interval: '{{ $plan->increment_interval }}',
                        get roi() {
                            let amt = Math.max(this.min, Math.min(this.max, this.amount || this.min));
                            return this.type === 'Percentage' ? (amt * this.rate / 100).toFixed(2) : parseFloat(this.rate).toFixed(2);
                        },
                        get projected() {
                            let r = parseFloat(this.roi);
                            let multipliers = {'Monthly': 1, 'Weekly': 4.3, 'Daily': 30, 'Hourly': 720, 'Every 30 Minutes': 1440};
                            let m = multipliers[this.interval] || 30;
                            return (r * m).toFixed(2);
                        }
                     }">

                    {{-- Plan Header --}}
                    <div class="p-[15px] text-center border-b border-[#161616]"
                         style="{{ $tierHeaderBg ? 'background:' . $tierHeaderBg . ';' : '' }}">
                        <div class="inline-flex items-center justify-center w-[38px] h-[38px] rounded-[10px] bg-[#1a1a1a] mb-[10px]">
                            <i class="fa-solid {{ $tierFaIcon }}" style="color:{{ $tierRateColor }};font-size:.9rem;"></i>
                        </div>
                        <h3 class="text-[.95rem] font-[500] text-white">{{ $plan->name }}</h3>
                        @if ($plan->tag)
                            <span class="inline-block mt-[4px] px-[8px] py-[2px] text-[.68rem] font-[600] rounded-[20px]"
                                  style="background:{{ $tierBadgeBg }};color:{{ $tierBadgeTxt }};">{{ $plan->tag }}</span>
                        @endif
                        <div class="mt-[10px]">
                            <span class="font-sora font-[300] text-[1.6rem]"
                                  style="color:{{ $tierRateColor }};">{{ $plan->increment_amount }}{{ $plan->increment_type == 'Percentage' ? '%' : \App\Helpers\CurrencyHelper::getUserSymbol() }}</span>
                            <span class="text-[.72rem] text-[#555] ml-[4px]">{{ $plan->increment_interval }}</span>
                        </div>
                    </div>

                    {{-- Plan Details --}}
                    <div class="p-[15px] space-y-[8px]">
                        <div class="flex items-center justify-between">
                            <span class="text-[#444] text-[.72rem] uppercase tracking-[.07em]">Minimum</span>
                            <span class="text-white text-[.82rem] font-[500] font-sora">@money($plan->min_price)</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[#444] text-[.72rem] uppercase tracking-[.07em]">Maximum</span>
                            <span class="text-white text-[.82rem] font-[500] font-sora">@money($plan->max_price)</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-[#444] text-[.72rem] uppercase tracking-[.07em]">Duration</span>
                            <span class="text-white text-[.82rem] font-[500]">{{ $plan->expiration }}</span>
                        </div>
                        @if ($plan->gift > 0)
                            <div class="flex items-center justify-between">
                                <span class="text-[#444] text-[.72rem] uppercase tracking-[.07em]">Bonus</span>
                                <span class="text-grn text-[.82rem] font-[500] font-sora">@money($plan->gift)</span>
                            </div>
                        @endif
                    </div>

                    {{-- ROI Calculator --}}
                    <div class="px-[15px] pb-[12px]">
                        <div class="bg-[#0d0d0d] border border-[#1e1e1e] rounded-[10px] p-[12px]">
                            <div class="text-[#444] text-[.68rem] uppercase tracking-[.07em] mb-[8px]">Calculate Returns</div>
                            <input type="number" x-model.number="amount"
                                   :min="min" :max="max"
                                   :placeholder="'@userCurrency' + min + ' – @userCurrency' + max"
                                   class="w-full px-[13px] py-[10px] rounded-[10px] bg-[#111] border border-[#1e1e1e] text-white text-[.88rem] placeholder-[#333] focus:outline-none focus:border-[#2a2a2a] mb-[8px]">
                            <div class="flex items-center justify-between text-[.72rem]">
                                <span class="text-[#555]">Per {{ $plan->increment_interval }}</span>
                                <span class="text-grn font-[500] font-sora" x-text="'@userCurrency' + roi"></span>
                            </div>
                            <div class="flex items-center justify-between text-[.72rem] mt-[4px]">
                                <span class="text-[#555]">Est. Monthly</span>
                                <span class="text-blue2 font-[500] font-sora" x-text="'@userCurrency' + projected"></span>
                            </div>
                        </div>
                    </div>

                    {{-- Invest Button --}}
                    <div class="px-[15px] pb-[15px]">
                        <button type="button"
                                onclick="openInvestDrawer({{ $plan->id }})"
                                class="w-full py-[14px] rounded-[12px] bg-[#4a6cf7] hover:opacity-[.88] text-white text-[.95rem] font-[500] transition-all">
                            Invest Now
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Empty State --}}
        @if (count($plans) == 0)
            <div class="text-center py-12 px-5 text-[#444]">
                <i class="fa-solid fa-chart-bar text-[2rem] block mb-[10px] opacity-20"></i>
                <p class="text-[.84rem]">No investment plans available at the moment.</p>
            </div>
        @endif

    </div>

    {{-- Invest Slide-Over Drawer --}}
    <div x-data="{ open: false }"
         x-on:open-invest-drawer.window="open = true"
         x-on:keydown.escape.window="open = false">
        {{-- Backdrop --}}
        <div x-show="open" x-cloak
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-40"
             style="background:rgba(0,0,0,.72);backdrop-filter:blur(4px);"
             @click="open = false"></div>
        {{-- Drawer Panel --}}
        <div x-show="open" x-cloak
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="translate-x-full"
             class="fixed inset-y-0 right-0 z-50 w-full max-w-lg overflow-y-auto"
             style="background:#0d0d0d;border-left:1px solid #1e1e1e;">
            {{-- Drawer Header --}}
            <div class="sticky top-0 z-10 flex items-center justify-between px-[18px] py-[14px]"
                 style="background:rgba(13,13,13,.98);border-bottom:1px solid #161616;">
                <div class="flex items-center gap-[12px]">
                    <button @click="open = false"
                            class="w-[36px] h-[36px] flex items-center justify-center rounded-[10px] text-[#888] hover:text-white transition-colors"
                            style="background:#111;border:1px solid #1e1e1e;">
                        <i class="fa-solid fa-chevron-left text-[.75rem]"></i>
                    </button>
                    <div class="text-[.95rem] font-[500] text-white">Invest in Plan</div>
                </div>
                <button @click="open = false"
                        class="w-[36px] h-[36px] flex items-center justify-center rounded-[10px] text-[#888] hover:text-white transition-colors"
                        style="background:#111;border:1px solid #1e1e1e;">
                    <i class="fa-solid fa-xmark text-[.85rem]"></i>
                </button>
            </div>
            {{-- Livewire Component --}}
            <div class="p-[18px]">
                <livewire:user.investment-plan />
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    function openInvestDrawer(planId) {
        Livewire.emit('selectPlanById', planId);
        window.dispatchEvent(new CustomEvent('open-invest-drawer'));
    }
</script>
@endpush
