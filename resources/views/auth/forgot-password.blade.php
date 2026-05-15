@extends('layouts.guest')
@section('title', 'Forgot Password')
@section('meta_description', 'Reset your password')
@section('content')
    <h1 class="mb-2 text-2xl font-bold text-white">Forgot password?</h1>
    <p class="mb-8 text-sm text-gray-400">Enter your email and we'll send you a reset link.</p>
    @if(session('status'))
        <div class="mb-6 rounded-xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-400">{{ session('status') }}</div>
    @endif
    @if($errors->any())
        <div class="mb-6 rounded-xl border border-red-500/20 bg-red-500/10 px-4 py-3 text-sm text-red-400">
            @foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach
        </div>
    @endif
    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf
        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-gray-300">Email address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder-gray-500 outline-none transition-all focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20" placeholder="you@example.com">
        </div>
        <button type="submit" id="reset-link-button" class="w-full rounded-xl bg-gradient-to-r from-violet-600 to-fuchsia-600 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-violet-500/25 transition-all hover:shadow-violet-500/40 hover:brightness-110 active:scale-[0.98]">Send reset link</button>
    </form>
@endsection
@section('footer')
    <p class="text-sm text-gray-500">Remember your password? <a href="{{ route('login') }}" class="font-medium text-violet-400 hover:text-violet-300">Back to login</a></p>
@endsection
