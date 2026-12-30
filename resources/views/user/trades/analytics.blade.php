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
        <div class="inner-title">Trade Analytics</div>
    </div>

    {{-- Section 1: Performance Stats Grid --}}
    <div class="grid grid-cols-2 gap-[9px] mb-[9px]">
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Total Trades</div>
            <div class="font-sora font-bold text-[1.2rem] text-white">{{ $totalCount }}</div>
        </div>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Win Rate</div>
            <div class="font-sora font-bold text-[1.2rem] text-grn">{{ $winRate }}%</div>
        </div>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Total Profit</div>
            <div class="font-sora font-bold text-[1.2rem] text-grn">{{ \App\Helpers\CurrencyHelper::formatForUser($totalProfit) }}</div>
        </div>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Total Loss</div>
            <div class="font-sora font-bold text-[1.2rem] text-red2">{{ \App\Helpers\CurrencyHelper::formatForUser(-$totalLoss) }}</div>
        </div>
    </div>
    <div class="grid grid-cols-2 gap-[9px] mb-[9px]">
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Net P/L</div>
            <div class="font-sora font-bold text-[1.2rem] {{ $netPL >= 0 ? 'text-grn' : 'text-red2' }}">{{ \App\Helpers\CurrencyHelper::formatForUser($netPL) }}</div>
        </div>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Avg Trade Size</div>
            <div class="font-sora font-bold text-[1.2rem] text-blue2">{{ \App\Helpers\CurrencyHelper::formatForUser($avgTradeSize) }}</div>
        </div>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Best Trade</div>
            <div class="font-sora font-bold text-[1.2rem] text-grn">{{ $bestTrade ? \App\Helpers\CurrencyHelper::formatForUser($bestTrade->profit_loss) : '—' }}</div>
        </div>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Worst Trade</div>
            <div class="font-sora font-bold text-[1.2rem] text-red2">{{ $worstTrade ? \App\Helpers\CurrencyHelper::formatForUser($worstTrade->profit_loss) : '—' }}</div>
        </div>
    </div>

    {{-- Section 2: P/L Timeline Chart --}}
    @if(count($timelineData) > 1)
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
            <div class="text-[.82rem] font-medium text-white mb-[14px]">Cumulative P/L Over Time</div>
            <div style="height: 220px;" aria-label="Profit and loss chart over time">
                <canvas id="plChart"></canvas>
            </div>
            {{-- Accessible data table alternative --}}
            <details class="mt-2">
                <summary class="text-[.72rem] text-[#444] cursor-pointer hover:text-[#aaa]">View data table</summary>
                <table class="w-full text-[.72rem] mt-2 sr-only focus-within:not-sr-only">
                    <thead>
                        <tr><th class="text-left text-[#444]">Date</th><th class="text-right text-[#444]">Cumulative P/L</th></tr>
                    </thead>
                    <tbody>
                        @foreach($timelineData as $dp)
                            <tr>
                                <td class="text-[#aaa]">{{ $dp['date'] }}</td>
                                <td class="text-right text-[#aaa]">@money($dp['cumulative_pl'])</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </details>
        </div>
    @endif

    {{-- Section 3: Breakdown Cards --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-[9px] mb-[9px]">
        {{-- By Trade Type --}}
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-[.82rem] font-medium text-white mb-[14px]">By Trade Type</div>
            <div class="grid grid-cols-2 gap-[9px]">
                @foreach(['binary' => 'Binary', 'spot' => 'Spot'] as $type => $label)
                    @php $data = $byType[$type]; @endphp
                    <div class="bg-[#161616] border border-[#1e1e1e] rounded-[10px] p-[12px]">
                        <div class="flex items-center gap-2 mb-[10px]">
                            <i class="fa-solid {{ $type === 'binary' ? 'fa-bolt' : 'fa-chart-bar' }} text-[.82rem] {{ $type === 'binary' ? 'text-acc' : 'text-blue2' }}"></i>
                            <span class="text-[.82rem] font-semibold text-white">{{ $label }}</span>
                        </div>
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-[.72rem] text-[#444]">Trades</span>
                                <span class="font-sora text-[.82rem] font-medium text-white">{{ $data['count'] }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-[.72rem] text-[#444]">Win Rate</span>
                                <span class="font-sora text-[.82rem] font-medium {{ $data['win_rate'] >= 50 ? 'text-grn' : 'text-red2' }}">{{ $data['win_rate'] }}%</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-[.72rem] text-[#444]">P/L</span>
                                @include('user.trades.partials.pnl-display', ['value' => $data['pl'], 'size' => 'sm'])
                            </div>
                            <div class="h-[4px] rounded-full bg-[#0a0a0a] overflow-hidden">
                                <div class="h-full rounded-full {{ $data['win_rate'] >= 50 ? 'bg-grn' : 'bg-red2' }}" style="width: {{ $data['win_rate'] }}%"></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- By Direction --}}
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-[.82rem] font-medium text-white mb-[14px]">By Direction</div>
            <div class="grid grid-cols-2 gap-[9px]">
                @foreach(['buy' => 'Buy (Long)', 'sell' => 'Sell (Short)'] as $dir => $label)
                    @php $data = $byDirection[$dir]; @endphp
                    <div class="bg-[#161616] border border-[#1e1e1e] rounded-[10px] p-[12px]">
                        <div class="flex items-center gap-2 mb-[10px]">
                            <i class="fa-solid {{ $dir === 'buy' ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down' }} text-[.82rem] {{ $dir === 'buy' ? 'text-grn' : 'text-red2' }}"></i>
                            <span class="text-[.82rem] font-semibold text-white">{{ $label }}</span>
                        </div>
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-[.72rem] text-[#444]">Trades</span>
                                <span class="font-sora text-[.82rem] font-medium text-white">{{ $data['count'] }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-[.72rem] text-[#444]">Win Rate</span>
                                <span class="font-sora text-[.82rem] font-medium {{ $data['win_rate'] >= 50 ? 'text-grn' : 'text-red2' }}">{{ $data['win_rate'] }}%</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-[.72rem] text-[#444]">P/L</span>
                                @include('user.trades.partials.pnl-display', ['value' => $data['pl'], 'size' => 'sm'])
                            </div>
                            <div class="h-[4px] rounded-full bg-[#0a0a0a] overflow-hidden">
                                <div class="h-full rounded-full {{ $data['win_rate'] >= 50 ? 'bg-grn' : 'bg-red2' }}" style="width: {{ $data['win_rate'] }}%"></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- By Asset Class --}}
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
        <div class="text-[.82rem] font-medium text-white mb-[14px]">By Asset Class</div>
        @if($byClass->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-sm" role="table">
                    <caption class="sr-only">Trading performance broken down by asset class</caption>
                    <thead>
                        <tr class="border-b border-[#1e1e1e]">
                            <th scope="col" class="px-4 py-2 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Class</th>
                            <th scope="col" class="px-4 py-2 text-right text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Trades</th>
                            <th scope="col" class="px-4 py-2 text-right text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Win Rate</th>
                            <th scope="col" class="px-4 py-2 text-right text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">P/L</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#1a1a1a]">
                        @foreach($byClass as $class => $data)
                            <tr class="hover:bg-[#161616] transition-colors">
                                <td class="px-4 py-2.5">
                                    <span class="text-[.82rem] font-medium text-white capitalize">{{ $class }}</span>
                                </td>
                                <td class="px-4 py-2.5 text-right text-[#aaa] font-sora text-[.82rem]">{{ $data['count'] }}</td>
                                <td class="px-4 py-2.5 text-right">
                                    <span class="inline-flex items-center gap-1.5">
                                        <span class="font-sora text-[.82rem] font-medium {{ $data['win_rate'] >= 50 ? 'text-grn' : 'text-red2' }}">{{ $data['win_rate'] }}%</span>
                                        <span class="inline-block w-12 h-[4px] rounded-full bg-[#1a1a1a] overflow-hidden">
                                            <span class="block h-full rounded-full {{ $data['win_rate'] >= 50 ? 'bg-grn' : 'bg-red2' }}" style="width: {{ $data['win_rate'] }}%"></span>
                                        </span>
                                    </span>
                                </td>
                                <td class="px-4 py-2.5 text-right">
                                    @include('user.trades.partials.pnl-display', ['value' => $data['pl'], 'size' => 'sm'])
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-[.72rem] text-[#444] text-center py-4">No closed trades to analyze</p>
        @endif
    </div>

    {{-- Section 4: Recent Trades --}}
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
        <div class="flex items-center justify-between mb-[14px]">
            <div class="text-[.82rem] font-medium text-white">Recent Trades</div>
            <a href="{{ route('user.trades.history') }}" class="text-[.75rem] text-blue2 hover:underline font-medium">View Full History</a>
        </div>

        @if($recentTrades->count() > 0)
            <div class="space-y-0">
                @foreach($recentTrades as $trade)
                    @php $asset = $trade->tradingAsset; @endphp
                    <a href="{{ route('user.trades.show', $trade->id) }}"
                       class="flex items-center justify-between py-[12px] px-[14px] rounded-[10px] hover:bg-[#161616] transition-colors border-b border-[#0d0d0d] last:border-b-0">
                        <div class="flex items-center gap-3 min-w-0">
                            @if($asset && $asset->logo_url)
                                <img src="{{ $asset->logo_url }}" alt="" class="w-[34px] h-[34px] rounded-full bg-[#1a1a1a] flex-shrink-0" loading="lazy">
                            @else
                                <div class="w-[34px] h-[34px] rounded-full bg-[#1a1a1a] flex items-center justify-center text-[10px] font-bold text-[#aaa] flex-shrink-0">
                                    {{ strtoupper(substr(($asset ? $asset->symbol : $trade->asset_name) ?? '?', 0, 2)) }}
                                </div>
                            @endif
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="text-[.88rem] font-medium text-white truncate" title="{{ $asset ? $asset->name : $trade->asset_name }}">
                                        {{ $asset ? $asset->name : $trade->asset_name }}
                                    </span>
                                    <span class="inline-flex items-center gap-0.5 text-[10px] font-semibold uppercase {{ $trade->action === 'buy' ? 'text-grn' : 'text-red2' }}">
                                        <i class="fa-solid {{ $trade->action === 'buy' ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down' }} text-[9px]"></i>
                                        {{ $trade->action }}
                                    </span>
                                </div>
                                <span class="text-[.72rem] text-[#444]">
                                    {{ \Carbon\Carbon::parse($trade->settled_at ?? $trade->updated_at)->diffForHumans() }}
                                    &middot; @money($trade->amount)
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 flex-shrink-0">
                            @if($trade->result === 'WIN')
                                <span class="inline-flex items-center gap-0.5 px-2 py-0.5 text-[10px] font-semibold rounded-full bg-[rgba(0,212,124,.1)] text-grn">
                                    <i class="fa-solid fa-arrow-trend-up text-[9px]"></i> WIN
                                </span>
                            @elseif($trade->result === 'LOSS')
                                <span class="inline-flex items-center gap-0.5 px-2 py-0.5 text-[10px] font-semibold rounded-full bg-[rgba(255,69,96,.1)] text-red2">
                                    <i class="fa-solid fa-arrow-trend-down text-[9px]"></i> LOSS
                                </span>
                            @endif
                            @include('user.trades.partials.pnl-display', ['value' => $trade->profit_loss, 'size' => 'sm'])
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <p class="text-[.72rem] text-[#444] text-center py-4">No closed trades yet</p>
        @endif
    </div>

</div>{{-- /.inner-page --}}

@endsection

@section('scripts')
@if(count($timelineData) > 1)
<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
    (function() {
        const data = @json($timelineData);
        const ctx = document.getElementById('plChart').getContext('2d');

        const gradient = ctx.createLinearGradient(0, 0, 0, 220);
        const lastValue = data[data.length - 1].cumulative_pl;
        const isGain = lastValue >= 0;
        const color = isGain ? '0, 212, 124' : '255, 69, 96';
        gradient.addColorStop(0, 'rgba(' + color + ', 0.15)');
        gradient.addColorStop(1, 'rgba(' + color + ', 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: data.map(d => d.date),
                datasets: [{
                    label: 'Cumulative P/L',
                    data: data.map(d => d.cumulative_pl),
                    borderColor: 'rgb(' + color + ')',
                    backgroundColor: gradient,
                    borderWidth: 2,
                    fill: true,
                    tension: 0.3,
                    pointRadius: 0,
                    pointHoverRadius: 4,
                    pointHoverBackgroundColor: 'rgb(' + color + ')',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { intersect: false, mode: 'index' },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#111111',
                        titleColor: '#555555',
                        bodyColor: '#ffffff',
                        borderColor: '#1e1e1e',
                        borderWidth: 1,
                        padding: 10,
                        callbacks: {
                            label: function(ctx) {
                                const v = ctx.parsed.y;
                                return (v >= 0 ? '+' : '-') + '@userCurrency' + Math.abs(v).toFixed(2);
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { color: 'rgba(255,255,255,0.03)' },
                        ticks: { color: '#444444', maxRotation: 0, maxTicksLimit: 8, font: { size: 11 } },
                        border: { display: false }
                    },
                    y: {
                        grid: { color: 'rgba(255,255,255,0.03)' },
                        ticks: {
                            color: '#444444',
                            font: { size: 11 },
                            callback: function(v) { return (v >= 0 ? '+' : '-') + '@userCurrency' + Math.abs(v).toFixed(0); }
                        },
                        border: { display: false }
                    }
                }
            }
        });
    })();
</script>
@endif
@endsection
