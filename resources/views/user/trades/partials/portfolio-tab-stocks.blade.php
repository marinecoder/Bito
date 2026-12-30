{{-- Portfolio Tab: Stock Shares --}}
@php $stockPL = $totalStockValue - $totalStockInvested; @endphp

{{-- Stats --}}
<div class="grid grid-cols-2 gap-[9px] mb-[9px]">
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Total Invested</div>
        <div class="font-sora font-bold text-[1.2rem] text-white">@money($totalStockInvested)</div>
    </div>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Current Value</div>
        <div class="font-sora font-bold text-[1.2rem] text-blue2">@money($totalStockValue)</div>
    </div>
    <div class="col-span-2 bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Unrealized P/L</div>
        <div class="font-sora font-bold text-[1.2rem] {{ $stockPL >= 0 ? 'text-grn' : 'text-red2' }}">
            {{ $stockPL >= 0 ? '+' : '' }}@money($stockPL)
        </div>
    </div>
</div>

@if($stockPositions->count() > 0)
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
        <div class="flex items-center justify-between px-[15px] py-[12px] border-b border-[#1e1e1e]">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em]">Stock Holdings</div>
            <a href="{{ route('user.stocks.portfolio') }}" class="text-[.72rem] text-blue2">Full Portfolio</a>
        </div>
        @foreach($stockPositions as $pos)
        <div class="flex items-center gap-[14px] px-[15px] py-[14px] border-b border-[#0d0d0d]">
            <div class="w-[46px] h-[46px] rounded-full bg-[#1a1a1a] flex items-center justify-center shrink-0">
                @if($pos->asset && $pos->asset->logo_url)
                    <img src="{{ $pos->asset->logo_url }}" alt="{{ $pos->asset->symbol }}" class="w-full h-full rounded-full object-cover">
                @else
                    <span class="text-[.72rem] font-bold text-[#aaa]">{{ strtoupper(substr($pos->asset->symbol ?? 'ST', 0, 2)) }}</span>
                @endif
            </div>
            <div class="flex-1 min-w-0">
                <div class="font-medium text-[.95rem] text-white">{{ $pos->asset->symbol ?? 'N/A' }}</div>
                <div class="text-[.78rem] text-[#444] mt-0.5">{{ number_format($pos->shares, 4) }} shares &middot; @money($pos->avg_buy_price) avg</div>
            </div>
            <div class="text-right shrink-0">
                <div class="font-medium text-[.95rem] text-white">@money($pos->current_value)</div>
                <div class="text-[.78rem] mt-0.5 {{ $pos->unrealized_pnl >= 0 ? 'text-grn' : 'text-red2' }}">
                    {{ $pos->unrealized_pnl >= 0 ? '+' : '' }}@money($pos->unrealized_pnl)
                </div>
            </div>
        </div>
        @endforeach
    </div>
@else
    @include('user.trades.partials.empty-state', [
        'icon' => 'chart-bar',
        'title' => 'No stock positions yet',
        'message' => 'Browse available stocks to start building your portfolio.',
        'actionUrl' => route('user.stocks.index'),
        'actionLabel' => 'Browse Stocks',
    ])
@endif
