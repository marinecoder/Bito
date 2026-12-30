@extends('layouts.admin-dash')
@section('title', $title)
@section('content')

<x-admin.page-header title="Mining Subscriptions" subtitle="Manage user cloud mining subscriptions">
    <x-slot name="actions">
        <a href="{{ route('admin.mining.plans') }}" class="bg-surface-alt text-content border border-border hover:bg-surface-alt/80 rounded-lg px-4 py-2 text-sm font-medium inline-flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
            Back to Plans
        </a>
    </x-slot>
</x-admin.page-header>

{{-- Stats --}}
<div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mt-6">
    <x-admin.stat-card label="Active Subscriptions" :value="$totalActive"
        icon='<svg class="w-5 h-5 text-success" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>' />
    <x-admin.stat-card label="Total Invested" :value="'$' . number_format($totalInvested, 2)"
        icon='<svg class="w-5 h-5 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>' />
    <x-admin.stat-card label="Total Profit" :value="'$' . number_format($totalProfit, 2)"
        icon='<svg class="w-5 h-5 text-warning" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" /></svg>' />
    <x-admin.stat-card label="Settled" :value="$totalSettled"
        icon='<svg class="w-5 h-5 text-info" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" /></svg>' />
</div>

{{-- Filters + Bulk Settle --}}
<div class="mt-6 flex flex-wrap items-center justify-between gap-4" x-data="{ selectedIds: [], bulkSettleUrl: '{{ route('admin.mining.bulk-settle') }}' }">
    <form method="GET" class="flex items-center gap-3">
        <select name="status" onchange="this.form.submit()" class="bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:ring-2 focus:ring-primary/30">
            <option value="all" {{ $currentStatus === 'all' ? 'selected' : '' }}>All Status</option>
            <option value="active" {{ $currentStatus === 'active' ? 'selected' : '' }}>Active</option>
            <option value="stopped" {{ $currentStatus === 'stopped' ? 'selected' : '' }}>Stopped</option>
            <option value="completed" {{ $currentStatus === 'completed' ? 'selected' : '' }}>Completed</option>
            <option value="settled" {{ $currentStatus === 'settled' ? 'selected' : '' }}>Settled</option>
        </select>
        <input type="text" name="search" value="{{ $currentSearch }}" placeholder="Search user or plan..." class="bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content placeholder:text-content-muted focus:ring-2 focus:ring-primary/30 w-56">
        <button type="submit" class="bg-primary text-primary-foreground hover:bg-primary-hover rounded-lg px-4 py-2 text-sm font-medium">Filter</button>
    </form>

    {{-- Bulk Settle form (hidden, submitted via Alpine) --}}
    <form id="bulkSettleForm" method="POST" action="{{ route('admin.mining.bulk-settle') }}" style="display:none">
        @csrf
        <div id="bulkSettleInputs"></div>
    </form>
    <button x-cloak x-show="selectedIds.length > 0"
        @click="if(confirm('Settle ' + selectedIds.length + ' subscription(s)?')) {
            let f = document.getElementById('bulkSettleInputs');
            f.innerHTML = '';
            selectedIds.forEach(id => {
                let inp = document.createElement('input');
                inp.type = 'hidden'; inp.name = 'subscription_ids[]'; inp.value = id;
                f.appendChild(inp);
            });
            document.getElementById('bulkSettleForm').submit();
        }"
        class="bg-success text-white hover:bg-success/90 rounded-lg px-4 py-2 text-sm font-medium inline-flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
        Settle Selected (<span x-text="selectedIds.length"></span>)
    </button>

    {{-- Table --}}
    <div class="w-full mt-2">
        <x-admin.table-card title="Subscriptions">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-surface-alt">
                        <th class="px-5 py-3">
                            <input type="checkbox" class="rounded border-border text-primary focus:ring-primary"
                                @change="selectedIds = $event.target.checked
                                    ? {{ json_encode($subscriptions->pluck('id')->filter(fn($id) => $subscriptions->firstWhere('id', $id)?->isSettleable())->values()->all()) }}
                                    : []">
                        </th>
                        <th class="text-left text-xs font-medium text-content-muted uppercase tracking-wide px-5 py-3">User</th>
                        <th class="text-left text-xs font-medium text-content-muted uppercase tracking-wide px-5 py-3">Plan</th>
                        <th class="text-left text-xs font-medium text-content-muted uppercase tracking-wide px-5 py-3">Invested</th>
                        <th class="text-left text-xs font-medium text-content-muted uppercase tracking-wide px-5 py-3">Accrued</th>
                        <th class="text-left text-xs font-medium text-content-muted uppercase tracking-wide px-5 py-3">Adj.</th>
                        <th class="text-left text-xs font-medium text-content-muted uppercase tracking-wide px-5 py-3">Payout</th>
                        <th class="text-left text-xs font-medium text-content-muted uppercase tracking-wide px-5 py-3">Expires</th>
                        <th class="text-left text-xs font-medium text-content-muted uppercase tracking-wide px-5 py-3">Status</th>
                        <th class="text-right text-xs font-medium text-content-muted uppercase tracking-wide px-5 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subscriptions as $sub)
                    <tr class="border-b border-border hover:bg-surface-alt/50"
                        x-data="{ showAdjust: false }">
                        <td class="px-5 py-3">
                            @if($sub->isSettleable())
                            <input type="checkbox" class="rounded border-border text-primary focus:ring-primary"
                                :checked="selectedIds.includes({{ $sub->id }})"
                                @change="$event.target.checked ? selectedIds.push({{ $sub->id }}) : selectedIds.splice(selectedIds.indexOf({{ $sub->id }}), 1)">
                            @endif
                        </td>
                        <td class="px-5 py-3">
                            <p class="font-medium text-content">{{ $sub->user->name ?? 'N/A' }}</p>
                            <p class="text-xs text-content-muted">{{ $sub->user->email ?? '' }}</p>
                        </td>
                        <td class="px-5 py-3">
                            <p class="font-medium text-content">{{ $sub->plan->name ?? 'Deleted' }}</p>
                            <p class="text-xs text-content-muted">{{ $sub->hashrate_snapshot }}</p>
                        </td>
                        <td class="px-5 py-3 text-content">${{ number_format($sub->invested_amount, 2) }}</td>
                        <td class="px-5 py-3 text-success font-medium">${{ number_format($sub->accumulated_profit, 2) }}</td>
                        <td class="px-5 py-3 {{ $sub->admin_profit_adjustment >= 0 ? 'text-info' : 'text-danger' }} font-medium">
                            {{ $sub->admin_profit_adjustment >= 0 ? '+' : '' }}${{ number_format($sub->admin_profit_adjustment, 2) }}
                        </td>
                        <td class="px-5 py-3 font-medium text-content">${{ number_format($sub->totalPayout(), 2) }}</td>
                        <td class="px-5 py-3 text-content-muted text-xs">{{ $sub->expires_at ? $sub->expires_at->format('M d, Y') : '—' }}</td>
                        <td class="px-5 py-3">
                            @php
                                $sc = ['active'=>'success','stopped'=>'warning','completed'=>'info','settled'=>'neutral'];
                            @endphp
                            <x-admin.badge type="{{ $sc[$sub->status] ?? 'neutral' }}">{{ ucfirst($sub->status) }}</x-admin.badge>
                        </td>
                        <td class="px-5 py-3 text-right">
                            <div class="flex items-center justify-end gap-2">
                                {{-- Adjust Profit --}}
                                @if($sub->isSettleable())
                                <button @click="showAdjust = !showAdjust" title="Adjust Profit"
                                    class="text-content-secondary hover:text-primary transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75" /></svg>
                                </button>
                                {{-- Settle --}}
                                <form action="{{ route('admin.mining.settle', $sub->id) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Settle #{{ $sub->id }}? ${{ number_format($sub->totalPayout(), 2) }} credited to user.')">
                                    @csrf
                                    <button type="submit" title="Settle" class="text-content-secondary hover:text-success transition-colors">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>

                    {{-- Adjust Profit Inline Panel --}}
                    @if($sub->isSettleable())
                    <tr x-show="showAdjust" x-cloak class="bg-surface-alt/60 border-b border-border">
                        <td colspan="10" class="px-5 py-4">
                            <form action="{{ route('admin.mining.adjust', $sub->id) }}" method="POST" class="flex flex-wrap items-end gap-4">
                                @csrf
                                <div>
                                    <label class="block text-xs font-medium text-content-muted mb-1">Profit Adjustment ($)</label>
                                    <input type="number" name="admin_profit_adjustment" step="0.01"
                                        value="{{ $sub->admin_profit_adjustment }}"
                                        class="bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:ring-2 focus:ring-primary/30 w-40"
                                        placeholder="e.g. 25.00 or -10.00">
                                    <p class="text-xs text-content-muted mt-1">Positive adds to payout, negative reduces it.</p>
                                </div>
                                <div class="flex-1 min-w-[200px]">
                                    <label class="block text-xs font-medium text-content-muted mb-1">Admin Notes</label>
                                    <input type="text" name="admin_notes" value="{{ $sub->admin_notes }}"
                                        class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:ring-2 focus:ring-primary/30"
                                        placeholder="Reason for adjustment...">
                                </div>
                                <div class="flex items-center gap-2">
                                    <button type="submit" class="bg-primary text-primary-foreground hover:bg-primary-hover rounded-lg px-4 py-2 text-sm font-medium">Save Adjustment</button>
                                    <button type="button" @click="showAdjust = false" class="text-sm text-content-muted hover:text-content">Cancel</button>
                                </div>
                            </form>
                        </td>
                    </tr>
                    @endif

                    @empty
                    <tr><td colspan="10" class="px-5 py-8 text-center text-content-muted">No subscriptions found.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="px-5 py-3">{{ $subscriptions->appends(request()->query())->links() }}</div>
        </x-admin.table-card>
    </div>
</div>

@endsection
