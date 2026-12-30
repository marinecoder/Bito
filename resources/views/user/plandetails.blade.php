@extends('layouts.dash1')
@section('title', $title)
@section('content')

    <x-danger-alert />
    <x-success-alert />

    {{-- Ticker Tape --}}
    @include('user.partials.ticker-tape')

    {{-- Quick Nav --}}
    @include('user.partials.quick-nav')

    {{-- Back + Page Header --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('myplans', 'All') }}" class="w-9 h-9 rounded-[10px] bg-[#111] border border-[#1e1e1e] flex items-center justify-center text-[#888] hover:border-[#2a2a2a] transition-colors">
            <i class="fa-solid fa-chevron-left text-[.8rem]"></i>
        </a>
        <div class="flex-1">
            <h2 class="text-[1.1rem] font-medium text-white">{{ $plan->dplan->name }}</h2>
            <p class="text-[.72rem] text-[#555] mt-0.5">{{ $plan->dplan->increment_amount }}{{ $plan->dplan->increment_type == 'Percentage' ? '%' : $settings->currency }} {{ $plan->dplan->increment_interval }} for {{ $plan->dplan->expiration }}</p>
        </div>
        <div class="flex items-center gap-3">
            @if ($plan->active == 'yes')
                <span class="px-3 py-1 text-[.72rem] font-medium rounded-full bg-[rgba(0,212,124,.1)] text-grn">Active</span>
            @elseif($plan->active == 'expired')
                <span class="px-3 py-1 text-[.72rem] font-medium rounded-full bg-[rgba(255,69,96,.1)] text-red2">Expired</span>
            @else
                <span class="px-3 py-1 text-[.72rem] font-medium rounded-full bg-[rgba(255,69,96,.1)] text-red2">Inactive</span>
            @endif
            @if ($settings->should_cancel_plan && $plan->active == 'yes')
                <button x-data x-on:click="$dispatch('open-cancel-modal')"
                        class="px-4 py-2 rounded-[10px] bg-[rgba(255,69,96,.1)] hover:bg-[rgba(255,69,96,.18)] text-red2 text-[.88rem] font-medium transition-colors">
                    Cancel Plan
                </button>
            @endif
        </div>
    </div>

    {{-- Time Progress Bar --}}
    @if ($plan->active == 'yes')
        <div class="rounded-[13px] bg-[#111] border border-[#1e1e1e] p-[15px] mb-6">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[.88rem] font-medium text-white">Investment Progress</span>
                <span class="text-[.82rem] text-[#aaa]">Day {{ $daysElapsed }} of {{ $totalDays }}</span>
            </div>
            <div class="w-full h-2.5 bg-[#1a1a1a] rounded-full overflow-hidden mb-2">
                <div class="h-full rounded-full transition-all {{ $progressPercent >= 100 ? 'bg-grn' : 'bg-[#4a6cf7]' }}" style="width: {{ min(100, $progressPercent) }}%"></div>
            </div>
            <div class="flex items-center justify-between text-[.72rem] text-[#555]">
                <span>{{ $plan->created_at->format('M d, Y') }}</span>
                <span class="font-semibold {{ $progressPercent >= 100 ? 'text-grn' : 'text-[#6e8efb]' }}">{{ $progressPercent }}%</span>
                <span>{{ \Carbon\Carbon::parse($plan->expire_date)->format('M d, Y') }}</span>
            </div>
        </div>
    @endif

    {{-- Investment Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        @include('user.partials.stat-card', [
            'label' => 'Invested Amount',
            'value' => \App\Helpers\CurrencyHelper::formatForUser($plan->amount),
            'icon' => 'banknotes',
            'color' => 'primary',
        ])
        @include('user.partials.stat-card', [
            'label' => 'Profit Earned',
            'value' => \App\Helpers\CurrencyHelper::formatForUser($plan->profit_earned),
            'icon' => 'arrow-trending-up',
            'color' => 'gain',
        ])
        @include('user.partials.stat-card', [
            'label' => 'Total Return',
            'value' => \App\Helpers\CurrencyHelper::formatForUser(($settings->return_capital ? $plan->amount : 0) + $plan->profit_earned),
            'icon' => 'wallet',
            'color' => 'primary',
        ])
    </div>

    {{-- Earnings Summary --}}
    <div class="rounded-[13px] bg-[#111] border border-[#1e1e1e] p-[15px] mb-6">
        <h3 class="text-[.88rem] font-medium text-white mb-4 flex items-center gap-2">
            <i class="fa-solid fa-chart-bar text-[.85rem] text-[#4a6cf7]"></i>
            Earnings Summary
        </h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="rounded-[10px] bg-[#1a1a1a] p-3">
                <p class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-1">ROI Per {{ $plan->dplan->increment_interval }}</p>
                <p class="text-[.88rem] font-bold text-grn">@money($roiPerInterval)</p>
            </div>
            <div class="rounded-[10px] bg-[#1a1a1a] p-3">
                <p class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-1">Payments Received</p>
                <p class="text-[.88rem] font-bold text-white">{{ $totalPayments }}</p>
            </div>
            <div class="rounded-[10px] bg-[#1a1a1a] p-3">
                <p class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-1">Projected Total ROI</p>
                <p class="text-[.88rem] font-bold text-[#6e8efb]">@money($projectedTotal)</p>
            </div>
            <div class="rounded-[10px] bg-[#1a1a1a] p-3">
                <p class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-1">Next Payment</p>
                @if ($plan->active == 'yes')
                    <p class="text-[.88rem] font-bold text-white">{{ $nextPaymentDate->format('M d, g:i A') }}</p>
                @else
                    <p class="text-[.88rem] font-bold text-[#555]">—</p>
                @endif
            </div>
        </div>
        {{-- Earnings Progress --}}
        @if ($projectedTotal > 0)
            <div class="mt-4 pt-4 border-t border-[#1e1e1e]">
                <div class="flex items-center justify-between text-[.72rem] mb-1.5">
                    <span class="text-[#555]">Earnings Progress</span>
                    <span class="text-grn font-medium">@money($plan->profit_earned) / @money($projectedTotal)</span>
                </div>
                <div class="w-full h-1.5 bg-[#1a1a1a] rounded-full overflow-hidden">
                    <div class="h-full bg-grn rounded-full transition-all" style="width: {{ min(100, round(($plan->profit_earned / $projectedTotal) * 100, 1)) }}%"></div>
                </div>
            </div>
        @endif
    </div>

    {{-- Plan Info --}}
    <div class="rounded-[13px] bg-[#111] border border-[#1e1e1e] p-[15px] mb-6">
        <h3 class="text-[.88rem] font-medium text-white mb-4">Plan Information</h3>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            <div>
                <p class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-1">Duration</p>
                <p class="text-[.88rem] font-medium text-white">{{ $plan->dplan->expiration }}</p>
            </div>
            <div>
                <p class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-1">Start Date</p>
                <p class="text-[.88rem] font-medium text-white">{{ $plan->created_at->toDayDateTimeString() }}</p>
            </div>
            <div>
                <p class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-1">End Date</p>
                <p class="text-[.88rem] font-medium text-white">{{ \Carbon\Carbon::parse($plan->expire_date)->toDayDateTimeString() }}</p>
            </div>
            <div>
                <p class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-1">Min Return</p>
                <p class="text-[.88rem] font-medium text-white">{{ $plan->dplan->minr }}%</p>
            </div>
            <div>
                <p class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-1">Max Return</p>
                <p class="text-[.88rem] font-medium text-white">{{ $plan->dplan->maxr }}%</p>
            </div>
            <div>
                <p class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-1">ROI Interval</p>
                <p class="text-[.88rem] font-medium text-white">{{ $plan->dplan->increment_interval }}</p>
            </div>
        </div>
    </div>

    {{-- Transactions Table --}}
    <div class="rounded-[13px] bg-[#111] border border-[#1e1e1e] overflow-hidden">
        <div class="px-[15px] py-3 border-b border-[#1e1e1e] flex items-center justify-between">
            <h3 class="text-[.88rem] font-medium text-white">ROI Transactions</h3>
            <span class="text-[.72rem] text-[#555]">{{ $totalPayments }} payments</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-[.88rem]">
                <thead>
                    <tr class="border-b border-[#1e1e1e]">
                        <th class="px-[15px] py-3 text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em]">Type</th>
                        <th class="px-[15px] py-3 text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em]">Date</th>
                        <th class="px-[15px] py-3 text-right text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em]">Amount</th>
                        <th class="px-[15px] py-3 text-right text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em]">Running Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1e1e1e]">
                    @php $runningTotal = 0; @endphp
                    @forelse($transactions as $history)
                        @php $runningTotal += floatval($history->amount); @endphp
                        <tr class="hover:bg-[rgba(255,255,255,.025)] transition-colors">
                            <td class="px-[15px] py-3">
                                <span class="px-2 py-0.5 text-[.72rem] font-medium rounded-full bg-[rgba(0,212,124,.1)] text-grn">Profit</span>
                            </td>
                            <td class="px-[15px] py-3">
                                <p class="text-white text-[.82rem]">{{ $history->created_at->format('M d, Y g:i A') }}</p>
                                <p class="text-[#555] text-[.72rem]">{{ $history->created_at->diffForHumans() }}</p>
                            </td>
                            <td class="px-[15px] py-3 text-right text-grn font-medium">+@money($history->amount)</td>
                            <td class="px-[15px] py-3 text-right text-[#aaa] font-medium">@money($runningTotal)</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-[15px] py-8 text-center text-[#555]">No ROI transactions yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if (count($transactions) > 0)
            <div class="px-[15px] py-3 border-t border-[#1e1e1e]">{{ $transactions->links() }}</div>
        @endif
    </div>

    {{-- Cancel Plan Modal --}}
    @if ($settings->should_cancel_plan && $plan->active == 'yes')
        <div x-data="{ open: false }" @open-cancel-modal.window="open = true">
            <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center">
                <div x-show="open" class="fixed inset-0 bg-black/60" @click="open = false"></div>
                <div x-show="open" x-transition class="relative bg-[#0d0d0d] border border-[#1e1e1e] rounded-[22px] p-6 w-full max-w-md mx-4 z-10">
                    <h3 class="text-[1rem] font-medium text-white mb-2">Cancel Plan</h3>
                    <p class="text-[.88rem] text-[#aaa] mb-4">Are you sure you want to cancel your <strong class="text-white">{{ $plan->dplan->name }}</strong> plan?</p>
                    <p class="text-[.72rem] text-[#555] mb-6">Your invested capital of <strong class="text-grn">@money($plan->amount)</strong> will be refunded to your account.</p>
                    <div class="flex gap-3 justify-end">
                        <button @click="open = false" class="px-4 py-2 rounded-[10px] bg-[#1a1a1a] text-[#aaa] text-[.88rem] font-medium hover:border hover:border-[#2a2a2a] transition-colors">Close</button>
                        <a href="{{ route('cancelplan', $plan->id) }}" class="px-4 py-2 rounded-[10px] bg-[#ff4560] hover:opacity-90 text-white text-[.88rem] font-medium transition-opacity">Cancel Plan</a>
                    </div>
                </div>
            </div>
        </div>
    @endif

@endsection
