{{-- Portfolio Tab: Pre-IPO --}}
@php $preIpoPL = $totalPreIpoValue - $totalPreIpoCost; @endphp

{{-- Stats --}}
<div class="grid grid-cols-2 gap-[9px] mb-[9px]">
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Holdings</div>
        <div class="font-sora font-bold text-[1.2rem] text-white">{{ $preIpoHoldings->count() }}</div>
    </div>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Total Cost</div>
        <div class="font-sora font-bold text-[1.2rem] text-blue2">@money($totalPreIpoCost)</div>
    </div>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Current Value</div>
        <div class="font-sora font-bold text-[1.2rem] text-white">@money($totalPreIpoValue)</div>
    </div>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Unrealized P/L</div>
        <div class="font-sora font-bold text-[1.2rem] {{ $preIpoPL >= 0 ? 'text-grn' : 'text-red2' }}">
            {{ $preIpoPL >= 0 ? '+' : '' }}@money($preIpoPL)
        </div>
    </div>
</div>

@if($preIpoHoldings->count() > 0)
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
        @foreach($preIpoHoldings as $holding)
            @php $pnl = $holding->unrealized_pnl ?? 0; @endphp
            <div class="flex items-center gap-[14px] px-[15px] py-[14px] border-b border-[#0d0d0d]">
                <div class="w-[46px] h-[46px] rounded-full bg-[#1a1a1a] flex items-center justify-center shrink-0">
                    @if($holding->company && $holding->company->logo)
                        <img src="{{ asset('storage/app/public/' . $holding->company->logo) }}" alt="" class="w-full h-full rounded-full object-cover">
                    @else
                        <span class="text-[.72rem] font-bold text-[#aaa]">{{ strtoupper(substr($holding->company->symbol ?? $holding->company->name ?? '?', 0, 2)) }}</span>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <div class="font-medium text-[.95rem] text-white">{{ $holding->company->name ?? 'Unknown' }}</div>
                    <div class="text-[.78rem] text-[#444] mt-0.5">{{ number_format($holding->shares) }} shares &middot; @money($holding->purchase_price) avg</div>
                </div>
                <div class="text-right shrink-0">
                    <div class="font-medium text-[.95rem] text-white">@money($holding->current_value ?? 0)</div>
                    <div class="text-[.78rem] mt-0.5 {{ $pnl >= 0 ? 'text-grn' : 'text-red2' }}">
                        {{ $pnl >= 0 ? '+' : '' }}@money($pnl)
                        @if($holding->unrealized_pnl_percent)
                            ({{ $pnl >= 0 ? '+' : '' }}{{ number_format($holding->unrealized_pnl_percent, 1) }}%)
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    @include('user.trades.partials.empty-state', [
        'icon' => 'building',
        'title' => 'No Pre-IPO holdings',
        'message' => 'You haven\'t purchased any Pre-IPO shares yet.',
        'actionUrl' => route('user.pre-ipo.index'),
        'actionLabel' => 'Browse Pre-IPO',
    ])
@endif


