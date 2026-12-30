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
        $tabLabels = [
            'overview'     => ['label' => 'Overview',      'icon' => 'fa-grip'],
            'trading'      => ['label' => 'Trading',       'icon' => 'fa-chart-bar'],
            'investments'  => ['label' => 'Investments',   'icon' => 'fa-money-bills'],
            'copy_trading' => ['label' => 'Copy Trading',  'icon' => 'fa-copy'],
            'bot_trading'  => ['label' => 'Bot Trading',   'icon' => 'fa-microchip'],
            'pre_ipo'      => ['label' => 'Pre-IPO',       'icon' => 'fa-building'],
            'stocktrading' => ['label' => 'Stocks',        'icon' => 'fa-chart-bar'],
            'nfts'         => ['label' => 'NFTs',          'icon' => 'fa-gem'],
            'loans'        => ['label' => 'Loans',         'icon' => 'fa-hand'],
            'crypto_swaps' => ['label' => 'Crypto Swaps',  'icon' => 'fa-arrows-rotate'],
        ];
    @endphp

<div class="inner-page">

    {{-- Back + Title --}}
    <div class="inner-hdr">
        <div class="inner-back" onclick="history.back()"><i class="fa-solid fa-chevron-left"></i></div>
        <div class="inner-title">Portfolio</div>
    </div>

    {{-- Portfolio Hero --}}
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
        <div class="grid grid-cols-2 gap-[9px]">
            <div>
                <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Net Worth</div>
                <div class="font-sora font-bold text-[1.6rem] text-white">@money($netWorth)</div>
                <div class="text-[.72rem] text-[#444] mt-0.5">All assets combined</div>
            </div>
            <div>
                <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Total Invested</div>
                <div class="font-sora font-bold text-[1.2rem] text-white">@money($totalInvested)</div>
                <div class="text-[.72rem] text-[#444] mt-0.5">Across all modules</div>
            </div>
            <div>
                <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Total P/L</div>
                <div class="font-sora font-bold text-[1.2rem] {{ $totalPL >= 0 ? 'text-grn' : 'text-red2' }}">
                    {{ $totalPL >= 0 ? '+' : '' }}@money($totalPL)
                </div>
                <div class="text-[.72rem] text-[#444] mt-0.5">Realized + unrealized</div>
            </div>
            <div>
                <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Account Balance</div>
                <div class="font-sora font-bold text-[1.2rem] text-blue2">@money($user->account_bal ?? 0)</div>
                <div class="text-[.72rem] text-[#444] mt-0.5">Available cash</div>
            </div>
        </div>
    </div>

    {{-- Tabs --}}
    <div x-data="{ tab: 'overview' }">
        {{-- Tab Bar --}}
        <div class="mb-[9px] overflow-x-auto scrollbar-none border-b border-[#111]">
            <div class="flex items-center gap-0 min-w-max" role="tablist" aria-label="Portfolio sections">
                @foreach($tabLabels as $key => $meta)
                    @if(!empty($tabs[$key]))
                        <button @click="tab = '{{ $key }}'"
                                :class="tab === '{{ $key }}' ? 'text-white border-b-2 border-blue2 font-medium' : 'text-[#444] border-b-2 border-transparent hover:text-[#aaa]'"
                                class="inline-flex items-center gap-1.5 px-0 py-[14px] mr-6 text-[.88rem] transition-colors whitespace-nowrap shrink-0"
                                role="tab"
                                :aria-selected="tab === '{{ $key }}' ? 'true' : 'false'">
                            <i class="fa-solid {{ $meta['icon'] }} text-[.82rem]"></i>
                            {{ $meta['label'] }}
                        </button>
                    @endif
                @endforeach
            </div>
        </div>

        {{-- Tab Panels --}}
        @if(!empty($tabs['overview']))
            <div x-show="tab === 'overview'" x-cloak>
                @include('user.trades.partials.portfolio-tab-overview')
            </div>
        @endif

        @if(!empty($tabs['trading']))
            <div x-show="tab === 'trading'" x-cloak>
                @include('user.trades.partials.portfolio-tab-trading')
            </div>
        @endif

        @if(!empty($tabs['investments']))
            <div x-show="tab === 'investments'" x-cloak>
                @include('user.trades.partials.portfolio-tab-investments')
            </div>
        @endif

        @if(!empty($tabs['copy_trading']))
            <div x-show="tab === 'copy_trading'" x-cloak>
                @include('user.trades.partials.portfolio-tab-copy-trading')
            </div>
        @endif

        @if(!empty($tabs['bot_trading']))
            <div x-show="tab === 'bot_trading'" x-cloak>
                @include('user.trades.partials.portfolio-tab-bot-trading')
            </div>
        @endif

        @if(!empty($tabs['pre_ipo']))
            <div x-show="tab === 'pre_ipo'" x-cloak>
                @include('user.trades.partials.portfolio-tab-pre-ipo')
            </div>
        @endif

        @if(!empty($tabs['stocktrading']))
            <div x-show="tab === 'stocktrading'" x-cloak>
                @include('user.trades.partials.portfolio-tab-stocks')
            </div>
        @endif

        @if(!empty($tabs['nfts']))
            <div x-show="tab === 'nfts'" x-cloak>
                @include('user.trades.partials.portfolio-tab-nfts')
            </div>
        @endif

        @if(!empty($tabs['loans']))
            <div x-show="tab === 'loans'" x-cloak>
                @include('user.trades.partials.portfolio-tab-loans')
            </div>
        @endif

        @if(!empty($tabs['crypto_swaps']))
            <div x-show="tab === 'crypto_swaps'" x-cloak>
                @include('user.trades.partials.portfolio-tab-crypto-swaps')
            </div>
        @endif
    </div>

</div>{{-- /.inner-page --}}

@endsection
