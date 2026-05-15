@extends('layouts.guest')

@section('title', 'Login')
@section('meta_description', 'Sign in to your account')

@section('content')
    <h1 class="mb-2 text-2xl font-bold text-white">Welcome back</h1>
    <p class="mb-8 text-sm text-gray-400">Sign in to your account to continue</p>

    @if($errors->any())
        <div class="mb-6 rounded-xl border border-red-500/20 bg-red-500/10 px-4 py-3 text-sm text-red-400">
            <ul class="list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li class="flex items-start gap-2">
                        <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" /></svg>
                        {{ $error }}
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        {{-- Email --}}
        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-gray-300">Email address</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder-gray-500 outline-none transition-all focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                placeholder="you@example.com"
            >
        </div>

        {{-- Password --}}
        <div>
            <div class="mb-1.5 flex items-center justify-between">
                <label for="password" class="text-sm font-medium text-gray-300">Password</label>
                <a href="{{ route('password.request') }}" class="text-xs font-medium text-violet-400 transition-colors hover:text-violet-300">Forgot password?</a>
            </div>
            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder-gray-500 outline-none transition-all focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20"
                placeholder="••••••••"
            >
        </div>

        {{-- Remember Me --}}
        <div class="flex items-center gap-2">
            <input
                id="remember"
                type="checkbox"
                name="remember"
                class="h-4 w-4 rounded border-white/20 bg-white/5 text-violet-500 focus:ring-violet-500/20 focus:ring-offset-0"
            >
            <label for="remember" class="text-sm text-gray-400">Remember me</label>
        </div>

        {{-- Submit --}}
        <button
            type="submit"
            id="login-button"
            class="w-full rounded-xl bg-gradient-to-r from-violet-600 to-fuchsia-600 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-violet-500/25 transition-all hover:shadow-violet-500/40 hover:brightness-110 active:scale-[0.98]"
        >
            Sign in
        </button>
    </form>
@endsection

@section('footer')
    <p class="text-sm text-gray-500">
        Don't have an account?
        <a href="{{ route('register') }}" class="font-medium text-violet-400 transition-colors hover:text-violet-300">Create one</a>
    </p>
@endsection
