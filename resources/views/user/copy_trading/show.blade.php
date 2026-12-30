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
        <div class="inner-title">Expert Profile</div>
    </div>

    {{-- Expert Profile Card --}}
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
        <div class="flex items-start gap-[14px]">
            {{-- Avatar --}}
            <div class="relative flex-shrink-0">
                @if($expert->profile_picture)
                    <img src="{{ asset('storage/app/public/' . $expert->profile_picture) }}"
                         alt="{{ $expert->name }}"
                         class="w-[60px] h-[60px] rounded-[12px] object-cover border border-[#2a2a2a]">
                @else
                    <div class="w-[60px] h-[60px] rounded-[12px] bg-[#1a1a1a] border border-[#1e1e1e] flex items-center justify-center">
                        <i class="fa-solid fa-user-circle text-[#444] text-[1.8rem]"></i>
                    </div>
                @endif
                <span class="absolute -bottom-[3px] -right-[3px] w-[12px] h-[12px] bg-acc rounded-full border-2 border-[#111]"></span>
            </div>

            {{-- Info --}}
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-[8px] flex-wrap">
                    <h2 class="font-medium text-[1.05rem] text-white">{{ $expert->name }}</h2>
                    <span class="bg-[rgba(74,108,247,.1)] text-blue2 text-[.68rem] font-medium px-[7px] py-[2px] rounded-[5px]">{{ $expert->area_of_expertise }}</span>
                </div>
                @if($expert->bio)
                    <p class="text-[.78rem] text-[#aaa] leading-relaxed mt-[5px] line-clamp-2">{{ $expert->bio }}</p>
                @endif
                <div class="flex items-center gap-[14px] mt-[8px] text-[.72rem] text-[#444]">
                    <span><i class="fa-solid fa-users mr-[4px]"></i>{{ number_format($expert->followers_count) }} followers</span>
                    <span><i class="fa-solid fa-clock mr-[4px]"></i>{{ $expert->duration_days }}-day plan</span>
                    <span><i class="fa-solid fa-chart-bar mr-[4px]"></i>{{ number_format($expert->win_rate ?? 0) }}% win rate</span>
                </div>
            </div>

            {{-- Headline Stat --}}
            <div class="text-right flex-shrink-0">
                <div class="font-sora font-bold text-[1.4rem] text-grn">{{ number_format($expert->daily_roi, 2) }}%</div>
                <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em]">daily ROI</div>
            </div>
        </div>
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-3 gap-[9px] mb-[9px]">
        @if($expert->profit_percentage > 0)
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[12px] text-center">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[5px]">Target Profit</div>
            <div class="font-sora font-bold text-[1.05rem] text-grn">{{ number_format($expert->profit_percentage, 2) }}%</div>
        </div>
        @else
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[12px] text-center">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[5px]">Daily ROI</div>
            <div class="font-sora font-bold text-[1.05rem] text-grn">{{ number_format($expert->daily_roi, 2) }}%</div>
        </div>
        @endif
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[12px] text-center">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[5px]">Duration</div>
            @php $dh = $expert->getDurationInHours(); @endphp
            <div class="font-sora font-bold text-[1.05rem] text-white">{{ $dh >= 24 ? round($dh/24).'d' : $dh.'h' }}</div>
        </div>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[12px] text-center">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[5px]">Total ROI</div>
            <div class="font-sora font-bold text-[1.05rem] text-grn">{{ number_format($expert->total_roi, 2) }}%</div>
        </div>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[12px] text-center">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[5px]">Min Capital</div>
            <div class="font-sora font-bold text-[1.05rem] text-blue2">@money($expert->min_startup_capital)</div>
        </div>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[12px] text-center">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[5px]">Entry Fee</div>
            <div class="font-sora font-bold text-[1.05rem] {{ $expert->fee_percentage > 0 ? 'text-[#f5c542]' : 'text-[#444]' }}">
                {{ $expert->fee_percentage > 0 ? number_format($expert->fee_percentage, 1).'%' : 'None' }}
            </div>
        </div>
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[12px] text-center">
            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[5px]">Win Rate</div>
            <div class="font-sora font-bold text-[1.05rem] text-white">{{ number_format($expert->win_rate ?? 0) }}%</div>
        </div>
    </div>
    @if($expert->early_stop_penalty > 0)
    <div class="bg-[rgba(255,69,96,.04)] border border-[rgba(255,69,96,.12)] rounded-[9px] p-[10px] mb-[9px]">
        <p class="text-[.74rem] text-[#777] leading-[1.55]">
            <i class="fa-solid fa-triangle-exclamation text-red2 mr-[5px]"></i>
            Early stop penalty: <span class="text-red2 font-medium">{{ number_format($expert->early_stop_penalty, 1) }}%</span> of your balance will be deducted if you stop before expiry.
        </p>
    </div>
    @endif

    {{-- Copy Form or Active Position --}}
    @if($activePosition)
        <div class="bg-[#111] border border-[rgba(74,108,247,.3)] rounded-[13px] p-[15px] mb-[9px]">
            <div class="flex items-center gap-[8px] mb-[14px]">
                <span class="bg-[rgba(0,212,124,.1)] text-grn text-[.72rem] px-[10px] py-[3px] rounded-full">Active</span>
                <h3 class="font-medium text-[.95rem] text-white">Your Active Position</h3>
            </div>
            <div class="grid grid-cols-2 gap-[9px] mb-[14px]">
                <div class="bg-[#161616] rounded-[10px] p-[10px]">
                    <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[4px]">Invested</div>
                    <div class="font-sora font-bold text-[.95rem] text-white">@money($activePosition->invested_amount)</div>
                </div>
                <div class="bg-[#161616] rounded-[10px] p-[10px]">
                    <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[4px]">Profit</div>
                    <div class="font-sora font-bold text-[.95rem] text-grn">@money($activePosition->accumulated_profit)</div>
                </div>
                <div class="bg-[#161616] rounded-[10px] p-[10px]">
                    <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[4px]">ROI Locked</div>
                    <div class="font-sora font-bold text-[.95rem] text-grn">{{ number_format($activePosition->daily_roi_snapshot, 2) }}%</div>
                </div>
                <div class="bg-[#161616] rounded-[10px] p-[10px]">
                    <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[4px]">Expires</div>
                    <div class="font-sora font-bold text-[.95rem] text-white">{{ $activePosition->expires_at->format('M d, Y') }}</div>
                </div>
            </div>
            <div class="flex items-center gap-[9px]">
                <a href="{{ route('copyTrading.position', $activePosition->id) }}"
                   class="flex-1 py-[12px] rounded-[12px] bg-brand-blue hover:opacity-90 text-white text-[.88rem] font-medium text-center transition-opacity">
                    View Position
                </a>
                <form id="stop-expert-form" action="{{ route('copyTrading.stop', $activePosition->id) }}" method="POST" class="flex-1">
                    @csrf
                    <button type="button" id="stopExpertBtn"
                            class="w-full py-[12px] rounded-[12px] bg-[rgba(255,69,96,.1)] hover:bg-[rgba(255,69,96,.18)] text-red2 text-[.88rem] font-medium transition-colors border border-[rgba(255,69,96,.2)]">
                        Stop Copying
                    </button>
                </form>
            </div>
        </div>
    @else
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]" x-data="{ amount: '' }">
            <h3 class="font-medium text-[.95rem] text-white mb-[14px]">Start Copying {{ $expert->name }}</h3>
            <form action="{{ route('copyTrading.start', $expert->id) }}" method="POST">
                @csrf
                {{-- Amount input --}}
                <div class="bg-[#0d0d0d] border border-[#1e1e1e] rounded-[14px] p-[15px] mb-[12px] focus-within:border-[rgba(74,108,247,.4)] transition-colors">
                    <div class="text-[.72rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Investment Amount (@userCurrencyCode)</div>
                    <input type="number" name="invested_amount" x-model="amount" step="0.01"
                           min="{{ round(Auth::user()->convertToUserCurrency($expert->min_startup_capital), 2) }}"
                           @if($expert->max_capital) max="{{ round(Auth::user()->convertToUserCurrency($expert->max_capital), 2) }}" @endif
                           class="w-full bg-transparent text-white font-sora text-[1.6rem] font-[300] placeholder-[#333] outline-none"
                           placeholder="0.00" required>
                    @error('invested_amount')
                        <p class="text-red2 text-[.72rem] mt-[5px]">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Min capital note --}}
                <div class="bg-[rgba(245,197,66,.04)] border border-[rgba(245,197,66,.12)] rounded-[9px] p-[10px] mb-[12px]">
                    <p class="text-[.74rem] text-[#777] leading-[1.55]">
                        <i class="fa-solid fa-triangle-exclamation text-[#f5c542] mr-[5px]"></i>
                        Min: {{ \App\Helpers\CurrencyHelper::formatForUser($expert->min_startup_capital) }}
                        @if($expert->max_capital) &nbsp;&mdash;&nbsp; Max: {{ \App\Helpers\CurrencyHelper::formatForUser($expert->max_capital) }}@endif
                    </p>
                </div>

                {{-- Estimated daily profit --}}
                <div class="bg-[#111] border border-[#1e1e1e] rounded-[12px] overflow-hidden mb-[14px]">
                    @if($expert->fee_percentage > 0)
                    <div class="flex items-center justify-between px-[14px] py-[12px] border-b border-[#161616]">
                        <span class="text-[.81rem] text-[#444]">Entry Fee ({{ number_format($expert->fee_percentage, 1) }}%)</span>
                        <span class="text-[.81rem] font-medium text-[#f5c542]"
                              x-text="'@userCurrency' + (amount ? (parseFloat(amount) * {{ $expert->fee_percentage }} / 100).toFixed(2) : '0.00')"></span>
                    </div>
                    <div class="flex items-center justify-between px-[14px] py-[12px] border-b border-[#161616]">
                        <span class="text-[.81rem] text-[#444]">Working Amount</span>
                        <span class="text-[.81rem] font-medium text-white"
                              x-text="'@userCurrency' + (amount ? (parseFloat(amount) * (1 - {{ $expert->fee_percentage }} / 100)).toFixed(2) : '0.00')"></span>
                    </div>
                    @endif
                    @if($expert->profit_percentage > 0)
                    <div class="flex items-center justify-between px-[14px] py-[12px] border-b border-[#161616]">
                        <span class="text-[.81rem] text-[#444]">Target Profit ({{ number_format($expert->profit_percentage, 1) }}%)</span>
                        <span class="text-[.81rem] font-medium text-grn"
                              x-text="'@userCurrency' + (amount ? ((parseFloat(amount) * (1 - {{ $expert->fee_percentage }} / 100)) * {{ $expert->profit_percentage }} / 100).toFixed(2) : '0.00')"></span>
                    </div>
                    @else
                    <div class="flex items-center justify-between px-[14px] py-[12px] border-b border-[#161616]">
                        <span class="text-[.81rem] text-[#444]">Estimated Daily Profit</span>
                        <span class="text-[.81rem] font-medium text-grn"
                              x-text="'@userCurrency' + (amount ? (parseFloat(amount) * {{ $expert->daily_roi }} / 100).toFixed(2) : '0.00')"></span>
                    </div>
                    @endif
                    <div class="flex items-center justify-between px-[14px] py-[12px]">
                        <span class="text-[.81rem] text-[#444]">Plan Duration</span>
                        @php $dh = $expert->getDurationInHours(); @endphp
                        <span class="text-[.81rem] font-medium text-white">{{ $dh >= 24 ? round($dh/24).' days' : $dh.' hours' }}</span>
                    </div>
                </div>

                <button type="submit"
                        class="w-full py-[14px] rounded-[12px] bg-brand-blue hover:opacity-90 text-white text-[.95rem] font-medium transition-opacity">
                    Start Copying &mdash; {{ $dh >= 24 ? round($dh/24).' Day' : $dh.'h' }} Plan
                </button>
            </form>
        </div>
    @endif

    {{-- Recent Simulated Trades --}}
    @if($recentTrades->count() > 0)
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
            <div class="px-[15px] py-[13px] border-b border-[#1e1e1e]">
                <h3 class="font-medium text-[.95rem] text-white">Recent Simulated Trades</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-[.82rem]">
                    <thead>
                        <tr class="text-[#444] text-[.72rem] border-b border-[#1e1e1e]">
                            <th class="text-left px-[15px] py-[10px] font-medium uppercase tracking-[.05em]">Asset</th>
                            <th class="text-left px-[15px] py-[10px] font-medium uppercase tracking-[.05em]">Action</th>
                            <th class="text-right px-[15px] py-[10px] font-medium uppercase tracking-[.05em]">Entry</th>
                            <th class="text-right px-[15px] py-[10px] font-medium uppercase tracking-[.05em]">Exit</th>
                            <th class="text-right px-[15px] py-[10px] font-medium uppercase tracking-[.05em]">P/L</th>
                            <th class="text-left px-[15px] py-[10px] font-medium uppercase tracking-[.05em]">Result</th>
                            <th class="text-left px-[15px] py-[10px] font-medium uppercase tracking-[.05em]">Time</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#0d0d0d]">
                        @foreach($recentTrades as $trade)
                            <tr class="text-[#aaa] hover:bg-[#161616] transition-colors">
                                <td class="px-[15px] py-[11px] font-medium text-white">{{ $trade->asset_name }}</td>
                                <td class="px-[15px] py-[11px]">
                                    <span class="text-[.72rem] font-bold px-[7px] py-[3px] rounded-[6px] {{ $trade->action === 'buy' ? 'bg-[rgba(0,212,124,.1)] text-grn' : 'bg-[rgba(255,69,96,.1)] text-red2' }}">
                                        {{ strtoupper($trade->action) }}
                                    </span>
                                </td>
                                <td class="px-[15px] py-[11px] text-right font-sora text-[.78rem]">@money($trade->entry_price)</td>
                                <td class="px-[15px] py-[11px] text-right font-sora text-[.78rem]">@money($trade->exit_price)</td>
                                <td class="px-[15px] py-[11px] text-right font-sora font-bold text-[.82rem] {{ $trade->profit_loss >= 0 ? 'text-grn' : 'text-red2' }}">
                                    {{ $trade->profit_loss >= 0 ? '+' : '' }}@money($trade->profit_loss)
                                </td>
                                <td class="px-[15px] py-[11px]">
                                    <span class="font-bold text-[.72rem] {{ $trade->result === 'WIN' ? 'text-grn' : 'text-red2' }}">{{ $trade->result }}</span>
                                </td>
                                <td class="px-[15px] py-[11px] text-[#444] text-[.72rem]">{{ $trade->executed_at->diffForHumans() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

</div>{{-- /.inner-page --}}

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
<script>
var stopBtn = document.getElementById('stopExpertBtn');
if (stopBtn) {
    stopBtn.addEventListener('click', function() {
        var penalty = {{ $expert->early_stop_penalty ?? 0 }};
        var msg = penalty > 0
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
            if (result.isConfirmed) document.getElementById('stop-expert-form').submit();
        });
    });
}
</script>
@endpush
