@extends('layouts.dash1')
@section('title', $title)
@section('content')

    <x-danger-alert />
    <x-success-alert />

    @include('user.partials.ticker-tape')
    @include('user.partials.quick-nav')

    <div class="inner-page">

        {{-- Header --}}
        <div class="inner-hdr">
            <div class="inner-back" onclick="history.back()"><i class="fa-solid fa-chevron-left"></i></div>
            <div class="inner-title">Trading Signals</div>
        </div>

        {{-- Sub-nav pills --}}
        <div class="flex items-center gap-[7px] mb-5 overflow-x-auto" style="scrollbar-width:none">
            <a href="{{ route('user.signal.plans') }}" class="px-[13px] py-[6px] rounded-[20px] text-[.75rem] font-medium bg-[#111] border border-[#1e1e1e] text-[#444] hover:border-[#2a2a2a] hover:text-[#aaa] whitespace-nowrap flex-shrink-0 no-underline transition-all">Signal Plans</a>
            <a href="{{ route('user.signal.subscriptions') }}" class="px-[13px] py-[6px] rounded-[20px] text-[.75rem] font-medium bg-[#111] border border-[#1e1e1e] text-[#444] hover:border-[#2a2a2a] hover:text-[#aaa] whitespace-nowrap flex-shrink-0 no-underline transition-all">My Plans</a>
        </div>

        {{-- Signals Table --}}
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
            @if($signals->isEmpty())
                <div class="p-8 text-center flex flex-col items-center gap-3">
                    <div class="w-[52px] h-[52px] rounded-[14px] bg-[#1a1a1a] flex items-center justify-center text-[#333] text-[1.3rem]"><i class="fa-solid fa-signal-bars-slash"></i></div>
                    <p class="text-[#555] text-[.85rem]">No signals available at the moment.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-[#1e1e1e]">
                                <th class="px-5 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">#</th>
                                <th class="px-5 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Signal</th>
                                <th class="px-5 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Entry Price</th>
                                <th class="px-5 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Take Profit</th>
                                <th class="px-5 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Stop Loss</th>
                                <th class="px-5 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Leverage</th>
                                <th class="px-5 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Status</th>
                                <th class="px-5 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#161616]">
                            @foreach($signals as $key => $signal)
                                <tr class="hover:bg-[#161616] transition-colors">
                                    <td class="px-5 py-3 text-[#555] text-[.82rem]">{{ $key + 1 }}</td>
                                    <td class="px-5 py-3 font-medium text-white text-[.88rem]">{{ $signal->name }}</td>
                                    <td class="px-5 py-3 text-white font-sora text-[.82rem]">@money($signal->entry_price)</td>
                                    <td class="px-5 py-3 text-grn font-sora text-[.82rem]">@money($signal->take_profit)</td>
                                    <td class="px-5 py-3 text-red2 font-sora text-[.82rem]">@money($signal->stop_loss)</td>
                                    <td class="px-5 py-3 text-blue2 font-sora text-[.82rem]">{{ $signal->leverage }}x</td>
                                    <td class="px-5 py-3">
                                        @if(strtolower($signal->status) == 'active')
                                            <span class="px-[9px] py-[3px] text-[.68rem] font-medium rounded-full bg-grn/10 text-grn">{{ $signal->status }}</span>
                                        @elseif(strtolower($signal->status) == 'closed')
                                            <span class="px-[9px] py-[3px] text-[.68rem] font-medium rounded-full bg-[#555]/10 text-[#555]">{{ $signal->status }}</span>
                                        @else
                                            <span class="px-[9px] py-[3px] text-[.68rem] font-medium rounded-full bg-ylw/10 text-ylw">{{ $signal->status }}</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3 text-[#555] text-[.72rem]">{{ \Carbon\Carbon::parse($signal->updated_at)->toDayDateTimeString() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

    </div>

@endsection
