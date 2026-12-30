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
        <a href="{{ route('user.mycourses') }}" class="inner-back"><i class="fa-solid fa-chevron-left"></i></a>
        <div class="inner-title">{{ $course->title }}</div>
    </div>

    {{-- Course Meta --}}
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
        <div class="grid grid-cols-3 gap-[9px]">
            <div>
                <div class="text-[#444] text-[.68rem] uppercase tracking-[.07em] mb-[4px]">Created By</div>
                <div class="text-white text-[.82rem] font-medium">{{ $settings->site_name }}</div>
            </div>
            <div>
                <div class="text-[#444] text-[.68rem] uppercase tracking-[.07em] mb-[4px]">Category</div>
                <div class="text-white text-[.82rem] font-medium">{{ $course->category->name ?? '—' }}</div>
            </div>
            <div>
                <div class="text-[#444] text-[.68rem] uppercase tracking-[.07em] mb-[4px]">Purchased</div>
                <div class="text-white text-[.82rem] font-medium">{{ \Carbon\Carbon::parse($course->pivot->created_at ?? $course->created_at)->format('M d, Y') }}</div>
            </div>
        </div>
    </div>

    {{-- Lessons List --}}
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
        <div class="px-[15px] py-[12px] border-b border-[#161616]">
            <div class="text-[.88rem] font-medium text-white">Course Lessons</div>
        </div>
        @forelse ($lessons as $lesson)
            <div class="flex items-center justify-between px-[15px] py-[12px] border-b border-[#0d0d0d] last:border-0 hover:bg-[#161616] transition-colors">
                <div class="flex items-center gap-[12px]">
                    <div class="w-8 h-8 rounded-[8px] bg-[rgba(255,69,96,.1)] flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-play text-[#ff4560] text-[.65rem]"></i>
                    </div>
                    <div>
                        <div class="text-[.82rem] font-medium text-white">{{ $lesson->title }}</div>
                        <div class="text-[.72rem] text-[#555]">{{ $lesson->description }}{{ $lesson->length ? ' · ' . $lesson->length : '' }}</div>
                    </div>
                </div>
                <a href="{{ route('user.learning', ['lesson' => $lesson->id, 'course' => $course->id]) }}"
                   class="px-[10px] py-[5px] rounded-[8px] bg-[rgba(74,108,247,.1)] text-[#6e8efb] text-[.72rem] font-medium hover:bg-[rgba(74,108,247,.2)] transition-colors">
                    Watch
                </a>
            </div>
        @empty
            <div class="text-center py-10 px-5 text-[#444]">
                <i class="fa-solid fa-book-open text-[2rem] block mb-[10px] opacity-20"></i>
                <p class="text-[.84rem]">No lessons available.</p>
            </div>
        @endforelse
    </div>

</div>

@endsection
