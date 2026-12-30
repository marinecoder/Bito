@php
    $captchaA = rand(1, 12);
    $captchaB = rand(1, 12);
    $captchaAnswer = (string) ($captchaA + $captchaB);
@endphp

@extends('layouts.guest1')
@section('title', 'Sign up')
@section('content')

<div class="w-full max-w-2xl mx-auto">
    <div class="bg-surface-raised border border-surface-border rounded-2xl p-8 sm:p-10 animate-slide-up">

        {{-- Icon header --}}
        <div class="flex justify-center mb-5">
            <i class="fa-solid fa-user-plus text-primary text-3xl"></i>
        </div>

        <h1 class="font-display font-extrabold text-2xl sm:text-3xl text-content-primary text-center tracking-tight">Create your account</h1>
        <p class="text-content-secondary text-sm text-center mt-2 mb-8">Start trading in minutes</p>

        {{-- Status Alert --}}
        @if (Session::has('status'))
            <div class="mb-6 flex items-start gap-3 p-4 rounded-xl bg-red-500/10 border border-red-500/20">
                <i class="fa-solid fa-circle-exclamation text-red-400 mt-0.5 flex-shrink-0"></i>
                <p class="text-sm text-red-300">{{ session('status') }}</p>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            {{-- Row 1: Name + Username --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-content-secondary mb-1.5 uppercase tracking-wide">Full Name</label>
                    <div class="relative">
                        <i class="fa-solid fa-user absolute left-4 top-1/2 -translate-y-1/2 text-content-secondary text-sm pointer-events-none"></i>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Full name"
                            class="w-full bg-surface-overlay border border-surface-border rounded-xl pl-11 pr-4 py-3 text-sm text-content-primary placeholder:text-content-tertiary outline-none focus:border-primary transition-colors">
                    </div>
                    @error('name')<p class="mt-1 text-xs text-loss">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-medium text-content-secondary mb-1.5 uppercase tracking-wide">Username</label>
                    <div class="relative">
                        <i class="fa-solid fa-at absolute left-4 top-1/2 -translate-y-1/2 text-content-secondary text-sm pointer-events-none"></i>
                        <input type="text" name="username" value="{{ old('username') }}" required placeholder="Username"
                            class="w-full bg-surface-overlay border border-surface-border rounded-xl pl-11 pr-4 py-3 text-sm text-content-primary placeholder:text-content-tertiary outline-none focus:border-primary transition-colors">
                    </div>
                    @error('username')<p class="mt-1 text-xs text-loss">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Row 2: Email + Phone --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-content-secondary mb-1.5 uppercase tracking-wide">Email</label>
                    <div class="relative">
                        <i class="fa-solid fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-content-secondary text-sm pointer-events-none"></i>
                        <input type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="Email address"
                            class="w-full bg-surface-overlay border border-surface-border rounded-xl pl-11 pr-4 py-3 text-sm text-content-primary placeholder:text-content-tertiary outline-none focus:border-primary transition-colors">
                    </div>
                    @error('email')<p class="mt-1 text-xs text-loss">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-medium text-content-secondary mb-1.5 uppercase tracking-wide">Phone</label>
                    <div class="relative">
                        <i class="fa-solid fa-phone absolute left-4 top-1/2 -translate-y-1/2 text-content-secondary text-sm pointer-events-none"></i>
                        <input type="text" name="phone" value="{{ old('phone') }}" required maxlength="13" placeholder="Phone number"
                            class="w-full bg-surface-overlay border border-surface-border rounded-xl pl-11 pr-4 py-3 text-sm text-content-primary placeholder:text-content-tertiary outline-none focus:border-primary transition-colors">
                    </div>
                    @error('phone')<p class="mt-1 text-xs text-loss">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Row 3: Gender + Country --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-content-secondary mb-1.5 uppercase tracking-wide">Gender</label>
                    <div class="relative">
                        <i class="fa-solid fa-venus-mars absolute left-4 top-1/2 -translate-y-1/2 text-content-secondary text-sm pointer-events-none z-10"></i>
                        <select name="gender" required
                            class="w-full bg-surface-overlay border border-surface-border rounded-xl pl-11 pr-4 py-3 text-sm text-content-primary outline-none focus:border-primary transition-colors">
                            <option value="">Select Gender</option>
                            <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                            <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Others" {{ old('gender') == 'Others' ? 'selected' : '' }}>Others</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-content-secondary mb-1.5 uppercase tracking-wide">Country</label>
                    <div class="relative">
                        <i class="fa-solid fa-globe absolute left-4 top-1/2 -translate-y-1/2 text-content-secondary text-sm pointer-events-none z-10"></i>
                        <select name="country" required
                            class="w-full bg-surface-overlay border border-surface-border rounded-xl pl-11 pr-4 py-3 text-sm text-content-primary outline-none focus:border-primary transition-colors">
                            @include('auth.countries')
                        </select>
                    </div>
                </div>
            </div>

            {{-- Preferred Currency --}}
            <div>
                <label class="block text-xs font-medium text-content-secondary mb-1.5 uppercase tracking-wide">Preferred Currency</label>
                <div class="relative">
                    <i class="fa-solid fa-coins absolute left-4 top-1/2 -translate-y-1/2 text-content-secondary text-sm pointer-events-none z-10"></i>
                    <select name="currency_code" required
                        class="w-full bg-surface-overlay border border-surface-border rounded-xl pl-11 pr-4 py-3 text-sm text-content-primary outline-none focus:border-primary transition-colors">  
                    @foreach(\App\Models\ExchangeRate::where('is_active', true)->orderBy('currency_code')->get() as $rate)
                            <option value="{{ $rate->currency_code }}" style="background:#1a1d23;color:#e5e7eb" {{ old('currency_code', 'USD') == $rate->currency_code ? 'selected' : '' }}>
                                {{ $rate->currency_code }} ({{ html_entity_decode($rate->currency_symbol) }}){{ $rate->currency_name ? ' — ' . $rate->currency_name : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @error('currency_code')<p class="mt-1 text-xs text-loss">{{ $message }}</p>@enderror
                <p class="mt-1 text-xs text-content-tertiary">All balances and amounts will be displayed in this currency</p>
            </div>

            {{-- Row 4: Password + Confirm --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-content-secondary mb-1.5 uppercase tracking-wide">Password</label>
                    <div x-data="{ show: false }" class="relative">
                        <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-content-secondary text-sm pointer-events-none"></i>
                        <input :type="show ? 'text' : 'password'" name="password" required autocomplete="new-password" placeholder="Password"
                            class="w-full bg-surface-overlay border border-surface-border rounded-xl pl-11 pr-11 py-3 text-sm text-content-primary placeholder:text-content-tertiary outline-none focus:border-primary transition-colors">
                        <button type="button" @click="show = !show"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-content-secondary hover:text-content-primary p-1 bg-transparent border-0 cursor-pointer transition-colors">
                            <i :class="show ? 'fa-solid fa-eye' : 'fa-solid fa-eye-slash'" class="text-sm"></i>
                        </button>
                    </div>
                    @error('password')<p class="mt-1 text-xs text-loss">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-medium text-content-secondary mb-1.5 uppercase tracking-wide">Confirm Password</label>
                    <div x-data="{ show2: false }" class="relative">
                        <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-content-secondary text-sm pointer-events-none"></i>
                        <input :type="show2 ? 'text' : 'password'" name="password_confirmation" required placeholder="Confirm password"
                            class="w-full bg-surface-overlay border border-surface-border rounded-xl pl-11 pr-11 py-3 text-sm text-content-primary placeholder:text-content-tertiary outline-none focus:border-primary transition-colors">
                        <button type="button" @click="show2 = !show2"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-content-secondary hover:text-content-primary p-1 bg-transparent border-0 cursor-pointer transition-colors">
                            <i :class="show2 ? 'fa-solid fa-eye' : 'fa-solid fa-eye-slash'" class="text-sm"></i>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Referral (conditional) --}}
            @if (Session::has('ref_by'))
                <div>
                    <label class="block text-xs font-medium text-content-secondary mb-1.5 uppercase tracking-wide">Referral ID</label>
                    <div class="relative">
                        <i class="fa-solid fa-link absolute left-4 top-1/2 -translate-y-1/2 text-content-secondary text-sm pointer-events-none"></i>
                        <input type="text" name="ref_by" value="{{ session('ref_by') }}" required placeholder="Referral Code"
                            class="w-full bg-surface-overlay border border-surface-border rounded-xl pl-11 pr-4 py-3 text-sm text-content-primary placeholder:text-content-tertiary outline-none focus:border-primary transition-colors">
                    </div>
                </div>
            @endif

            {{-- Captcha --}}
            <div>
                <label class="block text-xs font-medium text-content-secondary mb-1.5 uppercase tracking-wide">Security Check</label>
                <div class="flex items-center gap-3">
                    <div class="flex-shrink-0 bg-surface-overlay border border-surface-border rounded-xl px-4 py-3 text-sm font-medium text-content-primary select-none whitespace-nowrap">
                        {{ $captchaA }} + {{ $captchaB }} =
                    </div>
                    <input type="text" name="captcha" required inputmode="numeric" placeholder="Answer"
                        class="w-24 bg-surface-overlay border border-surface-border rounded-xl px-4 py-3 text-sm text-content-primary placeholder:text-content-tertiary outline-none focus:border-primary transition-colors text-center">
                </div>
                @if ($errors->has('captcha'))
                    <p class="mt-1 text-sm text-loss">{{ $errors->first('captcha') }}</p>
                @endif
                <input type="hidden" name="captcha_confirmation" value="{{ $captchaAnswer }}">
            </div>

            {{-- Account Type --}}
            <div class="mb-6" x-data="{ selected: [] }">
                <label class="block text-sm font-medium text-content-secondary mb-2">Account Type</label>
                <div class="flex flex-wrap gap-2">
                    @foreach([
                        'Binary Option Trading' => 'Binary Options',
                        'Forex Trading' => 'Forex',
                        'Stock Trading' => 'Stocks',
                        'CryptoCurrency Investment' => 'Crypto',
                        'NFT Trading' => 'NFTs',
                    ] as $value => $label)
                    <label class="cursor-pointer">
                        <input type="checkbox" name="account[]" value="{{ $value }}" class="peer sr-only"
                            x-on:change="$event.target.checked ? selected.push('{{ $value }}') : selected = selected.filter(v => v !== '{{ $value }}')"
                        >
                        <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-sm border transition-all
                                     border-surface-border text-content-tertiary
                                     peer-checked:border-primary/60 peer-checked:text-primary-light peer-checked:bg-primary/8
                                     hover:border-surface-border-light hover:text-content-secondary">
                            {{ $label }}
                        </span>
                    </label>
                    @endforeach
                </div>
                @error('account')
                    <p class="mt-1.5 text-xs text-loss">{{ $message }}</p>
                @else
                    <p class="mt-1.5 text-xs text-content-tertiary">Select one or more</p>
                @enderror
            </div>

            {{-- Submit --}}
            <button type="submit"
                class="w-full bg-primary hover:bg-primary-dark text-white font-display font-bold rounded-xl py-3.5 transition-colors flex items-center justify-center gap-2 cursor-pointer border-0">
                <i class="fa-solid fa-user-plus"></i>
                <span>Create account</span>
            </button>
        </form>

        <p class="text-center mt-6 text-sm text-content-secondary">
            Already have an account?
            <a href="{{ route('login') }}" class="text-content-primary hover:text-primary-light font-semibold no-underline transition-colors">Log in</a>
        </p>

        {{-- Trust badges --}}
        <div class="flex justify-center gap-6 mt-6 pt-5 border-t border-surface-border">
            <span class="flex items-center gap-2 text-xs text-content-secondary">
                <i class="fa-solid fa-lock text-primary"></i> SSL Secured
            </span>
            <span class="flex items-center gap-2 text-xs text-content-secondary">
                <i class="fa-solid fa-shield-halved text-primary"></i> 2FA Ready
            </span>
            <span class="flex items-center gap-2 text-xs text-content-secondary">
                <i class="fa-solid fa-eye-slash text-primary"></i> Encrypted
            </span>
        </div>
    </div>
</div>

@endsection
