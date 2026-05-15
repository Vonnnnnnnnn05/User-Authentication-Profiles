@extends('layouts.guest')
@section('title', 'Confirm Password')
@section('content')
    <h1 class="mb-2 text-2xl font-bold text-white">Confirm password</h1>
    <p class="mb-8 text-sm text-gray-400">Please confirm your password before continuing.</p>
    @if($errors->any())
        <div class="mb-6 rounded-xl border border-red-500/20 bg-red-500/10 px-4 py-3 text-sm text-red-400">
            @foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach
        </div>
    @endif
    <form method="POST" action="{{ url('/user/confirm-password') }}" class="space-y-5">
        @csrf
        <div>
            <label for="password" class="mb-1.5 block text-sm font-medium text-gray-300">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password" class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-white placeholder-gray-500 outline-none transition-all focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20" placeholder="••••••••">
        </div>
        <button type="submit" class="w-full rounded-xl bg-gradient-to-r from-violet-600 to-fuchsia-600 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-violet-500/25 transition-all hover:shadow-violet-500/40 hover:brightness-110 active:scale-[0.98]">Confirm</button>
    </form>
@endsection
