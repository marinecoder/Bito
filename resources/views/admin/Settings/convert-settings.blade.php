@extends('layouts.admin-dash')
@section('title', $title ?? 'Convert Fee Settings')

@section('content')
    <x-admin.page-header title="Convert Fee Settings" subtitle="Set the platform-wide percentage fee charged on every crypto conversion." />

    @if (count($errors) > 0)
        <x-admin.alert type="danger" :dismissible="true" class="mt-4">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </x-admin.alert>
    @endif

    @if (session('success'))
        <x-admin.alert type="success" :dismissible="true" class="mt-4">{{ session('success') }}</x-admin.alert>
    @endif

    <div class="max-w-lg mx-auto mt-6">
        <x-admin.card>
            <form method="POST" action="{{ route('admin.convert.settings.update') }}">
                @csrf
                <div class="space-y-5">
                    <x-admin.form-group label="Conversion Fee (%)" for="conversion_fee">
                        <p class="text-xs text-content-muted mb-2">Percentage deducted from every conversion. E.g. enter <strong>1.5</strong> for 1.5%.</p>
                        <div class="flex items-center gap-2">
                            <input type="number" step="0.01" min="0" max="100" name="conversion_fee" id="conversion_fee"
                                   value="{{ old('conversion_fee', $settingsCont->conversion_fee ?? 1.0) }}"
                                   class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary" />
                            <span class="text-content-muted text-sm font-medium flex-shrink-0">%</span>
                        </div>
                    </x-admin.form-group>

                    <div>
                        <button type="submit"
                                class="bg-primary text-primary-foreground hover:bg-primary-hover rounded-lg px-5 py-2 text-sm font-medium transition-colors focus:outline-none focus:ring-2 focus:ring-primary/30">
                            Save Changes
                        </button>
                    </div>
                </div>
            </form>
        </x-admin.card>
    </div>
@endsection
