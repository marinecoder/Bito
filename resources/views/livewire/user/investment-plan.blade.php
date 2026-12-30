<div>
    @if (count($plans) > 0)
        <div class="space-y-[9px] mt-[4px]">

            <x-danger-alert />
            <x-success-alert />

            {{-- Plan Selector --}}
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                <div class="text-[#444] text-[.68rem] uppercase tracking-[.07em] mb-[10px]">Select Investment Plan</div>
                <div x-data="{ open: false }" class="relative">
                    <button type="button" @click="open = !open"
                        class="w-full flex items-center justify-between bg-[#0d0d0d] border border-[#1e1e1e] rounded-[10px] px-[13px] py-[11px] text-left hover:border-[#2a2a2a] transition-colors">
                        <div class="flex items-center gap-[10px]">
                            <div class="w-[32px] h-[32px] rounded-[8px] bg-[#1a1a1a] flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-chart-bar text-[#6e8efb] text-[.75rem]"></i>
                            </div>
                            @if (isset($planSelected) && $planSelected)
                                <span class="text-white text-[.88rem] font-[500]">{{ $planSelected->name }}</span>
                            @else
                                <span class="text-[#333] text-[.88rem]">Choose a planâ€¦</span>
                            @endif
                        </div>
                        <i class="fa-solid fa-chevron-down text-[#444] text-[.75rem] transition-transform"
                           :class="open ? 'rotate-180' : ''"></i>
                    </button>
                    <ul x-show="open" @click.outside="open = false"
                        x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        class="absolute z-20 mt-[6px] w-full rounded-[10px] overflow-hidden max-h-[220px] overflow-y-auto"
                        style="background:#0d0d0d;border:1px solid #2a2a2a;box-shadow:0 8px 32px rgba(0,0,0,.6);">
                        @foreach ($plans as $plan)
                            <li wire:click="selectPlan({{ $plan->id }})" @click="open = false"
                                class="flex items-center gap-[10px] px-[13px] py-[11px] cursor-pointer transition-colors"
                                style="border-bottom:1px solid #161616;"
                                onmouseover="this.style.background='rgba(74,108,247,.06)'"
                                onmouseout="this.style.background=''">
                                <i class="fa-solid fa-chart-bar text-[#6e8efb] text-[.75rem]"></i>
                                <span class="text-[#aaa] text-[.88rem]">{{ $plan->name }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            {{-- Quick Amount Buttons --}}
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                <div class="text-[#444] text-[.68rem] uppercase tracking-[.07em] mb-[10px]">Quick Amount</div>
                <div class="flex flex-wrap gap-[6px]">
                    @foreach ([100, 250, 500, 1000, 1500, 2000] as $amt)
                        <button wire:click="selectAmount('{{ $amt }}')"
                            class="flex-1 min-w-[70px] py-[7px] text-[.75rem] text-[#666] rounded-[8px] transition-all hover:border-[#333] hover:text-[#ccc]"
                            style="background:#1a1a1a;border:1px solid #222;">
                            @money($amt)
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Amount Input --}}
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                <div class="text-[#444] text-[.68rem] uppercase tracking-[.07em] mb-[10px]">Enter Amount</div>
                <div class="flex items-center rounded-[14px] px-[15px] py-[12px]"
                     style="background:#0d0d0d;border:1px solid #1e1e1e;"
                     x-data
                     @focusin="$el.style.borderColor='rgba(74,108,247,.4)'"
                     @focusout="$el.style.borderColor='#1e1e1e'">
                    <span class="font-sora text-[1.6rem] font-[300] text-[#333] mr-[4px]">@userCurrency</span>
                    <input type="number" required wire:model="amountToInvest" wire:keyup="checkIfAmountIsEmpty"
                        placeholder="0.00"
                        min="{{ isset($planSelected) && $planSelected ? $planSelected->min_price : '0' }}"
                        max="{{ isset($planSelected) && $planSelected ? $planSelected->max_price : '10000000000' }}"
                        class="flex-1 border-none outline-none font-sora text-[1.6rem] font-[300] placeholder-[#333] w-full"
                        style="background:transparent;color:#fff;-webkit-appearance:none;">
                </div>
                @if (isset($planSelected) && $planSelected)
                    <div class="flex items-center justify-between mt-[8px]">
                        <span class="text-[#444] text-[.72rem]">Min: <span class="text-[#666]">@money($planSelected->min_price)</span></span>
                        <span class="text-[#444] text-[.72rem]">Max: <span class="text-[#666]">@money($planSelected->max_price)</span></span>
                    </div>
                @endif
            </div>

            {{-- Payment Method --}}
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                <div class="text-[#444] text-[.68rem] uppercase tracking-[.07em] mb-[10px]">Payment Method</div>
                <button wire:click="chanegePaymentMethod('Account Balance')"
                    class="w-full flex items-center gap-[14px] px-[15px] py-[14px] rounded-[13px] transition-all cursor-pointer text-left"
                    style="{{ $paymentMethod == 'Account Balance' ? 'background:rgba(74,108,247,.06);border:1px solid #4a6cf7;' : 'background:#0d0d0d;border:1px solid #1e1e1e;' }}">
                    <div class="w-[44px] h-[44px] rounded-[12px] bg-[#1a1a1a] flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-wallet text-[#6e8efb]"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-white text-[.88rem] font-[500]">Account Balance</div>
                        <div class="text-[#555] text-[.78rem] font-sora mt-[1px]">@money(Auth::user()->account_bal)</div>
                    </div>
                    @if ($paymentMethod == 'Account Balance')
                        <div class="w-[20px] h-[20px] rounded-full flex items-center justify-center flex-shrink-0"
                             style="background:rgba(74,108,247,.15);border:1px solid rgba(74,108,247,.4);">
                            <i class="fa-solid fa-check text-[#6e8efb] text-[.6rem]"></i>
                        </div>
                    @endif
                </button>
            </div>

            {{-- Summary Box --}}
            @if (isset($planSelected) && $planSelected)
                <div class="rounded-[12px] overflow-hidden" style="background:#111;border:1px solid #1e1e1e;">
                    <div class="px-[14px] py-[10px]" style="border-bottom:1px solid #161616;">
                        <div class="text-[#444] text-[.68rem] uppercase tracking-[.07em]">Your Investment Details</div>
                    </div>
                    @php
                        $rows = [
                            ['Name of Plan',      $planSelected->name],
                            ['Plan Price',        \App\Helpers\CurrencyHelper::formatForUser($planSelected->price)],
                            ['Duration',          $planSelected->expiration],
                            ['Profit',            $planSelected->increment_type == 'Fixed'
                                                    ? \App\Helpers\CurrencyHelper::formatForUser($planSelected->increment_amount) . ' ' . $planSelected->increment_interval
                                                    : $planSelected->increment_amount . '% ' . $planSelected->increment_interval],
                            ['Min Deposit',       \App\Helpers\CurrencyHelper::formatForUser($planSelected->min_price)],
                            ['Max Deposit',       \App\Helpers\CurrencyHelper::formatForUser($planSelected->max_price)],
                            ['Min Return',        $planSelected->minr . '%'],
                            ['Max Return',        $planSelected->maxr . '%'],
                            ['Bonus',             \App\Helpers\CurrencyHelper::formatForUser($planSelected->gift)],
                            ['Payment Method',    $paymentMethod ?? '-'],
                        ];
                    @endphp
                    @foreach ($rows as $row)
                        <div class="flex items-center justify-between px-[14px] py-[10px]" style="border-bottom:1px solid #161616;">
                            <span class="text-[#444] text-[.81rem]">{{ $row[0] }}</span>
                            <span class="text-white text-[.81rem] font-[500]">{{ $row[1] }}</span>
                        </div>
                    @endforeach
                    <div class="flex items-center justify-between px-[14px] py-[12px]">
                        <span class="text-[#aaa] text-[.88rem] font-[500]">Amount to Invest</span>
                        <span class="font-sora text-[1.2rem] font-[700] text-blue2">{{ \App\Helpers\CurrencyHelper::formatForUser($amountToInvest ?? 0) }}</span>
                    </div>
                </div>
            @endif

            {{-- Submit --}}
            <form wire:submit.prevent="joinPlan">
                <button type="submit" {{ $disabled }}
                    class="w-full py-[14px] rounded-[12px] text-[.95rem] font-[500] transition-all"
                    style="{{ $disabled ? 'background:#161616;color:#2a2a2a;cursor:not-allowed;' : 'background:#4a6cf7;color:#fff;' }}">
                    Confirm &amp; Invest
                </button>
            </form>

            <p class="text-center text-[.82rem] text-[#6e8efb]" wire:loading wire:target="joinPlan">
                <i class="fa-solid fa-circle-notch fa-spin mr-[6px]"></i>Processingâ€¦
            </p>

        </div>
    @else
        <div class="text-center py-12 px-5 text-[#444]">
            <i class="fa-solid fa-chart-bar text-[2rem] block mb-[10px] opacity-20"></i>
            <p class="text-[.84rem]">No investment plans available at the moment.<br>Please contact support for more information.</p>
        </div>
    @endif
</div>
