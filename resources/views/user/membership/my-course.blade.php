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
        <div class="inner-back" onclick="history.back()"><i class="fa-solid fa-chevron-left"></i></div>
        <div class="inner-title">Your Courses</div>
    </div>

    {{-- Course Grid --}}
    @forelse ($courses as $course)
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden mb-[9px] hover:border-[#2a2a2a] transition-colors">
            <img src="{{ $course->image && str_starts_with($course->image, 'http') ? $course->image : asset('storage/' . $course->image) }}"
                 alt="course image" class="w-full h-40 object-cover">
            <div class="p-[15px]">
                <div class="text-[.88rem] font-medium text-white mb-[8px]">{{ $course->title }}</div>
                <div class="flex items-center gap-[6px] text-[#555] text-[.72rem] mb-[12px]">
                    <i class="fa-solid fa-book-open text-[.72rem]"></i>
                    <span>{{ $course->lessons->count() }} {{ $course->lessons->count() === 1 ? 'Lesson' : 'Lessons' }}</span>
                </div>
                <a href="{{ route('user.mycoursedetails', $course->id) }}"
                   class="w-full block text-center py-[13px] rounded-[12px] bg-[#4a6cf7] text-white text-[.88rem] font-medium hover:opacity-[.88] transition-opacity">
                    Watch Course
                </a>
            </div>
        </div>
    @empty
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
            <div class="text-center py-10 px-5 text-[#444]">
                <i class="fa-solid fa-graduation-cap text-[2rem] block mb-[10px] opacity-20"></i>
                <p class="text-[.84rem] mb-[14px]">You haven't purchased any courses yet.</p>
                <a href="{{ route('user.courses') }}"
                   class="inline-block px-[20px] py-[10px] rounded-[12px] bg-[#4a6cf7] text-white text-[.88rem] font-medium hover:opacity-[.88] transition-opacity">
                    Browse Courses
                </a>
            </div>
        </div>
    @endforelse

</div>

@endsection
