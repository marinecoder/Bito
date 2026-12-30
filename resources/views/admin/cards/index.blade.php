@extends('layouts.admin-dash')

@section('title', $title)

@section('content')
<div class="space-y-6">
    {{-- Page Header --}}
    <x-admin.page-header :title="$title" subtitle="Manage digital card types and user applications">
        <x-slot name="actions">
            @if($tab === 'types' || !isset($tab))
                <a href="{{ route('admin.cards.types.create') }}"
                   class="bg-primary text-primary-foreground hover:bg-primary-hover rounded-lg px-4 py-2 text-sm font-medium transition-colors inline-flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    New Card Type
                </a>
            @endif
        </x-slot>
    </x-admin.page-header>

    {{-- Flash Messages --}}
    @if(session('success'))
        <x-admin.alert type="success" :dismissible="true">{{ session('success') }}</x-admin.alert>
    @endif
    @if(session('error'))
        <x-admin.alert type="danger" :dismissible="true">{{ session('error') }}</x-admin.alert>
    @endif

    {{-- Stats --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
        <x-admin.stat-card label="Pending" :value="$stats['pending']"
            icon='<svg class="w-5 h-5 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>' />
        <x-admin.stat-card label="Active Cards" :value="$stats['active']"
            icon='<svg class="w-5 h-5 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" /></svg>' />
        <x-admin.stat-card label="Frozen" :value="$stats['frozen']"
            icon='<svg class="w-5 h-5 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" /></svg>' />
        <x-admin.stat-card label="Card Types" :value="$stats['total_types']"
            icon='<svg class="w-5 h-5 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 4.5v15m6-15v15m-10.875 0h15.75c.621 0 1.125-.504 1.125-1.125V5.625c0-.621-.504-1.125-1.125-1.125H4.125C3.504 4.5 3 5.004 3 5.625v12.75c0 .621.504 1.125 1.125 1.125z" /></svg>' />
    </div>

    {{-- Tabs --}}
    <div class="flex gap-1 border-b border-border overflow-x-auto">
        @foreach(['types' => 'Card Types', 'applications' => 'Applications', 'active' => 'Active', 'frozen' => 'Frozen', 'rejected' => 'Rejected'] as $key => $label)
            <a href="{{ route('admin.cards.index', ['tab' => $key]) }}"
               class="px-4 py-2.5 text-sm font-medium transition-colors border-b-2 whitespace-nowrap {{ $tab === $key ? 'text-primary border-primary' : 'text-content-muted hover:text-content border-transparent' }}">
                {{ $label }}
                @if($key === 'applications' && $stats['pending'] > 0)
                    <x-admin.badge type="warning" class="ml-1">{{ $stats['pending'] }}</x-admin.badge>
                @endif
            </a>
        @endforeach
    </div>

    @if($tab === 'types')
        {{-- Card Types Tab --}}
        <x-admin.table-card title="Card Types">
            <table class="w-full">
                <thead>
                    <tr class="bg-surface-alt">
                        <th class="px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left">#</th>
                        <th class="px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left">Name</th>
                        <th class="px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left">Type</th>
                        <th class="px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left">Network</th>
                        <th class="px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left">Fee</th>
                        <th class="px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left">Cards</th>
                        <th class="px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left">Status</th>
                        <th class="px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse($cardTypes as $type)
                        <tr class="hover:bg-surface-alt transition-colors">
                            <td class="px-4 py-3 text-sm text-content-muted">{{ $type->id }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-content">{{ $type->name }}</td>
                            <td class="px-4 py-3 text-sm text-content capitalize">{{ $type->type }}</td>
                            <td class="px-4 py-3 text-sm text-content">{{ $type->network }}</td>
                            <td class="px-4 py-3 text-sm text-content">{{ $settings->currency }}{{ number_format($type->fee, 2) }}</td>
                            <td class="px-4 py-3 text-sm text-content">{{ $type->cards_count }}</td>
                            <td class="px-4 py-3">
                                @if($type->is_active)
                                    <x-admin.badge type="success">Active</x-admin.badge>
                                @else
                                    <x-admin.badge type="danger">Inactive</x-admin.badge>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2 flex-wrap">
                                    <a href="{{ route('admin.cards.index', ['tab' => 'active']) }}"
                                       class="text-xs bg-primary text-primary-foreground rounded px-3 py-1.5 font-medium hover:bg-primary-hover transition-colors">View Issued Cards</a>
                                    <a href="{{ route('admin.cards.types.edit', $type) }}"
                                       class="text-xs bg-surface-alt border border-border rounded px-2.5 py-1 text-content hover:bg-border transition-colors">Edit Type</a>
                                    <form method="POST" action="{{ route('admin.cards.types.toggle', $type) }}">
                                        @csrf @method('PUT')
                                        <button class="text-xs bg-surface-alt border border-border rounded px-2.5 py-1 text-content hover:bg-border transition-colors">
                                            {{ $type->is_active ? 'Disable' : 'Enable' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-4 py-8 text-center text-content-muted">No card types yet. Create one to get started.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </x-admin.table-card>

    @else
        {{-- Cards table for applications / active / frozen / rejected --}}
        <x-admin.table-card :title="ucfirst($tab) . ' Cards'">
            <table class="w-full">
                <thead>
                    <tr class="bg-surface-alt">
                        <th class="px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left">#</th>
                        <th class="px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left">User</th>
                        <th class="px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left">Type</th>
                        <th class="px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left">Holder</th>
                        <th class="px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left">Balance</th>
                        <th class="px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left">Status</th>
                        <th class="px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left">Applied</th>
                        <th class="px-4 py-3 text-xs font-medium text-content-muted uppercase tracking-wide text-left">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse($cards as $card)
                        @php
                            $statusColor = match($card->status) {
                                'active'    => 'success',
                                'pending'   => 'warning',
                                'frozen'    => 'info',
                                'cancelled' => 'danger',
                                'rejected'  => 'danger',
                                default     => 'secondary',
                            };
                        @endphp
                        <tr class="hover:bg-surface-alt transition-colors">
                            <td class="px-4 py-3 text-sm text-content-muted">{{ $card->id }}</td>
                            <td class="px-4 py-3 text-sm text-content">{{ $card->user->name ?? 'N/A' }}</td>
                            <td class="px-4 py-3 text-sm text-content">{{ $card->cardType->name ?? 'N/A' }}</td>
                            <td class="px-4 py-3 text-sm text-content">{{ $card->card_holder }}</td>
                            <td class="px-4 py-3 text-sm text-content">{{ $settings->currency }}{{ number_format($card->balance, 2) }}</td>
                            <td class="px-4 py-3"><x-admin.badge :type="$statusColor">{{ ucfirst($card->status) }}</x-admin.badge></td>
                            <td class="px-4 py-3 text-sm text-content-muted">{{ $card->created_at->format('M d, Y') }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.cards.show', $card) }}"
                                   class="text-xs bg-primary text-primary-foreground rounded px-3 py-1.5 font-medium hover:bg-primary-hover transition-colors">Manage Card</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-4 py-8 text-center text-content-muted">No cards found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </x-admin.table-card>
    @endif
</div>
@endsection
