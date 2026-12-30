@extends('layouts.dash1')
@section('title', $title)
@section('content')

<div class="inner-page">

  {{-- ── Header ── --}}
  <div class="inner-hdr">
    <div class="inner-back" onclick="history.back()"><i class="fa-solid fa-chevron-left"></i></div>
    <div class="inner-title">Deposit Funds</div>
  </div>

  {{-- ── Alerts ── --}}
  <x-danger-alert />
  <x-success-alert />
  <x-alert />

  {{-- ── Ticker tape ── --}}
  @include('user.partials.ticker-tape')

  {{-- ── Stats bar ── --}}
  <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] px-[15px] py-[14px] mb-[14px] flex items-center justify-between">
    <div>
      <div class="text-[#444] text-[.68rem] uppercase tracking-[.07em] mb-1 flex items-center gap-[5px]">
        <i class="fa-solid fa-circle-check text-grn"></i> Approved
      </div>
      <div class="font-sora font-bold text-[1.2rem] text-grn">@money($deposited ?? 0)</div>
    </div>
    <div class="text-center">
      <div class="text-[#444] text-[.68rem] uppercase tracking-[.07em] mb-1">
        <i class="fa-solid fa-clock text-ylw"></i> Pending
      </div>
      <div class="font-sora font-bold text-[1.2rem] text-ylw">@money($depositedPending ?? 0)</div>
    </div>
    <div class="text-right">
      <div class="text-[#444] text-[.68rem] uppercase tracking-[.07em] mb-1">Methods</div>
      <div class="font-sora font-bold text-[1.2rem]">{{ $dmethods->count() }}</div>
    </div>
  </div>

  {{-- ── Section label ── --}}
  <div class="text-[#444] text-[.7rem] uppercase tracking-[.08em] mb-3 flex items-center gap-2">
    <span>Select a payment method</span>
    <span class="flex-1 h-px bg-[#1e1e1e]"></span>
  </div>

  {{-- ── Deposit method cards ── --}}
  @forelse($dmethods as $method)
  <div x-data="{ open: false }" class="bg-[#111] border border-[#1e1e1e] rounded-[13px] mb-[9px] overflow-hidden transition-colors">

    {{-- Card header row --}}
    <div class="flex items-center gap-[14px] p-[15px] cursor-pointer" @click="open = !open">
      <div class="w-[44px] h-[44px] rounded-[12px] flex items-center justify-center text-[1.1rem] flex-shrink-0 bg-[#1a1a1a] overflow-hidden">
        @if($method->img_url)
          <img src="{{ asset($method->img_url) }}" alt="{{ $method->name }}" class="w-full h-full object-contain p-1" loading="lazy">
        @else
          <i class="fa-solid fa-wallet text-blue2"></i>
        @endif
      </div>
      <div class="flex-1 min-w-0">
        <div class="font-medium text-[.9rem]">{{ $method->name }}</div>
        <div class="text-[#444] text-[.72rem] mt-0.5">Tap to enter amount &amp; continue</div>
      </div>
      <div class="flex items-center gap-[10px] flex-shrink-0">
        <span class="text-[.67rem] px-[8px] py-[3px] rounded-[5px] bg-[rgba(0,212,124,.1)] text-grn border border-[rgba(0,212,124,.2)] font-medium">Active</span>
        <i class="fa-solid fa-chevron-down text-[#333] text-[.65rem] transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
      </div>
    </div>

    {{-- Inline amount form --}}
    <div x-show="open" x-transition.opacity class="border-t border-[#1e1e1e] p-[15px]">
      <form method="POST" action="{{ route('newdeposit') }}">
        @csrf
        <input type="hidden" name="payment_method" value="{{ $method->name }}">

        {{-- Amount input --}}
        <div class="bg-[#0d0d0d] border border-[#1e1e1e] rounded-[14px] px-[16px] py-[15px] mb-[10px] focus-within:border-[rgba(74,108,247,.4)] transition-colors">
          <div class="flex justify-between mb-[10px]">
            <span class="text-[#444] text-[.7rem] uppercase tracking-[.07em]">Amount</span>
            <span class="text-[#444] text-[.72rem]">Bal: <span class="text-blue2 font-medium">@money(Auth::user()->account_bal ?? 0)</span></span>
          </div>
          <div class="flex items-center gap-2">
            <span class="font-sora text-[1.6rem] font-light text-[#333]">@userCurrency</span>
            <input type="number" name="amount" step="0.01" min="1" placeholder="0.00" required
              id="amt-{{ $method->id }}"
              class="flex-1 bg-transparent border-none outline-none font-sora text-[1.6rem] font-light text-white min-w-0">
          </div>
        </div>

        {{-- Quick presets --}}
        <div class="flex gap-[6px] mb-[13px]">
          @php $userRate = \App\Helpers\CurrencyHelper::getUserRate(); @endphp
          @foreach([100, 250, 500, 1000] as $preset)
            @php $presetConverted = round($preset * $userRate, 2); @endphp
            <button type="button"
              onclick="document.getElementById('amt-{{ $method->id }}').value='{{ $presetConverted }}'"
              class="flex-1 py-[7px] bg-[#1a1a1a] border border-[#222] rounded-[8px] text-[#666] text-[.75rem] cursor-pointer hover:border-[#333] hover:text-[#ccc] transition-all">
              @money($preset)
            </button>
          @endforeach
        </div>

        <button type="submit"
          class="w-full py-[14px] rounded-[12px] border-none bg-[#4a6cf7] text-white font-medium text-[.9rem] cursor-pointer flex items-center justify-center gap-2 hover:opacity-90 transition-opacity">
          <i class="fa-solid fa-arrow-right"></i> Continue to Payment
        </button>
      </form>
    </div>

  </div>
  @empty
  <div class="text-center py-12 px-5 text-[#444]">
    <i class="fa-solid fa-money-bill-transfer text-[2rem] block mb-[10px] opacity-20"></i>
    <p class="text-[.84rem]">No deposit methods available right now.</p>
  </div>
  @endforelse

  {{-- ── Support / other methods notice ── --}}
  <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mt-[6px]">
    <div class="flex items-start gap-[9px] bg-[rgba(245,197,66,.04)] border border-[rgba(245,197,66,.12)] rounded-[9px] p-[10px] mb-[14px]">
      <i class="fa-solid fa-triangle-exclamation text-ylw text-[.8rem] flex-shrink-0 mt-0.5"></i>
      <span class="text-[.74rem] text-[#777] leading-[1.55]">
        Once payment is made, send your proof to
        <a href="mailto:{{ $settings->contact_email ?? '' }}" class="text-blue2 no-underline">{{ $settings->contact_email ?? 'support' }}</a>.
        You will receive payment details via support email.
      </span>
    </div>
    <a href="mailto:{{ $settings->contact_email ?? '' }}"
      class="w-full py-[13px] rounded-[12px] border border-[#222] text-[#555] font-medium text-[.88rem] cursor-pointer flex items-center justify-center gap-2 hover:border-[#333] hover:text-[#ccc] transition-colors no-underline">
      <i class="fa-solid fa-envelope"></i> Contact Support
    </a>
  </div>

  {{-- ── Recent deposits ── --}}
  @if($deposits && $deposits->count())
  <div class="mt-6">
    <div class="text-[#444] text-[.7rem] uppercase tracking-[.08em] mb-3 flex items-center gap-2">
      <span>Recent Deposits</span>
      <span class="flex-1 h-px bg-[#1e1e1e]"></span>
    </div>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
      @foreach($deposits->take(5) as $dep)
      @php
        $isOk  = $dep->status === 'Processed';
        $isDn  = $dep->status === 'Declined';
        $sCls  = $isOk ? 'text-grn' : ($isDn ? 'text-red2' : 'text-ylw');
      @endphp
      <div class="flex items-center justify-between px-[15px] py-[12px] {{ !$loop->last ? 'border-b border-[#1e1e1e]' : '' }}">
        <div class="flex items-center gap-[10px]">
          <div class="w-[32px] h-[32px] rounded-[8px] bg-[rgba(74,108,247,.08)] flex items-center justify-center text-[.65rem] font-bold text-blue2 flex-shrink-0">
            <i class="fa-solid fa-arrow-down"></i>
          </div>
          <div>
            <div class="font-medium text-[.84rem]">{{ $dep->payment_mode }}</div>
            <div class="text-[#444] text-[.68rem] mt-0.5">{{ $dep->created_at->format('M d, Y') }}</div>
          </div>
        </div>
        <div class="text-right">
          <div class="font-medium text-[.84rem]">@money($dep->amount)</div>
          <div class="text-[.68rem] font-medium mt-0.5 {{ $sCls }}">{{ $dep->status }}</div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
  @endif

</div>

@endsection
