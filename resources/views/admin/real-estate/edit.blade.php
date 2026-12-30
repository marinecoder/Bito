@extends('layouts.admin-dash')
@section('title', 'Edit Property')
@section('content')
    <x-admin.page-header title="Edit Property">
        <x-slot name="actions">
            <a href="{{ route('admin.realestate.index') }}"
               class="inline-flex items-center gap-1.5 bg-primary text-primary-foreground hover:bg-primary-hover rounded-lg px-3 py-1.5 text-xs font-medium transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
                Back
            </a>
        </x-slot>
    </x-admin.page-header>

    @if($errors->any())
        <x-admin.alert type="danger" class="mt-4">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-admin.alert>
    @endif

    <div class="mt-6">
        <x-admin.card>
            <form method="POST" action="{{ route('admin.realestate.update', $property->id) }}" enctype="multipart/form-data">
                @csrf
                @method('POST')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <x-admin.form-group label="Property Name" :required="true">
                        <input name="name" type="text" value="{{ old('name', $property->name) }}" required
                               class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">
                    </x-admin.form-group>

                    <x-admin.form-group label="Location" :required="true">
                        <input name="location" type="text" value="{{ old('location', $property->location) }}" required
                               class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">
                    </x-admin.form-group>

                    <div class="md:col-span-2">
                        <x-admin.form-group label="Description">
                            <textarea name="description" rows="3"
                                      class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">{{ old('description', $property->description) }}</textarea>
                        </x-admin.form-group>
                    </div>

                    {{-- Main Image --}}
                    <x-admin.form-group label="Main Property Image" helper="Leave blank to keep existing. JPEG/PNG/WebP, max 5MB">
                        @if($property->image)
                            <img src="{{ asset('storage/app/public/' . $property->image) }}" alt="Current" class="w-full h-32 object-cover rounded-lg mb-2">
                        @endif
                        <input name="image" type="file" accept="image/jpeg,image/png,image/jpg,image/webp"
                               class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content file:mr-3 file:rounded file:border-0 file:bg-primary file:text-primary-foreground file:px-2 file:py-1 file:text-xs focus:outline-none">
                    </x-admin.form-group>

                    <x-admin.form-group label="Tag">
                        <select name="tag"
                                class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30">
                            <option value="">— None —</option>
                            @foreach(['HOT','NEW','TOP'] as $t)
                                <option value="{{ $t }}" {{ old('tag', $property->tag) === $t ? 'selected' : '' }}>{{ $t }}</option>
                            @endforeach
                        </select>
                    </x-admin.form-group>

                    {{-- Room Gallery --}}
                    <div class="md:col-span-2">
                        <x-admin.form-group label="Room Gallery Images" helper="Upload new images to replace the entire gallery. Leave blank to keep existing.">
                            @if($property->images && count($property->images))
                                <div class="flex gap-2 flex-wrap mb-3">
                                    @foreach($property->images as $room)
                                        <div class="relative">
                                            <img src="{{ asset('storage/app/public/' . $room['url']) }}" alt="{{ $room['label'] }}"
                                                 class="w-20 h-16 object-cover rounded-lg border border-border">
                                            <span class="absolute bottom-0 left-0 right-0 bg-black/60 text-white text-[9px] text-center rounded-b-lg py-0.5 truncate px-1">{{ $room['label'] }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                            <div class="space-y-3">
                                @for($i = 0; $i < 6; $i++)
                                    <div class="flex gap-3 items-center">
                                        <input type="text" name="room_labels[]"
                                               value="{{ old('room_labels.'.$i, $property->images[$i]['label'] ?? '') }}"
                                               placeholder="Label (e.g. Living Room)"
                                               class="w-40 flex-shrink-0 bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none">
                                        <input type="file" name="room_images[]" accept="image/jpeg,image/png,image/jpg,image/webp"
                                               class="flex-1 bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content file:mr-3 file:rounded file:border-0 file:bg-surface-hover file:text-content file:px-2 file:py-1 file:text-xs focus:outline-none">
                                    </div>
                                @endfor
                            </div>
                        </x-admin.form-group>
                    </div>

                    <x-admin.form-group label="Property Value (display)" :required="true">
                        <input name="property_value" type="text" value="{{ old('property_value', $property->property_value) }}" required
                               class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">
                    </x-admin.form-group>

                    <x-admin.form-group label="ROI Percentage (APY %)" :required="true">
                        <input name="roi_percentage" type="number" step="0.01" min="0"
                               value="{{ old('roi_percentage', $property->roi_percentage) }}" required
                               class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">
                    </x-admin.form-group>

                    <x-admin.form-group label="Total Tokens" :required="true">
                        <input name="total_tokens" type="number" min="1"
                               value="{{ old('total_tokens', $property->total_tokens) }}" required
                               class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">
                    </x-admin.form-group>

                    <x-admin.form-group label="Token Price ($)" :required="true">
                        <input name="token_price" type="number" step="0.01" min="0"
                               value="{{ old('token_price', $property->token_price) }}" required
                               class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">
                    </x-admin.form-group>

                    <x-admin.form-group label="Minimum Investment ($)" :required="true">
                        <input name="min_investment" type="number" step="0.01" min="0"
                               value="{{ old('min_investment', $property->min_investment) }}" required
                               class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">
                    </x-admin.form-group>

                    <x-admin.form-group label="Maximum Investment ($)" :required="true">
                        <input name="max_investment" type="number" step="0.01" min="0"
                               value="{{ old('max_investment', $property->max_investment) }}" required
                               class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">
                    </x-admin.form-group>

                    <x-admin.form-group label="ROI Interval" :required="true">
                        <select name="increment_interval" required
                                class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30">
                            @foreach(['Daily','Weekly','Monthly','Hourly'] as $interval)
                                <option value="{{ $interval }}" {{ old('increment_interval', $property->increment_interval) === $interval ? 'selected' : '' }}>{{ $interval }}</option>
                            @endforeach
                        </select>
                    </x-admin.form-group>

                    <x-admin.form-group label="ROI Type" :required="true">
                        <select name="increment_type" required
                                class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30">
                            <option value="Percentage" {{ old('increment_type', $property->increment_type) === 'Percentage' ? 'selected' : '' }}>Percentage of invested amount</option>
                            <option value="Fixed" {{ old('increment_type', $property->increment_type) === 'Fixed' ? 'selected' : '' }}>Fixed amount per interval</option>
                        </select>
                    </x-admin.form-group>

                    <x-admin.form-group label="ROI Amount per Interval" :required="true">
                        <input name="increment_amount" type="number" step="0.0001" min="0"
                               value="{{ old('increment_amount', $property->increment_amount) }}" required
                               class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">
                    </x-admin.form-group>

                    <x-admin.form-group label="Duration (days)" :required="true">
                        <input name="expiration_days" type="number" min="1"
                               value="{{ old('expiration_days', $property->expiration_days) }}" required
                               class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">
                    </x-admin.form-group>

                    <div class="md:col-span-2">
                        <x-admin.form-group label="Property Features">
                            <div class="grid grid-cols-3 gap-3">
                                @for($i = 0; $i < 3; $i++)
                                    <input type="text" name="features[]"
                                           value="{{ old('features.'.$i, $property->features[$i] ?? '') }}"
                                           placeholder="{{ ['3 beds', '2 baths', '2,100 sqft'][$i] ?? 'Feature' }}"
                                           class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">
                                @endfor
                            </div>
                        </x-admin.form-group>
                    </div>

                    <x-admin.form-group label="Status" :required="true">
                        <select name="status" required
                                class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30">
                            <option value="active" {{ old('status', $property->status) === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $property->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </x-admin.form-group>

                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <a href="{{ route('admin.realestate.index') }}"
                       class="px-5 py-2 rounded-lg border border-border text-content text-sm hover:bg-surface-hover transition-colors">Cancel</a>
                    <button type="submit"
                            class="px-6 py-2 bg-primary text-primary-foreground rounded-lg text-sm font-medium hover:bg-primary-hover transition-colors">
                        Update Property
                    </button>
                </div>
            </form>
        </x-admin.card>
    </div>
@endsection
