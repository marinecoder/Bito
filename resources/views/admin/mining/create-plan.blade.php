@extends('layouts.admin-dash')
@section('title', $title)
@section('content')

<x-admin.page-header title="Create Mining Plan" subtitle="Add a new cloud mining plan for users">
    <x-slot name="actions">
        <a href="{{ route('admin.mining.plans') }}" class="bg-surface-alt text-content border border-border hover:bg-surface-alt/80 rounded-lg px-4 py-2 text-sm font-medium">Cancel</a>
    </x-slot>
</x-admin.page-header>

<form action="{{ route('admin.mining.plans.store') }}" method="POST" class="mt-6">
    @csrf

    @if($errors->any())
        <x-admin.alert type="danger">
            <ul class="list-disc list-inside text-sm">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </x-admin.alert>
    @endif

    <x-admin.card>
        <fieldset class="mb-8">
            <legend class="text-base font-semibold text-content mb-4">Plan Details</legend>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <x-admin.form-group label="Plan Name" for="name" :error="$errors->first('name')" required>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="e.g. Starter Miner" class="w-full bg-surface-card border border-border rounded-lg px-3.5 py-2.5 text-sm text-content placeholder:text-content-muted focus:ring-2 focus:ring-primary/30 focus:border-primary" required>
                </x-admin.form-group>

                <x-admin.form-group label="Hashrate" for="hashrate" :error="$errors->first('hashrate')" required helper="Display value e.g. 5 TH/s">
                    <input type="text" name="hashrate" id="hashrate" value="{{ old('hashrate', '1 TH/s') }}" placeholder="e.g. 5 TH/s" class="w-full bg-surface-card border border-border rounded-lg px-3.5 py-2.5 text-sm text-content placeholder:text-content-muted focus:ring-2 focus:ring-primary/30 focus:border-primary" required>
                </x-admin.form-group>
            </div>

            <div class="mt-5">
                <x-admin.form-group label="Description" for="description" :error="$errors->first('description')">
                    <textarea name="description" id="description" rows="3" class="w-full bg-surface-card border border-border rounded-lg px-3.5 py-2.5 text-sm text-content placeholder:text-content-muted focus:ring-2 focus:ring-primary/30 focus:border-primary resize-y" placeholder="Brief plan description shown to users...">{{ old('description') }}</textarea>
                </x-admin.form-group>
            </div>
        </fieldset>

        <fieldset class="mb-8">
            <legend class="text-base font-semibold text-content mb-4">ROI & Duration</legend>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <x-admin.form-group label="Daily ROI (%)" for="daily_roi_percentage" :error="$errors->first('daily_roi_percentage')" required helper="e.g. 1.5 = 1.5% per day">
                    <input type="number" name="daily_roi_percentage" id="daily_roi_percentage" value="{{ old('daily_roi_percentage', '1.5') }}" step="0.01" min="0.01" max="100" class="w-full bg-surface-card border border-border rounded-lg px-3.5 py-2.5 text-sm text-content focus:ring-2 focus:ring-primary/30 focus:border-primary" required>
                </x-admin.form-group>

                <x-admin.form-group label="Duration (days)" for="duration_days" :error="$errors->first('duration_days')" required>
                    <input type="number" name="duration_days" id="duration_days" value="{{ old('duration_days', 30) }}" min="1" max="3650" class="w-full bg-surface-card border border-border rounded-lg px-3.5 py-2.5 text-sm text-content focus:ring-2 focus:ring-primary/30 focus:border-primary" required>
                </x-admin.form-group>

                <x-admin.form-group label="Sort Order" for="sort_order" :error="$errors->first('sort_order')" helper="Lower numbers appear first">
                    <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', 0) }}" min="0" class="w-full bg-surface-card border border-border rounded-lg px-3.5 py-2.5 text-sm text-content focus:ring-2 focus:ring-primary/30 focus:border-primary">
                </x-admin.form-group>
            </div>
        </fieldset>

        <fieldset class="mb-8">
            <legend class="text-base font-semibold text-content mb-4">Investment Limits</legend>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <x-admin.form-group label="Minimum Investment ($)" for="min_investment" :error="$errors->first('min_investment')" required>
                    <input type="number" name="min_investment" id="min_investment" value="{{ old('min_investment', 100) }}" step="0.01" min="1" class="w-full bg-surface-card border border-border rounded-lg px-3.5 py-2.5 text-sm text-content focus:ring-2 focus:ring-primary/30 focus:border-primary" required>
                </x-admin.form-group>

                <x-admin.form-group label="Maximum Investment ($)" for="max_investment" :error="$errors->first('max_investment')" helper="Leave blank for no limit">
                    <input type="number" name="max_investment" id="max_investment" value="{{ old('max_investment') }}" step="0.01" min="1" class="w-full bg-surface-card border border-border rounded-lg px-3.5 py-2.5 text-sm text-content placeholder:text-content-muted focus:ring-2 focus:ring-primary/30 focus:border-primary" placeholder="No limit">
                </x-admin.form-group>
            </div>
        </fieldset>

        <fieldset class="mb-8">
            <legend class="text-base font-semibold text-content mb-4">Appearance</legend>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <x-admin.form-group label="Icon Color" for="icon_color" :error="$errors->first('icon_color')" helper="Hex color for the plan icon">
                    <div class="flex items-center gap-3">
                        <input type="color" name="icon_color" id="icon_color" value="{{ old('icon_color', '#4a6cf7') }}" class="w-10 h-10 rounded-lg border border-border cursor-pointer bg-surface-card">
                        <span class="text-sm text-content-muted">Choose a display color</span>
                    </div>
                </x-admin.form-group>

                <x-admin.form-group label="Active" for="is_active">
                    <label class="flex items-center gap-2 cursor-pointer mt-1">
                        <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }} class="rounded border-border text-primary focus:ring-primary">
                        <span class="text-sm text-content">Plan is visible to users</span>
                    </label>
                </x-admin.form-group>
            </div>
        </fieldset>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-border">
            <a href="{{ route('admin.mining.plans') }}" class="px-5 py-2.5 text-sm font-medium text-content bg-surface-alt border border-border rounded-lg hover:bg-surface-alt/80">Cancel</a>
            <button type="submit" class="px-5 py-2.5 text-sm font-medium text-primary-foreground bg-primary hover:bg-primary-hover rounded-lg">Create Plan</button>
        </div>
    </x-admin.card>
</form>

@endsection
