@extends('layouts.admin-dash')
@section('title', $title ?? 'Conversion Records')

@section('content')
    <x-admin.page-header title="Conversion Records" subtitle="All crypto conversions performed by platform users." />

    @if (session('success'))
        <x-admin.alert type="success" :dismissible="true" class="mt-4">{{ session('success') }}</x-admin.alert>
    @endif

    <x-admin.table-card class="mt-4">
        <table class="w-full">
            <thead>
                <tr>
                    <th class="bg-surface-alt px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left border-b border-border">#</th>
                    <th class="bg-surface-alt px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left border-b border-border">User</th>
                    <th class="bg-surface-alt px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left border-b border-border">From</th>
                    <th class="bg-surface-alt px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left border-b border-border">To</th>
                    <th class="bg-surface-alt px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left border-b border-border">Amount</th>
                    <th class="bg-surface-alt px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left border-b border-border">Received</th>
                    <th class="bg-surface-alt px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left border-b border-border">Fee</th>
                    <th class="bg-surface-alt px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left border-b border-border">Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($conversions as $rec)
                    <tr class="hover:bg-surface-alt/50 transition-colors">
                        <td class="px-4 py-3.5 text-sm text-content-secondary border-b border-border">
                            {{ $loop->iteration + ($conversions->currentPage() - 1) * $conversions->perPage() }}
                        </td>
                        <td class="px-4 py-3.5 text-sm font-medium text-content border-b border-border">
                            @if($rec->user)
                                <a href="{{ route('viewuser', $rec->user->id) }}"
                                   class="text-primary hover:underline">{{ $rec->user->name }}</a>
                                <div class="text-xs text-content-muted mt-0.5">{{ $rec->user->email }}</div>
                            @else
                                <span class="text-content-muted italic">Deleted</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-sm text-content border-b border-border">
                            <x-admin.badge type="neutral">{{ strtoupper($rec->source) }}</x-admin.badge>
                        </td>
                        <td class="px-4 py-3.5 text-sm text-content border-b border-border">
                            <x-admin.badge type="info">{{ strtoupper($rec->dest) }}</x-admin.badge>
                        </td>
                        <td class="px-4 py-3.5 text-sm text-content font-medium border-b border-border">
                            {{ number_format($rec->amount, 6) }} {{ strtoupper($rec->source) }}
                        </td>
                        <td class="px-4 py-3.5 text-sm font-medium border-b border-border text-green-400">
                            {{ number_format($rec->quantity, 6) }} {{ strtoupper($rec->dest) }}
                        </td>
                        <td class="px-4 py-3.5 text-sm text-content-secondary border-b border-border">
                            @if($rec->fee_amount)
                                {{ number_format($rec->fee_amount, 6) }}
                                @if($rec->fee_percentage)
                                    <span class="text-xs text-content-muted">({{ $rec->fee_percentage }}%)</span>
                                @endif
                            @else
                                <span class="text-content-muted">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-sm text-content-secondary border-b border-border">
                            {{ $rec->created_at?->format('M d, Y H:i') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-12 text-center text-content-muted text-sm">
                            No conversion records found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($conversions->hasPages())
            <div class="px-4 py-3 border-t border-border">{{ $conversions->links() }}</div>
        @endif
    </x-admin.table-card>
@endsection
