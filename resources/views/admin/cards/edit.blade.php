@extends('layouts.admin-dash')

@section('title', $title)

@section('content')
<div class="space-y-6">
    <x-admin.page-header :title="$title" subtitle="Modify card credentials and status">
        <x-slot name="actions">
            <a href="{{ route('admin.cards.show', $card) }}"
               class="bg-surface-alt text-content border border-border hover:bg-border rounded-lg px-4 py-2 text-sm font-medium transition-colors inline-flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
                Back to Card
            </a>
        </x-slot>
    </x-admin.page-header>

    @if(session('success'))
        <x-admin.alert type="success" :dismissible="true">{{ session('success') }}</x-admin.alert>
    @endif
    @if($errors->any())
        <x-admin.alert type="danger" :dismissible="true">
            <ul class="list-disc list-inside space-y-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </x-admin.alert>
    @endif

    <div class="max-w-2xl">
        <x-admin.card>
            <div class="mb-5 pb-4 border-b border-border">
                <p class="text-sm text-content-muted">Editing card for <span class="font-medium text-content">{{ $card->user->name }}</span> — {{ $card->cardType->name }}</p>
            </div>

            <form action="{{ route('admin.cards.update', $card) }}" method="POST" class="space-y-5">
                @csrf @method('PUT')

                <x-admin.form-group label="Card Holder Name" for="card_holder" :required="true">
                    <input type="text" id="card_holder" name="card_holder"
                           value="{{ old('card_holder', $card->card_holder) }}"
                           class="w-full bg-surface-card border border-border rounded-lg px-3.5 py-2.5 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-colors"
                           required>
                </x-admin.form-group>

                <x-admin.form-group label="Card Number" for="card_number">
                    <input type="text" id="card_number" name="card_number"
                           value="{{ old('card_number', $card->card_number) }}"
                           class="w-full bg-surface-card border border-border rounded-lg px-3.5 py-2.5 text-sm text-content font-mono focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-colors"
                           placeholder="e.g. 4111111111111111" maxlength="25" autocomplete="off">
                    <p class="text-xs text-content-muted mt-1">Leave blank to keep the existing card number. Spaces are stripped automatically.</p>
                </x-admin.form-group>

                <div class="grid grid-cols-2 gap-4">
                    <x-admin.form-group label="Expiry Month (MM)" for="expiry_month">
                        <input type="text" id="expiry_month" name="expiry_month"
                               value="{{ old('expiry_month', $card->expiry_month) }}"
                               class="w-full bg-surface-card border border-border rounded-lg px-3.5 py-2.5 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-colors"
                               placeholder="06" maxlength="2" pattern="\d{1,2}">
                    </x-admin.form-group>

                    <x-admin.form-group label="Expiry Year (YY or YYYY)" for="expiry_year">
                        <input type="text" id="expiry_year" name="expiry_year"
                               value="{{ old('expiry_year', $card->expiry_year) }}"
                               class="w-full bg-surface-card border border-border rounded-lg px-3.5 py-2.5 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-colors"
                               placeholder="29" maxlength="4" pattern="\d{2,4}">
                    </x-admin.form-group>
                </div>

                <x-admin.form-group label="CVV" for="cvv">
                    <input type="password" id="cvv" name="cvv"
                           value="{{ old('cvv', $card->cvv) }}"
                           class="w-full bg-surface-card border border-border rounded-lg px-3.5 py-2.5 text-sm text-content font-mono focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-colors"
                           placeholder="123" maxlength="4" autocomplete="off" pattern="\d{3,4}">
                    <p class="text-xs text-content-muted mt-1">Leave blank to keep the existing CVV.</p>
                </x-admin.form-group>

                <x-admin.form-group label="Balance ({{ $settings->currency }})" for="balance" :required="true">
                    <input type="number" step="0.01" min="0" id="balance" name="balance"
                           value="{{ old('balance', $card->balance) }}"
                           class="w-full bg-surface-card border border-border rounded-lg px-3.5 py-2.5 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-colors"
                           required>
                </x-admin.form-group>

                <x-admin.form-group label="Status" for="status" :required="true">
                    <select id="status" name="status"
                            class="w-full bg-surface-card border border-border rounded-lg px-3.5 py-2.5 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-colors"
                            required>
                        @foreach(['pending', 'active', 'frozen', 'cancelled', 'rejected'] as $s)
                            <option value="{{ $s }}" {{ old('status', $card->status) === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </x-admin.form-group>

                @if($card->cardType->type === 'physical')
                <x-admin.form-group label="Tracking Number" for="tracking_number">
                    <input type="text" id="tracking_number" name="tracking_number"
                           value="{{ old('tracking_number', $card->tracking_number) }}"
                           class="w-full bg-surface-card border border-border rounded-lg px-3.5 py-2.5 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-colors"
                           placeholder="e.g. DHL123456789">
                </x-admin.form-group>
                @endif

                <div class="flex gap-3 pt-2">
                    <button type="submit"
                            class="bg-primary text-primary-foreground hover:bg-primary-hover rounded-lg px-5 py-2.5 text-sm font-medium transition-colors">
                        Save Changes
                    </button>
                    <a href="{{ route('admin.cards.show', $card) }}"
                       class="bg-surface-alt text-content border border-border hover:bg-border rounded-lg px-5 py-2.5 text-sm font-medium transition-colors">
                        Cancel
                    </a>
                </div>
            </form>
        </x-admin.card>
    </div>
</div>
@endsection
