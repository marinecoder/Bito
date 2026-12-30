@extends('layouts.dash1')
@section('title', $title)
@section('content')

    <x-danger-alert />
    <x-success-alert />
    <x-error-alert />

    @include('user.partials.ticker-tape')
    @include('user.partials.quick-nav')

    <div class="inner-page">

        <div class="inner-hdr" style="justify-content:space-between;">
            <div>
                <div class="inner-title">My Loans</div>
                <p style="font-size:.78rem;color:#555;margin-top:2px;">Track and manage your loan applications</p>
            </div>
            <a href="{{ route('loans.create') }}"
               style="display:inline-flex;align-items:center;gap:6px;padding:10px 16px;border-radius:10px;background:#4a6cf7;color:#fff;font-size:.82rem;font-weight:500;text-decoration:none;"
               onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">
                Apply for Loan
            </a>
        </div>

        {{-- Stats Cards --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-[9px] mb-[18px]">
            @include('user.partials.stat-card', ['label' => 'Active Loans', 'value' => $stats['active_count'], 'icon' => 'wallet'])
            @include('user.partials.stat-card', ['label' => 'Total Borrowed', 'value' => \App\Helpers\CurrencyHelper::formatForUser($stats['total_borrowed']), 'icon' => 'wallet'])
            @include('user.partials.stat-card', ['label' => 'Total Repaid', 'value' => \App\Helpers\CurrencyHelper::formatForUser($stats['total_repaid']), 'icon' => 'wallet'])
            @include('user.partials.stat-card', ['label' => 'Pending', 'value' => $stats['pending_count'], 'icon' => 'wallet'])
        </div>

        {{-- Loans Table --}}
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full" style="font-size:.82rem;">
                    <thead>
                        <tr class="border-b border-[#1e1e1e]">
                            <th class="px-5 py-3 text-left text-[#444]" style="font-size:.68rem;font-weight:500;text-transform:uppercase;letter-spacing:.07em;">#</th>
                            <th class="px-5 py-3 text-left text-[#444]" style="font-size:.68rem;font-weight:500;text-transform:uppercase;letter-spacing:.07em;">Plan</th>
                            <th class="px-5 py-3 text-left text-[#444]" style="font-size:.68rem;font-weight:500;text-transform:uppercase;letter-spacing:.07em;">Amount</th>
                            <th class="px-5 py-3 text-left text-[#444]" style="font-size:.68rem;font-weight:500;text-transform:uppercase;letter-spacing:.07em;">Duration</th>
                            <th class="px-5 py-3 text-left text-[#444]" style="font-size:.68rem;font-weight:500;text-transform:uppercase;letter-spacing:.07em;">Repayment</th>
                            <th class="px-5 py-3 text-left text-[#444]" style="font-size:.68rem;font-weight:500;text-transform:uppercase;letter-spacing:.07em;">Status</th>
                            <th class="px-5 py-3 text-left text-[#444]" style="font-size:.68rem;font-weight:500;text-transform:uppercase;letter-spacing:.07em;">Date</th>
                            <th class="px-5 py-3 text-left text-[#444]"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#1e1e1e]">
                        @forelse($loans as $loan)
                            <tr class="hover:bg-[rgba(22,22,22,0.5)] transition-all">
                                <td class="px-5 py-3 text-[#555]">{{ $loop->iteration }}</td>
                                <td class="px-5 py-3 text-white">{{ $loan->loanPlan->name ?? 'Legacy' }}</td>
                                <td class="px-5 py-3 font-medium text-white">
                                    @money($loan->approved_amount ?? $loan->amount)
                                </td>
                                <td class="px-5 py-3 text-white">{{ $loan->duration }} mo</td>
                                <td class="px-5 py-3">
                                    @if($loan->total_repayable > 0)
                                        <div class="flex items-center space-x-2">
                                            <div class="flex-1 h-1.5 rounded-full bg-[#161616] overflow-hidden">
                                                <div class="h-full rounded-full bg-brand-blue" style="width: {{ $loan->progress_percentage }}%"></div>
                                            </div>
                                            <span class="text-[#555]" style="font-size:.72rem;">{{ $loan->progress_percentage }}%</span>
                                        </div>
                                    @else
                                        <span class="text-[#555]" style="font-size:.72rem;">�</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3">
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
                                    <span class="px-2.5 py-1 rounded-full {{ $color }}" style="font-size:.72rem;font-weight:500;">
                                        {{ ucfirst($loan->status) }}
                                    </span>
                                    @if($loan->is_overdue)
                                        <span class="ml-1 px-2 py-0.5 rounded-full bg-[rgba(255,69,96,.1)] text-red2" style="font-size:.72rem;font-weight:500;">Overdue</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-[#555]" style="font-size:.72rem;">{{ $loan->created_at->format('M d, Y') }}</td>
                                <td class="px-5 py-3">
                                    <a href="{{ route('loans.show', $loan) }}" class="text-blue2 hover:text-brand-blue" style="font-size:.72rem;font-weight:500;text-decoration:none;">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-5 py-8 text-center text-[#555]" style="font-size:.82rem;">
                                    No loan applications yet.
                                    <a href="{{ route('loans.create') }}" class="text-blue2 hover:underline">Apply for your first loan</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

@endsection