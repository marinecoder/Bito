{{--
    Page Header Partial
    Usage: @include('user.partials.page-header', ['title' => 'Dashboard', 'subtitle' => 'Welcome back'])
--}}
@php $title = $title ?? 'Dashboard'; $subtitle = $subtitle ?? ''; @endphp

<div class="mb-[18px]">
    <h2 class="font-medium text-[1.1rem] text-white">{{ $title }}</h2>
    @if ($subtitle)
        <p class="text-[.78rem] text-[#444] mt-1">{{ $subtitle }}</p>
    @endif
</div>
