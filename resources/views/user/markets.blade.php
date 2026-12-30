@extends('layouts.dash1')
@section('title', $title)
@section('content')

<div class="inner-page">

{{-- ── Header ── --}}
<div class="inner-hdr">
  <div class="inner-back" onclick="history.back()"><i class="fa-solid fa-chevron-left"></i></div>
  <div class="inner-title">Markets</div>
</div>

{{-- ── Alerts ── --}}
<x-danger-alert />
<x-success-alert />
<x-alert />

{{-- ── Ticker tape ── --}}
@include('user.partials.ticker-tape')

{{-- ── Stats bar ── --}}
@php
  $allClasses = ['crypto'=>'Crypto','forex'=>'Forex','stock'=>'Stocks','etf'=>'ETFs','index'=>'Indices'];
  $currentClass = request('class', 'all');
  $gainPct = $topGainer && $topGainer->price_change_pct_24h !== null ? number_format($topGainer->price_change_pct_24h, 2).'%' : '—';
  $losePct = $topLoser && $topLoser->price_change_pct_24h !== null ? number_format($topLoser->price_change_pct_24h, 2).'%' : '—';
@endphp

<div class="grid grid-cols-3 gap-[9px] mb-[14px]">
  <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[13px] text-center">
    <div class="text-[#444] text-[.63rem] uppercase tracking-[.07em] mb-[4px]">Total Assets</div>
    <div class="font-sora font-bold text-[1.1rem] text-blue2">{{ $totalAssets }}</div>
    <div class="text-[#333] text-[.62rem] mt-[2px]">{{ $classCounts->count() }} classes</div>
  </div>
  <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[13px] text-center">
    <div class="text-[#444] text-[.63rem] uppercase tracking-[.07em] mb-[4px]">Top Gainer</div>
    <div class="font-sora font-bold text-[.95rem] text-grn truncate">{{ $topGainer ? $topGainer->symbol : '—' }}</div>
    <div class="text-grn text-[.62rem] mt-[2px]">+{{ $gainPct }}</div>
  </div>
  <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[13px] text-center">
    <div class="text-[#444] text-[.63rem] uppercase tracking-[.07em] mb-[4px]">Top Loser</div>
    <div class="font-sora font-bold text-[.95rem] text-red2 truncate">{{ $topLoser ? $topLoser->symbol : '—' }}</div>
    <div class="text-red2 text-[.62rem] mt-[2px]">{{ $losePct }}</div>
  </div>
</div>

{{-- ── Search ── --}}
<form method="GET" action="{{ route('user.trades.markets') }}" class="mb-[10px]">
  @if($currentClass !== 'all')
    <input type="hidden" name="class" value="{{ $currentClass }}">
  @endif
  <div class="relative">
    <i class="fa-solid fa-magnifying-glass absolute left-[13px] top-1/2 -translate-y-1/2 text-[#333] text-[.75rem] pointer-events-none"></i>
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or symbol…"
           class="w-full bg-[#0d0d0d] border border-[#1e1e1e] rounded-[9px] pl-[36px] pr-[13px] py-[11px] text-[.82rem] text-white outline-none focus:border-[rgba(74,108,247,.4)] transition-colors">
    @if(request('search'))
      <a href="{{ route('user.trades.markets', $currentClass !== 'all' ? ['class' => $currentClass] : []) }}"
         class="absolute right-[11px] top-1/2 -translate-y-1/2 text-[#444] hover:text-[#888] text-[.75rem]">
        <i class="fa-solid fa-xmark"></i>
      </a>
    @endif
  </div>
</form>

{{-- ── Asset class filter tabs ── --}}
<div class="flex gap-[7px] overflow-x-auto pb-[2px] mb-[12px] hide-scroll">
  <a href="{{ route('user.trades.markets', request()->except('class')) }}"
     class="flex-shrink-0 px-[13px] py-[7px] rounded-[8px] text-[.78rem] font-medium border transition-colors {{ $currentClass === 'all' ? 'bg-[rgba(74,108,247,.12)] border-[rgba(74,108,247,.4)] text-blue2' : 'bg-[#111] border-[#1e1e1e] text-[#444] hover:text-[#888]' }}">
    All <span class="ml-[4px] text-[.65rem]">{{ $totalAssets }}</span>
  </a>
  @foreach($allClasses as $key => $lbl)
  @php $cnt = $classCounts[$key] ?? 0; @endphp
  @if($cnt > 0)
  <a href="{{ route('user.trades.markets', array_merge(request()->except('class'), ['class' => $key])) }}"
     class="flex-shrink-0 px-[13px] py-[7px] rounded-[8px] text-[.78rem] font-medium border transition-colors {{ $currentClass === $key ? 'bg-[rgba(74,108,247,.12)] border-[rgba(74,108,247,.4)] text-blue2' : 'bg-[#111] border-[#1e1e1e] text-[#444] hover:text-[#888]' }}">
    {{ $lbl }} <span class="ml-[4px] text-[.65rem]">{{ $cnt }}</span>
  </a>
  @endif
  @endforeach
</div>

{{-- ── Asset list ── --}}
@if($assets->count() > 0)
<div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
  @foreach($assets as $asset)
  @php
    $chg = $asset->price_change_pct_24h;
    $up  = $chg !== null && $chg >= 0;
    $chgTxt = $chg !== null ? ($up ? '+' : '').number_format($chg, 2).'%' : '—';
  @endphp
  <a href="{{ route('trade', ['asset' => $asset->id]) }}"
     class="flex items-center justify-between px-[15px] py-[13px] border-b border-[#1a1a1a] last:border-b-0 hover:bg-white/[.015] transition-colors no-underline">

    {{-- Logo + name --}}
    <div class="flex items-center gap-[11px] min-w-0">
      @if($asset->logo_url)
        <img src="{{ $asset->logo_url }}" alt="{{ $asset->symbol }}"
             class="w-[36px] h-[36px] rounded-full object-cover bg-[#1a1a1a] flex-shrink-0" loading="lazy">
      @else
        <div class="w-[36px] h-[36px] rounded-full bg-[#1a1a1a] border border-[#1e1e1e] flex items-center justify-center font-sora font-bold text-[.72rem] text-[#555] flex-shrink-0">
          {{ strtoupper(substr($asset->symbol ?? $asset->name, 0, 2)) }}
        </div>
      @endif
      <div class="min-w-0">
        <div class="font-medium text-[.86rem] truncate">{{ $asset->name }}</div>
        <div class="flex items-center gap-[6px] mt-[2px]">
          @if($asset->symbol)
            <span class="text-[#444] text-[.69rem]">{{ $asset->symbol }}</span>
          @endif
          <span class="px-[5px] py-[1px] rounded-[4px] bg-[#1a1a1a] border border-[#1e1e1e] text-[#333] text-[.6rem] capitalize">{{ $asset->asset_class ?? 'asset' }}</span>
        </div>
      </div>
    </div>

    {{-- Price + change --}}
    <div class="text-right flex-shrink-0 ml-[10px]">
      <div class="font-sora font-medium text-[.86rem]">
        {{ $asset->price ? \App\Helpers\CurrencyHelper::formatForUser($asset->price) : '—' }}
      </div>
      <div class="text-[.7rem] font-medium mt-[2px] {{ $chg === null ? 'text-[#333]' : ($up ? 'text-grn' : 'text-red2') }}">
        @if($chg !== null)<i class="fa-solid {{ $up ? 'fa-caret-up' : 'fa-caret-down' }} mr-[2px]"></i>@endif
        {{ $chgTxt }}
      </div>
    </div>

  </a>
  @endforeach
</div>

@else

{{-- Empty state --}}
<div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] py-[50px] px-[20px] text-center">
  <div class="w-[52px] h-[52px] rounded-full bg-[#1a1a1a] flex items-center justify-center mx-auto mb-[14px]">
    <i class="fa-solid fa-chart-bar text-[#222] text-[1.2rem]"></i>
  </div>
  <div class="font-medium text-[.92rem] mb-[6px]">No assets found</div>
  <div class="text-[#444] text-[.78rem] mb-[18px]">
    @if(request()->hasAny(['class','search']))
      No assets match your filter. Try a different search.
    @else
      No active trading assets available right now.
    @endif
  </div>
  @if(request()->hasAny(['class','search']))
    <a href="{{ route('user.trades.markets') }}"
       class="inline-flex items-center gap-[7px] px-[18px] py-[10px] rounded-[10px] bg-[#4a6cf7] text-white text-[.82rem] font-medium no-underline hover:opacity-90 transition-opacity">
      <i class="fa-solid fa-arrow-left text-[.75rem]"></i> View All Assets
    </a>
  @endif
</div>

@endif

</div>{{-- end inner-page --}}

@endsection