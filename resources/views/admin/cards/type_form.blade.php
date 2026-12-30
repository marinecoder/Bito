@extends('layouts.admin-dash')

@section('title', $title)

@section('content')
<div class="space-y-6">
    <x-admin.page-header :title="$title" subtitle="Configure card type details">
        <x-slot name="actions">
            <a href="{{ route('admin.cards.index', ['tab' => 'types']) }}"
               class="bg-surface-alt text-content border border-border hover:bg-border rounded-lg px-4 py-2 text-sm font-medium transition-colors inline-flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
                Back to Types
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
            <form action="{{ $cardType ? route('admin.cards.types.update', $cardType) : route('admin.cards.types.store') }}"
                  method="POST" class="space-y-5">
                @csrf
                @if($cardType) @method('PUT') @endif

                <x-admin.form-group label="Name" for="name" :required="true">
                    <input type="text" id="name" name="name" value="{{ old('name', $cardType->name ?? '') }}"
                           class="w-full bg-surface-card border border-border rounded-lg px-3.5 py-2.5 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-colors"
                           placeholder="e.g. Standard Virtual Card" required>
                </x-admin.form-group>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-admin.form-group label="Card Type" for="type" :required="true">
                        <select id="type" name="type"
                                class="w-full bg-surface-card border border-border rounded-lg px-3.5 py-2.5 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-colors"
                                x-data x-model="selectedType" required>
                            <option value="">Select type…</option>
                            <option value="virtual"  {{ old('type', $cardType->type ?? '') === 'virtual'  ? 'selected' : '' }}>Virtual</option>
                            <option value="physical" {{ old('type', $cardType->type ?? '') === 'physical' ? 'selected' : '' }}>Physical</option>
                        </select>
                    </x-admin.form-group>

                    <x-admin.form-group label="Network" for="network" :required="true">
                        <select id="network" name="network"
                                class="w-full bg-surface-card border border-border rounded-lg px-3.5 py-2.5 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-colors"
                                required>
                            <option value="">Select network…</option>
                            <option value="Visa"       {{ old('network', $cardType->network ?? '') === 'Visa'       ? 'selected' : '' }}>Visa</option>
                            <option value="Mastercard" {{ old('network', $cardType->network ?? '') === 'Mastercard' ? 'selected' : '' }}>Mastercard</option>
                        </select>
                    </x-admin.form-group>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-admin.form-group label="Issuance Fee ({{ $settings->currency }})" for="fee" :required="true">
                        <input type="number" step="0.01" min="0" id="fee" name="fee" value="{{ old('fee', $cardType->fee ?? '0') }}"
                               class="w-full bg-surface-card border border-border rounded-lg px-3.5 py-2.5 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-colors"
                               required>
                    </x-admin.form-group>

                    <x-admin.form-group label="Delivery Days (physical only)" for="delivery_days">
                        <input type="number" min="1" id="delivery_days" name="delivery_days"
                               value="{{ old('delivery_days', $cardType->delivery_days ?? '') }}"
                               class="w-full bg-surface-card border border-border rounded-lg px-3.5 py-2.5 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-colors"
                               placeholder="e.g. 7">
                    </x-admin.form-group>
                </div>

                <x-admin.form-group label="Description" for="description">
                    <textarea id="description" name="description" rows="3"
                              class="w-full bg-surface-card border border-border rounded-lg px-3.5 py-2.5 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition-colors resize-y">{{ old('description', $cardType->description ?? '') }}</textarea>
                </x-admin.form-group>

                <div class="flex items-center gap-3">
                    <input type="checkbox" id="is_active" name="is_active" value="1"
                           class="w-4 h-4 rounded border-border text-primary focus:ring-primary/30"
                           {{ old('is_active', $cardType->is_active ?? true) ? 'checked' : '' }}>
                    <label for="is_active" class="text-sm text-content">Active (visible to users)</label>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit"
                            class="bg-primary text-primary-foreground hover:bg-primary-hover rounded-lg px-5 py-2.5 text-sm font-medium transition-colors">
                        {{ $cardType ? 'Update Card Type' : 'Create Card Type' }}
                    </button>
                    <a href="{{ route('admin.cards.index', ['tab' => 'types']) }}"
                       class="bg-surface-alt text-content border border-border hover:bg-border rounded-lg px-5 py-2.5 text-sm font-medium transition-colors">
                        Cancel
                    </a>
                </div>
            </form>
        </x-admin.card>
    </div>
</div>
@endsection
