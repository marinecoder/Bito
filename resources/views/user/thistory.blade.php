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
    @include('user.partials.page-header', ['title' => 'Transaction History', 'subtitle' => 'View all your trade transaction records'])

    {{-- History Table --}}
    <div class="rounded-[13px] bg-[#111] border border-[#1e1e1e] overflow-hidden">
        <div class="px-[15px] py-3 border-b border-[#1e1e1e] flex items-center gap-2">
            <i class="fa-solid fa-clock-rotate-left text-[.85rem] text-blue2"></i>
            <h3 class="text-[.88rem] font-medium text-white">Trading History</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-[.88rem]">
                <thead>
                    <tr class="border-b border-[#1e1e1e]">
                        <th class="px-[15px] py-3 text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em]">Asset</th>
                        <th class="px-[15px] py-3 text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em]">Amount</th>
                        <th class="px-[15px] py-3 text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em]">Type</th>
                        <th class="px-[15px] py-3 text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em]">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1e1e1e]">
                    @forelse ($t_history as $history)
                        <tr class="hover:bg-[rgba(255,255,255,.025)] transition-colors">
                            <td class="px-[15px] py-3.5 text-white font-medium">{{ $history->plan }}</td>
                            <td class="px-[15px] py-3.5 text-white">@money($history->amount)</td>
                            <td class="px-[15px] py-3.5">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[.72rem] font-medium
                                    @if(in_array(strtolower($history->type), ['profit','win'])) bg-[rgba(0,212,124,.1)] text-grn
                                    @elseif(strtolower($history->type) === 'lose' || strtolower($history->type) === 'loss') bg-[rgba(255,69,96,.1)] text-red2
                                    @else bg-[#1a1a1a] text-[#aaa] @endif">
                                    {{ $history->type }}
                                </span>
                            </td>
                            <td class="px-[15px] py-3.5 text-[#555] text-[.72rem]">{{ \Carbon\Carbon::parse($history->created_at)->toDayDateTimeString() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-[15px] py-8 text-center text-[#555] text-[.82rem]">
                                <i class="fa-solid fa-folder-open block text-2xl mb-2 text-[#333]"></i>
                                No trading history yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($t_history, 'links'))
            <div class="px-[15px] py-3 border-t border-[#1e1e1e]">
                {{ $t_history->onEachSide(1)->links('vendor.pagination.trw') }}
            </div>
        @endif
    </div>

@endsection
