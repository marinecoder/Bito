@extends('layouts.admin-dash')
@section('title', 'Signal Plan Details')
@section('content')

    <x-admin.page-header title="Signal Plan Details" subtitle="{{ $signalPlan->name }}">
        <x-slot name="actions">
            <a href="{{ route('signal-plans.index') }}"
               class="inline-flex items-center gap-1.5 bg-surface-alt text-content hover:bg-surface-alt/80 rounded-lg px-3 py-1.5 text-xs font-medium transition-colors border border-border">
                Back to Plans
            </a>
            <a href="{{ route('signal-plans.edit', $signalPlan->id) }}"
               class="inline-flex items-center gap-1.5 bg-primary text-primary-foreground hover:bg-primary-hover rounded-lg px-4 py-2 text-sm font-medium transition-colors">
                Edit
            </a>
        </x-slot>
    </x-admin.page-header>

    <div class="mt-6 max-w-2xl">
        <x-admin.card>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <dt class="text-content-muted text-xs uppercase tracking-wide mb-1">Plan Name</dt>
                    <dd class="text-content font-medium">{{ $signalPlan->name }}</dd>
                </div>
                <div>
                    <dt class="text-content-muted text-xs uppercase tracking-wide mb-1">Price</dt>
                    <dd class="text-content">${{ number_format($signalPlan->price, 2) }}</dd>
                </div>
                <div>
                    <dt class="text-content-muted text-xs uppercase tracking-wide mb-1">Duration</dt>
                    <dd class="text-content">{{ $signalPlan->duration }} Week(s)</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-content-muted text-xs uppercase tracking-wide mb-1">Features</dt>
                    <dd class="text-content">{{ $signalPlan->features }}</dd>
                </div>
            </dl>
        </x-admin.card>
    </div>

@endsection
