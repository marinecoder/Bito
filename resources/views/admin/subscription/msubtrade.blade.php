@extends('layouts.admin-dash')
@section('title', $title ?? 'Managed Accounts')

@section('content')
    <x-admin.page-header title="Managed Trading Accounts" subtitle="MT4 / MT5 account management subscriptions submitted by clients." />

    @if (session('success'))
        <x-admin.alert type="success" :dismissible="true" class="mt-4">{{ session('success') }}</x-admin.alert>
    @endif
    @if (session('message'))
        <x-admin.alert type="info" :dismissible="true" class="mt-4">{{ session('message') }}</x-admin.alert>
    @endif

    <div class="mt-6">
        <x-admin.table-card title="Subscriptions">
            <table class="w-full">
                <thead>
                    <tr class="bg-surface-alt">
                        <th class="px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left border-b border-border">#</th>
                        <th class="px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left border-b border-border">Client</th>
                        <th class="px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left border-b border-border">MT4 ID</th>
                        <th class="px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left border-b border-border">Account</th>
                        <th class="px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left border-b border-border">Server</th>
                        <th class="px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left border-b border-border">Duration</th>
                        <th class="px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left border-b border-border">Status</th>
                        <th class="px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left border-b border-border">Expires</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subscriptions as $sub)
                        <tr class="border-b border-border last:border-0 hover:bg-surface-alt/50 transition-colors">
                            <td class="px-4 py-3.5 text-sm text-content-secondary">{{ $loop->iteration + ($subscriptions->currentPage() - 1) * $subscriptions->perPage() }}</td>
                            <td class="px-4 py-3.5 text-sm">
                                <div class="font-medium text-content">{{ optional($sub->tuser)->name ?? 'Unknown' }}</div>
                                <div class="text-xs text-content-muted">{{ optional($sub->tuser)->email }}</div>
                            </td>
                            <td class="px-4 py-3.5 text-sm font-medium text-content">{{ $sub->mt4_id }}</td>
                            <td class="px-4 py-3.5 text-sm text-content-secondary">
                                {{ $sub->account_name }}<br>
                                <span class="text-xs text-content-muted">{{ $sub->account_type }} · {{ $sub->currency }} · {{ $sub->leverage }}</span>
                            </td>
                            <td class="px-4 py-3.5 text-sm text-content-secondary">{{ $sub->server }}</td>
                            <td class="px-4 py-3.5 text-sm text-content-secondary">{{ $sub->duration }}</td>
                            <td class="px-4 py-3.5">
                                @if(in_array(strtolower((string) $sub->status), ['active', 'approved']))
                                    <x-admin.badge type="success">{{ ucfirst($sub->status) }}</x-admin.badge>
                                @elseif(in_array(strtolower((string) $sub->status), ['expired', 'cancelled', 'rejected']))
                                    <x-admin.badge type="danger">{{ ucfirst($sub->status) }}</x-admin.badge>
                                @else
                                    <x-admin.badge type="warning">{{ ucfirst($sub->status ?? 'pending') }}</x-admin.badge>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-sm text-content-secondary">
                                {{ $sub->end_date ? $sub->end_date->format('M d, Y') : '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-10 text-center text-sm text-content-muted">No managed account subscriptions found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </x-admin.table-card>

        <div class="mt-4">
            {{ $subscriptions->links() }}
        </div>
    </div>
@endsection
