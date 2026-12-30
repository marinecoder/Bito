@extends('layouts.dash1')
@section('title', $title)
@section('content')

    <x-danger-alert />
    <x-success-alert />

    {{-- Ticker Tape --}}
    @include('user.partials.ticker-tape')

    {{-- Quick Nav --}}
    @include('user.partials.quick-nav')

    {{-- Page Header --}}
    @include('user.partials.page-header', ['title' => 'Swap Crypto', 'subtitle' => 'Earn even more when you swap your account balance to and from crypto'])

    {{-- Balance Cards Grid --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-[9px] mb-[18px]">
        {{-- Account Balance --}}
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <p class="text-[.68rem] uppercase tracking-[.07em] text-[#444] mb-[4px]">Account Balance</p>
            <p class="font-sora font-bold text-[1.2rem] text-blue2">@money(Auth::user()->account_bal)</p>
        </div>

        @if ($moresettings->btc == 'enabled')
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                <div class="flex items-center gap-2 mb-1">
                    <img class="w-5 h-5" src="https://img.icons8.com/color/48/000000/bitcoin--v1.png" alt="BTC" />
                    <span class="text-[.72rem] text-[#555]">BTC</span>
                </div>
                <p class="font-sora text-[.88rem] font-semibold text-white">{{ round($cbalance->btc, 8) }}</p>
                <small class="text-[.72rem] text-[#555] usdelement" id="btc"></small>
            </div>
        @endif

        @if ($moresettings->eth == 'enabled')
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                <div class="flex items-center gap-2 mb-1">
                    <img class="w-5 h-5" src="https://img.icons8.com/fluency/48/000000/ethereum.png" alt="ETH" />
                    <span class="text-[.72rem] text-[#555]">ETH</span>
                </div>
                <p class="font-sora text-[.88rem] font-semibold text-white">{{ round($cbalance->eth, 8) }}</p>
                <small class="text-[.72rem] text-[#555] usdelement" id="eth"></small>
            </div>
        @endif

        @if ($moresettings->ltc == 'enabled')
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                <div class="flex items-center gap-2 mb-1">
                    <img class="w-5 h-5" src="https://img.icons8.com/fluency/48/000000/litecoin.png" alt="LTC" />
                    <span class="text-[.72rem] text-[#555]">LTC</span>
                </div>
                <p class="font-sora text-[.88rem] font-semibold text-white">{{ round($cbalance->ltc, 8) }}</p>
                <small class="text-[.72rem] text-[#555] usdelement" id="ltc"></small>
            </div>
        @endif

        @if ($moresettings->link == 'enabled')
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                <div class="flex items-center gap-2 mb-1">
                    <img class="w-5 h-5" src="https://img.icons8.com/cotton/64/000000/chainlink.png" alt="LINK" />
                    <span class="text-[.72rem] text-[#555]">LINK</span>
                </div>
                <p class="font-sora text-[.88rem] font-semibold text-white">{{ round($cbalance->link, 8) }}</p>
                <small class="text-[.72rem] text-[#555] usdelement" id="link"></small>
            </div>
        @endif

        @if ($moresettings->bnb == 'enabled')
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                <div class="flex items-center gap-2 mb-1">
                    <img class="w-5 h-5" src="https://s2.coinmarketcap.com/static/img/coins/64x64/1839.png" alt="BNB" />
                    <span class="text-[.72rem] text-[#555]">BNB</span>
                </div>
                <p class="font-sora text-[.88rem] font-semibold text-white">{{ round($cbalance->bnb, 8) }}</p>
                <small class="text-[.72rem] text-[#555] usdelement" id="bnb"></small>
            </div>
        @endif

        @if ($moresettings->ada == 'enabled')
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                <div class="flex items-center gap-2 mb-1">
                    <img class="w-5 h-5" src="https://s2.coinmarketcap.com/static/img/coins/64x64/2010.png" alt="ADA" />
                    <span class="text-[.72rem] text-[#555]">ADA</span>
                </div>
                <p class="font-sora text-[.88rem] font-semibold text-white">{{ round($cbalance->ada, 8) }}</p>
                <small class="text-[.72rem] text-[#555] usdelement" id="ada"></small>
            </div>
        @endif

        @if ($moresettings->aave == 'enabled')
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                <div class="flex items-center gap-2 mb-1">
                    <img class="w-5 h-5" src="https://dynamic-assets.coinbase.com/6ad513d3c9108b163cf0a4c9fd3441cadcb9cf656ea7b9fb333eb7e4a94cd503528e0a94188285d31aedfc392f0793fd4161f7ad4e04d5f6b82e4d70a314d295/asset_icons/80f3d2256652f5ccd680fc48702d130dd01f1bd7c9737fac560a02949efac3b9.png" alt="AAVE" />
                    <span class="text-[.72rem] text-[#555]">AAVE</span>
                </div>
                <p class="font-sora text-[.88rem] font-semibold text-white">{{ round($cbalance->aave, 8) }}</p>
                <small class="text-[.72rem] text-[#555] usdelement" id="aave"></small>
            </div>
        @endif

        @if ($moresettings->usdt == 'enabled')
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                <div class="flex items-center gap-2 mb-1">
                    <img class="w-5 h-5" src="https://img.icons8.com/color/48/000000/tether--v2.png" alt="USDT" />
                    <span class="text-[.72rem] text-[#555]">USDT</span>
                </div>
                <p class="font-sora text-[.88rem] font-semibold text-white">{{ round($cbalance->usdt, 8) }}</p>
                <small class="text-[.72rem] text-[#555]">@money(round($cbalance->usdt))</small>
            </div>
        @endif

        @if ($moresettings->bch == 'enabled')
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                <div class="flex items-center gap-2 mb-1">
                    <img class="w-5 h-5" src="https://img.icons8.com/material-sharp/24/000000/bitcoin.png" alt="BCH" />
                    <span class="text-[.72rem] text-[#555]">BCH</span>
                </div>
                <p class="font-sora text-[.88rem] font-semibold text-white">{{ round($cbalance->bch, 8) }}</p>
                <small class="text-[.72rem] text-[#555] usdelement" id="bch"></small>
            </div>
        @endif

        @if ($moresettings->xrp == 'enabled')
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                <div class="flex items-center gap-2 mb-1">
                    <img class="w-5 h-5" src="https://img.icons8.com/fluency/48/000000/ripple.png" alt="XRP" />
                    <span class="text-[.72rem] text-[#555]">XRP</span>
                </div>
                <p class="font-sora text-[.88rem] font-semibold text-white">{{ round($cbalance->xrp, 8) }}</p>
                <small class="text-[.72rem] text-[#555] usdelement" id="xrp"></small>
            </div>
        @endif

        @if ($moresettings->xlm == 'enabled')
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                <div class="flex items-center gap-2 mb-1">
                    <img class="w-5 h-5" src="https://img.icons8.com/ios/50/000000/stellar.png" alt="XLM" />
                    <span class="text-[.72rem] text-[#555]">XLM</span>
                </div>
                <p class="font-sora text-[.88rem] font-semibold text-white">{{ round($cbalance->xlm, 8) }}</p>
                <small class="text-[.72rem] text-[#555] usdelement" id="xlm"></small>
            </div>
        @endif
    </div>

    {{-- Chart + Swap Form --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-[9px]">
        {{-- TradingView Chart --}}
        <div class="lg:col-span-2 bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
            <div class="px-[15px] py-[11px] border-b border-[#1e1e1e] flex items-center gap-2">
                <x-icon name="chart-bar" class="w-5 h-5 text-[#6e8efb]" />
                <h3 class="font-sora text-[.88rem] font-semibold text-white">Trading Chart</h3>
            </div>
            <div id="tradingview_f933e" style="min-height: 420px;"></div>
        </div>

        {{-- Swap Form --}}
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
            <div class="px-[15px] py-[11px] border-b border-[#1e1e1e] flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <x-icon name="arrows-right-left" class="w-5 h-5 text-[#6e8efb]" />
                    <h3 class="font-sora text-[.88rem] font-semibold text-white">Swap</h3>
                </div>
                <a href="{{ route('swaphistory') }}" class="text-[.75rem] text-[#6e8efb] hover:text-white transition-colors">
                    History &rarr;
                </a>
            </div>
            <div class="p-5">
                <form method="POST" action="javascript:void(0)" id="exchnageform">
                    @csrf
                    <div class="space-y-4">
                        {{-- Source --}}
                        <div>
                            <label class="block text-[.72rem] uppercase tracking-[.07em] text-[#444] mb-[6px]">Source Account</label>
                            <select name="source" id="sourceasset"
                                    class="w-full px-[15px] py-[13px] rounded-[10px] bg-[#111] border border-[#1e1e1e] text-white text-[.88rem] focus:outline-none focus:border-[#2a2a2a] transition-colors appearance-none">
                                @if ($moresettings->btc == 'enabled') <option value="btc">BTC</option> @endif
                                @if ($moresettings->link == 'enabled') <option value="link">LINK</option> @endif
                                @if ($moresettings->bnb == 'enabled') <option value="bnb">BNB</option> @endif
                                @if ($moresettings->ada == 'enabled') <option value="ada">ADA</option> @endif
                                @if ($moresettings->aave == 'enabled') <option value="aave">AAVE</option> @endif
                                @if ($moresettings->xlm == 'enabled') <option value="xlm">XLM</option> @endif
                                @if ($moresettings->xrp == 'enabled') <option value="xrp">XRP</option> @endif
                                @if ($moresettings->ltc == 'enabled') <option value="ltc">LTC</option> @endif
                                @if ($moresettings->bch == 'enabled') <option value="bch">BCH</option> @endif
                                @if ($moresettings->eth == 'enabled') <option value="eth">ETH</option> @endif
                                @if ($moresettings->usdt == 'enabled') <option value="usdt">USDT</option> @endif
                                <option value="usd">USD</option>
                            </select>
                        </div>

                        {{-- Destination --}}
                        <div>
                            <label class="block text-[.72rem] uppercase tracking-[.07em] text-[#444] mb-[6px]">Destination Account</label>
                            <select name="destination" id="destinationasset"
                                    class="w-full px-[15px] py-[13px] rounded-[10px] bg-[#111] border border-[#1e1e1e] text-white text-[.88rem] focus:outline-none focus:border-[#2a2a2a] transition-colors appearance-none">
                                <option value="usd">USD</option>
                                @if ($moresettings->btc == 'enabled') <option value="btc">BTC</option> @endif
                                @if ($moresettings->link == 'enabled') <option value="link">LINK</option> @endif
                                @if ($moresettings->bnb == 'enabled') <option value="bnb">BNB</option> @endif
                                @if ($moresettings->ada == 'enabled') <option value="ada">ADA</option> @endif
                                @if ($moresettings->aave == 'enabled') <option value="aave">AAVE</option> @endif
                                @if ($moresettings->xlm == 'enabled') <option value="xlm">XLM</option> @endif
                                @if ($moresettings->xrp == 'enabled') <option value="xrp">XRP</option> @endif
                                @if ($moresettings->ltc == 'enabled') <option value="ltc">LTC</option> @endif
                                @if ($moresettings->bch == 'enabled') <option value="bch">BCH</option> @endif
                                @if ($moresettings->eth == 'enabled') <option value="eth">ETH</option> @endif
                                @if ($moresettings->usdt == 'enabled') <option value="usdt">USDT</option> @endif
                            </select>
                            <p class="text-[.72rem] text-[#555] mt-1">Note: USD is your account balance.</p>
                        </div>

                        {{-- Amount --}}
                        <div>
                            <label class="block text-[.72rem] uppercase tracking-[.07em] text-[#444] mb-[6px]">Amount</label>
                            <input type="text" name="amount" id="amount"
                                   class="w-full px-[15px] py-[13px] rounded-[10px] bg-[#111] border border-[#1e1e1e] text-white text-[.88rem] placeholder:text-[#333] focus:outline-none focus:border-[#2a2a2a] transition-colors"
                                   placeholder="Enter amount">
                        </div>

                        {{-- You Will Get --}}
                        <div>
                            <label class="block text-[.72rem] uppercase tracking-[.07em] text-[#444] mb-[6px]">You Will Get</label>
                            <input type="text" id="quantity" readonly
                                   class="w-full px-[15px] py-[13px] rounded-[10px] bg-[#0d0d0d] border border-[#1e1e1e] text-white text-[.88rem] cursor-not-allowed"
                                   placeholder="Converted quantity">
                            <input type="hidden" id="realquantity" name="quantity">
                        </div>

                        {{-- Fee --}}
                        <div class="flex items-center gap-[8px] p-[10px] rounded-[9px] bg-[rgba(245,197,66,.04)] border border-[rgba(245,197,66,.12)]">
                            <x-icon name="information-circle" class="w-4 h-4 text-[#f5c542] flex-shrink-0" />
                            <span class="text-[.74rem] text-[#f5c542]">Swap Fee: {{ $moresettings->fee }}%</span>
                        </div>

                        {{-- Submit --}}
                        <button type="submit" class="w-full py-[14px] rounded-[12px] bg-[#4a6cf7] hover:opacity-90 text-white text-[.95rem] font-medium transition-opacity">
                            Swap Now
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- TradingView Widget Script --}}
    <script type="text/javascript" src="https://s3.tradingview.com/tv.js"></script>
    <script type="text/javascript">
        new TradingView.widget({
            "width": "100%",
            "height": "420",
            "symbol": "COINBASE:BTCUSD",
            "interval": "1",
            "timezone": "Etc/UTC",
            "theme": "dark",
            "style": "9",
            "locale": "en",
            "toolbar_bg": "#111111",
            "enable_publishing": false,
            "hide_side_toolbar": false,
            "allow_symbol_change": true,
            "calendar": false,
            "studies": ["BB@tv-basicstudies"],
            "container_id": "tradingview_f933e"
        });
    </script>

    @include('user.exchangescript')

@endsection
