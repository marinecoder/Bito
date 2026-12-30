@extends('layouts.admin-dash')
@section('title', 'Real Estate Investments')
@section('content')
    <x-admin.page-header title="Real Estate Investments" subtitle="All user investments across properties">
        <x-slot name="actions">
            <a href="{{ route('admin.realestate.index') }}"
               class="inline-flex items-center gap-1.5 bg-primary text-primary-foreground hover:bg-primary-hover rounded-lg px-3 py-1.5 text-xs font-medium transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
                Properties
            </a>
        </x-slot>
    </x-admin.page-header>

    {{-- Stats --}}
    <div class="mt-6 grid grid-cols-2 lg:grid-cols-4 gap-4">
        <x-admin.stat-card label="Total Investments" :value="$stats['total']" icon="chart-bar" />
        <x-admin.stat-card label="Active" :value="$stats['active']" icon="check-circle" color="success" />
        <x-admin.stat-card label="Expired" :value="$stats['expired']" icon="clock" color="warning" />
        <x-admin.stat-card label="Total Profit Paid" :value="'$'.number_format($stats['profit'], 2)" icon="currency-dollar" color="info" />
    </div>

    {{-- Filters --}}
    <div class="mt-6">
        <x-admin.card>
            <form method="GET" class="flex flex-wrap gap-3 items-end">
                <div class="flex-1 min-w-[160px]">
                    <label class="block text-xs text-content-secondary mb-1">Property</label>
                    <select name="property_id"
                            class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none">
                        <option value="">All Properties</option>
                        @foreach($properties as $prop)
                            <option value="{{ $prop->id }}" {{ request('property_id') == $prop->id ? 'selected' : '' }}>{{ $prop->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex-1 min-w-[140px]">
                    <label class="block text-xs text-content-secondary mb-1">Status</label>
                    <select name="status"
                            class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none">
                        <option value="">All Statuses</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expired</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <button type="submit"
                        class="px-4 py-2 bg-primary text-primary-foreground rounded-lg text-sm font-medium hover:bg-primary-hover transition-colors">
                    Filter
                </button>
                <a href="{{ route('admin.realestate.investments') }}"
                   class="px-4 py-2 border border-border text-content rounded-lg text-sm hover:bg-surface-hover transition-colors">
                    Reset
                </a>
            </form>
        </x-admin.card>
    </div>

    {{-- Table --}}
    <div class="mt-4">
        <x-admin.card>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-border">
                            <th class="text-left py-3 px-3 text-content-secondary font-medium text-xs">#</th>
                            <th class="text-left py-3 px-3 text-content-secondary font-medium text-xs">User</th>
                            <th class="text-left py-3 px-3 text-content-secondary font-medium text-xs">Property</th>
                            <th class="text-left py-3 px-3 text-content-secondary font-medium text-xs">Amount</th>
                            <th class="text-left py-3 px-3 text-content-secondary font-medium text-xs">Tokens</th>
                            <th class="text-left py-3 px-3 text-content-secondary font-medium text-xs">Profit Earned</th>
                            <th class="text-left py-3 px-3 text-content-secondary font-medium text-xs">Status</th>
                            <th class="text-left py-3 px-3 text-content-secondary font-medium text-xs">Expires</th>
                            <th class="text-left py-3 px-3 text-content-secondary font-medium text-xs">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @forelse($investments as $inv)
                            <tr class="hover:bg-surface-hover transition-colors">
                                <td class="py-3 px-3 text-content-muted text-xs">{{ $inv->id }}</td>
                                <td class="py-3 px-3">
                                    @if($inv->user)
                                        <a href="{{ route('viewuser', $inv->user_id) }}"
                                           class="text-primary hover:underline text-xs font-medium">{{ $inv->user->name }}</a>
                                        <div class="text-content-muted text-[10px]">{{ $inv->user->email }}</div>
                                    @else
                                        <span class="text-content-muted text-xs">Deleted User</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3">
                                    @if($inv->property)
                                        <span class="text-content text-xs font-medium">{{ $inv->property->name }}</span>
                                        <div class="text-content-muted text-[10px]">{{ $inv->property->location }}</div>
                                    @else
                                        <span class="text-content-muted text-xs">—</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-content font-medium text-xs">${{ number_format($inv->amount, 2) }}</td>
                                <td class="py-3 px-3 text-content text-xs">{{ number_format($inv->tokens) }}</td>
                                <td class="py-3 px-3 text-emerald-400 font-medium text-xs">${{ number_format($inv->profit_earned, 2) }}</td>
                                <td class="py-3 px-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium
                                        {{ $inv->status === 'active' ? 'bg-emerald-500/15 text-emerald-400' : ($inv->status === 'expired' ? 'bg-amber-500/15 text-amber-400' : 'bg-red-500/15 text-red-400') }}">
                                        {{ ucfirst($inv->status) }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-content-secondary text-xs">{{ $inv->expire_date?->format('M d, Y') ?? '—' }}</td>
                                <td class="py-3 px-3 text-content-muted text-xs">{{ $inv->created_at->format('M d, Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="py-12 text-center text-content-muted text-sm">No investments found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $investments->appends(request()->query())->links() }}</div>
        </x-admin.card>
    </div>
@endsection
