@extends('layouts.guest1')
@section('title', 'Login account')
@section('content')

<div class="w-full max-w-md mx-auto">
    <div class="bg-surface-raised border border-surface-border rounded-2xl p-8 sm:p-10 animate-slide-up">

        {{-- Icon header --}}
        <div class="flex justify-center mb-5">
            <i class="fa-solid fa-right-to-bracket text-primary text-3xl"></i>
        </div>

        <h1 class="font-display font-extrabold text-2xl sm:text-3xl text-content-primary text-center tracking-tight">Welcome back</h1>
        <p class="text-content-secondary text-sm text-center mt-2 mb-8">Log in to your trading account</p>

        {{-- Status Alert --}}
        @if (Session::has('status'))
            <div class="mb-6 flex items-start gap-3 p-4 rounded-xl bg-blue-500/10 border border-blue-500/20">
                <i class="fa-solid fa-circle-info text-blue-400 mt-0.5 flex-shrink-0"></i>
                <p class="text-sm text-blue-300">{{ session('status') }}</p>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            {{-- Email --}}
            <div>
                <div class="relative">
                    <i class="fa-solid fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-content-secondary text-sm pointer-events-none"></i>
                    <input type="text" name="email" value="{{ old('email') }}" required
                        placeholder="Email or Username"
                        class="w-full bg-surface-overlay border border-surface-border rounded-xl pl-11 pr-4 py-3 text-sm text-content-primary placeholder:text-content-tertiary outline-none focus:border-primary transition-colors">
                </div>
                @error('email')
                    <p class="mt-1.5 text-xs text-loss">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div x-data="{ show: false }">
                <div class="relative">
                    <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-content-secondary text-sm pointer-events-none"></i>
                    <input :type="show ? 'text' : 'password'" name="password" required
                        placeholder="Password"
                        class="w-full bg-surface-overlay border border-surface-border rounded-xl pl-11 pr-11 py-3 text-sm text-content-primary placeholder:text-content-tertiary outline-none focus:border-primary transition-colors">
                    <button type="button" @click="show = !show"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-content-secondary hover:text-content-primary p-1 bg-transparent border-0 cursor-pointer transition-colors">
                        <i :class="show ? 'fa-solid fa-eye' : 'fa-solid fa-eye-slash'" class="text-sm"></i>
                    </button>
                </div>
                @error('password')
                    <p class="mt-1.5 text-xs text-loss">{{ $message }}</p>
                @enderror
            </div>

            {{-- Remember + Forgot --}}
            <div class="flex items-center justify-between pt-1">
                <label class="flex items-center gap-2 text-sm text-content-secondary cursor-pointer">
                    <input type="checkbox" name="remember" class="w-4 h-4 cursor-pointer accent-primary">
                    <span>Remember me</span>
                </label>
                <a href="{{ route('password.request') }}" class="text-sm text-content-secondary hover:text-primary-light transition-colors">Forgot password?</a>
            </div>

            {{-- Submit --}}
            <button type="submit"
                class="w-full bg-primary hover:bg-primary-dark text-white font-display font-bold rounded-xl py-3.5 transition-colors flex items-center justify-center gap-2 cursor-pointer border-0">
                <i class="fa-solid fa-arrow-right-to-bracket"></i>
                <span>Log in</span>
            </button>
        </form>

        {{-- Divider --}}
        <div class="flex items-center gap-3 my-6 text-content-secondary text-xs">
            <span class="flex-1 h-px bg-surface-border"></span>
            <span>or</span>
            <span class="flex-1 h-px bg-surface-border"></span>
        </div>

        <p class="text-center text-sm text-content-secondary">
            Don't have an account?
            <a href="{{ url('register') }}" class="text-content-primary hover:text-primary-light font-semibold no-underline transition-colors">Sign up free</a>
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
