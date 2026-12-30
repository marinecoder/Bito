@extends('layouts.dash1')
@section('title', $title)
@section('content')

    {{-- Alerts --}}
    <x-danger-alert />
    <x-success-alert />

    {{-- Ticker --}}
    @include('user.partials.ticker-tape')

    {{-- Back link --}}
    <div class="mb-4">
        <a href="{{ route('user.stocks.index') }}" class="inline-flex items-center gap-1 text-sm text-[#555] hover:text-white transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" /></svg>
            Back to Stocks
        </a>
    </div>

    {{-- Stock Header --}}
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-6 mb-6">
        <div class="flex items-center gap-4 mb-4">
            @if($asset->logo_url)
                <img src="{{ $asset->logo_url }}" alt="{{ $asset->symbol }}" class="w-14 h-14 rounded-full object-cover bg-[#161616]">
            @else
                <div class="w-14 h-14 rounded-full bg-brand-blue/10 flex items-center justify-center text-blue2 font-bold text-lg">
                    {{ substr($asset->symbol, 0, 2) }}
                </div>
            @endif
            <div>
                <h1 class="font-sora text-xl font-bold text-white">{{ $asset->name }}</h1>
                <p class="text-sm text-[#555]">{{ $asset->symbol }}</p>
            </div>
        </div>
        <div class="flex items-end gap-3">
            <span class="font-sora text-3xl font-bold text-white">@money($asset->price)</span>
            @if($asset->price_change_pct_24h)
                <span class="text-sm font-medium px-2 py-0.5 rounded {{ $asset->price_change_pct_24h >= 0 ? 'bg-grn/10 text-grn' : 'bg-red2/10 text-red2' }}">
                    {{ $asset->price_change_pct_24h >= 0 ? '+' : '' }}{{ number_format($asset->price_change_pct_24h, 2) }}%
                    @if($asset->price_change_24h)
                        (@money(abs($asset->price_change_24h)))
                    @endif
                </span>
            @endif
        </div>
        @if($asset->high_24h || $asset->low_24h || $asset->volume_24h)
        <div class="flex items-center gap-6 mt-3 text-xs text-[#555]">
            @if($asset->high_24h) <span>High: @money($asset->high_24h)</span> @endif
            @if($asset->low_24h) <span>Low: @money($asset->low_24h)</span> @endif
            @if($asset->volume_24h) <span>Vol: {{ number_format($asset->volume_24h) }}</span> @endif
        </div>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Trade Form --}}
        <div class="lg:col-span-2">
            <div x-data="{ tab: 'buy', buyAmount: '', sellShares: '' }" class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-6">
                {{-- Tab Switch --}}
                <div class="flex gap-1 mb-6 bg-[#161616] rounded-[10px] p-1">
                    <button @click="tab = 'buy'" :class="tab === 'buy' ? 'bg-grn text-white' : 'text-[#aaa] hover:text-white'"
                            class="flex-1 py-2 text-sm font-medium rounded-md transition-colors">Buy</button>
                    <button @click="tab = 'sell'" :class="tab === 'sell' ? 'bg-red2 text-white' : 'text-[#aaa] hover:text-white'"
                            class="flex-1 py-2 text-sm font-medium rounded-md transition-colors">Sell</button>
                </div>

                {{-- Buy Form --}}
                <div x-show="tab === 'buy'" x-cloak>
                    <form action="{{ route('user.stocks.buy') }}" method="POST">
                        @csrf
                        <input type="hidden" name="trading_asset_id" value="{{ $asset->id }}">

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-[#aaa] mb-1.5">Amount (@userCurrencyCode)</label>
                            <input type="number" name="amount" x-model="buyAmount" step="0.01" min="1" required
                                   class="w-full bg-[#161616] border border-[#1e1e1e] rounded-[10px] px-3 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-brand-blue"
                                   placeholder="Enter dollar amount..." />
                        </div>

                        <div class="bg-[#161616] rounded-[10px] p-4 mb-4">
                            <div class="flex justify-between text-sm mb-2">
                                <span class="text-[#555]">You will receive</span>
                                <span class="text-white font-medium" x-text="buyAmount > 0 ? (buyAmount / {{ $asset->price }}).toFixed(6) + ' shares' : '—'"></span>
                            </div>
                            <div class="flex justify-between text-sm mb-2">
                                <span class="text-[#555]">Price per share</span>
                                <span class="text-white">@money($asset->price)</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-[#555]">Available balance</span>
                                <span class="text-white">@money(Auth::user()->account_bal - (Auth::user()->frozen_bal ?? 0))</span>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-grn hover:bg-grn/90 text-white rounded-[10px] py-2.5 text-sm font-medium transition-colors">
                            Buy {{ $asset->symbol }}
                        </button>
                    </form>
                </div>

                {{-- Sell Form --}}
                <div x-show="tab === 'sell'" x-cloak>
                    @if($position && $position->shares > 0)
                        <form action="{{ route('user.stocks.sell') }}" method="POST">
                            @csrf
                            <input type="hidden" name="trading_asset_id" value="{{ $asset->id }}">

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-[#aaa] mb-1.5">Shares to sell</label>
                                <div class="relative">
                                    <input type="number" name="shares" x-model="sellShares" step="0.00000001" min="0.00000001" max="{{ $position->shares }}" required
                                           class="w-full bg-[#161616] border border-[#1e1e1e] rounded-[10px] px-3 py-2.5 text-sm text-white focus:outline-none focus:ring-2 focus:ring-brand-blue pr-16"
                                           placeholder="Enter shares..." />
                                    <button type="button" @click="sellShares = {{ $position->shares }}"
                                            class="absolute right-2 top-1/2 -translate-y-1/2 text-xs font-medium text-blue2 hover:text-brand-blue px-2 py-1">MAX</button>
                                </div>
                                <p class="text-xs text-[#555] mt-1">Available: {{ number_format($position->shares, 6) }} shares</p>
                            </div>

                            <div class="bg-[#161616] rounded-[10px] p-4 mb-4">
                                <div class="flex justify-between text-sm mb-2">
                                    <span class="text-[#555]">You will receive</span>
                                    <span class="text-white font-medium" x-text="sellShares > 0 ? '@userCurrency' + (sellShares * {{ Auth::user()->convertToUserCurrency($asset->price) }}).toFixed(2) : '—'"></span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-[#555]">Current price</span>
                                    <span class="text-white">@money($asset->price)</span>
                                </div>
                            </div>

                            <button type="submit" class="w-full bg-red2 hover:bg-red2/90 text-white rounded-[10px] py-2.5 text-sm font-medium transition-colors">
                                Sell {{ $asset->symbol }}
                            </button>
                        </form>
                    @else
                        <div class="text-center py-8">
                            <p class="text-[#555] text-sm">You don't hold any shares of {{ $asset->symbol }}.</p>
                            <p class="text-[#555] text-xs mt-1">Buy some shares first to start selling.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Position Card --}}
        <div>
            @if($position && $position->shares > 0)
                <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-5 mb-6">
                    <h3 class="text-sm font-semibold text-white mb-4">Your Position</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-[#555]">Shares</span>
                            <span class="text-white font-medium">{{ number_format($position->shares, 6) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-[#555]">Avg Cost</span>
                            <span class="text-white">@money($position->avg_buy_price)</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-[#555]">Total Invested</span>
                            <span class="text-white">@money($position->total_invested)</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-[#555]">Market Value</span>
                            <span class="text-white font-medium">@money($position->current_value)</span>
                        </div>
                        <div class="border-t border-[#1e1e1e] pt-3 flex justify-between text-sm">
                            <span class="text-[#555]">Unrealized P/L</span>
                            <span class="font-semibold {{ $position->unrealized_pnl >= 0 ? 'text-grn' : 'text-red2' }}">
                                {{ $position->unrealized_pnl >= 0 ? '+' : '-' }}@money(abs($position->unrealized_pnl))
                                ({{ $position->unrealized_pnl_percent >= 0 ? '+' : '' }}{{ number_format($position->unrealized_pnl_percent, 2) }}%)
                            </span>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Recent Trades --}}
            @if($recentTrades->count() > 0)
                <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-5">
                    <h3 class="text-sm font-semibold text-white mb-4">Recent Trades</h3>
                    <div class="space-y-2">
                        @foreach($recentTrades as $trade)
                            <div class="flex items-center justify-between text-xs py-2 border-b border-[#1e1e1e] last:border-0">
                                <div class="flex items-center gap-2">
                                    <span class="px-1.5 py-0.5 rounded font-medium {{ $trade->type === 'buy' ? 'bg-grn/10 text-grn' : 'bg-red2/10 text-red2' }}">
                                        {{ strtoupper($trade->type) }}
                                    </span>
                                    <span class="text-[#aaa]">{{ number_format($trade->shares, 4) }} @ @money($trade->price_per_share)</span>
                                </div>
                                <span class="text-[#555]">{{ $trade->created_at->format('M d') }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

@endsection
