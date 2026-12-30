{{-- Portfolio Tab: Investments --}}

{{-- Stats --}}
<div class="grid grid-cols-2 gap-[9px] mb-[9px]">
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Active Plans</div>
        <div class="font-sora font-bold text-[1.2rem] text-white">{{ $activePlans->count() }}</div>
    </div>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Total Invested</div>
        <div class="font-sora font-bold text-[1.2rem] text-blue2">@money($totalPlanInvested)</div>
    </div>
    <div class="col-span-2 bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Profit Earned</div>
        <div class="font-sora font-bold text-[1.2rem] text-grn">@money($totalPlanProfit)</div>
    </div>
</div>

@if($activePlans->count() > 0)
    <div class="space-y-[9px]">
        @foreach($activePlans as $plan)
            @php $daysLeft = $plan->expire_date ? now()->diffInDays(\Carbon\Carbon::parse($plan->expire_date), false) : null; @endphp
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                <div class="flex items-center justify-between mb-[12px]">
                    <span class="font-medium text-[.9rem] text-white">{{ $plan->planDetails->name ?? 'Unknown Plan' }}</span>
                    <span class="px-2 py-0.5 text-[.65rem] font-semibold rounded-full bg-[rgba(0,212,124,.1)] text-grn border border-[rgba(0,212,124,.2)]">Active</span>
                </div>
                <div class="grid grid-cols-2 gap-[9px] text-[.78rem]">
                    <div>
                        <div class="text-[#444] mb-0.5">Invested</div>
                        <div class="text-white font-medium">@money($plan->amount ?? 0)</div>
                    </div>
                    <div>
                        <div class="text-[#444] mb-0.5">Profit</div>
                        <div class="text-grn font-medium">@money($plan->profit_earned ?? 0)</div>
                    </div>
                    <div>
                        <div class="text-[#444] mb-0.5">Started</div>
                        <div class="text-[#aaa]">{{ $plan->activated_at ? \Carbon\Carbon::parse($plan->activated_at)->format('M d, Y') : '—' }}</div>
                    </div>
                    <div>
                        <div class="text-[#444] mb-0.5">Expires</div>
                        <div class="{{ $daysLeft !== null && $daysLeft <= 3 ? 'text-ylw font-medium' : 'text-[#aaa]' }}">
                            {{ $plan->expire_date ? \Carbon\Carbon::parse($plan->expire_date)->format('M d, Y') : '—' }}
                            @if($daysLeft !== null && $daysLeft <= 3 && $daysLeft >= 0)
                                <span class="text-[.65rem] text-ylw block">{{ $daysLeft }}d left</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    @include('user.trades.partials.empty-state', [
        'icon' => 'money-bills',
        'title' => 'No active investment plans',
        'message' => 'You haven\'t subscribed to any investment plans yet.',
        'actionUrl' => route('mplans'),
        'actionLabel' => 'Browse Plans',
    ])
@endif
