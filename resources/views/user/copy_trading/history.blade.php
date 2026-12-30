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
        <div class="inner-title">Copy Trade History</div>
    </div>

    @if($sessions->count() > 0)
        <div class="grid grid-cols-1 gap-[9px]">
            @foreach($sessions as $position)
                @php
                    $payout = $position->totalPayout();
                    $profit = $payout - $position->invested_amount;
                    $statusClass = match($position->status) {
                        'completed' => 'bg-[rgba(74,108,247,.1)] text-blue2',
                        'stopped'   => 'bg-[rgba(255,69,96,.1)] text-red2',
                        'settled'   => 'bg-[rgba(245,197,66,.1)] text-[#f5c542]',
                        default     => 'bg-[#1a1a1a] text-[#444]',
                    };
                @endphp

                <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">

                    {{-- Expert + status --}}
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
                            <div class="text-[.72rem] text-[#444]">{{ $position->started_at->format('M d, Y') }} &ndash; {{ $position->expires_at->format('M d, Y') }}</div>
                        </div>
                        <span class="text-[.72rem] px-[10px] py-[3px] rounded-full flex-shrink-0 {{ $statusClass }}">{{ ucfirst($position->status) }}</span>
                    </div>

                    {{-- Financials --}}
                    <div class="grid grid-cols-3 gap-[9px] mb-[12px]">
                        <div class="bg-[#161616] rounded-[10px] p-[10px]">
                            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[4px]">Invested</div>
                            <div class="font-sora font-bold text-[.88rem] text-white">@money($position->invested_amount)</div>
                        </div>
                        <div class="bg-[#161616] rounded-[10px] p-[10px]">
                            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[4px]">Profit</div>
                            <div class="font-sora font-bold text-[.88rem] {{ $profit >= 0 ? 'text-grn' : 'text-red2' }}">
                                {{ $profit >= 0 ? '+' : '' }}@money($profit)
                            </div>
                        </div>
                        <div class="bg-[#161616] rounded-[10px] p-[10px]">
                            <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[4px]">Payout</div>
                            <div class="font-sora font-bold text-[.88rem] text-blue2">@money($payout)</div>
                        </div>
                    </div>

                    {{-- Settled info --}}
                    @if($position->settled_at)
                        <div class="flex items-center justify-between text-[.74rem] text-[#444] border-t border-[#1e1e1e] pt-[10px]">
                            <span>
                                <i class="fa-solid fa-check-circle text-grn mr-[4px]"></i>
                                Settled {{ $position->settled_at->format('M d, Y \a\t H:i') }}
                            </span>
                            @if($position->settled_by)
                                <span class="text-[#333]">by {{ $position->settled_by }}</span>
                            @endif
                        </div>
                    @elseif($position->status === 'stopped')
                        <div class="flex items-center text-[.74rem] text-[#444] border-t border-[#1e1e1e] pt-[10px]">
                            <i class="fa-solid fa-stop-circle text-red2 mr-[4px]"></i>
                            Stopped manually on {{ $position->updated_at->format('M d, Y') }}
                        </div>
                    @endif

                    {{-- Link to position detail if available --}}
                    <div class="mt-[12px]">
                        <a href="{{ route('copyTrading.position', $position->id) }}"
                           class="flex items-center justify-center gap-[6px] py-[9px] rounded-[10px] bg-[rgba(74,108,247,.06)] border border-[rgba(74,108,247,.15)] text-blue2 text-[.78rem] font-medium hover:bg-[rgba(74,108,247,.12)] transition-colors">
                            <i class="fa-solid fa-chart-line text-[.72rem]"></i>
                            View Trade History
                        </a>
                    </div>

                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-[18px]">{{ $sessions->links() }}</div>

    @else
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[40px] text-center">
            <i class="fa-solid fa-clock-rotate-left text-[#2a2a2a] text-[2.5rem] mb-[14px] block"></i>
            <p class="text-[#aaa] text-[.88rem] mb-[14px]">No past copy trade sessions found.</p>
            <a href="{{ route('copyTrading') }}"
               class="inline-flex items-center gap-[7px] bg-[rgba(74,108,247,.12)] border border-[rgba(74,108,247,.2)] text-blue2 text-[.82rem] font-medium px-[18px] py-[10px] rounded-[10px] hover:bg-[rgba(74,108,247,.2)] transition-colors">
                <i class="fa-solid fa-users text-[.75rem]"></i>
                Browse Experts
            </a>
        </div>
    @endif

</div>{{-- /.inner-page --}}

@endsection
