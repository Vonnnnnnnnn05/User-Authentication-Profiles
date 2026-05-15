@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">My Profile</h1>
            <p class="text-sm text-gray-400">View your account details.</p>
        </div>
        <a href="{{ route('profile.edit') }}" class="rounded-xl bg-white/10 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-white/20">
            Edit Profile
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-white/10 bg-gray-900/50 backdrop-blur-xl">
        <div class="border-b border-white/10 p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row items-center gap-6">
                @if($user->profile_photo_path)
                    <img src="{{ asset('storage/' . $user->profile_photo_path) }}" alt="{{ $user->name }}" class="h-24 w-24 rounded-full object-cover ring-4 ring-white/10">
                @else
                    <div class="flex h-24 w-24 items-center justify-center rounded-full bg-gradient-to-br from-violet-500 to-fuchsia-500 text-3xl font-bold text-white ring-4 ring-white/10">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
                <div class="text-center sm:text-left">
                    <h2 class="text-2xl font-bold text-white">{{ $user->name }}</h2>
                    <p class="text-gray-400">{{ $user->email }}</p>
                    <div class="mt-2 flex flex-wrap justify-center sm:justify-start gap-2">
                        <span class="inline-flex items-center rounded-full bg-white/10 px-2.5 py-1 text-xs font-medium text-white">
                            Role: {{ ucfirst($user->role) }}
                        </span>
                        @if($user->hasVerifiedEmail())
                            <span class="inline-flex items-center rounded-full bg-emerald-500/10 px-2.5 py-1 text-xs font-medium text-emerald-400 border border-emerald-500/20">
                                Verified
                            </span>
                        @else
                            <span class="inline-flex items-center rounded-full bg-amber-500/10 px-2.5 py-1 text-xs font-medium text-amber-400 border border-amber-500/20">
                                Unverified
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="p-6 sm:p-8">
            <dl class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div class="rounded-xl border border-white/5 bg-white/5 p-4">
                    <dt class="text-sm font-medium text-gray-400">Phone number</dt>
                    <dd class="mt-1 text-sm text-white">{{ $user->phone ?? 'Not provided' }}</dd>
                </div>
                <div class="rounded-xl border border-white/5 bg-white/5 p-4">
                    <dt class="text-sm font-medium text-gray-400">Account created</dt>
                    <dd class="mt-1 text-sm text-white">{{ $user->created_at->format('F j, Y') }}</dd>
                </div>
                <div class="sm:col-span-2 rounded-xl border border-white/5 bg-white/5 p-4">
                    <dt class="text-sm font-medium text-gray-400">Bio</dt>
                    <dd class="mt-1 text-sm text-white whitespace-pre-wrap">{{ $user->bio ?? 'No bio provided.' }}</dd>
                </div>
            </dl>
        </div>
    </div>
</div>
@endsection
