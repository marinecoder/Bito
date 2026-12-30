{{--
    Stat Card Partial
    Usage: @include('user.partials.stat-card', ['label' => 'Total Balance', 'value' => '$1,000', 'icon' => 'wallet', 'color' => 'primary'])
    Colors: primary, gain, loss, warning, info
--}}
@php
    $label = $label ?? '';
    $value = $value ?? '';
    $icon  = $icon  ?? 'chart-bar';
    $color = $color ?? 'primary';
    $sub   = $sub   ?? '';

    $colorMap = [
        'primary' => ['bg' => 'bg-[rgba(74,108,247,.1)]',   'text' => 'text-[#6e8efb]', 'icon' => 'text-[#4a6cf7]'],
        'gain'    => ['bg' => 'bg-[rgba(0,212,124,.1)]',    'text' => 'text-grn',        'icon' => 'text-grn'],
        'loss'    => ['bg' => 'bg-[rgba(255,69,96,.1)]',    'text' => 'text-red2',       'icon' => 'text-red2'],
        'warning' => ['bg' => 'bg-[rgba(245,197,66,.06)]',  'text' => 'text-ylw',        'icon' => 'text-ylw'],
        'info'    => ['bg' => 'bg-[rgba(74,108,247,.1)]',   'text' => 'text-[#6e8efb]', 'icon' => 'text-[#6e8efb]'],
    ];
    $c = $colorMap[$color] ?? $colorMap['primary'];

    $faIconMap = [
        'banknotes'         => 'fa-solid fa-coins',
        'arrow-trending-up' => 'fa-solid fa-arrow-trend-up',
        'chart-bar'         => 'fa-solid fa-chart-bar',
        'wallet'            => 'fa-solid fa-wallet',
        'users'             => 'fa-solid fa-users',
        'user'              => 'fa-solid fa-user',
        'star'              => 'fa-solid fa-star',
        'bolt'              => 'fa-solid fa-bolt',
        'shield-check'      => 'fa-solid fa-shield-halved',
    ];
    $faIcon = $faIconMap[$icon] ?? 'fa-solid fa-circle-info';
@endphp

<div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] hover:border-[#2a2a2a] transition-colors min-w-0 overflow-hidden">
    <div class="flex items-start justify-between mb-3">
        <div class="w-9 h-9 rounded-[10px] flex items-center justify-center {{ $c['bg'] }}">
            <i class="{{ $faIcon }} text-[.88rem] {{ $c['icon'] }}"></i>
        </div>
    </div>
    <p class="text-[.68rem] text-[#444] font-medium uppercase tracking-[.07em] mb-1">{{ $label }}</p>
    <p class="font-['Sora'] text-[1.2rem] font-bold text-white truncate" title="{{ $value }}">{{ $value }}</p>
    @if ($sub)
        <p class="text-[.72rem] mt-1 {{ $c['text'] }}">{{ $sub }}</p>
    @endif
</div>
