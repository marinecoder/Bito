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
            <div>
                <div class="inner-title">{{ $subscription->tradingBot->name ?? 'Deleted Bot' }}</div>
                <p style="font-size:.78rem;color:#555;margin-top:2px;">Subscription #{{ $subscription->id }}</p>
            </div>
        </div>

        {{-- Subscription Header Card --}}
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[18px] mb-[18px]">
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center gap-3">
                    <div style="width:48px;height:48px;border-radius:50%;background:rgba(74,108,247,.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fa-solid fa-microchip" style="font-size:1.1rem;color:#6e8efb;"></i>
                    </div>
                    <div>
                        <h2 style="font-size:1rem;font-weight:500;color:#fff;">{{ $subscription->tradingBot->name ?? 'Deleted Bot' }}</h2>
                        <p class="text-[#555]" style="font-size:.72rem;">Subscription #{{ $subscription->id }}</p>
                    </div>
                </div>
                @php
                    $statusClass = match($subscription->status) {
                        'active'    => 'bg-[rgba(0,212,124,.1)] text-grn',
                        'stopped'   => 'bg-[rgba(255,69,96,.1)] text-red2',
                        'completed' => 'bg-[rgba(74,108,247,.1)] text-blue2',
                        'settled'   => 'bg-[rgba(245,197,66,.1)] text-ylw',
                        default     => 'bg-[rgba(85,85,85,.1)] text-[#555]',
                    };
                @endphp
                <span class="{{ $statusClass }} px-3 py-1.5 rounded-full" style="font-size:.72rem;font-weight:500;">{{ ucfirst($subscription->status) }}</span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-5 gap-4 pt-4 border-t border-[#1e1e1e]">
                <div>
                    <p class="text-[#555]" style="font-size:.72rem;">Invested</p>
                    <p class="font-sora font-bold text-white" style="font-size:1.2rem;">@money($subscription->invested_amount)</p>
                </div>
                <div>
                    <p class="text-[#555]" style="font-size:.72rem;">Accumulated Profit</p>
                    <p class="font-sora font-bold {{ $subscription->accumulated_profit >= 0 ? 'text-grn' : 'text-red2' }}" style="font-size:1.2rem;">@money($subscription->accumulated_profit)</p>
                </div>
                <div>
                    <p class="text-[#555]" style="font-size:.72rem;">Daily ROI</p>
                    <p class="font-sora font-bold text-grn" style="font-size:1.2rem;">{{ number_format($subscription->daily_roi_snapshot, 2) }}%</p>
                </div>
                <div>
                    <p class="text-[#555]" style="font-size:.72rem;">Started</p>
                    <p class="font-medium text-white" style="font-size:.82rem;">{{ $subscription->started_at->format('M d, Y') }}</p>
                </div>
                <div>
                    <p class="text-[#555]" style="font-size:.72rem;">Expires</p>
                    <p class="font-medium text-white" style="font-size:.82rem;">{{ $subscription->expires_at ? $subscription->expires_at->format('M d, Y') : '—' }}</p>
                </div>
            </div>

            @if($subscription->status === 'active')
                <div class="mt-4 pt-4 border-t border-[#1e1e1e] flex items-center justify-between">
                    <div>
                        <p class="text-[#555]" style="font-size:.72rem;">Total Payout if Stopped Now</p>
                        <p class="font-sora font-bold text-blue2" style="font-size:1.3rem;">@money($subscription->totalPayout())</p>
                    </div>
                    <form action="{{ route('botTrading.stop', $subscription->id) }}" method="POST" onsubmit="return confirm('Stop this subscription and withdraw your funds?')">
                        @csrf
                        <button type="submit"
                                style="padding:10px 20px;border-radius:10px;background:rgba(255,69,96,.1);color:#ff4560;font-size:.82rem;font-weight:500;border:none;cursor:pointer;"
                                onmouseover="this.style.background='#ff4560';this.style.color='#fff'"
                                onmouseout="this.style.background='rgba(255,69,96,.1)';this.style.color='#ff4560'">Stop & Withdraw</button>
                    </form>
                </div>
            @endif
        </div>

        {{-- Trades Table --}}
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px]">
            <div class="px-5 py-4 border-b border-[#1e1e1e] flex items-center justify-between">
                <p style="font-size:.88rem;font-weight:500;color:#fff;">Simulated Trades</p>
                <span class="text-[#555]" style="font-size:.72rem;">{{ $trades->total() }} total</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full" style="font-size:.82rem;">
                    <thead>
                        <tr style="background:rgba(22,22,22,0.5);">
                            <th class="text-left text-[#555] px-5 py-2.5" style="font-size:.72rem;font-weight:500;">Asset</th>
                            <th class="text-left text-[#555] px-5 py-2.5" style="font-size:.72rem;font-weight:500;">Action</th>
                            <th class="text-left text-[#555] px-5 py-2.5" style="font-size:.72rem;font-weight:500;">Amount</th>
                            <th class="text-left text-[#555] px-5 py-2.5" style="font-size:.72rem;font-weight:500;">Entry</th>
                            <th class="text-left text-[#555] px-5 py-2.5" style="font-size:.72rem;font-weight:500;">Exit</th>
                            <th class="text-left text-[#555] px-5 py-2.5" style="font-size:.72rem;font-weight:500;">P/L</th>
                            <th class="text-left text-[#555] px-5 py-2.5" style="font-size:.72rem;font-weight:500;">Result</th>
                            <th class="text-left text-[#555] px-5 py-2.5" style="font-size:.72rem;font-weight:500;">Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($trades as $trade)
                            <tr class="border-b border-[#1e1e1e] last:border-b-0">
                                <td class="px-5 py-3">
                                    <p style="font-weight:500;color:#fff;">{{ $trade->asset_name }}</p>
                                    <p class="text-[#555]" style="font-size:.68rem;">{{ $trade->asset_class }}</p>
                                </td>
                                <td class="px-5 py-3">
                                    <span class="{{ $trade->action === 'buy' ? 'text-grn' : 'text-red2' }}" style="font-size:.72rem;font-weight:600;text-transform:uppercase;">{{ $trade->action }}</span>
                                </td>
                                <td class="px-5 py-3 text-white">@money($trade->amount)</td>
                                <td class="px-5 py-3 text-white">{{ number_format($trade->entry_price, 4) }}</td>
                                <td class="px-5 py-3 text-white">{{ number_format($trade->exit_price, 4) }}</td>
                                <td class="px-5 py-3 font-medium {{ $trade->profit_loss >= 0 ? 'text-grn' : 'text-red2' }}">@money($trade->profit_loss)</td>
                                <td class="px-5 py-3">
                                    <span class="{{ $trade->result === 'WIN' ? 'bg-[rgba(0,212,124,.1)] text-grn' : 'bg-[rgba(255,69,96,.1)] text-red2' }} px-2 py-0.5 rounded-full" style="font-size:.72rem;font-weight:500;">{{ $trade->result }}</span>
                                </td>
                                <td class="px-5 py-3 text-[#555]" style="font-size:.72rem;">{{ $trade->executed_at->format('M d, H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="px-5 py-8 text-center text-[#555]" style="font-size:.82rem;">No trades recorded yet. The bot will start trading shortly.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($trades->hasPages())
            <div class="mt-4">{{ $trades->links() }}</div>
        @endif

    </div>

@endsection