@extends('layouts.dash1')
@section('title', $title)
@section('content')

    <x-danger-alert />
    <x-success-alert />

    {{-- Ticker Tape --}}
    @include('user.partials.ticker-tape')

    {{-- Quick Nav --}}
    @include('user.partials.quick-nav')

    {{-- Page Header --}}
    <div class="flex items-center gap-[12px] mb-[22px]">
        <a href="{{ route('assetbalance') }}" class="inner-back"><i class="fa-solid fa-chevron-left"></i></a>
        <div>
            <div class="inner-title">Swap History</div>
            <p class="text-[.82rem] text-[#555] mt-[2px]">Your crypto swap transaction history</p>
        </div>
    </div>

    {{-- Transactions Table --}}
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-[#1e1e1e]">
                        <th class="px-[15px] py-[11px] text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Source</th>
                        <th class="px-[15px] py-[11px] text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Destination</th>
                        <th class="px-[15px] py-[11px] text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Amount (src)</th>
                        <th class="px-[15px] py-[11px] text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Quantity (dest)</th>
                        <th class="px-[15px] py-[11px] text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1e1e1e]">
                    @forelse($transactions as $tran)
                        <tr class="hover:bg-[#161616] transition-colors">
                            <td class="px-[15px] py-[11px] font-medium text-white">{{ $tran->source }}</td>
                            <td class="px-[15px] py-[11px] text-white">{{ $tran->dest }}</td>
                            <td class="px-[15px] py-[11px] text-white">{{ rtrim(rtrim(number_format((float) $tran->amount, 6, '.', ','), '0'), '.') }}</td>
                            <td class="px-[15px] py-[11px] text-white">{{ rtrim(rtrim(number_format((float) $tran->quantity, 6, '.', ''), '0'), '.') }}</td>
                            <td class="px-[15px] py-[11px] text-[#555] text-[.75rem]">{{ \Carbon\Carbon::parse($tran->created_at)->toDayDateTimeString() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-[15px] py-[32px] text-center text-[#444] text-[.84rem]">No record available</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-[15px] py-[11px] border-t border-[#1e1e1e]">{{ $transactions->links() }}</div>
    </div>

@endsection
