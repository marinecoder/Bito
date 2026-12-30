{{--
    Trade Card — Mobile-responsive card for a single trade
    Usage: @include('user.trades.partials.trade-card-mobile', ['trade' => $trade])
--}}
@php
    $asset = $trade->tradingAsset ?? null;
    $tradeType = $trade->trade_type ?? 'binary';
    $isSpot = $tradeType === 'spot';
    $isClosed = $trade->status === 'closed';
    $detailUrl = route('user.trades.show', $trade->id);
@endphp

<a href="{{ $detailUrl }}" class="block bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden hover:border-[#2a2a2a] transition-colors" aria-label="Trade {{ $trade->asset_name }} — {{ ucfirst($trade->action) }} — {{ ucfirst($trade->status) }}">
    {{-- Card Header --}}
    <div class="px-[15px] py-[11px] flex items-center justify-between border-b border-[#1a1a1a]">
        <div class="flex items-center gap-2.5 min-w-0">
            @include('user.trades.partials.asset-cell', ['trade' => $trade])
        </div>
        <div class="flex items-center gap-1.5 shrink-0">
            <span class="px-1.5 py-0.5 text-[10px] font-semibold rounded-[6px] {{ $tradeType === 'binary' ? 'bg-[rgba(0,212,156,.1)] text-acc' : 'bg-[rgba(74,108,247,.1)] text-blue2' }}">
                {{ ucfirst($tradeType) }}
            </span>
            @if($trade->is_demo)
                <span class="px-1.5 py-0.5 text-[10px] font-semibold rounded-[6px] bg-[rgba(245,197,66,.08)] text-[#f5c542]">DEMO</span>
            @endif
            <span class="px-1.5 py-0.5 text-[10px] font-semibold rounded-[6px] uppercase {{ $trade->action === 'buy' ? 'bg-[rgba(0,212,124,.1)] text-grn' : 'bg-[rgba(255,69,96,.1)] text-red2' }}">
                {{ $trade->action }}
            </span>
        </div>
    </div>

    {{-- Card Body --}}
    <div class="px-[15px] py-[11px]">
        <div class="grid grid-cols-3 gap-[9px]">
            {{-- Amount --}}
            <div>
                <p class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-0.5">Amount</p>
                <p class="font-sora text-[.88rem] font-semibold text-white">@money($trade->amount)</p>
            </div>
            {{-- Leverage --}}
            <div>
                <p class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-0.5">Leverage</p>
                <p class="font-sora text-[.88rem] font-semibold text-white">{{ $trade->leverage }}x</p>
            </div>
            {{-- Entry Price --}}
            <div>
                <p class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-0.5">Entry</p>
                <p class="font-sora text-[.82rem] text-[#aaa]">
                    @if($trade->entry_price) @money($trade->entry_price) @else — @endif
                </p>
            </div>
        </div>
    </div>

    {{-- Card Footer --}}
    <div class="px-[15px] py-[10px] bg-[#0d0d0d] border-t border-[#1a1a1a] flex items-center justify-between">
        <div class="flex items-center gap-2">
            {{-- Status --}}
            <span class="px-2 py-0.5 text-[10px] font-medium rounded-full {{ $isClosed ? 'bg-[#1a1a1a] text-[#444]' : 'bg-[rgba(0,212,156,.1)] text-acc' }}">
                {{ ucfirst($trade->status) }}
            </span>
            {{-- Result --}}
            @if($trade->result === 'WIN')
                <span class="px-2 py-0.5 text-[10px] font-medium rounded-full bg-[rgba(0,212,124,.1)] text-grn">WIN</span>
            @elseif($trade->result === 'LOSS')
                <span class="px-2 py-0.5 text-[10px] font-medium rounded-full bg-[rgba(255,69,96,.1)] text-red2">LOSS</span>
            @else
                <span class="px-2 py-0.5 text-[10px] font-medium rounded-full bg-[rgba(245,197,66,.08)] text-[#f5c542]">PENDING</span>
            @endif
        </div>
        {{-- P/L --}}
        @include('user.trades.partials.pnl-display', ['value' => $trade->profit_loss, 'size' => 'base'])
    </div>

    {{-- Time Row --}}
    <div class="px-[15px] py-[8px] border-t border-[#161616] flex items-center justify-between text-[.72rem] text-[#444]">
        <span title="{{ \Carbon\Carbon::parse($trade->created_at)->format('Y-m-d H:i:s') }}">{{ \Carbon\Carbon::parse($trade->created_at)->diffForHumans() }}</span>
        @if($isClosed && $trade->settled_by)
            <span>Settled by {{ ucfirst($trade->settled_by) }}</span>
        @elseif(!$isClosed && $trade->expires_at)
            <span class="countdown-timer text-[#f5c542] font-sora font-medium" data-expiry="{{ \Carbon\Carbon::parse($trade->expires_at)->timestamp }}" aria-live="polite"></span>
        @endif
    </div>
</a>
