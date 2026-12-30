{{--
    Empty State Partial
    Usage: @include('user.trades.partials.empty-state', [
        'icon' => 'chart-bar',           // Heroicon name
        'title' => 'No trades found',   
        'message' => 'You haven\'t placed any trades yet.',
        'actionUrl' => route('trade'),   // optional
        'actionLabel' => 'Place a Trade' // optional
    ])
--}}
@php
    $icon = $icon ?? 'chart-bar';
    $title = $title ?? 'No data found';
    $message = $message ?? 'There\'s nothing to show here yet.';
    $actionUrl = $actionUrl ?? null;
    $actionLabel = $actionLabel ?? 'Get Started';
@endphp

<div class="flex flex-col items-center justify-center py-12 px-6 text-center" role="status">
    <div class="w-[60px] h-[60px] rounded-full bg-[#1a1a1a] flex items-center justify-center mb-4">
        <i class="fa-solid fa-{{ $icon }} text-[#444] text-[1.2rem]"></i>
    </div>
    <h3 class="font-sora font-semibold text-[.95rem] text-white mb-1">{{ $title }}</h3>
    <p class="text-[.82rem] text-[#444] max-w-sm mb-4">{{ $message }}</p>
    @if($actionUrl)
        <a href="{{ $actionUrl }}"
           class="inline-flex items-center gap-1.5 px-4 py-[10px] rounded-[12px] bg-[#4a6cf7] hover:opacity-[.88] text-white text-[.88rem] font-medium transition-opacity">
            {{ $actionLabel }}
        </a>
    @endif
</div>
