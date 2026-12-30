@extends('layouts.dash1')
@section('title', 'Real Estate')
@section('content')

    <x-danger-alert />
    <x-success-alert />

    @include('user.partials.ticker-tape')
    @include('user.partials.quick-nav')
    @include('user.partials.page-header', ['title' => 'Real Estate', 'subtitle' => 'Invest in tokenized real estate globally'])

    {{-- Info Banner --}}
    <div class="bg-blue-500/5 border border-blue-500/20 rounded-[11px] p-[12px_14px] mb-5 flex items-center gap-3">
        <i class="fa-solid fa-circle-info text-blue-400 text-[.85rem] flex-shrink-0"></i>
        <div class="text-[.75rem] text-[#888] leading-[1.5]">Invest in tokenized real estate globally. Tap any property to view details. Each token represents fractional ownership with periodic returns.</div>
    </div>

    {{-- Property Grid --}}
    <div class="space-y-4 mb-6">
        @forelse($properties as $property)
            @php
                $tagClasses = [
                    'HOT' => 'bg-red-500/85 text-white',
                    'NEW' => 'bg-emerald-500/85 text-black',
                    'TOP' => 'bg-yellow-400/85 text-black',
                ];
                $roomCount = is_array($property->images) ? count($property->images) : 0;
            @endphp
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[14px] overflow-hidden cursor-pointer group"
                 x-data
                 @click="$dispatch('open-property', { id: {{ $property->id }} })">

                {{-- Hero Image --}}
                <div class="relative w-full h-[160px] overflow-hidden">
                    @if($property->image)
                        <img src="{{ asset('storage/app/public/' . $property->image) }}"
                             alt="{{ $property->name }}"
                             loading="lazy"
                             class="w-full h-full object-cover transition-transform duration-[400ms] group-hover:scale-[1.04]"/>
                    @else
                        <div class="w-full h-full bg-[#0d0d0d] flex items-center justify-center text-[#333]">
                            <i class="fa-solid fa-building text-4xl"></i>
                        </div>
                    @endif

                    @if($property->tag)
                        <span class="absolute top-[10px] left-[10px] px-[9px] py-[3px] rounded-[5px] text-[.65rem] font-bold {{ $tagClasses[$property->tag] ?? '' }}">
                            {{ $property->tag }}
                        </span>
                    @endif

                    @if($roomCount > 0)
                        <div class="absolute bottom-[10px] right-[10px] bg-black/65 rounded-[7px] px-[10px] py-[4px] text-[.68rem] text-white flex items-center gap-[5px] backdrop-blur-sm">
                            <i class="fa-solid fa-images"></i> {{ $roomCount }} {{ Str::plural('photo', $roomCount) }}
                        </div>
                    @endif
                </div>

                {{-- Card Body --}}
                <div class="p-[14px]">
                    <div class="font-medium text-[.9rem] mb-[3px]">{{ $property->name }}</div>
                    <div class="text-[#444] text-[.72rem] mb-[9px] flex items-center gap-[4px]">
                        <i class="fa-solid fa-location-dot"></i>{{ $property->location }}
                    </div>
                    <div class="text-[.74rem] text-[#555] leading-[1.5] mb-[10px] line-clamp-2">{{ $property->description }}</div>

                    {{-- Features --}}
                    @if($property->features && count($property->features))
                        <div class="flex gap-[14px] mb-[11px] flex-wrap">
                            @foreach($property->features as $feature)
                                <div class="text-[.74rem] text-[#555] flex items-center gap-[5px]">
                                    @if(str_contains(strtolower($feature), 'bed'))
                                        <i class="fa-solid fa-bed text-[#444]"></i>
                                    @elseif(str_contains(strtolower($feature), 'bath'))
                                        <i class="fa-solid fa-bath text-[#444]"></i>
                                    @else
                                        <i class="fa-solid fa-ruler-combined text-[#444]"></i>
                                    @endif
                                    {{ $feature }}
                                </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- Stats Row --}}
                    <div class="flex justify-between mb-[12px]">
                        <div>
                            <div class="font-medium text-[.84rem]">{{ $property->property_value }}</div>
                            <div class="text-[#444] text-[.65rem] mt-0.5">Value</div>
                        </div>
                        <div>
                            <div class="font-medium text-[.84rem] text-[#00d47c]">{{ $property->roi_percentage }}% APY</div>
                            <div class="text-[#444] text-[.65rem] mt-0.5">Return</div>
                        </div>
                        <div>
                            <div class="font-medium text-[.84rem]">{{ number_format($property->total_tokens - $property->tokens_sold) }}</div>
                            <div class="text-[#444] text-[.65rem] mt-0.5">Available</div>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="grid grid-cols-2 gap-[8px]">
                        <button type="button"
                                @click.stop="$dispatch('open-property', { id: {{ $property->id }} })"
                                class="py-[10px] rounded-[9px] border border-[#2a2a2a] bg-[#1a1a1a] text-[#aaa] font-medium text-[.82rem] flex items-center justify-center gap-[7px] hover:opacity-[.85]">
                            <i class="fa-solid fa-images"></i> View Rooms
                        </button>
                        <button type="button"
                                @click.stop="$dispatch('open-invest', { id: {{ $property->id }} })"
                                class="py-[10px] rounded-[9px] border-none bg-[#4a6cf7] text-white font-medium text-[.82rem] flex items-center justify-center gap-[7px] hover:opacity-[.85]">
                            <i class="fa-solid fa-coins"></i> Invest Now
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-16 text-[#555]">
                <i class="fa-solid fa-building text-4xl mb-3 block"></i>
                <div class="text-[.9rem]">No properties available at the moment.</div>
            </div>
        @endforelse
    </div>

    {{-- My Investments Link --}}
    @if($myInvestmentsCount > 0)
        <a href="{{ route('myrealestate') }}"
           class="fixed bottom-20 right-4 z-30 flex items-center gap-2 bg-[#4a6cf7] text-white rounded-full px-4 py-2.5 text-[.82rem] font-semibold shadow-lg">
            <i class="fa-solid fa-briefcase"></i>
            My Investments ({{ $myInvestmentsCount }})
        </a>
    @endif

    {{-- Property Gallery Sheet --}}
    <div id="propGalleryBg"
         class="fixed inset-0 bg-black/70 flex items-end justify-center opacity-0 pointer-events-none transition-opacity duration-300"
         style="z-index: 800;"
         x-data="propertyGallery()"
         @open-property.window="openProperty($event.detail.id)"
         @click.self="close()">

        <div class="bg-[#0d0d0d] w-full max-w-lg rounded-t-[20px] max-h-[96vh] flex flex-col overflow-hidden"
             x-show="open"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full">

            {{-- Handle & Header --}}
            <div class="flex justify-center pt-3 pb-1 flex-shrink-0">
                <div class="w-10 h-1 bg-[#333] rounded-full"></div>
            </div>
            <div class="flex items-center justify-between px-4 py-3 border-b border-[#1a1a1a] flex-shrink-0">
                <button @click="close()" class="w-7 h-7 flex items-center justify-center text-[#666] hover:text-white">
                    <i class="fa-solid fa-xmark"></i>
                </button>
                <span class="font-semibold text-[.9rem]" x-text="property?.name"></span>
                <div class="w-7"></div>
            </div>

            {{-- Hero Image with navigation --}}
            <div class="relative w-full flex-shrink-0" style="height:260px;background:#0a0a0a">
                <img x-bind:src="currentImage?.display" x-bind:alt="currentImage?.label"
                     class="w-full h-full object-cover transition-opacity duration-200" style="opacity:1"/>
                <div class="absolute bottom-3 left-3 bg-black/70 rounded-[7px] px-3 py-1 text-[.78rem] text-white backdrop-blur-sm"
                     x-text="currentImage?.label"></div>
                <button @click="prevPhoto()" class="absolute left-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-black/60 border-none text-white flex items-center justify-center cursor-pointer">
                    <i class="fa-solid fa-chevron-left text-[.8rem]"></i>
                </button>
                <button @click="nextPhoto()" class="absolute right-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-black/60 border-none text-white flex items-center justify-center cursor-pointer">
                    <i class="fa-solid fa-chevron-right text-[.8rem]"></i>
                </button>
                <div class="absolute top-3 right-3 bg-black/60 rounded-[20px] px-2.5 py-1 text-[.72rem] text-white"
                     x-text="(photoIndex + 1) + ' / ' + allPhotos.length"></div>
            </div>

            {{-- Thumbnails --}}
            <div class="flex gap-2 px-4 py-3 overflow-x-auto flex-shrink-0 border-b border-[#161616]" style="scrollbar-width:none">
                <template x-for="(photo, i) in allPhotos" :key="i">
                    <button @click="photoIndex = i"
                            class="flex-shrink-0 w-16 h-12 rounded-lg overflow-hidden border-2 transition-colors"
                            :class="photoIndex === i ? 'border-[#4a6cf7]' : 'border-transparent'">
                        <img :src="photo.display" :alt="photo.label" class="w-full h-full object-cover"/>
                    </button>
                </template>
            </div>

            {{-- Scrollable body --}}
            <div class="overflow-y-auto flex-1 px-4 py-4 space-y-4">
                {{-- Description --}}
                <p class="text-[.8rem] text-[#777] leading-[1.7]" x-text="property?.description"></p>

                {{-- Stats --}}
                <div class="grid grid-cols-3 gap-2">
                    <div class="bg-[#111] border border-[#1e1e1e] rounded-[9px] p-3 text-center">
                        <div class="font-semibold text-[.82rem]" x-text="property?.property_value"></div>
                        <div class="text-[#444] text-[.65rem] mt-0.5">Value</div>
                    </div>
                    <div class="bg-[#111] border border-[#1e1e1e] rounded-[9px] p-3 text-center">
                        <div class="font-semibold text-[.82rem] text-[#00d47c]" x-text="property?.roi_percentage + '% APY'"></div>
                        <div class="text-[#444] text-[.65rem] mt-0.5">Return</div>
                    </div>
                    <div class="bg-[#111] border border-[#1e1e1e] rounded-[9px] p-3 text-center">
                        <div class="font-semibold text-[.82rem]" x-text="property?.available_tokens_display"></div>
                        <div class="text-[#444] text-[.65rem] mt-0.5">Available</div>
                    </div>
                </div>

                {{-- Meta --}}
                <div class="bg-[#111] border border-[#1e1e1e] rounded-[11px] overflow-hidden divide-y divide-[#1a1a1a]">
                    <div class="flex justify-between px-4 py-3 text-[.8rem]">
                        <span class="text-[#666]">Minimum Investment</span>
                        <span class="font-medium" x-text="'$' + property?.min_investment_display"></span>
                    </div>
                    <div class="flex justify-between px-4 py-3 text-[.8rem]">
                        <span class="text-[#666]">Duration</span>
                        <span class="font-medium" x-text="property?.expiration_days + ' days'"></span>
                    </div>
                    <div class="flex justify-between px-4 py-3 text-[.8rem]">
                        <span class="text-[#666]">ROI Interval</span>
                        <span class="font-medium" x-text="property?.increment_interval"></span>
                    </div>
                    <div class="flex justify-between px-4 py-3 text-[.8rem]">
                        <span class="text-[#666]">Token Price</span>
                        <span class="font-medium" x-text="'$' + property?.token_price_display"></span>
                    </div>
                </div>

                <button @click="close(); $dispatch('open-invest', { id: property?.id })"
                        type="button"
                        class="w-full py-[14px] rounded-[9px] border-none bg-[#4a6cf7] text-white font-semibold text-[.9rem] flex items-center justify-center gap-2 cursor-pointer hover:opacity-[.85]">
                    <i class="fa-solid fa-coins"></i> Invest Now
                </button>
            </div>
        </div>
    </div>

    {{-- Invest Sheet (pure Alpine — uses RE_PROPERTIES JSON, submits via plain form POST) --}}
    <div class="fixed inset-0 bg-black/70 flex items-end sm:items-center justify-center overflow-y-auto overscroll-contain opacity-0 pointer-events-none transition-opacity duration-300"
         style="z-index: 800;"
         x-data="investSheet()"
         @open-invest.window="openInvest($event.detail.id)"
         :class="open ? 'opacity-100 pointer-events-auto' : ''"
         @click.self="close()">

        <div class="bg-[#0d0d0d] w-full max-w-lg rounded-t-[20px] sm:rounded-[20px] max-h-[85vh] sm:max-h-[90vh] flex flex-col overflow-hidden mt-auto sm:my-auto"
             x-show="open"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-y-full sm:translate-y-0 sm:opacity-0"
             x-transition:enter-end="translate-y-0 sm:opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-y-0 sm:opacity-100"
             x-transition:leave-end="translate-y-full sm:translate-y-0 sm:opacity-0">

            <div class="flex justify-center pt-3 pb-1 flex-shrink-0 sm:hidden">
                <div class="w-10 h-1 bg-[#333] rounded-full"></div>
            </div>
            <div class="flex items-center justify-between px-4 py-3 border-b border-[#1a1a1a] flex-shrink-0">
                <button type="button" @click="close()" class="w-7 h-7 flex items-center justify-center text-[#666] hover:text-white">
                    <i class="fa-solid fa-xmark"></i>
                </button>
                <span class="font-semibold text-[.9rem]">Invest in Property</span>
                <div class="w-7"></div>
            </div>

            <form method="POST" action="{{ route('realestate.invest') }}" @submit="return onFormSubmit($event)"
                  class="overflow-y-auto overscroll-contain flex-1 p-4 space-y-4" style="-webkit-overflow-scrolling: touch;" x-show="property">
                @csrf
                <input type="hidden" name="property_id" :value="property?.id">
                {{-- Property Summary --}}
                <div class="bg-[#0d0d0d] border border-[#1e1e1e] rounded-[11px] p-4">
                    <div class="font-semibold text-[.9rem] mb-1" x-text="property?.name"></div>
                    <div class="text-[#555] text-[.72rem] flex items-center gap-1 mb-3">
                        <i class="fa-solid fa-location-dot"></i><span x-text="property?.location"></span>
                    </div>
                    <div class="grid grid-cols-3 gap-2 text-center">
                        <div>
                            <div class="font-semibold text-[.82rem]" x-text="property?.property_value"></div>
                            <div class="text-[#444] text-[.62rem] mt-0.5">Value</div>
                        </div>
                        <div>
                            <div class="font-semibold text-[.82rem] text-[#00d47c]" x-text="property?.roi_percentage + '% APY'"></div>
                            <div class="text-[#444] text-[.62rem] mt-0.5">Return</div>
                        </div>
                        <div>
                            <div class="font-semibold text-[.82rem]"><span x-text="property?.expiration_days"></span> days</div>
                            <div class="text-[#444] text-[.62rem] mt-0.5">Duration</div>
                        </div>
                    </div>
                </div>

                {{-- Balance --}}
                <div class="bg-[#111] border border-[#1e1e1e] rounded-[9px] p-3 flex items-center justify-between">
                    <span class="text-[#666] text-[.78rem]">Available Balance</span>
                    <span class="font-semibold text-[.85rem]">${{ number_format(Auth::user()->account_bal ?? 0, 2) }}</span>
                </div>

                {{-- Error --}}
                <template x-if="error">
                    <div class="bg-red-500/10 border border-red-500/30 text-red-400 text-[.78rem] rounded-[9px] px-3 py-2" x-text="error"></div>
                </template>

                {{-- Amount Input --}}
                <div>
                    <label class="text-[#666] text-[.78rem] mb-1 block">
                        Investment Amount (min $<span x-text="property?.min_investment_display"></span> — max $<span x-text="property?.max_investment_display"></span>)
                    </label>
                    <input x-model="amount" name="amount" type="number"
                           :min="property?.min_investment" :max="property?.max_investment" step="0.01"
                           placeholder="Enter amount in USD"
                           class="w-full bg-[#0d0d0d] border border-[#1e1e1e] rounded-[9px] px-4 py-3 text-[.88rem] text-white focus:outline-none focus:border-[#4a6cf7]"/>
                </div>

                {{-- Quick amount buttons --}}
                <div class="flex gap-2 flex-wrap">
                    <template x-for="preset in [500, 1000, 2500, 5000]" :key="preset">
                        <button type="button"
                                x-show="property && preset >= property.min_investment && preset <= property.max_investment"
                                @click="amount = preset"
                                class="px-3 py-1.5 bg-[#1a1a1a] border border-[#2a2a2a] rounded-[7px] text-[.74rem] text-[#aaa] hover:border-[#4a6cf7] hover:text-white transition-colors"
                                x-text="'$' + preset.toLocaleString()"></button>
                    </template>
                </div>

                {{-- Token estimate --}}
                <div class="text-[.74rem] text-[#666]" x-show="amount > 0 && property?.token_price > 0">
                    ≈ <span class="text-white font-medium" x-text="Math.floor((amount || 0) / (property?.token_price || 1)).toLocaleString()"></span> tokens
                    at $<span x-text="property?.token_price_display"></span>/token
                </div>

                {{-- Submit --}}
                <button type="submit" :disabled="loading"
                        class="w-full py-[13px] rounded-[9px] border-none bg-[#4a6cf7] text-white font-semibold text-[.9rem] flex items-center justify-center gap-2 cursor-pointer hover:opacity-[.88] disabled:opacity-50 disabled:cursor-not-allowed transition-opacity">
                    <span x-show="!loading"><i class="fa-solid fa-coins"></i> Invest Now</span>
                    <span x-show="loading" class="flex items-center gap-2">
                        <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                        </svg>
                        Processing...
                    </span>
                </button>
            </form>
        </div>
    </div>

@endsection

@php
$rePropertiesJson = $properties->keyBy('id')->map(function($p) {
    $imgs = collect($p->images ?? []);
    $all = [];
    if ($p->image) {
        $all[] = ['label' => $p->name, 'display' => asset('storage/app/public/' . $p->image)];
    }
    foreach ($imgs as $room) {
        $all[] = ['label' => $room['label'] ?? 'Room', 'display' => asset('storage/app/public/' . $room['url'])];
    }
    return [
        'id'                       => $p->id,
        'name'                     => $p->name,
        'location'                 => $p->location,
        'description'              => $p->description,
        'property_value'           => $p->property_value,
        'roi_percentage'           => $p->roi_percentage,
        'expiration_days'          => $p->expiration_days,
        'increment_interval'       => $p->increment_interval,
        'min_investment'           => $p->min_investment,
        'min_investment_display'   => number_format($p->min_investment, 2),
        'max_investment'           => $p->max_investment,
        'max_investment_display'   => number_format($p->max_investment, 2),
        'token_price'              => $p->token_price,
        'token_price_display'      => number_format($p->token_price, 2),
        'total_tokens'             => $p->total_tokens,
        'tokens_sold'              => $p->tokens_sold,
        'available_tokens_display' => number_format($p->total_tokens - $p->tokens_sold),
        'photos'                   => $all,
    ];
});
@endphp

@push('scripts')
<script>
const RE_PROPERTIES = @json($rePropertiesJson);

function propertyGallery() {
    return {
        open: false,
        property: null,
        allPhotos: [],
        photoIndex: 0,
        get currentImage() {
            return this.allPhotos[this.photoIndex] ?? { display: '', label: '' };
        },
        openProperty(id) {
            const p = RE_PROPERTIES[id];
            if (!p) return;
            this.property   = p;
            this.allPhotos  = p.photos.length ? p.photos : [{ display: '', label: 'No image' }];
            this.photoIndex = 0;
            this.open = true;
            document.getElementById('propGalleryBg').classList.replace('opacity-0', 'opacity-100');
            document.getElementById('propGalleryBg').classList.replace('pointer-events-none', 'pointer-events-auto');
        },
        close() {
            this.open = false;
            document.getElementById('propGalleryBg').classList.replace('opacity-100', 'opacity-0');
            document.getElementById('propGalleryBg').classList.replace('pointer-events-auto', 'pointer-events-none');
        },
        prevPhoto() { this.photoIndex = (this.photoIndex - 1 + this.allPhotos.length) % this.allPhotos.length; },
        nextPhoto() { this.photoIndex = (this.photoIndex + 1) % this.allPhotos.length; },
    };
}

// Handle successful investment from Livewire
window.addEventListener('re-invest-success', e => {
    if (typeof showToast === 'function') showToast(e.detail.message, 'green');
});

function investSheet() {
    return {
        open: false,
        property: null,
        amount: 0,
        error: '',
        loading: false,
        openInvest(id) {
            const p = RE_PROPERTIES[id];
            if (!p) { return; }
            this.property = p;
            this.amount = parseFloat(p.min_investment) || 0;
            this.error = '';
            this.loading = false;
            this.open = true;
        },
        close() {
            this.open = false;
            this.loading = false;
        },
        // Client-side validation before native form submit
        onFormSubmit(e) {
            if (!this.property) { e.preventDefault(); return false; }
            const amt = parseFloat(this.amount);
            if (!amt || amt <= 0) {
                e.preventDefault();
                this.error = 'Please enter a valid amount.';
                return false;
            }
            if (amt < this.property.min_investment || amt > this.property.max_investment) {
                e.preventDefault();
                this.error = 'Amount must be between $' + this.property.min_investment_display
                    + ' and $' + this.property.max_investment_display + '.';
                return false;
            }
            this.error = '';
            this.loading = true;
            // Allow native form POST to proceed; controller will redirect with flash message
            return true;
        },
    };
}
</script>
@endpush
