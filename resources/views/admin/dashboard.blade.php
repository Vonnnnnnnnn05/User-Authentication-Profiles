@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-white">Admin Dashboard</h1>
        <p class="text-sm text-gray-400">System overview and user management.</p>
    </div>

    {{-- Stats Grid --}}
    <div class="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-white/10 bg-gray-900/50 p-6 backdrop-blur-xl">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-violet-500/20 text-violet-400">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-400">Total Users</p>
                    <p class="text-2xl font-bold text-white">{{ $totalUsers }}</p>
                </div>
            </div>
        </div>
        <div class="rounded-2xl border border-white/10 bg-gray-900/50 p-6 backdrop-blur-xl">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-fuchsia-500/20 text-fuchsia-400">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-400">Admins</p>
                    <p class="text-2xl font-bold text-white">{{ $adminUsers }}</p>
                </div>
            </div>
        </div>
        <div class="rounded-2xl border border-white/10 bg-gray-900/50 p-6 backdrop-blur-xl">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-500/20 text-blue-400">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-400">Regular Users</p>
                    <p class="text-2xl font-bold text-white">{{ $regularUsers }}</p>
                </div>
            </div>
        </div>
        <div class="rounded-2xl border border-white/10 bg-gray-900/50 p-6 backdrop-blur-xl">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-500/20 text-emerald-400">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-400">Verified</p>
                    <p class="text-2xl font-bold text-white">{{ $verifiedUsers }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid gap-8 lg:grid-cols-2">
        {{-- Recent Users --}}
        <div class="rounded-2xl border border-white/10 bg-gray-900/50 p-6 backdrop-blur-xl">
            <h2 class="mb-4 text-lg font-semibold text-white">Recent Users</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-400">
                    <thead class="bg-white/5 text-xs uppercase text-gray-300">
                        <tr>
                            <th class="px-4 py-3">User</th>
                            <th class="px-4 py-3">Role</th>
                            <th class="px-4 py-3">Joined</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach($recentUsers as $user)
                            <tr class="hover:bg-white/5 transition-colors">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        @if($user->profile_photo_path)
                                            <img src="{{ asset('storage/' . $user->profile_photo_path) }}" class="h-8 w-8 rounded-full object-cover">
                                        @else
                                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-xs font-bold text-white">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                        @endif
                                        <div>
                                            <div class="font-medium text-white">{{ $user->name }}</div>
                                            <div class="text-xs">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium {{ $user->role === 'admin' ? 'bg-fuchsia-500/10 text-fuchsia-400 border border-fuchsia-500/20' : 'bg-gray-500/10 text-gray-400 border border-gray-500/20' }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">{{ $user->created_at->format('M j, Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- System Activity --}}
        <div class="rounded-2xl border border-white/10 bg-gray-900/50 p-6 backdrop-blur-xl">
            <h2 class="mb-4 text-lg font-semibold text-white">System Activity</h2>
            <div class="space-y-4 max-h-[400px] overflow-y-auto pr-2 custom-scrollbar">
                @foreach($recentActivity as $activity)
                    <div class="flex items-start gap-4 rounded-xl border border-white/5 bg-white/5 p-3">
                        <div class="flex-1">
                            <p class="text-sm text-white">
                                <span class="font-medium">{{ $activity->user->name }}</span>
                                <span class="text-gray-400">{{ str_replace('_', ' ', $activity->action) }}</span>
                            </p>
                            <div class="mt-1 flex items-center gap-2 text-xs text-gray-500">
                                <span>{{ $activity->created_at->diffForHumans() }}</span>
                                <span>•</span>
                                <span>{{ $activity->ip_address }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
