{{-- Portfolio Tab: Bot Trading --}}

{{-- Stats --}}
<div class="grid grid-cols-2 gap-[9px] mb-[9px]">
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Active Bots</div>
        <div class="font-sora font-bold text-[1.2rem] text-white">{{ $activeBotSubscriptions->count() }}</div>
    </div>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Total Invested</div>
        <div class="font-sora font-bold text-[1.2rem] text-blue2">@money($totalBotInvested)</div>
    </div>
    <div class="col-span-2 bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Accumulated Profit</div>
        <div class="font-sora font-bold text-[1.2rem] {{ $totalBotProfit >= 0 ? 'text-grn' : 'text-red2' }}">
            {{ $totalBotProfit >= 0 ? '+' : '' }}@money($totalBotProfit)
        </div>
    </div>
</div>

@if($activeBotSubscriptions->count() > 0)
    <div class="space-y-[9px]">
        @foreach($activeBotSubscriptions as $sub)
            @php
                $strategyColors = [
                    'scalping'    => 'bg-[rgba(110,142,251,.1)] text-blue2',
                    'day_trading' => 'bg-[rgba(245,197,66,.1)] text-ylw',
                    'swing'       => 'bg-[rgba(74,108,247,.1)] text-blue2',
                ];
                $strategyClass = $strategyColors[$sub->tradingBot->strategy_type ?? ''] ?? 'bg-[#1a1a1a] text-[#aaa]';
                $daysLeft = $sub->expires_at ? now()->diffInDays($sub->expires_at, false) : null;
            @endphp
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                <div class="flex items-center gap-[12px] mb-[12px]">
                    <div class="w-[42px] h-[42px] rounded-full bg-[rgba(74,108,247,.1)] flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-microchip text-blue2 text-[1rem]"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="font-medium text-[.9rem] text-white truncate">{{ $sub->tradingBot->name ?? 'Unknown Bot' }}</div>
                        <div class="text-[.72rem] text-[#444]">Daily ROI: {{ number_format($sub->daily_roi_snapshot ?? 0, 2) }}%</div>
                    </div>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[.65rem] font-medium {{ $strategyClass }} shrink-0">
                        {{ $sub->tradingBot->strategy_label ?? ucfirst(str_replace('_', ' ', $sub->tradingBot->strategy_type ?? '')) }}
                    </span>
                </div>
                <div class="grid grid-cols-2 gap-[9px] text-[.78rem]">
                    <div>
                        <div class="text-[#444] mb-0.5">Invested</div>
                        <div class="text-white font-medium">@money($sub->invested_amount)</div>
                    </div>
                    <div>
                        <div class="text-[#444] mb-0.5">Profit</div>
                        <div class="{{ $sub->accumulated_profit >= 0 ? 'text-grn' : 'text-red2' }} font-medium">@money($sub->accumulated_profit)</div>
                    </div>
                    <div>
                        <div class="text-[#444] mb-0.5">Started</div>
                        <div class="text-[#aaa]">{{ $sub->started_at ? $sub->started_at->format('M d, Y') : '—' }}</div>
                    </div>
                    <div>
                        <div class="text-[#444] mb-0.5">Expires</div>
                        <div class="{{ $daysLeft !== null && $daysLeft <= 3 ? 'text-ylw' : 'text-[#aaa]' }}">
                            {{ $sub->expires_at ? $sub->expires_at->format('M d, Y') : '—' }}
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    @include('user.trades.partials.empty-state', [
        'icon' => 'microchip',
        'title' => 'No active bot subscriptions',
        'message' => 'You haven\'t subscribed to any trading bots yet.',
        'actionUrl' => route('botTrading'),
        'actionLabel' => 'Browse Bots',
    ])
@endif


