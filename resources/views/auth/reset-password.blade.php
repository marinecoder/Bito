@extends('layouts.guest1')
@section('title', 'Reset your password')
@section('content')

<div class="w-full max-w-md mx-auto">
    <div class="bg-surface-raised border border-surface-border rounded-2xl p-8 sm:p-10 animate-slide-up">

        <div class="flex justify-center mb-5">
            <i class="fa-solid fa-lock-open text-primary text-3xl"></i>
        </div>

        <h1 class="font-display font-extrabold text-2xl text-content-primary text-center tracking-tight">Reset your password</h1>
        <p class="text-content-secondary text-sm text-center mt-2 mb-8">Enter your email and choose a new password.</p>
        {{-- Alerts --}}
        @if (Session::has('status'))
            <div class="mb-6 flex items-start gap-3 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20">
                <i class="fa-solid fa-circle-check text-emerald-400 mt-0.5 flex-shrink-0"></i>
                <p class="text-sm text-emerald-300">{{ session('status') }}</p>
            </div>
        @endif

        @if (Session::has('message'))
            <div class="mb-6 flex items-start gap-3 p-4 rounded-xl bg-blue-500/10 border border-blue-500/20">
                <i class="fa-solid fa-circle-info text-blue-400 mt-0.5 flex-shrink-0"></i>
                <p class="text-sm text-blue-300">{{ Session::get('message') }}</p>
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            {{-- Email --}}
            <div>
                <div class="relative">
                    <i class="fa-solid fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-content-secondary text-sm pointer-events-none"></i>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email address"
                        class="w-full bg-surface-overlay border border-surface-border rounded-xl pl-11 pr-4 py-3 text-sm text-content-primary placeholder:text-content-tertiary outline-none focus:border-primary transition-colors">
                </div>
                @error('email')<p class="mt-1.5 text-xs text-loss">{{ $message }}</p>@enderror
            </div>

            {{-- New Password --}}
            <div>
                <div x-data="{ show: false }" class="relative">
                    <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-content-secondary text-sm pointer-events-none"></i>
                    <input :type="show ? 'text' : 'password'" name="password" required autocomplete="off" placeholder="New password"
                        class="w-full bg-surface-overlay border border-surface-border rounded-xl pl-11 pr-11 py-3 text-sm text-content-primary placeholder:text-content-tertiary outline-none focus:border-primary transition-colors">
                    <button type="button" @click="show = !show"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-content-secondary hover:text-content-primary p-1 bg-transparent border-0 cursor-pointer transition-colors">
                        <i :class="show ? 'fa-solid fa-eye' : 'fa-solid fa-eye-slash'" class="text-sm"></i>
                    </button>
                </div>
                @error('password')<p class="mt-1.5 text-xs text-loss">{{ $message }}</p>@enderror
            </div>

            {{-- Confirm Password --}}
            <div>
                <div x-data="{ show2: false }" class="relative">
                    <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-content-secondary text-sm pointer-events-none"></i>
                    <input :type="show2 ? 'text' : 'password'" name="password_confirmation" required autocomplete="off" placeholder="Confirm new password"
                        class="w-full bg-surface-overlay border border-surface-border rounded-xl pl-11 pr-11 py-3 text-sm text-content-primary placeholder:text-content-tertiary outline-none focus:border-primary transition-colors">
                    <button type="button" @click="show2 = !show2"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-content-secondary hover:text-content-primary p-1 bg-transparent border-0 cursor-pointer transition-colors">
                        <i :class="show2 ? 'fa-solid fa-eye' : 'fa-solid fa-eye-slash'" class="text-sm"></i>
                    </button>
                </div>
            </div>

            <button type="submit"
                class="w-full bg-primary hover:bg-primary-dark text-white font-display font-bold rounded-xl py-3.5 transition-colors flex items-center justify-center gap-2 cursor-pointer border-0">
                <i class="fa-solid fa-key"></i>
                <span>Reset Password</span>
            </button>
        </form>
    </div>
</div>

@endsection
