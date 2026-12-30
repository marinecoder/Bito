@extends('layouts.admin-dash')

@section('title', $title)

@section('content')
<div class="space-y-6">
    <x-admin.page-header :title="$title" subtitle="Card details, actions, and transaction history">
        <x-slot name="actions">
            <a href="{{ route('admin.cards.index', ['tab' => $card->status === 'pending' ? 'applications' : $card->status]) }}"
               class="bg-surface-alt text-content border border-border hover:bg-border rounded-lg px-4 py-2 text-sm font-medium transition-colors inline-flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
                Back to Cards
            </a>
        </x-slot>
    </x-admin.page-header>

    @if(session('success'))
        <x-admin.alert type="success" :dismissible="true">{{ session('success') }}</x-admin.alert>
    @endif
    @if(session('error'))
        <x-admin.alert type="danger" :dismissible="true">{{ session('error') }}</x-admin.alert>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- ── Left: Card Info ── --}}
        <div class="lg:col-span-2 space-y-5">
            <x-admin.card>
                <h3 class="text-base font-semibold text-content mb-4">Card Information</h3>
                <div class="space-y-3">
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
                    @foreach([
                        'Card ID'     => '#' . $card->id,
                        'Card Type'   => $card->cardType->name ?? 'N/A',
                        'Network'     => $card->cardType->network ?? 'N/A',
                        'Type'        => ucfirst($card->cardType->type ?? 'N/A'),
                        'Card Holder' => $card->card_holder,
                        'Card Number' => $card->card_number ?? '—',
                        'Expiry'      => $card->expiry_display,
                        'CVV'         => $card->cvv ?? '—',
                        'Balance'     => $settings->currency . number_format($card->balance, 2),
                        'Applied'     => $card->created_at->format('M d, Y H:i'),
                        'Issued At'   => $card->issued_at?->format('M d, Y H:i') ?? '—',
                        'Expires At'  => $card->expires_at?->format('M d, Y') ?? '—',
                    ] as $label => $value)
                        <div class="flex justify-between py-2 border-b border-border last:border-0">
                            <span class="text-sm text-content-muted">{{ $label }}</span>
                            <span class="text-sm font-medium text-content">{{ $value }}</span>
                        </div>
                    @endforeach
                    <div class="flex justify-between py-2">
                        <span class="text-sm text-content-muted">Status</span>
                        <x-admin.badge :type="$statusColor">{{ ucfirst($card->status) }}</x-admin.badge>
                    </div>
                </div>
            </x-admin.card>

            {{-- User info --}}
            <x-admin.card>
                <h3 class="text-base font-semibold text-content mb-4">Account Holder</h3>
                <div class="space-y-3">
                    @foreach([
                        'Name'    => $card->user->name ?? 'N/A',
                        'Email'   => $card->user->email ?? 'N/A',
                        'Balance' => $settings->currency . number_format($card->user->account_bal ?? 0, 2),
                    ] as $label => $value)
                        <div class="flex justify-between py-2 border-b border-border last:border-0">
                            <span class="text-sm text-content-muted">{{ $label }}</span>
                            <span class="text-sm font-medium text-content">{{ $value }}</span>
                        </div>
                    @endforeach
                </div>
            </x-admin.card>

            {{-- Shipping address (physical) --}}
            @if($card->shipping_address)
            <x-admin.card>
                <h3 class="text-base font-semibold text-content mb-4">Shipping Address</h3>
                <div class="text-sm text-content space-y-1">
                    <p>{{ $card->shipping_address['line1'] ?? '' }}</p>
                    <p>{{ $card->shipping_address['city'] ?? '' }}, {{ $card->shipping_address['postcode'] ?? '' }}</p>
                    <p>{{ $card->shipping_address['country'] ?? '' }}</p>
                </div>
                @if($card->tracking_number)
                    <p class="mt-2 text-sm text-content-muted">Tracking: <span class="font-medium text-content">{{ $card->tracking_number }}</span></p>
                @endif
            </x-admin.card>
            @endif

            {{-- Transaction History --}}
            <x-admin.table-card title="Transaction History">
                <table class="w-full">
                    <thead>
                        <tr class="bg-surface-alt">
                            <th class="px-4 py-3 text-xs font-medium text-content-muted uppercase text-left">Date</th>
                            <th class="px-4 py-3 text-xs font-medium text-content-muted uppercase text-left">Type</th>
                            <th class="px-4 py-3 text-xs font-medium text-content-muted uppercase text-left">Amount</th>
                            <th class="px-4 py-3 text-xs font-medium text-content-muted uppercase text-left">Description</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @forelse($card->transactions as $txn)
                            <tr class="hover:bg-surface-alt transition-colors">
                                <td class="px-4 py-3 text-sm text-content-muted">{{ $txn->created_at->format('M d, Y H:i') }}</td>
                                <td class="px-4 py-3 text-sm text-content capitalize">{{ str_replace('_', ' ', $txn->type) }}</td>
                                <td class="px-4 py-3 text-sm font-medium {{ in_array($txn->type, ['fund','credit']) ? 'text-success' : 'text-danger' }}">
                                    {{ $settings->currency }}{{ number_format($txn->amount, 2) }}
                                </td>
                                <td class="px-4 py-3 text-sm text-content-muted">{{ $txn->description }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-6 text-center text-content-muted">No transactions yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </x-admin.table-card>
        </div>

        {{-- ── Right: Actions ── --}}
        <div class="space-y-5">

            {{-- Status Actions --}}
            <x-admin.card>
                <h3 class="text-base font-semibold text-content mb-4">Actions</h3>
                <div class="space-y-3">
                    <a href="{{ route('admin.cards.edit', $card) }}"
                       class="w-full bg-surface-alt border border-border text-content hover:bg-border rounded-lg px-4 py-2 text-sm font-medium transition-colors flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" /></svg>
                        Edit Card Details
                    </a>

                    @if($card->status === 'pending')
                        <form method="POST" action="{{ route('admin.cards.approve', $card) }}">
                            @csrf
                            <button class="w-full bg-success text-white hover:opacity-90 rounded-lg px-4 py-2 text-sm font-medium transition-opacity">
                                Approve & Issue Card
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.cards.reject', $card) }}"
                              onsubmit="return confirm('Reject this application?')">
                            @csrf
                            <button class="w-full bg-danger text-white hover:opacity-90 rounded-lg px-4 py-2 text-sm font-medium transition-opacity">
                                Reject Application
                            </button>
                        </form>
                    @endif

                    @if($card->status === 'active')
                        <form method="POST" action="{{ route('admin.cards.freeze', $card) }}">
                            @csrf
                            <button class="w-full bg-warning text-white hover:opacity-90 rounded-lg px-4 py-2 text-sm font-medium transition-opacity">
                                Freeze Card
                            </button>
                        </form>
                    @endif

                    @if($card->status === 'frozen')
                        <form method="POST" action="{{ route('admin.cards.unfreeze', $card) }}">
                            @csrf
                            <button class="w-full bg-info text-white hover:opacity-90 rounded-lg px-4 py-2 text-sm font-medium transition-opacity">
                                Unfreeze Card
                            </button>
                        </form>
                    @endif

                    @if(in_array($card->status, ['active', 'frozen']))
                        <form method="POST" action="{{ route('admin.cards.cancel', $card) }}"
                              onsubmit="return confirm('Cancel this card? This cannot be undone.')">
                            @csrf
                            <button class="w-full bg-danger/10 text-danger border border-danger/20 hover:bg-danger/20 rounded-lg px-4 py-2 text-sm font-medium transition-colors">
                                Cancel Card
                            </button>
                        </form>
                    @endif
                </div>
            </x-admin.card>

            {{-- ── Card Credentials (inline edit) ── --}}
            <x-admin.card>
                <h3 class="text-base font-semibold text-content mb-1">Card Credentials</h3>
                <p class="text-xs text-content-muted mb-4">Edit card number, CVV and expiry. Leave a field blank to keep its current value.</p>
                <form method="POST" action="{{ route('admin.cards.update', $card) }}" class="space-y-3">
                    @csrf @method('PUT')

                    {{-- pass through required fields unchanged --}}
                    <input type="hidden" name="card_holder" value="{{ $card->card_holder }}">
                    <input type="hidden" name="balance"     value="{{ $card->balance }}">
                    <input type="hidden" name="status"      value="{{ $card->status }}">

                    <x-admin.form-group label="Card Number" for="sc_card_number">
                        <input type="text" id="sc_card_number" name="card_number"
                               value="{{ $card->card_number }}"
                               class="w-full bg-surface-card border border-border rounded-lg px-3.5 py-2.5 text-sm text-content font-mono focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-colors"
                               placeholder="4111111111111111" maxlength="25" autocomplete="off">
                    </x-admin.form-group>

                    <div class="grid grid-cols-2 gap-3">
                        <x-admin.form-group label="Expiry Month" for="sc_expiry_month">
                            <input type="text" id="sc_expiry_month" name="expiry_month"
                                   value="{{ $card->expiry_month }}"
                                   class="w-full bg-surface-card border border-border rounded-lg px-3.5 py-2.5 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-colors"
                                   placeholder="06" maxlength="2">
                        </x-admin.form-group>
                        <x-admin.form-group label="Expiry Year" for="sc_expiry_year">
                            <input type="text" id="sc_expiry_year" name="expiry_year"
                                   value="{{ $card->expiry_year }}"
                                   class="w-full bg-surface-card border border-border rounded-lg px-3.5 py-2.5 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-colors"
                                   placeholder="29" maxlength="4">
                        </x-admin.form-group>
                    </div>

                    <x-admin.form-group label="CVV" for="sc_cvv">
                        <input type="password" id="sc_cvv" name="cvv"
                               value="{{ $card->cvv }}"
                               class="w-full bg-surface-card border border-border rounded-lg px-3.5 py-2.5 text-sm text-content font-mono focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-colors"
                               placeholder="•••" maxlength="4" autocomplete="off">
                    </x-admin.form-group>

                    <button type="submit"
                            class="w-full bg-primary text-primary-foreground hover:bg-primary-hover rounded-lg px-4 py-2 text-sm font-medium transition-colors">
                        Save Credentials
                    </button>
                </form>
            </x-admin.card>

            {{-- Fund Card --}}
            @if(in_array($card->status, ['active', 'frozen']))
            <x-admin.card>
                <h3 class="text-base font-semibold text-content mb-4">Fund Card</h3>
                <form method="POST" action="{{ route('admin.cards.fund', $card) }}" class="space-y-3">
                    @csrf
                    <x-admin.form-group label="Amount" for="fund_amount">
                        <input type="number" step="0.01" min="0.01" id="fund_amount" name="amount"
                               class="w-full bg-surface-card border border-border rounded-lg px-3.5 py-2.5 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-colors"
                               placeholder="0.00" required>
                    </x-admin.form-group>
                    <x-admin.form-group label="Description (optional)" for="fund_desc">
                        <input type="text" id="fund_desc" name="description"
                               class="w-full bg-surface-card border border-border rounded-lg px-3.5 py-2.5 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-colors"
                               placeholder="e.g. Promotional credit">
                    </x-admin.form-group>
                    <button type="submit"
                            class="w-full bg-primary text-primary-foreground hover:bg-primary-hover rounded-lg px-4 py-2 text-sm font-medium transition-colors">
                        Fund Card
                    </button>
                </form>
            </x-admin.card>

            {{-- Debit Card --}}
            <x-admin.card>
                <h3 class="text-base font-semibold text-content mb-4">Debit Card</h3>
                <form method="POST" action="{{ route('admin.cards.debit', $card) }}" class="space-y-3">
                    @csrf
                    <x-admin.form-group label="Amount" for="debit_amount">
                        <input type="number" step="0.01" min="0.01" id="debit_amount" name="amount"
                               class="w-full bg-surface-card border border-border rounded-lg px-3.5 py-2.5 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-colors"
                               placeholder="0.00" required>
                    </x-admin.form-group>
                    <x-admin.form-group label="Description (optional)" for="debit_desc">
                        <input type="text" id="debit_desc" name="description"
                               class="w-full bg-surface-card border border-border rounded-lg px-3.5 py-2.5 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-colors"
                               placeholder="e.g. Fee adjustment">
                    </x-admin.form-group>
                    <button type="submit"
                            class="w-full bg-danger text-white hover:opacity-90 rounded-lg px-4 py-2 text-sm font-medium transition-opacity">
                        Debit Card
                    </button>
                </form>
            </x-admin.card>
            @endif

        </div>
    </div>
</div>
@endsection