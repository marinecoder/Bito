@extends('layouts.dash1')
@section('title', $title)
@section('content')

<div class="inner-page">

    {{-- Header --}}
    <div class="inner-hdr">
        <div class="inner-back" onclick="history.back()"><i class="fa-solid fa-chevron-left"></i></div>
        <div class="inner-title">Cloud Mining</div>
    </div>

    <x-danger-alert />
    <x-success-alert />
    <x-alert />

    {{-- Earnings summary --}}
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
        <div class="flex items-center gap-[10px] mb-[14px]">
            <div class="w-[38px] h-[38px] rounded-[10px] flex items-center justify-center" style="background:linear-gradient(135deg,#f7931a,#e8820c)">
                <i class="fa-solid fa-microchip text-white text-[.9rem]"></i>
            </div>
            <div>
                <div class="text-[.68rem] uppercase tracking-[.07em] text-[#444]">Total Mining Earnings</div>
                <div class="font-sora font-bold text-[1.2rem] text-grn">@money($totalEarned)</div>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-[9px]">
            <div class="bg-[#161616] rounded-[10px] p-[12px]">
                <div class="text-[.68rem] uppercase tracking-[.07em] text-[#444] mb-[4px]">Active Investment</div>
                <div class="font-sora font-bold text-[1rem] text-blue2">@money($totalInvested)</div>
            </div>
            <div class="bg-[#161616] rounded-[10px] p-[12px]">
                <div class="text-[.68rem] uppercase tracking-[.07em] text-[#444] mb-[4px]">Active Rigs</div>
                <div class="font-sora font-bold text-[1rem] text-white">{{ $subscriptions->where('status','active')->count() }}</div>
            </div>
        </div>
    </div>

    {{-- Section divider --}}
    <div class="h-2 bg-[#0a0a0a] border-t border-b border-[#111] my-[0]"></div>

    {{-- Active subscriptions --}}
    @if($subscriptions->where('status','active')->count())
    <div class="px-[18px] pt-[16px] pb-[6px]">
        <div class="text-[.68rem] uppercase tracking-[.07em] text-[#444]">Your Active Rigs</div>
    </div>

    @foreach($subscriptions->where('status','active') as $sub)
    <div class="mx-[18px] mb-[9px] bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="flex items-center justify-between mb-[10px]">
            <div class="flex items-center gap-[10px]">
                <div class="w-[38px] h-[38px] rounded-[10px] flex items-center justify-center" style="background:{{ $sub->plan->icon_color ?? '#4a6cf7' }}22;border:1px solid {{ $sub->plan->icon_color ?? '#4a6cf7' }}44">
                    <i class="fa-solid fa-microchip" style="color:{{ $sub->plan->icon_color ?? '#4a6cf7' }}"></i>
                </div>
                <div>
                    <div class="text-[.9rem] font-medium text-white">{{ $sub->plan->name ?? 'Mining Plan' }}</div>
                    <div class="text-[.75rem] text-[#444]">{{ $sub->hashrate_snapshot }}</div>
                </div>
            </div>
            <span class="text-[.65rem] font-bold px-[8px] py-[4px] rounded-[6px]" style="background:rgba(0,212,124,.1);color:#00d47c">ACTIVE</span>
        </div>

        {{-- Stats row --}}
        <div class="grid grid-cols-3 gap-[9px] mb-[12px]">
            <div>
                <div class="text-[.65rem] uppercase tracking-[.07em] text-[#444] mb-[2px]">Invested</div>
                <div class="font-sora text-[.88rem] font-bold text-blue2">@money($sub->invested_amount)</div>
            </div>
            <div>
                <div class="text-[.65rem] uppercase tracking-[.07em] text-[#444] mb-[2px]">Earned</div>
                <div class="font-sora text-[.88rem] font-bold text-grn">@money($sub->accumulated_profit + $sub->admin_profit_adjustment)</div>
            </div>
            <div>
                <div class="text-[.65rem] uppercase tracking-[.07em] text-[#444] mb-[2px]">Days Left</div>
                <div class="font-sora text-[.88rem] font-bold text-white">{{ $sub->daysRemaining() }}</div>
            </div>
        </div>

        {{-- Progress bar --}}
        <div class="mb-[10px]">
            <div class="flex justify-between mb-[4px]">
                <div class="text-[.65rem] text-[#444]">Progress</div>
                <div class="text-[.65rem] text-[#444]">{{ $sub->progressPercent() }}%</div>
            </div>
            <div class="h-[4px] bg-[#1a1a1a] rounded-full overflow-hidden">
                <div class="h-full rounded-full" style="width:{{ $sub->progressPercent() }}%;background:linear-gradient(90deg,#4a6cf7,#6e8efb)"></div>
            </div>
        </div>

        <div class="flex gap-[9px]">
            <a href="{{ route('mining.subscription', $sub->id) }}" class="flex-1 text-center py-[10px] rounded-[10px] text-[.8rem] font-medium text-[#6e8efb] bg-[rgba(74,108,247,.08)] border border-[rgba(74,108,247,.15)]">
                View Details
            </a>
            <form method="POST" action="{{ route('mining.stop', $sub->id) }}" class="flex-1" onsubmit="return confirm('Stop this mining subscription?')">
                @csrf
                <button type="submit" class="w-full py-[10px] rounded-[10px] text-[.8rem] font-medium text-[#ff4560] bg-[rgba(255,69,96,.08)] border border-[rgba(255,69,96,.15)]">
                    Stop Rig
                </button>
            </form>
        </div>
    </div>
    @endforeach

    <div class="h-2 bg-[#0a0a0a] border-t border-b border-[#111]"></div>
    @endif

    {{-- Available plans --}}
    <div class="px-[18px] pt-[16px] pb-[6px]">
        <div class="text-[.68rem] uppercase tracking-[.07em] text-[#444]">Available Plans</div>
    </div>

    @forelse($plans as $plan)
    <div class="mx-[18px] mb-[9px] bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="flex items-center justify-between mb-[12px]">
            <div class="flex items-center gap-[10px]">
                <div class="w-[42px] h-[42px] rounded-[11px] flex items-center justify-center" style="background:{{ $plan->icon_color }}22;border:1px solid {{ $plan->icon_color }}44">
                    <i class="fa-solid fa-microchip text-[1rem]" style="color:{{ $plan->icon_color }}"></i>
                </div>
                <div>
                    <div class="text-[.95rem] font-medium text-white">{{ $plan->name }}</div>
                    <div class="text-[.75rem] text-[#444]">{{ $plan->hashrate }}</div>
                </div>
            </div>
            <div class="text-right">
                <div class="font-sora font-bold text-[1.1rem] text-grn">{{ number_format($plan->daily_roi_percentage, 2) }}%</div>
                <div class="text-[.65rem] text-[#444]">Daily ROI</div>
            </div>
        </div>

        @if($plan->description)
        <div class="text-[.78rem] text-[#666] mb-[12px] leading-[1.55]">{{ $plan->description }}</div>
        @endif

        <div class="grid grid-cols-3 gap-[9px] mb-[14px]">
            <div class="bg-[#161616] rounded-[9px] p-[10px] text-center">
                <div class="text-[.65rem] uppercase tracking-[.07em] text-[#444] mb-[2px]">Min</div>
                <div class="font-sora text-[.82rem] font-bold text-blue2">@money($plan->min_investment)</div>
            </div>
            <div class="bg-[#161616] rounded-[9px] p-[10px] text-center">
                <div class="text-[.65rem] uppercase tracking-[.07em] text-[#444] mb-[2px]">Duration</div>
                <div class="font-sora text-[.82rem] font-bold text-white">{{ $plan->duration_days }}d</div>
            </div>
            <div class="bg-[#161616] rounded-[9px] p-[10px] text-center">
                <div class="text-[.65rem] uppercase tracking-[.07em] text-[#444] mb-[2px]">Monthly</div>
                <div class="font-sora text-[.82rem] font-bold text-grn">{{ number_format($plan->monthlyRoi(), 1) }}%</div>
            </div>
        </div>

        <button type="button"
            onclick="openSubscribeSheet({{ $plan->id }}, '{{ $plan->name }}', {{ $plan->min_investment }}, {{ $plan->max_investment ?? 'null' }}, '{{ $plan->daily_roi_percentage }}', {{ $plan->duration_days }})"
            class="w-full py-[13px] rounded-[12px] text-[.92rem] font-medium text-white" style="background:#4a6cf7">
            Start Mining
        </button>
    </div>
    @empty
    <div class="text-center py-12 px-5 text-[#444]">
        <i class="fa-solid fa-microchip text-[2rem] block mb-[10px] opacity-20"></i>
        <p class="text-[.84rem]">No mining plans available right now.</p>
    </div>
    @endforelse

    {{-- Past subscriptions --}}
    @if($subscriptions->whereNotIn('status',['active'])->count())
    <div class="h-2 bg-[#0a0a0a] border-t border-b border-[#111]"></div>
    <div class="px-[18px] pt-[16px] pb-[6px]">
        <div class="text-[.68rem] uppercase tracking-[.07em] text-[#444]">History</div>
    </div>
    @foreach($subscriptions->whereNotIn('status',['active']) as $sub)
    <a href="{{ route('mining.subscription', $sub->id) }}" class="flex items-center justify-between px-[18px] py-[14px] border-b border-[#0d0d0d]">
        <div class="flex items-center gap-[12px]">
            <div class="w-[32px] h-[32px] rounded-[8px] flex items-center justify-center" style="background:rgba(74,108,247,.1)">
                <i class="fa-solid fa-microchip text-[.75rem] text-blue2"></i>
            </div>
            <div>
                <div class="text-[.85rem] text-white font-medium">{{ $sub->plan->name ?? 'Mining Plan' }}</div>
                <div class="text-[.72rem] text-[#444]">{{ $sub->created_at->format('M d, Y') }}</div>
            </div>
        </div>
        <div class="text-right">
            <div class="font-sora text-[.82rem] font-bold {{ $sub->status === 'completed' || $sub->status === 'settled' ? 'text-grn' : 'text-[#f5c542]' }}">
                @money($sub->accumulated_profit + $sub->admin_profit_adjustment)
            </div>
            <div class="text-[.65rem] text-[#444] capitalize">{{ $sub->status }}</div>
        </div>
    </a>
    @endforeach
    @endif

</div>

{{-- Subscribe bottom sheet --}}
<div id="subscribeBackdrop" class="fixed inset-0 z-[450] hidden" style="background:rgba(0,0,0,.72);backdrop-filter:blur(4px)" onclick="closeSubscribeSheet()"></div>
<div id="subscribeSheet" class="fixed bottom-0 left-0 right-0 z-[460] translate-y-full transition-transform duration-300" style="background:#0d0d0d;border-radius:22px 22px 0 0">
    <div class="flex justify-center pt-[10px] pb-[4px]">
        <div class="w-[36px] h-[4px] rounded-[2px] bg-[#2a2a2a]"></div>
    </div>
    <div class="flex items-center justify-between px-[18px] py-[14px] border-b border-[#161616]">
        <div class="text-[.95rem] font-medium text-white" id="sheetPlanName">Start Mining</div>
        <button onclick="closeSubscribeSheet()" class="w-[32px] h-[32px] rounded-[8px] bg-[#1a1a1a] flex items-center justify-center text-[#666]">
            <i class="fa-solid fa-xmark text-[.85rem]"></i>
        </button>
    </div>
    <form method="POST" action="{{ route('mining.subscribe') }}" id="subscribeForm">
        @csrf
        <input type="hidden" name="mining_plan_id" id="sheetPlanId">
        <div class="p-[18px] overflow-y-auto" style="max-height:60vh">
            {{-- Amount input --}}
            <div class="mb-[16px]">
                <div class="text-[.72rem] uppercase tracking-[.07em] text-[#444] mb-[6px]">Investment Amount (USD)</div>
                <div class="flex items-center gap-[10px] bg-[#0d0d0d] border border-[#1e1e1e] rounded-[14px] px-[15px] py-[13px] focus-within:border-[rgba(74,108,247,.4)]">
                    <span class="font-sora text-[1.4rem] font-light text-[#333]">$</span>
                    <input type="number" name="amount" id="sheetAmount" min="0" step="0.01" placeholder="0.00"
                        class="flex-1 bg-transparent font-sora text-[1.4rem] font-light text-white outline-none"
                        oninput="updateSheetSummary()" required>
                </div>
                <div class="text-[.72rem] text-[#444] mt-[5px]">Min: $<span id="sheetMin">0</span> · Max: $<span id="sheetMax">—</span></div>
            </div>

            {{-- Quick amounts --}}
            <div class="flex gap-[7px] mb-[16px]" id="quickAmounts">
                <button type="button" onclick="setAmount('25')" class="flex-1 py-[7px] rounded-[8px] text-[.75rem] text-[#666] bg-[#1a1a1a] border border-[#222]">+25%</button>
                <button type="button" onclick="setAmount('50')" class="flex-1 py-[7px] rounded-[8px] text-[.75rem] text-[#666] bg-[#1a1a1a] border border-[#222]">+50%</button>
                <button type="button" onclick="setAmount('75')" class="flex-1 py-[7px] rounded-[8px] text-[.75rem] text-[#666] bg-[#1a1a1a] border border-[#222]">+75%</button>
                <button type="button" onclick="setAmount('max')" class="flex-1 py-[7px] rounded-[8px] text-[.75rem] text-[#666] bg-[#1a1a1a] border border-[#222]">Max</button>
            </div>

            {{-- Summary --}}
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[12px] overflow-hidden mb-[6px]">
                <div class="flex justify-between px-[14px] py-[11px] border-b border-[#161616]">
                    <span class="text-[.81rem] text-[#444]">Daily Earnings</span>
                    <span class="text-[.81rem] font-medium text-grn" id="sheetDailyEarn">$0.00</span>
                </div>
                <div class="flex justify-between px-[14px] py-[11px] border-b border-[#161616]">
                    <span class="text-[.81rem] text-[#444]">Duration</span>
                    <span class="text-[.81rem] font-medium text-white" id="sheetDuration">— days</span>
                </div>
                <div class="flex justify-between px-[14px] py-[11px]">
                    <span class="text-[.81rem] text-[#444]">Est. Total Return</span>
                    <span class="text-[.81rem] font-medium text-grn" id="sheetTotalReturn">$0.00</span>
                </div>
            </div>
        </div>
        <div class="px-[18px] py-[14px] border-t border-[#111]" style="background:rgba(10,10,10,.98)">
            <button type="submit" id="sheetSubmitBtn" class="w-full py-[14px] rounded-[12px] text-[.95rem] font-medium text-white" style="background:#4a6cf7">
                Confirm &amp; Start Mining
            </button>
        </div>
    </form>
</div>

<script>
let sheetPlanMin = 0;
let sheetPlanMax = null;
let sheetDailyRoi = 0;
let sheetDays = 0;
const userBalance = {{ auth()->user()->account_bal ?? 0 }};

function openSubscribeSheet(id, name, min, max, roi, days) {
    sheetPlanMin  = min;
    sheetPlanMax  = max;
    sheetDailyRoi = parseFloat(roi);
    sheetDays     = days;

    document.getElementById('sheetPlanId').value   = id;
    document.getElementById('sheetPlanName').textContent = 'Start Mining — ' + name;
    document.getElementById('sheetMin').textContent = min.toLocaleString();
    document.getElementById('sheetMax').textContent = max ? max.toLocaleString() : '—';
    document.getElementById('sheetDuration').textContent = days + ' days';
    document.getElementById('sheetAmount').value = '';
    updateSheetSummary();

    document.getElementById('subscribeBackdrop').classList.remove('hidden');
    document.getElementById('subscribeSheet').style.transform = 'translateY(0)';
}

function closeSubscribeSheet() {
    document.getElementById('subscribeSheet').style.transform = 'translateY(100%)';
    setTimeout(() => document.getElementById('subscribeBackdrop').classList.add('hidden'), 300);
}

function setAmount(pct) {
    const base = Math.min(userBalance, sheetPlanMax || userBalance);
    let amt = pct === 'max' ? base : base * (parseInt(pct) / 100);
    amt = Math.max(sheetPlanMin, Math.min(sheetPlanMax || amt, amt));
    document.getElementById('sheetAmount').value = amt.toFixed(2);
    updateSheetSummary();
}

function updateSheetSummary() {
    const amt = parseFloat(document.getElementById('sheetAmount').value) || 0;
    const daily = amt * (sheetDailyRoi / 100);
    const total = daily * sheetDays;
    document.getElementById('sheetDailyEarn').textContent = '$' + daily.toFixed(2);
    document.getElementById('sheetTotalReturn').textContent = '$' + total.toFixed(2);
}
</script>

@endsection
