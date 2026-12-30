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

    @php
        $asset = $trade->tradingAsset;
        $isBinary = ($trade->trade_type ?? 'binary') === 'binary';
        $isOpen = $trade->status === 'open';
        $isBuy = $trade->action === 'buy';
        $direction = $isBuy ? 1 : -1;
        $currentPrice = $asset ? $asset->price : null;
        $entryPrice = $trade->entry_price;
        $exitPrice = $trade->exit_price;

        // Unrealized P/L for open trades
        $unrealizedPL = null;
        if ($isOpen && $currentPrice && $entryPrice > 0) {
            $priceChange = ($currentPrice - $entryPrice) / $entryPrice;
            $unrealizedPL = round($trade->amount * $priceChange * $direction, 2);
        }

        $displayPrice = $isOpen ? $currentPrice : $exitPrice;
        $displayPL = $isOpen ? $unrealizedPL : $trade->profit_loss;

        // Price movement direction
        $priceUp = null;
        if ($displayPrice && $entryPrice) {
            $priceUp = $isBuy
                ? ($displayPrice >= $entryPrice)
                : ($displayPrice <= $entryPrice);
        }

        // Duration formatting
        if ($isBinary && $trade->duration) {
            if ($trade->duration >= 1440) {
                $durationLabel = ($trade->duration / 1440) . 'd';
            } elseif ($trade->duration >= 60) {
                $durationLabel = ($trade->duration / 60) . 'h';
            } else {
                $durationLabel = $trade->duration . 'm';
            }
        } else {
            $durationLabel = null;
        }
    @endphp

<div class="inner-page">

    {{-- Back + Title --}}
    <div class="inner-hdr">
        <div class="inner-back" onclick="history.back()"><i class="fa-solid fa-chevron-left"></i></div>
        <div class="inner-title">Trade #{{ $trade->id }}</div>
        <span class="text-[.72rem] text-[#444] ml-auto">
            <a href="{{ route('user.trades.history') }}" class="text-blue2 hover:underline">Trade History</a>
            <i class="fa-solid fa-chevron-right text-[.6rem] mx-1 text-[#333]"></i>
            Trade #{{ $trade->id }}
        </span>
    </div>

    {{-- Section 1: Trade Header --}}
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3">
                @if($asset && $asset->logo_url)
                    <img src="{{ $asset->logo_url }}" alt="{{ $asset->symbol }}" class="w-[46px] h-[46px] rounded-full bg-[#1a1a1a]" loading="lazy">
                @else
                    <div class="w-[46px] h-[46px] rounded-full bg-[#1a1a1a] flex items-center justify-center text-sm font-bold text-[#aaa]">
                        {{ $asset ? strtoupper(substr($asset->symbol ?? $asset->name, 0, 2)) : '?' }}
                    </div>
                @endif
                <div>
                    <h1 class="font-sora font-bold text-[1.1rem] text-white">
                        {{ $asset ? $asset->name : ($trade->asset_name ?? 'Unknown Asset') }}
                        @if($asset && $asset->symbol)
                            <span class="text-[#444] font-normal text-[.82rem]">{{ $asset->symbol }}</span>
                        @endif
                    </h1>
                    <div class="flex flex-wrap items-center gap-1.5 mt-1">
                        <span class="inline-flex items-center px-2 py-0.5 text-[10px] font-semibold rounded-[6px] bg-[rgba(74,108,247,.1)] text-blue2">
                            {{ ucfirst($trade->trade_type ?? 'binary') }}
                        </span>
                        @if($trade->is_demo)
                            <span class="inline-flex items-center px-2 py-0.5 text-[10px] font-semibold rounded-[6px] bg-[rgba(245,197,66,.08)] text-[#f5c542]">DEMO</span>
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 text-[10px] font-semibold rounded-[6px] bg-[rgba(0,212,124,.1)] text-grn">LIVE</span>
                        @endif
                        @if($isOpen)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[10px] font-semibold rounded-[6px] bg-[rgba(0,212,156,.1)] text-acc">
                                <span class="w-1.5 h-1.5 rounded-full bg-acc animate-pulse" aria-hidden="true"></span>
                                Open
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[10px] font-semibold rounded-[6px] bg-[#1a1a1a] text-[#555]">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#555]" aria-hidden="true"></span>
                                Closed
                            </span>
                        @endif
                        @if(!$isOpen && $trade->result)
                            @if($trade->result === 'WIN')
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[10px] font-semibold rounded-[6px] bg-[rgba(0,212,124,.1)] text-grn">
                                    <i class="fa-solid fa-arrow-trend-up text-[9px]"></i> WIN
                                </span>
                            @elseif($trade->result === 'LOSS')
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[10px] font-semibold rounded-[6px] bg-[rgba(255,69,96,.1)] text-red2">
                                    <i class="fa-solid fa-arrow-trend-down text-[9px]"></i> LOSS
                                </span>
                            @endif
                        @endif
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-2">
                @if($isOpen && !$isBinary && !$trade->close_requested_at)
                    <form method="POST" action="{{ route('trades.requestClose') }}" onsubmit="return confirm('Are you sure you want to close this position?')">
                        @csrf
                        <input type="hidden" name="trade_id" value="{{ $trade->id }}">
                        <button type="submit" class="px-4 py-[10px] rounded-[12px] text-[.88rem] font-medium transition-opacity hover:opacity-[.88] bg-[rgba(255,69,96,.1)] text-red2 border border-[rgba(255,69,96,.2)]">
                            Request Close
                        </button>
                    </form>
                @elseif($isOpen && !$isBinary && $trade->close_requested_at)
                    <span class="inline-flex items-center gap-1.5 px-4 py-[10px] text-[.88rem] font-medium text-[#f5c542] bg-[rgba(245,197,66,.06)] rounded-[12px] border border-[rgba(245,197,66,.15)]">
                        <i class="fa-solid fa-clock text-[.8rem]"></i>
                        Close Pending
                    </span>
                @endif
                <a href="{{ route('trade') }}" class="bg-[#4a6cf7] hover:opacity-[.88] text-white px-4 py-[10px] rounded-[12px] text-[.88rem] font-medium transition-opacity">
                    Trade Again
                </a>
            </div>
        </div>
    </div>

    {{-- Section 2: Price Action Card --}}
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[18px] mb-[9px]">
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 sm:gap-10">
            {{-- Entry Price --}}
            <div class="text-center">
                <span class="text-[.68rem] text-[#444] uppercase tracking-[.07em] block mb-1">Entry Price</span>
                <span class="font-sora font-bold text-[1.6rem] text-white">
                    {{ $entryPrice ? \App\Helpers\CurrencyHelper::formatForUser($entryPrice) : '—' }}
                </span>
            </div>

            {{-- Arrow + P/L --}}
            <div class="flex flex-col items-center gap-1">
                <i class="fa-solid fa-arrow-right-long text-[1.6rem] {{ $priceUp === true ? 'text-grn' : ($priceUp === false ? 'text-red2' : 'text-[#333]') }}"></i>
                @if($displayPL !== null)
                    <span class="font-sora font-bold text-[1.1rem] {{ $displayPL >= 0 ? 'text-grn' : 'text-red2' }}" aria-label="Profit or loss: {{ \App\Helpers\CurrencyHelper::formatForUser($displayPL) }}">
                        {{ $displayPL >= 0 ? '+' : '' }}@money($displayPL)
                    </span>
                    @if($isOpen)
                        <span class="text-[.68rem] text-[#444]">(Unrealized)</span>
                    @endif
                @endif
            </div>

            {{-- Exit / Current Price --}}
            <div class="text-center">
                <span class="text-[.68rem] text-[#444] uppercase tracking-[.07em] block mb-1" aria-live="{{ $isOpen ? 'polite' : 'off' }}">
                    {{ $isOpen ? 'Current Price' : 'Exit Price' }}
                </span>
                <span class="font-sora font-bold text-[1.6rem] {{ $priceUp === true ? 'text-grn' : ($priceUp === false ? 'text-red2' : 'text-white') }}">
                    {{ $displayPrice ? \App\Helpers\CurrencyHelper::formatForUser($displayPrice) : '—' }}
                </span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-[9px] mb-[9px]">
        {{-- Section 3: Trade Parameters --}}
        <div class="lg:col-span-2 bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[14px] font-medium">Trade Parameters</div>
            <div class="grid grid-cols-2 lg:grid-cols-3 gap-[9px]">
                {{-- Direction --}}
                <div class="bg-[#161616] border border-[#1e1e1e] rounded-[10px] p-[12px]">
                    <span class="text-[.68rem] text-[#444] uppercase tracking-[.07em] block mb-1">Direction</span>
                    <span class="inline-flex items-center gap-1.5 font-sora text-[.88rem] font-semibold uppercase {{ $isBuy ? 'text-grn' : 'text-red2' }}">
                        <i class="fa-solid {{ $isBuy ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down' }}"></i>
                        {{ $trade->action }}
                    </span>
                </div>
                {{-- Amount --}}
                <div class="bg-[#161616] border border-[#1e1e1e] rounded-[10px] p-[12px]">
                    <span class="text-[.68rem] text-[#444] uppercase tracking-[.07em] block mb-1">Amount</span>
                    <span class="font-sora text-[.88rem] font-semibold text-white">@money($trade->amount)</span>
                </div>
                {{-- Leverage --}}
                <div class="bg-[#161616] border border-[#1e1e1e] rounded-[10px] p-[12px]">
                    <span class="text-[.68rem] text-[#444] uppercase tracking-[.07em] block mb-1">Leverage</span>
                    <span class="font-sora text-[.88rem] font-semibold text-white">{{ $trade->leverage }}x</span>
                </div>
                {{-- Duration / Time Open --}}
                <div class="bg-[#161616] border border-[#1e1e1e] rounded-[10px] p-[12px]">
                    <span class="text-[.68rem] text-[#444] uppercase tracking-[.07em] block mb-1">
                        {{ $isBinary ? 'Duration' : 'Time Open' }}
                    </span>
                    <span class="font-sora text-[.88rem] font-semibold text-white">
                        @if($isBinary && $durationLabel)
                            {{ $durationLabel }}
                        @elseif(!$isBinary)
                            {{ \Carbon\Carbon::parse($trade->created_at)->diffForHumans(null, true) }}
                        @else
                            —
                        @endif
                    </span>
                </div>
                {{-- P/L --}}
                <div class="bg-[#161616] border border-[#1e1e1e] rounded-[10px] p-[12px]">
                    <span class="text-[.68rem] text-[#444] uppercase tracking-[.07em] block mb-1">
                        {{ $isOpen ? 'Unrealized P/L' : 'Realized P/L' }}
                    </span>
                    @include('user.trades.partials.pnl-display', ['value' => $displayPL])
                </div>
                {{-- Take Profit / Stop Loss --}}
                @if($trade->take_profit || $trade->stop_loss)
                    <div class="bg-[#161616] border border-[#1e1e1e] rounded-[10px] p-[12px]">
                        <span class="text-[.68rem] text-[#444] uppercase tracking-[.07em] block mb-1">TP / SL</span>
                        <span class="font-sora text-[.82rem] text-white">
                            <span class="text-grn">{{ $trade->take_profit ? \App\Helpers\CurrencyHelper::formatForUser($trade->take_profit) : '—' }}</span>
                            <span class="text-[#333] mx-1">/</span>
                            <span class="text-red2">{{ $trade->stop_loss ? \App\Helpers\CurrencyHelper::formatForUser($trade->stop_loss) : '—' }}</span>
                        </span>
                    </div>
                @endif
            </div>
        </div>

        {{-- Section 4: Timeline --}}
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[14px] font-medium">Timeline</div>
            <div class="relative" role="list" aria-label="Trade timeline">
                @php
                    $steps = [];
                    $steps[] = [
                        'label' => 'Trade Opened',
                        'time' => $trade->created_at,
                        'done' => true,
                    ];
                    if ($isBinary && $trade->expires_at) {
                        $expired = \Carbon\Carbon::parse($trade->expires_at)->isPast();
                        $steps[] = [
                            'label' => $expired ? 'Expired' : 'Expires At',
                            'time' => $trade->expires_at,
                            'done' => $expired,
                            'countdown' => !$expired && $isOpen,
                        ];
                    }
                    if (!$isBinary && $trade->close_requested_at) {
                        $steps[] = [
                            'label' => 'Close Requested',
                            'time' => $trade->close_requested_at,
                            'done' => true,
                        ];
                    } elseif (!$isBinary && $isOpen) {
                        $steps[] = [
                            'label' => 'Close Request',
                            'time' => null,
                            'done' => false,
                        ];
                    }
                    if (!$isOpen) {
                        $steps[] = [
                            'label' => 'Trade Settled',
                            'time' => $trade->settled_at ?? $trade->updated_at,
                            'done' => true,
                            'extra' => $trade->settled_by ? 'by ' . ucfirst($trade->settled_by) : null,
                        ];
                    } else {
                        $steps[] = [
                            'label' => 'Settlement',
                            'time' => null,
                            'done' => false,
                        ];
                    }
                @endphp

                @foreach($steps as $index => $step)
                    <div class="flex gap-3 {{ !$loop->last ? 'pb-5' : '' }}" role="listitem">
                        {{-- Dot + Line --}}
                        <div class="flex flex-col items-center">
                            <div class="w-[12px] h-[12px] rounded-full mt-0.5 flex-shrink-0 {{ $step['done'] ? 'bg-[#4a6cf7]' : 'bg-[#1a1a1a] border border-[#252525]' }}" aria-hidden="true"></div>
                            @if(!$loop->last)
                                <div class="w-[1.5px] flex-1 mt-1 {{ $step['done'] ? 'bg-[rgba(74,108,247,.3)]' : 'bg-[#1e1e1e]' }}" aria-hidden="true"></div>
                            @endif
                        </div>
                        {{-- Content --}}
                        <div class="flex-1 min-w-0 pb-1">
                            <p class="text-[.82rem] font-medium {{ $step['done'] ? 'text-white' : 'text-[#444]' }}">
                                {{ $step['label'] }}
                            </p>
                            @if($step['time'])
                                <p class="text-[.72rem] text-[#444] mt-0.5" title="{{ \Carbon\Carbon::parse($step['time'])->format('Y-m-d H:i:s') }}">
                                    {{ \Carbon\Carbon::parse($step['time'])->format('M d, Y H:i') }}
                                    <span class="text-[#333]">&middot; {{ \Carbon\Carbon::parse($step['time'])->diffForHumans() }}</span>
                                </p>
                                @if(!empty($step['countdown']))
                                    <p class="text-[.72rem] text-[#f5c542] font-medium mt-0.5 countdown-timer" data-expiry="{{ \Carbon\Carbon::parse($step['time'])->timestamp }}" aria-live="polite"></p>
                                @endif
                            @elseif(!$step['done'])
                                <p class="text-[.72rem] text-[#333] italic mt-0.5">Pending</p>
                            @endif
                            @if(!empty($step['extra']))
                                <p class="text-[.68rem] text-[#444] mt-0.5">{{ $step['extra'] }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Section 5: TradingView Chart --}}
    @if($asset && $asset->symbol)
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden mb-[9px]">
            <div class="px-[15px] py-[11px] border-b border-[#161616]">
                <span class="text-[.82rem] font-medium text-white">Price Chart</span>
            </div>
            <div class="tradingview-widget-container" style="height:350px;">
                <div id="tradingview_chart" style="height:100%;"></div>
            </div>
        </div>
    @endif

</div>{{-- /.inner-page --}}

@endsection

@section('scripts')
<script>
    // Countdown timer for binary trades
    document.querySelectorAll('.countdown-timer').forEach(function(el) {
        const expiry = parseInt(el.dataset.expiry);
        function tick() {
            const now = Math.floor(Date.now() / 1000);
            const diff = expiry - now;
            if (diff <= 0) {
                el.textContent = 'Expired';
                return;
            }
            const h = Math.floor(diff / 3600);
            const m = Math.floor((diff % 3600) / 60);
            const s = diff % 60;
            el.textContent = (h > 0 ? h + ':' : '') + String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
            if (diff <= 60) el.classList.add('animate-pulse');
            requestAnimationFrame(tick);
        }
        tick();
    });

    @if($asset && $asset->symbol)
    // TradingView widget
    (function() {
        const script = document.createElement('script');
        script.src = 'https://s3.tradingview.com/tv.js';
        script.onload = function() {
            new TradingView.widget({
                "autosize": true,
                "symbol": "{{ $asset->symbol }}",
                "interval": "15",
                "timezone": "Etc/UTC",
                "theme": "dark",
                "style": "1",
                "locale": "en",
                "toolbar_bg": "#000000",
                "enable_publishing": false,
                "hide_side_toolbar": true,
                "allow_symbol_change": false,
                "container_id": "tradingview_chart",
                "backgroundColor": "#000000",
                "gridColor": "rgba(255,255,255,0.03)"
            });
        };
        document.head.appendChild(script);
    })();
    @endif
</script>
@endsection
