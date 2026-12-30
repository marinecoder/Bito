@extends('layouts.dash1')
@section('title', $title)
@section('content')

    <x-danger-alert />
    <x-success-alert />
    <x-error-alert />

    @include('user.partials.ticker-tape')
    @include('user.partials.quick-nav')

<div class="inner-page">

    {{-- Back + Title --}}
    <div class="inner-hdr">
        <a href="{{ route('copyTrading') }}" class="inner-back"><i class="fa-solid fa-chevron-left"></i></a>
        <div class="inner-title">Position Details</div>
    </div>

    {{-- Position Header Card --}}
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
        {{-- Expert row --}}
        <div class="flex items-center justify-between mb-[14px]">
            <div class="flex items-center gap-[12px]">
                @if($position->expert && $position->expert->profile_picture)
                    <img src="{{ asset('storage/app/public/' . $position->expert->profile_picture) }}"
                         class="w-[46px] h-[46px] rounded-full object-cover border border-[#2a2a2a] flex-shrink-0">
                @else
                    <div class="w-[46px] h-[46px] rounded-full bg-[#1a1a1a] border border-[#1e1e1e] flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-user text-[#444] text-[1.1rem]"></i>
                    </div>
                @endif
                <div>
                    <div class="font-medium text-[.95rem] text-white">{{ $position->expert->name ?? 'Unknown' }}</div>
                    <a href="{{ route('copyTrading.expert', $position->expert_id) }}"
                       class="text-[.72rem] text-blue2 hover:text-[#8ea8ff] transition-colors">View Expert Profile</a>
                </div>
            </div>
            @php
                $statusClass = match($position->status) {
                    'active'    => 'bg-[rgba(0,212,124,.1)] text-grn',
                    'stopped'   => 'bg-[rgba(255,69,96,.1)] text-red2',
                    'completed' => 'bg-[rgba(74,108,247,.1)] text-blue2',
                    'settled'   => 'bg-[rgba(245,197,66,.1)] text-[#f5c542]',
                    default     => 'bg-[#1a1a1a] text-[#444]',
                };
            @endphp
            <span class="text-[.72rem] px-[10px] py-[4px] rounded-full {{ $statusClass }}">{{ ucfirst($position->status) }}</span>
        </div>

        {{-- Stats Grid --}}
        <div class="grid grid-cols-3 gap-[9px] mb-[14px]">
            <div class="bg-[#161616] rounded-[10px] p-[10px] text-center">
                <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[4px]">Invested</div>
                <div class="font-sora font-bold text-[.88rem] text-white">@money($position->invested_amount)</div>
            </div>
            <div class="bg-[#161616] rounded-[10px] p-[10px] text-center">
                <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[4px]">Profit</div>
                @php
                    $displayProfit = ($position->accumulated_profit ?? 0) + ($position->admin_profit_adjustment ?? 0);
                @endphp
                <div class="font-sora font-bold text-[.88rem] {{ $displayProfit >= 0 ? 'text-grn' : 'text-red2' }}">@money($displayProfit)</div>
            </div>
            <div class="bg-[#161616] rounded-[10px] p-[10px] text-center">
                <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[4px]">Daily ROI</div>
                <div class="font-sora font-bold text-[.88rem] text-grn">{{ number_format($position->daily_roi_snapshot, 2) }}%</div>
            </div>
            <div class="bg-[#161616] rounded-[10px] p-[10px] text-center">
                <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[4px]">Total Payout</div>
                <div class="font-sora font-bold text-[.88rem] text-blue2">@money($position->totalPayout())</div>
            </div>
            <div class="bg-[#161616] rounded-[10px] p-[10px] text-center">
                <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[4px]">Started</div>
                <div class="font-sora font-bold text-[.88rem] text-white">{{ $position->started_at->format('M d, Y') }}</div>
            </div>
            <div class="bg-[#161616] rounded-[10px] p-[10px] text-center">
                <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[4px]">Expires</div>
                <div class="font-sora font-bold text-[.88rem] text-white">{{ $position->expires_at->format('M d, Y') }}</div>
            </div>
        </div>

        {{-- Progress Bar --}}
        @php
            $totalDays = $position->started_at->diffInDays($position->expires_at);
            $elapsed   = $position->started_at->diffInDays(now());
            $pct       = $totalDays > 0 ? min(100, round(($elapsed / $totalDays) * 100)) : 100;
            $remaining = max(0, $totalDays - $elapsed);
        @endphp
        <div class="mb-[14px]">
            <div class="flex items-center justify-between text-[.68rem] text-[#444] mb-[6px]">
                <span>Day {{ min($elapsed, $totalDays) }} of {{ $totalDays }}</span>
                <span>{{ $pct }}% &mdash; {{ $remaining }} days remaining</span>
            </div>
            <div class="w-full bg-[#1a1a1a] rounded-full h-[6px] overflow-hidden">
                <div class="bg-brand-blue h-[6px] rounded-full transition-all" style="width: {{ $pct }}%"></div>
            </div>
        </div>

        {{-- Stop Action --}}
        @if($position->status === 'active')
            <form id="stop-position-form" action="{{ route('copyTrading.stop', $position->id) }}" method="POST">
                @csrf
                <button type="button" id="stopPositionBtn"
                        class="py-[12px] px-[20px] rounded-[12px] bg-[rgba(255,69,96,.1)] hover:bg-[rgba(255,69,96,.18)] text-red2 text-[.82rem] font-medium transition-colors border border-[rgba(255,69,96,.2)]">
                    <i class="fa-solid fa-stop mr-[6px]"></i>Stop Copying
                </button>
            </form>
        @endif

        @if($position->settled_at)
            <div class="mt-[12px] text-[.72rem] text-[#444]">
                Settled {{ $position->settled_at->format('M d, Y H:i') }} by {{ $position->settled_by ?? 'system' }}
                @if($position->admin_profit_adjustment)
                    &mdash; Admin adjustment: @money($position->admin_profit_adjustment)
                @endif
            </div>
        @endif
    </div>

    {{-- Simulated Trades Table --}}
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
        <div class="px-[15px] py-[13px] border-b border-[#1e1e1e] flex items-center justify-between">
            <h3 class="font-medium text-[.95rem] text-white">Trades</h3>
            <span class="text-[.72rem] text-[#444]">{{ $trades->total() }} total</span>
        </div>

        @if($trades->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-[.82rem]">
                    <thead>
                        <tr class="text-[#444] text-[.68rem] border-b border-[#1e1e1e]">
                            <th class="text-left px-[15px] py-[10px] font-medium uppercase tracking-[.05em]">Asset</th>
                            <th class="text-left px-[15px] py-[10px] font-medium uppercase tracking-[.05em]">Class</th>
                            <th class="text-left px-[15px] py-[10px] font-medium uppercase tracking-[.05em]">Side</th>
                            <th class="text-right px-[15px] py-[10px] font-medium uppercase tracking-[.05em]">Entry</th>
                            <th class="text-right px-[15px] py-[10px] font-medium uppercase tracking-[.05em]">Exit</th>
                            <th class="text-right px-[15px] py-[10px] font-medium uppercase tracking-[.05em]">Amount</th>
                            <th class="text-right px-[15px] py-[10px] font-medium uppercase tracking-[.05em]">P/L</th>
                            <th class="text-left px-[15px] py-[10px] font-medium uppercase tracking-[.05em]">Result</th>
                            <th class="text-left px-[15px] py-[10px] font-medium uppercase tracking-[.05em]">Time</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#0d0d0d]">
                        @foreach($trades as $trade)
                            <tr class="text-[#aaa] hover:bg-[#161616] transition-colors">
                                <td class="px-[15px] py-[11px]">
                                    <div class="flex items-center gap-[8px]">
                                        @if($trade->tradingAsset && $trade->tradingAsset->logo_url)
                                            <img src="{{ $trade->tradingAsset->logo_url }}"
                                                 alt="{{ $trade->asset_name }}"
                                                 class="w-[28px] h-[28px] rounded-full bg-[#1a1a1a] flex-shrink-0"
                                                 loading="lazy">
                                        @else
                                            <div class="w-[28px] h-[28px] rounded-full bg-[rgba(74,108,247,.15)] text-blue2 text-[.62rem] font-bold flex items-center justify-center flex-shrink-0">
                                                {{ strtoupper(substr($trade->asset_name, 0, 2)) }}
                                            </div>
                                        @endif
                                        <span class="font-medium text-white text-[.82rem]">{{ $trade->asset_name }}</span>
                                    </div>
                                </td>
                                <td class="px-[15px] py-[11px] text-[.72rem]">{{ $trade->asset_class }}</td>
                                <td class="px-[15px] py-[11px]">
                                    <span class="text-[.65rem] font-bold px-[7px] py-[3px] rounded-[6px] {{ $trade->action === 'buy' ? 'bg-[rgba(0,212,124,.1)] text-grn' : 'bg-[rgba(255,69,96,.1)] text-red2' }}">
                                        {{ strtoupper($trade->action) }}
                                    </span>
                                </td>
                                <td class="px-[15px] py-[11px] text-right font-sora text-[.78rem]">@money($trade->entry_price)</td>
                                <td class="px-[15px] py-[11px] text-right font-sora text-[.78rem]">@money($trade->exit_price)</td>
                                <td class="px-[15px] py-[11px] text-right font-sora text-[.78rem]">@money($trade->amount)</td>
                                <td class="px-[15px] py-[11px] text-right font-sora font-bold text-[.82rem] {{ $trade->profit_loss >= 0 ? 'text-grn' : 'text-red2' }}">
                                    {{ $trade->profit_loss >= 0 ? '+' : '' }}@money($trade->profit_loss)
                                </td>
                                <td class="px-[15px] py-[11px]">
                                    <span class="font-bold text-[.72rem] {{ $trade->result === 'WIN' ? 'text-grn' : 'text-red2' }}">{{ $trade->result }}</span>
                                </td>
                                <td class="px-[15px] py-[11px] text-[#444] text-[.68rem]">{{ $trade->executed_at->format('M d H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-[15px] py-[13px] border-t border-[#1e1e1e]">{{ $trades->links() }}</div>
        @else
            <div class="p-[32px] text-center">
                <i class="fa-solid fa-chart-bar text-[#2a2a2a] text-[2.5rem] mb-[12px] block"></i>
                <p class="text-[#aaa] text-[.82rem]">No trades yet. Trades are generated automatically.</p>
            </div>
        @endif
    </div>

</div>{{-- /.inner-page --}}

@endsection

@section('scripts')
@parent
<script>
var stopBtn = document.getElementById('stopPositionBtn');
if (stopBtn) {
    stopBtn.addEventListener('click', function() {
        Swal.fire({
            title: 'Stop Copying?',
            text: 'Your invested amount plus accumulated profit will be credited to your balance.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#4a6cf7',
            cancelButtonColor: '#1a1a1a',
            confirmButtonText: 'Yes, Stop',
            cancelButtonText: 'Cancel',
            background: '#0d0d0d',
            color: '#fff'
        }).then(function(result) {
            if (result.isConfirmed) document.getElementById('stop-position-form').submit();
        });
    });
}
</script>
@endsection
