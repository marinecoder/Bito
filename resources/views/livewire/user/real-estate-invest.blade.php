<div x-data
     @open-invest.window="@this.call('loadProperty', $event.detail.id)">
    @if(isset($property))
    <div class="space-y-4">
        {{-- Property Summary --}}
        <div class="bg-[#0d0d0d] border border-[#1e1e1e] rounded-[11px] p-4">
            <div class="font-semibold text-[.9rem] mb-1">{{ $property->name }}</div>
            <div class="text-[#555] text-[.72rem] flex items-center gap-1 mb-3">
                <i class="fa-solid fa-location-dot"></i>{{ $property->location }}
            </div>
            <div class="grid grid-cols-3 gap-2 text-center">
                <div>
                    <div class="font-semibold text-[.82rem]">{{ $property->property_value }}</div>
                    <div class="text-[#444] text-[.62rem] mt-0.5">Value</div>
                </div>
                <div>
                    <div class="font-semibold text-[.82rem] text-[#00d47c]">{{ $property->roi_percentage }}% APY</div>
                    <div class="text-[#444] text-[.62rem] mt-0.5">Return</div>
                </div>
                <div>
                    <div class="font-semibold text-[.82rem]">{{ $property->expiration_days }} days</div>
                    <div class="text-[#444] text-[.62rem] mt-0.5">Duration</div>
                </div>
            </div>
        </div>

        {{-- Balance --}}
        <div class="bg-[#111] border border-[#1e1e1e] rounded-[9px] p-3 flex items-center justify-between">
            <span class="text-[#666] text-[.78rem]">Available Balance</span>
            <span class="font-semibold text-[.85rem]">${{ number_format($balance, 2) }}</span>
        </div>

        {{-- Error --}}
        @if($feedback)
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 text-[.78rem] rounded-[9px] px-3 py-2">
                {{ $feedback }}
            </div>
        @endif

        {{-- Amount Input --}}
        <div>
            <label class="text-[#666] text-[.78rem] mb-1 block">
                Investment Amount (min ${{ number_format($property->min_investment, 2) }} — max ${{ number_format($property->max_investment, 2) }})
            </label>
            <input wire:model.lazy="amount" type="number"
                   min="{{ $property->min_investment }}" max="{{ $property->max_investment }}" step="0.01"
                   placeholder="Enter amount in USD"
                   class="w-full bg-[#0d0d0d] border border-[#1e1e1e] rounded-[9px] px-4 py-3 text-[.88rem] text-white focus:outline-none focus:border-[#4a6cf7]"/>
        </div>

        {{-- Quick amount buttons --}}
        <div class="flex gap-2 flex-wrap">
            @foreach([500, 1000, 2500, 5000] as $preset)
                @if($preset >= $property->min_investment && $preset <= $property->max_investment)
                    <button wire:click="$set('amount', {{ $preset }})" type="button"
                            class="px-3 py-1.5 bg-[#1a1a1a] border border-[#2a2a2a] rounded-[7px] text-[.74rem] text-[#aaa] hover:border-[#4a6cf7] hover:text-white transition-colors">
                        ${{ number_format($preset) }}
                    </button>
                @endif
            @endforeach
        </div>

        {{-- Token estimate --}}
        @if($amount > 0 && $property->token_price > 0)
            <div class="text-[.74rem] text-[#666]">
                ≈ <span class="text-white font-medium">{{ number_format(floor($amount / $property->token_price)) }}</span> tokens
                at ${{ number_format($property->token_price, 2) }}/token
            </div>
        @endif

        {{-- Submit --}}
        <button wire:click="invest" type="button"
                class="w-full py-[13px] rounded-[9px] border-none bg-[#4a6cf7] text-white font-semibold text-[.9rem] flex items-center justify-center gap-2 cursor-pointer hover:opacity-[.88] disabled:opacity-50 disabled:cursor-not-allowed transition-opacity"
                wire:loading.attr="disabled">
            <span wire:loading.remove wire:target="invest"><i class="fa-solid fa-coins"></i> Invest Now</span>
            <span wire:loading wire:target="invest" class="flex items-center gap-2">
                <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                </svg>
                Processing...
            </span>
        </button>
    </div>
    @else
        <div class="text-center text-[#555] text-[.82rem] py-8">Select a property to invest.</div>
    @endif
</div>
