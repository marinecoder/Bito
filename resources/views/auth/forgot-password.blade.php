@extends('layouts.guest1')
@section('title', 'Forgot your password')
@section('content')

<div class="w-full max-w-md mx-auto">
    <div class="bg-surface-raised border border-surface-border rounded-2xl p-8 sm:p-10 animate-slide-up">

        <div class="flex justify-center mb-5">
            <i class="fa-solid fa-key text-primary text-3xl"></i>
        </div>

        <h1 class="font-display font-extrabold text-2xl text-content-primary text-center tracking-tight">Forgot your password?</h1>
        <p class="text-content-secondary text-sm text-center mt-2 mb-8">No worries — we'll send a reset link to your email.</p>

        {{-- Alerts --}}
        @if (Session::has('message'))
            <div class="mb-6 flex items-start gap-3 p-4 rounded-xl bg-red-500/10 border border-red-500/20">
                <i class="fa-solid fa-circle-exclamation text-red-400 mt-0.5 flex-shrink-0"></i>
                <p class="text-sm text-red-300">{{ Session::get('message') }}</p>
            </div>
        @endif

        @if (session('status'))
            <div class="mb-6 flex items-start gap-3 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20">
                <i class="fa-solid fa-circle-check text-emerald-400 mt-0.5 flex-shrink-0"></i>
                <p class="text-sm text-emerald-300">{{ session('status') }}</p>
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf

            <div>
                <div class="relative">
                    <i class="fa-solid fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-content-secondary text-sm pointer-events-none"></i>
                    <input type="email" name="email" required placeholder="Email address"
                        class="w-full bg-surface-overlay border border-surface-border rounded-xl pl-11 pr-4 py-3 text-sm text-content-primary placeholder:text-content-tertiary outline-none focus:border-primary transition-colors">
                </div>
                @error('email')<p class="mt-1.5 text-xs text-loss">{{ $message }}</p>@enderror
            </div>

            <button type="submit"
                class="w-full bg-primary hover:bg-primary-dark text-white font-display font-bold rounded-xl py-3.5 transition-colors flex items-center justify-center gap-2 cursor-pointer border-0">
                <i class="fa-solid fa-paper-plane"></i>
                <span>Send Reset Link</span>
            </button>
        </form>

        <p class="text-center mt-6 text-sm text-content-secondary">
            Remembered your password?
            <a href="{{ route('login') }}" class="text-content-primary hover:text-primary-light font-semibold no-underline transition-colors">Back to log in</a>
        </p>
    </div>
</div>

@endsection
