@php
use App\Models\Wdmethod;
$dmethods = Wdmethod::where(function ($query) {
    $query->where('type', '=', 'withdrawal')
        ->orWhere('type', '=', 'both');
})->where('status', 'enabled')->orderByDesc('id')->get();
@endphp

@extends('layouts.dash1')
@section('title', $title)
@section('content')

    <x-danger-alert />
    <x-success-alert />

    @include('user.partials.ticker-tape')
    @include('user.partials.quick-nav')

    <div class="inner-page" x-data="withdrawalWizard()">

        {{-- Page Header --}}
        <div class="inner-hdr">
            <a href="{{ route('withdrawalsdeposits') }}" class="inner-back">
                <i class="fa-solid fa-chevron-left"></i>
            </a>
            <div>
                <div class="inner-title">Request Withdrawal</div>
                <p class="text-[.72rem] text-[#444] mt-0.5">Withdraw funds from your account</p>
            </div>
        </div>

        {{-- Step Indicator --}}
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
            <div class="flex items-center">
                <template x-for="(s, idx) in steps" :key="idx">
                    <div class="flex items-center" :class="idx < steps.length - 1 ? 'flex-1' : ''">
                        <div class="flex flex-col items-center">
                            <div class="w-[28px] h-[28px] rounded-full flex items-center justify-center text-xs font-semibold transition-all duration-300 flex-shrink-0"
                                 :class="step > idx + 1 ? 'bg-grn text-[#000]' : (step === idx + 1 ? 'bg-[#4a6cf7] text-[#fff]' : 'bg-[#1a1a1a] border border-[#252525] text-[#333]')"
                                 :style="step === idx + 1 ? 'box-shadow:0 0 12px rgba(74,108,247,.4)' : ''">
                                <template x-if="step > idx + 1">
                                    <i class="fa-solid fa-check" style="font-size:.6rem"></i>
                                </template>
                                <template x-if="step <= idx + 1">
                                    <span x-text="idx + 1"></span>
                                </template>
                            </div>
                            <span class="text-[.68rem] mt-1.5 font-medium whitespace-nowrap"
                                  :class="step >= idx + 1 ? 'text-blue2' : 'text-[#444]'" x-text="s"></span>
                        </div>
                        <template x-if="idx < steps.length - 1">
                            <div class="flex-1 mx-2 rounded-full transition-all duration-300" style="height:1.5px;margin-top:-18px"
                                 :style="step > idx + 1 ? 'background:#00d47c' : 'background:#1a1a1a'"></div>
                        </template>
                    </div>
                </template>
            </div>
        </div>

        <form method="POST" action="{{ route('completewithdrawal') }}" @submit="return validateFinal()">
            @csrf

            {{-- STEP 1: Select Method --}}
            <div x-show="step === 1"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0">
                <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
                    <div class="flex items-center gap-3 mb-[15px]">
                        <div class="w-[38px] h-[38px] rounded-[10px] flex items-center justify-center flex-shrink-0" style="background:rgba(74,108,247,.1)">
                            <i class="fa-solid fa-wallet text-blue2 text-[.9rem]"></i>
                        </div>
                        <div>
                            <p class="text-[.88rem] font-medium text-[#fff]">Select Withdrawal Method</p>
                            <p class="text-[.72rem] text-[#555]">Choose how you'd like to receive your funds</p>
                        </div>
                    </div>

                    <div class="space-y-[9px]">
                        @foreach($dmethods as $dmethod)
                        <label class="relative cursor-pointer block">
                            <input type="radio" name="method" value="{{ $dmethod->name }}"
                                   data-methodtype="{{ $dmethod->methodtype }}"
                                   data-charges-type="{{ $dmethod->charges_type }}"
                                   data-charges-amount="{{ $dmethod->charges_amount }}"
                                   data-minimum="{{ $dmethod->minimum }}"
                                   x-model="selectedMethod"
                                   @change="onMethodSelect($event.target)"
                                   class="sr-only peer">
                            <div class="p-[16px_15px] rounded-[13px] border transition-all duration-200 cursor-pointer
                                        peer-checked:border-[#4a6cf7] border-[#1e1e1e] hover:border-[#2a2a2a]"
                                 :class="selectedMethod === '{{ $dmethod->name }}' ? 'border-[#4a6cf7]' : ''"
                                 style="">
                                <div class="flex items-center gap-3">
                                    <div class="w-[44px] h-[44px] rounded-[12px] bg-[#1a1a1a] flex items-center justify-center flex-shrink-0 overflow-hidden">
                                        @if($dmethod->img_url)
                                            <img src="{{ asset($dmethod->img_url) }}" alt="{{ $dmethod->name }}" class="w-full h-full object-contain p-1" loading="lazy">
                                        @elseif(in_array(strtolower($dmethod->methodtype), ['crypto', 'bitcoin']))
                                            <i class="fa-solid fa-bitcoin-sign text-ylw text-[1rem]"></i>
                                        @else
                                            <i class="fa-solid fa-building-columns text-blue2 text-[.95rem]"></i>
                                        @endif
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-[.95rem] font-medium text-[#fff]">{{ $dmethod->name }}</p>
                                        <p class="text-[.72rem] text-[#555] mt-0.5">
                                            Fee: <span class="text-[#aaa]">{{ $dmethod->charges_type === 'percentage' ? $dmethod->charges_amount . '%' : \App\Helpers\CurrencyHelper::formatForUser($dmethod->charges_amount) }}</span>
                                            &middot; Min: <span class="text-[#aaa]">@money($dmethod->minimum)</span>
                                        </p>
                                    </div>
                                    <div class="w-5 h-5 rounded-full border-2 border-[#2a2a2a] flex items-center justify-center flex-shrink-0 peer-checked:border-[#4a6cf7]"
                                         :class="selectedMethod === '{{ $dmethod->name }}' ? 'border-[#4a6cf7]' : 'border-[#2a2a2a]'">
                                        <div class="w-2.5 h-2.5 rounded-full bg-[#4a6cf7] transition-all"
                                             :class="selectedMethod === '{{ $dmethod->name }}' ? 'opacity-100' : 'opacity-0'"></div>
                                    </div>
                                </div>
                            </div>
                        </label>
                        @endforeach
                    </div>

                    <p x-show="methodError" x-cloak class="text-[.74rem] text-red2 mt-3">Please select a withdrawal method.</p>
                </div>
            </div>

            {{-- STEP 2: Payment Details --}}
            <div x-show="step === 2" x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0">
                <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
                    <div class="flex items-center gap-3 mb-[15px]">
                        <div class="w-[38px] h-[38px] rounded-[10px] flex items-center justify-center flex-shrink-0" style="background:rgba(74,108,247,.1)">
                            <i class="fa-solid fa-address-card text-blue2 text-[.9rem]"></i>
                        </div>
                        <div>
                            <p class="text-[.88rem] font-medium text-[#fff]">Payment Details</p>
                            <p class="text-[.72rem] text-[#555]">Enter your <span x-text="selectedMethod" class="text-[#aaa]"></span> details</p>
                        </div>
                    </div>

                    {{-- Crypto --}}
                    <div x-show="methodType === 'crypto'" class="space-y-[9px]">
                        <div>
                            <label class="block text-[.72rem] uppercase tracking-[.07em] text-[#444] mb-[6px]">Wallet Address</label>
                            <input type="text" name="wallet_address" x-model="walletAddress"
                                   :placeholder="'Enter your ' + selectedMethod + ' wallet address'" autocomplete="off"
                                   class="w-full bg-[#111] border border-[#1e1e1e] rounded-[10px] px-[15px] py-[13px] text-[#fff] text-[.88rem] placeholder-[#333] focus:outline-none focus:border-[#2a2a2a] transition-colors">
                        </div>
                        <p x-show="detailsError" x-cloak class="text-[.74rem] text-red2">Please enter your wallet address.</p>
                    </div>

                    {{-- Bank --}}
                    <div x-show="methodType === 'currency'" class="space-y-[9px]">
                        <div>
                            <label class="block text-[.72rem] uppercase tracking-[.07em] text-[#444] mb-[6px]">Bank Name</label>
                            <input type="text" name="bankname" x-model="bankName" maxlength="100" autocomplete="off" placeholder="Enter your bank name"
                                   class="w-full bg-[#111] border border-[#1e1e1e] rounded-[10px] px-[15px] py-[13px] text-[#fff] text-[.88rem] placeholder-[#333] focus:outline-none focus:border-[#2a2a2a] transition-colors">
                        </div>
                        <div>
                            <label class="block text-[.72rem] uppercase tracking-[.07em] text-[#444] mb-[6px]">Account Name</label>
                            <input type="text" name="account_name" x-model="accountName" maxlength="100" autocomplete="off" placeholder="Name on your account"
                                   class="w-full bg-[#111] border border-[#1e1e1e] rounded-[10px] px-[15px] py-[13px] text-[#fff] text-[.88rem] placeholder-[#333] focus:outline-none focus:border-[#2a2a2a] transition-colors">
                        </div>
                        <div>
                            <label class="block text-[.72rem] uppercase tracking-[.07em] text-[#444] mb-[6px]">Account Number</label>
                            <input type="number" name="account_number" x-model="accountNumber" autocomplete="off" placeholder="Enter your account number"
                                   class="w-full bg-[#111] border border-[#1e1e1e] rounded-[10px] px-[15px] py-[13px] text-[#fff] text-[.88rem] placeholder-[#333] focus:outline-none focus:border-[#2a2a2a] transition-colors">
                        </div>
                        <div>
                            <label class="block text-[.72rem] uppercase tracking-[.07em] text-[#444] mb-[6px]">Routing Number / SWIFT Code</label>
                            <input type="text" name="swift_code" x-model="swiftCode" maxlength="50" autocomplete="off" placeholder="Enter routing number or SWIFT/BIC code"
                                   class="w-full bg-[#111] border border-[#1e1e1e] rounded-[10px] px-[15px] py-[13px] text-[#fff] text-[.88rem] placeholder-[#333] focus:outline-none focus:border-[#2a2a2a] transition-colors">
                        </div>
                        <p x-show="detailsError" x-cloak class="text-[.74rem] text-red2">Please fill in all bank details.</p>
                    </div>
                </div>
            </div>

            {{-- STEP 3: Amount --}}
            <div x-show="step === 3" x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0">
                <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
                    <div class="flex items-center gap-3 mb-[15px]">
                        <div class="w-[38px] h-[38px] rounded-[10px] flex items-center justify-center flex-shrink-0" style="background:rgba(74,108,247,.1)">
                            <i class="fa-solid fa-dollar-sign text-blue2 text-[.9rem]"></i>
                        </div>
                        <div>
                            <p class="text-[.88rem] font-medium text-[#fff]">Enter Amount</p>
                            <p class="text-[.72rem] text-[#555]">Available: <span class="text-grn font-medium">@money(Auth::user()->account_bal)</span></p>
                        </div>
                    </div>

                    <div class="space-y-[9px]">
                        <div>
                            <label class="block text-[.72rem] uppercase tracking-[.07em] text-[#444] mb-[6px]">Withdrawal Amount (@userCurrency)</label>
                            <div class="bg-[#0d0d0d] border border-[#1e1e1e] rounded-[14px] p-[15px_18px] transition-colors" id="amount-box">
                                <div class="flex items-center gap-2">
                                    <span class="font-sora text-[1.6rem] font-light text-[#333]">@userCurrency</span>
                                    <input type="number" name="amount" x-model="amount" placeholder="0.00" step="0.01" min="0" autocomplete="off"
                                           @input="calculateFees()"
                                           @focus="document.getElementById('amount-box').style.borderColor='rgba(74,108,247,.4)'"
                                           @blur="document.getElementById('amount-box').style.borderColor='#1e1e1e'"
                                           class="flex-1 bg-transparent font-sora text-[1.6rem] font-light text-[#fff] placeholder-[#333] focus:outline-none">
                                </div>
                            </div>
                        </div>

                        {{-- Fee Breakdown --}}
                        <div x-show="amount > 0" x-cloak class="bg-[#111] border border-[#1e1e1e] rounded-[12px] overflow-hidden">
                            <div class="flex justify-between p-[12px_14px] border-b border-[#161616]">
                                <span class="text-[.81rem] text-[#444]">Withdrawal Amount</span>
                                <span class="text-[.81rem] font-medium text-[#fff]">@userCurrency<span x-text="parseFloat(amount || 0).toFixed(2)"></span></span>
                            </div>
                            <div class="flex justify-between p-[12px_14px] border-b border-[#161616]">
                                <span class="text-[.81rem] text-[#444]">Fee (<span x-text="feeLabel"></span>)</span>
                                <span class="text-[.81rem] font-medium text-ylw">- @userCurrency<span x-text="fees.toFixed(2)"></span></span>
                            </div>
                            <div class="flex justify-between p-[12px_14px]">
                                <span class="text-[.88rem] font-medium text-[#aaa]">Total Deducted</span>
                                <span class="text-[.88rem] font-semibold text-[#fff]">@userCurrency<span x-text="totalDeducted.toFixed(2)"></span></span>
                            </div>
                        </div>

                        <p x-show="amountError" x-cloak class="text-[.74rem] text-red2" x-text="amountError"></p>
                    </div>
                </div>
            </div>

            {{-- STEP 4: Review --}}
            <div x-show="step === 4" x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0">
                <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] mb-[9px]">
                    <div class="flex items-center gap-3 mb-[15px]">
                        <div class="w-[38px] h-[38px] rounded-[10px] flex items-center justify-center flex-shrink-0" style="background:rgba(0,212,124,.1)">
                            <i class="fa-solid fa-circle-check text-grn text-[.9rem]"></i>
                        </div>
                        <div>
                            <p class="text-[.88rem] font-medium text-[#fff]">Review & Confirm</p>
                            <p class="text-[.72rem] text-[#555]">Please verify the details before submitting</p>
                        </div>
                    </div>

                    <div class="bg-[#111] border border-[#1e1e1e] rounded-[12px] overflow-hidden mb-[9px]">
                        <div class="flex justify-between p-[12px_14px] border-b border-[#161616]">
                            <span class="text-[.81rem] text-[#444]">Method</span>
                            <span class="text-[.81rem] font-medium text-[#fff]" x-text="selectedMethod"></span>
                        </div>
                        <div class="p-[12px_14px] border-b border-[#161616]" x-show="methodType === 'crypto'">
                            <span class="text-[.81rem] text-[#444]">Wallet Address</span>
                            <p class="text-[.78rem] font-mono text-[#aaa] mt-1 break-all" x-text="walletAddress"></p>
                        </div>
                        <div x-show="methodType === 'currency'" class="p-[12px_14px] border-b border-[#161616]">
                            <span class="text-[.81rem] text-[#444]">Bank Details</span>
                            <p class="text-[.81rem] font-medium text-[#fff] mt-0.5" x-text="bankName"></p>
                            <p class="text-[.74rem] text-[#555] mt-0.5"><span x-text="accountName"></span> &middot; <span x-text="accountNumber"></span></p>
                            <p class="text-[.74rem] text-[#555]" x-show="swiftCode">SWIFT/Routing: <span x-text="swiftCode" class="font-mono text-[#777]"></span></p>
                        </div>
                        <div class="flex justify-between p-[12px_14px] border-b border-[#161616]">
                            <span class="text-[.81rem] text-[#444]">Amount</span>
                            <span class="text-[.81rem] font-medium text-[#fff]">@userCurrency<span x-text="parseFloat(amount || 0).toFixed(2)"></span></span>
                        </div>
                        <div class="flex justify-between p-[12px_14px] border-b border-[#161616]">
                            <span class="text-[.81rem] text-[#444]">Fee</span>
                            <span class="text-[.81rem] font-medium text-ylw">- @userCurrency<span x-text="fees.toFixed(2)"></span></span>
                        </div>
                        <div class="flex justify-between p-[12px_14px] bg-[#0d0d0d]">
                            <span class="text-[.88rem] font-semibold text-[#aaa]">Total Deducted</span>
                            <span class="text-[.88rem] font-bold text-[#fff]">@userCurrency<span x-text="totalDeducted.toFixed(2)"></span></span>
                        </div>
                    </div>

                    <div class="rounded-[9px] p-[10px_12px] flex items-start gap-2.5" style="background:rgba(245,197,66,.04);border:1px solid rgba(245,197,66,.12)">
                        <i class="fa-solid fa-triangle-exclamation flex-shrink-0 mt-0.5" style="color:#f5c542;font-size:.85rem"></i>
                        <p class="text-[.74rem] text-[#777] leading-[1.55]">
                            By confirming, the total amount including fees will be deducted from your account. Withdrawal requests are processed during business hours.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Navigation Buttons --}}
            <div class="flex items-center justify-between gap-3 mt-[9px]">
                <button type="button" x-show="step > 1" @click="step--"
                        class="inline-flex items-center gap-2 px-5 py-[14px] rounded-[12px] border border-[#222] text-[.88rem] font-medium text-[#666] hover:opacity-[.88] transition-all">
                    <i class="fa-solid fa-arrow-left" style="font-size:.8rem"></i>
                    Back
                </button>
                <div x-show="step === 1" class="w-px"></div>

                <button type="button" x-show="step < 4" @click="nextStep()"
                        class="inline-flex items-center gap-2 px-6 py-[14px] rounded-[12px] bg-[#4a6cf7] text-[#fff] text-[.95rem] font-medium hover:opacity-[.88] transition-all ml-auto">
                    Continue
                    <i class="fa-solid fa-arrow-right" style="font-size:.8rem"></i>
                </button>

                <button type="submit" x-show="step === 4" x-cloak
                        class="inline-flex items-center gap-2 px-6 py-[14px] rounded-[12px] bg-grn text-[#000] text-[.95rem] font-medium hover:opacity-[.88] transition-all ml-auto">
                    <i class="fa-solid fa-check" style="font-size:.85rem"></i>
                    Confirm Withdrawal
                </button>
            </div>
        </form>
    </div>

@endsection

@push('scripts')
<script>
    function withdrawalWizard() {
        return {
            step: 1,
            steps: ['Method', 'Details', 'Amount', 'Review'],
            selectedMethod: '',
            methodType: '',
            chargesType: '',
            chargesAmount: 0,
            minimum: 0,
            walletAddress: '',
            bankName: '',
            accountName: '',
            accountNumber: '',
            swiftCode: '',
            amount: '',
            fees: 0,
            totalDeducted: 0,
            feeLabel: '',
            methodError: false,
            detailsError: false,
            amountError: '',

            onMethodSelect(el) {
                this.methodType = el.getAttribute('data-methodtype');
                this.chargesType = el.getAttribute('data-charges-type');
                this.chargesAmount = parseFloat(el.getAttribute('data-charges-amount')) || 0;
                this.minimum = parseFloat(el.getAttribute('data-minimum')) || 0;
                this.methodError = false;
                this.calculateFees();
            },

            calculateFees() {
                const amt = parseFloat(this.amount) || 0;
                if (this.chargesType === 'percentage') {
                    this.fees = amt * this.chargesAmount / 100;
                    this.feeLabel = this.chargesAmount + '%';
                } else {
                    this.fees = this.chargesAmount;
                    this.feeLabel = 'fixed';
                }
                this.totalDeducted = amt + this.fees;
            },

            nextStep() {
                if (this.step === 1) {
                    if (!this.selectedMethod) { this.methodError = true; return; }
                    this.methodError = false;
                }
                if (this.step === 2) {
                    if (this.methodType === 'crypto' && !this.walletAddress.trim()) { this.detailsError = true; return; }
                    if (this.methodType === 'currency' && (!this.bankName.trim() || !this.accountName.trim() || !this.accountNumber || !this.swiftCode.trim())) { this.detailsError = true; return; }
                    this.detailsError = false;
                }
                if (this.step === 3) {
                    const amt = parseFloat(this.amount) || 0;
                    if (amt <= 0) { this.amountError = 'Please enter a valid amount.'; return; }
                    if (amt < this.minimum) { this.amountError = 'Minimum withdrawal is @userCurrency' + this.minimum.toFixed(2); return; }
                    this.amountError = '';
                    this.calculateFees();
                }
                this.step++;
            },

            validateFinal() {
                return this.step === 4 && this.selectedMethod && this.amount > 0;
            }
        };
    }
</script>
@endpush
