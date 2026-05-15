@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    {{-- Welcome Header --}}
    <div class="mb-8 flex items-center justify-between rounded-2xl border border-white/10 bg-gray-900/50 p-6 backdrop-blur-xl">
        <div>
            <h1 class="text-2xl font-bold text-white">Welcome back, {{ $user->name }}!</h1>
            <p class="text-sm text-gray-400">Here's an overview of your account.</p>
        </div>
        @if(!$user->hasVerifiedEmail())
            <a href="{{ route('verification.notice') }}" class="rounded-lg bg-amber-500/10 px-4 py-2 text-sm font-medium text-amber-500 border border-amber-500/20 hover:bg-amber-500/20 transition-colors">
                Verify Email
            </a>
        @endif
    </div>

    <div class="grid gap-8 lg:grid-cols-3">
        {{-- Profile Summary --}}
        <div class="rounded-2xl border border-white/10 bg-gray-900/50 p-6 backdrop-blur-xl">
            <h2 class="mb-4 text-lg font-semibold text-white">Profile Summary</h2>
            <div class="flex items-center gap-4 mb-6">
                @if($user->profile_photo_path)
                    <img src="{{ asset('storage/' . $user->profile_photo_path) }}" alt="Avatar" class="h-16 w-16 rounded-full object-cover ring-2 ring-violet-500/30">
                @else
                    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-gradient-to-br from-violet-500 to-fuchsia-500 text-xl font-bold text-white ring-2 ring-violet-500/30">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
                <div>
                    <h3 class="font-medium text-white">{{ $user->name }}</h3>
                    <p class="text-sm text-gray-400">{{ $user->email }}</p>
                    <span class="mt-1 inline-flex items-center rounded-full bg-violet-500/10 px-2 py-0.5 text-xs font-medium text-violet-400 border border-violet-500/20">
                        {{ ucfirst($user->role) }}
                    </span>
                </div>
            </div>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between border-b border-white/5 pb-2">
                    <span class="text-gray-400">Phone</span>
                    <span class="text-white">{{ $user->phone ?? 'Not set' }}</span>
                </div>
                <div class="flex justify-between border-b border-white/5 pb-2">
                    <span class="text-gray-400">Joined</span>
                    <span class="text-white">{{ $user->created_at->format('M j, Y') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Status</span>
                    @if($user->hasVerifiedEmail())
                        <span class="text-emerald-400">Verified</span>
                    @else
                        <span class="text-amber-400">Unverified</span>
                    @endif
                </div>
            </div>
            <div class="mt-6">
                <a href="{{ route('profile.show') }}" class="block w-full rounded-xl bg-white/5 px-4 py-2 text-center text-sm font-medium text-white transition-colors hover:bg-white/10">
                    Manage Profile
                </a>
            </div>
        </div>

        {{-- Recent Activity --}}
        <div class="lg:col-span-2 rounded-2xl border border-white/10 bg-gray-900/50 p-6 backdrop-blur-xl">
            <h2 class="mb-4 text-lg font-semibold text-white">Recent Activity</h2>
            @if($recentActivity->isEmpty())
                <p class="text-sm text-gray-400">No recent activity.</p>
            @else
                <div class="space-y-4">
                    @foreach($recentActivity as $activity)
                        <div class="flex items-start gap-4 rounded-xl border border-white/5 bg-white/5 p-4">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white/10">
                                @if($activity->action === 'login')
                                    <svg class="h-5 w-5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                                    </svg>
                                @elseif($activity->action === 'logout')
                                    <svg class="h-5 w-5 text-red-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                                    </svg>
                                @else
                                    <svg class="h-5 w-5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                                    </svg>
                                @endif
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-white">{{ ucfirst(str_replace('_', ' ', $activity->action)) }}</p>
                                <div class="mt-1 flex items-center gap-3 text-xs text-gray-400">
                                    <span>{{ $activity->created_at->diffForHumans() }}</span>
                                    <span>•</span>
                                    <span>{{ $activity->ip_address }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
