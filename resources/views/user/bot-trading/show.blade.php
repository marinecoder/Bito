@extends('layouts.dash1')
@section('title', $title)
@section('content')

    <x-danger-alert />
    <x-success-alert />
    <x-error-alert />

    @include('user.partials.ticker-tape')
    @include('user.partials.quick-nav')

    <div class="inner-page">

        <div class="inner-hdr">
            <a href="{{ route('botTrading') }}" class="inner-back"><i class="fa-solid fa-chevron-left"></i></a>
            <div class="inner-title">{{ $bot->name }}</div>
        </div>

        {{-- Bot Header Card --}}
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[18px] mb-[18px]">
            <div class="flex items-start gap-4">
                <div style="width:56px;height:56px;border-radius:50%;background:rgba(74,108,247,.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="fa-solid fa-microchip" style="font-size:1.3rem;color:#6e8efb;"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-3 mb-1">
                        <h2 style="font-size:1.1rem;font-weight:500;color:#fff;">{{ $bot->name }}</h2>
                        @php
                            $strategyColors = [
                                'scalping'    => 'bg-[rgba(245,197,66,.1)] text-ylw',
                                'day_trading' => 'bg-[rgba(74,108,247,.1)] text-blue2',
                                'swing'       => 'bg-[rgba(74,108,247,.1)] text-blue2',
                            ];
                        @endphp
                        <span class="{{ $strategyColors[$bot->strategy_type] ?? 'bg-[rgba(85,85,85,.1)] text-[#555]' }} px-2 py-0.5 rounded" style="font-size:.72rem;font-weight:500;">{{ $bot->strategy_label }}</span>
                    </div>
                    @if($bot->description)
                        <p class="text-[#aaa]" style="font-size:.82rem;margin-top:4px;line-height:1.5;">{{ $bot->description }}</p>
                    @endif
                </div>
                <div class="text-right flex-shrink-0">
                    <p class="font-sora font-bold text-grn" style="font-size:1.6rem;">{{ number_format($bot->expected_roi, 2) }}%</p>
                    <p class="text-[#555]" style="font-size:.72rem;">daily ROI</p>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-5 gap-4 mt-[18px] pt-[15px] border-t border-[#1e1e1e]">
                <div>
                    <p class="text-[#555]" style="font-size:.72rem;">Win Rate</p>
                    <p class="font-sora font-bold text-grn" style="font-size:1.2rem;">{{ number_format($bot->win_rate) }}%</p>
                </div>
                <div>
                    <p class="text-[#555]" style="font-size:.72rem;">Trade Interval</p>
                    <p class="font-sora font-bold text-white" style="font-size:1.2rem;">{{ $bot->trade_interval_minutes }}m</p>
                </div>
                <div>
                    <p class="text-[#555]" style="font-size:.72rem;">Min Investment</p>
                    <p class="font-sora font-bold text-white" style="font-size:1.2rem;">@money($bot->min_investment)</p>
                </div>
                <div>
                    <p class="text-[#555]" style="font-size:.72rem;">Max Investment</p>
                    <p class="font-sora font-bold text-white" style="font-size:1.2rem;">{{ $bot->max_investment ? \App\Helpers\CurrencyHelper::formatForUser($bot->max_investment) : 'No limit' }}</p>
                </div>
                <div>
                    <p class="text-[#555]" style="font-size:.72rem;">Max Duration</p>
                    <p class="font-sora font-bold text-white" style="font-size:1.2rem;">{{ $bot->max_duration_days }} days</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-[18px]">

            {{-- Left: Recent Trades --}}
            <div class="lg:col-span-2">
                <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px]">
                    <div class="px-5 py-4 border-b border-[#1e1e1e]">
                        <p style="font-size:.88rem;font-weight:500;color:#fff;">Recent Bot Trades</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full" style="font-size:.82rem;">
                            <thead>
                                <tr style="background:rgba(22,22,22,0.5);">
                                    <th class="text-left text-[#555] px-5 py-2.5" style="font-size:.72rem;font-weight:500;">Asset</th>
                                    <th class="text-left text-[#555] px-5 py-2.5" style="font-size:.72rem;font-weight:500;">Action</th>
                                    <th class="text-left text-[#555] px-5 py-2.5" style="font-size:.72rem;font-weight:500;">P/L</th>
                                    <th class="text-left text-[#555] px-5 py-2.5" style="font-size:.72rem;font-weight:500;">Result</th>
                                    <th class="text-left text-[#555] px-5 py-2.5" style="font-size:.72rem;font-weight:500;">Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentTrades as $trade)
                                    <tr class="border-b border-[#1e1e1e] last:border-b-0">
                                        <td class="px-5 py-3">
                                            <p style="font-weight:500;color:#fff;">{{ $trade->asset_name }}</p>
                                            <p class="text-[#555]" style="font-size:.68rem;">{{ $trade->asset_class }}</p>
                                        </td>
                                        <td class="px-5 py-3">
                                            <span class="{{ $trade->action === 'buy' ? 'text-grn' : 'text-red2' }}" style="font-size:.72rem;font-weight:600;text-transform:uppercase;">{{ $trade->action }}</span>
                                        </td>
                                        <td class="px-5 py-3 font-medium {{ $trade->profit_loss >= 0 ? 'text-grn' : 'text-red2' }}">@money($trade->profit_loss)</td>
                                        <td class="px-5 py-3">
                                            <span class="{{ $trade->result === 'WIN' ? 'bg-[rgba(0,212,124,.1)] text-grn' : 'bg-[rgba(255,69,96,.1)] text-red2' }} px-2 py-0.5 rounded-full" style="font-size:.72rem;font-weight:500;">{{ $trade->result }}</span>
                                        </td>
                                        <td class="px-5 py-3 text-[#555]" style="font-size:.72rem;">{{ $trade->executed_at->diffForHumans() }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="px-5 py-8 text-center text-[#555]" style="font-size:.82rem;">No trades recorded yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Right: Subscribe Form --}}
            <div>
                @if($activeSubscription)
                    <div class="bg-[#111] rounded-[13px] p-[15px]" style="border:1px solid rgba(74,108,247,.3);">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="bg-[rgba(0,212,124,.1)] text-grn px-2.5 py-1 rounded-full" style="font-size:.72rem;font-weight:500;">Active</span>
                            <span class="text-[#555]" style="font-size:.72rem;">Subscription #{{ $activeSubscription->id }}</span>
                        </div>
                        <div class="space-y-3">
                            <div>
                                <p class="text-[#555]" style="font-size:.72rem;">Invested</p>
                                <p class="font-sora font-bold text-white" style="font-size:1.2rem;">@money($activeSubscription->invested_amount)</p>
                            </div>
                            <div>
                                <p class="text-[#555]" style="font-size:.72rem;">Profit Earned</p>
                                <p class="font-sora font-bold {{ $activeSubscription->accumulated_profit >= 0 ? 'text-grn' : 'text-red2' }}" style="font-size:1.2rem;">@money($activeSubscription->accumulated_profit)</p>
                            </div>
                            <div>
                                <p class="text-[#555]" style="font-size:.72rem;">Expires</p>
                                <p class="text-white" style="font-size:.82rem;">{{ $activeSubscription->expires_at->format('M d, Y H:i') }}</p>
                            </div>
                        </div>
                        <div class="mt-4 flex gap-2">
                            <a href="{{ route('botTrading.subscription', $activeSubscription->id) }}"
                               class="flex-1 text-center rounded-[10px] py-2.5 transition-all"
                               style="background:rgba(74,108,247,.1);color:#6e8efb;font-size:.82rem;font-weight:500;text-decoration:none;"
                               onmouseover="this.style.background='#4a6cf7';this.style.color='#fff'"
                               onmouseout="this.style.background='rgba(74,108,247,.1)';this.style.color='#6e8efb'">View Details</a>
                            <form action="{{ route('botTrading.stop', $activeSubscription->id) }}" method="POST" class="flex-1" onsubmit="return confirm('Stop this subscription? Your balance will be returned.')">
                                @csrf
                                <button type="submit" class="w-full rounded-[10px] py-2.5 transition-all"
                                        style="background:rgba(255,69,96,.1);color:#ff4560;font-size:.82rem;font-weight:500;border:none;cursor:pointer;"
                                        onmouseover="this.style.background='#ff4560';this.style.color='#fff'"
                                        onmouseout="this.style.background='rgba(255,69,96,.1)';this.style.color='#ff4560'">Stop</button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]"
                         x-data="{ amount: {{ old('invested_amount', Auth::user()->convertToUserCurrency($bot->min_investment)) }}, days: {{ old('duration_days', min(30, $bot->max_duration_days)) }} }">
                        <p style="font-size:.88rem;font-weight:500;color:#fff;margin-bottom:14px;">Subscribe to this Bot</p>
                        <form action="{{ route('botTrading.subscribe') }}" method="POST">
                            @csrf
                            <input type="hidden" name="trading_bot_id" value="{{ $bot->id }}">
                            <div class="space-y-4">
                                <div>
                                    <label style="display:block;font-size:.72rem;text-transform:uppercase;letter-spacing:.07em;color:#444;margin-bottom:6px;">Investment Amount (@userCurrencyCode)</label>
                                    <input type="number" name="invested_amount" x-model="amount"
                                           min="{{ round(Auth::user()->convertToUserCurrency($bot->min_investment), 2) }}"
                                           {{ $bot->max_investment ? 'max='.round(Auth::user()->convertToUserCurrency($bot->max_investment), 2) : '' }}
                                           step="0.01" required
                                           style="background:#111;border:1px solid #1e1e1e;border-radius:10px;padding:13px 15px;color:#fff;font-size:.88rem;width:100%;outline:none;"
                                           onfocus="this.style.borderColor='#2a2a2a'" onblur="this.style.borderColor='#1e1e1e'">
                                    <p class="text-[#555]" style="font-size:.68rem;margin-top:4px;">Min: @money($bot->min_investment){{ $bot->max_investment ? ' · Max: ' . \App\Helpers\CurrencyHelper::formatForUser($bot->max_investment) : '' }}</p>
                                </div>
                                <div>
                                    <label style="display:block;font-size:.72rem;text-transform:uppercase;letter-spacing:.07em;color:#444;margin-bottom:6px;">Duration (Days)</label>
                                    <input type="number" name="duration_days" x-model="days" min="1" max="{{ $bot->max_duration_days }}" required
                                           style="background:#111;border:1px solid #1e1e1e;border-radius:10px;padding:13px 15px;color:#fff;font-size:.88rem;width:100%;outline:none;"
                                           onfocus="this.style.borderColor='#2a2a2a'" onblur="this.style.borderColor='#1e1e1e'">
                                    <p class="text-[#555]" style="font-size:.68rem;margin-top:4px;">Max: {{ $bot->max_duration_days }} days</p>
                                </div>
                                <div class="rounded-[10px] p-3 border border-[#1e1e1e]" style="background:rgba(22,22,22,0.5);">
                                    <p class="text-[#555]" style="font-size:.72rem;margin-bottom:8px;">Estimated Earnings</p>
                                    <div class="flex justify-between" style="font-size:.82rem;">
                                        <span class="text-[#aaa]">Daily Profit</span>
                                        <span class="font-semibold text-grn" x-text="'@userCurrency' + (amount * {{ $bot->expected_roi }} / 100).toFixed(2)"></span>
                                    </div>
                                    <div class="flex justify-between mt-1" style="font-size:.82rem;">
                                        <span class="text-[#aaa]">Total Estimated</span>
                                        <span class="font-semibold text-grn" x-text="'@userCurrency' + (amount * {{ $bot->expected_roi }} / 100 * days).toFixed(2)"></span>
                                    </div>
                                </div>
                            </div>
                            <button type="submit"
                                    style="width:100%;margin-top:16px;padding:14px;border-radius:12px;background:#4a6cf7;color:#fff;font-size:.95rem;font-weight:500;border:none;cursor:pointer;"
                                    onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">
                                Subscribe Now
                            </button>
                            <p class="text-center mt-2 text-[#555]" style="font-size:.68rem;">Amount will be deducted from your account balance</p>
                        </form>
                    </div>
                @endif
            </div>
        </div>

    </div>

@endsection