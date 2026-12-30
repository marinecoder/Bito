@extends('layouts.dash1')
@section('title', $title)
@section('content')

<div class="inner-page">

  {{-- Header --}}
  <div class="inner-hdr">
    <div class="inner-back" onclick="history.back()"><i class="fa-solid fa-chevron-left"></i></div>
    <div class="inner-title">KYC Verification</div>
  </div>

  <x-danger-alert />
  <x-success-alert />

  {{-- Ticker Tape --}}
  @include('user.partials.ticker-tape')

  {{-- Quick Nav --}}
  @include('user.partials.quick-nav')

  @if (Auth::user()->account_verify == 'Under review')

    {{-- Under Review State --}}
    <div class="bg-[#111] border border-[rgba(245,197,66,.25)] rounded-[13px] p-[22px] text-center">

      <div class="w-[64px] h-[64px] rounded-full bg-[rgba(245,197,66,.08)] border border-[rgba(245,197,66,.2)] flex items-center justify-center mx-auto mb-[14px]">
        <i class="fa-solid fa-clock text-ylw text-[1.4rem]"></i>
      </div>

      <div class="inline-flex items-center gap-[6px] px-[10px] py-[5px] rounded-full bg-[rgba(245,197,66,.08)] border border-[rgba(245,197,66,.2)] text-ylw text-[.72rem] font-medium mb-[14px]">
        <span class="w-[6px] h-[6px] rounded-full bg-ylw" style="animation:sigPulse 1.4s ease-in-out infinite"></span>
        Under Review
      </div>

      <h3 class="font-medium text-[1rem] text-white mb-[8px]">KYC Application Submitted</h3>
      <p class="text-[.82rem] text-[#aaa] mb-[6px] leading-[1.6]">
        Your identity documents have been submitted and are currently being reviewed by our compliance team.
      </p>
      <p class="text-[.78rem] text-[#555] mb-[18px] leading-[1.6]">
        This process typically takes 1–3 business days. You will be notified once verification is complete.
      </p>

      <div class="bg-[#0d0d0d] border border-[#1a1a1a] rounded-[10px] px-[15px] py-[12px] flex items-center justify-between">
        <span class="text-[#444] text-[.81rem]">Status</span>
        <span class="text-ylw text-[.81rem] font-medium flex items-center gap-[6px]">
          <span class="w-[6px] h-[6px] rounded-full bg-ylw" style="animation:sigPulse 1.4s ease-in-out infinite"></span>
          Pending Review
        </span>
      </div>
    </div>

  @else

    {{-- Not Submitted State --}}
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[22px] text-center">

      <div class="w-[64px] h-[64px] rounded-full bg-[rgba(74,108,247,.08)] border border-[rgba(74,108,247,.2)] flex items-center justify-center mx-auto mb-[14px]">
        <i class="fa-solid fa-id-card text-[#4a6cf7] text-[1.4rem]"></i>
      </div>

      <h3 class="font-medium text-[1rem] text-white mb-[8px]">Identity Verification Required</h3>
      <p class="text-[.82rem] text-[#aaa] mb-[6px] leading-[1.6]">
        To comply with regulations, each participant must complete identity verification (KYC/AML) to prevent fraud.
      </p>
      <p class="text-[.78rem] text-[#555] mb-[20px] leading-[1.6]">
        You have not yet submitted your verification documents. Please complete KYC to unlock all platform features.
      </p>

      <a href="{{ route('kycform') }}"
         class="block w-full py-[14px] rounded-[12px] bg-[#4a6cf7] hover:opacity-[.88] text-white text-[.95rem] font-medium transition-opacity">
        Begin Verification
      </a>
    </div>

  @endif

</div>
@endsection
