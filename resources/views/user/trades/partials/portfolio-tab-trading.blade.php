{{-- Portfolio Tab: Trading --}}
@php
    $allocationTotal = $tradeAllocation->sum();
    $allocationColors = [
        'crypto'  => '#4a6cf7',
        'forex'   => '#6e8efb',
        'stock'   => '#f5c542',
        'etf'     => '#00d47c',
        'index'   => '#ff4560',
        'unknown' => '#333',
    ];
@endphp

{{-- Stats --}}
<div class="grid grid-cols-2 gap-[9px] mb-[9px]">
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Invested</div>
        <div class="font-sora font-bold text-[1.2rem] text-white">@money($totalTradeInvested)</div>
    </div>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Unrealized P/L</div>
        <div class="font-sora font-bold text-[1.2rem] {{ $totalUnrealizedPL >= 0 ? 'text-grn' : 'text-red2' }}">
            {{ $totalUnrealizedPL >= 0 ? '+' : '' }}@money($totalUnrealizedPL)
        </div>
    </div>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Realized P/L</div>
        <div class="font-sora font-bold text-[1.2rem] {{ $realizedPL >= 0 ? 'text-grn' : 'text-red2' }}">
            {{ $realizedPL >= 0 ? '+' : '' }}@money($realizedPL)
        </div>
    </div>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Open Positions</div>
        <div class="font-sora font-bold text-[1.2rem] text-white">{{ $openTrades->count() }}</div>
    </div>
</div>

{{-- Asset Allocation --}}
@if($allocationTotal > 0)
<div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
    <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[12px]">Asset Allocation</div>
    <div class="flex rounded-full overflow-hidden h-[6px] bg-[#1a1a1a] mb-[12px]">
        @foreach($tradeAllocation as $class => $amount)
            <div style="width: {{ ($amount / $allocationTotal) * 100 }}%; background: {{ $allocationColors[$class] ?? '#333' }};"
                 title="{{ ucfirst($class) }}: @money($amount)"></div>
        @endforeach
    </div>
    <div class="flex flex-wrap gap-x-[14px] gap-y-[6px]">
        @foreach($tradeAllocation as $class => $amount)
        <div class="flex items-center gap-1.5">
            <div class="w-2 h-2 rounded-full shrink-0" style="background: {{ $allocationColors[$class] ?? '#333' }};"></div>
            <span class="text-[.72rem] text-[#444] capitalize">{{ $class }}</span>
            <span class="text-[.72rem] font-medium text-white">@money($amount)</span>
        </div>
        @endforeach
    </div>
</div>
@endif

{{-- Open Positions --}}
<div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[9px] px-0.5">Open Positions</div>

@if($positionsByAsset->count() > 0)
    @foreach($positionsByAsset as $assetId => $trades)
        @php
            $asset = $trades->first()->tradingAsset;
            $assetInvested = $trades->sum('amount');
            $assetPL = $trades->sum('unrealized_pl');
        @endphp
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] mb-[9px] overflow-hidden">
            {{-- Asset Header --}}
            <div class="flex items-center justify-between px-[15px] py-[12px] border-b border-[#1e1e1e]">
                <div class="flex items-center gap-[10px]">
                    @if($asset && $asset->logo_url)
                        <img src="{{ $asset->logo_url }}" alt="" class="w-[36px] h-[36px] rounded-full bg-[#1a1a1a]" loading="lazy">
                    @else
                        <div class="w-[36px] h-[36px] rounded-full bg-[#1a1a1a] flex items-center justify-center text-[.72rem] font-bold text-[#aaa]">
                            {{ strtoupper(substr(($asset ? $asset->symbol : '?'), 0, 2)) }}
                        </div>
                    @endif
                    <div>
                        <div class="font-medium text-[.9rem] text-white">{{ $asset ? $asset->name : 'Unknown' }}</div>
                        @if($asset && $asset->symbol)<div class="text-[.72rem] text-[#444]">{{ $asset->symbol }}</div>@endif
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-[.68rem] text-[#444] mb-0.5">Net P/L</div>
                    @include('user.trades.partials.pnl-display', ['value' => $assetPL])
                </div>
            </div>
            {{-- Trades --}}
            @foreach($trades as $trade)
            <a href="{{ route('user.trades.show', $trade->id) }}" class="flex items-center justify-between px-[15px] py-[11px] border-b border-[#161616] active:bg-[#161616] transition-colors">
                <div class="flex items-center gap-[10px]">
                    <div class="w-[32px] h-[32px] rounded-[8px] flex items-center justify-center text-[.65rem] font-bold {{ $trade->action === 'buy' ? 'bg-[rgba(0,212,124,.1)] text-grn' : 'bg-[rgba(255,69,96,.1)] text-red2' }}">
                        {{ strtoupper($trade->action) }}
                    </div>
                    <div>
                        <div class="font-medium text-[.88rem] text-white">@money($trade->amount)</div>
                        <div class="text-[.72rem] text-[#444]">{{ $trade->leverage }}x leverage</div>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    @include('user.trades.partials.pnl-display', ['value' => $trade->unrealized_pl, 'size' => 'sm'])
                    <i class="fa-solid fa-chevron-right text-[#333] text-[.65rem]"></i>
                </div>
            </a>
            @endforeach
            <div class="px-[15px] py-[8px] text-[.72rem] text-[#444]">
                {{ $trades->count() }} position{{ $trades->count() !== 1 ? 's' : '' }} &middot; @money($assetInvested) invested
            </div>
        </div>
    @endforeach
@else
    @include('user.trades.partials.empty-state', [
        'icon' => 'chart-bar',
        'title' => 'No open trades',
        'message' => 'You have no open live trades. Start trading to build your portfolio.',
        'actionUrl' => route('trade'),
        'actionLabel' => 'Start Trading',
    ])
@endif

{{-- Recent Activity --}}
@if($recentClosed->count() > 0)
<div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mt-[9px]">
    <div class="flex items-center justify-between mb-[12px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em]">Recent Activity</div>
        <a href="{{ route('user.trades.history') }}" class="text-[.72rem] text-blue2">View All</a>
    </div>
    <div class="space-y-[12px]">
        @foreach($recentClosed as $trade)
            @php $asset = $trade->tradingAsset; @endphp
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-[10px] min-w-0">
                    @if($asset && $asset->logo_url)
                        <img src="{{ $asset->logo_url }}" alt="" class="w-[28px] h-[28px] rounded-full bg-[#1a1a1a] shrink-0" loading="lazy">
                    @else
                        <div class="w-[28px] h-[28px] rounded-full bg-[#1a1a1a] flex items-center justify-center text-[.65rem] font-bold text-[#aaa] shrink-0">
                            {{ strtoupper(substr(($asset ? $asset->symbol : $trade->asset_name) ?? '?', 0, 2)) }}
                        </div>
                    @endif
                    <div class="min-w-0">
                        <div class="text-[.82rem] font-medium text-white truncate">{{ $asset ? $asset->name : $trade->asset_name }}</div>
                        <div class="text-[.7rem] text-[#444]">{{ \Carbon\Carbon::parse($trade->settled_at ?? $trade->updated_at)->diffForHumans() }}</div>
                    </div>
                </div>
                @include('user.trades.partials.pnl-display', ['value' => $trade->profit_loss, 'size' => 'sm'])
            </div>
        @endforeach
    </div>
</div>
@endif


