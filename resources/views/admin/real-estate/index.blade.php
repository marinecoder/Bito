@extends('layouts.admin-dash')
@section('title', 'Real Estate Properties')
@section('content')
    <x-admin.page-header title="Real Estate Properties" subtitle="Manage tokenized real estate listings">
        <x-slot name="actions">
            <a href="{{ route('admin.realestate.investments') }}"
               class="inline-flex items-center gap-1.5 bg-surface-card border border-border text-content hover:bg-surface-hover rounded-lg px-3 py-1.5 text-sm font-medium transition-colors mr-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" /></svg>
                Investments
            </a>
            <a href="{{ route('admin.realestate.create') }}"
               class="inline-flex items-center gap-1.5 bg-primary text-primary-foreground hover:bg-primary-hover rounded-lg px-4 py-2 text-sm font-medium transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                Add Property
            </a>
        </x-slot>
    </x-admin.page-header>

    {{-- Stats --}}
    <div class="mt-6 grid grid-cols-2 lg:grid-cols-4 gap-4">
        <x-admin.stat-card label="Total Properties" :value="$stats['total']" icon="building-office" />
        <x-admin.stat-card label="Active" :value="$stats['active']" icon="check-circle" color="success" />
        <x-admin.stat-card label="Inactive" :value="$stats['inactive']" icon="x-circle" color="danger" />
        <x-admin.stat-card label="Active Investors" :value="$stats['invested']" icon="users" color="info" />
    </div>

    @if(session('success'))
        <x-admin.alert type="success" class="mt-4">{{ session('success') }}</x-admin.alert>
    @endif

    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
        @forelse($properties as $property)
            <x-admin.card :hover="true">
                {{-- Image --}}
                <div class="relative -mx-5 -mt-5 mb-4 h-44 overflow-hidden rounded-t-xl">
                    @if($property->image)
                        <img src="{{ asset('storage/app/public/' . $property->image) }}" alt="{{ $property->name }}"
                             class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-surface-hover flex items-center justify-center text-content-muted">
                            <svg class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008z" /></svg>
                        </div>
                    @endif
                    @if($property->tag)
                        <span class="absolute top-3 left-3 px-2 py-1 rounded text-xs font-bold
                            {{ $property->tag === 'HOT' ? 'bg-red-500 text-white' : ($property->tag === 'NEW' ? 'bg-emerald-500 text-black' : 'bg-yellow-400 text-black') }}">
                            {{ $property->tag }}
                        </span>
                    @endif
                    <span class="absolute top-3 right-3 px-2 py-1 rounded text-xs font-medium
                        {{ $property->status === 'active' ? 'bg-emerald-500/80 text-white' : 'bg-red-500/80 text-white' }}">
                        {{ ucfirst($property->status) }}
                    </span>
                </div>

                <h3 class="font-semibold text-content text-base">{{ $property->name }}</h3>
                <p class="text-content-secondary text-xs mt-1 flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" /></svg>
                    {{ $property->location }}
                </p>

                <div class="mt-3 grid grid-cols-3 gap-2 text-center">
                    <div class="bg-surface-hover rounded-lg p-2">
                        <div class="text-xs font-semibold text-content">{{ $property->property_value }}</div>
                        <div class="text-[10px] text-content-muted mt-0.5">Value</div>
                    </div>
                    <div class="bg-surface-hover rounded-lg p-2">
                        <div class="text-xs font-semibold text-emerald-400">{{ $property->roi_percentage }}% APY</div>
                        <div class="text-[10px] text-content-muted mt-0.5">Return</div>
                    </div>
                    <div class="bg-surface-hover rounded-lg p-2">
                        <div class="text-xs font-semibold text-content">{{ number_format($property->total_tokens - $property->tokens_sold) }}</div>
                        <div class="text-[10px] text-content-muted mt-0.5">Available</div>
                    </div>
                </div>

                <div class="mt-4 flex gap-2">
                    <a href="{{ route('admin.realestate.edit', $property->id) }}"
                       class="flex-1 text-center py-2 rounded-lg border border-border text-content text-xs font-medium hover:bg-surface-hover transition-colors">
                        Edit
                    </a>
                    <a href="{{ route('admin.realestate.destroy', $property->id) }}"
                       onclick="return confirm('Delete this property? Active investors will be refunded.')"
                       class="flex-1 text-center py-2 rounded-lg bg-red-500/10 border border-red-500/30 text-red-400 text-xs font-medium hover:bg-red-500/20 transition-colors">
                        Delete
                    </a>
                </div>
            </x-admin.card>
        @empty
            <div class="col-span-3">
                <x-admin.empty-state
                    title="No Properties Yet"
                    description="Add your first real estate property to get started."
                    action-label="Add Property"
                    :action-url="route('admin.realestate.create')" />
            </div>
        @endforelse
    </div>

    <div class="mt-6">{{ $properties->links() }}</div>
@endsection
