@extends('layouts.dash1')
@section('title', $title)
@section('content')

    <x-danger-alert />
    <x-success-alert />

    {{-- Ticker + Quick Nav --}}
    @include('user.partials.ticker-tape')
    @include('user.partials.quick-nav')

    @include('user.partials.page-header', ['title' => 'Transactions', 'subtitle' => 'View your deposit, withdrawal, and other transaction history'])

    {{-- Tabbed Transaction Card --}}
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden"
         x-data="{
            tab: (new URLSearchParams(window.location.search)).has('others') ? 'others'
                 : (window.location.hash || '').replace('#','') || 'deposits',
            switchTab(t) { this.tab = t; history.replaceState(null, '', '#' + t); }
         }">
        {{-- Card Header --}}
        <div class="px-[15px] py-3 border-b border-[#1e1e1e] flex items-center gap-2">
            <i class="fa-solid fa-receipt text-[.85rem] text-blue2"></i>
            <h3 class="text-[.88rem] font-medium text-white">Account Transactions</h3>
        </div>

        {{-- Tab Headers --}}
        <div class="flex border-b border-[#1e1e1e] bg-black">
            <button @click="switchTab('deposits')"
                    :class="tab === 'deposits' ? 'text-white border-blue2' : 'text-[#444] border-transparent hover:text-[#aaa]'"
                    class="flex-1 px-4 py-[14px] text-[.88rem] font-medium border-b-2 transition-colors text-center">
                Deposits
            </button>
            <button @click="switchTab('withdrawals')"
                    :class="tab === 'withdrawals' ? 'text-white border-blue2' : 'text-[#444] border-transparent hover:text-[#aaa]'"
                    class="flex-1 px-4 py-[14px] text-[.88rem] font-medium border-b-2 transition-colors text-center">
                Withdrawals
            </button>
            <button @click="switchTab('others')"
                    :class="tab === 'others' ? 'text-white border-blue2' : 'text-[#444] border-transparent hover:text-[#aaa]'"
                    class="flex-1 px-4 py-[14px] text-[.88rem] font-medium border-b-2 transition-colors text-center">
                Others
            </button>
        </div>

        {{-- Deposits Tab --}}
        <div x-show="tab === 'deposits'" class="overflow-x-auto">
            <table class="w-full text-[.88rem]">
                <thead>
                    <tr class="border-b border-[#1e1e1e]">
                        <th class="text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em] px-[15px] py-3">Amount</th>
                        <th class="text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em] px-[15px] py-3">Payment Mode</th>
                        <th class="text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em] px-[15px] py-3">Status</th>
                        <th class="text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em] px-[15px] py-3">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1e1e1e]">
                    @forelse ($deposits as $deposit)
                    <tr class="hover:bg-[rgba(255,255,255,.025)] transition-colors">
                        <td class="px-[15px] py-3.5 text-white font-medium">@money(is_numeric($deposit->amount) ? $deposit->amount : floatval($deposit->amount))</td>
                        <td class="px-[15px] py-3.5 text-[#aaa]">{{ $deposit->payment_mode }}</td>
                        <td class="px-[15px] py-3.5">
                            @if ($deposit->status == 'Processed')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[.72rem] font-medium bg-[rgba(0,212,124,.1)] text-grn">{{ $deposit->status }}</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[.72rem] font-medium bg-[rgba(245,197,66,.06)] text-ylw">{{ $deposit->status }}</span>
                            @endif
                        </td>
                        <td class="px-[15px] py-3.5 text-[#555] text-[.72rem]">{{ \Carbon\Carbon::parse($deposit->created_at)->toDayDateTimeString() }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-[15px] py-8 text-center text-[#555]">No deposit records found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Withdrawals Tab --}}
        <div x-show="tab === 'withdrawals'" x-cloak class="overflow-x-auto">
            <table class="w-full text-[.88rem]">
                <thead>
                    <tr class="border-b border-[#1e1e1e]">
                        <th class="text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em] px-[15px] py-3">Amount</th>
                        <th class="text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em] px-[15px] py-3">With Charges</th>
                        <th class="text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em] px-[15px] py-3">Mode</th>
                        <th class="text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em] px-[15px] py-3">Status</th>
                        <th class="text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em] px-[15px] py-3">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1e1e1e]">
                    @forelse ($withdrawals as $withdrawal)
                    <tr class="hover:bg-[rgba(255,255,255,.025)] transition-colors">
                        <td class="px-[15px] py-3.5 text-white font-medium">@money($withdrawal->amount)</td>
                        <td class="px-[15px] py-3.5 text-[#aaa]">@money($withdrawal->to_deduct)</td>
                        <td class="px-[15px] py-3.5 text-[#aaa]">{{ $withdrawal->payment_mode }}</td>
                        <td class="px-[15px] py-3.5">
                            @if ($withdrawal->status == 'Processed')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[.72rem] font-medium bg-[rgba(0,212,124,.1)] text-grn">{{ $withdrawal->status }}</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[.72rem] font-medium bg-[rgba(245,197,66,.06)] text-ylw">{{ $withdrawal->status }}</span>
                            @endif
                        </td>
                        <td class="px-[15px] py-3.5 text-[#555] text-[.72rem]">{{ \Carbon\Carbon::parse($withdrawal->created_at)->toDayDateTimeString() }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-[15px] py-8 text-center text-[#555]">No withdrawal records found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Others Tab --}}
        <div x-show="tab === 'others'" x-cloak>
            <div class="overflow-x-auto">
            <table class="w-full text-[.88rem]">
                <thead>
                    <tr class="border-b border-[#1e1e1e]">
                        <th class="text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em] px-[15px] py-3">Amount</th>
                        <th class="text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em] px-[15px] py-3">Type</th>
                        <th class="text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em] px-[15px] py-3">Plan / Narration</th>
                        <th class="text-left text-[.72rem] font-medium text-[#444] uppercase tracking-[.07em] px-[15px] py-3">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1e1e1e]">
                    @forelse ($t_history as $history)
                    <tr class="hover:bg-[rgba(255,255,255,.025)] transition-colors">
                        <td class="px-[15px] py-3.5 text-white font-medium">@money($history->amount)</td>
                        <td class="px-[15px] py-3.5 text-[#aaa]">{{ $history->type }}</td>
                        <td class="px-[15px] py-3.5 text-[#aaa]">{{ $history->plan }}</td>
                        <td class="px-[15px] py-3.5 text-[#555] text-[.72rem]">{{ \Carbon\Carbon::parse($history->created_at)->toDayDateTimeString() }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-[15px] py-8 text-center text-[#555]">No other transactions found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            </div>
            @if(method_exists($t_history, 'links') && $t_history->hasPages())
                <div class="px-[15px] py-3 border-t border-[#1e1e1e]">
                    {{ $t_history->onEachSide(1)->links('vendor.pagination.trw') }}
                </div>
            @endif
        </div>
    </div>

@endsection
