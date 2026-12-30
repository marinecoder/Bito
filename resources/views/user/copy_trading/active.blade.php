@extends('layouts.dash1')
@section('title', $title)
@section('content')

    <x-danger-alert />
    <x-success-alert />
    <x-error-alert />

    @include('user.partials.ticker-tape')
    @include('user.partials.quick-nav')

<div class="inner-page">

    {{-- Page Header --}}
    <div class="inner-hdr">
        <a href="{{ route('copyTrading') }}" class="inner-back"><i class="fa-solid fa-chevron-left"></i></a>
        <div class="inner-title">Active Copy Sessions</div>
    </div>

    @if($sessions->count() > 0)
        <div class="grid grid-cols-1 gap-[9px]">
            @foreach($sessions as $position)
                @php
                    $workingAmount = $position->working_amount ?? $position->invested_amount;
                    $targetProfit  = $position->target_profit ?? ($position->invested_amount * ($position->daily_roi_snapshot / 100) * ($position->started_at->diffInHours($position->expires_at) / 24));
                    $current       = $position->accumulated_profit;
                    $progressPct   = $targetProfit > 0 ? min(100, max(0, round(($current / $targetProfit) * 100))) : 0;
                    $totalMin      = max(1, $position->started_at->diffInMinutes($position->expires_at));
                    $elapsedMin    = $position->started_at->diffInMinutes(now());
                    $timePct       = min(100, round(($elapsedMin / $totalMin) * 100));
                    $remaining     = now()->diff($position->expires_at);
                @endphp

                <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">

                    {{-- Expert header --}}
                    <div class="flex items-center gap-[12px] mb-[14px]">
                        @if($position->expert && $position->expert->profile_picture)
                            <img src="{{ asset('storage/app/public/' . $position->expert->profile_picture) }}"
                                 class="w-[42px] h-[42px] rounded-full object-cover border border-[#2a2a2a] flex-shrink-0"
                                 alt="{{ $position->expert->name }}">
                        @else
                            <div class="w-[42px] h-[42px] rounded-full bg-[#1a1a1a] border border-[#1e1e1e] flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-user text-[#444]"></i>
                            </div>
                        @endif
                        <div class="flex-1 min-w-0">
                            <div class="font-medium text-[.92rem] text-white truncate">{{ $position->expert->name ?? 'Unknown Expert' }}</div>
                            <div class="text-[.72rem] text-[#444]">Started {{ $position->started_at->format('M d, Y') }}</div>
                        </div>
                        <span class="bg-[rgba(0,212,124,.1)] text-grn text-[.72rem] px-[10px] py-[3px] rounded-full flex-shrink-0">Active</span>
                    </div>

                    {{-- Stats --}}
                    <div class="grid grid-cols-2 gap-[9px] mb-[14px]">
                        <div class="bg-[#161616] rounded-[10px] p-[10px]">
                            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[4px]">Invested</div>
                            <div class="font-sora font-bold text-[.92rem] text-white">@money($position->invested_amount)</div>
                        </div>
                        <div class="bg-[#161616] rounded-[10px] p-[10px]">
                            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[4px]">Working Amount</div>
                            <div class="font-sora font-bold text-[.92rem] text-white">@money($workingAmount)</div>
                        </div>
                        <div class="bg-[#161616] rounded-[10px] p-[10px]">
                            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[4px]">Profit / Target</div>
                            <div class="flex items-baseline gap-[4px]">
                                <span class="font-sora font-bold text-[.92rem] text-grn">@money($current)</span>
                                <span class="text-[.72rem] text-[#444]">/ @money($targetProfit)</span>
                            </div>
                        </div>
                        <div class="bg-[#161616] rounded-[10px] p-[10px]">
                            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[4px]">Expires</div>
                            <div class="font-sora font-bold text-[.92rem] text-white">{{ $position->expires_at->format('M d, Y') }}</div>
                            <div class="text-[.68rem] text-[#444] mt-[2px]">
                                @if(now()->lt($position->expires_at))
                                    {{ $remaining->d > 0 ? $remaining->d.'d ' : '' }}{{ $remaining->h }}h {{ $remaining->i }}m left
                                @else
                                    Expiring
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Progress: profit vs target --}}
                    <div class="mb-[12px]">
                        <div class="flex items-center justify-between text-[.72rem] text-[#444] mb-[5px]">
                            <span>Profit Progress</span>
                            <span class="{{ $progressPct >= 100 ? 'text-grn' : 'text-[#aaa]' }}">{{ $progressPct }}%</span>
                        </div>
                        <div class="w-full bg-[#1a1a1a] rounded-full h-[5px] overflow-hidden">
                            <div class="bg-grn h-[5px] rounded-full transition-all" style="width: {{ $progressPct }}%"></div>
                        </div>
                    </div>

                    {{-- Progress: time --}}
                    <div class="mb-[14px]">
                        <div class="flex items-center justify-between text-[.72rem] text-[#444] mb-[5px]">
                            <span>Time Elapsed</span>
                            <span>{{ $timePct }}%</span>
                        </div>
                        <div class="w-full bg-[#1a1a1a] rounded-full h-[5px] overflow-hidden">
                            <div class="bg-blue2 h-[5px] rounded-full transition-all" style="width: {{ $timePct }}%"></div>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center gap-[9px]">
                        <a href="{{ route('copyTrading.position', $position->id) }}"
                           class="flex-1 py-[10px] rounded-[10px] bg-brand-blue hover:opacity-90 text-white text-[.82rem] font-medium text-center transition-opacity">
                            View Trades
                        </a>
                        <form id="stop-form-{{ $position->id }}" action="{{ route('copyTrading.stop', $position->id) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="button"
                                    class="stopCopyBtn w-full py-[10px] rounded-[10px] bg-[rgba(255,69,96,.1)] hover:bg-[rgba(255,69,96,.18)] text-red2 text-[.82rem] font-medium transition-colors border border-[rgba(255,69,96,.2)]"
                                    data-id="{{ $position->id }}"
                                    data-penalty="{{ $position->expert->early_stop_penalty ?? 0 }}">
                                Stop Copying
                            </button>
                        </form>
                    </div>

                    {{-- Recent trades (last 3) --}}
                    @if($position->simulatedTrades && $position->simulatedTrades->count() > 0)
                        <div class="mt-[14px] pt-[12px] border-t border-[#1e1e1e]">
                            <div class="text-[.72rem] text-[#444] uppercase tracking-[.07em] mb-[8px]">Recent Trades</div>
                            <div class="grid grid-cols-1 gap-[5px]">
                                @foreach($position->simulatedTrades->take(3) as $trade)
                                    <div class="flex items-center justify-between bg-[#161616] rounded-[8px] px-[10px] py-[7px]">
                                        <div class="flex items-center gap-[8px]">
                                            <span class="text-[.7rem] font-bold px-[6px] py-[2px] rounded-[5px] {{ $trade->action === 'buy' ? 'bg-[rgba(0,212,124,.1)] text-grn' : 'bg-[rgba(255,69,96,.1)] text-red2' }}">
                                                {{ strtoupper($trade->action) }}
                                            </span>
                                            <span class="text-[.78rem] text-[#aaa]">{{ $trade->asset_name }}</span>
                                        </div>
                                        <div class="flex items-center gap-[10px]">
                                            <span class="font-sora font-bold text-[.78rem] {{ $trade->profit_loss >= 0 ? 'text-grn' : 'text-red2' }}">
                                                {{ $trade->profit_loss >= 0 ? '+' : '' }}@money($trade->profit_loss)
                                            </span>
                                            <span class="font-bold text-[.68rem] {{ $trade->result === 'WIN' ? 'text-grn' : 'text-red2' }}">{{ $trade->result }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                </div>
            @endforeach
        </div>

    @else
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[40px] text-center">
            <i class="fa-solid fa-circle-play text-[#2a2a2a] text-[2.5rem] mb-[14px] block"></i>
            <p class="text-[#aaa] text-[.88rem] mb-[14px]">You have no active copy sessions.</p>
            <a href="{{ route('copyTrading') }}"
               class="inline-flex items-center gap-[7px] bg-[rgba(74,108,247,.12)] border border-[rgba(74,108,247,.2)] text-blue2 text-[.82rem] font-medium px-[18px] py-[10px] rounded-[10px] hover:bg-[rgba(74,108,247,.2)] transition-colors">
                <i class="fa-solid fa-users text-[.75rem]"></i>
                Browse Experts
            </a>
        </div>
    @endif

</div>{{-- /.inner-page --}}

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
<script>
document.querySelectorAll('.stopCopyBtn').forEach(function(button) {
    button.addEventListener('click', function() {
        var id      = this.dataset.id;
        var penalty = parseFloat(this.dataset.penalty || 0);
        var msg     = penalty > 0
            ? 'An early stop penalty of ' + penalty + '% will be deducted from your balance. Continue?'
            : 'Your invested amount plus accumulated profit will be credited to your balance.';
        Swal.fire({
            title: 'Stop Copying?',
            text: msg,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#4a6cf7',
            cancelButtonColor: '#1a1a1a',
            confirmButtonText: 'Yes, Stop',
            cancelButtonText: 'Cancel',
            background: '#0d0d0d',
            color: '#fff'
        }).then(function(result) {
            if (result.isConfirmed) document.getElementById('stop-form-' + id).submit();
        });
    });
});
</script>
@endpush
