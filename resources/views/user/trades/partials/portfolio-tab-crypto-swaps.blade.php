{{-- Portfolio Tab: Crypto Swaps --}}
@php
    $iconMap = [
        'BTC'  => ['fa-brands fa-bitcoin',       'linear-gradient(135deg,#f7931a,#e8820c)'],
        'ETH'  => ['fa-brands fa-ethereum',       'linear-gradient(135deg,#627eea,#4a5fc7)'],
        'SOL'  => ['fa-solid fa-bars-staggered',  'linear-gradient(135deg,#9945ff,#7733dd)'],
        'XRP'  => ['fa-solid fa-droplet',         'linear-gradient(135deg,#00aae4,#0077b6)'],
        'BNB'  => ['fa-solid fa-cubes',           'linear-gradient(135deg,#f0b90b,#c19407)'],
        'USDT' => ['fa-solid fa-dollar-sign',     'linear-gradient(135deg,#26a17b,#1a8060)'],
        'USDC' => ['fa-solid fa-dollar-sign',     'linear-gradient(135deg,#2775ca,#1c5ea7)'],
        'LTC'  => ['fa-solid fa-litecoin-sign',   'linear-gradient(135deg,#a0a0a0,#6e6e6e)'],
        'ADA'  => ['fa-solid fa-a',               'linear-gradient(135deg,#0d1e4f,#1a3a7a)'],
        'DOT'  => ['fa-solid fa-circle-dot',      'linear-gradient(135deg,#e6007a,#b00060)'],
        'LINK' => ['fa-solid fa-link',            'linear-gradient(135deg,#2a5ada,#1a44c0)'],
        'BCH'  => ['fa-solid fa-b',               'linear-gradient(135deg,#0ac18e,#07906b)'],
        'XLM'  => ['fa-solid fa-star',            'linear-gradient(135deg,#14b6e7,#0d8aae)'],
        'AAVE' => ['fa-solid fa-ghost',           'linear-gradient(135deg,#b6509e,#8e3a7c)'],
        'USD'  => ['fa-solid fa-dollar-sign',     'linear-gradient(135deg,#4a6cf7,#6e8efb)'],
    ];
    $coinIcon = function(string $sym) use ($iconMap): array {
        return $iconMap[strtoupper($sym)] ?? ['fa-solid fa-circle-dollar-to-slot', 'linear-gradient(135deg,#444,#666)'];
    };
@endphp

{{-- Stats --}}
<div class="grid grid-cols-2 gap-[9px] mb-[9px]">
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Holdings Value</div>
        <div class="font-sora font-bold text-[1.2rem] text-blue2">@money($totalCryptoValue)</div>
    </div>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Unrealized P/L</div>
        <div class="font-sora font-bold text-[1.2rem] {{ $totalCryptoPL >= 0 ? 'text-grn' : 'text-red2' }}">
            {{ $totalCryptoPL >= 0 ? '+' : '' }}@money($totalCryptoPL)
        </div>
    </div>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Total Swaps</div>
        <div class="font-sora font-bold text-[1.2rem] text-white">{{ $totalSwapCount }}</div>
    </div>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Fees Paid</div>
        <div class="font-sora font-bold text-[1.2rem] text-[#aaa]">@money($totalSwapFees)</div>
    </div>
</div>

{{-- Holdings --}}
<div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[9px] px-0.5">Current Holdings</div>

@if($cryptoHoldings->count() > 0)
    <div class="space-y-[7px] mb-[9px]">
        @foreach($cryptoHoldings as $h)
            @php
                $sym = strtoupper($h->asset->symbol);
                [$icon, $grad] = $coinIcon($sym);
                $pl    = $h->unrealized_pl;
                $plPct = $h->pl_pct;
                $isUp  = $pl >= 0;
            @endphp
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] px-[15px] py-[13px]">
                <div class="flex items-center justify-between gap-3">
                    {{-- Icon + name --}}
                    <div class="flex items-center gap-[10px] shrink-0">
                        <div class="w-[40px] h-[40px] rounded-full flex items-center justify-center shrink-0"
                             style="background: {{ $grad }}">
                            <i class="{{ $icon }} text-white text-[.88rem]"></i>
                        </div>
                        <div>
                            <div class="text-[.92rem] font-semibold text-white">{{ $sym }}</div>
                            <div class="text-[.72rem] text-[#444]">
                                {{ number_format($h->balance, 8, '.', '') }} {{ $sym }}
                            </div>
                        </div>
                    </div>

                    {{-- Value + P/L --}}
                    <div class="text-right">
                        <div class="font-sora font-bold text-[1.05rem] text-white">@money($h->current_value)</div>
                        <div class="text-[.78rem] font-medium {{ $isUp ? 'text-grn' : 'text-red2' }}">
                            {{ $isUp ? '+' : '' }}@money($pl)
                            <span class="text-[.68rem] opacity-70">({{ $isUp ? '+' : '' }}{{ number_format($plPct, 2) }}%)</span>
                        </div>
                        <div class="text-[.68rem] text-[#444] mt-0.5">
                            @money($h->current_price) / {{ $sym }} &middot; avg @money($h->avg_cost)
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[20px] text-center mb-[9px]">
        <div class="text-[.82rem] text-[#444]">No crypto holdings yet</div>
    </div>
@endif

{{-- Quick link --}}
<a href="{{ route('user.convert') }}"
   class="flex items-center justify-between bg-[#111] border border-[#1e1e1e] rounded-[13px] px-[15px] py-[12px] mb-[9px] group hover:border-blue2/30 transition-colors">
    <div class="flex items-center gap-[10px]">
        <div class="w-[36px] h-[36px] rounded-full flex items-center justify-center" style="background:linear-gradient(135deg,#4a6cf7,#6e8efb)">
            <i class="fa-solid fa-arrows-rotate text-white text-[.82rem]"></i>
        </div>
        <div>
            <div class="text-[.88rem] font-medium text-white">New Swap</div>
            <div class="text-[.72rem] text-[#444]">Go to Convert</div>
        </div>
    </div>
    <i class="fa-solid fa-chevron-right text-[#444] text-[.78rem] group-hover:text-[#aaa] transition-colors"></i>
</a>

{{-- Swap History --}}
<div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[9px] px-0.5">Swap History</div>

@if($swapHistory->count() > 0)
    <div class="space-y-[7px]">
        @foreach($swapHistory as $swap)
            @php
                [$fromIcon, $fromGrad] = $coinIcon($swap->source);
                [$toIcon,   $toGrad]   = $coinIcon($swap->dest);
            @endphp
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] px-[15px] py-[12px]">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-[10px] shrink-0">
                        <div class="relative shrink-0">
                            <div class="w-[36px] h-[36px] rounded-full flex items-center justify-center"
                                 style="background: {{ $fromGrad }}">
                                <i class="{{ $fromIcon }} text-white text-[.8rem]"></i>
                            </div>
                            <div class="absolute -bottom-[2px] -right-[6px] w-[20px] h-[20px] rounded-full flex items-center justify-center border-2 border-[#111]"
                                 style="background: {{ $toGrad }}">
                                <i class="{{ $toIcon }} text-white text-[.6rem]"></i>
                            </div>
                        </div>
                        <div class="ml-[6px]">
                            <div class="text-[.85rem] font-medium text-white">
                                {{ strtoupper($swap->source) }} → {{ strtoupper($swap->dest) }}
                            </div>
                            <div class="text-[.72rem] text-[#444]">{{ $swap->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                    <div class="text-right shrink-0">
                        <div class="text-[.88rem] font-semibold text-white">
                            {{ number_format($swap->amount, 8, '.', '') }}
                            <span class="text-[.7rem] font-normal text-[#444]">{{ strtoupper($swap->source) }}</span>
                        </div>
                        <div class="text-[.78rem] text-[#4a6cf7]">
                            → {{ number_format($swap->quantity, 8, '.', '') }}
                            <span class="text-[.65rem] text-[#444]">{{ strtoupper($swap->dest) }}</span>
                        </div>
                        @if(!empty($swap->fee_amount) && $swap->fee_amount > 0)
                            <div class="text-[.65rem] text-[#444] mt-0.5">Fee @money($swap->fee_amount)</div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[30px] text-center">
        <i class="fa-solid fa-arrows-rotate text-[#333] text-[2rem] mb-[12px] block"></i>
        <div class="text-[.88rem] text-[#444]">No swaps yet</div>
        <div class="text-[.75rem] text-[#333] mt-1">Your swap history will appear here</div>
    </div>
@endif
