{{-- Portfolio Tab: Overview --}}
@php
    $allocationTotal = $categoryAllocation->sum();
    $categoryColors = [
        'Trading'      => '#4a6cf7',
        'Investments'  => '#6e8efb',
        'Copy Trading' => '#f5c542',
        'Pre-IPO'      => '#00d47c',
        'NFTs'         => '#ff4560',
    ];
@endphp

{{-- Stat Boxes --}}
<div class="grid grid-cols-2 gap-[9px] mb-[9px]">
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Account Balance</div>
        <div class="font-sora font-bold text-[1.2rem] text-blue2">@money($user->account_bal ?? 0)</div>
        <div class="text-[.72rem] text-[#444] mt-0.5">Available cash</div>
    </div>
    @if(!empty($tabs['loans']) && $totalLoanOutstanding > 0)
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Outstanding Loans</div>
        <div class="font-sora font-bold text-[1.2rem] text-red2">@money($totalLoanOutstanding)</div>
        <div class="text-[.72rem] text-[#444] mt-0.5">{{ $activeLoans->count() }} active loan{{ $activeLoans->count() !== 1 ? 's' : '' }}</div>
    </div>
    @endif
</div>

{{-- Portfolio Allocation --}}
@if($allocationTotal > 0)
<div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
    <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[14px]">Portfolio Allocation</div>
    <div class="flex rounded-full overflow-hidden h-[6px] bg-[#1a1a1a] mb-[14px]" role="img" aria-label="Portfolio allocation breakdown">
        @foreach($categoryAllocation as $category => $amount)
            @php $color = $categoryColors[$category] ?? '#333'; @endphp
            <div style="width: {{ ($amount / $allocationTotal) * 100 }}%; background: {{ $color }};"
                 title="{{ $category }}: @money($amount)"></div>
        @endforeach
    </div>
    <div class="grid grid-cols-2 gap-[9px]">
        @foreach($categoryAllocation as $category => $amount)
            @php $color = $categoryColors[$category] ?? '#333'; @endphp
            <div class="flex items-center gap-2">
                <div class="w-2 h-2 rounded-full shrink-0" style="background: {{ $color }};"></div>
                <div class="min-w-0">
                    <span class="text-[.72rem] text-[#444] block truncate">{{ $category }}</span>
                    <span class="font-sora font-semibold text-[.82rem] text-white">@money($amount)</span>
                    <span class="text-[.68rem] text-[#444]">({{ number_format(($amount / $allocationTotal) * 100, 1) }}%)</span>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

{{-- Active Positions --}}
<div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
    <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[14px]">Active Positions</div>
    <div class="space-y-[10px]">
        @if(!empty($tabs['trading']))
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2 text-[.82rem] text-[#aaa]"><i class="fa-solid fa-chart-bar text-[.75rem] text-[#444] w-4"></i> Open Trades</div>
            <span class="font-sora font-semibold text-[.88rem] text-white">{{ $openTrades->count() }}</span>
        </div>
        @endif
        @if(!empty($tabs['investments']))
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2 text-[.82rem] text-[#aaa]"><i class="fa-solid fa-money-bills text-[.75rem] text-[#444] w-4"></i> Active Plans</div>
            <span class="font-sora font-semibold text-[.88rem] text-white">{{ $activePlans->count() }}</span>
        </div>
        @endif
        @if(!empty($tabs['copy_trading']))
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2 text-[.82rem] text-[#aaa]"><i class="fa-solid fa-copy text-[.75rem] text-[#444] w-4"></i> Copy Positions</div>
            <span class="font-sora font-semibold text-[.88rem] text-white">{{ $activeCopyPositions->count() }}</span>
        </div>
        @endif
        @if(!empty($tabs['pre_ipo']))
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2 text-[.82rem] text-[#aaa]"><i class="fa-solid fa-building text-[.75rem] text-[#444] w-4"></i> Pre-IPO Holdings</div>
            <span class="font-sora font-semibold text-[.88rem] text-white">{{ $preIpoHoldings->count() }}</span>
        </div>
        @endif
        @if(!empty($tabs['nfts']))
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2 text-[.82rem] text-[#aaa]"><i class="fa-solid fa-gem text-[.75rem] text-[#444] w-4"></i> NFTs Owned</div>
            <span class="font-sora font-semibold text-[.88rem] text-white">{{ $ownedNfts->count() }}</span>
        </div>
        @endif
    </div>
</div>

{{-- No allocations empty state --}}
@if($allocationTotal <= 0)
<div class="text-center py-8 text-[#444]">
    <i class="fa-solid fa-grip text-[2rem] block mb-[10px] opacity-20"></i>
    <p class="text-[.84rem]">No active investments across any module.</p>
</div>
@endif

{{-- Demo Balance Warning --}}
@if(($user->demo_bal ?? 0) > 0)
<div class="bg-[rgba(245,197,66,.04)] border border-[rgba(245,197,66,.12)] rounded-[9px] p-[10px] p-[12px]">
    <div class="flex items-center gap-2">
        <i class="fa-solid fa-triangle-exclamation text-[#f5c542] text-[.82rem]"></i>
        <span class="text-[.74rem] text-[#777]">Demo Balance: <span class="text-ylw font-medium">@money($user->demo_bal)</span></span>
    </div>
</div>
@endif
