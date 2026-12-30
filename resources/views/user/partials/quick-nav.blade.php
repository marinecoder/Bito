{{-- Quick-action navigation pills
@php
  $pill     = 'inline-flex items-center gap-[6px] px-[13px] py-[6px] rounded-[20px] text-[.75rem] font-medium border transition-all whitespace-nowrap flex-shrink-0 no-underline';
  $active   = 'bg-[rgba(74,108,247,.12)] border-[rgba(74,108,247,.5)] text-[#6e8efb]';
  $inactive = 'bg-[#111] border-[#1e1e1e] text-[#444] hover:border-[#2a2a2a] hover:text-[#aaa]';
@endphp
<div class="flex gap-[7px] overflow-x-auto mb-[14px]" style="scrollbar-width:none">
    <a href="{{ url('dashboard') }}" class="{{ $pill }} {{ request()->is('dashboard') && !request()->is('dashboard/*') ? $active : $inactive }}">
        <i class="fa-solid fa-house text-[.7rem]"></i> Account
    </a>
    <a href="{{ url('dashboard/deposits') }}" class="{{ $pill }} {{ request()->is('dashboard/deposits*') ? $active : $inactive }}">
        <i class="fa-solid fa-download text-[.7rem]"></i> Deposit
    </a>
    @if(!empty($mod['investment']) || !empty($mod['cryptoswap']))
    <a href="{{ route('withdrawalsdeposits') }}" class="{{ $pill }} {{ request()->routeIs('withdrawalsdeposits') ? $active : $inactive }}">
        <i class="fa-solid fa-upload text-[.7rem]"></i> Withdraw
    </a>
    @endif
    @if(!empty($mod['trading']))
    <a href="{{ route('trade') }}" class="{{ $pill }} {{ request()->routeIs('trade') ? $active : $inactive }}">
        <i class="fa-solid fa-chart-line text-[.7rem]"></i> Trade
    </a>
    <a href="{{ route('user.trades.portfolio') }}" class="{{ $pill }} {{ request()->routeIs('user.trades.portfolio') ? $active : $inactive }}">
        <i class="fa-regular fa-wallet text-[.7rem]"></i> Portfolio
    </a>
    <a href="{{ route('user.trades.positions') }}" class="{{ $pill }} {{ request()->routeIs('user.trades.positions') ? $active : $inactive }}">
        <i class="fa-solid fa-bolt text-[.7rem]"></i> Positions
    </a>
    <a href="{{ route('user.trades.markets') }}" class="{{ $pill }} {{ request()->routeIs('user.trades.markets') ? $active : $inactive }}">
        <i class="fa-regular fa-chart-pie text-[.7rem]"></i> Markets
    </a>
    @endif
    <a href="{{ route('accounthistory') }}" class="{{ $pill }} {{ request()->routeIs('accounthistory') ? $active : $inactive }}">
        <i class="fa-regular fa-file-lines text-[.7rem]"></i> Transactions
    </a>
    <a href="{{ route('profile') }}" class="{{ $pill }} {{ request()->routeIs('profile') ? $active : $inactive }}">
        <i class="fa-regular fa-gear text-[.7rem]"></i> Settings
    </a>
</div> --}}
