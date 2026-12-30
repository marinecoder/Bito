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
        <div class="inner-title">{{ $course->title }}</div>
    </div>

    {{-- Course Image + Purchase Card --}}
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden mb-[9px]">
        <img src="{{ $course->image && str_starts_with($course->image, 'http') ? $course->image : asset('storage/' . $course->image) }}"
             alt="course image" class="w-full h-48 object-cover">
        <div class="p-[15px]">
            <div class="font-sora font-bold text-[1.6rem] text-white mb-[14px]">
                {{ !$course->amount ? 'Free' : \App\Helpers\CurrencyHelper::formatForUser($course->amount) }}
            </div>
            <button type="button" onclick="confirmBuy()"
                class="w-full py-[14px] rounded-[12px] bg-[#4a6cf7] text-white text-[.95rem] font-medium hover:opacity-[.88] transition-opacity">
                Buy Now
            </button>
        </div>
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
                <div class="text-[#444] text-[.68rem] uppercase tracking-[.07em] mb-[4px]">Updated</div>
                <div class="text-white text-[.82rem] font-medium">{{ \Carbon\Carbon::parse($course->updated_at)->format('M d, Y') }}</div>
            </div>
        </div>
    </div>

    {{-- About Course --}}
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
        <div class="text-[.88rem] font-medium text-white mb-[8px]">About Course</div>
        <div class="text-[.82rem] text-[#aaa] leading-relaxed">{{ $course->description }}</div>
    </div>

    {{-- Course Lessons --}}
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden mb-[9px]">
        <div class="px-[15px] py-[12px] border-b border-[#161616]">
            <div class="text-[.88rem] font-medium text-white">Course Lessons</div>
        </div>
        @forelse ($lessons as $lesson)
            <div class="flex items-center justify-between px-[15px] py-[12px] border-b border-[#0d0d0d] last:border-0">
                <div class="flex items-center gap-[12px]">
                    <div class="w-8 h-8 rounded-[8px] bg-[rgba(255,69,96,.1)] flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-play text-[#ff4560] text-[.65rem]"></i>
                    </div>
                    <div>
                        <div class="text-[.82rem] font-medium text-white">{{ $lesson->title }}</div>
                        <div class="text-[.72rem] text-[#555]">{{ $lesson->description }}{{ $lesson->length ? ' · ' . $lesson->length : '' }}</div>
                    </div>
                </div>
                <div>
                    @if ($lesson->is_preview)
                        <button onclick="openPreview('{{ $lesson->video_link }}')"
                            class="px-[10px] py-[5px] rounded-[8px] bg-[rgba(74,108,247,.1)] text-[#6e8efb] text-[.72rem] font-medium hover:bg-[rgba(74,108,247,.2)] transition-colors">
                            Preview
                        </button>
                    @else
                        <i class="fa-solid fa-lock text-[#333] text-[.82rem]"></i>
                    @endif
                </div>
            </div>

            @if ($loop->iteration == 5 && $loop->remaining > 0)
                <div class="px-[15px] py-[10px] text-[.78rem] text-[#555]">
                    +{{ $loop->remaining }} more lesson{{ $loop->remaining > 1 ? 's' : '' }}
                </div>
            @endif
            @break($loop->iteration == 5)
        @empty
            <div class="text-center py-10 px-5 text-[#444]">
                <i class="fa-solid fa-book-open text-[2rem] block mb-[10px] opacity-20"></i>
                <p class="text-[.84rem]">No lessons available.</p>
            </div>
        @endforelse
    </div>

</div>

{{-- Buy Form --}}
<form id="buyForm" action="{{ route('user.buycourse') }}" method="POST" class="hidden">
    @csrf
    <input type="hidden" name="course_id" value="{{ $course->id }}">
</form>

{{-- Preview Bottom Sheet --}}
<div id="previewSheet" class="fixed inset-0 z-[450] hidden">
    <div class="absolute inset-0 bg-[rgba(0,0,0,.72)] backdrop-blur-[4px]" onclick="closePreview()"></div>
    <div class="absolute bottom-0 left-0 right-0 bg-[#0d0d0d] rounded-[22px_22px_0_0]" style="animation: slideUp .32s cubic-bezier(.4,0,.2,1)">
        <div class="flex justify-center pt-[10px] pb-[6px]">
            <div class="w-9 h-1 bg-[#2a2a2a] rounded-[2px]"></div>
        </div>
        <div class="flex items-center justify-between px-[18px] py-[12px] border-b border-[#161616]">
            <div class="text-[.88rem] font-medium text-white">Lesson Preview</div>
            <button onclick="closePreview()"
                class="w-8 h-8 rounded-[8px] bg-[#111] border border-[#1e1e1e] flex items-center justify-center text-[#888] hover:text-white transition-colors">
                <i class="fa-solid fa-xmark text-[.82rem]"></i>
            </button>
        </div>
        <div class="p-[18px]">
            <div class="relative w-full rounded-[12px] overflow-hidden bg-[#000]" style="padding-top: 56.25%;">
                <iframe id="previewIframe" src="" allowfullscreen class="absolute inset-0 w-full h-full"></iframe>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function confirmBuy() {
        const purchaseText = '{{ !$course->amount ? \App\Helpers\CurrencyHelper::formatForUser(0) : \App\Helpers\CurrencyHelper::formatForUser($course->amount) }} will be deducted from your account balance.';

        if (typeof window.Swal === 'undefined') {
            if (window.confirm('Purchase Course?\n\n' + purchaseText)) {
                document.getElementById('buyForm').submit();
            }
            return;
        }

        Swal.fire({
            title: 'Purchase Course?',
            text: purchaseText,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#4a6cf7',
            cancelButtonColor: '#1e1e1e',
            confirmButtonText: 'Confirm Purchase',
            cancelButtonText: 'Cancel',
            background: '#111',
            color: '#fff'
        }).then((result) => {
            if (result.isConfirmed) document.getElementById('buyForm').submit();
        });
    }

    function openPreview(url) {
        document.getElementById('previewIframe').src = url;
        document.getElementById('previewSheet').classList.remove('hidden');
    }

    function closePreview() {
        document.getElementById('previewIframe').src = '';
        document.getElementById('previewSheet').classList.add('hidden');
    }
</script>
@endpush
