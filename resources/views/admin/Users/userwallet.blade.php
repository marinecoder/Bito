@extends('layouts.admin-dash')
@section('title', $title ?? 'User Wallet')

@section('content')
    <x-admin.page-header title="User Wallet: {{ $user->name }}" subtitle="{{ $user->email }}">
        <x-slot name="actions">
            <a href="{{ route('viewuser', $user->id) }}"
               class="inline-flex items-center gap-2 bg-surface-alt text-content border border-border hover:bg-border rounded-lg px-4 py-2 text-sm font-medium transition-colors">
                Back to User
            </a>
        </x-slot>
    </x-admin.page-header>

    @if (session('success'))
        <x-admin.alert type="success" :dismissible="true" class="mt-4">{{ session('success') }}</x-admin.alert>
    @endif
    @if (session('message'))
        <x-admin.alert type="info" :dismissible="true" class="mt-4">{{ session('message') }}</x-admin.alert>
    @endif

    <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
        <x-admin.stat-card label="Account Balance" value="{{ number_format((float) ($user->account_bal ?? 0), 2) }}" />
        <x-admin.stat-card label="Frozen Balance" value="{{ number_format((float) ($user->frozen_bal ?? 0), 2) }}" />
        <x-admin.stat-card label="Wallet Connection" value="{{ ucfirst($user->wallet_connect_status ?? 'off') }}" />
    </div>

    <div class="mt-6">
        <x-admin.table-card title="Connected Wallets">
            <table class="w-full">
                <thead>
                    <tr>
                        <th class="bg-surface-alt px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left border-b border-border">#</th>
                        <th class="bg-surface-alt px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left border-b border-border">Wallet Name</th>
                        <th class="bg-surface-alt px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left border-b border-border">Status</th>
                        <th class="bg-surface-alt px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left border-b border-border">Last Validated</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($wallets as $wallet)
                        <tr class="border-b border-border last:border-0">
                            <td class="px-4 py-3.5 text-sm text-content-secondary">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3.5 text-sm font-medium text-content">{{ $wallet->wallet_name }}</td>
                            <td class="px-4 py-3.5">
                                <x-admin.badge type="{{ $wallet->status == 'connected' ? 'success' : 'neutral' }}">{{ ucfirst($wallet->status ?? 'unknown') }}</x-admin.badge>
                            </td>
                            <td class="px-4 py-3.5 text-sm text-content-secondary">
                                {{ $wallet->last_validated ? $wallet->last_validated->format('M d, Y H:i') : '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-sm text-content-muted">This user has not connected a wallet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </x-admin.table-card>
    </div>
@endsection
