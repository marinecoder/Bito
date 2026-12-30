@extends('layouts.dash1')
@section('title', $title)
@section('content')

<div class="inner-page">

    <x-danger-alert />
    <x-success-alert />

    {{-- Ticker Tape --}}
    @include('user.partials.ticker-tape')

    {{-- Quick Nav --}}
    @include('user.partials.quick-nav')

    {{-- Header --}}
    <div class="inner-hdr">
        @if ($course)
            <a href="{{ route('user.mycoursedetails', ['id' => $course->id]) }}" class="inner-back">
                <i class="fa-solid fa-chevron-left"></i>
            </a>
        @else
            <div class="inner-back" onclick="history.back()"><i class="fa-solid fa-chevron-left"></i></div>
        @endif
        <div class="inner-title">{{ $lesson->title }}</div>
    </div>

    {{-- Description --}}
    @if ($lesson->description)
        <div class="text-[.82rem] text-[#aaa] mb-[12px] px-[2px]">{{ $lesson->description }}</div>
    @endif

    {{-- Video Player --}}
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden mb-[9px]">
        <div class="relative w-full bg-[#000]" style="padding-top: 56.25%;">
            <iframe src="{{ $lesson->video_link }}" allowfullscreen
                    class="absolute inset-0 w-full h-full"></iframe>
        </div>
    </div>

    {{-- Prev / Next Navigation --}}
    @if ($course)
        <div class="flex items-center gap-[9px]">
            @if ($previous)
                <a href="{{ route('user.learning', ['course' => $course->id, 'lesson' => $previous]) }}"
                   class="flex-1 flex items-center justify-center gap-[8px] py-[13px] rounded-[12px] bg-[#111] border border-[#1e1e1e] text-[#aaa] text-[.88rem] font-medium hover:border-[#2a2a2a] hover:text-white transition-colors">
                    <i class="fa-solid fa-chevron-left text-[.78rem]"></i>
                    Prev
                </a>
            @else
                <button disabled
                    class="flex-1 flex items-center justify-center gap-[8px] py-[13px] rounded-[12px] bg-[#161616] text-[#2a2a2a] text-[.88rem] font-medium cursor-not-allowed">
                    <i class="fa-solid fa-chevron-left text-[.78rem]"></i>
                    Prev
                </button>
            @endif

            @if ($next)
                <a href="{{ route('user.learning', ['course' => $course->id, 'lesson' => $next]) }}"
                   class="flex-1 flex items-center justify-center gap-[8px] py-[13px] rounded-[12px] bg-[#4a6cf7] text-white text-[.88rem] font-medium hover:opacity-[.88] transition-opacity">
                    Next
                    <i class="fa-solid fa-chevron-right text-[.78rem]"></i>
                </a>
            @else
                <button disabled
                    class="flex-1 flex items-center justify-center gap-[8px] py-[13px] rounded-[12px] bg-[#161616] text-[#2a2a2a] text-[.88rem] font-medium cursor-not-allowed">
                    Next
                    <i class="fa-solid fa-chevron-right text-[.78rem]"></i>
                </button>
            @endif
        </div>
    @endif

</div>

@endsection
