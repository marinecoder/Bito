@extends('layouts.admin-dash')
@section('title', 'Signal Details')
@section('content')

    <x-admin.page-header title="Signal Details" subtitle="{{ $signal->name }}">
        <x-slot name="actions">
            <a href="{{ route('signal.index') }}"
               class="inline-flex items-center gap-1.5 bg-surface-alt text-content hover:bg-surface-alt/80 rounded-lg px-3 py-1.5 text-xs font-medium transition-colors border border-border">
                Back to Signals
            </a>
            <a href="{{ route('signal.edit', $signal->id) }}"
               class="inline-flex items-center gap-1.5 bg-primary text-primary-foreground hover:bg-primary-hover rounded-lg px-4 py-2 text-sm font-medium transition-colors">
                Edit
            </a>
        </x-slot>
    </x-admin.page-header>

    <div class="mt-6 max-w-2xl">
        <x-admin.card>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <dt class="text-content-muted text-xs uppercase tracking-wide mb-1">Name</dt>
                    <dd class="text-content font-medium">{{ $signal->name }}</dd>
                </div>
                <div>
                    <dt class="text-content-muted text-xs uppercase tracking-wide mb-1">Status</dt>
                    <dd>
                        @if($signal->status == 'active')
                            <x-admin.badge type="success">Active</x-admin.badge>
                        @else
                            <x-admin.badge type="danger">{{ ucfirst($signal->status) }}</x-admin.badge>
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-content-muted text-xs uppercase tracking-wide mb-1">Entry Price</dt>
                    <dd class="text-content">{{ $signal->entry_price }}</dd>
                </div>
                <div>
                    <dt class="text-content-muted text-xs uppercase tracking-wide mb-1">Take Profit</dt>
                    <dd class="text-content">{{ $signal->take_profit }}</dd>
                </div>
                <div>
                    <dt class="text-content-muted text-xs uppercase tracking-wide mb-1">Stop Loss</dt>
                    <dd class="text-content">{{ $signal->stop_loss }}</dd>
                </div>
                <div>
                    <dt class="text-content-muted text-xs uppercase tracking-wide mb-1">Leverage</dt>
                    <dd class="text-content">{{ $signal->leverage }}x</dd>
                </div>
                <div>
                    <dt class="text-content-muted text-xs uppercase tracking-wide mb-1">Created</dt>
                    <dd class="text-content">{{ optional($signal->created_at)->format('M d, Y H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-content-muted text-xs uppercase tracking-wide mb-1">Updated</dt>
                    <dd class="text-content">{{ optional($signal->updated_at)->format('M d, Y H:i') }}</dd>
                </div>
            </dl>
        </x-admin.card>
    </div>

@endsection
