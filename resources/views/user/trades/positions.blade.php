@extends('layouts.dash1')
@section('title', $title)
@section('content')

    {{-- Alerts --}}
    <x-danger-alert />
    <x-success-alert />
    <x-alert />

    {{-- Ticker + Quick Nav --}}
    @include('user.partials.ticker-tape')
    @include('user.partials.quick-nav')

<div class="inner-page">

    {{-- Back + Title --}}
    <div class="inner-hdr">
        <div class="inner-back" onclick="history.back()"><i class="fa-solid fa-chevron-left"></i></div>
        <div class="inner-title">Open Positions</div>
    </div>

    {{-- Section 1: Summary Stats --}}
    <div class="grid grid-cols-2 gap-[9px] mb-[9px]">
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Total Open</div>
            <div class="font-sora font-bold text-[1.2rem] text-white">{{ $stats['total'] }}</div>
        </div>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Binary Open</div>
            <div class="font-sora font-bold text-[1.2rem] text-white">{{ $stats['binary'] }}</div>
        </div>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Spot Open</div>
            <div class="font-sora font-bold text-[1.2rem] text-white">{{ $stats['spot'] }}</div>
        </div>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Capital at Risk</div>
            <div class="font-sora font-bold text-[1.2rem] text-blue2">{{ \App\Helpers\CurrencyHelper::formatForUser($stats['capital_at_risk']) }}</div>
        </div>
    </div>

    {{-- Section 2: Filter Tabs --}}
    @php
        $currentType = request('type', 'all');
        $currentDemo = request('demo', 'all');
    @endphp
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-[9px]">
        <div class="flex items-center gap-[7px] overflow-x-auto scrollbar-none" role="group" aria-label="Filter by trade type">
            @foreach(['all' => 'All Positions', 'binary' => 'Binary', 'spot' => 'Spot'] as $key => $label)
                @php
                    $count = $key === 'all' ? $stats['total'] : ($key === 'binary' ? $stats['binary'] : $stats['spot']);
                    $isActive = $currentType === $key;
                @endphp
                <a href="{{ route('user.trades.positions', array_merge(request()->except('type'), $key !== 'all' ? ['type' => $key] : [])) }}"
                   class="inline-flex items-center gap-1.5 px-[13px] py-[6px] text-[.75rem] font-medium rounded-[20px] whitespace-nowrap flex-shrink-0 transition-all {{ $isActive ? 'bg-[rgba(74,108,247,.12)] border border-[rgba(74,108,247,.5)] text-blue2' : 'bg-[#111] border border-[#1e1e1e] text-[#444] hover:border-[#2a2a2a] hover:text-[#aaa]' }}"
                   aria-pressed="{{ $isActive ? 'true' : 'false' }}">
                    {{ $label }}
                    <span class="px-1.5 py-0.5 text-[10px] font-bold rounded-full {{ $isActive ? 'bg-[rgba(74,108,247,.2)] text-blue2' : 'bg-[#1a1a1a] text-[#444]' }}">{{ $count }}</span>
                </a>
            @endforeach
        </div>
        <div class="flex items-center gap-[7px]" role="group" aria-label="Filter demo or live">
            @foreach(['all' => 'All', 'live' => 'Live', 'demo' => 'Demo'] as $key => $label)
                @php $isActive = $currentDemo === $key; @endphp
                <a href="{{ route('user.trades.positions', array_merge(request()->except('demo'), $key !== 'all' ? ['demo' => $key] : [])) }}"
                   class="inline-flex items-center px-[13px] py-[6px] text-[.72rem] font-medium rounded-[20px] transition-all {{ $isActive ? 'bg-[rgba(74,108,247,.12)] border border-[rgba(74,108,247,.5)] text-blue2' : 'bg-[#111] border border-[#1e1e1e] text-[#444] hover:border-[#2a2a2a] hover:text-[#aaa]' }}"
                   aria-pressed="{{ $isActive ? 'true' : 'false' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    @if($openTrades->count() > 0)

        {{-- Section 3a: Spot Positions --}}
        @if($spotTrades->count() > 0 && ($currentType === 'all' || $currentType === 'spot'))
            <div class="mb-[9px]">
                <div class="flex items-center gap-2 mb-[9px]">
                    <i class="fa-solid fa-chart-bar text-blue2 text-[.82rem]"></i>
                    <span class="text-[.68rem] text-[#444] uppercase tracking-[.07em] font-medium">Spot Positions</span>
                    <span class="px-1.5 py-0.5 text-[10px] font-bold rounded-full bg-[rgba(74,108,247,.1)] text-blue2">{{ $spotTrades->count() }}</span>
                </div>
                <div class="space-y-[9px]">
                    @foreach($spotTrades as $trade)
                        @php
                            $asset = $trade->tradingAsset;
                            $currentPrice = $asset ? $asset->price : null;
                            $isBuy = $trade->action === 'buy';
                            $priceUp = $currentPrice && $trade->entry_price
                                ? ($isBuy ? $currentPrice >= $trade->entry_price : $currentPrice <= $trade->entry_price)
                                : null;
                        @endphp
                        <article class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden {{ $trade->close_requested_at ? 'border-l-4 border-l-[#f5c542]' : '' }}"
                                 aria-label="Spot position for {{ $asset ? $asset->name : $trade->asset_name }}">
                            <div class="p-[15px]">
                                {{-- Header: Asset + Direction + Demo --}}
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-[12px]">
                                    <div class="flex items-center gap-3">
                                        @if($asset && $asset->logo_url)
                                            <img src="{{ $asset->logo_url }}" alt="" class="w-[34px] h-[34px] rounded-full bg-[#1a1a1a]" loading="lazy">
                                        @else
                                            <div class="w-[34px] h-[34px] rounded-full bg-[#1a1a1a] flex items-center justify-center text-xs font-bold text-[#aaa]">
                                                {{ strtoupper(substr(($asset ? $asset->symbol : $trade->asset_name) ?? '?', 0, 2)) }}
                                            </div>
                                        @endif
                                        <div>
                                            <div class="flex items-center gap-2">
                                                <span class="text-[.88rem] font-semibold text-white">{{ $asset ? $asset->name : $trade->asset_name }}</span>
                                                @if($asset && $asset->symbol)
                                                    <span class="text-[.72rem] text-[#444]">{{ $asset->symbol }}</span>
                                                @endif
                                            </div>
                                            <div class="flex items-center gap-1.5 mt-0.5">
                                                <span class="inline-flex items-center gap-1 text-[.75rem] font-semibold uppercase {{ $isBuy ? 'text-grn' : 'text-red2' }}">
                                                    <i class="fa-solid {{ $isBuy ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down' }} text-[.7rem]"></i>
                                                    {{ $trade->action }}
                                                </span>
                                                @if($trade->is_demo)
                                                    <span class="px-1.5 py-0.5 text-[10px] font-semibold rounded-[6px] bg-[rgba(245,197,66,.08)] text-[#f5c542]">DEMO</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Unrealized P/L --}}
                                    <div class="text-left sm:text-right" aria-live="polite">
                                        <span class="text-[.68rem] text-[#444] block">Unrealized P/L</span>
                                        <span class="font-sora font-bold text-[1.1rem] {{ ($trade->unrealized_pl ?? 0) >= 0 ? 'text-grn' : 'text-red2' }}">
                                            {{ ($trade->unrealized_pl ?? 0) >= 0 ? '+' : '' }}@money($trade->unrealized_pl ?? 0)
                                        </span>
                                    </div>
                                </div>

                                {{-- Price Row --}}
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-[9px] mb-[12px]">
                                    <div class="bg-[#161616] border border-[#1e1e1e] rounded-[10px] p-[10px]">
                                        <span class="text-[.68rem] text-[#444] uppercase tracking-[.07em] block mb-0.5">Entry</span>
                                        <span class="font-sora text-[.82rem] font-medium text-white">{{ $trade->entry_price ? \App\Helpers\CurrencyHelper::formatForUser($trade->entry_price) : '—' }}</span>
                                    </div>
                                    <div class="bg-[#161616] border border-[#1e1e1e] rounded-[10px] p-[10px]">
                                        <span class="text-[.68rem] text-[#444] uppercase tracking-[.07em] block mb-0.5">Current</span>
                                        <span class="font-sora text-[.82rem] font-medium {{ $priceUp === true ? 'text-grn' : ($priceUp === false ? 'text-red2' : 'text-white') }}">
                                            {{ $currentPrice ? \App\Helpers\CurrencyHelper::formatForUser($currentPrice) : '—' }}
                                        </span>
                                    </div>
                                    <div class="bg-[#161616] border border-[#1e1e1e] rounded-[10px] p-[10px]">
                                        <span class="text-[.68rem] text-[#444] uppercase tracking-[.07em] block mb-0.5">Amount</span>
                                        <span class="font-sora text-[.82rem] font-medium text-white">@money($trade->amount)</span>
                                    </div>
                                    <div class="bg-[#161616] border border-[#1e1e1e] rounded-[10px] p-[10px]">
                                        <span class="text-[.68rem] text-[#444] uppercase tracking-[.07em] block mb-0.5">Leverage</span>
                                        <span class="font-sora text-[.82rem] font-medium text-white">{{ $trade->leverage }}x</span>
                                    </div>
                                </div>

                                {{-- Footer: Time + Actions --}}
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pt-[12px] border-t border-[#1e1e1e]">
                                    <span class="text-[.72rem] text-[#444]">
                                        Opened {{ \Carbon\Carbon::parse($trade->created_at)->diffForHumans() }}
                                    </span>
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('user.trades.show', $trade->id) }}" class="text-[.75rem] text-blue2 hover:underline font-medium">
                                            View Details
                                        </a>
                                        @if(!$trade->close_requested_at)
                                            <form method="POST" action="{{ route('trades.requestClose') }}" onsubmit="return confirm('Close this spot position?')">
                                                @csrf
                                                <input type="hidden" name="trade_id" value="{{ $trade->id }}">
                                                <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 text-[.72rem] font-medium rounded-[10px] bg-[rgba(255,69,96,.1)] text-red2 border border-[rgba(255,69,96,.15)] hover:opacity-[.88] transition-opacity">
                                                    <i class="fa-solid fa-circle-xmark text-[.7rem]"></i>
                                                    Request Close
                                                </button>
                                            </form>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-3 py-1.5 text-[.72rem] font-medium rounded-[10px] bg-[rgba(245,197,66,.06)] text-[#f5c542] border border-[rgba(245,197,66,.12)]">
                                                <i class="fa-solid fa-clock text-[.7rem]"></i>
                                                Close Pending
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Section 3b: Binary Positions --}}
        @if($binaryTrades->count() > 0 && ($currentType === 'all' || $currentType === 'binary'))
            <div class="mb-[9px]">
                <div class="flex items-center gap-2 mb-[9px]">
                    <i class="fa-solid fa-bolt text-acc text-[.82rem]"></i>
                    <span class="text-[.68rem] text-[#444] uppercase tracking-[.07em] font-medium">Binary Positions</span>
                    <span class="px-1.5 py-0.5 text-[10px] font-bold rounded-full bg-[rgba(0,212,156,.1)] text-acc">{{ $binaryTrades->count() }}</span>
                </div>

                {{-- Desktop Table --}}
                <div class="hidden md:block bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
                    <table class="w-full text-sm" role="table">
                        <caption class="sr-only">Open binary trades with countdown timers</caption>
                        <thead>
                            <tr class="border-b border-[#1e1e1e]">
                                <th scope="col" class="px-4 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Asset</th>
                                <th scope="col" class="px-4 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Direction</th>
                                <th scope="col" class="px-4 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Amount</th>
                                <th scope="col" class="px-4 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Leverage</th>
                                <th scope="col" class="px-4 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Entry</th>
                                <th scope="col" class="px-4 py-3 text-center text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Time Left</th>
                                <th scope="col" class="px-4 py-3 text-right text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Unrealized P/L</th>
                                <th scope="col" class="px-4 py-3 text-right text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]"><span class="sr-only">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#1a1a1a]">
                            @foreach($binaryTrades as $trade)
                                <tr class="hover:bg-[#161616] transition-colors cursor-pointer"
                                    onclick="window.location='{{ route('user.trades.show', $trade->id) }}'"
                                    role="link" tabindex="0"
                                    data-trade-id="{{ $trade->id }}">
                                    <td class="px-4 py-3">
                                        @include('user.trades.partials.asset-cell', ['trade' => $trade])
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center gap-1 text-[.75rem] font-semibold uppercase {{ $trade->action === 'buy' ? 'text-grn' : 'text-red2' }}">
                                            <i class="fa-solid {{ $trade->action === 'buy' ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down' }} text-[.7rem]"></i>
                                            {{ $trade->action }}
                                        </span>
                                        @if($trade->is_demo)
                                            <span class="ml-1 px-1 py-0.5 text-[10px] font-semibold rounded-[6px] bg-[rgba(245,197,66,.08)] text-[#f5c542]">DEMO</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-white font-medium font-sora text-[.88rem]">@money($trade->amount)</td>
                                    <td class="px-4 py-3">
                                        <span class="px-1.5 py-0.5 text-[.72rem] font-medium rounded-[6px] bg-[#1a1a1a] text-[#aaa]">{{ $trade->leverage }}x</span>
                                    </td>
                                    <td class="px-4 py-3 text-[#aaa] font-sora text-[.82rem]">{{ $trade->entry_price ? \App\Helpers\CurrencyHelper::formatForUser($trade->entry_price) : '—' }}</td>
                                    <td class="px-4 py-3 text-center">
                                        @if($trade->expires_at)
                                            <span class="countdown-timer font-sora font-bold text-[.88rem] text-[#f5c542]" data-expiry="{{ \Carbon\Carbon::parse($trade->expires_at)->timestamp }}" aria-live="polite"></span>
                                        @else
                                            <span class="text-[#444]">—</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        @include('user.trades.partials.pnl-display', ['value' => $trade->unrealized_pl])
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <a href="{{ route('user.trades.show', $trade->id) }}" class="text-[.75rem] text-blue2 hover:underline font-medium" onclick="event.stopPropagation()">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Cards --}}
                <div class="md:hidden space-y-[9px]">
                    @foreach($binaryTrades as $trade)
                        @include('user.trades.partials.trade-card-mobile', ['trade' => $trade])
                    @endforeach
                </div>
            </div>
        @endif

    @else
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[18px]">
            @include('user.trades.partials.empty-state', [
                'icon' => 'briefcase',
                'title' => 'No open positions',
                'message' => 'You don\'t have any active trades right now. Open a position to get started.',
                'actionUrl' => route('trade'),
                'actionLabel' => 'Start Trading',
            ])
        </div>
    @endif

</div>{{-- /.inner-page --}}

@endsection

@section('scripts')
<script>
    // Countdown timers for binary trades
    document.querySelectorAll('.countdown-timer').forEach(function(el) {
        const expiry = parseInt(el.dataset.expiry);
        const tradeRow = el.closest('[data-trade-id]');

        function tick() {
            const now = Math.floor(Date.now() / 1000);
            const diff = expiry - now;
            if (diff <= 0) {
                el.textContent = 'Settling...';
                el.classList.add('animate-pulse');
                // Auto-settle
                if (tradeRow) {
                    const tradeId = tradeRow.dataset.tradeId;
                    fetch('{{ route("trades.process") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({ trade_id: tradeId })
                    }).then(function() {
                        setTimeout(function() { window.location.reload(); }, 1500);
                    });
                }
                return;
            }

            const h = Math.floor(diff / 3600);
            const m = Math.floor((diff % 3600) / 60);
            const s = diff % 60;
            el.textContent = (h > 0 ? h + ':' : '') + String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');

            if (diff <= 60) {
                el.classList.add('animate-pulse');
                el.style.color = '#ff4560';
            }
            requestAnimationFrame(tick);
        }
        tick();
    });
</script>
@endsection
