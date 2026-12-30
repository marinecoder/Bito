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
            <div class="inner-title">My Signal Plans</div>
        </div>

        {{-- Sub-nav pills --}}
        <div class="flex items-center gap-[7px] mb-5 overflow-x-auto" style="scrollbar-width:none">
            <a href="{{ route('user.signal.plans') }}" class="px-[13px] py-[6px] rounded-[20px] text-[.75rem] font-medium bg-[#111] border border-[#1e1e1e] text-[#444] hover:border-[#2a2a2a] hover:text-[#aaa] whitespace-nowrap flex-shrink-0 no-underline transition-all">Browse Plans</a>
            <a href="{{ route('user.signal.index') }}" class="px-[13px] py-[6px] rounded-[20px] text-[.75rem] font-medium bg-[#111] border border-[#1e1e1e] text-[#444] hover:border-[#2a2a2a] hover:text-[#aaa] whitespace-nowrap flex-shrink-0 no-underline transition-all">Live Signals</a>
        </div>

        {{-- Subscriptions Table --}}
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
            @if($subscriptions->isEmpty())
                <div class="p-8 text-center flex flex-col items-center gap-3">
                    <div class="w-[52px] h-[52px] rounded-[14px] bg-[#1a1a1a] flex items-center justify-center text-[#333] text-[1.3rem]"><i class="fa-solid fa-file-circle-xmark"></i></div>
                    <p class="text-[#555] text-[.85rem]">You have no active subscriptions.</p>
                    <a href="{{ route('user.signal.plans') }}" class="px-[14px] py-[9px] rounded-[10px] bg-[#4a6cf7] hover:opacity-[.88] text-white text-[.82rem] font-medium no-underline transition-all">Browse Plans</a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-[#1e1e1e]">
                                <th class="px-5 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">#</th>
                                <th class="px-5 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Plan</th>
                                <th class="px-5 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Price</th>
                                <th class="px-5 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Status</th>
                                <th class="px-5 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Expires</th>
                                <th class="px-5 py-3 text-left text-[.68rem] font-medium text-[#444] uppercase tracking-[.07em]">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#161616]">
                            @foreach($subscriptions as $key => $subscription)
                                <tr class="hover:bg-[#161616] transition-colors">
                                    <td class="px-5 py-3 text-[#555] text-[.82rem]">{{ $key + 1 }}</td>
                                    <td class="px-5 py-3 font-medium text-white text-[.88rem]">{{ $subscription->plan->name }}</td>
                                    <td class="px-5 py-3 text-blue2 font-sora text-[.82rem]">@money($subscription->plan->price)</td>
                                    <td class="px-5 py-3">
                                        @if(\Carbon\Carbon::parse($subscription->expires_at)->gt(now()))
                                            <span class="px-[9px] py-[3px] text-[.68rem] font-medium rounded-full bg-grn/10 text-grn">Active</span>
                                        @else
                                            <span class="px-[9px] py-[3px] text-[.68rem] font-medium rounded-full bg-red2/10 text-red2">Expired</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3 text-[#555] text-[.72rem]">{{ \Carbon\Carbon::parse($subscription->expires_at)->toDayDateTimeString() }}</td>
                                    <td class="px-5 py-3">
                                        <form id="renew-form-{{ $subscription->id }}" action="{{ route('renewsignals', $subscription->id) }}" method="POST" class="inline">
                                            @csrf
                                            <div class="inline-flex items-center gap-1">
                                                <select name="payment_method" id="rpm-{{ $subscription->id }}" class="bg-[#181818] border border-[#2a2a2a] rounded-[8px] px-2 py-1 text-white text-[.72rem] focus:outline-none focus:border-[#4a6cf7]">
                                                    <option value="">Deposit</option>
                                                    @foreach($payment_methods ?? [] as $method)
                                                        <option value="{{ $method->id }}">{{ $method->name }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="button" onclick="confirmRenewal({{ $subscription->id }}, '{{ $subscription->plan->name }}', {{ $subscription->plan->price }})"
                                                        class="px-[10px] py-[6px] rounded-[8px] bg-[#4a6cf7] hover:opacity-[.88] text-white text-[.72rem] font-medium transition-all flex items-center gap-1">
                                                    <i class="fa-solid fa-sync text-[.65rem]"></i> Renew
                                                </button>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

    </div>

@endsection

@push('scripts')
<script>
    function confirmRenewal(subscriptionId, planName, price) {
        const rpmSelect = document.getElementById('rpm-' + subscriptionId);
        const selectedMethodText = rpmSelect && rpmSelect.options[rpmSelect.selectedIndex] ? rpmSelect.options[rpmSelect.selectedIndex].text : '';

        Swal.fire({
            title: 'Renew via Fresh Deposit',
            html: 'Renew <b>' + planName + '</b> for <b>{{ $settings->currency }}' + price.toLocaleString() + '</b> via fresh deposit?' +
                  (selectedMethodText && selectedMethodText !== 'Deposit' ? '<br><span style="font-size:0.8rem;color:#aaa">Payment Method: ' + selectedMethodText + '</span>' : ''),
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#4a6cf7',
            cancelButtonColor: '#161616',
            confirmButtonText: 'Proceed to Deposit',
            cancelButtonText: 'Cancel',
            background: '#111',
            color: '#fff'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('renew-form-' + subscriptionId).submit();
            }
        });
    }
</script>
@endpush
