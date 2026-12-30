{{-- Portfolio Tab: Loans --}}

{{-- Stats --}}
<div class="grid grid-cols-2 gap-[9px] mb-[9px]">
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Active Loans</div>
        <div class="font-sora font-bold text-[1.2rem] text-white">{{ $activeLoans->count() }}</div>
    </div>
    <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Outstanding</div>
        <div class="font-sora font-bold text-[1.2rem] text-red2">@money($totalLoanOutstanding)</div>
    </div>
    <div class="col-span-2 bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
        <div class="text-[.68rem] text-[#444] uppercase tracking-[.07em] mb-[6px]">Total Repaid</div>
        <div class="font-sora font-bold text-[1.2rem] text-grn">@money($activeLoans->sum('total_repaid'))</div>
    </div>
</div>

@if($activeLoans->count() > 0)
    <div class="space-y-[9px]">
        @foreach($activeLoans as $loan)
            @php
                $progress = $loan->progress_percentage ?? 0;
                $remaining = $loan->total_repayable - $loan->total_repaid;
                $isOverdue = $loan->is_overdue ?? false;
            @endphp
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                <div class="flex items-start justify-between gap-3 mb-[12px]">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-medium text-[.9rem] text-white">@money($loan->amount) Loan</span>
                            <span class="px-2 py-0.5 text-[.65rem] font-semibold rounded-full {{ $isOverdue ? 'bg-[rgba(255,69,96,.1)] text-red2 border border-[rgba(255,69,96,.2)]' : 'bg-[rgba(0,212,124,.1)] text-grn border border-[rgba(0,212,124,.2)]' }}">
                                {{ $isOverdue ? 'Overdue' : ucfirst($loan->status) }}
                            </span>
                        </div>
                        <div class="text-[.72rem] text-[#444] mt-0.5">{{ number_format($loan->interest_rate, 1) }}% interest &middot; {{ $loan->duration ?? '—' }} months</div>
                    </div>
                    <div class="text-right shrink-0">
                        <div class="text-[.68rem] text-[#444] mb-0.5">Remaining</div>
                        <div class="font-sora font-bold text-[1.1rem] text-white">@money($remaining)</div>
                    </div>
                </div>
                <div class="mb-[12px]">
                    <div class="flex items-center justify-between text-[.72rem] mb-1.5">
                        <span class="text-[#aaa]">Repayment Progress</span>
                        <span class="text-white font-medium">{{ number_format($progress, 1) }}%</span>
                    </div>
                    <div class="w-full h-[6px] rounded-full bg-[#1a1a1a] overflow-hidden">
                        <div class="h-full rounded-full transition-all duration-300 {{ $isOverdue ? 'bg-red2' : 'bg-[#4a6cf7]' }}"
                             style="width: {{ min($progress, 100) }}%"></div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-[9px] text-[.78rem]">
                    <div>
                        <div class="text-[#444] mb-0.5">Total Repayable</div>
                        <div class="text-white font-medium">@money($loan->total_repayable)</div>
                    </div>
                    <div>
                        <div class="text-[#444] mb-0.5">Repaid</div>
                        <div class="text-grn font-medium">@money($loan->total_repaid)</div>
                    </div>
                    <div>
                        <div class="text-[#444] mb-0.5">Next Payment</div>
                        <div class="{{ $isOverdue ? 'text-red2 font-medium' : 'text-[#aaa]' }}">
                            {{ $loan->next_payment_date ? \Carbon\Carbon::parse($loan->next_payment_date)->format('M d, Y') : '—' }}
                        </div>
                    </div>
                    <div>
                        <div class="text-[#444] mb-0.5">Maturity</div>
                        <div class="text-[#aaa]">{{ $loan->maturity_date ? \Carbon\Carbon::parse($loan->maturity_date)->format('M d, Y') : '—' }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    @include('user.trades.partials.empty-state', [
        'icon' => 'hand',
        'title' => 'No active loans',
        'message' => 'You don\'t have any outstanding loans.',
        'actionUrl' => route('loans.create'),
        'actionLabel' => 'Apply for Loan',
    ])
@endif


