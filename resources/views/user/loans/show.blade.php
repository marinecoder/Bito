@extends('layouts.dash1')
@section('title', $title)
@section('content')

    <x-danger-alert />
    <x-success-alert />
    <x-error-alert />

    @include('user.partials.ticker-tape')
    @include('user.partials.quick-nav')

    <div class="inner-page">

        {{-- Page Header --}}
        <div class="inner-hdr" style="justify-content:space-between;">
            <div class="flex items-center gap-3">
                <a href="{{ route('loans.my') }}" class="inner-back"><i class="fa-solid fa-chevron-left"></i></a>
                <div>
                    <div class="inner-title">{{ $title }}</div>
                    <p style="font-size:.78rem;color:#555;margin-top:2px;">
                        {{ $loan->loanPlan->name ?? 'Legacy Loan' }}
                        &middot;
                        @php
                            $statusColors = [
                                'pending'   => 'bg-[rgba(245,197,66,.1)] text-ylw',
                                'active'    => 'bg-[rgba(74,108,247,.1)] text-blue2',
                                'repaying'  => 'bg-[rgba(74,108,247,.1)] text-blue2',
                                'completed' => 'bg-[rgba(0,212,124,.1)] text-grn',
                                'rejected'  => 'bg-[rgba(255,69,96,.1)] text-red2',
                                'defaulted' => 'bg-[rgba(255,69,96,.1)] text-red2',
                                'cancelled' => 'bg-[rgba(85,85,85,.1)] text-[#555]',
                            ];
                            $color = $statusColors[$loan->status] ?? 'bg-[rgba(85,85,85,.1)] text-[#555]';
                        @endphp
                        <span class="px-2.5 py-1 rounded-full {{ $color }}" style="font-size:.72rem;font-weight:500;">{{ ucfirst($loan->status) }}</span>
                    </p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-[18px]">

            {{-- Left: Loan Summary --}}
            <div class="lg:col-span-2 space-y-[18px]">

                {{-- Rejection Notice --}}
                @if($loan->status === 'rejected' && $loan->rejection_reason)
                    <div class="rounded-[13px] p-4" style="background:rgba(255,69,96,.05);border:1px solid rgba(255,69,96,.15);">
                        <h4 style="font-size:.82rem;font-weight:600;color:#ff4560;margin-bottom:4px;">Application Rejected</h4>
                        <p style="font-size:.82rem;color:rgba(255,69,96,.7);">{{ $loan->rejection_reason }}</p>
                    </div>
                @endif

                {{-- Loan Details Card --}}
                <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                    <p style="font-size:.68rem;font-weight:500;color:#444;text-transform:uppercase;letter-spacing:.07em;margin-bottom:14px;">Loan Details</p>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4" style="font-size:.82rem;">
                        <div>
                            <p class="text-[#555]">Requested Amount</p>
                            <p class="font-medium text-white">@money($loan->amount)</p>
                        </div>
                        @if($loan->approved_amount)
                        <div>
                            <p class="text-[#555]">Approved Amount</p>
                            <p class="font-medium text-white">@money($loan->approved_amount)</p>
                        </div>
                        @endif
                        <div>
                            <p class="text-[#555]">Duration</p>
                            <p class="font-medium text-white">{{ $loan->duration }} months</p>
                        </div>
                        @if($loan->interest_rate)
                        <div>
                            <p class="text-[#555]">Interest Rate</p>
                            <p class="font-medium text-white">{{ $loan->interest_rate }}% {{ ucfirst($loan->interest_type ?? '') }}</p>
                        </div>
                        @endif
                        @if($loan->processing_fee)
                        <div>
                            <p class="text-[#555]">Processing Fee</p>
                            <p class="font-medium text-white">@money($loan->processing_fee)</p>
                        </div>
                        @endif
                        @if($loan->total_repayable)
                        <div>
                            <p class="text-[#555]">Total Repayable</p>
                            <p class="font-bold text-white">@money($loan->total_repayable)</p>
                        </div>
                        @endif
                        @if($loan->disbursed_at)
                        <div>
                            <p class="text-[#555]">Disbursed</p>
                            <p class="font-medium text-white">{{ $loan->disbursed_at->format('M d, Y') }}</p>
                        </div>
                        @endif
                        @if($loan->maturity_date)
                        <div>
                            <p class="text-[#555]">Maturity Date</p>
                            <p class="font-medium text-white">{{ $loan->maturity_date->format('M d, Y') }}</p>
                        </div>
                        @endif
                        <div>
                            <p class="text-[#555]">Applied</p>
                            <p class="font-medium text-white">{{ $loan->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>
                    @if($loan->purpose)
                        <div class="mt-4 pt-4 border-t border-[#1e1e1e]">
                            <p class="text-[#555]" style="font-size:.78rem;">Purpose</p>
                            <p class="text-white mt-1" style="font-size:.82rem;">{{ $loan->purpose }}</p>
                        </div>
                    @endif
                </div>

                {{-- Repayment Schedule --}}
                @if($loan->repaymentSchedules->count() > 0)
                <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
                    <div class="px-5 py-4 border-b border-[#1e1e1e]">
                        <p style="font-size:.68rem;font-weight:500;color:#444;text-transform:uppercase;letter-spacing:.07em;">Repayment Schedule</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full" style="font-size:.82rem;">
                            <thead>
                                <tr class="border-b border-[#1e1e1e]">
                                    <th class="px-5 py-3 text-left text-[#444]" style="font-size:.68rem;font-weight:500;text-transform:uppercase;">#</th>
                                    <th class="px-5 py-3 text-left text-[#444]" style="font-size:.68rem;font-weight:500;text-transform:uppercase;">Due Date</th>
                                    <th class="px-5 py-3 text-left text-[#444]" style="font-size:.68rem;font-weight:500;text-transform:uppercase;">Principal</th>
                                    <th class="px-5 py-3 text-left text-[#444]" style="font-size:.68rem;font-weight:500;text-transform:uppercase;">Interest</th>
                                    <th class="px-5 py-3 text-left text-[#444]" style="font-size:.68rem;font-weight:500;text-transform:uppercase;">Total</th>
                                    <th class="px-5 py-3 text-left text-[#444]" style="font-size:.68rem;font-weight:500;text-transform:uppercase;">Late Fee</th>
                                    <th class="px-5 py-3 text-left text-[#444]" style="font-size:.68rem;font-weight:500;text-transform:uppercase;">Status</th>
                                    <th class="px-5 py-3 text-left text-[#444]"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#1e1e1e]">
                                @foreach($loan->repaymentSchedules as $schedule)
                                    @php
                                        $rowStyle = match($schedule->status) {
                                            'paid'    => 'background:rgba(0,212,124,.02)',
                                            'overdue' => 'background:rgba(255,69,96,.02)',
                                            'due'     => 'background:rgba(245,197,66,.02)',
                                            'partial' => 'background:rgba(74,108,247,.02)',
                                            default   => '',
                                        };
                                        $schedStatusColor = match($schedule->status) {
                                            'paid'    => 'bg-[rgba(0,212,124,.1)] text-grn',
                                            'overdue' => 'bg-[rgba(255,69,96,.1)] text-red2',
                                            'due'     => 'bg-[rgba(245,197,66,.1)] text-ylw',
                                            'partial' => 'bg-[rgba(74,108,247,.1)] text-blue2',
                                            default   => 'bg-[rgba(85,85,85,.1)] text-[#555]',
                                        };
                                    @endphp
                                    <tr style="{{ $rowStyle }}" class="hover:bg-[rgba(22,22,22,0.5)] transition-all">
                                        <td class="px-5 py-3 text-[#555]">{{ $schedule->installment_number }}</td>
                                        <td class="px-5 py-3 text-white">{{ $schedule->due_date->format('M d, Y') }}</td>
                                        <td class="px-5 py-3 text-white">@money($schedule->principal_amount)</td>
                                        <td class="px-5 py-3 text-white">@money($schedule->interest_amount)</td>
                                        <td class="px-5 py-3 font-medium text-white">@money($schedule->total_amount)</td>
                                        <td class="px-5 py-3 text-white">
                                            @if($schedule->late_fee > 0)
                                                <span class="text-red2">@money($schedule->late_fee)</span>
                                            @else
                                                �
                                            @endif
                                        </td>
                                        <td class="px-5 py-3">
                                            <span class="px-2 py-0.5 rounded-full {{ $schedStatusColor }}" style="font-size:.72rem;font-weight:500;">
                                                {{ ucfirst($schedule->status) }}
                                            </span>
                                        </td>
                                        <td class="px-5 py-3">
                                            @if(in_array($schedule->status, ['due', 'overdue', 'upcoming', 'partial']) && in_array($loan->status, ['active', 'repaying']))
                                                <div x-data="{ showPayModal: false }">
                                                    <button @click="showPayModal = true"
                                                            style="padding:6px 12px;border-radius:8px;background:#4a6cf7;color:#fff;font-size:.72rem;font-weight:500;border:none;cursor:pointer;">
                                                        Pay @money($schedule->total_due)
                                                    </button>

                                                    <template x-teleport="body">
                                                        <div x-show="showPayModal" x-cloak
                                                             class="fixed inset-0 z-50 flex items-center justify-center p-4"
                                                             @keydown.escape.window="showPayModal = false">
                                                            <div class="fixed inset-0" style="background:rgba(0,0,0,.72);backdrop-filter:blur(4px);" @click="showPayModal = false"></div>
                                                            <div class="relative w-full max-w-lg max-h-[90vh] overflow-y-auto z-10"
                                                                 style="background:#0d0d0d;border:1px solid #1e1e1e;border-radius:14px;"
                                                                 @click.stop>
                                                                <div class="px-5 py-4 flex items-center justify-between" style="border-bottom:1px solid #161616;">
                                                                    <div>
                                                                        <h3 style="font-size:.95rem;font-weight:500;color:#fff;">Pay Installment #{{ $schedule->installment_number }}</h3>
                                                                        <p style="font-size:.78rem;color:#aaa;margin-top:2px;">Amount due: <span class="text-blue2 font-semibold">@money($schedule->total_due)</span></p>
                                                                    </div>
                                                                    <button @click="showPayModal = false" class="text-[#555] hover:text-white transition-all">
                                                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                                    </button>
                                                                </div>
                                                                <div class="p-5 space-y-5">
                                                                    <div class="rounded-[10px] border border-[#1e1e1e] p-4">
                                                                        <h4 style="font-size:.82rem;font-weight:600;color:#fff;margin-bottom:8px;">Pay from Account Balance</h4>
                                                                        <p style="font-size:.78rem;color:#aaa;margin-bottom:12px;">
                                                                            Available balance: <span class="font-medium text-white">@money(auth()->user()->available_bal)</span>
                                                                        </p>
                                                                        <form action="{{ route('loans.repay', $loan) }}" method="POST"
                                                                              onsubmit="return confirm('Deduct {{ \App\Helpers\CurrencyHelper::formatForUser($schedule->total_due) }} from your account balance?')">
                                                                            @csrf
                                                                            <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">
                                                                            <button type="submit"
                                                                                    style="width:100%;padding:11px;border-radius:10px;background:#4a6cf7;color:#fff;font-size:.82rem;font-weight:500;border:none;cursor:pointer;{{ auth()->user()->available_bal < $schedule->total_due ? 'opacity:.5;cursor:not-allowed;' : '' }}"
                                                                                    {{ auth()->user()->available_bal < $schedule->total_due ? 'disabled' : '' }}>
                                                                                Pay @money($schedule->total_due) from Balance
                                                                            </button>
                                                                        </form>
                                                                        @if(auth()->user()->available_bal < $schedule->total_due)
                                                                            <p style="font-size:.72rem;color:#ff4560;margin-top:8px;">Insufficient balance. Use the deposit option below.</p>
                                                                        @endif
                                                                    </div>

                                                                    <div class="flex items-center gap-3">
                                                                        <div class="flex-1 border-t border-[#1e1e1e]"></div>
                                                                        <span style="font-size:.68rem;color:#555;text-transform:uppercase;letter-spacing:.07em;">or</span>
                                                                        <div class="flex-1 border-t border-[#1e1e1e]"></div>
                                                                    </div>

                                                                    <div class="rounded-[10px] border border-[#1e1e1e] p-4" x-data="{ selectedMethod: null }">
                                                                        <h4 style="font-size:.82rem;font-weight:600;color:#fff;margin-bottom:8px;">Pay via New Deposit</h4>
                                                                        <p style="font-size:.78rem;color:#aaa;margin-bottom:12px;">
                                                                            Make a deposit using one of the methods below. Your loan payment will be applied once admin verifies the deposit.
                                                                        </p>
                                                                        @if($dmethods->count() > 0)
                                                                            <form action="{{ route('loans.repay-deposit', $loan) }}" method="POST">
                                                                                @csrf
                                                                                <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">
                                                                                <input type="hidden" name="payment_method" x-model="selectedMethod">
                                                                                <div class="grid grid-cols-2 gap-2 mb-3">
                                                                                    @foreach($dmethods as $dm)
                                                                                        <button type="button"
                                                                                                @click="selectedMethod = '{{ $dm->id }}'"
                                                                                                :class="selectedMethod == '{{ $dm->id }}' ? 'border-brand-blue bg-[rgba(74,108,247,.1)] ring-1 ring-brand-blue' : 'border-[#1e1e1e] hover:border-[#2a2a2a]'"
                                                                                                class="flex items-center gap-2 p-3 rounded-[10px] border transition-all text-left">
                                                                                            @if($dm->img_url)
                                                                                                <img src="{{ asset($dm->img_url) }}" alt="{{ $dm->name }}" class="w-8 h-8 rounded object-contain bg-[#161616] p-0.5">
                                                                                            @else
                                                                                                <div class="w-8 h-8 rounded bg-[#161616] flex items-center justify-center">
                                                                                                    <i class="fa-solid fa-money-bill" style="font-size:.72rem;color:#555;"></i>
                                                                                                </div>
                                                                                            @endif
                                                                                            <span class="truncate text-white" style="font-size:.72rem;font-weight:500;">{{ $dm->name }}</span>
                                                                                        </button>
                                                                                    @endforeach
                                                                                </div>
                                                                                <button type="submit"
                                                                                        x-bind:disabled="!selectedMethod"
                                                                                        :style="selectedMethod ? 'background:#4a6cf7;cursor:pointer;' : 'background:#161616;cursor:not-allowed;opacity:.5;'"
                                                                                        style="width:100%;padding:11px;border-radius:10px;color:#fff;font-size:.82rem;font-weight:500;border:none;">
                                                                                    Continue to Payment
                                                                                </button>
                                                                            </form>
                                                                        @else
                                                                            <p style="font-size:.72rem;color:#555;">No deposit methods available.</p>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </template>
                                                </div>
                                            @elseif($schedule->status === 'paid')
                                                <span class="text-[#555]" style="font-size:.72rem;">{{ $schedule->paid_at ? $schedule->paid_at->format('M d') : '' }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif
            </div>

            {{-- Right: Progress & Summary --}}
            <div class="space-y-[9px]">
                @if($loan->total_repayable > 0)
                <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                    <p style="font-size:.68rem;font-weight:500;color:#444;text-transform:uppercase;letter-spacing:.07em;margin-bottom:14px;">Repayment Progress</p>
                    <div class="flex items-center justify-center mb-4">
                        <div class="relative w-32 h-32">
                            <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                                <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                      fill="none" stroke="#1a1a1a" stroke-width="3"/>
                                <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                      fill="none" stroke="#4a6cf7" stroke-width="3"
                                      stroke-dasharray="{{ $loan->progress_percentage }}, 100"/>
                            </svg>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <span class="font-sora font-bold text-white" style="font-size:1.1rem;">{{ $loan->progress_percentage }}%</span>
                            </div>
                        </div>
                    </div>
                    <div class="space-y-2" style="font-size:.82rem;">
                        <div class="flex justify-between">
                            <span class="text-[#555]">Paid</span>
                            <span class="text-grn font-medium">@money($loan->total_repaid)</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-[#555]">Remaining</span>
                            <span class="text-white font-medium">@money($loan->remaining_balance)</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-[#555]">Total</span>
                            <span class="text-white font-medium">@money($loan->total_repayable)</span>
                        </div>
                    </div>
                </div>
                @endif

                @if($loan->next_installment && in_array($loan->status, ['active', 'repaying']))
                <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                    <p style="font-size:.68rem;font-weight:500;color:#444;text-transform:uppercase;letter-spacing:.07em;margin-bottom:10px;">Next Payment</p>
                    <p class="font-sora font-bold text-white" style="font-size:1.2rem;">@money($loan->next_installment->total_due)</p>
                    <p class="text-[#aaa]" style="font-size:.82rem;">Due {{ $loan->next_installment->due_date->format('M d, Y') }}</p>
                    @if($loan->next_installment->due_date->isPast())
                        <p class="text-red2 font-medium" style="font-size:.72rem;margin-top:4px;">Overdue</p>
                    @elseif($loan->next_installment->due_date->diffInDays(now()) <= 7)
                        <p class="text-ylw" style="font-size:.72rem;margin-top:4px;">Due in {{ $loan->next_installment->due_date->diffInDays(now()) }} days</p>
                    @endif
                </div>
                @endif

                @if($loan->status === 'completed')
                <div class="rounded-[13px] p-5 text-center" style="background:rgba(0,212,124,.05);border:1px solid rgba(0,212,124,.2);">
                    <p class="text-grn font-semibold" style="font-size:.88rem;">Loan Fully Repaid</p>
                    <p style="font-size:.72rem;color:rgba(0,212,124,.6);margin-top:4px;">All installments have been paid</p>
                </div>
                @endif
            </div>
        </div>

    </div>

@endsection