@extends('layouts.dash1')
@section('title', $title)
@section('content')

    <x-danger-alert />
    <x-success-alert />

    @include('user.partials.ticker-tape')
    @include('user.partials.quick-nav')

    @php
        $totalSteps = count($enabledSteps);
        $currentIndex = 0;
        foreach ($enabledSteps as $idx => $s) {
            if ($s['step'] == $currentStep) { $currentIndex = $idx; break; }
        }
        $progress = $totalSteps > 0 ? round(($currentIndex / $totalSteps) * 100) : 0;
        $currentLabel = $enabledSteps[$currentIndex]['label'] ?? 'Verification Code';
    @endphp

    <div class="inner-page">

        {{-- Page Header --}}
        <div class="inner-hdr">
            <a href="#" onclick="confirmCancelWithdrawal(event)" class="inner-back">
                <i class="fa-solid fa-chevron-left"></i>
            </a>
            <div>
                <div class="inner-title">Withdrawal Verification</div>
                <p class="text-[.72rem] text-[#444] mt-0.5">Complete security verification to process your withdrawal</p>
            </div>
        </div>

       
        

        {{-- Withdrawal Summary Bar --}}
        @if($withdrawal)
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px] flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-[38px] h-[38px] rounded-[10px] flex items-center justify-center flex-shrink-0" style="background:rgba(74,108,247,.1)">
                    <i class="fa-solid fa-money-bill-transfer text-blue2 text-[.9rem]"></i>
                </div>
                <div>
                    <p class="text-[.68rem] uppercase tracking-[.07em] text-[#444]">Withdrawal Amount</p>
                    <p class="text-[.88rem] font-medium text-[#fff]">@money($withdrawal->amount) <span class="text-[#555] font-normal">via {{ $withdrawal->payment_mode }}</span></p>
                </div>
            </div>
            <span class="text-[.7rem] font-medium px-2.5 py-1 rounded-[20px] whitespace-nowrap" style="background:rgba(245,197,66,.1);color:#f5c542;border:1px solid rgba(245,197,66,.2)">Pending</span>
        </div>
        @endif

        {{-- Step Progress --}}
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
            <div class="flex items-center mb-3">
                @foreach($enabledSteps as $idx => $s)
                    @php
                        $isCompleted = $idx < $currentIndex;
                        $isCurrent   = $idx == $currentIndex;
                    @endphp
                    <div class="flex items-center {{ $idx < count($enabledSteps) - 1 ? 'flex-1' : '' }}">
                        <div class="w-[28px] h-[28px] rounded-full flex items-center justify-center text-xs font-semibold transition-all flex-shrink-0
                            {{ $isCompleted ? 'bg-grn text-[#000]' : ($isCurrent ? 'bg-[#4a6cf7] text-[#fff]' : 'bg-[#1a1a1a] border border-[#252525] text-[#333]') }}"
                            @if($isCurrent) style="box-shadow:0 0 12px rgba(74,108,247,.4)" @endif>
                            @if($isCompleted)<i class="fa-solid fa-check" style="font-size:.6rem"></i>@else{{ $idx + 1 }}@endif
                        </div>
                        @if($idx < count($enabledSteps) - 1)
                            <div class="flex-1 mx-2 rounded-full" style="height:1.5px;background:{{ $isCompleted ? '#00d47c' : '#1a1a1a' }}"></div>
                        @endif
                    </div>
                @endforeach
            </div>
            <div class="flex items-center justify-between">
                <p class="text-[.68rem] uppercase tracking-[.07em] text-[#444]">Step {{ $currentIndex + 1 }} of {{ $totalSteps }}</p>
                <p class="text-[.72rem] font-medium text-blue2">{{ $progress }}% complete</p>
            </div>
        </div>

        {{-- Verification Card --}}
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
            {{-- Card Header --}}
            <div class="px-[15px] py-[13px] bg-[#0d0d0d] border-b border-[#161616] flex items-center gap-3">
                <div class="w-[38px] h-[38px] rounded-[10px] flex items-center justify-center flex-shrink-0" style="background:rgba(74,108,247,.1)">
                    <i class="fa-solid fa-shield-halved text-blue2 text-[.9rem]"></i>
                </div>
                <div>
                    <p class="text-[.88rem] font-medium text-[#fff]">{{ $currentLabel }}</p>
                    <p class="text-[.72rem] text-[#555]">Enter the verification code to continue</p>
                </div>
            </div>

            <div class="p-[15px] space-y-[14px]">
                {{-- Notice --}}
                <div class="rounded-[9px] p-[10px_12px] flex items-start gap-2.5" style="background:rgba(245,197,66,.04);border:1px solid rgba(245,197,66,.12)">
                    <i class="fa-solid fa-triangle-exclamation flex-shrink-0 mt-0.5" style="color:#f5c542;font-size:.85rem"></i>
                    <p class="text-[.74rem] text-[#777] leading-[1.55]">
                        Your <span class="font-semibold text-[#aaa]">{{ $currentLabel }}</span> is required to proceed.
                        Enter the code provided to you. If you don't have it, contact support for assistance.
                    </p>
                </div>

                {{-- Code Input Form --}}
                <form action="{{ route('brokercode') }}" method="POST">
                    @csrf
                    <div class="mb-[14px]">
                        <label class="block text-[.72rem] uppercase tracking-[.07em] text-[#444] mb-[6px]">{{ $currentLabel }}</label>
                        <div class="bg-[#0d0d0d] border border-[#1e1e1e] rounded-[14px] p-[15px] transition-colors" style="--tw-border-opacity:1" onfocus="this.style.borderColor='rgba(74,108,247,.4)'" onfocusout="this.style.borderColor='#1e1e1e'">
                            <input type="text" name="pin" id="pin" required
                                   placeholder="Enter verification code"
                                   autocomplete="off"
                                   class="w-full bg-transparent font-sora text-[1.4rem] font-light text-[#fff] text-center tracking-[0.35em] placeholder-[#333] focus:outline-none">
                        </div>
                    </div>
                    <input type="hidden" value="{{ $currentStep }}" name="step">
                    <div class="flex gap-3">
                        <a href="#" onclick="confirmCancelWithdrawal(event)"
                           class="flex-1 inline-flex items-center justify-center gap-2 bg-transparent border border-[#222] text-[#666] rounded-[12px] p-[14px] text-[.88rem] font-medium hover:opacity-[.88] transition-all no-underline">
                            <i class="fa-solid fa-arrow-left" style="font-size:.8rem"></i>
                            Cancel & Back
                        </a>
                        <button type="submit"
                                class="flex-1 inline-flex items-center justify-center gap-2 bg-[#4a6cf7] text-[#fff] rounded-[12px] p-[14px] text-[.95rem] font-medium hover:opacity-[.88] transition-all">
                            <i class="fa-solid fa-shield-check" style="font-size:.85rem"></i>
                            Verify & Continue
                        </button>
                    </div>
                </form>

                <div class="text-center pt-1">
                    <button type="button" onclick="document.getElementById('cancel-withdrawal-form').submit()"
                            class="text-[.78rem] text-red-400 hover:text-red-300 underline bg-transparent border-0 cursor-pointer transition-colors">
                        Cancel this request and start new withdrawal
                    </button>
                </div>

                {{-- Steps Overview --}}
                <div class="border-t border-[#161616] pt-[14px]">
                    <p class="text-[.68rem] uppercase tracking-[.07em] text-[#444] font-semibold mb-2">Verification Steps</p>
                    <div class="space-y-[6px]">
                        @foreach($enabledSteps as $idx => $s)
                            @php
                                $isCompleted = $idx < $currentIndex;
                                $isCurrent   = $idx == $currentIndex;
                            @endphp
                            <div class="flex items-center gap-2 text-[.78rem]">
                                @if($isCompleted)
                                    <i class="fa-solid fa-circle-check text-grn" style="font-size:.88rem"></i>
                                    <span class="text-[#444] line-through">{{ $s['label'] }}</span>
                                @elseif($isCurrent)
                                    <i class="fa-solid fa-circle-dot text-blue2 animate-pulse" style="font-size:.88rem"></i>
                                    <span class="text-blue2 font-medium">{{ $s['label'] }}</span>
                                @else
                                    <i class="fa-regular fa-circle text-[#333]" style="font-size:.88rem"></i>
                                    <span class="text-[#444]">{{ $s['label'] }}</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

    </div>

    <form id="cancel-withdrawal-form" action="{{ route('cancelwithdrawal') }}" method="POST" style="display: none;">
        @csrf
    </form>

@endsection

@push('scripts')
<script>
    function confirmCancelWithdrawal(event) {
        event.preventDefault();
        if (typeof Swal === 'undefined') {
            if (confirm('Cancel this withdrawal request and refund your balance to start a new request?')) {
                document.getElementById('cancel-withdrawal-form').submit();
            }
            return;
        }

        Swal.fire({
            title: 'Withdrawal Options',
            text: 'Would you like to cancel this pending withdrawal request and start a new request, or return to your dashboard?',
            icon: 'warning',
            showCancelButton: true,
            showDenyButton: true,
            confirmButtonText: 'Cancel & Start New Request',
            denyButtonText: 'Go to Dashboard',
            cancelButtonText: 'Stay on Page',
            customClass: {
                confirmButton: 'bg-red2 text-white px-4 py-2 rounded-md mx-1 font-medium text-xs',
                denyButton: 'bg-blue2 text-white px-4 py-2 rounded-md mx-1 font-medium text-xs',
                cancelButton: 'bg-bd2 text-white px-4 py-2 rounded-md mx-1 font-medium text-xs'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('cancel-withdrawal-form').submit();
            } else if (result.isDenied) {
                window.location.href = "{{ route('dashboard') }}";
            }
        });
    }
</script>
@endpush
