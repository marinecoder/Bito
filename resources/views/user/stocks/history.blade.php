@extends('layouts.dash1')
@section('title', $title)
@section('content')

    {{-- Alerts --}}
    <x-danger-alert />
    <x-success-alert />

    {{-- Ticker + Quick Nav --}}
    @include('user.partials.ticker-tape')
    @include('user.partials.quick-nav')

    @include('user.partials.page-header', ['title' => 'Stock Trade History', 'subtitle' => 'Your buy and sell activity'])

    {{-- Action Links --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('user.stocks.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-medium bg-[#161616] text-[#aaa] hover:text-white hover:bg-[#161616]/80 rounded-[10px] transition-colors">
            <x-icon name="chart-bar" class="w-4 h-4" /> Browse Stocks
        </a>
        <a href="{{ route('user.stocks.portfolio') }}" class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-medium bg-[#161616] text-[#aaa] hover:text-white hover:bg-[#161616]/80 rounded-[10px] transition-colors">
            <x-icon name="chart-bar" class="w-4 h-4" /> My Portfolio
        </a>
    </div>

    {{-- Filter Tabs --}}
    <div class="flex items-center gap-1 mb-6">
        <a href="{{ route('user.stocks.history') }}"
           class="px-3 py-2 text-sm font-medium rounded-[10px] transition-colors {{ $filter === 'all' ? 'bg-brand-blue text-white' : 'bg-[#161616] text-[#aaa] hover:text-white' }}">
            All
        </a>
        <a href="{{ route('user.stocks.history', ['type' => 'buy']) }}"
           class="px-3 py-2 text-sm font-medium rounded-[10px] transition-colors {{ $filter === 'buy' ? 'bg-grn text-white' : 'bg-[#161616] text-[#aaa] hover:text-white' }}">
            Buys
        </a>
        <a href="{{ route('user.stocks.history', ['type' => 'sell']) }}"
           class="px-3 py-2 text-sm font-medium rounded-[10px] transition-colors {{ $filter === 'sell' ? 'bg-red2 text-white' : 'bg-[#161616] text-[#aaa] hover:text-white' }}">
            Sells
        </a>
    </div>

    @if($trades->count() > 0)
        {{-- Desktop Table --}}
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden hidden md:block">
            <table class="w-full text-sm">
                <thead class="bg-[#161616]">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-[#555] uppercase tracking-wider">Stock</th>
                        <th class="px-5 py-3 text-center text-xs font-semibold text-[#555] uppercase tracking-wider">Type</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold text-[#555] uppercase tracking-wider">Shares</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold text-[#555] uppercase tracking-wider">Price/Share</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold text-[#555] uppercase tracking-wider">Total</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold text-[#555] uppercase tracking-wider">Fee</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold text-[#555] uppercase tracking-wider">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1e1e1e]">
                    @foreach($trades as $trade)
                        <tr class="hover:bg-[#161616]/50 transition-colors">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    @if($trade->asset && $trade->asset->logo_url)
                                        <img src="{{ $trade->asset->logo_url }}" alt="{{ $trade->asset->symbol }}" class="w-8 h-8 rounded-full object-cover">
                                    @else
                                        <div class="w-8 h-8 rounded-full bg-brand-blue/10 flex items-center justify-center text-blue2 text-xs font-bold">{{ $trade->asset ? substr($trade->asset->symbol, 0, 2) : '??' }}</div>
                                    @endif
                                    <div>
                                        <p class="font-medium text-white">{{ $trade->asset->symbol ?? 'N/A' }}</p>
                                        <p class="text-xs text-[#555]">{{ $trade->asset->name ?? '' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-center">
                                <span class="px-2 py-0.5 text-xs font-medium rounded {{ $trade->type === 'buy' ? 'bg-grn/10 text-grn' : 'bg-red2/10 text-red2' }}">
                                    {{ strtoupper($trade->type) }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right text-white">{{ number_format($trade->shares, 4) }}</td>
                            <td class="px-5 py-4 text-right text-[#aaa]">@money($trade->price_per_share)</td>
                            <td class="px-5 py-4 text-right text-white font-medium">@money($trade->total_amount)</td>
                            <td class="px-5 py-4 text-right text-[#555]">@money($trade->fee_amount)</td>
                            <td class="px-5 py-4 text-right text-[#555]">{{ $trade->created_at->format('M d, Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="md:hidden space-y-3">
            @foreach($trades as $trade)
                <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-4">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center gap-2">
                            @if($trade->asset && $trade->asset->logo_url)
                                <img src="{{ $trade->asset->logo_url }}" alt="{{ $trade->asset->symbol }}" class="w-7 h-7 rounded-full object-cover">
                            @endif
                            <span class="text-sm font-semibold text-white">{{ $trade->asset->symbol ?? 'N/A' }}</span>
                        </div>
                        <span class="px-2 py-0.5 text-xs font-medium rounded {{ $trade->type === 'buy' ? 'bg-grn/10 text-grn' : 'bg-red2/10 text-red2' }}">
                            {{ strtoupper($trade->type) }}
                        </span>
                    </div>
                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <div><span class="text-[#555]">Shares:</span> <span class="text-white">{{ number_format($trade->shares, 4) }}</span></div>
                        <div><span class="text-[#555]">Price:</span> <span class="text-white">@money($trade->price_per_share)</span></div>
                        <div><span class="text-[#555]">Total:</span> <span class="text-white font-medium">@money($trade->total_amount)</span></div>
                        <div><span class="text-[#555]">Date:</span> <span class="text-white">{{ $trade->created_at->format('M d, Y') }}</span></div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-6">
            {{ $trades->withQueryString()->links() }}
        </div>
    @else
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-12 text-center">
            <x-icon name="clock" class="w-12 h-12 text-[#555] mx-auto mb-3" />
            <h3 class="text-white font-semibold mb-1">No trades yet</h3>
            <p class="text-sm text-[#555] mb-4">Your stock trade history will appear here.</p>
            <a href="{{ route('user.stocks.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-medium bg-brand-blue hover:bg-[#3a5cd7] text-white rounded-[10px] transition-colors">
                Browse Stocks
            </a>
        </div>
    @endif

@endsection
